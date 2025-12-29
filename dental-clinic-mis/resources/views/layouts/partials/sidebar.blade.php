<aside class="w-64 bg-indigo-800 text-white">
    <div class="px-6 py-4 flex items-center">
      
        <span class="text-lg font-bold">ډنټل MIS</span>
    </div>
    <nav class="mt-8 px-6 space-y-2">
        @can('role', 'admin,receptionist,doctor')
        <a href="{{ route('dashboard') }}" class="block py-3 px-4 rounded-lg hover:bg-indigo-700 {{ request()->routeIs('dashboard') ? 'bg-indigo-700' : '' }}">
            🏠 ډیشبورډ
        </a>
        @endcan

        @can('role', 'admin,receptionist')
        <a href="{{ route('patients.index') }}" class="block py-3 px-4 rounded-lg hover:bg-indigo-700 {{ request()->routeIs('patients.*') ? 'bg-indigo-700' : '' }}">
            👥 مریضان وګورئ
        </a>
        @endcan

        @can('role', 'admin,receptionist,doctor')
        <a href="{{ route('appointments.index') }}" class="block py-3 px-4 rounded-lg hover:bg-indigo-700 {{ request()->routeIs('appointments.*') ? 'bg-indigo-700' : '' }}">
            📅 اپواینټمنټونه
        </a>
        @endcan

        @if(in_array(auth()->user()->role ?? '', ['admin', 'receptionist', 'patient']))
        <a href="{{ route('patient-engagement.index') }}" class="block py-3 px-4 rounded-lg hover:bg-indigo-700 {{ request()->routeIs('patient-engagement.*') ? 'bg-indigo-700' : '' }}">
            🤝 د ناروغانو ښکیلتیا
        </a>
        @endif

        @can('role', 'admin,doctor')
        <a href="{{ route('treatments.index') }}" class="block py-3 px-4 rounded-lg hover:bg-indigo-700 {{ request()->routeIs('treatments.*') ? 'bg-indigo-700' : '' }}">
            🦷 ټریټمنټونه
        </a>
        @endcan

        @can('role', 'admin,receptionist')
        <a href="{{ route('billing.index') }}" class="block py-3 px-4 rounded-lg hover:bg-indigo-700 {{ request()->routeIs('billing.*') ? 'bg-indigo-700' : '' }}">
            💳 بلینګ او پیسې
        </a>
        @endcan

        @can('role', 'admin,receptionist,doctor')
        <a href="{{ route('inventory.index') }}" class="block py-3 px-4 rounded-lg hover:bg-indigo-700 {{ request()->routeIs('inventory.*') ? 'bg-indigo-700' : '' }}">
            📦 انوینټري
        </a>
        @endcan

        @can('role', 'admin,receptionist,doctor,patient')
        <a href="{{ route('settings.index') }}" class="block py-3 px-4 rounded-lg hover:bg-indigo-700 {{ request()->routeIs('settings.*') ? 'bg-indigo-700' : '' }}">
            ⚙️ تنظیمات
        </a>
        @endcan

        @can('role', 'admin,receptionist,patient')
        <a href="{{ route('reports.index') }}" class="block py-3 px-4 rounded-lg hover:bg-indigo-700 {{ request()->routeIs('reports.*') ? 'bg-indigo-700' : '' }}">
            📊 راپورونه
        </a>
        @endcan

        @can('role', 'admin')
        <a href="{{ route('users.index') }}" class="block py-3 px-4 rounded-lg hover:bg-indigo-700 {{ request()->routeIs('users.*') ? 'bg-indigo-700' : '' }}">
            👤 کاروونکي
        </a>
        @endcan

        @can('role', 'admin,receptionist')
        <a href="{{ route('doctors.index') }}" class="block py-3 px-4 rounded-lg hover:bg-indigo-700 {{ request()->routeIs('doctors.*') ? 'bg-indigo-700' : '' }}">
            👨‍⚕️ ډاکټران
        </a>
        @endcan
    </nav>
</aside>