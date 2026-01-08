<nav x-data="{ open: false }" class="sticky top-0 z-30 px-4 sm:px-6 lg:px-8 pt-4 backdrop-blur-xl">
    <div class="glass-panel relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 border border-white/10 shadow-xl shadow-sky-900/30 overflow-hidden">
        <div class="absolute inset-0 bg-gradient-to-r from-sky-500/10 via-transparent to-indigo-500/10 opacity-0 hover:opacity-100 transition duration-500 pointer-events-none"></div>
        <div class="flex justify-between h-16 relative">
            <div class="flex items-center gap-6">
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="group flex items-center gap-3">
                        <div class="h-10 w-10 rounded-xl bg-gradient-to-br from-sky-500 to-indigo-500 shadow-lg shadow-sky-500/30 flex items-center justify-center text-white font-semibold ring-2 ring-white/10 group-hover:ring-sky-400/50 transition">
                            K
                        </div>
                        <div>
                            <p class="text-xs uppercase tracking-[0.2em] text-slate-300 group-hover:text-sky-200 transition">Kasir App</p>
                            <p class="text-base font-semibold text-white">Dashboard</p>
                        </div>
                    </a>
                </div>

                <div class="hidden space-x-3 sm:flex">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="pill-link hover:-translate-y-0.5 transition transform duration-200">
                        {{ __('Dashboard') }}
                    </x-nav-link>
                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-4 py-2 border border-white/10 text-sm leading-4 font-medium rounded-full text-slate-200 bg-white/5 hover:border-sky-400/40 focus:outline-none transition ease-in-out duration-150 hover:-translate-y-0.5 shadow-md shadow-sky-900/20 gap-3">
                            <div class="shrink-0">
                                <img class="h-8 w-8 rounded-full object-cover ring-2 ring-white/10" 
                                     src="{{ Auth::user()->photo ? asset('storage/' . Auth::user()->photo) : 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->name).'&background=0D8ABC&color=fff' }}" 
                                     alt="{{ Auth::user()->name }}">
                            </div>
                            
                            <div class="text-left">
                                <p class="leading-none">{{ Auth::user()->name }}</p>
                                <p class="text-[11px] text-slate-400">Terhubung</p>
                            </div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4 text-slate-400" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-slate-200 hover:text-white hover:bg-white/10 focus:outline-none focus:bg-white/10 focus:text-white transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden mt-3 transition-all duration-300">
        <div class="glass-panel max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 bg-slate-900/90 backdrop-blur-2xl border border-white/10 shadow-2xl shadow-black">
            <div class="pt-2 pb-3 space-y-1">
                <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" class="text-white hover:bg-white/10 transition">
                    {{ __('Dashboard') }}
                </x-responsive-nav-link>
            </div>

            <div class="pt-4 pb-4 border-t border-white/10">
                <div class="flex items-center px-4 gap-3">
                    <div class="shrink-0">
                        <img class="h-10 w-10 rounded-full object-cover ring-2 ring-sky-500/50" 
                             src="{{ Auth::user()->photo ? asset('storage/' . Auth::user()->photo) : 'https://ui-avatars.com/api/?name='.urlencode(Auth::user()->name).'&background=0D8ABC&color=fff' }}" 
                             alt="{{ Auth::user()->name }}">
                    </div>
                    <div>
                        <div class="font-medium text-base text-white">{{ Auth::user()->name }}</div>
                        <div class="font-medium text-sm text-slate-400">{{ Auth::user()->email }}</div>
                    </div>
                </div>

                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit')" class="text-slate-300 hover:text-white">
                        {{ __('Profile') }}
                    </x-responsive-nav-link>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <x-responsive-nav-link :href="route('logout')"
                                onclick="event.preventDefault();
                                            this.closest('form').submit();" class="text-red-400 hover:text-red-300">
                            {{ __('Log Out') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
            </div>
        </div>
    </div>
</nav>