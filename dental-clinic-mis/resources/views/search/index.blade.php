@extends('layouts.app')

@section('title', __('Search Results'))

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">{{ __('Search Results') }}</h1>
                    <p class="mt-2 text-gray-600">
                        @if($query)
                            {{ __('Showing results for') }}: <strong>"{{ $query }}"</strong>
                        @else
                            {{ __('All records') }}
                        @endif
                    </p>
                </div>
                <a href="{{ route('dashboard') }}" class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg">
                    {{ __('Back to Dashboard') }}
                </a>
            </div>
        </div>

        <!-- Search Form -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-8">
            <form method="GET" action="{{ route('search.index') }}" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Search Query') }}</label>
                        <input type="text" name="q" value="{{ $query }}" placeholder="{{ __('Enter search term...') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Module') }}</label>
                        <select name="module" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                            <option value="all" {{ $module === 'all' ? 'selected' : '' }}>{{ __('All') }}</option>
                            <option value="patients" {{ $module === 'patients' ? 'selected' : '' }}>{{ __('Patients') }}</option>
                            <option value="appointments" {{ $module === 'appointments' ? 'selected' : '' }}>{{ __('Appointments') }}</option>
                            <option value="treatments" {{ $module === 'treatments' ? 'selected' : '' }}>{{ __('Treatments') }}</option>
                            <option value="billings" {{ $module === 'billings' ? 'selected' : '' }}>{{ __('Billings') }}</option>
                            <option value="inventory" {{ $module === 'inventory' ? 'selected' : '' }}>{{ __('Inventory') }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Sort By') }}</label>
                        <select name="sort_by" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                            <option value="created_at" {{ $sortBy === 'created_at' ? 'selected' : '' }}>{{ __('Date Created') }}</option>
                            <option value="updated_at" {{ $sortBy === 'updated_at' ? 'selected' : '' }}>{{ __('Date Updated') }}</option>
                            <option value="name" {{ $sortBy === 'name' ? 'selected' : '' }}>{{ __('Name') }}</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">{{ __('Sort Order') }}</label>
                        <select name="sort_order" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-clinic-500 focus:border-transparent">
                            <option value="desc" {{ $sortOrder === 'desc' ? 'selected' : '' }}>{{ __('Descending') }}</option>
                            <option value="asc" {{ $sortOrder === 'asc' ? 'selected' : '' }}>{{ __('Ascending') }}</option>
                        </select>
                    </div>
                </div>
                <div class="flex justify-end">
                    <button type="submit" class="bg-clinic-600 hover:bg-clinic-700 text-white px-6 py-2 rounded-lg">
                        {{ __('Search') }}
                    </button>
                </div>
            </form>
        </div>

        <!-- Results -->
        @if(!empty($results))
            @foreach($results as $module => $items)
                @if($items->count() > 0)
                    <div class="bg-white rounded-xl shadow-lg mb-8">
                        <div class="px-6 py-4 border-b border-gray-200">
                            <h2 class="text-xl font-bold text-gray-900 capitalize">{{ $module }}</h2>
                        </div>
                        <div class="p-6">
                            <div class="overflow-x-auto">
                                @if($module === 'patients')
                                    @include('search.partials.patients_table', ['patients' => $items])
                                @elseif($module === 'appointments')
                                    @include('search.partials.appointments_table', ['appointments' => $items])
                                @elseif($module === 'treatments')
                                    @include('search.partials.treatments_table', ['treatments' => $items])
                                @elseif($module === 'billings')
                                    @include('search.partials.billings_table', ['billings' => $items])
                                @elseif($module === 'inventory')
                                    @include('search.partials.inventory_table', ['inventory' => $items])
                                @endif
                            </div>
                            @if($items->hasPages())
                                <div class="mt-4">
                                    {{ $items->appends(request()->query())->links() }}
                                </div>
                            @endif
                        </div>
                    </div>
                @endif
            @endforeach
        @else
            <div class="bg-white rounded-xl shadow-lg p-12 text-center">
                <div class="text-gray-400 mb-4">
                    <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </div>
                <h3 class="text-xl font-medium text-gray-900 mb-2">{{ __('No results found') }}</h3>
                <p class="text-gray-600">{{ __('Try adjusting your search criteria or search terms.') }}</p>
            </div>
        @endif
    </div>
</div>
@endsection