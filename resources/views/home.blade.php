@extends('layouts.public')

@section('title', 'Warung Aku - Belanja Mudah di Warung Aku')

@section('content')
{{-- Hero --}}
<section class="relative bg-gradient-to-br from-[#0F4C5C] to-[#146C94] overflow-hidden">
    <div class="absolute inset-0 opacity-10">
        <svg class="w-full h-full" viewBox="0 0 1440 320" xmlns="http://www.w3.org/2000/svg"><path fill="#ffffff" d="M0,224L48,213.3C96,203,192,181,288,181.3C384,181,480,203,576,224C672,245,768,267,864,261.3C960,256,1056,224,1152,197.3C1248,171,1344,149,1392,138.7L1440,128L1440,320L1392,320C1344,320,1248,320,1152,320C1056,320,960,320,864,320C768,320,672,320,576,320C480,320,384,320,288,320C192,320,96,320,48,320L0,320Z"/></svg>
    </div>
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 md:py-32 relative z-10">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div class="text-center md:text-left">
                <h1 class="text-4xl sm:text-5xl md:text-6xl font-extrabold text-white leading-tight mb-6">
                    Belanja Mudah di <span class="text-[#19A7CE]">Warung Aku</span>
                </h1>
                <p class="text-lg sm:text-xl text-white/80 mb-8 max-w-lg">
                    Kebutuhan harian, makanan, minuman, dan produk pilihan dalam satu tempat.
                </p>
                <div class="flex flex-col sm:flex-row gap-4 justify-center md:justify-start">
                    <a href="{{ route('products.index') }}" class="inline-flex items-center justify-center px-8 py-4 bg-[#19A7CE] text-white font-semibold rounded-xl shadow-lg hover:bg-[#146C94] transition-all duration-300 transform hover:-translate-y-1">
                        Belanja Sekarang
                        <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7l5 5m0 0l-5 5m5-5H6" /></svg>
                    </a>
                    <a href="#produk-terbaru" class="inline-flex items-center justify-center px-8 py-4 bg-white/10 backdrop-blur-sm text-white font-semibold rounded-xl border border-white/20 hover:bg-white/20 transition-all duration-300">
                        Lihat Produk
                    </a>
                </div>
            </div>
            <div class="hidden md:flex justify-center">
                <div class="relative">
                    <div class="w-72 h-72 bg-[#19A7CE]/20 rounded-full blur-3xl absolute -top-10 -right-10"></div>
                    <div class="relative bg-white/10 backdrop-blur-sm rounded-2xl p-8 border border-white/20">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-white/10 rounded-xl p-4 text-center">
                                <div class="text-3xl mb-2">🛒</div>
                                <div class="text-white text-sm font-medium">Belanja Mudah</div>
                            </div>
                            <div class="bg-white/10 rounded-xl p-4 text-center">
                                <div class="text-3xl mb-2">🚚</div>
                                <div class="text-white text-sm font-medium">Cepat & Aman</div>
                            </div>
                            <div class="bg-white/10 rounded-xl p-4 text-center">
                                <div class="text-3xl mb-2">💰</div>
                                <div class="text-white text-sm font-medium">Harga Hemat</div>
                            </div>
                            <div class="bg-white/10 rounded-xl p-4 text-center">
                                <div class="text-3xl mb-2">⭐</div>
                                <div class="text-white text-sm font-medium">Produk Terbaik</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Kategori --}}
