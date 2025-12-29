@extends('layouts.app')

@section('title', 'ټول ټریټمنټونه')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="bg-white shadow-lg rounded-lg overflow-hidden">
        <div class="bg-indigo-600 text-white p-6">
            <h1 class="text-3xl font-bold text-center">ټول ټریټمنټونه</h1>
        </div>

        <!-- Search and Filter -->
        <div class="mb-6 bg-gray-50 p-4 rounded-lg">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <input type="text" name="search" value="{{ request('search') }}" placeholder="مریض نوم، تلیفون یا نوټس..." class="w-full border rounded px-3 py-2">
                </div>
                <div>
                    <select name="status" class="w-full border rounded px-3 py-2">
                        <option value="">ټول حالات</option>
                        <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>پاتې</option>
                        <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>بشپړ</option>
                        <option value="follow_up" {{ request('status') == 'follow_up' ? 'selected' : '' }}>فالو اپ</option>
                    </select>
                </div>
                <div>
                    <select name="procedure_type" class="w-full border rounded px-3 py-2">
                        <option value="">ټول پروسیجر ډولونه</option>
                        <option value="cleaning" {{ request('procedure_type') == 'cleaning' ? 'selected' : '' }}>تمیزکاری</option>
                        <option value="filling" {{ request('procedure_type') == 'filling' ? 'selected' : '' }}>برکاری</option>
                        <option value="extraction" {{ request('procedure_type') == 'extraction' ? 'selected' : '' }}>وښکول</option>
                        <option value="root_canal" {{ request('procedure_type') == 'root_canal' ? 'selected' : '' }}>ریشه پاکول</option>
                        <option value="orthodontics" {{ request('procedure_type') == 'orthodontics' ? 'selected' : '' }}>ارتودانټکس</option>
                        <option value="custom" {{ request('procedure_type') == 'custom' ? 'selected' : '' }}>دودیز</option>
                    </select>
                </div>
                <div class="flex gap-2">
                    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">فلټر</button>
                    <a href="{{ route('treatments.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">پاک</a>
                </div>
            </form>
        </div>

        <div class="p-6">
            @if($treatments->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    مریض
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    پروسیجر ډول
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    ډاکټر
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    نیټه
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    حالت
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Follow-up
                                </th>
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    عملیات
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($treatments as $treatment)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        @if($treatment->patient)
                                            <a href="{{ route('patients.show', $treatment->patient) }}" class="text-indigo-600 hover:underline">
                                                {{ $treatment->patient->name }}
                                            </a>
                                        @else
                                            <span class="text-gray-500">مریض نهشته</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        {{ $treatment->treatmentType->name }}<br>
                                        <small class="text-gray-500">{{ $treatment->procedure_type_label }}</small>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        {{ $treatment->doctor->name }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        {{ $treatment->treatment_date->format('Y-m-d') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        <span class="px-2 py-1 text-xs rounded-full
                                            {{ $treatment->status === 'completed' ? 'bg-green-100 text-green-800' :
                                               ($treatment->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-blue-100 text-blue-800') }}">
                                            {{ ucfirst(str_replace('_', ' ', $treatment->status)) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm">
                                        {{ $treatment->follow_up_date ? $treatment->follow_up_date->format('Y-m-d') : 'نشته' }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-center">
                                        <a href="{{ route('treatments.show', $treatment) }}" class="text-indigo-600 hover:text-indigo-900 transition-colors duration-150 flex items-center justify-center ml-4">
                                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                            </svg>
                                            تفصیل
                                        </a>
                                        @if(auth()->user()->role === 'admin' || auth()->user()->role === 'doctor')
                                        <a href="{{ route('treatments.edit', $treatment) }}" class="text-green-600 hover:text-green-900 transition-colors duration-150 flex items-center justify-center ml-4">
                                            <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                            ایډیټ
                                        </a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-8">
                    {{ $treatments->links() }}
                </div>
            @else
                <div class="text-center py-12 text-gray-500">
                    <p class="text-xl">هیڅ ټریټمنټ ثبت شوی نه دی</p>
                    <p class="mt-4">د مریض پروفایل څخه نوی ټریټمنټ اضافه کړئ</p>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection