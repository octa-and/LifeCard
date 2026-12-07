<x-app-layout>

    <div class="min-h-screen bg-black text-white">

        <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">

            {{-- Bienvenida --}}
            <section class="mb-8">

                <div class="bg-gradient-to-r from-red-600 to-black rounded-2xl p-8 text-white shadow-lg border border-neutral-800">

                    <h1 class="text-3xl font-bold mb-2 text-white">
                        Bienvenido, {{ Auth::user()->name }}
                    </h1>

                    <p class="text-white">
                        Gestiona tu información médica, tus contactos de emergencia y tus dispositivos LifeCard desde un único lugar.
                    </p>

                </div>

            </section>

            {{-- Acciones rápidas --}}
            <section>

                <h2 class="text-xl font-bold text-white mb-6">
                    Acciones rápidas
                </h2>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">

                    {{-- Perfil Médico --}}
                    <a href="{{ route('perfil-medico.show') }}"
                       class="bg-neutral-900 hover:bg-neutral-800 rounded-xl shadow-sm hover:shadow-lg transition p-6 border border-neutral-800">

                        <div class="mb-4">
                            <img src="{{ asset('images/perfilmedico.png') }}" alt="Perfil" class="w-12 h-12 object-contain">
                        </div>

                        <h3 class="font-bold text-lg text-white">
                            Perfil Médico
                        </h3>

                        <p class="text-white mt-2">
                            Consulta y actualiza tu información médica.
                        </p>

                    </a>

                    {{-- Contactos --}}
                    <a href="#"
                       class="bg-neutral-900 hover:bg-neutral-800 rounded-xl shadow-sm hover:shadow-lg transition p-6 border border-neutral-800">

                        <div class="mb-4">
                            <img src="{{ asset('images/cel.png') }}" alt="Contacto" class="w-12 h-12 object-contain">
                        </div>

                        <h3 class="font-bold text-lg text-white">
                            Contactos
                        </h3>

                        <p class="text-white mt-2">
                            Gestiona tus contactos de emergencia.
                        </p>

                    </a>

                    {{-- Pulseras --}}
                    <a href="{{ route('bracelets.index') }}"
                       class="bg-neutral-900 hover:bg-neutral-800 rounded-xl shadow-sm hover:shadow-lg transition p-6 border border-neutral-800">

                        <div class="mb-4">
                            <img src="{{ asset('images/pulseranfc.png') }}" alt="Pulsera" class="w-12 h-12 object-contain">
                        </div>

                        <h3 class="font-bold text-lg text-white">
                            Mis Pulseras
                        </h3>

                        <p class="text-white mt-2">
                            Visualiza y administra tus dispositivos.
                        </p>

                    </a>
@if($bracelet)
                    {{-- Perfil Público--}}
                    <a href="{{ route('emergency.profile', $bracelet->token_publico) }}"target="_blank"
                       class="bg-neutral-900 hover:bg-neutral-800 rounded-xl shadow-sm hover:shadow-lg transition p-6 border border-neutral-800">

                        <div class="mb-4">
                            <img src="{{ asset('images/nfc.png') }}" alt="Perfil NFC" class="w-12 h-12 object-contain">
                        </div>

                        <h3 class="font-bold text-lg text-white">
                            Perfil NFC
                        </h3>

                        <p class="text-white mt-2">
                            Visualiza la información que verá un paramédico.
                        </p>

                    </a>
@endif
                </div>

            </section>

            {{-- Estado del perfil --}}
            <section class="mt-10">

                <h2 class="text-xl font-bold text-white mb-6">
                    Estado de tu cuenta
                </h2>

                <div class="bg-neutral-900 rounded-xl shadow-sm p-6 border border-neutral-800">

                    <div class="grid md:grid-cols-2 gap-6">

                        <div class="flex items-center gap-3">
                            <div class="w-3 h-3 bg-green-500 rounded-full"></div>

                            <span class="text-white">
                                Cuenta registrada correctamente
                            </span>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="w-3 h-3 bg-green-500 rounded-full"></div>

                            <span class="text-white">
                                Perfil médico completado
                            </span>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="w-3 h-3 bg-green-500 rounded-full"></div>

                            <span class="text-white">
                                Pulsera vinculada
                            </span>
                        </div>

                        <div class="flex items-center gap-3">
                            <div class="w-3 h-3 bg-green-500 rounded-full"></div>

                            <span class="text-white">
                                Sistema LifeCard activo
                            </span>
                        </div>

                    </div>

                </div>

            </section>

            {{-- Información de emergencia --}}
            <section class="mt-10">

                <h2 class="text-xl font-bold text-white mb-6">
                    Recordatorio importante
                </h2>

                <div class="bg-red-950/60 border border-red-800 rounded-xl p-6">

                    <h3 class="font-bold text-white mb-2">
                        Información accesible durante una emergencia
                    </h3>

                    <p class="text-white">
                        Cuando un profesional sanitario escanee tu pulsera LifeCard,
                        tendrá acceso a tu tipo sanguíneo, alergias, medicamentos y
                        contactos de emergencia para actuar con mayor rapidez.
                    </p>

                </div>

            </section>

        </div>

    </div>

</x-app-layout>