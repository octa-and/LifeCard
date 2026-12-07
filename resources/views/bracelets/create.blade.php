<x-app-layout>

    <div class="min-h-screen bg-black text-white">

        <div class="max-w-3xl mx-auto py-6 sm:py-10 px-4 sm:px-6 lg:px-8">

            {{-- Encabezado --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">

                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-red-500 mb-1">
                        LifeCard
                    </p>

                    <h1 class="text-2xl sm:text-3xl font-bold text-white">
                        Vincular Pulsera
                    </h1>

                    <p class="text-sm sm:text-base text-gray-400 mt-1">
                        Introduce el código único de tu pulsera LifeCard NFC para asociarla a tu perfil médico.
                    </p>
                </div>

                <a
                    href="{{ route('bracelets.index') }}"
                    class="w-full sm:w-auto inline-flex items-center justify-center bg-[#1b1b1b] hover:bg-neutral-800 border border-white/10 text-white font-medium px-5 py-2.5 rounded-xl transition shrink-0">
                    Mis Pulseras
                </a>

            </div>

            {{-- Mensajes de error --}}
            @if ($errors->any())
                <div class="bg-red-950/60 border border-red-800 text-red-300 px-4 py-3 rounded-xl mb-6 text-sm">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Formulario --}}
            <div class="bg-[#111111] border border-white/10 rounded-2xl p-5 sm:p-8 shadow-lg">

                <form action="{{ route('bracelets.store') }}" method="POST" class="space-y-6">

                    @csrf

                    <div>

                        <label
                            for="codigo_activacion"
                            class="block text-sm font-medium text-gray-300 mb-2">
                            Código de Activación
                        </label>

                        <input
                            id="codigo_activacion"
                            type="text"
                            name="codigo_activacion"
                            value="{{ old('codigo_activacion') }}"
                            placeholder="Ejemplo: A7K9-X2P4-Z9L8"
                            required
                            class="w-full rounded-xl bg-black/70 border border-white/15 text-white placeholder-gray-500 font-mono px-4 py-3 text-sm sm:text-base focus:border-red-500 focus:ring-red-500">

                        <p class="mt-2 text-xs sm:text-sm text-gray-400">
                            Este código se encuentra asociado a tu pulsera NFC.
                        </p>

                    </div>

                    <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-2">

                        <a
                            href="{{ route('bracelets.index') }}"
                            class="w-full sm:w-auto inline-flex items-center justify-center bg-[#1b1b1b] hover:bg-neutral-800 border border-white/10 text-gray-200 font-medium px-6 py-3 rounded-xl transition">
                            Cancelar
                        </a>

                        <button
                            type="submit"
                            class="w-full sm:w-auto bg-red-600 hover:bg-red-700 text-white font-semibold px-6 py-3 rounded-xl transition shadow-sm">
                            Vincular Pulsera
                        </button>

                    </div>

                </form>

            </div>

            {{-- Información adicional --}}
            <div class="mt-6 sm:mt-8 bg-gradient-to-br from-red-950/30 to-[#111111] border border-red-800/60 rounded-2xl p-5 sm:p-6">

                <h3 class="text-base sm:text-lg font-semibold text-white mb-3">
                    ¿Qué sucede al vincular la pulsera?
                </h3>

                <ul class="space-y-2 text-sm sm:text-base text-gray-300">
                    <li class="flex items-start gap-2.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-red-500 mt-2 shrink-0"></span>
                        <span>La pulsera quedará asociada a tu cuenta.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-red-500 mt-2 shrink-0"></span>
                        <span>Podrás gestionar tu información médica desde LifeCard.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-red-500 mt-2 shrink-0"></span>
                        <span>Al escanear la pulsera se mostrará tu perfil de emergencia.</span>
                    </li>
                    <li class="flex items-start gap-2.5">
                        <span class="w-1.5 h-1.5 rounded-full bg-red-500 mt-2 shrink-0"></span>
                        <span>Podrás registrar varias pulseras en el futuro.</span>
                    </li>
                </ul>

            </div>

        </div>

    </div>

</x-app-layout>
