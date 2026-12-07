<head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
@include('components.header')
<body class="bg-[#FDFDFC] dark:bg-[#0a0a0a] text-[#1b1b18] min-h-screen flex flex-col overflow-x-hidden">

    <div class="min-h-screen w-full flex items-center justify-center px-4 py-10 bg-[#f6f4ef]">
        <div class="w-full max-w-[460px] rounded-2xl bg-[#fbfaf7] px-7 py-9 sm:px-10 sm:py-11 shadow-[0_18px_45px_rgba(24,20,15,0.06)] border border-[#ece7dd]">

            {{-- Encabezado atractivo y orientado a generar confianza --}}
            <div class="mb-7">
                <h1 class="font-serif text-3xl sm:text-[34px] leading-tight tracking-tight text-[#141413] font-normal">
                    Empecemos <span class="italic text-[#9e1b1e]">juntos</span>
                </h1>
                <p class="mt-2.5 text-sm leading-relaxed text-[#6e6a63]">
                    Crea tu cuenta en <strong class="font-medium text-[#2b2926]">LifeCard</strong> en segundos y ten tu información clave siempre organizada, protegida y lista para cuando más la necesites.
                </p>
            </div>

            <form method="POST" action="{{ route('register') }}" class="space-y-4.5">
                @csrf

                <!-- Name -->
                <div>
                    <label for="name" class="block text-xs font-medium text-[#262421] mb-1.5">
                        {{ __('Nombre completo') }} <span class="text-[#c92a2a]">*</span>
                    </label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        autofocus
                        autocomplete="name"
                        placeholder="Tu nombre completo"
                        class="w-full rounded-lg border border-[#e3dfd6] bg-white px-3.5 py-2.5 text-sm text-[#1b1b18] placeholder-[#b5b0a6] focus:border-[#1c1c1a] focus:outline-none focus:ring-0 transition"
                    />
                    <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
                </div>

                <!-- Email Address -->
                <div class="mt-4">
                    <label for="email" class="block text-xs font-medium text-[#262421] mb-1.5">
                        {{ __('Email') }} <span class="text-[#c92a2a]">*</span>
                    </label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="username"
                        placeholder="you@example.com"
                        class="w-full rounded-lg border border-[#e3dfd6] bg-white px-3.5 py-2.5 text-sm text-[#1b1b18] placeholder-[#b5b0a6] focus:border-[#1c1c1a] focus:outline-none focus:ring-0 transition"
                    />
                    <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
                </div>

                <!-- Password -->
                <div class="mt-4">
                    <label for="password" class="block text-xs font-medium text-[#262421] mb-1.5">
                        {{ __('Contraseña (mínimo 8 caracteres)') }} <span class="text-[#c92a2a]">*</span>
                    </label>
                    <div class="relative">
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="new-password"
                            placeholder="Crea una contraseña segura"
                            class="w-full rounded-lg border border-[#e3dfd6] bg-white pl-3.5 pr-10 py-2.5 text-sm text-[#1b1b18] placeholder-[#b5b0a6] focus:border-[#1c1c1a] focus:outline-none focus:ring-0 transition"
                        />
                        <button
                            type="button"
                            data-toggle-password="password"
                            aria-label="Mostrar u ocultar contraseña"
                            class="absolute inset-y-0 right-0 flex items-center pr-3 text-[#7a766e] hover:text-[#1b1b18] transition"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                    <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
                </div>

                <!-- Confirm Password -->
                <div class="mt-4">
                    <label for="password_confirmation" class="block text-xs font-medium text-[#262421] mb-1.5">
                        {{ __('Confirmar contraseña') }} <span class="text-[#c92a2a]">*</span>
                    </label>
                    <div class="relative">
                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            required
                            autocomplete="new-password"
                            placeholder="Repite tu contraseña"
                            class="w-full rounded-lg border border-[#e3dfd6] bg-white pl-3.5 pr-10 py-2.5 text-sm text-[#1b1b18] placeholder-[#b5b0a6] focus:border-[#1c1c1a] focus:outline-none focus:ring-0 transition"
                        />
                        <button
                            type="button"
                            data-toggle-password="password_confirmation"
                            aria-label="Mostrar u ocultar confirmación de contraseña"
                            class="absolute inset-y-0 right-0 flex items-center pr-3 text-[#7a766e] hover:text-[#1b1b18] transition"
                        >
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
                </div>

                <!-- Submit Button -->
                <div class="pt-3">
                    <button
                        type="submit"
                        class="w-full rounded-full bg-[#141413] hover:bg-[#272725] active:scale-[0.99] text-white text-sm font-medium py-3 px-6 inline-flex items-center justify-center gap-2 transition cursor-pointer"
                    >
                        <span>{{ __('Registrarme') }}</span>
                        <span aria-hidden="true">&rarr;</span>
                    </button>
                </div>

                <!-- Micro-confianza y enlace a login -->
                <div class="pt-2 space-y-2.5 text-center">
                    <p class="text-[11px] leading-relaxed text-[#7c7870]">
                        Tus datos se mantienen bajo estrictos controles de privacidad y nunca se comparten sin tu autorización.
                    </p>

                    <p class="text-xs text-[#6e6a63]">
                        <a
                            href="{{ route('login') }}"
                            class="font-medium text-[#141413] underline underline-offset-2 hover:text-[#9e1b1e] transition"
                        >
                            {{ __('¿Ya tienes una cuenta? Inicia sesión') }}
                        </a>
                    </p>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
                btn.addEventListener('click', () => {
                    const inputId = btn.getAttribute('data-toggle-password');
                    const input = document.getElementById(inputId);
                    if (input) {
                        input.type = input.type === 'password' ? 'text' : 'password';
                    }
                });
            });
        });
    </script>
</body>