@extends('admin.layouts.admin')

@section('title', 'Detail Pesanan - Warung Aku')
@section('page_title', 'Detail Pesanan')

@section('content')
<div class="max-w-3xl">
    <a href="{{ route('admin.orders.index') }}" class="inline-flex items-center text-sm text-gray-400 hover:text-[#0F4C5C] transition-colors mb-6">
        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7" /></svg>
        Kembali
    </a>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 space-y-6">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-lg font-semibold text-[#0F4C5C]">Pesanan #{{ $order->id }}</h2>
                <p class="text-sm text-gray-400">{{ $order->created_at->format('d F Y H:i') }}</p>
            </div>
            <span class="px-4 py-1.5 rounded-full text-sm font-medium bg-yellow-50 text-yellow-600">{{ ucfirst($order->status) }}</span>
        </div>

        <div class="border-t border-gray-100 pt-4">
            <h3 class="font-medium text-gray-700 mb-3">Data Pelanggan</h3>
            <div class="grid grid-cols-2 gap-4 text-sm">
                <div>
                    <span class="text-gray-400">Nama:</span>
                    <p class="font-medium text-gray-700">{{ $order->customer_name }}</p>
                </div>
                @if($order->customer_phone)
                <div>
                    <span class="text-gray-400">Telepon:</span>
                    <p class="font-medium text-gray-700">{{ $order->customer_phone }}</p>
                </div>
                @endif
            </div>
        </div>

        <div class="border-t border-gray-100 pt-4">
            <h3 class="font-medium text-gray-700 mb-3">Item Pesanan</h3>
            <div class="space-y-3">
                @foreach($order->items as $item)
                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
                        <div>
                            <p class="font-medium text-gray-700">{{ $item->product_name }}</p>
                            <p class="text-sm text-gray-400">{{ $item->quantity }} x {{ 'Rp' . number_format($item->product_price, 0, ',', '.') }}</p>
                        </div>
                        <p class="font-bold text-[#0F4C5C]">{{ 'Rp' . number_format($item->subtotal, 0, ',', '.') }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="border-t border-gray-100 pt-4">
            <div class="flex items-center justify-between mb-2">
                <span class="text-gray-500">Total Item:</span>
                <span class="font-semibold">{{ $order->total_items }} item</span>
            </div>
            <div class="flex items-center justify-between">
                <span class="text-lg font-semibold text-gray-700">Total Harga:</span>
                <span class="text-xl font-bold text-[#19A7CE]">{{ $order->total_price_formatted }}</span>
            </div>
        </div>
    </div>
</div>
@endsection
