<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\CredencialesAcceso;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Services\FirebaseService;
use Illuminate\Support\Facades\Password;

class AuthController extends Controller
{
    protected $firebaseService;

    public function __construct(FirebaseService $firebaseService)
    {
        $this->firebaseService = $firebaseService;
    }

    // --- VISTAS DE AUTENTICACIÓN ---
    
    public function showWelcome() { return view('auth.landing'); }
    public function showLogin() { return view('auth.login', ['role' => 'chambeador']); }
    public function showLoginCliente() { return view('auth.login', ['role' => 'cliente']); }
    public function showLoginChambeador() { return view('auth.login', ['role' => 'chambeador']); }
    public function showRegisterCliente() { return view('auth.register-cliente'); }
    public function showRegisterChambeador() { return view('auth.register-chambeador'); }

    // --- LÓGICA DE RECUPERACIÓN DE CONTRASEÑA ---
    
    public function showLinkRequestForm()
    {
        return view('auth.email');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        // Ahora buscamos por la columna estándar: email
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'No encontramos un usuario con ese correo electrónico.']);
        }

        // Al usar 'email', Laravel gestiona el token automáticamente en password_reset_tokens
        $status = Password::sendResetLink($request->only('email'));

        return $status === Password::RESET_LINK_SENT
            ? back()->with('status', __($status))
            : back()->withErrors(['email' => __($status)]);
    }

    // --- AUTENTICACIÓN TRADICIONAL ---

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Buscamos por la columna corregida: email
        $user = User::where('email', $credentials['email'])->first();

        if ($user && Hash::check($credentials['password'], $user->credenciales?->password_hash)) {
            Auth::login($user);
            return $this->redirectBasedOnRole($user);
        }

        return back()->withErrors(['email' => 'Las credenciales no coinciden con nuestros registros.']);
    }

    // --- VACIAR REGISTROS DE PERFIL PARA RE-LLENADO ---
    public function resetProfile()
    {
        /** @var \App\Models\User|null $user */
        $user = Auth::user();
        
        if ($user) {
            $user->update([
                'nombre_completo' => null,
                'telefono_movil' => null,
                'avatar' => null,
            ]);
            return back()->with('status', 'Perfil vaciado con éxito. Ahora puedes rellenarlo manualmente.');
        }
        
        return redirect()->route('login');
    }

    public function register(Request $request)
    {
        $roleMap = ['cliente' => 3, 'chambeador' => 2];

        $validated = $request->validate([
            'nombre_completo' => 'required|string|max:255',
            // CORRECCIÓN: ahora apunta a la columna 'email'
            'email' => 'required|email|unique:usuarios_sistema,email', 
            'password' => 'required|min:6|confirmed',
            'role' => 'required|in:cliente,chambeador',
            'telefono' => 'nullable|digits:10',
            'documento' => 'nullable|file|mimes:jpg,jpeg,png|max:5120',
            'terms' => 'required|accepted',
        ]);

        DB::beginTransaction();
        try {
            $user = User::create([
                'nombre_completo' => $validated['nombre_completo'],
                'email' => $validated['email'], // Usando columna email
                'telefono_movil' => $validated['telefono'] ?? null,
                'id_rol' => $roleMap[$validated['role']],
                'fecha_registro' => now(),
            ]);

            CredencialesAcceso::create([
                'id_usuario' => $user->id_usuario,
                'password_hash' => Hash::make($validated['password']),
            ]);

            if ($validated['role'] === 'chambeador' && $request->hasFile('documento')) {
                $url = $this->firebaseService->uploadFile($request->file('documento'), 'documentos_identidad');
                DB::table('validacion_identidad_kyc')->insert([
                    'id_usuario' => $user->id_usuario,
                    'documento_tipo' => 'INE/Identificacion',
                    'archivo_url' => $url,
                    'id_estatus_validacion' => 1,
                    'fecha_subida' => now(),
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

    public function redirectToGoogle(Request $request)
    {
        session()->forget(['google_auth_role', 'google_auth_action', 'google_auth_user', 'google_auth_existing_user_id']);
        $role = $request->input('role', 'cliente');
        $action = $request->input('action', 'login');
        session(['google_auth_role' => $role, 'google_auth_action' => $action]);

        $driver = Socialite::driver('google');
        if ($action === 'register') { 
            /** @var \Laravel\Socialite\Two\GoogleProvider $driver */
            $driver->with(['prompt' => 'select_account consent']); 
        }
        session()->save(); 
        return $driver->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
<<<<<<< HEAD
            Log::info('Google Auth Callback Received', [
                'session_id' => session()->getId(),
                'role_intent' => session('google_auth_role'),
                'action_intent' => session('google_auth_action')
            ]);

            // Using stateless() to avoid InvalidStateException on local/nip.io environments
            /** @var \Laravel\Socialite\Two\GoogleProvider $driver */
            $driver = Socialite::driver('google')->stateless();

            if (app()->environment('local')) {
                $driver->setHttpClient(new \GuzzleHttp\Client(['verify' => false]));
            }

            $googleUser = $driver->user();
=======
            /** @var \Laravel\Socialite\Two\GoogleProvider $driver */
            $driver = Socialite::driver('google');
            $googleUser = $driver->stateless()->user();
>>>>>>> 7ceac8dceb042f4e5a4406940bfcfc5f9add7201
            
            // Búsqueda por la nueva columna: email
            $user = User::where('google_id', $googleUser->getId())
                        ->orWhere('email', $googleUser->getEmail())
                        ->first();
            
            $authAction = session('google_auth_action', 'login');
            $intentRole = session('google_auth_role'); 

            if ($user) {
                if (!$user->google_id) {
                    $user->update(['google_id' => $googleUser->getId(), 'avatar' => $googleUser->getAvatar()]);
                }
                if ($intentRole === 'chambeador' && $user->id_rol == 3) {
                    session(['google_auth_user' => ['id' => $googleUser->getId(), 'name' => $googleUser->getName(), 'email' => $googleUser->getEmail(), 'avatar' => $googleUser->getAvatar()]]);
                    session(['google_auth_existing_user_id' => $user->id_usuario]);
                    return redirect()->route('register.chambeador.complete');
                }
                Auth::login($user);
                return $this->redirectBasedOnRole($user, $intentRole);
            } else {
                if ($authAction === 'login') {
                    $route = ($intentRole === 'chambeador') ? 'register.chambeador' : 'register.cliente';
                    return redirect()->route($route)->withErrors(['email' => 'No tienes cuenta creada. Por favor regístrate para continuar.']);
                }
                if ($intentRole === 'chambeador') {
                    session(['google_auth_user' => ['id' => $googleUser->getId(), 'name' => $googleUser->getName(), 'email' => $googleUser->getEmail(), 'avatar' => $googleUser->getAvatar()]]);
                    return redirect()->route('register.chambeador.complete');
                }
                $newUser = User::create([
                    'nombre_completo' => $googleUser->getName(),
                    'email' => $googleUser->getEmail(), // Usando columna email
                    'google_id' => $googleUser->getId(),
                    'avatar' => $googleUser->getAvatar(),
                    'id_rol' => 3, 
                    'email_verified_at' => now(),
                    'fecha_registro' => now(),
                ]);
                Auth::login($newUser);
                return $this->redirectBasedOnRole($newUser, $intentRole);
            }
        } catch (\Exception $e) {
            Log::error('Google Auth Failed: ' . $e->getMessage());
            return redirect()->route('login')->withErrors(['email' => 'Error al iniciar sesión con Google.']);
        }
    }

    public function showCompleteChambeadorRegister()
    {
        if (!session()->has('google_auth_user')) return redirect()->route('login');
        $googleUser = (object) session('google_auth_user');
        return view('auth.complete-register', ['googleUser' => $googleUser]);
    }
    // Muestra el formulario para escribir la nueva contraseña
public function showResetForm(Request $request, $token = null)
{
    return view('auth.reset-password')->with(
        ['token' => $token, 'email' => $request->email]
    );
}

// Procesa el cambio de contraseña
public function resetPassword(Request $request)
{
    $request->validate([
        'token' => 'required',
        'email' => 'required|email',
        'password' => 'required|min:6|confirmed',
    ]);

    // Aquí Laravel verifica el token y cambia la contraseña en la tabla credenciales_acceso
    $status = Password::reset(
        $request->only('email', 'password', 'password_confirmation', 'token'),
        function ($user, $password) {
            \App\Models\CredencialesAcceso::updateOrCreate(
                ['id_usuario' => $user->id_usuario],
                ['password_hash' => Hash::make($password)]
            );
        }
    );

    if ($status === Password::PASSWORD_RESET) {
        $user = User::where('email', $request->email)->first();
        if ($user && $user->id_rol == 3) {
            return redirect()->route('login.cliente')->with('status', __($status));
        }
        return redirect()->route('login.chambeador')->with('status', __($status));
    }

    return back()->withErrors(['email' => [__($status)]]);
}

    public function completeChambeadorRegister(Request $request)
    {
        if (!session()->has('google_auth_user')) return redirect()->route('login');
        $googleUser = (object) session('google_auth_user');
        $validated = $request->validate([
            'telefono' => 'required|digits:10',
            'documento' => 'required|file|mimes:jpg,jpeg,png|max:5120',
            'oficio' => 'required|string',
        ]);

        DB::beginTransaction();
        try {
            $user = session()->has('google_auth_existing_user_id') 
                ? User::lockForUpdate()->find(session('google_auth_existing_user_id')) 
                : null;

            if ($user) {
                $user->update(['telefono_movil' => $validated['telefono'], 'id_rol' => 2]);
            } else {
                $user = User::create([
                    'nombre_completo' => $googleUser->name, 
                    'email' => $googleUser->email, // Usando columna email
                    'telefono_movil' => $validated['telefono'], 
                    'google_id' => $googleUser->id,
                    'avatar' => $googleUser->avatar, 
                    'id_rol' => 2, 
                    'email_verified_at' => now(), 
                    'fecha_registro' => now(),
                ]);
            }

            if ($request->hasFile('documento')) {
                $url = $this->firebaseService->uploadFile($request->file('documento'), 'documentos_identidad');
                DB::table('validacion_identidad_kyc')->insert([
                    'id_usuario' => $user->id_usuario, 
                    'documento_tipo' => 'INE/Identificacion',
                    'archivo_url' => $url, 
                    'id_estatus_validacion' => 1, 
                    'fecha_subida' => now(),
                ]);
            }

            DB::commit();
            session()->forget(['google_auth_user', 'google_auth_role', 'google_auth_existing_user_id']);
            Auth::login($user);
            return $this->redirectBasedOnRole($user);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al completar registro: ' . $e->getMessage());
        }
    }

    protected function redirectBasedOnRole($user, $intentRole = null)
    {
        if ($user->id_rol == 2 && $intentRole == 'cliente') return redirect()->route('cliente.mis-solicitudes');
        if ($user->id_rol == 2) return redirect()->route('chambeador.dashboard');
        if ($user->id_rol == 3) return redirect()->route('cliente.mis-solicitudes');
        if ($user->id_rol == 1) return redirect()->route('admin.dashboard');
        return redirect('/');
    }
}