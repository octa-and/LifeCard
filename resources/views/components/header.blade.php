    {{-- HEADER RESPONSIVO --}}
    <header class="w-full max-w-6xl mx-auto px-4 sm:px-6 py-3 sm:py-4 text-sm not-has-[nav]:hidden relative z-30">
        @if (Route::has('login'))
            <nav class="flex items-center justify-between gap-2 sm:gap-4">
                {{-- Lado izquierdo: Logo LifeCard --}}
                <a href="{{ url('/') }}" class="shrink-0 flex items-center">
                    <img
                        src="{{ asset('images/header-logo2.png') }}"
                        alt="LifeCard"
                        class="h-6 sm:h-8 w-auto object-contain"
                    />
                </a>

                {{-- Centro: Secciones en escritorio --}}
                <div class="hidden md:flex items-center justify-center gap-6 text-[#1b1b18] dark:text-[#EDEDEC]">
                    <a href="#inicio" class="hover:opacity-75 transition-opacity">Inicio</a>
                    <a href="#como-funciona" class="hover:opacity-75 transition-opacity">Cómo funciona</a>
                    <a href="#tienda" class="hover:opacity-75 transition-opacity">Tienda</a>
                    <a href="#contacto" class="hover:opacity-75 transition-opacity">Contacto</a>
                </div>

                {{-- Lado derecho: Autenticación + botón hamburguesa en móvil --}}
                <div class="shrink-0 flex items-center justify-end gap-2 sm:gap-3">
                    @auth
                        <a
                            href="{{ url('/dashboard') }}"
                            class="inline-block px-3 sm:px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-xs sm:text-sm leading-normal"
                        >
                            Dashboard
                        </a>
                    @else
                        <a
                            href="{{ route('login') }}"
                            class="inline-block px-2.5 sm:px-5 py-1.5 dark:text-[#EDEDEC] text-[#1b1b18] border border-transparent hover:border-[#19140035] dark:hover:border-[#3E3E3A] rounded-sm text-xs sm:text-sm leading-normal"
                        >
                            Log in
                        </a>

                        @if (Route::has('register'))
                            <a
                                href="{{ route('register') }}"
                                class="inline-block px-3 sm:px-5 py-1.5 dark:text-[#EDEDEC] border-[#19140035] hover:border-[#1915014a] border text-[#1b1b18] dark:border-[#3E3E3A] dark:hover:border-[#62605b] rounded-sm text-xs sm:text-sm leading-normal"
                            >
                                Register
                            </a>
                        @endif
                    @endauth

                    {{-- Botón menú móvil --}}
                    <button
                        type="button"
                        id="mobileMenuBtn"
                        aria-label="Abrir menú"
                        aria-expanded="false"
                        class="md:hidden inline-flex items-center justify-center w-9 h-9 rounded-sm border border-[#19140035] dark:border-[#3E3E3A] text-[#1b1b18] dark:text-[#EDEDEC]"
                    >
                        &#9776;
                    </button>
                </div>
            </nav>

            {{-- Menú desplegable en móvil --}}
            <div
                id="mobileMenu"
                class="hidden md:hidden mt-3 pt-3 border-t border-[#19140020] dark:border-[#3E3E3A] flex flex-col gap-2 text-[#1b1b18] dark:text-[#EDEDEC]"
            >
                <a href="#inicio" class="py-1.5 px-2 rounded-sm hover:bg-black/5 dark:hover:bg-white/5">Inicio</a>
                <a href="#como-funciona" class="py-1.5 px-2 rounded-sm hover:bg-black/5 dark:hover:bg-white/5">Cómo funciona</a>
                <a href="#tienda" class="py-1.5 px-2 rounded-sm hover:bg-black/5 dark:hover:bg-white/5">Tienda</a>
                <a href="#contacto" class="py-1.5 px-2 rounded-sm hover:bg-black/5 dark:hover:bg-white/5">Contacto</a>
            </div>
        @endif
    </header>