@extends('layouts.app')

@section('title', __('users.title'))

@section('content')
<div class="w-full px-4 sm:px-6 lg:px-8 py-8">

    <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-4 mb-6">
        <h1 class="text-3xl font-bold text-gray-900">{{ __('users.title') }}</h1>

        <a href="{{ route('users.create') }}"
           class="bg-indigo-600 text-white px-6 py-3 rounded-lg hover:bg-indigo-700 transition whitespace-nowrap">
            {{ __('users.create') }} 👤
        </a>
    </div>

    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            {{ session('error') }}
        </div>
    @endif

    <!-- Filters -->
    <form method="GET" class="mb-6 bg-white p-6 rounded-lg shadow">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <input type="text" name="search" value="{{ request('search') }}"
                   placeholder="{{ __('users.search') }}"
                   class="border border-gray-300 rounded-lg px-4 py-2 w-full focus:ring-2 focus:ring-indigo-500">

            <select name="role" class="border border-gray-300 rounded-lg px-4 py-2 w-full focus:ring-2 focus:ring-indigo-500">
                <option value="">{{ __('users.all_roles') }}</option>
                <option value="admin" {{ request('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="doctor" {{ request('role') == 'doctor' ? 'selected' : '' }}>Doctor</option>
                <option value="receptionist" {{ request('role') == 'receptionist' ? 'selected' : '' }}>Receptionist</option>
                <option value="pharmacist" {{ request('role') == 'pharmacist' ? 'selected' : '' }}>Pharmacist</option>
                <option value="patient" {{ request('role') == 'patient' ? 'selected' : '' }}>Patient</option>
            </select>

            <div class="flex gap-2">
                <button class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700 flex-1">
                    {{ __('users.search_button') }}
                </button>
                <a href="{{ route('users.index') }}"
                   class="bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600">
                    {{ __('users.clear') }}
                </a>
            </div>
        </div>
    </form>

    <!-- Table -->
    <div class="bg-white shadow rounded-lg overflow-x-auto">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50">
                <tr class="text-left text-xs font-semibold text-gray-600">
                    <th class="px-4 py-3">{{ __('Employee ID') }}</th>
                    <th class="px-4 py-3">{{ __('users.name') }}</th>
                    <th class="px-4 py-3">{{ __('users.email') }}</th>
                    <th class="px-4 py-3">{{ __('users.phone') }}</th>
                    <th class="px-4 py-3">{{ __('users.role') }}</th>
                    <th class="px-4 py-3">{{ __('Staff Status') }}</th>
                    <th class="px-4 py-3">{{ __('users.status') }}</th>
                    <th class="px-4 py-3">{{ __('users.created_at') }}</th>
                    <th class="px-4 py-3">{{ __('users.actions') }}</th>
                </tr>
            </thead>

            <tbody class="divide-y">
                @forelse($users as $user)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">{{ $user->employee_id ?? '-' }}</td>
                        <td class="px-4 py-3">{{ $user->name }}</td>
                        <td class="px-4 py-3">{{ $user->email }}</td>
                        <td class="px-4 py-3">{{ $user->phone ?? '-' }}</td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 text-xs rounded-full bg-blue-100 text-blue-800 capitalize">
                                {{ $user->role }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 text-xs rounded-full
                                {{ $user->staff_status == 'active' ? 'bg-green-100 text-green-800' : ($user->staff_status == 'inactive' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') }}">
                                {{ ucfirst($user->staff_status ?? 'active') }}
                            </span>
                        </td>
                        <td class="px-4 py-3">
                            <span class="px-2 py-1 text-xs rounded-full
                                {{ $user->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                {{ $user->is_active ? __('users.active') : __('users.inactive') }}
                            </span>
                        </td>
                        <td class="px-4 py-3">{{ $user->created_at->format('M j, Y') }}</td>
                        <td class="px-4 py-3 whitespace-nowrap">
                            <a href="{{ route('users.edit', $user) }}" class="text-yellow-600 hover:text-yellow-900 transition-colors duration-150 flex items-center mr-3">
                                <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                </svg>
                                {{ __('users.edit') }}
                            </a>
                            @if($user->id !== auth()->id())
                                <form method="POST" action="{{ route('users.destroy', $user) }}" class="inline" id="delete-form-{{ $user->id }}">
                                    @csrf
                                    @method('DELETE')
                                </form>
                                <button type="button" class="text-red-600 hover:text-red-900 transition-colors duration-150 flex items-center"
                                        onclick="if(confirm({{ json_encode(__('users.confirm_delete')) }})) { document.getElementById('delete-form-{{ $user->id }}').submit(); }">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                    </svg>
                                    {{ __('users.delete') }}
                                </button>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center py-10 text-gray-500">
                            {{ __('users.no_users_found') }}
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-6">
        {{ $users->links() }}
    </div>
</div>
@endsection