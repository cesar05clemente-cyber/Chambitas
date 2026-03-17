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

                <!-- Oficio -->
                 <div>
                    <label class="block text-gray-700 font-bold mb-2 text-sm">Oficio Principal</label>
                    <select name="oficio" required
                        class="w-full px-4 py-3 bg-gray-50 rounded-xl border border-gray-200 focus:ring-2 focus:ring-yellow-400 outline-none transition-all appearance-none">
                        <option value="">Selecciona tu oficio...</option>
                        <option value="Plomeria">Plomería</option>
                        <option value="Electricidad">Electricidad</option>
                        <option value="Carpinteria">Carpintería</option>
                        <option value="Albañileria">Albañilería</option>
                        <option value="Pintura">Pintura</option>
                        <option value="Jardineria">Jardinería</option>
                        <option value="Limpieza">Limpieza</option>
                        <option value="Mecanica">Mecánica</option>
                        <option value="Tecnologia">Tecnología</option>
                        <option value="Herreria">Herrería</option>
                        <option value="Cerrajeria">Cerrajería</option>
                    </select>
                    @error('oficio') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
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
