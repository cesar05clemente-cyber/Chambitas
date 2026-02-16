<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\CredencialesAcceso;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use App\Services\FirebaseService;

class AuthController extends Controller
{
    protected $firebaseService;

    public function __construct(FirebaseService $firebaseService)
    {
        $this->firebaseService = $firebaseService;
    }

    public function showWelcome()
    {
        return view('auth.landing');
    }

    public function showLogin()
    {
        return view('auth.login', ['role' => 'chambeador']); // Default view
    }

    public function showLoginCliente()
    {
        return view('auth.login', ['role' => 'cliente']);
    }

    public function showLoginChambeador()
    {
        return view('auth.login', ['role' => 'chambeador']);
    }

    public function showRegisterCliente()
    {
        return view('auth.register-cliente');
    }

    public function showRegisterChambeador()
    {
        return view('auth.register-chambeador');
    }

    // --- TRADITIONAL AUTH ---

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $user = User::where('email_contacto', $credentials['email'])->first();

        if ($user && Hash::check($credentials['password'], $user->credenciales?->password_hash)) {
            Auth::login($user);
            return $this->redirectBasedOnRole($user);
        }

        return back()->withErrors(['email' => 'Las credenciales no coinciden con nuestros registros.']);
    }

    public function register(Request $request)
    {
        // Validation logic depends on role (hidden input or route param?)
        // Assuming there is a 'role' input in the form: 'cliente' or 'chambeador'
        $roleMap = ['cliente' => 3, 'chambeador' => 2]; // IDs from roles_sistema
        
        $validated = $request->validate([
            'nombre_completo' => 'required|string|max:255',
            'email' => 'required|email|unique:usuarios_sistema,email_contacto',
            'password' => 'required|min:6|confirmed',
            'role' => 'required|in:cliente,chambeador',
            'telefono' => 'nullable|string',
            'documento' => 'nullable|file|mimes:jpg,jpeg,png,pdf|max:5120', // Only for chambeador
        ]);

        DB::beginTransaction();
        try {
            // 1. Create User
            $user = User::create([
                'nombre_completo' => $validated['nombre_completo'],
                'email_contacto' => $validated['email'],
                'telefono_movil' => $validated['telefono'] ?? null,
                'id_rol' => $roleMap[$validated['role']],
                'fecha_registro' => now(),
            ]);

            // 2. Create Credentials
            CredencialesAcceso::create([
                'id_usuario' => $user->id_usuario,
                'password_hash' => Hash::make($validated['password']),
            ]);

            // 3. Handle File Upload (Firebase) if Chambeador
            if ($validated['role'] === 'chambeador' && $request->hasFile('documento')) {
                $url = $this->firebaseService->uploadFile($request->file('documento'), 'documentos_identidad');
                // Store URL in 'validacion_identidad_kyc' or 'usuarios_sistema'
                // For now, let's assume we store it in local DB table `validacion_identidad_kyc`
                DB::table('validacion_identidad_kyc')->insert([
                    'id_usuario' => $user->id_usuario,
                    'documento_tipo' => 'INE/Identificacion', // Generic for now
                    'archivo_url' => $url,
                    'id_estatus_validacion' => 1, // 1 = Pending (Assuming id 1 exists in estatus_verificacion_maestro)
                ]);
            }

            DB::commit();
            
            Auth::login($user);
            return $this->redirectBasedOnRole($user);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al registrar: ' . $e->getMessage())->withInput();
        }
    }

    public function logout()
    {
        Auth::logout();
        return redirect()->route('login');
    }

    // --- GOOGLE AUTH ---

    public function redirectToGoogle()
    {
        return Socialite::driver('google')->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            $googleUser = Socialite::driver('google')->user();

            
            $user = User::where('google_id', $googleUser->id)->orWhere('email_contacto', $googleUser->email)->first();

            if ($user) {
                // Update Google ID if not set
                if (!$user->google_id) {
                    $user->update(['google_id' => $googleUser->id, 'avatar' => $googleUser->avatar]);
                }
                Auth::login($user);
                return $this->redirectBasedOnRole($user);
            } else {
                // Register new user via Google
                // Default role? Or ask? For now, let's default to 'cliente' or redirect to a role selection page?
                // Ideally, we should redirect to a "Finish Registration" page.
                // But for mvp, let's assume Client.
                $newUser = User::create([
                    'nombre_completo' => $googleUser->name,
                    'email_contacto' => $googleUser->email,
                    'google_id' => $googleUser->id,
                    'avatar' => $googleUser->avatar,
                    'id_rol' => 3, // Default to Cliente
                    'email_verified_at' => now(),
                    'fecha_registro' => now(),
                ]);

                Auth::login($newUser);
                return $this->redirectBasedOnRole($newUser);
            }

        } catch (\Exception $e) {
            return redirect()->route('login')->with('error', 'Error al iniciar sesión con Google.');
        }
    }

    // Helper
    protected function redirectBasedOnRole($user)
    {
        if ($user->id_rol == 3) { // Cliente
            return redirect()->route('cliente.mis-solicitudes'); // Or dashboard
        } elseif ($user->id_rol == 2) { // Chambeador
            return redirect()->route('chambeador.dashboard');
        } elseif ($user->id_rol == 1) { // Admin
             return redirect()->route('admin.dashboard');
        }
        return redirect('/');
    }
}
