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
        Log::info('Login Route Accessed: Generic');
        session()->forget(['google_auth_role', 'google_auth_user']);
        return view('auth.login', ['role' => 'chambeador']); // Default view
    }

    public function showLoginCliente()
    {
        Log::info('Login Route Accessed: Cliente');
        session()->forget(['google_auth_role', 'google_auth_user']);
        return view('auth.login', ['role' => 'cliente']);
    }

    public function showLoginChambeador()
    {
        Log::info('Login Route Accessed: Chambeador');
        session()->forget(['google_auth_role', 'google_auth_user']);
        return view('auth.login', ['role' => 'chambeador']);
    }

    public function showRegisterCliente()
    {
        session()->forget(['google_auth_role', 'google_auth_user']);
        return view('auth.register-cliente');
    }

    public function showRegisterChambeador()
    {
        session()->forget(['google_auth_role', 'google_auth_user']);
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
            Log::info('Traditional Login Successful', ['user_id' => $user->id_usuario, 'role_id' => $user->id_rol]);
            return $this->redirectBasedOnRole($user);
        }

        Log::warning('Traditional Login Failed', ['email' => $credentials['email']]);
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
            'telefono' => 'nullable|digits:10',
            'documento' => 'nullable|file|mimes:jpg,jpeg,png|max:5120', // Only for chambeador
            'terms' => 'required|accepted',
        ], [
            'terms.required' => 'Te falta marcar esta casilla',
            'terms.accepted' => 'Te falta marcar esta casilla',
            'telefono.digits' => 'El teléfono debe tener 10 dígitos',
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

    public function redirectToGoogle(Request $request)
    {
        // Clear previous session data to prevent state pollution
        session()->forget(['google_auth_role', 'google_auth_action', 'google_auth_user', 'google_auth_existing_user_id']);

        $role = $request->input('role', 'cliente');
        $action = $request->input('action', 'login');

        session(['google_auth_role' => $role]);
        session(['google_auth_action' => $action]);

        /** @var \Laravel\Socialite\Two\GoogleProvider $driver */
        $driver = Socialite::driver('google');

        if ($action === 'register') {
            $driver->with(['prompt' => 'select_account consent']);
        }

        Log::info('Google Auth Redirect Initiated', [
            'role' => $role,
            'action' => $action,
            'session_id' => session()->getId()
        ]);

        session()->save(); // Force save before redirect

        return $driver->redirect();
    }

    public function handleGoogleCallback()
    {
        try {
            Log::info('Google Auth Callback Received', [
                'session_id' => session()->getId(),
                'role_intent' => session('google_auth_role'),
                'action_intent' => session('google_auth_action')
            ]);

            // Using stateless() to avoid InvalidStateException on local/nip.io environments
            /** @var \Laravel\Socialite\Two\GoogleProvider $driver */
            $driver = Socialite::driver('google');

            if (app()->environment('local')) {
                $driver->setHttpClient(new \GuzzleHttp\Client(['verify' => false]));
            }
            
            if (method_exists($driver, 'stateless')) {
                // @phpstan-ignore-next-line
                $googleUser = $driver->stateless()->user();
            } else {
                $googleUser = $driver->user();
            }

            $user = User::where('google_id', $googleUser->getId())->orWhere('email_contacto', $googleUser->getEmail())->first();

            $authAction = session('google_auth_action', 'login'); // Default validation
            
            // Si la sesión expiró, el rol por defecto es cliente, pero NO debemos confiar ciegamente en esto
            // si el usuario ya existe con otro rol.
            $intentRole = session('google_auth_role'); 

            if ($user) {
                // Update Google ID if not set
                if (!$user->google_id) {
                    $user->update(['google_id' => $googleUser->getId(), 'avatar' => $googleUser->getAvatar()]);
                }

                // Check if existing user is 'cliente' but wants to be 'chambeador' (Upgrade)
                // Solo si la intención es EXPLÍCITA (sesión activa)
                if ($intentRole === 'chambeador' && $user->id_rol == 3) {
                    session(['google_auth_user' => [
                        'id' => $googleUser->getId(),
                        'name' => $googleUser->getName(),
                        'email' => $googleUser->getEmail(),
                        'avatar' => $googleUser->getAvatar()
                    ]]);
                    session(['google_auth_existing_user_id' => $user->id_usuario]);
                    return redirect()->route('register.chambeador.complete');
                }

                Auth::login($user);
                
                // Si la sesión de intención se perdió ($intentRole es null),
                // o si la intención era el otro rol pero el usuario tiene uno definido,
                // enviamos al usuario a SU dashboard principal.
                // Ajuste: Priorizamos el rol del usuario en la BD sobre la sesión por defecto.
                
                return $this->redirectBasedOnRole($user, $intentRole);
            } else {
                // User Does Not Exist based on email/google_id

                // IF ACTION IS LOGIN -> ERROR
                // If the user tries to LOGIN but doesn't exist, we should NOT create an account automatically
                // unless it is implicit logic. Based on user request "verifica si mi correeo existe me deja pasar sino me manda a crear una cuenta"
                // It implies: Login -> Check Exists -> If Exists OK. If NOT Exists -> Redirect to Register or Show Error.
                
                // User said: "sino me manda a crear una cuenta" (if not, send me to create an account).
                // So redirection to register page is better than error.
                
                if ($authAction === 'login') {
                     // Redirect to registration selection or specific register page
                     $route = ($intentRole === 'chambeador') ? 'register.chambeador' : 'register.cliente';
                     return redirect()->route($route)->withErrors(['email' => 'No tienes cuenta creada. Por favor regístrate para continuar.']);
                }

                // IF ACTION IS REGISTER -> PROCEED
                if ($intentRole === 'chambeador') {
                    // Redirect to complete registration for Chambeador
                    // Here we save the user from google so the next view can use it
                    session(['google_auth_user' => [
                        'id' => $googleUser->getId(),
                        'name' => $googleUser->getName(),
                        'email' => $googleUser->getEmail(),
                        'avatar' => $googleUser->getAvatar()
                    ]]);
                    return redirect()->route('register.chambeador.complete');
                }

                // Register New Cliente immediately
                $newUser = User::create([
                    'nombre_completo' => $googleUser->getName(),
                    'email_contacto' => $googleUser->getEmail(),
                    'google_id' => $googleUser->getId(),
                    'avatar' => $googleUser->getAvatar(),
                    'id_rol' => 3, // Cliente
                    'email_verified_at' => now(),
                    'fecha_registro' => now(),
                ]);

                Auth::login($newUser);
                return $this->redirectBasedOnRole($newUser, $intentRole);

            }

        } catch (\Exception $e) {
            Log::error('Google Auth Failed: ' . $e->getMessage());
            return redirect()->route('login')->with('error', 'Error al iniciar sesión con Google. Intente nuevamente.');
        }
    }

    // --- COMPLETE REGISTRATION (CHAMBEADOR) ---

    public function showCompleteChambeadorRegister()
    {
        if (!session()->has('google_auth_user')) {
            return redirect()->route('login');
        }
        $googleUser = (object) session('google_auth_user'); // Cast to object so views accessing ->name still work
        return view('auth.complete-register', ['googleUser' => $googleUser]);
    }

    public function completeChambeadorRegister(Request $request)
    {
        if (!session()->has('google_auth_user')) {
            return redirect()->route('login');
        }

        $googleUser = (object) session('google_auth_user'); // Cast array to object

        $validated = $request->validate([
            'telefono' => 'required|digits:10',
            'documento' => 'required|file|mimes:jpg,jpeg,png|max:5120',
            'oficio' => 'required|string',
        ]);

        DB::beginTransaction();
        try {
            $user = null;

            if (session()->has('google_auth_existing_user_id')) {
                // Update Existing User
                $user = User::lockForUpdate()->find(session('google_auth_existing_user_id'));
                if ($user) {
                    $user->update([
                        'telefono_movil' => $validated['telefono'],
                        'id_rol' => 2, // Upgrade to Chambeador
                        'avatar' => $googleUser->avatar, // Update avatar just in case
                    ]);
                }
            }

            if (!$user) {
                // Create New User
                $user = User::create([
                    'nombre_completo' => $googleUser->name,
                    'email_contacto' => $googleUser->email,
                    'telefono_movil' => $validated['telefono'],
                    'google_id' => $googleUser->id,
                    'avatar' => $googleUser->avatar,
                    'id_rol' => 2, // Chambeador
                    'email_verified_at' => now(),
                    'fecha_registro' => now(),
                ]);
            }

            // 2. Upload Document
            if ($request->hasFile('documento')) {
                $url = $this->firebaseService->uploadFile($request->file('documento'), 'documentos_identidad');

                DB::table('validacion_identidad_kyc')->insert([
                    'id_usuario' => $user->id_usuario,
                    'documento_tipo' => 'INE/Identificacion',
                    'archivo_url' => $url,
                    'id_estatus_validacion' => 1, // Pendiente
                    'fecha_subida' => now(),
                ]);
            }

            DB::commit();

            // Clear session
            session()->forget('google_auth_user');
            session()->forget('google_auth_role');
            session()->forget('google_auth_existing_user_id');

            Auth::login($user);
            return $this->redirectBasedOnRole($user);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al completar registro: ' . $e->getMessage())->withInput();
        }
    }

    // Helper
    protected function redirectBasedOnRole($user, $intentRole = null)
    {
        // 1. Dual Role Check: Si es Chambeador (2) pero quiere entrar como Cliente (3), SE LO PERMITIMOS.
        if ($user->id_rol == 2 && $intentRole == 'cliente') {
            return redirect()->route('cliente.mis-solicitudes');
        }

        // 2. Prioridad: Rol del usuario en BD
        if ($user->id_rol == 2) { // Chambeador
            return redirect()->route('chambeador.dashboard');
        } elseif ($user->id_rol == 3) { // Cliente
            return redirect()->route('cliente.mis-solicitudes');
        } elseif ($user->id_rol == 1) { // Admin
            return redirect()->route('admin.dashboard');
        }
        
        return redirect('/');
    }
}
