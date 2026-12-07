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

            {{-- Encabezado estilo editorial --}}
            <div class="mb-7">
                <h1 class="font-serif text-3xl sm:text-[34px] leading-tight tracking-tight text-[#141413] font-normal">
                    Bienvenido <span class="italic text-[#9e1b1e]">a tu cuenta</span>
                </h1>
                <p class="mt-2.5 text-sm leading-relaxed text-[#6e6a63]">
                    Introduce tu correo electrónico y contraseña para acceder a tu cuenta de <span class="italic text-[#9e1b1e]">LifeCard</span> y continuar con tus procesos.
                </p>
            </div>

            <!-- Session Status -->
            <x-auth-session-status class="mb-4 text-sm text-[#9e1b1e]" :status="session('status')" />

            <form method="POST" action="{{ route('login') }}" class="space-y-5">
                @csrf

                <!-- Email Address -->
                <div>
                    <label for="email" class="block text-xs font-medium text-[#262421] mb-1.5">
                        {{ __('Email') }} <span class="text-[#c92a2a]">*</span>
                    </label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autofocus
                        autocomplete="username"
                        placeholder="you@example.com"
                        class="w-full rounded-lg border border-[#e3dfd6] bg-white px-3.5 py-2.5 text-sm text-[#1b1b18] placeholder-[#b5b0a6] focus:border-[#1c1c1a] focus:outline-none focus:ring-0 transition"
                    />
                    <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
                </div>

                <!-- Password -->
                <div>
                    <div class="flex items-center justify-between mb-1.5">
                        <label for="password" class="block text-xs font-medium text-[#262421]">
                            {{ __('Password') }} <span class="text-[#c92a2a]">*</span>
                        </label>

                        @if (Route::has('password.request'))
                            <a
                                href="{{ route('password.request') }}"
                                class="text-xs text-[#6e6a63] hover:text-[#141413] underline underline-offset-2 transition"
                            >
                                {{ __('Forgot your password?') }}
                            </a>
                        @endif
                    </div>

                    <div class="relative">
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="current-password"
                            placeholder="Ingresa tu contraseña"
                            class="w-full rounded-lg border border-[#e3dfd6] bg-white pl-3.5 pr-10 py-2.5 text-sm text-[#1b1b18] placeholder-[#b5b0a6] focus:border-[#1c1c1a] focus:outline-none focus:ring-0 transition"
                        />

                        <button
                            type="button"
                            id="togglePassword"
                            aria-label="Mostrar u ocultar contraseña"
                            class="absolute inset-y-0 right-0 flex items-center pr-3 text-[#7a766e] hover:text-[#1b1b18] transition"
                        >
                            {{-- Ícono ojo --}}
                            <svg id="eyeIcon" xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>

                    <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
                </div>

                <!-- Remember Me -->
                <div class="flex items-center justify-between pt-0.5">
                    <label for="remember_me" class="inline-flex items-center cursor-pointer">
                        <input
                            id="remember_me"
                            type="checkbox"
                            name="remember"
                            class="rounded border-[#d6d1c7] text-[#141413] focus:ring-0 focus:ring-offset-0"
                        >
                        <span class="ms-2 text-xs text-[#5e5a53]">{{ __('Remember me') }}</span>
                    </label>
                </div>

                <!-- Submit Button -->
                <div class="pt-2">
                    <button
                        type="submit"
                        class="w-full rounded-full bg-[#141413] hover:bg-[#272725] active:scale-[0.99] text-white text-sm font-medium py-3 px-6 inline-flex items-center justify-center gap-2 transition cursor-pointer"
                    >
                        <span>{{ __('Log in') }}</span>
                        <span aria-hidden="true">&rarr;</span>
                    </button>
                </div>

                @if (Route::has('register'))
                    <p class="pt-1 text-center text-xs text-[#6e6a63]">
                        ¿Aún no tienes cuenta?
                        <a href="{{ route('register') }}" class="font-medium text-[#141413] underline underline-offset-2 hover:text-[#9e1b1e] transition">
                            Regístrate aquí
                        </a>
                    </p>
                @endif
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const toggleBtn = document.getElementById('togglePassword');
            const passwordInput = document.getElementById('password');

            if (toggleBtn && passwordInput) {
                toggleBtn.addEventListener('click', () => {
                    const isPassword = passwordInput.type === 'password';
                    passwordInput.type = isPassword ? 'text' : 'password';
                });
            }
        });
    </script>
</body>