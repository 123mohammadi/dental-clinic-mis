<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'ps' ? 'rtl' : 'ltr' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - ډنټل کلینیک MIS</title>
    @vite(['resources/css/app.css', 'resources/css/themes.css', 'resources/js/app.js'])
</head>
<body class="bg-gray-100 font-sans antialiased" x-data="{ sidebarOpen: $screens('lg') ? true : false }" data-theme="{{ \App\Models\Setting::get('theme', 'light') }}">
    <div class="min-h-screen flex">
        <!-- Sidebar Overlay -->
        <div x-show="sidebarOpen && !$screens('lg')" @click="sidebarOpen = false" class="fixed inset-0 z-40 bg-black bg-opacity-50 lg:hidden" x-transition></div>

        <!-- Sidebar -->
        <aside class="w-64 bg-indigo-800 text-white fixed inset-y-0 left-0 z-50 transform -translate-x-full transition-transform duration-300 ease-in-out lg:translate-x-0 lg:static lg:inset-0"
               :class="{ 'translate-x-0': sidebarOpen || $screens('lg') }" x-transition>
            <nav class="mt-10">
                <ul class="space-y-2 px-4">
                    <li>
                        <a href="{{ route('dashboard') }}" class="block py-3 px-4 rounded hover:bg-indigo-700 {{ request()->routeIs('dashboard') ? 'bg-indigo-900' : '' }}">
                            🏠 {{ __('navigation.dashboard') }}
                        </a>
                    </li>

                    @if(in_array(auth()->user()->role, ['admin', 'receptionist']))
                        <li>
                            <a href="{{ route('patients.index') }}" class="block py-3 px-4 rounded hover:bg-indigo-700 {{ request()->routeIs('patients.*') ? 'bg-indigo-900' : '' }}">
                                👥 {{ __('navigation.patients_view') }}
                            </a>
                        </li>
                    @endif

                    @if(in_array(auth()->user()->role, ['admin', 'receptionist', 'doctor']))
                        <li>
                            <a href="{{ route('appointments.index') }}" class="block py-3 px-4 rounded hover:bg-indigo-700 {{ request()->routeIs('appointments.*') ? 'bg-indigo-900' : '' }}">
                                📅 {{ __('navigation.appointments') }}
                            </a>
                        </li>
                    @endif

                    @if(in_array(auth()->user()->role, ['admin', 'receptionist', 'doctor']))
                        <li>
                            <a href="{{ route('patient-engagement.index') }}" class="block py-3 px-4 rounded hover:bg-indigo-700 {{ request()->routeIs('patient-engagement.*') ? 'bg-indigo-900' : '' }}">
                                🤝 {{ __('navigation.patient_engagement') }}
                            </a>
                        </li>
                    @endif

                    @if(in_array(auth()->user()->role, ['admin', 'doctor']))
                        <li>
                            <a href="{{ route('treatments.index') }}" class="block py-3 px-4 rounded hover:bg-indigo-700 {{ request()->routeIs('treatments.*') ? 'bg-indigo-900' : '' }}">
                                🦷 {{ __('navigation.treatments') }}
                            </a>
                        </li>
                    @endif

                    @if(in_array(auth()->user()->role, ['admin', 'receptionist']))
                        <li>
                            <a href="{{ route('billing.index') }}" class="block py-3 px-4 rounded hover:bg-indigo-700 {{ request()->routeIs('billing.*') ? 'bg-indigo-900' : '' }}">
                                💳 {{ __('navigation.billing_payments') }}
                            </a>
                        </li>
                    @endif

                    @if(auth()->user()->role === 'admin')
                        <li>
                            <a href="{{ route('inventory.index') }}" class="block py-3 px-4 rounded hover:bg-indigo-700 {{ request()->routeIs('inventory.*') ? 'bg-indigo-900' : '' }}">
                                📦 {{ __('navigation.inventory') }}
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('settings.index') }}" class="block py-3 px-4 rounded hover:bg-indigo-700 {{ request()->routeIs('settings.*') ? 'bg-indigo-900' : '' }}">
                                ⚙️ تنظیمات
                            </a>
                        </li>
                    @endif

                    @if(in_array(auth()->user()->role, ['admin', 'doctor']))
                        <li>
                            <a href="{{ route('reports.index') }}" class="block py-3 px-4 rounded hover:bg-indigo-700 {{ request()->routeIs('reports.*') ? 'bg-indigo-900' : '' }}">
                                📊 {{ __('navigation.reports') }}
                            </a>
                        </li>
                    @endif

                    @if(auth()->user()->role === 'admin')
                        <li>
                            <a href="{{ route('users.index') }}" class="block py-3 px-4 rounded hover:bg-indigo-700 {{ request()->routeIs('users.*') ? 'bg-indigo-900' : '' }}">
                                👤 {{ __('navigation.users') }}
                            </a>
                        </li>
                    @endif

                    @if(in_array(auth()->user()->role, ['admin', 'receptionist']))
                        <li>
                            <details class="group">
                                <summary class="flex items-center justify-between w-full py-3 px-4 rounded hover:bg-indigo-700 cursor-pointer {{ request()->routeIs(['doctors.*', 'doctor-leaves.*', 'doctor-attendances.*', 'salaries.*', 'salary-calculations.*', 'salary-reports.*']) ? 'bg-indigo-900' : '' }}">
                                    <span>👨‍⚕️ {{ __('navigation.doctors') }}</span>
                                    <svg class="w-4 h-4 transition-transform group-open:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                                    </svg>
                                </summary>
                                <ul class="ml-4 mt-2 space-y-1">
                                    <li>
                                        <a href="{{ route('doctors.index') }}" class="block py-2 px-4 rounded hover:bg-indigo-700 {{ request()->routeIs('doctors.*') ? 'bg-indigo-900' : '' }}">
                                            👨‍⚕️ {{ __('navigation.doctors') }}
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('doctor-leaves.index') }}" class="block py-2 px-4 rounded hover:bg-indigo-700 {{ request()->routeIs('doctor-leaves.*') ? 'bg-indigo-900' : '' }}">
                                            📅 {{ __('navigation.doctor_leaves') }}
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('doctor-attendances.index') }}" class="block py-2 px-4 rounded hover:bg-indigo-700 {{ request()->routeIs('doctor-attendances.*') ? 'bg-indigo-900' : '' }}">
                                            👥 {{ __('navigation.doctor_attendances') }}
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('salaries.index') }}" class="block py-2 px-4 rounded hover:bg-indigo-700 {{ request()->routeIs('salaries.*') ? 'bg-indigo-900' : '' }}">
                                            💰 {{ __('navigation.doctor_salaries') }}
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('salary-calculations.index') }}" class="block py-2 px-4 rounded hover:bg-indigo-700 {{ request()->routeIs('salary-calculations.*') ? 'bg-indigo-900' : '' }}">
                                            🧮 {{ __('navigation.salary_calculations') }}
                                        </a>
                                    </li>
                                    <li>
                                        <a href="{{ route('salary-reports.index') }}" class="block py-2 px-4 rounded hover:bg-indigo-700 {{ request()->routeIs('salary-reports.*') ? 'bg-indigo-900' : '' }}">
                                            📊 {{ __('navigation.salary_reports') }}
                                        </a>
                                    </li>
                                </ul>
                            </details>
                        </li>
                    @endif

                    @if(auth()->user()->role === 'doctor')
                        <li>
                            <a href="{{ route('doctor.dashboard') }}" class="block py-3 px-4 rounded hover:bg-indigo-700 {{ request()->routeIs('doctor.dashboard') ? 'bg-indigo-900' : '' }}">
                                {{ __('navigation.doctor_dashboard') }}
                            </a>
                        </li>
                        <li>
                            <a href="{{ route('doctor.attendance.dashboard') }}" class="block py-3 px-4 rounded hover:bg-indigo-700 {{ request()->routeIs('doctor.attendance.*') ? 'bg-indigo-900' : '' }}">
                                {{ __('navigation.my_attendance') }}
                            </a>
                        </li>
                    @endif
                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1 flex flex-col">
            <!-- Top Bar -->
            <header class="bg-white shadow-sm">
                <div class="max-w-7xl mx-auto py-4 px-4 sm:px-6 lg:px-8 flex justify-between items-center">
                    <div class="flex items-center">
                        <!-- Hamburger Menu for Mobile -->
                        <button @click="sidebarOpen = !sidebarOpen" class="lg:hidden mr-4 p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500">
                            <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                                <path :class="sidebarOpen ? 'hidden' : 'inline-flex'" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                                <path :class="sidebarOpen ? 'inline-flex' : 'hidden'" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                        @php
                            try {
                                $clinicLogo = \App\Models\Setting::get('clinic_logo', '/build/assets/dental-clinic-cartoon-11549891860vtjupuomwv.png?v=1');
                                // Check if logo file exists based on path type
                                if (str_starts_with($clinicLogo, '/storage/')) {
                                    // Uploaded logo in storage
                                    $relativePath = str_replace('/storage/', 'storage/', $clinicLogo);
                                    $fullPath = public_path($relativePath);
                                    if (!file_exists($fullPath)) {
                                        $clinicLogo = '/build/assets/dental-clinic-cartoon-11549891860vtjupuomwv.png?v=1';
                                    }
                                } elseif (str_starts_with($clinicLogo, '/build/assets/')) {
                                    // Default or build assets logo
                                    $relativePath = str_replace('/build/assets/', 'build/assets/', $clinicLogo);
                                    $fullPath = public_path($relativePath);
                                    if (!file_exists($fullPath)) {
                                        $clinicLogo = '/build/assets/dental-clinic-cartoon-11549891860vtjupuomwv.png?v=1';
                                    }
                                } else {
                                    // Invalid path, use default
                                    $clinicLogo = '/build/assets/dental-clinic-cartoon-11549891860vtjupuomwv.png?v=1';
                                }
                                $clinicName = \App\Models\Setting::get('clinic_name', 'محمدالله محمدی د غاښونو کلینک');
                            } catch (\Exception $e) {
                                $clinicLogo = '/build/assets/dental-clinic-cartoon-11549891860vtjupuomwv.png?v=1';
                                $clinicName = 'محمدالله محمدی د غاښونو کلینک';
                            }
                        @endphp
                        <img id="clinic-logo" src="{{ $clinicLogo }}" alt="Logo" class="w-28 h-28 rounded-full cursor-pointer" ondblclick="editClinicLogo()">
                        <h1 id="clinic-name" class="text-2xl font-bold text-gray-900 cursor-pointer ml-4" ondblclick="editClinicName()">{{ $clinicName }}</h1>
                    </div>

                    <!-- User Menu + Language Switcher -->
                    <div class="flex items-center space-x-6">
                        <!-- Language Switcher -->
                        <div class="flex items-center space-x-3">
                            <form action="{{ route('language.switch', 'ps') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="text-sm font-medium {{ app()->getLocale() === 'ps' ? 'text-indigo-600 font-bold' : 'text-gray-500 hover:text-gray-700' }}">
                                    پښتو
                                </button>
                            </form>
                            <span class="text-gray-400">|</span>
                            <form action="{{ route('language.switch', 'en') }}" method="POST" class="inline">
                                @csrf
                                <button type="submit" class="text-sm font-medium {{ app()->getLocale() === 'en' ? 'text-indigo-600 font-bold' : 'text-gray-500 hover:text-gray-700' }}">
                                    English
                                </button>
                            </form>
                        </div>

                        <!-- User Menu -->
                        <div class="relative">
                            <x-dropdown align="left" width="48">
                                <x-slot name="trigger">
                                    <button class="flex items-center text-sm font-medium text-gray-500 hover:text-gray-700">
                                        <div>{{ auth()->user()->name }} ({{ auth()->user()->role }})</div>
                                        <svg class="ml-2 h-4 w-4" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                        </svg>
                                    </button>
                                </x-slot>

                                <x-slot name="content">
                                    <x-dropdown-link :href="route('profile.edit')">{{ __('navigation.profile') }}</x-dropdown-link>

                                    <!-- Theme Switcher -->
                                    <div class="px-4 py-2 border-t border-gray-200">
                                        <p class="text-xs font-medium text-gray-500 mb-2">{{ __('د تھیم انتخاب') }}</p>
                                        <div class="flex space-x-2">
                                            <button onclick="switchTheme('light')" class="p-2 rounded-full bg-white border-2 border-gray-200 hover:border-blue-500 transition-colors" title="روښانه">
                                                <span class="text-lg">☀️</span>
                                            </button>
                                            <button onclick="switchTheme('dark')" class="p-2 rounded-full bg-gray-800 border-2 border-gray-600 hover:border-gray-400 transition-colors" title="تیاره">
                                                <span class="text-lg">🌙</span>
                                            </button>
                                            <button onclick="switchTheme('color')" class="p-2 rounded-full bg-gradient-to-r from-purple-500 to-pink-500 border-2 border-purple-400 hover:border-purple-300 transition-colors" title="رنګینه">
                                                <span class="text-lg">🎨</span>
                                            </button>
                                        </div>
                                    </div>

                                    @if(auth()->user()->role === 'admin')
                                        <x-dropdown-link :href="route('settings.index')">{{ __('تنظیمات') }}</x-dropdown-link>
                                    @endif
                                    <form method="POST" action="{{ route('logout') }}">
                                        @csrf
                                        <x-dropdown-link :href="route('logout')" onclick="event.preventDefault(); this.closest('form').submit();">
                                            {{ __('navigation.logout') }}
                                        </x-dropdown-link>
                                    </form>
                                </x-slot>
                            </x-dropdown>
                        </div>
                    </div>
                </div>
            </header>

            <!-- Page Content -->
            <main class="flex-1 p-6">
                @yield('content')
            </main>
        </div>
    </div>

    @yield('scripts')

    @if(auth()->user()->role === 'admin')
    <script>
    function editClinicName() {
        const element = document.getElementById('clinic-name');
        const currentText = element.textContent;
        const input = document.createElement('input');
        input.type = 'text';
        input.value = currentText;
        input.className = 'text-2xl font-semibold text-gray-900 border border-blue-500 rounded px-2 py-1';
        input.style.width = '300px';

        input.onblur = function() {
            saveClinicName(input.value);
            element.textContent = input.value;
            element.style.display = 'block';
            input.remove();
        };

        input.onkeydown = function(e) {
            if (e.key === 'Enter') {
                input.blur();
            } else if (e.key === 'Escape') {
                element.style.display = 'block';
                input.remove();
            }
        };

        element.style.display = 'none';
        element.parentNode.insertBefore(input, element);
        input.focus();
        input.select();
    }

    function saveClinicName(newName) {
        fetch('{{ route("settings.update") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                clinic_name: newName,
                _method: 'PUT'
            })
        });
    }

    function editClinicLogo() {
        const input = document.createElement('input');
        input.type = 'file';
        input.accept = 'image/*';
        input.style.display = 'none';

        input.onchange = function(e) {
            if (e.target.files.length > 0) {
                uploadLogo(e.target.files[0]);
            }
        };

        input.click();
    }

    function uploadLogo(file) {
        const formData = new FormData();
        formData.append('clinic_logo', file);
        formData.append('_method', 'PUT');
    
        fetch('{{ route("settings.update") }}', {
            method: 'POST',
            headers: {
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: formData
        }).then(response => {
            if (response.ok) {
                location.reload();
            }
        });
    }
    
    function switchTheme(theme) {
        document.body.setAttribute('data-theme', theme);
    
        // Save theme preference
        fetch('{{ route("settings.update") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                theme: theme,
                _method: 'PUT'
            })
        });
    }
    </script>
    @endif
</body>
</html>