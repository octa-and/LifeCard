<x-app-layout>

    <div class="min-h-screen bg-black text-white">

        <div class="max-w-7xl mx-auto py-6 sm:py-10 px-4 sm:px-6 lg:px-8">

            {{-- Encabezado --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">

                <div>
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-red-500 mb-1">
                        LifeCard
                    </p>

                    <h1 class="text-2xl sm:text-3xl font-bold text-white">
                        Mi Perfil Médico
                    </h1>

                    <p class="text-sm sm:text-base text-gray-400 mt-1">
                        Información registrada para atención en emergencias.
                    </p>
                </div>

                @if ($perfil)
                    <a
                        href="{{ route('perfil-medico.edit') }}"
                        class="w-full sm:w-auto inline-flex items-center justify-center bg-red-600 hover:bg-red-700 text-white font-semibold px-5 py-2.5 rounded-xl transition shadow-sm">
                        Editar Perfil
                    </a>
                @endif

            </div>

            {{-- Mensaje de éxito --}}
            @if (session('success'))
                <div class="bg-emerald-950/60 border border-emerald-700 text-emerald-300 px-4 py-3 rounded-xl mb-6 text-sm sm:text-base">
                    {{ session('success') }}
                </div>
            @endif

            @if (!$perfil)

                {{-- Estado sin perfil médico --}}
                <div class="bg-[#111111] border border-white/10 rounded-2xl p-8 sm:p-12 text-center">
                    <h2 class="text-xl sm:text-2xl font-bold text-white mb-2">
                        Aún no has completado tu perfil médico
                    </h2>

                    <p class="text-gray-400 max-w-md mx-auto mb-6 text-sm sm:text-base">
                        Registra tu tipo de sangre, alergias, condiciones y contactos de emergencia para activar tu información en LifeCard.
                    </p>

                    <a
                        href="{{ route('perfil-medico.create') }}"
                        class="inline-flex items-center justify-center bg-red-600 hover:bg-red-700 text-white font-semibold px-6 py-3 rounded-xl transition">
                        Completar Perfil Médico
                    </a>
                </div>

            @else

                {{-- Tarjeta principal --}}
                <div class="bg-[#111111] border border-white/10 rounded-2xl p-6 sm:p-8 shadow-lg mb-6 sm:mb-8">

                    <div class="flex flex-col md:flex-row gap-6 sm:gap-8 items-center md:items-start">

                        {{-- Fotografía --}}
                        <div class="shrink-0">

                            @if ($perfil->foto)
                                <img
                                    src="{{ asset('storage/' . $perfil->foto) }}"
                                    alt="{{ Auth::user()->name }}"
                                    class="w-28 h-28 sm:w-36 sm:h-36 object-cover rounded-full border-4 border-red-600 shadow-md">
                            @else
                                <div class="w-28 h-28 sm:w-36 sm:h-36 rounded-full bg-[#1b1b1b] border-2 border-white/15 flex items-center justify-center">
                                    <span class="text-3xl sm:text-4xl font-bold text-gray-400">
                                        {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                    </span>
                                </div>
                            @endif

                        </div>

                        {{-- Datos generales --}}
                        <div class="flex-1 w-full text-center md:text-left">

                            <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-3">
                                <div>
                                    <h2 class="text-2xl sm:text-3xl font-bold text-white break-words">
                                        {{ Auth::user()->name }}
                                    </h2>
                                    <p class="text-sm text-gray-400 mt-0.5 break-all">
                                        {{ Auth::user()->email }}
                                    </p>
                                </div>

                                <span class="self-center md:self-start inline-flex items-center gap-2 px-3 py-1 rounded-full text-xs font-semibold bg-emerald-950/70 text-emerald-300 border border-emerald-700/70">
                                    <span class="w-2 h-2 rounded-full bg-emerald-400"></span>
                                    Perfil Activo
                                </span>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 sm:gap-4 mt-6 text-left">

                                <div class="bg-black/60 border border-white/10 rounded-xl p-4">
                                    <p class="text-xs uppercase tracking-wider text-gray-400">
                                        Sexo
                                    </p>
                                    <p class="text-base font-semibold text-white mt-1">
                                        {{ $perfil->sexo ?: 'No especificado' }}
                                    </p>
                                </div>

                                <div class="bg-black/60 border border-white/10 rounded-xl p-4">
                                    <p class="text-xs uppercase tracking-wider text-gray-400">
                                        Fecha de nacimiento
                                    </p>
                                    <p class="text-base font-semibold text-white mt-1">
                                        {{ $perfil->fecha_nacimiento ? \Illuminate\Support\Carbon::parse($perfil->fecha_nacimiento)->format('d/m/Y') : 'No registrada' }}
                                    </p>
                                </div>

                                <div class="bg-red-950/40 border border-red-800/80 rounded-xl p-4">
                                    <p class="text-xs uppercase tracking-wider text-red-300">
                                        Tipo sanguíneo
                                    </p>
                                    <p class="text-2xl font-bold text-red-500 mt-0.5">
                                        {{ $perfil->tipo_sangre ?: 'N/A' }}
                                    </p>
                                </div>

                            </div>

                        </div>

                    </div>

                </div>

                {{-- Datos físicos y estado --}}
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-5 sm:gap-6 mb-6 sm:mb-8">

                    <div class="bg-[#111111] border border-white/10 rounded-2xl p-6">

                        <h3 class="text-lg sm:text-xl font-semibold text-white mb-4">
                            Datos Físicos
                        </h3>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">

                            <div class="bg-black/60 border border-white/10 rounded-xl p-4">
                                <p class="text-xs uppercase tracking-wider text-gray-400">
                                    Estatura
                                </p>
                                <p class="text-xl font-semibold text-white mt-1">
                                    {{ $perfil->estatura ? $perfil->estatura . ' cm' : 'No registrada' }}
                                </p>
                            </div>

                            <div class="bg-black/60 border border-white/10 rounded-xl p-4">
                                <p class="text-xs uppercase tracking-wider text-gray-400">
                                    Peso
                                </p>
                                <p class="text-xl font-semibold text-white mt-1">
                                    {{ $perfil->peso ? $perfil->peso . ' kg' : 'No registrado' }}
                                </p>
                            </div>

                        </div>

                    </div>

                    <div class="bg-[#111111] border border-white/10 rounded-2xl p-6 flex flex-col justify-between">

                        <div>
                            <h3 class="text-lg sm:text-xl font-semibold text-white mb-4">
                                Estado de la Cuenta
                            </h3>

                            <ul class="space-y-3 text-sm sm:text-base">
                                <li class="flex items-center gap-3 text-emerald-400">
                                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 shrink-0"></span>
                                    <span>Perfil médico completado</span>
                                </li>

                                <li class="flex items-center gap-3 text-emerald-400">
                                    <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 shrink-0"></span>
                                    <span>Sistema LifeCard activo</span>
                                </li>
                            </ul>
                        </div>

                        <p class="text-xs text-gray-400 mt-5 pt-4 border-t border-white/10">
                            Esta información es visible al escanear tu pulsera NFC vinculada.
                        </p>

                    </div>

                </div>

                {{-- Información clínica --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 sm:gap-6 mb-6 sm:mb-8">

                    {{-- Alergias --}}
                    <div class="bg-gradient-to-br from-red-950/40 to-[#111111] border border-red-800/80 rounded-2xl p-6">

                        <h3 class="text-lg sm:text-xl font-semibold text-red-400 mb-3">
                            Alergias
                        </h3>

                        <p class="text-sm sm:text-base text-white leading-relaxed whitespace-pre-line break-words">
                            {{ $perfil->alergias ?: 'No registradas' }}
                        </p>

                    </div>

                    {{-- Condiciones médicas --}}
                    <div class="bg-[#111111] border border-white/10 rounded-2xl p-6">

                        <h3 class="text-lg sm:text-xl font-semibold text-white mb-3">
                            Condiciones Médicas
                        </h3>

                        <p class="text-sm sm:text-base text-gray-300 leading-relaxed whitespace-pre-line break-words">
                            {{ $perfil->condiciones_medicas ?: 'No registradas' }}
                        </p>

                    </div>

                    {{-- Medicamentos --}}
                    <div class="bg-[#111111] border border-white/10 rounded-2xl p-6">

                        <h3 class="text-lg sm:text-xl font-semibold text-white mb-3">
                            Medicamentos
                        </h3>

                        <p class="text-sm sm:text-base text-gray-300 leading-relaxed whitespace-pre-line break-words">
                            {{ $perfil->medicamentos ?: 'No registrados' }}
                        </p>

                    </div>

                    {{-- Condiciones especiales --}}
                    <div class="bg-[#111111] border border-white/10 rounded-2xl p-6">

                        <h3 class="text-lg sm:text-xl font-semibold text-white mb-3">
                            Condiciones Especiales
                        </h3>

                        <p class="text-sm sm:text-base text-gray-300 leading-relaxed whitespace-pre-line break-words">
                            {{ $perfil->condiciones_especiales ?: 'No registradas' }}
                        </p>

                    </div>

                </div>

                {{-- Contactos de emergencia --}}
                <div class="bg-[#111111] border border-white/10 rounded-2xl p-6">

                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 mb-6">
                        <h3 class="text-lg sm:text-xl font-semibold text-white">
                            Contactos de Emergencia
                        </h3>

                        <span class="text-xs text-gray-400">
                            {{ $perfil->contactosEmergencia->count() }} registrado(s)
                        </span>
                    </div>

                    @if ($perfil->contactosEmergencia->isEmpty())
                        <div class="bg-black/50 border border-white/10 rounded-xl p-6 text-center text-gray-400 text-sm">
                            No hay contactos de emergencia registrados.
                        </div>
                    @else
                        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 sm:gap-5">

                            @foreach ($perfil->contactosEmergencia as $contacto)

                                <div class="bg-[#1b1b1b] rounded-xl p-5 border border-white/10 flex flex-col justify-between gap-4">

                                    <div>
                                        <p class="text-base font-semibold text-white break-words">
                                            {{ $contacto->nombre }}
                                        </p>

                                        <p class="text-sm text-gray-400 mt-0.5">
                                            {{ $contacto->parentesco }}
                                        </p>
                                    </div>

                                    <a
                                        href="tel:{{ $contacto->telefono }}"
                                        class="inline-flex items-center justify-center w-full bg-red-600/15 hover:bg-red-600/25 border border-red-700/60 text-red-400 font-medium text-sm px-4 py-2 rounded-lg transition">
                                        {{ $contacto->telefono }}
                                    </a>

                                </div>

                            @endforeach

                        </div>
                    @endif

                </div>

            @endif

        </div>

    </div>

</x-app-layout>
