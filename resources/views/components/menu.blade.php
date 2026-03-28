<nav class="bg-gray-900 shadow-lg">
    <div class="container mx-auto px-4">
        <div class="flex justify-between items-center py-4">
            <div class="flex items-center gap-10">
                <a href="{{ route('site') }}" class="flex items-center text-white text-xl font-bold">
                    <i class="fas fa-calendar-check mr-2 text-xl"></i>
                    Evenza
                </a>

                @auth
                <!-- Left Navigation -->
                <div class="hidden md:flex items-center gap-8">
                    <a href="/painel" class="text-white hover:text-[#ad8741] transition-colors font-medium flex items-center text-base">
                        <i class="fas fa-tachometer-alt mr-2 text-sm"></i> Painel
                    </a>
                    <a href="/eventos" class="text-white hover:text-[#ad8741] transition-colors font-medium flex items-center text-base">
                        <i class="fas fa-calendar mr-2 text-sm"></i> Eventos
                    </a>
                    <a href="/participantes" class="text-white hover:text-[#ad8741] transition-colors font-medium flex items-center text-base">
                        <i class="fas fa-users mr-2 text-sm"></i> Participantes
                    </a>
                </div>
                @endauth
            </div>

            <!-- Right Side Navigation -->
            @auth
            <div class="hidden md:flex space-x-6 items-center">
                @if(auth()->user()->isSuperAdmin())
                <!-- Super Admin Dropdown -->
                <div x-data="{ open: false }" @click.away="open = false" class="relative">
                    <button @click="open = !open" class="bg-gradient-to-r from-[#8a6d35] to-[#ad8741] hover:from-[#6d5429] hover:to-[#8a6d35] px-4 py-2 rounded-lg text-white font-medium inline-flex items-center transition-all">
                        <i class="fas fa-crown mr-2 text-sm"></i>
                        <span>Super Admin</span>
                        <i class="fas fa-chevron-down ml-2 text-xs" :class="{'rotate-180': open}"></i>
                    </button>
                    <div x-show="open"
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="transform opacity-0 scale-95"
                         x-transition:enter-end="transform opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="transform opacity-100 scale-100"
                         x-transition:leave-end="transform opacity-0 scale-95"
                         class="absolute right-0 mt-2 w-56 bg-white rounded-lg shadow-lg py-2 z-50"
                         style="display: none;">
                        <a href="{{ route('superadmin.dashboard') }}" class="block px-4 py-2 text-gray-800 hover:bg-[#ad8741] hover:bg-opacity-10 transition-colors">
                            <i class="fas fa-tachometer-alt mr-2 text-[#ad8741]"></i> Painel - Super Admin
                        </a>
                        <a href="{{ route('superadmin.organizacoes.index') }}" class="block px-4 py-2 text-gray-800 hover:bg-[#ad8741] hover:bg-opacity-10 transition-colors">
                            <i class="fas fa-building mr-2 text-[#ad8741]"></i> Organizações
                        </a>
                    </div>
                </div>
                @elseif(auth()->user()->isAdmin())
                <!-- Admin Dropdown -->
                <div x-data="{ open: false }" @click.away="open = false" class="relative">
                    <button @click="open = !open" class="bg-gradient-to-r from-[#8a6d35] to-[#ad8741] hover:from-[#6d5429] hover:to-[#8a6d35] px-4 py-2 rounded-lg text-white font-medium inline-flex items-center transition-all">
                        <i class="fas fa-shield-alt mr-2 text-sm"></i>
                        <span>Administração</span>
                        <i class="fas fa-chevron-down ml-2 text-xs" :class="{'rotate-180': open}"></i>
                    </button>
                    <div x-show="open"
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="transform opacity-0 scale-95"
                         x-transition:enter-end="transform opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="transform opacity-100 scale-100"
                         x-transition:leave-end="transform opacity-0 scale-95"
                         class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 z-50"
                         style="display: none;">
                        <a href="{{ route('admin.users.index') }}" class="block px-4 py-2 text-gray-800 hover:bg-[#ad8741] hover:bg-opacity-10 transition-colors">
                            <i class="fas fa-users-cog mr-2 text-[#ad8741]"></i> Usuários
                        </a>
                    </div>
                </div>
                @endif

                <!-- User Dropdown -->
                <div x-data="{ open: false }" @click.away="open = false" class="relative">
                    <button @click="open = !open" class="text-white hover:text-[#ad8741] transition-colors font-medium flex items-center">
                        {{ auth()->user()->name }}
                        <i class="fas fa-chevron-down ml-2 text-xs" :class="{'rotate-180': open}"></i>
                    </button>
                    <div x-show="open"
                         x-transition:enter="transition ease-out duration-100"
                         x-transition:enter-start="transform opacity-0 scale-95"
                         x-transition:enter-end="transform opacity-100 scale-100"
                         x-transition:leave="transition ease-in duration-75"
                         x-transition:leave-start="transform opacity-100 scale-100"
                         x-transition:leave-end="transform opacity-0 scale-95"
                         class="absolute right-0 mt-2 w-48 bg-white rounded-lg shadow-lg py-2 z-50"
                         style="display: none;">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left block px-4 py-2 text-gray-800 hover:bg-gray-100 transition-colors">
                                <i class="fas fa-sign-out-alt mr-2"></i> Sair
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @else
            <div class="hidden md:flex space-x-4">
                <a href="{{ route('login') }}" class="text-white hover:text-[#ad8741] transition-colors font-medium flex items-center">
                    <i class="fas fa-sign-in-alt mr-2"></i> Entrar
                </a>
            </div>
            @endauth

            <div class="md:hidden">
                <button id="menu-mobile" class="text-white text-xl">
                    <i class="fas fa-bars"></i>
                </button>
            </div>
        </div>

        <div id="menu-mobile-conteudo" class="hidden md:hidden pb-4 space-y-2">
            @auth
            <a href="/painel" class="block text-white py-2 hover:text-[#ad8741] transition-colors">
                <i class="fas fa-tachometer-alt mr-2"></i> Painel
            </a>
            <a href="/eventos" class="block text-white py-2 hover:text-[#ad8741] transition-colors">
                <i class="fas fa-calendar mr-2"></i> Eventos
            </a>
            <a href="/participantes" class="block text-white py-2 hover:text-[#ad8741] transition-colors">
                <i class="fas fa-users mr-2"></i> Participantes
            </a>
            @if(auth()->user()->isSuperAdmin())
            <a href="{{ route('superadmin.dashboard') }}" class="block text-[#ad8741] py-2 hover:text-[#c9a563] transition-colors font-medium">
                <i class="fas fa-crown mr-2"></i> Painel - Super Admin
            </a>
            <a href="{{ route('superadmin.organizacoes.index') }}" class="block text-[#ad8741] py-2 hover:text-[#c9a563] transition-colors font-medium">
                <i class="fas fa-building mr-2"></i> Organizações
            </a>
            @elseif(auth()->user()->isAdmin())
            <a href="{{ route('admin.users.index') }}" class="block text-[#ad8741] py-2 hover:text-[#c9a563] transition-colors font-medium">
                <i class="fas fa-shield-alt mr-2"></i> Administração
            </a>
            @endif
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="w-full text-left block text-white py-2 hover:text-[#ad8741] transition-colors">
                    <i class="fas fa-sign-out-alt mr-2"></i> Sair
                </button>
            </form>
            @else
            <a href="{{ route('login') }}" class="block text-white py-2 hover:text-[#ad8741] transition-colors">
                <i class="fas fa-sign-in-alt mr-2"></i> Entrar
            </a>
            @endauth
        </div>
    </div>
</nav>