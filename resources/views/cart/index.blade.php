@extends('layouts.public')

@section('title', 'Keranjang Belanja - Warung Aku')

@section('content')
<section class="py-12">
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-[#0F4C5C] mb-8">Keranjang Belanja</h1>

        @if(empty($cart))
            <div class="text-center py-16 bg-white rounded-2xl shadow-sm border border-gray-100">
                <svg class="w-20 h-20 mx-auto text-gray-300 mb-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 100 4 2 2 0 000-4z" /></svg>
                <p class="text-xl font-medium text-gray-400 mb-2">Keranjang belanja kosong</p>
                <p class="text-gray-400 mb-6">Mulai belanja yuk!</p>
                <a href="{{ route('products.index') }}" class="inline-flex items-center px-8 py-3 bg-[#0F4C5C] text-white font-semibold rounded-xl hover:bg-[#146C94] transition-all duration-300">
                    Belanja Sekarang
                </a>
            </div>
        @else
            <div class="space-y-4">
                @php $grandTotal = 0; @endphp
                @foreach($cart as $id => $item)
                    @php
                        $subtotal = $item['price'] * $item['quantity'];
                        $grandTotal += $subtotal;
                    @endphp
                    <div class="bg-white rounded-2xl p-4 sm:p-6 shadow-sm border border-gray-100 flex flex-col sm:flex-row gap-4 items-start">
                        <div class="w-full sm:w-24 h-24 rounded-xl overflow-hidden bg-gray-100 shrink-0">
                            <img src="{{ $item['image'] ?: 'https://via.placeholder.com/150' }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1 min-w-0">
                            <h3 class="font-semibold text-[#0F4C5C]">{{ $item['name'] }}</h3>
                            <p class="text-[#19A7CE] font-bold mt-1">{{ 'Rp' . number_format($item['price'], 0, ',', '.') }}</p>
                            <div class="flex items-center justify-between mt-3">
                                <form action="{{ route('cart.update', $id) }}" method="POST" class="flex items-center space-x-2">
                                    @csrf
                                    @method('PATCH')
                                    <div class="flex items-center border border-gray-200 rounded-lg overflow-hidden">
                                        <button type="button" onclick="this.parentNode.querySelector('input').stepDown(); this.closest('form').submit();" class="px-3 py-1.5 hover:bg-gray-50 text-gray-500 text-sm">-</button>
                                        <input type="number" name="quantity" value="{{ $item['quantity'] }}" min="1" max="{{ $item['stock'] }}" class="w-12 text-center py-1.5 border-x border-gray-200 outline-none text-sm" readonly>
                                        <button type="button" onclick="this.parentNode.querySelector('input').stepUp(); this.closest('form').submit();" class="px-3 py-1.5 hover:bg-gray-50 text-gray-500 text-sm">+</button>
                                    </div>
                                </form>
                                <form action="{{ route('cart.remove', $id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-400 hover:text-red-600 transition-colors p-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                    </button>
                                </form>
                            </div>
                        </div>
                        <div class="text-right shrink-0">
                            <p class="text-sm text-gray-400">Subtotal</p>
                            <p class="font-bold text-[#0F4C5C]">{{ 'Rp' . number_format($subtotal, 0, ',', '.') }}</p>
                        </div>
                    </div>
                @endforeach
            </div>

            <div class="mt-8 bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                <div class="flex items-center justify-between mb-4">
                    <span class="text-gray-500">Total Item:</span>
                    <span class="font-semibold text-[#0F4C5C]">{{ array_sum(array_column($cart, 'quantity')) }} item</span>
                </div>
                <div class="flex items-center justify-between mb-6">
                    <span class="text-lg font-semibold text-gray-700">Total Harga:</span>
                    <span class="text-2xl font-bold text-[#19A7CE]">{{ 'Rp' . number_format($grandTotal, 0, ',', '.') }}</span>
                </div>
                <form action="{{ route('checkout.process') }}" method="POST">
                    @csrf
                    <button type="submit" class="w-full py-4 bg-green-500 text-white font-bold rounded-xl hover:bg-green-600 transition-all duration-300 flex items-center justify-center space-x-2 text-lg">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 24 24"><path d="M17.472 14.382c-.297-.149-1.758-.867-2.03-.967-.273-.099-.471-.148-.67.15-.197.297-.767.966-.94 1.164-.173.199-.347.223-.644.075-.297-.15-1.255-.463-2.39-1.475-.883-.788-1.48-1.761-1.653-2.059-.173-.297-.018-.458.13-.606.134-.133.298-.347.446-.52.149-.174.198-.298.298-.497.099-.198.05-.371-.025-.52-.075-.149-.669-1.612-.916-2.207-.242-.579-.487-.5-.669-.51-.173-.008-.371-.01-.57-.01-.198 0-.52.074-.792.372-.272.297-1.04 1.016-1.04 2.479 0 1.462 1.065 2.875 1.213 3.074.149.198 2.096 3.2 5.077 4.487.709.306 1.262.489 1.694.625.712.227 1.36.195 1.871.118.571-.085 1.758-.719 2.006-1.413.248-.694.248-1.289.173-1.413-.074-.124-.272-.198-.57-.347m-5.421 7.403h-.004a9.87 9.87 0 01-5.031-1.378l-.361-.214-3.741.982.998-3.648-.235-.374a9.86 9.86 0 01-1.51-5.26c.001-5.45 4.436-9.884 9.888-9.884 2.64 0 5.122 1.03 6.988 2.898a9.825 9.825 0 012.893 6.994c-.003 5.45-4.437 9.884-9.885 9.884m8.413-18.297A11.815 11.815 0 0012.05 0C5.495 0 .16 5.335.157 11.892c0 2.096.547 4.142 1.588 5.945L.057 24l6.305-1.654a11.882 11.882 0 005.683 1.448h.005c6.554 0 11.89-5.335 11.893-11.893a11.821 11.821 0 00-3.48-8.413z"/></svg>
                        <span>Checkout via WhatsApp</span>
                    </button>
                </form>
            </div>
        @endif
    </div>
</section>
@endsection
