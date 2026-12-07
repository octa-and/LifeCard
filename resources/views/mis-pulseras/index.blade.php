<x-app-layout>

    <div class="min-h-screen bg-black text-white">

        <div class="max-w-7xl mx-auto py-8 px-4 sm:px-6 lg:px-8">

            {{-- Encabezado --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">

                <div>
                    <h1 class="text-3xl font-bold text-white">
                        Mis Pulseras
                    </h1>

                    <p class="text-gray-400 mt-1">
                        Administra las pulseras LifeCard asociadas a tu cuenta.
                    </p>
                </div>

                <a
                    href="{{ route('bracelets.create') }}"
                    class="inline-flex items-center justify-center bg-red-600 hover:bg-red-700 text-white font-semibold px-5 py-2.5 rounded-lg transition">
                    + Agregar nueva pulsera
                </a>

            </div>

            {{-- Mensajes de éxito --}}
            @if (session('success'))
                <div class="bg-emerald-950/60 border border-emerald-700 text-emerald-300 px-4 py-3 rounded-xl mb-6">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Mensajes de error --}}
            @if ($errors->any())
                <div class="bg-red-950/60 border border-red-800 text-red-300 px-4 py-3 rounded-xl mb-6">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Listado de pulseras --}}
            @if ($bracelets->isEmpty())

                <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-10 text-center">

                    <img
                        src="{{ asset('images/pulseranfc.png') }}"
                        alt="Pulsera LifeCard"
                        class="w-16 h-16 object-contain mx-auto mb-4">

                    <h2 class="text-xl font-bold text-white mb-2">
                        Aún no tienes pulseras vinculadas
                    </h2>

                    <p class="text-gray-400 mb-6">
                        Vincula tu primera pulsera LifeCard usando su código de activación.
                    </p>

                    <a
                        href="{{ route('bracelets.create') }}"
                        class="inline-flex items-center justify-center bg-red-600 hover:bg-red-700 text-white font-semibold px-6 py-3 rounded-lg transition">
                        Vincular pulsera
                    </a>

                </div>

            @else

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                    @foreach ($bracelets as $bracelet)

                        @php
                            $estadoClasses = match ($bracelet->estado) {
                                'vinculada' => 'bg-emerald-950 text-emerald-300 border-emerald-700',
                                'desactivada' => 'bg-red-950 text-red-300 border-red-800',
                                default => 'bg-neutral-800 text-gray-300 border-neutral-700',
                            };
                        @endphp

                        <div class="bg-neutral-900 border border-neutral-800 rounded-2xl p-6 shadow-sm flex flex-col justify-between gap-5">

                            <div>
                                {{-- Cabecera de la card --}}
                                <div class="flex items-start justify-between gap-3 mb-5">

                                    <div class="flex items-center gap-3 min-w-0">
                                        <img
                                            src="{{ asset('images/pulseranfc.png') }}"
                                            alt="Pulsera"
                                            class="w-11 h-11 object-contain shrink-0">

                                        <div class="min-w-0">
                                            <h2 class="text-lg font-bold text-white truncate">
                                                {{ $bracelet->nombre ?: 'Pulsera sin nombre' }}
                                            </h2>
                                            <p class="text-xs text-gray-400">
                                                LifeCard NFC
                                            </p>
                                        </div>
                                    </div>

                                    <span class="shrink-0 text-xs font-semibold uppercase tracking-wide px-2.5 py-1 rounded-full border {{ $estadoClasses }}">
                                        {{ ucfirst($bracelet->estado) }}
                                    </span>

                                </div>

                                {{-- Datos de la pulsera --}}
                                <div class="space-y-3 bg-black/60 border border-neutral-800 rounded-xl p-4">

                                    <div>
                                        <p class="text-xs uppercase tracking-wider text-gray-400">
                                            UID
                                        </p>
                                        <p class="font-mono text-sm text-white break-all mt-0.5">
                                            {{ $bracelet->uid }}
                                        </p>
                                    </div>

                                    <div class="flex items-center justify-between gap-4 pt-2 border-t border-neutral-800">
                                        <div>
                                            <p class="text-xs uppercase tracking-wider text-gray-400">
                                                Estado
                                            </p>
                                            <p class="text-sm font-medium text-white mt-0.5">
                                                {{ ucfirst($bracelet->estado) }}
                                            </p>
                                        </div>

                                        @if ($bracelet->fecha_vinculacion)
                                            <div class="text-right">
                                                <p class="text-xs uppercase tracking-wider text-gray-400">
                                                    Vinculada
                                                </p>
                                                <p class="text-sm text-gray-300 mt-0.5">
                                                    {{ $bracelet->fecha_vinculacion->format('d/m/Y') }}
                                                </p>
                                            </div>
                                        @endif
                                    </div>

                                </div>
                            </div>

                            {{-- Formulario para agregar o editar nombre --}}
                            <form
                                action="{{ route('bracelets.update', $bracelet) }}"
                                method="POST"
                                class="space-y-2">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="bracelet_id" value="{{ $bracelet->id }}">

                                <label
                                    for="nombre-{{ $bracelet->id }}"
                                    class="block text-sm font-medium text-gray-300">
                                    Nombre de la pulsera
                                </label>

                                <div class="flex gap-2">
                                    <input
                                        id="nombre-{{ $bracelet->id }}"
                                        type="text"
                                        name="nombre"
                                        maxlength="100"
                                        value="{{ old('bracelet_id') == $bracelet->id ? old('nombre', $bracelet->nombre) : $bracelet->nombre }}"
                                        placeholder="Ej. Pulsera diaria"
                                        class="w-full rounded-lg bg-black border border-neutral-700 text-white placeholder-gray-500 px-3 py-2 text-sm focus:border-red-500 focus:ring-red-500">

                                    <button
                                        type="submit"
                                        class="shrink-0 bg-white hover:bg-gray-200 text-black font-semibold px-4 py-2 rounded-lg text-sm transition">
                                        Guardar
                                    </button>
                                </div>
                            </form>

                            {{-- Acciones adicionales --}}
                            @if ($bracelet->estaVinculada())
                                <div class="pt-3 border-t border-neutral-800 flex items-center justify-between gap-3">
                                    @if ($bracelet->token_publico)
                                        <a
                                            href="{{ route('emergency.profile', $bracelet->token_publico) }}"
                                            class="text-xs text-gray-300 hover:text-white underline">
                                            Ver perfil público
                                        </a>
                                    @else
                                        <span></span>
                                    @endif

                                    <form
                                        action="{{ route('bracelets.disable', $bracelet) }}"
                                        method="POST"
                                        onsubmit="return confirm('¿Seguro que deseas desactivar esta pulsera?');">
                                        @csrf
                                        @method('PATCH')
                                        <button
                                            type="submit"
                                            class="text-xs font-medium text-red-400 hover:text-red-300 transition">
                                            Desactivar
                                        </button>
                                    </form>
                                </div>
                            @endif

                        </div>

                    @endforeach

                </div>

            @endif

        </div>

    </div>

</x-app-layout>