<section class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl sm:text-4xl font-bold text-[#0F4C5C] mb-4">Kategori Produk</h2>
            <p class="text-gray-500 max-w-2xl mx-auto">Temukan berbagai kebutuhan Anda dalam kategori berikut</p>
        </div>
        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4">
            @forelse($categories as $category)
                <a href="{{ route('products.index', ['category' => $category->slug]) }}" class="group bg-[#F8FAFC] rounded-2xl p-6 text-center hover:shadow-lg hover:bg-[#EAFDFC] transition-all duration-300">
                    <div class="w-16 h-16 mx-auto mb-4 rounded-full bg-gradient-to-br from-[#0F4C5C] to-[#19A7CE] flex items-center justify-center text-white text-2xl font-bold group-hover:scale-110 transition-transform">
                        {{ substr($category->name, 0, 1) }}
                    </div>
                    <h3 class="font-semibold text-[#0F4C5C] group-hover:text-[#146C94]">{{ $category->name }}</h3>
                    <p class="text-xs text-gray-400 mt-1">{{ $category->active_products_count }} produk</p>
                </a>
            @empty
                <p class="col-span-5 text-center text-gray-400">Belum ada kategori</p>
            @endforelse
        </div>
    </div>
</section>

{{-- Produk Terlaris --}}
@if($bestSellers->isNotEmpty())
<section class="py-16 bg-[#F8FAFC]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-10">
            <div>
                <h2 class="text-3xl sm:text-4xl font-bold text-[#0F4C5C] mb-2">Produk Terlaris</h2>
                <p class="text-gray-500">Paling laris di Warung Aku</p>
            </div>
            <a href="{{ route('products.index') }}" class="hidden sm:inline-flex items-center text-[#19A7CE] font-medium hover:text-[#146C94] transition-colors">
                Lihat Semua
                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
            </a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($bestSellers as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Produk Terbaru --}}
@if($newArrivals->isNotEmpty())
<section id="produk-terbaru" class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex items-center justify-between mb-10">
            <div>
                <h2 class="text-3xl sm:text-4xl font-bold text-[#0F4C5C] mb-2">Produk Terbaru</h2>
                <p class="text-gray-500">Baru datang di Warung Aku</p>
            </div>
            <a href="{{ route('products.index') }}" class="hidden sm:inline-flex items-center text-[#19A7CE] font-medium hover:text-[#146C94] transition-colors">
                Lihat Semua
                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" /></svg>
            </a>
        </div>
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach($newArrivals as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </div>
</section>
@endif

{{-- Tentang --}}
<section id="tentang" class="py-16 bg-[#0F4C5C]">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="grid md:grid-cols-2 gap-12 items-center">
            <div>
                <h2 class="text-3xl sm:text-4xl font-bold text-white mb-6">Tentang Warung Aku</h2>
                <div class="w-20 h-1 bg-[#19A7CE] mb-6"></div>
                <p class="text-white/80 leading-relaxed mb-6">
                    Warung Aku adalah platform belanja digital yang hadir untuk memudahkan Anda dalam memenuhi kebutuhan sehari-hari. Kami menyediakan berbagai macam produk mulai dari makanan, minuman, sembako, hingga kebutuhan rumah tangga.
                </p>
                <p class="text-white/80 leading-relaxed mb-8">
                    Dengan Warung Aku, Anda bisa berbelanja kapan saja dan di mana saja tanpa harus keluar rumah. Cukup pesan melalui website kami, dan pesanan Anda akan siap melalui WhatsApp.
                </p>
                <div class="grid grid-cols-3 gap-6">
                    <div class="text-center">
                        <div class="text-3xl font-bold text-[#19A7CE]">100+</div>
                        <div class="text-white/60 text-sm">Produk</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-[#19A7CE]">5</div>
                        <div class="text-white/60 text-sm">Kategori</div>
                    </div>
                    <div class="text-center">
                        <div class="text-3xl font-bold text-[#19A7CE]">1000+</div>
                        <div class="text-white/60 text-sm">Pelanggan</div>
                    </div>
                </div>
            </div>
            <div class="relative">
                <div class="bg-white/10 backdrop-blur-sm rounded-2xl p-8 border border-white/20">
                    <h3 class="text-xl font-bold text-white mb-4">Mengapa Memilih Kami?</h3>
                    <div class="space-y-4">
                        <div class="flex items-start space-x-3">
                            <div class="w-8 h-8 bg-[#19A7CE]/20 rounded-lg flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 text-[#19A7CE]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                            </div>
                            <p class="text-white/80 text-sm">Produk berkualitas dengan harga terjangkau</p>
                        </div>
                        <div class="flex items-start space-x-3">
                            <div class="w-8 h-8 bg-[#19A7CE]/20 rounded-lg flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 text-[#19A7CE]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                            </div>
                            <p class="text-white/80 text-sm">Pemesanan mudah melalui WhatsApp</p>
                        </div>
                        <div class="flex items-start space-x-3">
                            <div class="w-8 h-8 bg-[#19A7CE]/20 rounded-lg flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 text-[#19A7CE]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                            </div>
                            <p class="text-white/80 text-sm">Pelayanan ramah dan cepat</p>
                        </div>
                        <div class="flex items-start space-x-3">
                            <div class="w-8 h-8 bg-[#19A7CE]/20 rounded-lg flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4 text-[#19A7CE]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" /></svg>
                            </div>
                            <p class="text-white/80 text-sm">Berbagai pilihan produk lengkap</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- Testimoni --}}
