@extends('layouts.premium')

@section('title', 'Pago Seguro - Chambitas')

@section('header-title', 'Finalizar Compra')

@section('content')
    <div class="max-w-5xl mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8 items-start">

            <!-- Order Summary -->
            <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 dark:bg-slate-800 dark:border-slate-700">
                <h3 class="text-xl font-bold text-gray-900 mb-6 dark:text-white">Resumen de tu suscripción</h3>

                <div class="bg-gray-50 rounded-xl p-6 mb-6 dark:bg-slate-900/50">
                    <p class="text-xs text-gray-500 font-bold uppercase tracking-wider mb-2 dark:text-slate-400">PRODUCTO</p>
                    <h4 class="font-bold text-lg text-gray-900 dark:text-white">{{ $planTitle }}</h4>
                </div>

                <div class="space-y-3 mb-8 pb-8 border-b border-gray-100 dark:border-slate-700">
                    <div class="flex justify-between text-gray-600 dark:text-slate-300">
                        <span>Precio base</span>
                        <span class="font-medium">${{ number_format($base, 2) }}</span>
                    </div>
                    <div class="flex justify-between text-gray-600 dark:text-slate-300">
                        <span>IVA (16%)</span>
                        <span class="font-medium">${{ number_format($iva, 2) }}</span>
                    </div>
                </div>

                <div class="flex justify-between items-center">
                    <span class="text-gray-900 font-bold text-lg dark:text-white">Total a pagar</span>
                    <span class="text-3xl font-black text-yellow-500 dark:text-yellow-400">${{ number_format($total, 2) }}</span>
                </div>
            </div>

            <!-- Payment Method -->
            <div class="bg-white rounded-3xl p-8 shadow-sm border border-gray-100 dark:bg-slate-800 dark:border-slate-700">
                <h3 class="text-xl font-bold text-gray-900 mb-6 dark:text-white">Selecciona tu método de pago</h3>

                <form action="{{ route('chambeador.premium.process') }}" method="POST">
                    @csrf
                    <input type="hidden" name="plan" value="{{ $plan }}">

                    <button type="submit"
                        class="w-full py-4 bg-[#003087] hover:bg-[#001C64] text-white font-black rounded-xl shadow-lg transition-all transform active:scale-95 text-lg flex items-center justify-center gap-2 mb-6">
                        <!-- PayPal Icon (Simple SVG or Font Icon simulation) -->
                        <span class="italic font-bold">Pay</span><span class="italic font-bold text-[#009cde]">Pal</span>
                    </button>

                    <p class="text-xs text-center text-gray-400 leading-relaxed">
                        Tu suscripción se renovará automáticamente cada mes. Puedes cancelar en cualquier momento desde tu
                        cuenta de PayPal o tu perfil.
                    </p>
                </form>

                <!-- Security Note -->
                <div
                    class="mt-8 pt-6 border-t border-gray-100 flex items-center justify-center gap-2 text-gray-400 text-xs dark:border-slate-700 dark:text-slate-500">
                    <i data-lucide="lock" class="w-3 h-3"></i>
                    Pagos procesados de forma segura por PayPal Inc.
                </div>
            </div>

        </div>
    </div>
@endsection