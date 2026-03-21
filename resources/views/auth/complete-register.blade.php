@extends('layouts.guest')

@section('title', 'Completar Registro - Chambitas')

@push('styles')
    <style>
        .bg-chambitas-yellow { background-color: #FBBF24; }
    </style>
@endpush

@section('content')
    <div class="flex-1 flex items-center justify-center p-4">
        <div class="bg-white w-full max-w-lg rounded-3xl shadow-xl p-8 md:p-12 relative overflow-hidden">
            <div class="absolute top-0 left-0 w-full h-2 bg-chambitas-yellow"></div>

            <div class="text-center mb-8">
                <h1 class="text-2xl font-black text-gray-900 tracking-tight">
                    ¡Casi listo, {{ $googleUser->name }}!
                </h1>
                <p class="text-gray-500 mt-2">Para ser Chambeador, necesitamos validar tu identidad.</p>
            </div>

            <form method="POST" action="{{ route('register.chambeador.complete.store') }}" enctype="multipart/form-data" class="space-y-6">
                @csrf

                <!-- Phone -->
                <div>
                    <label class="block text-gray-700 font-bold mb-2 text-sm">Teléfono Celular (10 dígitos)</label>
                    <input type="tel" name="telefono" required pattern="[0-9]{10}" maxlength="10" minlength="10" oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                        class="w-full px-4 py-3 bg-gray-50 rounded-xl border border-gray-200 focus:ring-2 focus:ring-yellow-400 outline-none transition-all"
                        placeholder="ej. 5512345678">
                     @error('telefono') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <!-- Oficios (Multi-Select Checkbox Grid) -->
                <div>
                    <label class="block text-gray-700 font-bold mb-2 text-sm">Oficios (selecciona los que dominas)</label>
                    @error('oficios')
                        <p class="text-red-500 text-xs mb-2 font-semibold">{{ $message }}</p>
                    @enderror
                    @php
                        $iconMap = [
                            'Plomeria'    => ['icon'=>'droplets',   'color'=>'#0284C7','bg'=>'#e0f2fe'],
                            'Electricidad'=> ['icon'=>'zap',        'color'=>'#D97706','bg'=>'#fef3c7'],
                            'Carpinteria' => ['icon'=>'hammer',     'color'=>'#92400E','bg'=>'#fef4e4'],
                            'Albañileria' => ['icon'=>'layers',     'color'=>'#475569','bg'=>'#f1f5f9'],
                            'Pintura'     => ['icon'=>'paintbrush', 'color'=>'#7C3AED','bg'=>'#ede9fe'],
                            'Jardineria'  => ['icon'=>'leaf',       'color'=>'#16A34A','bg'=>'#dcfce7'],
                            'Limpieza'    => ['icon'=>'sparkles',   'color'=>'#EC4899','bg'=>'#fce7f3'],
                            'Mecanica'    => ['icon'=>'wrench',     'color'=>'#EA580C','bg'=>'#fff0e6'],
                            'Tecnologia'  => ['icon'=>'monitor',    'color'=>'#0D9488','bg'=>'#ccfbf1'],
                            'Herreria'    => ['icon'=>'settings',   'color'=>'#64748B','bg'=>'#f8fafc'],
                            'Cerrajeria'  => ['icon'=>'key-round',  'color'=>'#B45309','bg'=>'#fef9c3'],
                        ];
                        $oldOficios = old('oficios', []);
                    @endphp
                    <div class="grid grid-cols-3 gap-2.5">
                        @foreach($categorias as $cat)
                            @php
                                $cfg = $iconMap[$cat->nombre_servicio] ?? ['icon'=>'briefcase','color'=>'#6B7280','bg'=>'#F3F4F6'];
                                $isChecked = in_array($cat->id_categoria, array_map('intval', (array)$oldOficios));
                            @endphp
                            <label for="cof_{{ $cat->id_categoria }}"
                                class="cof-card cursor-pointer rounded-xl border-2 p-2.5 flex flex-col items-center gap-1.5 transition-all select-none bg-gray-50
                                       {{ $isChecked ? 'border-yellow-400 ring-2 ring-yellow-300 bg-yellow-50' : 'border-gray-200 hover:border-yellow-300' }}">
                                <input type="checkbox"
                                    id="cof_{{ $cat->id_categoria }}"
                                    name="oficios[]"
                                    value="{{ $cat->id_categoria }}"
                                    class="sr-only cof-checkbox"
                                    {{ $isChecked ? 'checked' : '' }}>
                                <div class="w-9 h-9 rounded-full flex items-center justify-center" style="background:{{ $cfg['bg'] }}">
                                    <i data-lucide="{{ $cfg['icon'] }}" class="w-4 h-4" style="color:{{ $cfg['color'] }}"></i>
                                </div>
                                <span class="text-[10px] font-semibold text-center text-gray-700 leading-tight">{{ $cat->nombre_servicio }}</span>
                            </label>
                        @endforeach
                    </div>
                    <script>
                        document.querySelectorAll('.cof-checkbox').forEach(function(cb) {
                            cb.addEventListener('change', function() {
                                var card = this.closest('.cof-card');
                                if (this.checked) {
                                    card.classList.add('border-yellow-400','ring-2','ring-yellow-300','bg-yellow-50');
                                    card.classList.remove('border-gray-200');
                                } else {
                                    card.classList.remove('border-yellow-400','ring-2','ring-yellow-300','bg-yellow-50');
                                    card.classList.add('border-gray-200');
                                }
                            });
                        });
                    </script>
                </div>

                <!-- Document Upload -->
                <div>
                    <label class="block text-gray-700 font-bold mb-2 text-sm">Foto de Identificación (INE/DNI)</label>
                    <div class="relative border-2 border-dashed border-gray-300 rounded-xl p-6 text-center hover:bg-gray-50 transition-colors cursor-pointer group overflow-hidden h-64 flex items-center justify-center">
                        <input type="file" name="documento" id="documentoInput" required accept=".jpg,.jpeg,.png" 
                            class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10">
                        
                        <!-- Placeholder -->
                        <div id="uploadPrompt" class="space-y-2 pointer-events-none transition-opacity duration-300">
                            <svg class="mx-auto h-12 w-12 text-gray-400 group-hover:text-yellow-500 transition-colors" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                            <div class="text-sm text-gray-600">
                                <span class="font-medium text-yellow-600 hover:text-yellow-500">Sube un archivo</span>
                                <span class="pl-1">o arrástralo aquí</span>
                            </div>
                            <p class="text-xs text-gray-500">PNG, JPG hasta 5MB</p>
                        </div>

                        <!-- Preview -->
                        <img id="previewImage" src="#" alt="Vista previa" class="absolute inset-0 w-full h-full object-contain p-2 hidden pointer-events-none">
                    </div>
                     @error('documento') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                </div>

                <script>
                    document.getElementById('documentoInput').addEventListener('change', function(event) {
                        const file = event.target.files[0];
                        const prompt = document.getElementById('uploadPrompt');
                        const preview = document.getElementById('previewImage');

                        if (file) {
                            if (file.type.startsWith('image/')) {
                                const reader = new FileReader();
                                reader.onload = function(e) {
                                    preview.src = e.target.result;
                                    preview.classList.remove('hidden');
                                    prompt.classList.add('opacity-0'); // Hide prompt visually but keep layout? Actually absolute positioning handles it.
                                    prompt.classList.add('hidden');
                                }
                                reader.readAsDataURL(file);
                            } else {
                                // For PDF or other files
                                preview.src = ''; 
                                preview.classList.add('hidden');
                                prompt.classList.remove('hidden');
                                // Could update text to show filename
                                prompt.querySelector('.text-gray-600').textContent = file.name;
                            }
                        }
                    });
                </script>

                <div class="pt-4">
                    <button type="submit"
                        class="w-full bg-yellow-500 hover:bg-yellow-600 text-white font-black py-4 rounded-xl shadow-lg transform active:scale-95 transition-all text-lg">
                        Finalizar Registro
                    </button>
                    <a href="{{ route('login') }}" class="block text-center mt-4 text-sm text-gray-500 hover:text-gray-800">Cancelar</a>
                </div>
            </form>
        </div>
    </div>
@endsection
