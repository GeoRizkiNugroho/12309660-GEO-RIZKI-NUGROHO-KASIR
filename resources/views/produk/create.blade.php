@extends('layouts.app')

@section('title', 'Tambah Produk - GSupply')

@section('content')
    <div class="flex items-center gap-2 text-sm text-gray-500 mb-3">
        <a href="{{ route('produk.index') }}" class="hover:text-purple-600 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
        </a>
        <span class="text-gray-300">›</span>
        <a href="{{ route('produk.index') }}" class="font-medium hover:text-purple-600 transition-colors">Produk</a>
        <span class="text-gray-300">›</span>
        <span class="font-medium text-gray-600">Tambah Produk</span>
    </div>

    <h2 class="text-[32px] font-bold text-[#0F172A] mb-8">Produk</h2>

    <div class="bg-white border border-gray-100 rounded-[20px] p-8 shadow-[0_2px_10px_rgba(0,0,0,0.02)] max-w-8xl">
        
        <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-10 gap-y-6">
                
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">Nama Produk <span class="text-rose-500">*</span></label>
                    <input type="text" id="name" name="name" value="{{ old('name') }}" 
                        class="w-full px-4 py-2.5 rounded-lg border @error('name') border-rose-500 focus:ring-rose-500 @else border-gray-200 focus:border-purple-500 focus:ring-purple-500 @enderror outline-none transition-all placeholder-gray-400 text-sm"
                        placeholder="Masukkan nama produk">
                    @error('name')
                        <p class="mt-1.5 text-sm text-rose-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="image" class="block text-sm font-medium text-gray-700 mb-2">Gambar Produk <span class="text-rose-500">*</span></label>
                    <input type="file" id="image" name="image" 
                        class="w-full text-gray-500 border @error('image') border-rose-500 @else border-gray-200 focus:border-purple-500 focus:ring-purple-500 @enderror rounded-lg cursor-pointer outline-none transition-all text-sm
                        file:mr-4 file:py-2.5 file:px-4 file:border-0 file:border-r file:border-gray-200 file:text-sm file:font-medium file:bg-gray-50 file:text-gray-700 hover:file:bg-gray-100">
                    @error('image')
                        <p class="mt-1.5 text-sm text-rose-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="price" class="block text-sm font-medium text-gray-700 mb-2">Harga <span class="text-rose-500">*</span></label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                            <span class="text-gray-500 text-sm">Rp.</span>
                        </div>
                        <input type="number" id="price" name="price" value="{{ old('price') }}" 
                            class="w-full pl-12 px-4 py-2.5 rounded-lg border @error('price') border-rose-500 focus:ring-rose-500 @else border-gray-200 focus:border-purple-500 focus:ring-purple-500 @enderror outline-none transition-all placeholder-gray-400 text-sm"
                            placeholder="0">
                    </div>
                    @error('price')
                        <p class="mt-1.5 text-sm text-rose-500">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="stock" class="block text-sm font-medium text-gray-700 mb-2">Stok <span class="text-rose-500">*</span></label>
                    <input type="number" id="stock" name="stock" value="0" readonly
                        class="w-full px-4 py-2.5 rounded-lg border border-gray-200 bg-gray-100 outline-none text-sm text-gray-500 cursor-not-allowed">
                </div>

            </div>

            <div class="mt-10 flex justify-end gap-3">
                <a href="{{ route('produk.index') }}" class="px-6 py-2.5 rounded-lg text-sm font-medium text-gray-700 bg-white border border-gray-200 hover:bg-gray-50 transition-colors">
                    Batal
                </a>
                <button type="submit" class="px-8 py-2.5 rounded-lg text-sm font-medium text-white bg-purple-600 hover:bg-purple-700 focus:ring-4 focus:ring-purple-200 transition-all shadow-sm">
                    Simpan Produk
                </button>
            </div>

        </form>

    </div>
@endsection