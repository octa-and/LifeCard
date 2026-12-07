<!DOCTYPE html>
<html lang="es">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>LifeCard - Perfil de Emergencia</title>
    @vite(['resources/css/app.css'])
</head>

<body class="min-h-screen bg-black text-white antialiased">

    {{-- Barra superior de emergencia --}}
    <header class="sticky top-0 z-20 bg-red-700/95 backdrop-blur border-b border-red-500/40">
        <div class="max-w-3xl mx-auto py-3 px-4 sm:px-6 flex items-center justify-between gap-3">
            <div class="flex items-center gap-2 font-semibold text-xs sm:text-sm tracking-wide uppercase">
                <span class="w-2 h-2 rounded-full bg-white animate-pulse shrink-0"></span>
                <span>Emergency Medical Record</span>
            </div>

            <div class="font-mono text-xs bg-black/30 border border-white/20 px-2.5 py-1 rounded-lg shrink-0">
                {{ $bracelet->uid }}
            </div>
        </div>
    </header>

    <main class="max-w-3xl mx-auto px-4 sm:px-6 py-6 sm:py-10 space-y-5 sm:space-y-6">

        {{-- Tarjeta de perfil --}}
        <section class="bg-[#111111] border border-white/10 rounded-2xl p-6 sm:p-8 shadow-lg">

            <div class="flex flex-col sm:flex-row items-center sm:items-start gap-5 sm:gap-6 text-center sm:text-left">

                @if($perfil && $perfil->foto)
                    <img
                        src="{{ asset('storage/' . $perfil->foto) }}"
                        alt="{{ $user->name }}"
                        class="w-24 h-24 sm:w-28 sm:h-28 rounded-full object-cover border-4 border-red-600 shadow-lg shrink-0">
                @else
                    <div class="w-24 h-24 sm:w-28 sm:h-28 rounded-full bg-[#1b1b1b] border-2 border-white/15 text-white flex items-center justify-center text-3xl sm:text-4xl font-bold shadow-lg shrink-0">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                @endif

                <div class="flex-1 min-w-0">
                    <p class="text-xs font-semibold uppercase tracking-[0.2em] text-red-500">
                        LifeCard ID
                    </p>

                    <h1 class="mt-1 text-2xl sm:text-3xl font-bold text-white break-words">
                        {{ $user->name }}
                    </h1>

                    @if($perfil)
                        <div class="mt-2 flex flex-wrap items-center justify-center sm:justify-start gap-2 text-xs sm:text-sm text-gray-400">
                            @if($perfil->sexo)
                                <span class="bg-[#1b1b1b] border border-white/10 px-3 py-1 rounded-lg text-gray-200">
                                    {{ $perfil->sexo }}
                                </span>
                            @endif

                            @if($perfil->fecha_nacimiento)
                                <span class="bg-[#1b1b1b] border border-white/10 px-3 py-1 rounded-lg text-gray-200">
                                    Nac.: {{ \Illuminate\Support\Carbon::parse($perfil->fecha_nacimiento)->format('d/m/Y') }}
                                </span>
                            @endif
                        </div>
                    @endif
                </div>

            </div>

            @if($perfil)
                {{-- Datos críticos --}}
                <div class="grid grid-cols-3 gap-2.5 sm:gap-4 mt-6 pt-6 border-t border-white/10">

                    <div class="bg-red-950/40 border border-red-800/80 rounded-xl p-3 sm:p-4 text-center">
                        <p class="text-[11px] sm:text-xs uppercase tracking-wider text-red-300">
                            Sangre
                        </p>
                        <p class="text-2xl sm:text-3xl font-bold text-red-500 mt-1">
                            {{ $perfil->tipo_sangre ?: '--' }}
                        </p>
                    </div>

                    <div class="bg-black/60 border border-white/10 rounded-xl p-3 sm:p-4 text-center">
                        <p class="text-[11px] sm:text-xs uppercase tracking-wider text-gray-400">
                            Estatura
                        </p>
                        <p class="text-lg sm:text-2xl font-semibold text-white mt-1.5">
                            {{ $perfil->estatura ? $perfil->estatura . ' cm' : '--' }}
                        </p>
                    </div>

                    <div class="bg-black/60 border border-white/10 rounded-xl p-3 sm:p-4 text-center">
                        <p class="text-[11px] sm:text-xs uppercase tracking-wider text-gray-400">
                            Peso
                        </p>
                        <p class="text-lg sm:text-2xl font-semibold text-white mt-1.5">
                            {{ $perfil->peso ? $perfil->peso . ' kg' : '--' }}
                        </p>
                    </div>

                </div>
            @endif

        </section>

        @if(!$perfil)
            <section class="bg-[#111111] border border-white/10 rounded-2xl p-6 text-center text-gray-400 text-sm">
                Este usuario aún no ha completado su perfil médico.
            </section>
        @else

            {{-- Botones de llamada rápida --}}
            @php
                $contactoPrincipal = $perfil->contactosEmergencia->first();
            @endphp

            <section class="grid grid-cols-1 {{ $contactoPrincipal ? 'sm:grid-cols-2' : '' }} gap-3">

                @if($contactoPrincipal)
                    <a
                        href="tel:{{ $contactoPrincipal->telefono }}"
                        class="bg-red-600 hover:bg-red-700 text-white rounded-xl px-4 py-3 shadow-sm flex items-center justify-between gap-3 transition">
                        <div class="flex items-center gap-3 min-w-0">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            <div class="min-w-0">
                                <div class="text-sm font-semibold truncate">
                                    Llamar a {{ $contactoPrincipal->nombre }}
                                </div>
                                @if($contactoPrincipal->parentesco)
                                    <div class="text-xs text-red-100/80 truncate">
                                        {{ $contactoPrincipal->parentesco }} &middot; {{ $contactoPrincipal->telefono }}
                                    </div>
                                @endif
                            </div>
                        </div>
                        <span class="text-xs font-semibold uppercase tracking-wider bg-black/25 px-2.5 py-1 rounded-lg shrink-0">
                            Llamar
                        </span>
                    </a>
                @endif

                <a
                    href="tel:911"
                    class="bg-[#1b1b1b] hover:bg-neutral-800 border border-white/15 text-white rounded-xl px-4 py-3 shadow-sm flex items-center justify-center gap-2.5 text-sm font-semibold transition">
                    <svg class="w-4 h-4 text-red-500 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01M10.29 3.86l-7.5 13A1 1 0 003.66 18h16.68a1 1 0 00.87-1.5l-7.5-13a1 1 0 00-1.74 0z"/>
                    </svg>
                    <span>Llamar a Emergencias (911)</span>
                </a>

            </section>

            {{-- Información clínica --}}
            <section class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-5">

                {{-- Alergias --}}
                @php
                    $alergias = array_filter(array_map('trim', explode(',', $perfil->alergias ?? '')));
                @endphp
                <div class="bg-gradient-to-br from-red-950/40 to-[#111111] border border-red-800/80 rounded-2xl p-5 sm:p-6 md:col-span-2">
                    <h2 class="text-red-400 uppercase tracking-widest font-semibold text-xs sm:text-sm mb-3">
                        Alergias
                    </h2>

                    @if(count($alergias))
                        <div class="flex flex-wrap gap-2">
                            @foreach($alergias as $alergia)
                                <span class="bg-red-600/25 border border-red-700/70 text-red-200 text-xs sm:text-sm font-medium px-3.5 py-1.5 rounded-lg">
                                    {{ $alergia }}
                                </span>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-gray-400">No registradas</p>
                    @endif
                </div>

                {{-- Condiciones médicas --}}
                @php
                    $condiciones = array_filter(array_map('trim', explode(',', $perfil->condiciones_medicas ?? '')));
                @endphp
                <div class="bg-[#111111] border border-white/10 rounded-2xl p-5 sm:p-6">
                    <h2 class="uppercase tracking-widest text-xs sm:text-sm font-semibold text-gray-400 mb-3">
                        Condiciones Médicas
                    </h2>

                    @if(count($condiciones))
                        <div class="flex flex-wrap gap-2">
                            @foreach($condiciones as $condicion)
                                <span class="bg-[#1b1b1b] border border-white/10 text-gray-200 text-xs sm:text-sm px-3.5 py-1.5 rounded-lg">
                                    {{ $condicion }}
                                </span>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-gray-400">No registradas</p>
                    @endif
                </div>

                {{-- Medicamentos --}}
                @php
                    $medicamentos = array_filter(array_map('trim', explode(',', $perfil->medicamentos ?? '')));
                @endphp
                <div class="bg-[#111111] border border-white/10 rounded-2xl p-5 sm:p-6">
                    <h2 class="uppercase tracking-widest text-xs sm:text-sm font-semibold text-gray-400 mb-3">
                        Medicamentos
                    </h2>

                    @if(count($medicamentos))
                        <div class="flex flex-wrap gap-2">
                            @foreach($medicamentos as $medicamento)
                                <span class="bg-[#1b1b1b] border border-white/10 text-gray-200 text-xs sm:text-sm px-3.5 py-1.5 rounded-lg">
                                    {{ $medicamento }}
                                </span>
                            @endforeach
                        </div>
                    @else
                        <p class="text-sm text-gray-400">No registrados</p>
                    @endif
                </div>

                {{-- Condiciones especiales --}}
                <div class="bg-[#111111] border border-white/10 rounded-2xl p-5 sm:p-6 md:col-span-2">
                    <h2 class="uppercase tracking-widest text-xs sm:text-sm font-semibold text-gray-400 mb-3">
                        Condiciones Especiales
                    </h2>

                    <p class="text-sm sm:text-base text-gray-300 leading-relaxed whitespace-pre-line break-words">
                        {{ $perfil->condiciones_especiales ?: 'No registradas' }}
                    </p>
                </div>

            </section>

            {{-- Contactos de emergencia --}}
            <section class="bg-[#111111] border border-white/10 rounded-2xl p-5 sm:p-6">

                <div class="flex items-center justify-between gap-2 mb-4">
                    <h2 class="uppercase tracking-widest text-xs sm:text-sm font-semibold text-gray-400">
                        Contactos de Emergencia
                    </h2>

                    <span class="text-xs text-gray-500">
                        {{ $perfil->contactosEmergencia->count() }} registrado(s)
                    </span>
                </div>

                @if($perfil->contactosEmergencia->isEmpty())
                    <p class="text-sm text-gray-400">
                        No hay contactos de emergencia registrados.
                    </p>
                @else
                    <div class="space-y-3">
                        @foreach($perfil->contactosEmergencia as $contacto)
                            <div class="bg-[#1b1b1b] border border-white/10 rounded-xl p-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="font-semibold text-white text-sm sm:text-base break-words">
                                        {{ $contacto->nombre }}
                                    </p>
                                    <p class="text-xs sm:text-sm text-gray-400 mt-0.5">
                                        {{ $contacto->parentesco }} &middot; <span class="text-gray-300">{{ $contacto->telefono }}</span>
                                    </p>
                                </div>

                                <a
                                    href="tel:{{ $contacto->telefono }}"
                                    class="w-full sm:w-auto inline-flex items-center justify-center gap-2 bg-red-600/20 hover:bg-red-600/30 border border-red-700/60 text-red-400 font-semibold text-xs sm:text-sm px-4 py-2 rounded-lg transition shrink-0">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                    <span>Llamar</span>
                                </a>
                            </div>
                        @endforeach
                    </div>
                @endif

            </section>

        @endif

    </main>

</body>

</html>
