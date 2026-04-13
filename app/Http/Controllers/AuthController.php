<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use App\Models\CredencialesAcceso;
use App\Models\TecnicoOficio;
use App\Modules\ServicesAndProposals\Models\CategoriaServicio;
use Laravel\Socialite\Facades\Socialite;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Services\FirebaseService;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

/**
 * @method \Laravel\Socialite\Two\AbstractProvider stateless()
 */
class AuthController extends Controller
{
    protected $firebaseService;

    public function __construct(FirebaseService $firebaseService)
    {
        $this->firebaseService = $firebaseService;
    }

    public function showWelcome()
    {
        if (Auth::check())
            return $this->redirectBasedOnRole(Auth::user());
        return view('auth.landing');
    }
    public function showLogin()
    {
        if (Auth::check())
            return $this->redirectBasedOnRole(Auth::user());
        return view('auth.login', ['role' => 'chambeador']);
    }
    public function showLoginCliente()
    {
        if (Auth::check())
            return $this->redirectBasedOnRole(Auth::user());
        return view('auth.login', ['role' => 'cliente']);
    }
    public function showLoginChambeador()
    {
        if (Auth::check())
            return $this->redirectBasedOnRole(Auth::user());
        return view('auth.login', ['role' => 'chambeador']);
    }
    public function showRegisterCliente()
    {
        if (Auth::check())
            return $this->redirectBasedOnRole(Auth::user());
        return view('auth.register-cliente');
    }
    public function showRegisterChambeador()
    {
        if (Auth::check())
            return $this->redirectBasedOnRole(Auth::user());
        $categorias = CategoriaServicio::all();
        return view('auth.register-chambeador', compact('categorias'));
    }

    public function showRegister()
    {
        if (Auth::check())
            return $this->redirectBasedOnRole(Auth::user());
        return view('auth.register');
    }

    public function showLinkRequestForm(Request $request)
    {
        $role = $request->query('role', 'chambeador');
        return view('auth.email', compact('role'));
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'No encontramos un usuario con ese correo electrónico.']);
        }

        $status = Password::sendResetLink($request->only('email'));

        $role = $request->input('role', 'chambeador');
        return $status === Password::RESET_LINK_SENT
            ? back()->with(['status' => __($status), 'role' => $role])
            : back()->withErrors(['email' => __($status)]);
    }

    public function showResetForm(Request $request, $token = null)
    {
        return view('auth.reset-password')->with(
            ['token' => $token, 'email' => $request->email]
        );
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => [
                'required',
                'min:6',
                'confirmed',
                function ($attribute, $value, $fail) {
                    if (preg_match('/\s/', $value)) {
                        $fail('La contraseña no puede contener espacios.');
                    }
                    if (!preg_match('/[a-z]/', $value) || !preg_match('/[A-Z]/', $value) || !preg_match('/[0-9]/', $value) || !preg_match('/[^a-zA-Z\d\s]/', $value)) {
                        $fail('La contraseña debe contener al menos una minúscula, una mayúscula, un número y un carácter especial.');
                    }
                },
            ],
        ], [
            'password.min' => 'La contraseña debe tener al menos 6 caracteres.',
            'password.confirmed' => 'La confirmación de la contraseña no coincide.',
        ]);

        try {
            // Aquí Laravel verifica el token y cambia la contraseña.
            $status = Password::reset(
                $request->only('email', 'password', 'password_confirmation', 'token'),
                function ($user, $password) {
                    /** @var \App\Models\User $user */
                    // Actualizamos la tabla de credenciales manualmente
                    \App\Models\CredencialesAcceso::query()->updateOrCreate(
                        ['id_usuario' => $user->id_usuario],
                        ['password_hash' => Hash::make($password)]
                    );

                    // Forzamos el remember_token si Laravel intenta guardarlo
                    $user->setRememberToken(Str::random(60));
                    $user->save();
                }
            );
        } catch (\Exception $e) {
            return back()->withErrors(['email' => 'Error 500: ' . $e->getMessage() . ' [' . $e->getLine() . ']']);
        }

        if ($status === Password::PASSWORD_RESET) {
            $user = User::where('email', $request->email)->first();
            if ($user && $user->id_rol == 3) {
                return redirect()->route('login.cliente')->with('status', __($status));
            }
            return redirect()->route('login.chambeador')->with('status', __($status));
        }

        return back()->withErrors(['email' => [__($status)]]);
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $routeArgs = $request->input('role_view') === 'cliente' ? 'login.cliente' : 'login.chambeador';

        try {
            // 1. Buscamos al usuario por email
            /** @var \App\Models\User|null $user */
            $user = User::query()->where('email', $request->email)->first();

            if ($user) {
                if ($user->is_blocked) {
                    session(['blocked_user_id' => $user->id_usuario]);
                    return redirect()->route('cuenta.suspendida');
                }

                // 2. Buscamos su contraseña en la tabla relacional
                $credencial = CredencialesAcceso::query()->where('id_usuario', $user->id_usuario)->first();

                // 3. Verificamos el hash manualmente
                if ($credencial && Hash::check($request->password, $credencial->password_hash)) {

                    // Verificamos si ya hay una sesión en este navegador
                    if (Auth::check()) {
                        /** @var \App\Models\User $currentUser */
                        $currentUser = Auth::user();
                        if ($currentUser->id_usuario == $user->id_usuario) {
                            return back()->withInput()->withErrors(['already_logged_in' => 'Ya has iniciado sesión en otra ventana']);
                        } else {
                            return back()->withInput()->withErrors(['already_logged_in' => 'Para realizar esta acción, primero debes cerrar sesión']);
                        }
                    }

                    Auth::login($user, true); // Logueo forzado exitoso con "remember me"
                    $request->session()->regenerate();

                    // En la app nativa de Capacitor el WebView descarta las cookies
                    // de sesión con SameSite=Lax. Usamos el mismo mecanismo de token
                    // de un solo uso que Google OAuth para establecer la sesión.
                    $isNative = $request->header('X-Capacitor-Platform')
    || $request->input('_capacitor') === '1';

if ($isNative) {
    // ✅ Para login manual en WebView: guardamos sesión con token
    // y redirigimos directo al mobile-callback sin pasar por deep link.
    // El deep link solo es necesario para salir de Chrome Custom Tabs (OAuth).
    $redirect = $this->resolveRedirectPath($user, $request->input('role_view'));
    $token = \Illuminate\Support\Str::random(64);
    \Illuminate\Support\Facades\Cache::put(
        "mobile_login_{$token}",
        ['user_id' => $user->id_usuario, 'redirect' => $redirect],
        now()->addMinutes(5)
    );
    return redirect('/auth/mobile-callback?token=' . urlencode($token));
}

                    return $this->redirectBasedOnRole($user);
                }
            }

            return back()->withInput()->withErrors(['email' => 'Las credenciales no coinciden con nuestros registros.']);
        } catch (\Exception $e) {
            return back()->withInput()->withErrors(['email' => 'Error 500 Server: ' . $e->getMessage() . ' LINEA: ' . $e->getLine()]);
        }
    }

    public function resetProfile()
    {
        $user = Auth::user();

        if ($user) {
            /** @var \App\Models\User $user */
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
            'nombre_completo' => [
                'required',
                'string',
                'max:255',
                function ($attribute, $value, $fail) {
                    // Normalizamos el valor de la petición: minúsculas y sin acentos
                    $normalizedInput = Str::lower(Str::ascii($value));

                    // Buscamos en la base de datos aplicando la misma transformación
                    $exists = DB::table('usuarios_sistema')
                        ->whereRaw("LOWER(
                            REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(
                            REPLACE(REPLACE(REPLACE(REPLACE(REPLACE(
                                nombre_completo,
                            'á', 'a'), 'é', 'e'), 'í', 'i'), 'ó', 'o'), 'ú', 'u'),
                            'Á', 'A'), 'É', 'E'), 'Í', 'I'), 'Ó', 'O'), 'Ú', 'U')
                        ) = ?", [$normalizedInput])
                        ->exists();

                    if ($exists) {
                        $fail('Ya existe una cuenta con ese nombre completo. ¿Ya tienes cuenta? Intenta iniciar sesión.');
                    }
                },
            ],
            'email' => 'required|email|unique:usuarios_sistema,email',
            'password' => [
                'required',
                'min:6',
                'confirmed',
                function ($attribute, $value, $fail) {
                    if (preg_match('/\s/', $value)) {
                        $fail('La contraseña no puede contener espacios.');
                    }
                    if (!preg_match('/[a-z]/', $value) || !preg_match('/[A-Z]/', $value) || !preg_match('/[0-9]/', $value) || !preg_match('/[^a-zA-Z\d\s]/', $value)) {
                        $fail('La contraseña debe contener al menos una minúscula, una mayúscula, un número y un carácter especial.');
                    }
                },
            ],
            'role' => 'required|in:cliente,chambeador',
            'telefono' => 'required_if:role,chambeador|digits:10',
            'documento' => 'required_if:role,chambeador|file|mimes:jpg,jpeg,png|max:5120',
            'oficios' => 'required_if:role,chambeador|array|min:1',
            'oficios.*' => 'integer|exists:catalogo_servicios_oficio,id_categoria',
            'terms' => 'required|accepted',
            'ubicacion_nombre' => 'required|string|max:255',
            'coordenada_latitud' => 'required|numeric',
            'coordenada_longitud' => 'required|numeric',
        ], [
            'nombre_completo.unique' => 'Ya existe una cuenta con ese nombre completo. ¿Ya tienes cuenta? Intenta iniciar sesión.',
            'email.unique' => 'Ya existe una cuenta con ese correo electrónico.',
            'password.min' => 'La contraseña debe tener al menos 6 caracteres.',
            'password.confirmed' => 'La confirmación de la contraseña no coincide.',
            'telefono.required_if' => 'El teléfono es obligatorio para chambeadores.',
            'documento.required_if' => 'Debes subir tu documento de identidad.',
            'documento.mimes' => 'El documento debe ser un archivo de tipo: jpg, jpeg, png.',
            'documento.max' => 'El archivo no debe pesar más de 5MB.',
            'oficios.required_if' => 'Debes seleccionar al menos un oficio.',
            'oficios.min' => 'Debes seleccionar al menos un oficio.',
            'ubicacion_nombre.required' => 'La ubicación es obligatoria.',
            'coordenada_latitud.required' => 'Las coordenadas son obligatorias.',
        ]);

        DB::beginTransaction();
        try {
            // Determine primary oficio name (for backward-compat column)
            $primerOficioNombre = null;
            if ($validated['role'] === 'chambeador' && !empty($validated['oficios'])) {
                $cat = CategoriaServicio::find($validated['oficios'][0]);
                $primerOficioNombre = $cat?->nombre_servicio;
            }

            /** @var \App\Models\User $user */
            $user = User::query()->create([
                'nombre_completo' => $validated['nombre_completo'],
                'email'           => $validated['email'],
                'telefono_movil'  => $validated['telefono'] ?? null,
                'oficio'          => $primerOficioNombre,
                'id_rol'          => $roleMap[$validated['role']],
                'ubicacion_nombre' => $validated['ubicacion_nombre'],
                'coordenada_latitud' => $validated['coordenada_latitud'],
                'coordenada_longitud' => $validated['coordenada_longitud'],
                'fecha_registro'  => now(),
            ]);

            CredencialesAcceso::query()->create([
                'id_usuario'    => $user->id_usuario,
                'password_hash' => Hash::make($validated['password']),
            ]);

            // Insert all selected oficios into the pivot table
            if ($validated['role'] === 'chambeador' && !empty($validated['oficios'])) {
                foreach ($validated['oficios'] as $catId) {
                    TecnicoOficio::create([
                        'id_usuario'  => $user->id_usuario,
                        'id_categoria' => $catId,
                    ]);
                }
            }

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
            Auth::login($user, true); // Logueo con "remember me"

            // Si es chambeador, flujo normal (tiene su propio sistema KYC)
            if ($validated['role'] === 'cliente') {
                $user->sendEmailVerificationNotification();
                return redirect()->route('verification.notice');
            }
            return $this->redirectBasedOnRole($user);

        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al registrar: ' . $e->getMessage())->withInput();
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->has('redirect_to')) {
            return redirect($request->input('redirect_to'));
        }
        return redirect()->route('login');
    }

    public function redirectToGoogle(Request $request)
    {
        // Limpiamos sesiones residuales (por si las hay, aunque ya no dependeremos de ellas)
        session()->forget(['google_auth_role', 'google_auth_action', 'google_auth_user', 'google_auth_existing_user_id']);
        
        $role = $request->input('role', 'cliente');
        $action = $request->input('action', 'login');
        $isCapacitor = $request->input('capacitor') == '1';

        // Guardamos el rol e intención en sesión como respaldo confiable
        // (el parámetro 'state' de OAuth puede llegar alterado o vacío)
        session([
            'google_intent_role'   => $role,
            'google_intent_action' => $action,
        ]);

        // Codificamos la intención en base64 para que sobreviva el ida y vuelta de Chrome Custom Tabs
        $statePayload = base64_encode(json_encode([
            'role' => $role, 
            'action' => $action,
            'capacitor' => $isCapacitor
        ]));

        /** @var \Laravel\Socialite\Two\GoogleProvider $driver */
        $driver = Socialite::driver('google')->stateless();
        
        // Inyectamos nuestro estado persistente
        $driver->with(['state' => $statePayload]);

        if ($action === 'register') {
            $driver->with(['prompt' => 'select_account consent']);
        }
        
        return $driver->redirect();
    }

    public function handleGoogleCallback(Request $request)
    {
        try {

            $stateParam = $request->input('state');
            $metadata = $stateParam ? json_decode(base64_decode($stateParam), true) : [];

            // Si el state no se pudo decodificar correctamente, usamos la sesión como respaldo
            // Esto evita que el rol quede como 'cliente' por defecto cuando se registra un chambeador
            $intentRole = $metadata['role'] ?? session('google_intent_role', 'cliente');
            $authAction = $metadata['action'] ?? session('google_intent_action', 'login');
            $isCapacitor = !empty($metadata['capacitor']);

            // Limpiamos los valores de respaldo de la sesión una vez leídos
            session()->forget(['google_intent_role', 'google_intent_action']);

            Log::info('Google Auth Callback Received', [
                'has_state'    => !empty($stateParam),
                'role_intent'  => $intentRole,
                'action_intent' => $authAction,
                'is_capacitor' => $isCapacitor
            ]);

            /** @var \Laravel\Socialite\Two\GoogleProvider $driver */
            $driver = Socialite::driver('google')->stateless();

            if (app()->environment('local')) {
                $driver->setHttpClient(new \GuzzleHttp\Client(['verify' => false]));
            }

            $googleUser = $driver->user();

            /** @var \App\Models\User|null $user */
            $user = User::query()->where('google_id', $googleUser->getId())
                ->orWhere('email', $googleUser->getEmail())
                ->first();

            // Si es web estandar (no Capacitor) y ya esta autenticado, mandamos error.
            // Si ES Capacitor, ignoramos colisiones de sesion de Chrome Custom Tabs
            // porque la cookie de Chrome no estara en el WebView de todos modos.
            if (!$isCapacitor && Auth::check()) {
                /** @var \App\Models\User $currentUser */
                $currentUser = Auth::user();
                $isSameUser = false;

                if ($user && $currentUser->id_usuario == $user->id_usuario) {
                    $isSameUser = true;
                }

                $loginRoute = $intentRole === 'chambeador' ? 'login.chambeador' : 'login.cliente';

                if ($isSameUser) {
                    return redirect()->route($loginRoute)->withErrors(['already_logged_in' => 'Ya has iniciado sesión en otra ventana']);
                } else {
                    return redirect()->route($loginRoute)->withErrors(['already_logged_in' => 'Para realizar esta acción, primero debes cerrar sesión']);
                }
            }

            if ($user) {
                if ($user->is_blocked) {
                    session(['blocked_user_id' => $user->id_usuario]);
                    return redirect()->route('cuenta.suspendida');
                }

                if (!$user->google_id) {
                    $user->update(['google_id' => $googleUser->getId(), 'avatar' => $googleUser->getAvatar()]);
                }
                if ($intentRole === 'chambeador' && $user->id_rol == 3) {
                    session(['google_auth_user' => ['id' => $googleUser->getId(), 'name' => $googleUser->getName(), 'email' => $googleUser->getEmail(), 'avatar' => $googleUser->getAvatar()]]);
                    session(['google_auth_existing_user_id' => $user->id_usuario]);
                    // Guardar flag de Capacitor para que el flujo de registro sepa
                    // que debe devolver al usuario al WebView vía deep link
                    if ($isCapacitor) {
                        session(['google_auth_capacitor' => true]);
                    }
                    return redirect()->route('register.chambeador.complete');
                }
                // En Capacitor NO usamos remember=true, porque el cookie "remember"
                // almacena un password_hash vacío (usuarios Google no tienen password),
                // y authenticateSessions() interpreta eso como sesión inválida → logout.
                if ($isCapacitor) {
                    Auth::login($user); // Sin remember cookie
                    return $this->mobileRedirect($user, $intentRole);
                }

                Auth::login($user, true); // Web: con "remember me"
                return redirect($this->resolveRedirectPath($user, $intentRole));
            } else {
                // Usuario NUEVO — guardar datos de Google en sesión para el formulario
                // de completar registro. Todo esto ocurre en Chrome Custom Tabs.
                $googleData = ['id' => $googleUser->getId(), 'name' => $googleUser->getName(), 'email' => $googleUser->getEmail(), 'avatar' => $googleUser->getAvatar()];
                session(['google_auth_user' => $googleData]);

                // Guardar flag de Capacitor para que al completar el registro,
                // el sistema sepa que debe volver al WebView vía deep link
                if ($isCapacitor) {
                    session(['google_auth_capacitor' => true]);
                }

                if ($intentRole === 'chambeador') {
                    return redirect()->route('register.chambeador.complete');
                }
                return redirect()->route('register.cliente.complete');
            }
        } catch (\Exception $e) {
            Log::error('Google Auth Failed: ' . $e->getMessage(), [
                'trace'        => $e->getTraceAsString(),
                'is_capacitor' => $isCapacitor ?? false,
            ]);
            return redirect()->route('login')->withErrors(['email' => 'Error al iniciar sesión con Google. Inténtalo de nuevo.']);
        }
    }

    /**
     * Mobile Token Handshake (DEFINITIVO)
     *
     * Genera un token de un solo uso (5 min) y crea un HTML estático con un
     * intent directo al Custom URL Scheme de la app (com.chambitas.app://).
     *
     * En lugar de un HTTP 302 (que Chrome Custom Tabs suele bloquear),
     * esto fuerza a Android a resolver el intent local y devolver el control al nativo.
     */
    protected function mobileRedirect($user, $intentRole = null)
    {
        $redirect = $this->resolveRedirectPath($user, $intentRole);
        $token = \Illuminate\Support\Str::random(64);

        \Illuminate\Support\Facades\Cache::put(
            "mobile_login_{$token}",
            ['user_id' => $user->id_usuario, 'redirect' => $redirect],
            now()->addMinutes(5)
        );

        // Custom scheme: Chrome Custom Tab no puede abrirlo → Android dispara intent
        // → appUrlOpen en el WebView nativo con com.chambitas.app://auth?token=XXX
        $deepLink    = 'com.chambitas.app://auth?token=' . urlencode($token);
        // Fallback: si el custom scheme no funciona, el usuario puede tocar el botón
        $callbackUrl = '/auth/mobile-callback?token=' . urlencode($token);

        Log::info('Mobile Redirect generado', [
            'user_id'   => $user->id_usuario,
            'deep_link' => $deepLink,
        ]);

        return response(<<<HTML
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <title>Chambitas - Autenticando...</title>
            <script>
                // Intenta disparar el intent del custom scheme.
                // Chrome Custom Tab no puede cargarlo → Android lo intercepta
                // → appUrlOpen en el WebView → extraemos token → mobile-callback
                try {
                    window.location.href = '{$deepLink}';
                } catch(e) {
                    console.error('Deep link error:', e);
                }
            </script>
            <style>
                body { margin:0; min-height:100vh; display:flex; flex-direction:column; align-items:center; justify-content:center; background:#1a1a2e; color:white; font-family:sans-serif; text-align:center; padding:20px; }
                .spinner { width:48px; height:48px; border:4px solid rgba(255,255,255,0.2); border-top-color:#EAB308; border-radius:50%; animation:spin .8s linear infinite; margin-bottom:24px; }
                @keyframes spin { to { transform:rotate(360deg); } }
                .btn { display:inline-block; margin-top:20px; padding:12px 24px; background:#EAB308; color:#000; border-radius:8px; font-weight:bold; text-decoration:none; }
            </style>
        </head>
        <body>
            <div class="spinner"></div>
            <h2>¡Autenticación exitosa!</h2>
            <p>Abriendo Chambitas...</p>
            <a href="{$callbackUrl}" class="btn">Si no abre automáticamente, toca aquí</a>
        </body>
        </html>
HTML
        );
    }

    /**
     * Intercambia el token temporal por una sesión real en el WebView.
     * Esta ruta es pública y es capturada por Android App Links o Axios.
     */
    public function mobileCallback(\Illuminate\Http\Request $request)
    {
        $token = $request->input('token');

        if (!$token) {
            Log::warning('Mobile Callback: Token no provisto');
            return $request->wantsJson()
                ? response()->json(['error' => 'Token no provisto'], 400)
                : redirect()->route('login');
        }

        $data = \Illuminate\Support\Facades\Cache::get("mobile_login_{$token}");

        if (!$data) {
            Log::warning('Mobile Callback: Token expirado o inválido', ['token_prefix' => substr($token, 0, 8)]);
            return $request->wantsJson()
                ? response()->json(['error' => 'El enlace de acceso ha expirado o es inválido.'], 400)
                : redirect()->route('login')->withErrors(['email' => 'El enlace de acceso ha expirado. Por favor inicia sesión nuevamente.']);
        }

        $user = User::find($data['user_id']);
        if (!$user) {
            Log::error('Mobile Callback: Usuario no encontrado', ['user_id' => $data['user_id']]);
            return $request->wantsJson()
                ? response()->json(['error' => 'Usuario no encontrado.'], 404)
                : redirect()->route('login');
        }

        // Consumir el token (un solo uso)
        \Illuminate\Support\Facades\Cache::forget("mobile_login_{$token}");

        // CRÍTICO: NO usar remember=true en móvil.
        // El cookie "remember" almacena el password_hash del usuario.
        // Los usuarios Google no tienen password → hash vacío → authenticateSessions()
        // interpreta un hash vacío como sesión comprometida y hace logout.
        Auth::login($user);

        // Regenerar la sesión para asegurar un ID de sesión fresco en el WebView
        $request->session()->regenerate();

        // Almacenar manualmente el password_hash en la sesión para que
        // authenticateSessions() no invalide la sesión en requests posteriores.
        // Para usuarios Google (sin password), getAuthPassword() devuelve null,
        // y el middleware compara null === null → pasa correctamente.
        $request->session()->put(
            'password_hash_' . Auth::getDefaultDriver(),
            $user->getAuthPassword()
        );

        Log::info('Mobile Callback: Sesión creada exitosamente', [
            'user_id'  => $user->id_usuario,
            'redirect' => $data['redirect'],
        ]);

        if ($request->wantsJson()) {
            return response()->json(['success' => true, 'redirect_url' => $data['redirect']]);
        }

        // CRÍTICO: Devolver HTML con JS redirect en vez de 302.
        // Algunos WebView NO persisten las cookies del Set-Cookie header en redirects 302.
        // Con HTML 200, el WebView guarda la cookie de sesión ANTES de que JS navegue.
        $redirectUrl = $data['redirect'];
        return response(<<<HTML
        <!DOCTYPE html>
        <html lang="es">
        <head>
            <meta charset="utf-8">
            <meta name="viewport" content="width=device-width, initial-scale=1">
            <title>Chambitas</title>
            <style>
                body { margin:0; min-height:100vh; display:flex; flex-direction:column; align-items:center; justify-content:center; background:#1a1a2e; color:white; font-family:sans-serif; text-align:center; }
                .spinner { width:48px; height:48px; border:4px solid rgba(255,255,255,0.2); border-top-color:#EAB308; border-radius:50%; animation:spin .8s linear infinite; margin-bottom:24px; }
                @keyframes spin { to { transform:rotate(360deg); } }
            </style>
        </head>
        <body>
            <div class="spinner"></div>
            <p>Cargando...</p>
            <script>
                setTimeout(function() {
                    window.location.replace('{$redirectUrl}');
                }, 500);
            </script>
        </body>
        </html>
        HTML);
    }

    protected function resolveRedirectPath($user, $intentRole = null)
    {
        if ($user->id_rol == 2 && $intentRole == 'cliente')
            return route('cliente.mis-solicitudes');
        if ($user->id_rol == 2)
            return route('chambeador.dashboard');
        if ($user->id_rol == 3)
            return route('cliente.mis-solicitudes');
        if ($user->id_rol == 1)
            return route('admin.dashboard');
        return url('/');
    }

    public function showCompleteChambeadorRegister()
    {
        if (!session()->has('google_auth_user'))
            return redirect()->route('login');
        $googleUser = (object) session('google_auth_user');
        $categorias = CategoriaServicio::all();
        return view('auth.complete-register', ['googleUser' => $googleUser, 'categorias' => $categorias]);
    }

    public function completeChambeadorRegister(Request $request)
    {
        if (!session()->has('google_auth_user'))
            return redirect()->route('login');
        $googleUser = (object) session('google_auth_user');
        $validated = $request->validate([
            'telefono' => 'required|digits:10',
            'documento' => 'required|file|mimes:jpg,jpeg,png|max:5120',
            'oficios' => 'required|array|min:1',
            'oficios.*' => 'integer|exists:catalogo_servicios_oficio,id_categoria',
            'ubicacion_nombre' => 'required|string|max:255',
            'coordenada_latitud' => 'required|numeric',
            'coordenada_longitud' => 'required|numeric',
        ], [
            'oficios.required' => 'Debes seleccionar al menos un oficio.',
            'oficios.min'      => 'Debes seleccionar al menos un oficio.',
            'ubicacion_nombre.required' => 'La ubicación es obligatoria.',
            'coordenada_latitud.required' => 'Las coordenadas son obligatorias.',
        ]);

        DB::beginTransaction();
        try {
            // Determine primary oficio name for backward compat
            $primerCat = CategoriaServicio::find($validated['oficios'][0] ?? null);
            $primerOficioNombre = $primerCat?->nombre_servicio;

            /** @var \App\Models\User|null $user */
            $user = session()->has('google_auth_existing_user_id')
                ? User::query()->lockForUpdate()->find(session('google_auth_existing_user_id'))
                : null;

            if ($user) {
                $user->update([
                    'telefono_movil' => $validated['telefono'],
                    'oficio'         => $primerOficioNombre,
                    'id_rol'         => 2,
                    'ubicacion_nombre' => $validated['ubicacion_nombre'],
                    'coordenada_latitud' => $validated['coordenada_latitud'],
                    'coordenada_longitud' => $validated['coordenada_longitud'],
                ]);
            } else {
                /** @var \App\Models\User $user */
                $user = User::query()->create([
                    'nombre_completo'  => $googleUser->name,
                    'email'            => $googleUser->email,
                    'telefono_movil'   => $validated['telefono'],
                    'google_id'        => $googleUser->id,
                    'avatar'           => $googleUser->avatar,
                    'oficio'           => $primerOficioNombre,
                    'id_rol'           => 2,
                    'ubicacion_nombre' => $validated['ubicacion_nombre'],
                    'coordenada_latitud' => $validated['coordenada_latitud'],
                    'coordenada_longitud' => $validated['coordenada_longitud'],
                    'email_verified_at' => now(),
                    'fecha_registro'   => now(),
                ]);
            }

            // Sync oficios pivot: delete old, insert new
            TecnicoOficio::where('id_usuario', $user->id_usuario)->delete();
            foreach ($validated['oficios'] as $catId) {
                TecnicoOficio::create([
                    'id_usuario'  => $user->id_usuario,
                    'id_categoria' => $catId,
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

            // Detectar si el flujo viene de Capacitor (Chrome Custom Tabs)
            $isCapacitor = session('google_auth_capacitor', false);
            session()->forget(['google_auth_user', 'google_auth_role', 'google_auth_existing_user_id', 'google_auth_capacitor']);

            if ($isCapacitor) {
                // En Capacitor: NO usar remember, y devolver al WebView vía deep link.
                // Chrome Custom Tabs no comparte sesión con el WebView,
                // así que usamos el mecanismo de token para pasar la autenticación.
                Auth::login($user);
                return $this->mobileRedirect($user);
            }

            Auth::login($user, true); // Web: con "remember me"
            return $this->redirectBasedOnRole($user);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al completar registro: ' . $e->getMessage());
        }
    }

    public function showCompleteClienteRegister()
    {
        if (!session()->has('google_auth_user'))
            return redirect()->route('login.cliente');
        $googleUser = (object) session('google_auth_user');
        return view('auth.complete-register-cliente', ['googleUser' => $googleUser]);
    }

    public function completeClienteRegister(Request $request)
    {
        if (!session()->has('google_auth_user'))
            return redirect()->route('login.cliente');
        
        $googleUser = (object) session('google_auth_user');
        
        $validated = $request->validate([
            'telefono' => 'required|digits:10',
            'ubicacion_nombre' => 'required|string|max:255',
            'coordenada_latitud' => 'required|numeric',
            'coordenada_longitud' => 'required|numeric',
            'terms' => 'required|accepted',
        ], [
            'telefono.required' => 'El teléfono es obligatorio.',
            'telefono.digits' => 'El teléfono debe tener exactamente 10 números.',
            'ubicacion_nombre.required' => 'Debes obtener tu ubicación presionando el botón "Obtener".',
            'terms.required' => 'Debes aceptar los Términos y Condiciones.',
            'terms.accepted' => 'Debes aceptar los Términos y Condiciones.',
        ]);

        DB::beginTransaction();
        try {
            /** @var \App\Models\User $user */
            $user = User::query()->create([
                'nombre_completo' => $googleUser->name,
                'email' => $googleUser->email,
                'telefono_movil' => $validated['telefono'],
                'ubicacion_nombre' => $validated['ubicacion_nombre'],
                'coordenada_latitud' => $validated['coordenada_latitud'],
                'coordenada_longitud' => $validated['coordenada_longitud'],
                'google_id' => $googleUser->id,
                'avatar' => $googleUser->avatar,
                'id_rol' => 3, // Cliente
                'email_verified_at' => now(), // Verificado automáticamente por Google
                'fecha_registro' => now(),
            ]);

            DB::commit();

            // Detectar si el flujo viene de Capacitor (Chrome Custom Tabs)
            $isCapacitor = session('google_auth_capacitor', false);
            session()->forget(['google_auth_user', 'google_auth_capacitor']);

            if ($isCapacitor) {
                // En Capacitor: devolver al WebView vía deep link.
                // El formulario de registro corrió en Chrome Custom Tabs,
                // ahora necesitamos pasar la sesión al WebView nativo.
                Auth::login($user);
                return $this->mobileRedirect($user);
            }

            Auth::login($user, true); // Web: con "remember me"
            return $this->redirectBasedOnRole($user);
        } catch (\Exception $e) {
            DB::rollBack();
            return back()->with('error', 'Error al completar registro: ' . $e->getMessage());
        }
    }

    protected function redirectBasedOnRole($user, $intentRole = null)
    {
        if ($user->id_rol == 2 && $intentRole == 'cliente')
            return redirect()->route('cliente.mis-solicitudes');
        if ($user->id_rol == 2)
            return redirect()->route('chambeador.dashboard');
        if ($user->id_rol == 3)
            return redirect()->route('cliente.mis-solicitudes');
        if ($user->id_rol == 1)
            return redirect()->route('admin.dashboard');
        return redirect('/');
    }
}