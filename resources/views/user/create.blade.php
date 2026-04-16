@extends('layouts.app')

@section('title', 'Tambah User - GSupply')

@section('content')
    <div class="flex items-center gap-2 text-sm text-gray-500 mb-3">
        <a href="{{ route('user.index') }}" class="hover:text-purple-600 transition-colors">User</a>
        <span class="text-gray-300">›</span>
        <span class="font-medium text-gray-600">Tambah User</span>
    </div>

    <div class="flex justify-between items-center mb-8">
        <h2 class="text-[32px] font-bold text-[#0F172A]">Tambah User</h2>
        <a href="{{ route('user.index') }}" class="text-sm font-medium text-gray-500 hover:text-purple-600 flex items-center gap-2 transition-colors">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
            Kembali ke Daftar
        </a>
    </div>

    <div class="bg-white border border-gray-100 rounded-[20px] p-8 shadow-[0_4px_24px_rgba(0,0,0,0.02)]">
        <form action="{{ route('user.store') }}" method="POST" class="space-y-6">
            @csrf
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-x-8 gap-y-6">
                
                <div class="form-group">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Email <span class="text-rose-500">*</span></label>
                    <div class="relative">
                        <input type="email" name="email" value="{{ old('email') }}" 
                            class="w-full border @error('email') border-rose-400 @else border-gray-200 @enderror rounded-lg px-4 py-2.5 text-gray-700 focus:ring-2 focus:ring-purple-500/20 focus:border-purple-500 focus:outline-none text-sm transition-all" 
                            placeholder="contoh: admin@gsupply.com" required>
                        @error('email')
                            <svg class="w-5 h-5 text-rose-500 absolute right-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        @enderror
                    </div>
                    @error('email')
                        <p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Nama Lengkap <span class="text-rose-500">*</span></label>
                    <div class="relative">
                        <input type="text" name="name" value="{{ old('name') }}" 
                            class="w-full border @error('name') border-rose-400 @else border-gray-200 @enderror rounded-lg px-4 py-2.5 text-gray-700 focus:ring-2 focus:ring-purple-500/20 focus:border-purple-500 focus:outline-none text-sm transition-all" 
                            placeholder="Masukkan nama lengkap" required>
                        @error('name')
                            <svg class="w-5 h-5 text-rose-500 absolute right-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        @enderror
                    </div>
                    @error('name')
                        <p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Role Akses <span class="text-rose-500">*</span></label>
                    <div class="relative">
                        <select name="role" class="w-full border @error('role') border-rose-400 @else border-gray-200 @enderror rounded-lg px-4 py-2.5 text-gray-700 appearance-none focus:ring-2 focus:ring-purple-500/20 focus:border-purple-500 focus:outline-none text-sm bg-white transition-all" required>
                            <option value="" disabled {{ old('role') ? '' : 'selected' }}>Pilih Role</option>
                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>Admin</option>
                            <option value="kasir" {{ old('role') == 'kasir' ? 'selected' : '' }}>Kasir</option>
                        </select>
                        <div class="absolute right-4 top-3 pointer-events-none text-gray-400">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        </div>
                    </div>
                    @error('role')
                        <p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>

                <div class="form-group">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Password <span class="text-rose-500">*</span></label>
                    <div class="relative">
                        <input type="password" name="password" 
                            class="w-full border @error('password') border-rose-400 @else border-gray-200 @enderror rounded-lg px-4 py-2.5 text-gray-700 focus:ring-2 focus:ring-purple-500/20 focus:border-purple-500 focus:outline-none text-sm transition-all" 
                            placeholder="Minimal 8 karakter" required>
                        @error('password')
                            <svg class="w-5 h-5 text-rose-500 absolute right-3 top-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        @enderror
                    </div>
                    @error('password')
                        <p class="text-rose-500 text-xs mt-1.5">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <div class="flex justify-end pt-6 border-t border-gray-50 gap-3">
                <button type="reset" class="px-6 py-2.5 text-sm font-medium text-gray-500 hover:text-gray-700 transition-colors">
                    Reset Form
                </button>
                <button type="submit" class="bg-purple-600 hover:bg-purple-700 text-white px-10 py-2.5 rounded-lg text-sm font-bold transition-all shadow-md hover:shadow-purple-200 active:scale-[0.98]">
                    Simpan User Baru
                </button>
            </div>
        </form>
    </div>
@endsection