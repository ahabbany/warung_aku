<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>404 - Halaman Tidak Ditemukan</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css'])
</head>
<body class="font-sans bg-[#F8FAFC] text-[#1F2937]">
    <div class="min-h-screen flex items-center justify-center px-4">
        <div class="text-center max-w-lg">
            <h1 class="text-8xl font-extrabold text-[#0F4C5C] mb-4">404</h1>
            <div class="w-20 h-1 bg-[#19A7CE] mx-auto mb-6"></div>
            <h2 class="text-2xl font-bold text-gray-700 mb-4">Halaman Tidak Ditemukan</h2>
            <p class="text-gray-500 mb-8">Maaf, halaman yang Anda cari tidak ditemukan atau telah dipindahkan.</p>
            <a href="{{ route('home') }}" class="inline-flex items-center px-8 py-3 bg-[#0F4C5C] text-white font-semibold rounded-xl hover:bg-[#146C94] transition-all duration-300">
                Kembali ke Beranda
            </a>
        </div>
    </div>
</body>
</html>
