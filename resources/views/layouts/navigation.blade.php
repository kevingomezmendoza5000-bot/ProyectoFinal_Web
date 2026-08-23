<nav x-data="{ open: false }" class="bg-brand-surface border-b border-brand-border">

    <!-- Menú principal -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

        <div class="flex justify-between h-16">

            <div class="flex">

                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ url('/') }}"
                       class="font-display text-xl font-extrabold tracking-wide text-brand-text">

                        {{ strtoupper(substr(config('app.name', 'Laravel'), 0, 2)) }}

                        <span class="text-brand-red">
                            {{ strtoupper(substr(config('app.name', 'Laravel'), 2)) }}
                        </span>

                    </a>
                </div>

                <!-- Enlaces de navegación -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">

                    <!-- Catálogo -->
                    <x-nav-link
                        :href="route('products.index')"
                        :active="request()->routeIs('products.*')">

                        Catálogo

                    </x-nav-link>

                    @auth

                        <!-- Dashboard -->
                        <x-nav-link
                            :href="route('dashboard')"
                            :active="request()->routeIs('dashboard')">

                            {{ __('Dashboard') }}

                        </x-nav-link>

                        <!-- Reportes -->
                        <x-nav-link
                            :href="route('reports.index')"
                            :active="request()->routeIs('reports.*')">

                            Reportes

                        </x-nav-link>

                    @endauth

                </div>

            </div>


            <!-- Usuario autenticado -->
            @auth

                <div class="hidden sm:flex sm:items-center sm:ms-6">

                    <x-dropdown align="right" width="48">

                        <x-slot name="trigger">

                            <button
                                class="inline-flex items-center px-3 py-2 border border-transparent
                                       text-sm leading-4 font-medium rounded-md
                                       text-brand-textMuted bg-brand-surface
                                       hover:text-brand-text focus:outline-none
                                       transition ease-in-out duration-150">

                                <div>
                                    {{ Auth::user()->name }}
                                </div>

                                <div class="ms-1">

                                    <svg
                                        class="fill-current h-4 w-4"
                                        xmlns="http://www.w3.org/2000/svg"
                                        viewBox="0 0 20 20">

                                        <path
                                            fill-rule="evenodd"
                                            d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0
                                               111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0
                                               010-1.414z"
                                            clip-rule="evenodd"
                                        />

                                    </svg>

                                </div>

                            </button>

                        </x-slot>


                        <x-slot name="content">

                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Profile') }}
                            </x-dropdown-link>

                            <!-- Cerrar sesión -->
                            <form method="POST" action="{{ route('logout') }}">

                                @csrf

                                <x-dropdown-link
                                    :href="route('logout')"
                                    onclick="event.preventDefault();
                                             this.closest('form').submit();">

                                    {{ __('Log Out') }}

                                </x-dropdown-link>

                            </form>

                        </x-slot>

                    </x-dropdown>

                </div>

            @endauth


            <!-- Usuario no autenticado -->
            @guest

                <div class="hidden sm:flex sm:items-center sm:ms-6 gap-4">

                    <a
                        href="{{ route('login') }}"
                        class="text-sm text-brand-textMuted hover:text-brand-text">

                        Iniciar sesión

                    </a>

                    <a
                        href="{{ route('register') }}"
                        class="text-sm text-brand-red hover:opacity-80">

                        Registrarse

                    </a>

                </div>

            @endguest


            <!-- Botón hamburguesa móvil -->
            <div class="-me-2 flex items-center sm:hidden">

                <button
                    @click="open = ! open"
                    class="inline-flex items-center justify-center p-2 rounded-md
                           text-brand-textMuted hover:text-brand-text
                           hover:bg-brand-surface2 focus:outline-none
                           focus:bg-brand-surface2 focus:text-brand-text
                           transition duration-150 ease-in-out">

                    <svg
                        class="h-6 w-6"
                        stroke="currentColor"
                        fill="none"
                        viewBox="0 0 24 24">

                        <path
                            :class="{'hidden': open, 'inline-flex': ! open }"
                            class="inline-flex"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16"
                        />

                        <path
                            :class="{'hidden': ! open, 'inline-flex': open }"
                            class="hidden"
                            stroke-linecap="round"
                            stroke-linejoin="round"
                            stroke-width="2"
                            d="M6 18L18 6M6 6l12 12"
                        />

                    </svg>

                </button>

            </div>

        </div>

    </div>


    <!-- Menú responsive -->
    <div
        :class="{'block': open, 'hidden': ! open}"
        class="hidden sm:hidden">

        <div class="pt-2 pb-3 space-y-1">

            <!-- Catálogo -->
            <x-responsive-nav-link
                :href="route('products.index')"
                :active="request()->routeIs('products.*')">

                Catálogo

            </x-responsive-nav-link>


            @auth

                <!-- Dashboard -->
                <x-responsive-nav-link
                    :href="route('dashboard')"
                    :active="request()->routeIs('dashboard')">

                    {{ __('Dashboard') }}

                </x-responsive-nav-link>


                <!-- Reportes -->
                <x-responsive-nav-link
                    :href="route('reports.index')"
                    :active="request()->routeIs('reports.*')">

                    Reportes

                </x-responsive-nav-link>

            @endauth

        </div>


        <!-- Opciones móvil para usuario autenticado -->
        @auth

            <div class="pt-4 pb-1 border-t border-brand-border">

                <div class="px-4">

                    <div class="font-medium text-base text-brand-text">
                        {{ Auth::user()->name }}
                    </div>

                    <div class="font-medium text-sm text-brand-textMuted">
                        {{ Auth::user()->email }}
                    </div>

                </div>


                <div class="mt-3 space-y-1">

                    <x-responsive-nav-link :href="route('profile.edit')">

                        {{ __('Profile') }}

                    </x-responsive-nav-link>


                    <!-- Cerrar sesión -->
                    <form method="POST" action="{{ route('logout') }}">

                        @csrf

                        <x-responsive-nav-link
                            :href="route('logout')"
                            onclick="event.preventDefault();
                                     this.closest('form').submit();">

                            {{ __('Log Out') }}

                        </x-responsive-nav-link>

                    </form>

                </div>

            </div>

        @endauth


        <!-- Opciones móvil para visitante -->
        @guest

            <div class="pt-4 pb-3 border-t border-brand-border space-y-1">

                <x-responsive-nav-link :href="route('login')">

                    Iniciar sesión

                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('register')">

                    Registrarse

                </x-responsive-nav-link>

            </div>

        @endguest

    </div>

</nav>