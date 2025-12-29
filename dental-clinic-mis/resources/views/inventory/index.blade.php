@extends('layouts.app')

@section('title', 'انټوري - د توکو لیست')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold text-clinic-700">د انټوري توکي</h1>
        <a href="{{ route('inventory.create') }}" class="bg-clinic-600 text-white px-6 py-3 rounded hover:bg-clinic-700">
            نوی توکی اضافه کړئ
        </a>
    </div>

    <!-- Success Message -->
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    <!-- Error Message -->
    @if(session('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            {{ session('error') }}
        </div>
    @endif

    <!-- Search and Filters -->
    <form method="GET" class="mb-6 flex flex-wrap gap-2 items-end">
        <div class="flex-1 min-w-64">
            <input type="text" name="search" value="{{ request('search') }}" placeholder="د توکي نوم، بارکوډ یا کټګوري ولټوئ..."
                   class="border rounded px-4 py-2 w-full">
        </div>
        <select name="category" class="border rounded px-3 py-2 min-w-32">
            <option value="">ټول کټګوري</option>
            @foreach($categories as $cat)
                <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>{{ $cat }}</option>
            @endforeach
        </select>
        <select name="supplier" class="border rounded px-3 py-2 min-w-32">
            <option value="">ټول سپلایر</option>
            @foreach($suppliers as $sup)
                <option value="{{ $sup }}" {{ request('supplier') == $sup ? 'selected' : '' }}>{{ $sup }}</option>
            @endforeach
        </select>
        <select name="status" class="border rounded px-3 py-2 min-w-32">
            <option value="">ټول حالتونه</option>
            <option value="low_stock" {{ request('status') == 'low_stock' ? 'selected' : '' }}>کم سټاک</option>
            <option value="expired" {{ request('status') == 'expired' ? 'selected' : '' }}>ختم شوي</option>
            <option value="expiring_soon" {{ request('status') == 'expiring_soon' ? 'selected' : '' }}>ژر ختم کیږي</option>
            <option value="out_of_stock" {{ request('status') == 'out_of_stock' ? 'selected' : '' }}>بې سټاک</option>
        </select>
        <select name="sort_by" class="border rounded px-3 py-2 min-w-24">
            <option value="created_at" {{ request('sort_by', 'created_at') == 'created_at' ? 'selected' : '' }}>نیټه</option>
            <option value="item_name" {{ request('sort_by') == 'item_name' ? 'selected' : '' }}>نوم</option>
            <option value="quantity" {{ request('sort_by') == 'quantity' ? 'selected' : '' }}>مقدار</option>
            <option value="unit_price" {{ request('sort_by') == 'unit_price' ? 'selected' : '' }}>قیمت</option>
        </select>
        <select name="sort_direction" class="border rounded px-3 py-2 min-w-24">
            <option value="desc" {{ request('sort_direction', 'desc') == 'desc' ? 'selected' : '' }}>نزولی</option>
            <option value="asc" {{ request('sort_direction') == 'asc' ? 'selected' : '' }}>اوښتی</option>
        </select>
        <button type="submit" class="bg-clinic-600 text-white px-4 py-2 rounded hover:bg-clinic-700">فلټر</button>
    </form>

    <div class="bg-white shadow overflow-hidden rounded-lg">
        <table class="min-w-full divide-y divide-gray-200">
            <thead class="bg-gray-50">
                <tr>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">توکی نوم</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">کټګوري</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">مقدار</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">ریورډر لیول</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">حالت</th>
                    <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase">عملیات</th>
                </tr>
            </thead>
            <tbody class="bg-white divide-y divide-gray-200">
                @forelse($items as $item)
                <tr {{ $item->is_low_stock ? 'class=bg-red-50' : '' }}>
                    <td class="px-6 py-4 text-sm">{{ $item->item_name }}</td>
                    <td class="px-6 py-4 text-sm">{{ $item->category }}</td>
                    <td class="px-6 py-4 text-sm font-bold">{{ $item->quantity }}</td>
                    <td class="px-6 py-4 text-sm">{{ $item->reorder_level }}</td>
                    <td class="px-6 py-4 text-sm">
                        @if($item->is_low_stock)
                            <span class="bg-red-100 text-red-800 px-3 py-1 rounded-full text-xs font-semibold">کم سټاک!</span>
                        @else
                            <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-xs">کافي</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-sm">
                        <a href="{{ route('inventory.show', $item) }}" class="text-clinic-600 hover:text-clinic-900 mr-3 inline-flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            ښکاره کول
                        </a>
                        <a href="{{ route('inventory.edit', $item) }}" class="text-yellow-600 hover:text-yellow-900 mr-3 inline-flex items-center gap-1">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                            </svg>
                            ایډیټ
                        </a>
                        <form action="{{ route('inventory.destroy', $item) }}" method="POST" class="inline">
                            @csrf @method('DELETE')
                            <button type="submit" onclick="return confirm('ډاډه یاست؟')" class="text-red-600 hover:text-red-900 inline-flex items-center gap-1">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                </svg>
                                ډیلیټ
                            </button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="px-6 py-4 text-center text-gray-500">هیڅ توکی نشته</td>
                </tr>
                @endforelse
            </tbody>
        </table>

        <div class="mt-6">
            {{ $items->links() }}
        </div>
    </div>
</div>
@endsection