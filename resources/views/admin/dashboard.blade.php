@extends('admin.layouts.admin')

@section('title', 'Dashboard Admin - Warung Aku')
@section('page_title', 'Dashboard')

@section('content')
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-400 mb-1">Total Produk</p>
                <p class="text-3xl font-bold text-[#0F4C5C]">{{ $totalProducts }}</p>
            </div>
            <div class="w-12 h-12 bg-[#EAFDFC] rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-[#19A7CE]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-400 mb-1">Total Kategori</p>
                <p class="text-3xl font-bold text-[#0F4C5C]">{{ $totalCategories }}</p>
            </div>
            <div class="w-12 h-12 bg-[#EAFDFC] rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-[#19A7CE]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" /></svg>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-400 mb-1">Total Pesanan</p>
                <p class="text-3xl font-bold text-[#0F4C5C]">{{ $totalOrders }}</p>
            </div>
            <div class="w-12 h-12 bg-[#EAFDFC] rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-[#19A7CE]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
            </div>
        </div>
    </div>
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <div class="flex items-center justify-between">
            <div>
                <p class="text-sm text-gray-400 mb-1">Produk Terlaris</p>
                <p class="text-3xl font-bold text-[#0F4C5C]">{{ $bestSellers->count() }}</p>
            </div>
            <div class="w-12 h-12 bg-[#EAFDFC] rounded-xl flex items-center justify-center">
                <svg class="w-6 h-6 text-[#19A7CE]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z" /></svg>
            </div>
        </div>
    </div>
</div>

<div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
    <h2 class="text-lg font-semibold text-[#0F4C5C] mb-6">Produk Terlaris</h2>
    <div class="overflow-x-auto">
        <table class="w-full text-sm">
            <thead>
                <tr class="border-b border-gray-100">
                    <th class="text-left py-3 px-4 text-gray-400 font-medium">Produk</th>
                    <th class="text-left py-3 px-4 text-gray-400 font-medium">Kategori</th>
                    <th class="text-right py-3 px-4 text-gray-400 font-medium">Harga</th>
                    <th class="text-right py-3 px-4 text-gray-400 font-medium">Stok</th>
                </tr>
            </thead>
            <tbody>
                @forelse($bestSellers as $product)
                    <tr class="border-b border-gray-50 hover:bg-gray-50">
                        <td class="py-3 px-4">
                            <div class="flex items-center space-x-3">
                                <div class="w-10 h-10 rounded-lg bg-gray-100 overflow-hidden shrink-0">
                                    <img src="{{ $product->image ?: 'https://via.placeholder.com/80' }}" alt="" class="w-full h-full object-cover">
                                </div>
                                <span class="font-medium text-gray-700">{{ $product->name }}</span>
                            </div>
                        </td>
                        <td class="py-3 px-4 text-gray-500">{{ $product->category->name ?? '-' }}</td>
                        <td class="py-3 px-4 text-right font-medium text-[#0F4C5C]">{{ $product->price_formatted }}</td>
                        <td class="py-3 px-4 text-right">
                            <span class="px-3 py-1 rounded-full text-xs font-medium {{ $product->stock > 0 ? 'bg-green-50 text-green-600' : 'bg-red-50 text-red-600' }}">
                                {{ $product->stock > 0 ? $product->stock : 'Habis' }}
                            </span>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-8 text-center text-gray-400">Belum ada produk terlaris</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
