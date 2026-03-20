@extends('layouts.guest')

@section('content')
<div class="flex-1 flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white p-8 rounded-xl shadow-lg border border-gray-200">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Nueva Contraseña</h2>
        
        <form method="POST" action="{{ route('password.update') }}" class="space-y-6">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <input type="hidden" name="email" value="{{ $email }}">

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nueva Contraseña</label>
                <input type="password" name="password" required 
                    oninput="this.value = this.value.replace(/\s/g, '')"
                    class="w-full px-4 py-3 bg-gray-100 rounded-xl focus:ring-2 focus:ring-blue-600 outline-none">
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Confirmar Contraseña</label>
                <input type="password" name="password_confirmation" required 
                    oninput="this.value = this.value.replace(/\s/g, '')"
                    class="w-full px-4 py-3 bg-gray-100 rounded-xl focus:ring-2 focus:ring-blue-600 outline-none">
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl transition-all">
                Restablecer Contraseña
            </button>
        </form>
    </div>
</div>
@endsection