@extends('admin.layouts.admin')

@section('title', 'Manajemen Pesanan - Warung Aku')
@section('page_title', 'Manajemen Pesanan')

@section('content')
<div class="grid lg:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <p class="text-sm text-gray-400 mb-1">Total Pesanan</p>
        <p class="text-2xl font-bold text-[#0F4C5C]">{{ $orders->total() }}</p>
    </div>
    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
        <p class="text-sm text-gray-400 mb-1">Total Pendapatan</p>
        <p class="text-2xl font-bold text-[#19A7CE]">Rp{{ number_format($totalRevenue, 0, ',', '.') }}</p>
    </div>
</div>

<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 bg-white rounded-2xl shadow-sm border border-gray-100">
        <div class="p-6 border-b border-gray-100">
            <h3 class="font-semibold text-[#0F4C5C]">Riwayat Pesanan</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead>
                    <tr class="border-b border-gray-100 bg-gray-50">
                        <th class="text-left py-3 px-4 text-gray-400 font-medium">Pelanggan</th>
                        <th class="text-right py-3 px-4 text-gray-400 font-medium">Total</th>
                        <th class="text-center py-3 px-4 text-gray-400 font-medium">Item</th>
                        <th class="text-center py-3 px-4 text-gray-400 font-medium">Status</th>
                        <th class="text-right py-3 px-4 text-gray-400 font-medium">Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($orders as $order)
                        <tr class="border-b border-gray-50 hover:bg-gray-50 cursor-pointer" onclick="window.location='{{ route('admin.orders.show', $order) }}'">
                            <td class="py-3 px-4 font-medium text-gray-700">{{ $order->customer_name }}</td>
                            <td class="py-3 px-4 text-right font-medium text-[#0F4C5C]">{{ $order->total_price_formatted }}</td>
                            <td class="py-3 px-4 text-center text-gray-500">{{ $order->total_items }}</td>
                            <td class="py-3 px-4 text-center">
                                <span class="px-3 py-1 rounded-full text-xs font-medium bg-yellow-50 text-yellow-600">{{ ucfirst($order->status) }}</span>
                            </td>
                            <td class="py-3 px-4 text-right text-gray-400 text-xs">{{ $order->created_at->format('d/m/Y H:i') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="py-12 text-center text-gray-400">Belum ada pesanan</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-6">
            {{ $orders->links() }}
        </div>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-gray-100">
        <div class="p-6 border-b border-gray-100">
            <h3 class="font-semibold text-[#0F4C5C]">Produk Paling Sering Dipesan</h3>
        </div>
        <div class="p-4 space-y-3">
            @forelse($topProducts as $item)
                <div class="flex items-center justify-between p-3 bg-gray-50 rounded-xl">
                    <span class="text-sm font-medium text-gray-700">{{ $item->product_name }}</span>
                    <span class="text-sm font-bold text-[#0F4C5C]">{{ $item->total_qty }}x</span>
                </div>
            @empty
                <p class="text-center text-gray-400 py-8">Belum ada data</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
