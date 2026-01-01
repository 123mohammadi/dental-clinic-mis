<nav x-data="{ open: false }" class="bg-white border-b border-gray-200 shadow-sm">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex items-center">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="flex items-center">
                        <span class="text-2xl mr-2">🦷</span>
                        <x-application-logo class="block h-10 w-auto fill-current text-gray-800" />
                        <span class="ml-2 text-lg font-semibold text-gray-800">ډنټل MIS</span>
                    </a>
                </div>

                <!-- Navigation Links (د لوی سکرین لپاره - حتما ښکاره کیږي) -->
                <div class="hidden space-x-8 sm:ml-10 sm:flex items-center rtl:space-x-reverse">
                    <!-- ډیشبورډ -->
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" icon="📊">
                        {{ __('ډیشبورډ') }}
                    </x-nav-link>

                    <!-- مریضان - Admin یا Receptionist -->
                    @if(in_array(auth()->user()->role, ['admin', 'receptionist']))
                        <x-nav-link :href="route('patients.index')" :active="request()->routeIs('patients.*')" icon="👥">
                            {{ __('مریضان وګورئ') }}
                        </x-nav-link>
                    @endif

                    <!-- اپواینټمنټونه -->
                    @if(in_array(auth()->user()->role, ['admin', 'receptionist', 'doctor']))
                        <x-nav-link :href="route('appointments.index')" :active="request()->routeIs('appointments.*')" icon="📅">
                            {{ __('اپواینټمنټونه') }}
                        </x-nav-link>
                    @endif

                    <!-- ټریټمنټونه -->
                    @if(in_array(auth()->user()->role, ['admin', 'doctor']))
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open" class="inline-flex items-center px-3 py-2 border border-transparent text-sm font-medium rounded-md text-gray-500 hover:text-gray-700 focus:outline-none transition">
                                <span class="mr-2">🦷</span>{{ __('ټریټمنټونه') }}
                                <svg class="ml-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                </svg>
                            </button>
                            <div x-show="open" @click.away="open = false" x-transition class="absolute z-50 mt-2 w-48 bg-white rounded-md shadow-lg">
                                <a href="{{ route('treatments.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">ټول ټریټمنټونه</a>
                                <a href="{{ route('treatments.follow_up_reminders') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">فالو اپ یادونې</a>
                            </div>
                        </div>
                    @endif

                    <!-- بلینګ او پیسې -->
                    @if(in_array(auth()->user()->role, ['admin', 'receptionist']))
                        <x-nav-link :href="route('billing.index')" :active="request()->routeIs('billing.*')" icon="💳">
                            {{ __('بلینګ او پیسې') }}
                        </x-nav-link>
                    @endif

                    <!-- انوینټري -->
                    @if(auth()->user()->role === 'admin')
                        <x-nav-link :href="route('inventory.index')" :active="request()->routeIs('inventory.*')" icon="📦">
                            {{ __('انوینټري') }}
                        </x-nav-link>
                    @endif

                    <!-- سامان او ساتنه -->
                    @if(in_array(auth()->user()->role, ['admin', 'receptionist']))
                        <div x-data="{ open: false }" class="relative">
                            <button @click="open = !open" class="inline-flex items-center px-3 py-2 border border-transparent text-sm font-medium rounded-md text-gray-500 hover:text-gray-700 focus:outline-none transition">
                                <span class="mr-2">🔧</span>{{ __('سامان') }}
                                <svg class="ml-1 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"></path>
                                </svg>
                            </button>
                            <div x-show="open" @click.away="open = false" x-transition class="absolute z-50 mt-2 w-48 bg-white rounded-md shadow-lg">
                                <a href="{{ route('equipment.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">ټول سامان</a>
                                <a href="{{ route('maintenance.index') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">د ساتنې ریکارډ</a>
                            </div>
                        </div>
                    @endif

                    <!-- راپورونه -->
                    @if(in_array(auth()->user()->role, ['admin']))
                        <x-nav-link :href="route('reports.index')" :active="request()->routeIs('reports.*')" icon="📈">
                            {{ __('راپورونه') }}
                        </x-nav-link>
                    @endif

                    <!-- تنظیمات -->
                    @if(auth()->user()->role === 'admin')
                        <x-nav-link :href="route('settings.index')" :active="request()->routeIs('settings.*')" icon="⚙️">
                            {{ __('تنظیمات') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- یوزر مینو (نوم، پروفایل، وتل) -->
            <div class="hidden sm:flex sm:items-center sm:ml-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition">
                            <div>{{ auth()->user()->name }}</div>
                            <div class="mr-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('پروفایل') }}
                        </x-dropdown-link>

                        @if(auth()->user()->role === 'admin')
                            <x-dropdown-link :href="route('settings.index')">
                                {{ __('تنظیمات') }}
                            </x-dropdown-link>
                        @endif

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('وتل') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger (موبایل لپاره) -->
            <div class="-mr-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- موبایل مینو -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-white border-t border-gray-200">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')" icon="📊">
                {{ __('ډیشبورډ') }}
            </x-responsive-nav-link>

            @if(in_array(auth()->user()->role, ['admin', 'receptionist']))
                <x-responsive-nav-link :href="route('patients.index')" :active="request()->routeIs('patients.*')" icon="👥">
                    {{ __('مریضان وګورئ') }}
                </x-responsive-nav-link>
            @endif

            @if(in_array(auth()->user()->role, ['admin', 'receptionist', 'doctor']))
                <x-responsive-nav-link :href="route('appointments.index')" :active="request()->routeIs('appointments.*')" icon="📅">
                    {{ __('اپواینټمنټونه') }}
                </x-responsive-nav-link>
            @endif

            @if(in_array(auth()->user()->role, ['admin', 'doctor']))
                <x-responsive-nav-link :href="route('treatments.index')" :active="request()->routeIs('treatments.*')" icon="🦷">
                    {{ __('ټریټمنټونه') }}
                </x-responsive-nav-link>
            @endif

            @if(in_array(auth()->user()->role, ['admin', 'receptionist']))
                <x-responsive-nav-link :href="route('billing.index')" :active="request()->routeIs('billing.*')" icon="💳">
                    {{ __('بلینګ او پیسې') }}
                </x-responsive-nav-link>
            @endif

            @if(auth()->user()->role === 'admin')
                <x-responsive-nav-link :href="route('inventory.index')" :active="request()->routeIs('inventory.*')" icon="📦">
                    {{ __('انوینټري') }}
                </x-responsive-nav-link>
            @endif

            @if(in_array(auth()->user()->role, ['admin', 'receptionist']))
                <x-responsive-nav-link :href="route('equipment.index')" :active="request()->routeIs('equipment.*')" icon="🔧">
                    {{ __('سامان') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('maintenance.index')" :active="request()->routeIs('maintenance.*')" icon="🔧">
                    {{ __('د ساتنې ریکارډ') }}
                </x-responsive-nav-link>
            @endif

            @if(auth()->user()->role === 'admin')
                <x-responsive-nav-link :href="route('reports.index')" :active="request()->routeIs('reports.*')" icon="📈">
                    {{ __('راپورونه') }}
                </x-responsive-nav-link>
            @endif

            @if(auth()->user()->role === 'admin')
                <x-responsive-nav-link :href="route('settings.index')" :active="request()->routeIs('settings.*')" icon="⚙️">
                    {{ __('تنظیمات') }}
                </x-responsive-nav-link>
            @endif
        </div>

        <div class="pt-4 pb-1 border-t border-gray-200">
            <div class="px-4">
                <div class="font-medium text-base text-gray-800">{{ auth()->user()->name }}</div>
                <div class="font-medium text-sm text-gray-500">{{ auth()->user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('پروفایل') }}
                </x-responsive-nav-link>

                @if(auth()->user()->role === 'admin')
                    <x-responsive-nav-link :href="route('settings.index')">
                        {{ __('تنظیمات') }}
                    </x-responsive-nav-link>
                @endif

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                        {{ __('وتل') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>