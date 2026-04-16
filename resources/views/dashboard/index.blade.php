@extends('layouts.app')

@section('title', 'Dashboard - GSupply')

@section('content')
    <div class="flex items-center gap-2 text-sm text-gray-500 mb-3">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
        <span class="text-gray-300">›</span>
        <span class="font-medium text-gray-600">Dashboard</span>
    </div>

    <h2 class="text-[32px] font-bold text-[#0F172A] mb-8">Dashboard</h2>

    <div class="bg-white border border-gray-100 rounded-[20px] p-8 shadow-[0_2px_10px_rgba(0,0,0,0.02)] max-w-8x1 min-h-[200px]">
        <h3 class="text-xl font-semibold text-gray-900 mb-6">
            Selamat Datang, {{ auth()->check() ? auth()->user()->name : 'Petugas' }}!
        </h3>

        <div class="bg-[#F8FAFC] rounded-t-2xl p-10 text-center border-x border-t border-gray-100">
            <p class="text-[15px] font-medium text-gray-500 mb-4 uppercase tracking-wider">Total Penjualan Hari Ini</p>
            <div class="text-5xl font-bold text-purple-600 mb-4">{{ $totalPenjualanHariIni ?? 0 }}</div> 
            <p class="text-[15px] text-gray-500">Jumlah total penjualan yang terjadi hari ini.</p>
        </div>

        <div class="bg-gray-50 rounded-b-2xl py-4 text-center text-[13px] text-gray-400 border border-gray-100 mt-[1px]">
            Terakhir diperbarui: {{ \Carbon\Carbon::now()->setTimezone('Asia/Jakarta')->format('d M Y H:i') }}
        </div>
    </div>
@endsection