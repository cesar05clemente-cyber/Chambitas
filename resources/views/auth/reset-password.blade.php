@extends('layouts.guest')

@section('content')
<div class="flex-1 flex items-center justify-center p-4">
    <div class="w-full max-w-md bg-white p-8 rounded-xl shadow-lg border border-gray-200">
        <h2 class="text-2xl font-bold text-gray-800 mb-6 text-center">Nueva Contraseña</h2>
        
        <form method="POST" action="{{ route('password.update') }}" class="space-y-6">
            @csrf
            <input type="hidden" name="token" value="{{ $token }}">
            <input type="hidden" name="email" value="{{ $email }}">

            @error('email')
                <div class="p-3 bg-red-100 border border-red-200 rounded-xl text-red-700 text-sm mb-4">
                    {{ $message }}
                </div>
            @enderror

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-2">Nueva Contraseña</label>
                <input type="password" name="password" required 
                    oninput="this.value = this.value.replace(/\s/g, '')"
                    class="w-full px-4 py-3 bg-gray-100 rounded-xl focus:ring-2 focus:ring-blue-600 outline-none @error('password') ring-2 ring-red-500 @enderror">
                @error('password')
                    <p class="text-red-600 text-xs mt-1 font-medium">{{ $message }}</p>
                @enderror
                
                <div class="mt-4 p-3 bg-blue-50 border border-blue-100 rounded-xl">
                    <p class="text-[11px] text-blue-700 font-semibold mb-1 uppercase tracking-wider">Requisitos de seguridad:</p>
                    <ul class="text-[11px] text-blue-600 space-y-1">
                        <li class="flex items-center gap-1"><i data-lucide="check-circle-2" class="w-3 h-3"></i> Mínimo 6 caracteres</li>
                        <li class="flex items-center gap-1"><i data-lucide="check-circle-2" class="w-3 h-3"></i> Sin espacios</li>
                        <li class="flex items-center gap-1"><i data-lucide="check-circle-2" class="w-3 h-3"></i> Al menos una mayúscula y una minúscula</li>
                        <li class="flex items-center gap-1"><i data-lucide="check-circle-2" class="w-3 h-3"></i> Al menos un número y un símbolo</li>
                    </ul>
                </div>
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