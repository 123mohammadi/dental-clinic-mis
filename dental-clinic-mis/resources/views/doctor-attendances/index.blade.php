@extends('layouts.app')

@section('content')

<div class="container mx-auto px-4 py-8">

    <div class="bg-white rounded-lg shadow-md p-6">

        <div class="flex justify-between items-center mb-6">

            <h1 class="text-2xl font-bold text-gray-800">د ډاکټرانو حاضري</h1>

            <div class="flex gap-2">
                <a href="{{ route('doctor-attendances.create') }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                    نوې حاضری اضافه کړئ
                </a>
                <a href="{{ route('doctor-attendances.reports') }}" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                    د راپورونو
                </a>
            </div>

        </div>

        <!-- Filters -->

        <div class="mb-6 bg-gray-50 p-4 rounded-lg">

            <form method="GET" class="flex flex-wrap gap-4">

                <div>

                    <label class="block text-sm font-medium text-gray-700">ډاکټر</label>

                    <select name="doctor_id" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">

                        <option value="">ټول ډاکټران</option>

                        @foreach($doctors as $doctor)

                            <option value="{{ $doctor->id }}" {{ $doctorId == $doctor->id ? 'selected' : '' }}>{{ $doctor->user->name }}</option>

                        @endforeach

                    </select>

                </div>

                <div>

                    <label class="block text-sm font-medium text-gray-700">میاشت</label>

                    <select name="month" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">

                        @for($m = 1; $m <= 12; $m++)

                            <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>{{ date('F', mktime(0, 0, 0, $m, 1)) }}</option>

                        @endfor

                    </select>

                </div>

                <div>

                    <label class="block text-sm font-medium text-gray-700">کال</label>

                    <select name="year" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-300 focus:ring focus:ring-indigo-200 focus:ring-opacity-50">

                        @for($y = date('Y') - 2; $y <= date('Y'); $y++)

                            <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>

                        @endfor

                    </select>

                </div>

                <div class="flex items-end">

                    <button type="submit" class="bg-indigo-500 hover:bg-indigo-700 text-white font-bold py-2 px-4 rounded">

                        فیلټر

                    </button>

                </div>

            </form>

        </div>

        <!-- Attendances Table -->

        <div class="overflow-x-auto">

            <table class="min-w-full bg-white">

                <thead class="bg-gray-50">

                    <tr>

                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">ډاکټر</th>

                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">نیټه</th>

                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">د ورود وخت</th>

                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">د خروج وخت</th>

                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">حالت</th>

                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">ناوخته دقیقې</th>

                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">د کار ساعات</th>

                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">عملیات</th>

                    </tr>

                </thead>

                <tbody class="bg-white divide-y divide-gray-200">

                    @forelse($attendances as $attendance)

                        <tr class="hover:bg-gray-50">

                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">

                                {{ $attendance->doctor->user->name }}

                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">

                                {{ $attendance->date->format('Y-m-d') }}

                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">

                                @if($attendance->check_in)
                                    @if(is_string($attendance->check_in))
                                        {{ $attendance->check_in }}
                                    @else
                                        {{ $attendance->check_in->format('H:i') }}
                                    @endif
                                @else
                                    -
                                @endif

                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">

                                @if($attendance->check_out)
                                    @if(is_string($attendance->check_out))
                                        {{ $attendance->check_out }}
                                    @else
                                        {{ $attendance->check_out->format('H:i') }}
                                    @endif
                                @else
                                    -
                                @endif

                            </td>

                            <td class="px-6 py-4 whitespace-nowrap">

                                <span class="px-2 inline-flex text-xs leading-5 font-semibold rounded-full 

                                    @if($attendance->status == 'present') bg-green-100 text-green-800

                                    @elseif($attendance->status == 'absent') bg-red-100 text-red-800

                                    @elseif($attendance->status == 'leave') bg-yellow-100 text-yellow-800

                                    @elseif($attendance->status == 'half_day') bg-blue-100 text-blue-800

                                    @else bg-gray-100 text-gray-800 @endif">

                                    @if($attendance->status == 'present') حاضري

                                    @elseif($attendance->status == 'absent') غیرحاضري

                                    @elseif($attendance->status == 'leave') رخصتي

                                    @elseif($attendance->status == 'half_day') نیمه ورځ

                                    @else {{ ucfirst($attendance->status) }} @endif

                                </span>

                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">

                                {{ $attendance->late_minutes }} دقیقې

                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">

                                {{ $attendance->working_hours }} ساعتونه

                            </td>

                            <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">

                                <a href="{{ route('doctor-attendances.show', $attendance) }}" class="text-indigo-600 hover:text-indigo-900 flex items-center mr-4">
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                    </svg>
                                    وګورئ
                                </a>

                                <a href="{{ route('doctor-attendances.edit', $attendance) }}" class="text-blue-600 hover:text-blue-900 flex items-center">
                                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                    سمول
                                </a>

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="8" class="px-6 py-4 text-center text-gray-500">

                                د حاضریو ریکارډونه ونه موندل شول.

                            </td>

                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- Pagination -->

        <div class="mt-6">

            {{ $attendances->links() }}

        </div>

    </div>

</div>

@endsection

