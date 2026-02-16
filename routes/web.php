<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\ChambeadorController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ServiceRequestController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

/*
|--------------------------------------------------------------------------
| Rutas Públicas & Autenticación
|--------------------------------------------------------------------------
*/
Route::get('/', [AuthController::class, 'showWelcome'])->name('welcome');
Route::get('/quiero-ser-chambeador', function () {
    return view('auth.landing-chambeador');
})->name('landing.chambeador');

// Auth Routes
Route::controller(AuthController::class)->group(function () {
    Route::get('/login', 'showLogin')->name('login'); // Generic/Fallback
    Route::get('/login/cliente', 'showLoginCliente')->name('login.cliente');
    Route::get('/login/chambeador', 'showLoginChambeador')->name('login.chambeador');
    Route::post('/login', 'login'); 
    
    Route::get('/createcount', 'showRegister')->name('createcount'); // Legacy/Selection
    Route::get('/register/cliente', 'showRegisterCliente')->name('register.cliente'); 
    Route::get('/register/chambeador', 'showRegisterChambeador')->name('register.chambeador'); 
    Route::post('/register', 'register')->name('register'); 
    
    Route::get('/verification', 'showVerification')->name('verification');
    Route::post('/logout', 'logout')->name('logout'); 

    // Google Auth
    Route::get('/auth/google', 'redirectToGoogle')->name('auth.google');
    Route::get('/auth/google/callback', 'handleGoogleCallback');
});

/*
|--------------------------------------------------------------------------
| Rutas Legales
|--------------------------------------------------------------------------
*/
Route::prefix('legal')->name('legal.')->group(function () {
    Route::get('/terminos-cliente', function () {
        return view('legal.terminos-cliente');
    })->name('terminos-cliente');

    Route::get('/terminos-chambeador', function () {
        return view('legal.terminos-chambeador');
    })->name('terminos-chambeador');
});


/*
|--------------------------------------------------------------------------
| Rutas Administrador
|--------------------------------------------------------------------------
*/
Route::prefix('admin')->name('admin.')->controller(AdminController::class)->group(function () {
    Route::get('/dashboard', 'dashboard')->name('dashboard');
    Route::get('/users', 'users')->name('users');
    Route::get('/verifications', 'verifications')->name('verifications');
    Route::get('/jobs', 'jobs')->name('jobs');
    Route::get('/settings', 'settings')->name('settings');
});


/*
|--------------------------------------------------------------------------
| Rutas Chambeador
|--------------------------------------------------------------------------
| TODO: Add middleware 'auth' and 'role:worker'
*/
Route::prefix('chambeador')->name('chambeador.')->controller(ChambeadorController::class)->group(function () {
    Route::get('/dashboard', 'dashboard')->name('dashboard');

    // Gestión de Servicios (Buscar Trabajo)
    Route::get('/servicios', 'servicios')->name('servicios');
    Route::get('/servicio/{id}', 'mostrarDetalle')->name('servicio.detalle');

    // Gestión de Propuestas
    Route::get('/propuestas', 'propuestas')->name('propuestas');
    Route::get('/generarpropuesta/{id}', 'generarPropuesta')->name('generarpropuesta');
    Route::get('/modificarpropuesta/{id}', 'modificarPropuesta')->name('modificarpropuesta');

    // Perfil y Mensajes
    Route::get('/mensajes', 'mensajes')->name('mensajes');
    Route::get('/miperfil', 'miPerfil')->name('miperfil');
    Route::get('/miperfiledit', 'editarPerfil')->name('miperfiledit');

    // Aceptación (Revisar ubicación lógica)
    Route::get('/aceptarchambero', 'aceptarChambero')->name('aceptarchambero');

    // Módulo Premium
    Route::controller(\App\Http\Controllers\PremiumController::class)->name('premium.')->prefix('premium')->group(function () {
        Route::get('/planes', 'index')->name('planes');
        Route::get('/checkout', 'checkout')->name('checkout');
        Route::post('/process', 'processPayment')->name('process');
        Route::get('/success', 'success')->name('success');
    });
});


/*
|--------------------------------------------------------------------------
| Rutas Cliente
|--------------------------------------------------------------------------
| TODO: Add middleware 'auth' and 'role:client'
*/
Route::prefix('cliente')->name('cliente.')->group(function () {

    // Dashboard & Perfil (ClienteController)
    Route::controller(ClienteController::class)->group(function () {
        Route::get('/dashboard', 'dashboard')->name('dashboard');
        Route::get('/mis-solicitudes', 'misSolicitudes')->name('mis-solicitudes'); // Main View currently

        // Flujo: Contratación Directa
        Route::get('/chambitas-cercanas', 'chambitasCercanas')->name('chambitas-cercanas');
        Route::get('/chambeador/{id}', 'verPerfilChambeador')->name('chambeador-perfil');
        Route::get('/propuesta/{chambeadorId}', 'crearPropuesta')->name('crear-propuesta');

        // Flujo: Gestión de Ofertas Recibidas
        Route::get('/oferta/{solicitudId}', 'verOferta')->name('ver-oferta');

        Route::get('/mensajes', 'mensajes')->name('mensajes');
        Route::get('/perfil', 'miPerfil')->name('miperfil');
        Route::get('/perfil/editar', 'editarPerfil')->name('editar-perfil');
    });

    // Flujo: Publicación de Solicitudes (ServiceRequestController)
    Route::controller(ServiceRequestController::class)->group(function () {
        Route::get('/solicitud/crear', 'create')->name('solicitud.create');
        Route::post('/solicitud', 'store')->name('solicitud.store');
    });
});


