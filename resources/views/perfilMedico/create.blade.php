<x-app-layout>

    <div class="min-h-screen bg-black text-white">

        <div class="max-w-5xl mx-auto py-6 sm:py-10 px-4 sm:px-6 lg:px-8">

            {{-- Encabezado --}}
            <div class="mb-8">
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-red-500 mb-1">
                    LifeCard
                </p>

                <h1 class="text-2xl sm:text-3xl font-bold text-white">
                    Completa tu Perfil Médico
                </h1>

                <p class="text-sm sm:text-base text-gray-400 mt-1">
                    Esta información estará disponible en caso de emergencia al escanear tu pulsera LifeCard.
                </p>
            </div>

            {{-- Errores de validación --}}
            @if ($errors->any())
                <div class="bg-red-950/60 border border-red-800 text-red-300 px-4 py-3 rounded-xl mb-6 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('perfil-medico.store') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="space-y-6 sm:space-y-8">

                @csrf

                {{-- DATOS PERSONALES --}}
                <div class="bg-[#111111] border border-white/10 rounded-2xl p-5 sm:p-8 shadow-lg">

                    <h2 class="text-lg sm:text-xl font-semibold text-white mb-5 pb-3 border-b border-white/10">
                        Datos Personales
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">

                        <div class="sm:col-span-2">
                            <label class="block text-sm font-medium text-gray-300 mb-2">
                                Fotografía (Opcional)
                            </label>

                            <input
                                type="file"
                                name="foto"
                                accept="image/*"
                                class="w-full rounded-xl bg-black/70 border border-white/15 text-gray-300 text-sm file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-red-600 file:text-white hover:file:bg-red-700 cursor-pointer p-1.5">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">
                                Sexo
                            </label>

                            <select name="sexo"
                                class="w-full rounded-xl bg-black/70 border border-white/15 text-white px-3.5 py-2.5 text-sm sm:text-base focus:border-red-500 focus:ring-red-500 [color-scheme:dark]"
                                required>

                                <option value="">Seleccione...</option>
                                <option value="Masculino" @selected(old('sexo') === 'Masculino')>Masculino</option>
                                <option value="Femenino" @selected(old('sexo') === 'Femenino')>Femenino</option>
                                <option value="Otro" @selected(old('sexo') === 'Otro')>Otro</option>

                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">
                                Fecha de nacimiento
                            </label>

                            <input
                                type="date"
                                name="fecha_nacimiento"
                                value="{{ old('fecha_nacimiento') }}"
                                class="w-full rounded-xl bg-black/70 border border-white/15 text-white px-3.5 py-2.5 text-sm sm:text-base focus:border-red-500 focus:ring-red-500 [color-scheme:dark]"
                                required>
                        </div>

                    </div>
                </div>

                {{-- INFORMACIÓN MÉDICA --}}
                <div class="bg-[#111111] border border-white/10 rounded-2xl p-5 sm:p-8 shadow-lg">

                    <h2 class="text-lg sm:text-xl font-semibold text-white mb-5 pb-3 border-b border-white/10">
                        Información Médica
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4 sm:gap-5 mb-5">

                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">
                                Tipo de sangre
                            </label>

                            <select
                                name="tipo_sangre"
                                class="w-full rounded-xl bg-black/70 border border-white/15 text-white px-3.5 py-2.5 text-sm sm:text-base focus:border-red-500 focus:ring-red-500 [color-scheme:dark]"
                                required>

                                <option value="">Seleccione...</option>
                                @foreach(['A+', 'A-', 'B+', 'B-', 'AB+', 'AB-', 'O+', 'O-'] as $tipo)
                                    <option value="{{ $tipo }}" @selected(old('tipo_sangre') === $tipo)>{{ $tipo }}</option>
                                @endforeach

                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">
                                Estatura (cm)
                            </label>

                            <input
                                type="number"
                                step="0.01"
                                name="estatura"
                                value="{{ old('estatura') }}"
                                placeholder="Ej. 175"
                                class="w-full rounded-xl bg-black/70 border border-white/15 text-white placeholder-gray-500 px-3.5 py-2.5 text-sm sm:text-base focus:border-red-500 focus:ring-red-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">
                                Peso (kg)
                            </label>

                            <input
                                type="number"
                                step="0.01"
                                name="peso"
                                value="{{ old('peso') }}"
                                placeholder="Ej. 70"
                                class="w-full rounded-xl bg-black/70 border border-white/15 text-white placeholder-gray-500 px-3.5 py-2.5 text-sm sm:text-base focus:border-red-500 focus:ring-red-500">
                        </div>

                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">

                        <div>
                            <label class="block text-sm font-medium text-red-400 mb-2">
                                Alergias
                            </label>

                            <textarea
                                name="alergias"
                                rows="3"
                                placeholder="Ej. Penicilina, mariscos..."
                                class="w-full rounded-xl bg-black/70 border border-red-800/70 text-white placeholder-gray-500 px-3.5 py-2.5 text-sm sm:text-base focus:border-red-500 focus:ring-red-500">{{ old('alergias') }}</textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">
                                Condiciones médicas
                            </label>

                            <textarea
                                name="condiciones_medicas"
                                rows="3"
                                placeholder="Ej. Diabetes, hipertensión, asma..."
                                class="w-full rounded-xl bg-black/70 border border-white/15 text-white placeholder-gray-500 px-3.5 py-2.5 text-sm sm:text-base focus:border-red-500 focus:ring-red-500">{{ old('condiciones_medicas') }}</textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">
                                Medicamentos que consume
                            </label>

                            <textarea
                                name="medicamentos"
                                rows="3"
                                placeholder="Ej. Metformina 850 mg..."
                                class="w-full rounded-xl bg-black/70 border border-white/15 text-white placeholder-gray-500 px-3.5 py-2.5 text-sm sm:text-base focus:border-red-500 focus:ring-red-500">{{ old('medicamentos') }}</textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-2">
                                Condiciones especiales
                            </label>

                            <textarea
                                name="condiciones_especiales"
                                rows="3"
                                placeholder="Ej. Usa marcapasos, prótesis..."
                                class="w-full rounded-xl bg-black/70 border border-white/15 text-white placeholder-gray-500 px-3.5 py-2.5 text-sm sm:text-base focus:border-red-500 focus:ring-red-500">{{ old('condiciones_especiales') }}</textarea>
                        </div>

                    </div>

                </div>

                {{-- CONTACTOS DE EMERGENCIA --}}
                <div class="bg-[#111111] border border-white/10 rounded-2xl p-5 sm:p-8 shadow-lg">

                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-5 pb-3 border-b border-white/10">
                        <h2 class="text-lg sm:text-xl font-semibold text-white">
                            Contactos de Emergencia
                        </h2>

                        <p class="text-xs sm:text-sm text-gray-400">
                            Puede registrar hasta 4 contactos.
                        </p>
                    </div>

                    <div class="space-y-4">
                        @for($i = 1; $i <= 4; $i++)

                            <div class="bg-[#1b1b1b] border border-white/10 rounded-xl p-4 sm:p-5">

                                <h3 class="font-semibold text-white mb-4 text-sm sm:text-base">
                                    Contacto {{ $i }}
                                </h3>

                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">

                                    <div>
                                        <label class="block text-sm text-gray-300 mb-2">
                                            Nombre
                                        </label>

                                        <input
                                            type="text"
                                            name="contactos[{{ $i }}][nombre]"
                                            value="{{ old("contactos.$i.nombre") }}"
                                            placeholder="Nombre completo"
                                            class="w-full rounded-xl bg-black/70 border border-white/15 text-white placeholder-gray-500 px-3.5 py-2.5 text-sm sm:text-base focus:border-red-500 focus:ring-red-500">
                                    </div>

                                    <div>
                                        <label class="block text-sm text-gray-300 mb-2">
                                            Teléfono
                                        </label>

                                        <input
                                            type="text"
                                            name="contactos[{{ $i }}][telefono]"
                                            value="{{ old("contactos.$i.telefono") }}"
                                            placeholder="Ej. 55 1234 5678"
                                            class="w-full rounded-xl bg-black/70 border border-white/15 text-white placeholder-gray-500 px-3.5 py-2.5 text-sm sm:text-base focus:border-red-500 focus:ring-red-500">
                                    </div>

                                    <div class="sm:col-span-2 lg:col-span-1">
                                        <label class="block text-sm text-gray-300 mb-2">
                                            Parentesco
                                        </label>

                                        <input
                                            type="text"
                                            name="contactos[{{ $i }}][parentesco]"
                                            value="{{ old("contactos.$i.parentesco") }}"
                                            placeholder="Ej. Madre, Pareja..."
                                            class="w-full rounded-xl bg-black/70 border border-white/15 text-white placeholder-gray-500 px-3.5 py-2.5 text-sm sm:text-base focus:border-red-500 focus:ring-red-500">
                                    </div>

                                </div>

                            </div>

                        @endfor
                    </div>

                </div>

                <div class="flex justify-end pt-2">

                    <button
                        type="submit"
                        class="w-full sm:w-auto bg-red-600 hover:bg-red-700 text-white font-semibold px-7 py-3 rounded-xl transition shadow-sm">
                        Guardar Perfil Médico
                    </button>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>
