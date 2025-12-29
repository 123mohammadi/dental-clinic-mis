@extends('layouts.app')

@section('title', 'Manage Procedure Earnings')

@section('content')
<div class="min-h-screen bg-gray-50">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">

        <!-- Header -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Procedure Earnings</h1>
                    <p class="mt-2 text-gray-600">{{ $salary->doctor->user->name }} - {{ $salary->doctor->doctor_id }}</p>
                </div>
                <div class="flex gap-2">
                    <a href="{{ route('salaries.show', $salary) }}"
                       class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                        Back to Salary
                    </a>
                </div>
            </div>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="ml-3">
                        <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Add Procedure Form -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Add New Procedure</h2>
            <form action="{{ route('salaries.procedures.store', $salary) }}" method="POST" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label for="procedure_name" class="block text-sm font-medium text-gray-700">Procedure Name</label>
                        <input type="text" name="procedure_name" id="procedure_name" required
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                               placeholder="e.g., Root Canal, Filling">
                        @error('procedure_name')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="price" class="block text-sm font-medium text-gray-700">Procedure Price ($)</label>
                        <input type="number" step="0.01" name="price" id="price" required
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                               placeholder="0.00">
                        @error('price')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="share_type" class="block text-sm font-medium text-gray-700">Doctor Share Type</label>
                        <select name="share_type" id="share_type" required
                                class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                            <option value="percentage">Percentage of Revenue</option>
                            <option value="fixed">Fixed Amount per Procedure</option>
                        </select>
                        @error('share_type')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="doctor_share" class="block text-sm font-medium text-gray-700">Doctor Share</label>
                        <input type="number" step="0.01" name="doctor_share" id="doctor_share" required
                               class="mt-1 block w-full px-3 py-2 border border-gray-300 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500"
                               placeholder="e.g., 20.00 or 20">
                        @error('doctor_share')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="flex justify-end">
                    <button type="submit"
                            class="bg-indigo-600 hover:bg-indigo-700 text-white px-4 py-2 rounded-lg transition-colors duration-200">
                        Add Procedure
                    </button>
                </div>
            </form>
        </div>

        <!-- Existing Procedures -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h2 class="text-xl font-bold text-gray-900 mb-4">Existing Procedures</h2>

            @if($procedures->count() > 0)
                <div class="space-y-4">
                    @foreach($procedures as $procedure)
                    <div class="border border-gray-200 rounded-lg p-4">
                        <div class="flex justify-between items-start">
                            <div class="flex-1">
                                <h3 class="text-lg font-medium text-gray-900">{{ $procedure->procedure_name }}</h3>
                                <p class="text-sm text-gray-600">Price: ${{ number_format($procedure->price, 2) }}</p>
                                <p class="text-sm font-medium text-indigo-600">
                                    Doctor earns:
                                    @if($procedure->share_type === 'percentage')
                                        {{ $procedure->doctor_share }}% (${{ number_format($procedure->price * $procedure->doctor_share / 100, 2) }})
                                    @else
                                        ${{ number_format($procedure->doctor_share, 2) }} per procedure
                                    @endif
                                </p>
                            </div>
                            <div class="flex gap-2">
                                <!-- Edit Form -->
                                <form action="{{ route('salaries.procedures.update', $procedure) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PUT')
                                    <input type="hidden" name="procedure_name" value="{{ $procedure->procedure_name }}">
                                    <input type="hidden" name="price" value="{{ $procedure->price }}">
                                    <input type="hidden" name="share_type" value="{{ $procedure->share_type }}">
                                    <input type="number" step="0.01" name="doctor_share" value="{{ $procedure->doctor_share }}"
                                           class="w-20 px-2 py-1 text-sm border border-gray-300 rounded" required>
                                    <button type="submit" class="text-blue-600 hover:text-blue-800 text-sm">Update</button>
                                </form>

                                <!-- Delete Form -->
                                <form action="{{ route('salaries.procedures.destroy', $procedure) }}" method="POST" class="inline"
                                      onsubmit="return confirm('Are you sure you want to delete this procedure?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-600 hover:text-red-800 text-sm">Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8">
                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    <h3 class="mt-2 text-sm font-medium text-gray-900">No procedures configured</h3>
                    <p class="mt-1 text-sm text-gray-500">Add procedures above to configure doctor earnings.</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection