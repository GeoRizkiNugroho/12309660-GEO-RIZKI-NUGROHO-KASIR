<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>GSupply</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800 antialiased overflow-x-hidden">

    <nav class="bg-white fixed w-full top-0 z-50 shadow-sm">
        <div class="w-full px-4 md:px-8 lg:px-12 xl:px-16">
            <div class="flex justify-between items-center h-20">
                <div class="flex-shrink-0 flex items-center gap-2 cursor-pointer">
                    <div class="bg-purple-600 text-white p-1.5 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                    </div>
                    <span class="font-bold text-xl tracking-tight text-gray-900">GSupply</span>
                </div>

                <div class="hidden md:flex items-center">
                    <a href="{{ route('login') }}" class="bg-purple-600 hover:bg-purple-700 text-white px-6 py-2.5 rounded-full font-medium text-sm transition shadow-md shadow-purple-500/30">
                        Coba Gratis
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <section class="pt-32 pb-20 bg-gradient-to-br from-white to-purple-50/40 min-h-[100vh] flex items-center">
        <div class="w-full px-4 md:px-8 lg:px-12 xl:px-16">
            <div class="lg:grid lg:grid-cols-2 lg:gap-16 items-center">
                
                <div class="mb-12 lg:mb-0">
                    <h1 class="text-4xl sm:text-5xl lg:text-6xl xl:text-7xl font-extrabold text-gray-900 leading-tight mb-6">
                        Kelola Toko Jadi <br>
                        <span class="text-purple-600">Lebih Mudah</span> & <br>Cepat
                    </h1>
                    <p class="text-lg xl:text-xl text-gray-500 mb-8 max-w-2xl leading-relaxed">
                        GSupply adalah aplikasi kasir (POS) modern yang dirancang untuk membantu UMKM hingga bisnis besar mengelola transaksi, stok, dan laporan keuangan dalam satu platform.
                    </p>
                    
                    <div class="flex flex-col sm:flex-row gap-4 mb-8">
                        <a href="{{ route('login') }}" class="flex justify-center items-center bg-purple-600 hover:bg-purple-700 text-white px-8 py-3.5 rounded-xl font-semibold transition shadow-lg shadow-purple-600/30">
                            Mulai Sekarang
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                        <a href="#keunggulan" class="flex justify-center items-center bg-white border border-gray-200 hover:border-purple-300 hover:text-purple-700 text-gray-700 px-8 py-3.5 rounded-xl font-semibold transition shadow-sm">
                            Lihat Demo
                        </a>
                    </div>

                    <div class="flex items-center gap-6 text-sm text-gray-500 font-medium">
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                            Tanpa Kartu Kredit
                        </div>
                        <div class="flex items-center gap-2">
                            <svg class="w-5 h-5 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                            Gratis 14 Hari
                        </div>
                    </div>
                </div>

                <div class="relative lg:ml-auto w-full max-w-2xl xl:max-w-3xl">
                    <div class="bg-gray-100/80 rounded-3xl p-6 shadow-2xl border border-white backdrop-blur-sm relative z-10">
                        <div class="flex justify-between items-center mb-6">
                            <div class="h-4 w-32 bg-gray-300 rounded-full"></div>
                            <div class="h-8 w-8 bg-purple-600 rounded-full"></div>
                        </div>
                        <div class="grid grid-cols-3 gap-4 mb-6">
                            <div class="bg-white h-28 rounded-xl shadow-sm flex items-center justify-center hover:bg-purple-50 transition cursor-pointer group">
                                <svg class="w-8 h-8 text-gray-300 group-hover:text-purple-400 transition" fill="currentColor" viewBox="0 0 20 20"><path d="M4 3a2 2 0 100 4h12a2 2 0 100-4H4z"/><path fill-rule="evenodd" d="M3 8h14v7a2 2 0 01-2 2H5a2 2 0 01-2-2V8zm5 3a1 1 0 011-1h2a1 1 0 110 2H9a1 1 0 01-1-1z" clip-rule="evenodd"/></svg>
                            </div>
                            <div class="bg-white h-28 rounded-xl shadow-sm flex items-center justify-center hover:bg-purple-50 transition cursor-pointer group">
                                <svg class="w-8 h-8 text-gray-300 group-hover:text-purple-400 transition" fill="currentColor" viewBox="0 0 20 20"><path d="M13 6a3 3 0 11-6 0 3 3 0 016 0zM18 8a2 2 0 11-4 0 2 2 0 014 0zM14 15a4 4 0 00-8 0v3h8v-3zM6 8a2 2 0 11-4 0 2 2 0 014 0zM16 18v-3a5.972 5.972 0 00-.75-2.906A3.005 3.005 0 0119 15v3h-3zM4.75 12.094A5.973 5.973 0 004 15v3H1v-3a3 3 0 013.75-2.906z"/></svg>
                            </div>
                            <div class="bg-white h-28 rounded-xl shadow-sm flex items-center justify-center hover:bg-purple-50 transition cursor-pointer group">
                                <svg class="w-8 h-8 text-gray-300 group-hover:text-purple-400 transition" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M3 3a1 1 0 000 2v8a2 2 0 002 2h2.586l-1.293 1.293a1 1 0 101.414 1.414L10 15.414l2.293 2.293a1 1 0 001.414-1.414L12.414 15H15a2 2 0 002-2V5a1 1 0 100-2H3zm11.707 4.707a1 1 0 00-1.414-1.414L10 9.586 8.707 8.293a1 1 0 00-1.414 0l-2 2a1 1 0 101.414 1.414L8 10.414l1.293 1.293a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
                            </div>
                        </div>
                        <div class="bg-white p-8 rounded-xl shadow-sm space-y-4">
                            <div class="h-4 bg-gray-200 rounded w-full"></div>
                            <div class="h-4 bg-gray-200 rounded w-5/6"></div>
                            <div class="h-4 bg-gray-200 rounded w-4/6"></div>
                        </div>
                    </div>
                    <div class="absolute -top-10 -right-10 w-80 h-80 bg-purple-200 rounded-full mix-blend-multiply filter blur-3xl opacity-60"></div>
                </div>
            </div>
        </div>
    </section>

    <section id="keunggulan" class="py-24 bg-white scroll-mt-25 min-h-[60vh]">
        <div class="w-full px-4 md:px-8 lg:px-12 xl:px-16 text-center">
            <h3 class="text-purple-600 text-sm font-bold tracking-widest uppercase mb-2">Keunggulan Kami</h3>
            <h2 class="text-3xl md:text-4xl font-extrabold text-gray-900 mb-16">Mengapa Memilih GSupply?</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 xl:gap-12 text-left">
                
                <div class="bg-white rounded-3xl p-8 shadow-[0_10px_40px_-10px_rgba(0,0,0,0.08)] border border-gray-50 hover:-translate-y-1 hover:border-purple-100 transition duration-300">
                    <div class="w-12 h-12 bg-purple-50 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Transaksi Kilat</h3>
                    <p class="text-gray-500 leading-relaxed text-sm lg:text-base">
                        Proses pembayaran kurang dari 5 detik dengan integrasi berbagai metode pembayaran digital.
                    </p>
                </div>

                <div class="bg-white rounded-3xl p-8 shadow-[0_10px_40px_-10px_rgba(0,0,0,0.08)] border border-gray-50 hover:-translate-y-1 hover:border-purple-100 transition duration-300">
                    <div class="w-12 h-12 bg-purple-600 rounded-xl flex items-center justify-center mb-6 shadow-md shadow-purple-500/30">
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Manajemen Stok</h3>
                    <p class="text-gray-500 leading-relaxed text-sm lg:text-base">
                        Update stok otomatis secara real-time dan notifikasi saat barang mulai menipis.
                    </p>
                </div>

                <div class="bg-white rounded-3xl p-8 shadow-[0_10px_40px_-10px_rgba(0,0,0,0.08)] border border-gray-50 hover:-translate-y-1 hover:border-purple-100 transition duration-300">
                    <div class="w-12 h-12 bg-purple-50 rounded-xl flex items-center justify-center mb-6">
                        <svg class="w-6 h-6 text-purple-600" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M4 4a2 2 0 012-2h4.586A2 2 0 0112 2.586L15.414 6A2 2 0 0116 7.414V16a2 2 0 01-2 2H6a2 2 0 01-2-2V4z" clip-rule="evenodd"></path><path d="M12 2v5a1 1 0 001 1h5M6 10h8v2H6v-2zm0 4h5v2H6v-2z"></path></svg>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Laporan Akurat</h3>
                    <p class="text-gray-500 leading-relaxed text-sm lg:text-base">
                        Pantau omzet harian hingga bulanan dengan grafik yang mudah dimengerti dari mana saja.
                    </p>
                </div>

            </div>
        </div>
    </section>

    <footer class="bg-[#111827] pt-16 pb-8 border-t-4 border-gray-800">
        <div class="w-full px-4 md:px-8 lg:px-12 xl:px-16">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-12 mb-12">
                
                <div class="md:col-span-2">
                    <div class="flex items-center gap-2 mb-6 cursor-pointer">
                        <div class="bg-purple-600 text-white p-1 rounded-md">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path></svg>
                        </div>
                        <span class="font-bold text-2xl tracking-tight text-white">GSupply</span>
                    </div>
                    <p class="text-gray-400 text-sm leading-relaxed mb-6 max-w-md">
                        Memberdayakan jutaan pengusaha Indonesia dengan teknologi kasir yang handal dan mudah digunakan.
                    </p>
                    <div class="flex space-x-4">
                        <a href="#" class="w-8 h-8 rounded-full bg-gray-800 flex items-center justify-center text-gray-400 hover:text-white hover:bg-purple-600 transition">
                            <span class="font-bold text-xs">f</span>
                        </a>
                        <a href="#" class="w-8 h-8 rounded-full bg-gray-800 flex items-center justify-center text-gray-400 hover:text-white hover:bg-purple-600 transition">
                            <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.052.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98C8.333 23.986 8.741 24 12 24c3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 100 12.324 6.162 6.162 0 000-12.324zM12 16a4 4 0 110-8 4 4 0 010 8zm6.406-11.845a1.44 1.44 0 100 2.881 1.44 1.44 0 000-2.881z"/></svg>
                        </a>
                        <a href="#" class="w-8 h-8 rounded-full bg-gray-800 flex items-center justify-center text-gray-400 hover:text-white hover:bg-purple-600 transition">
                            <span class="font-bold text-xs tracking-tighter">in</span>
                        </a>
                    </div>
                </div>

                <div>
                    <h4 class="text-white font-semibold mb-6">Perusahaan</h4>
                    <ul class="space-y-4 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-purple-400 transition">Tentang Kami</a></li>
                        <li><a href="#" class="hover:text-purple-400 transition">Karir</a></li>
                        <li><a href="#" class="hover:text-purple-400 transition">Blog</a></li>
                        <li><a href="#" class="hover:text-purple-400 transition">Kontak</a></li>
                    </ul>
                </div>

                <div>
                    <h4 class="text-white font-semibold mb-6">Bantuan</h4>
                    <ul class="space-y-4 text-sm text-gray-400">
                        <li><a href="#" class="hover:text-purple-400 transition">Pusat Bantuan</a></li>
                        <li><a href="#" class="hover:text-purple-400 transition">Panduan Pengguna</a></li>
                        <li><a href="#" class="hover:text-purple-400 transition">Syarat & Ketentuan</a></li>
                        <li><a href="#" class="hover:text-purple-400 transition">Kebijakan Privasi</a></li>
                    </ul>
                </div>
            </div>
            
            <div class="border-t border-gray-800 pt-8 flex flex-col md:flex-row justify-between items-center text-xs text-gray-500">
                <p>&copy; 2026 GSupply. All rights reserved.</p>
            </div>
        </div>
    </footer>

</body>
</html>