<section id="testimoni" class="py-16 bg-white">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <h2 class="text-3xl sm:text-4xl font-bold text-[#0F4C5C] mb-4">Apa Kata Pelanggan?</h2>
            <p class="text-gray-500 max-w-2xl mx-auto">Testimoni dari pelanggan setia Warung Aku</p>
        </div>
        <div class="grid md:grid-cols-3 gap-6">
            <div class="bg-[#F8FAFC] rounded-2xl p-6 hover:shadow-lg transition-shadow">
                <div class="flex items-center space-x-1 text-yellow-400 mb-4">
                    @for($i = 0; $i < 5; $i++)
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                    @endfor
                </div>
                <p class="text-gray-600 text-sm leading-relaxed mb-4">"Belanja di Warung Aku sangat mudah dan praktis. Tinggal pesan lewat website, langsung bisa diambil. Produknya lengkap!"</p>
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-[#0F4C5C] to-[#19A7CE] rounded-full flex items-center justify-center text-white font-bold text-sm">SN</div>
                    <div>
                        <p class="font-semibold text-sm text-[#0F4C5C]">Siti Nurhaliza</p>
                        <p class="text-xs text-gray-400">Ibu Rumah Tangga</p>
                    </div>
                </div>
            </div>
            <div class="bg-[#F8FAFC] rounded-2xl p-6 hover:shadow-lg transition-shadow">
                <div class="flex items-center space-x-1 text-yellow-400 mb-4">
                    @for($i = 0; $i < 5; $i++)
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                    @endfor
                </div>
                <p class="text-gray-600 text-sm leading-relaxed mb-4">"Warung Aku jadi andalan saya buat belanja bulanan. Harganya bersahabat, pelayanannya ramah. Recommended!"</p>
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-[#0F4C5C] to-[#19A7CE] rounded-full flex items-center justify-center text-white font-bold text-sm">AR</div>
                    <div>
                        <p class="font-semibold text-sm text-[#0F4C5C]">Ahmad Rizki</p>
                        <p class="text-xs text-gray-400">Karyawan Swasta</p>
                    </div>
                </div>
            </div>
            <div class="bg-[#F8FAFC] rounded-2xl p-6 hover:shadow-lg transition-shadow">
                <div class="flex items-center space-x-1 text-yellow-400 mb-4">
                    @for($i = 0; $i < 5; $i++)
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                    @endfor
                </div>
                <p class="text-gray-600 text-sm leading-relaxed mb-4">"Suka banget sama Warung Aku! Pesanannya cepat diproses, tinggal chat WhatsApp langsung direspon. Mantap!"</p>
                <div class="flex items-center space-x-3">
                    <div class="w-10 h-10 bg-gradient-to-br from-[#0F4C5C] to-[#19A7CE] rounded-full flex items-center justify-center text-white font-bold text-sm">DP</div>
                    <div>
                        <p class="font-semibold text-sm text-[#0F4C5C]">Dewi Putri</p>
                        <p class="text-xs text-gray-400">Mahasiswi</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
@endsection
