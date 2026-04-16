@extends('layouts.app')

@section('title', 'Produk - GSupply')

@section('search_bar')
    <input type="text" id="searchInput" placeholder="Cari nama produk..." class="w-full bg-transparent border-none focus:ring-0 text-sm placeholder-gray-400 outline-none">
@endsection

@section('content')
    <div class="flex items-center gap-2 text-sm text-gray-500 mb-3">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
        <span class="text-gray-300">›</span>
        <span class="font-medium text-gray-600">Produk</span>
    </div>

    <div class="flex justify-between items-end mb-8">
        <h2 class="text-[32px] font-bold text-[#0F172A]">Produk</h2>
        
        @if(auth()->check() && auth()->user()->role === 'admin')
        <a href="{{ route('produk.create') }}" class="bg-[#2563EB] hover:bg-blue-700 text-white px-5 py-2.5 rounded-lg text-sm font-medium transition-colors shadow-sm inline-block">
            Tambah Produk
        </a>
        @endif
    </div>

    @if(session('success'))
    <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 rounded-r-lg shadow-sm">
        <div class="flex">
            <div class="flex-shrink-0">
                <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/></svg>
            </div>
            <div class="ml-3">
                <p class="text-sm text-green-700 font-medium">{{ session('success') }}</p>
            </div>
        </div>
    </div>
    @endif
    
    @if($errors->any())
    <div class="bg-red-50 border-l-4 border-red-500 p-4 mb-6 rounded-r-lg shadow-sm">
        <ul class="list-disc list-inside text-sm text-red-700">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="bg-white border border-gray-100 rounded-[20px] p-6 shadow-[0_2px_10px_rgba(0,0,0,0.02)]">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="text-gray-400 text-sm font-medium border-b border-gray-100">
                        <th class="py-4 px-4 w-16">#</th>
                        <th class="py-4 px-4">Nama Produk</th>
                        <th class="py-4 px-4">Harga</th>
                        <th class="py-4 px-4">Stok</th>
                        @if(auth()->check() && auth()->user()->role === 'admin')
                        <th class="py-4 px-4 text-right">Aksi</th>
                        @endif
                    </tr>
                </thead>
                <tbody class="text-gray-700 text-sm">
                    @forelse($products as $index => $product)
                    <tr class="border-b border-gray-50 hover:bg-gray-50 transition-colors">
                        <td class="py-4 px-4 font-semibold">{{ $index + 1 }}</td>
                        
                        <td class="py-4 px-4 flex items-center gap-4">
                            <div class="w-12 h-12 bg-gray-100 rounded-lg overflow-hidden flex items-center justify-center border border-gray-100">
                                @if($product->image)
                                    <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
                                @else
                                    <span class="text-[10px] text-gray-400 font-bold uppercase">No Img</span>
                                @endif
                            </div>
                            <span class="font-medium">{{ $product->name }}</span>
                        </td>
                        
                        <td class="py-4 px-4">Rp. {{ number_format($product->price, 0, ',', '.') }}</td>
                        
                        <td class="py-4 px-4">
                            <span class="px-2.5 py-1 rounded-full text-xs font-semibold {{ $product->stock > 10 ? 'bg-green-100 text-green-700' : ($product->stock > 0 ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                                {{ $product->stock }}
                            </span>
                        </td>
                        @if(auth()->check() && auth()->user()->role === 'admin')
                        <td class="py-4 px-4 flex justify-end items-center gap-1">
                            <button onclick="openEditModal('{{ $product->id }}', '{{ addslashes($product->name) }}', '{{ $product->price }}')" class="p-2 text-blue-600 hover:bg-blue-50 rounded-lg transition-colors" title="Edit Produk">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                            </button>
                            
                            <button onclick="openStockModal('{{ $product->id }}', '{{ $product->stock }}')" class="p-2 text-green-600 hover:bg-green-50 rounded-lg transition-colors" title="Update Stok">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path></svg>
                            </button>
                            
                            <button onclick="openDeleteModal('{{ $product->id }}')" class="p-2 text-rose-600 hover:bg-rose-50 rounded-lg transition-colors" title="Hapus Produk">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                            </button>
                        </td>
                        @endif
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-gray-400 italic">Belum ada data produk.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('modals')
    <div id="editModal" class="fixed inset-0 z-50 flex items-center justify-center hidden bg-black bg-opacity-50 transition-opacity">
        <div class="bg-white rounded-2xl p-8 w-full max-w-md shadow-2xl transform transition-transform scale-95">
            <h3 class="text-xl font-bold text-gray-900 mb-6">Edit Produk</h3>
            
            <form id="editForm" method="POST" action="" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Produk</label>
                        <input type="text" id="editName" name="name" required class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent text-sm">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Harga</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-500 text-sm">Rp</span>
                            <input type="number" id="editPrice" name="price" required min="0" class="w-full pl-10 px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent text-sm">
                        </div>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Ganti Gambar (Opsional)</label>
                        <input type="file" id="editImage" name="image" accept="image/*" class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100 cursor-pointer transition-colors">
                    </div>
                </div>
                <div class="flex justify-end gap-3 mt-8">
                    <button type="button" onclick="closeModal('editModal')" class="px-5 py-2 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">Batal</button>
                    <button type="submit" class="px-5 py-2 text-sm font-medium text-white bg-purple-600 rounded-lg hover:bg-purple-700 transition-colors">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <div id="updateStokModal" class="fixed inset-0 z-50 flex items-center justify-center hidden bg-black bg-opacity-50 transition-opacity">
        <div class="bg-white rounded-2xl p-8 w-full max-w-sm shadow-2xl transform transition-transform scale-95">
            <h3 class="text-xl font-bold text-gray-900 mb-2">Update Stok</h3>
            <p class="text-sm text-gray-500 mb-6">Sesuaikan jumlah stok untuk produk ini.</p>
            
            <form id="stockForm" method="POST" action="">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jumlah Stok Saat Ini: <span id="currentStock" class="font-bold text-purple-600">0</span></label>
                    <input type="number" id="editStock" name="stock" required min="0" class="w-full px-4 py-2 border border-gray-200 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm mt-2" placeholder="Masukkan jumlah stok baru">
                </div>
                <div class="flex justify-end gap-3 mt-8">
                    <button type="button" onclick="closeModal('updateStokModal')" class="px-5 py-2 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors">Batal</button>
                    <button type="submit" class="px-5 py-2 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 transition-colors">Update Stok</button>
                </div>
            </form>
        </div>
    </div>

    <div id="deleteModal" class="fixed inset-0 z-50 flex items-center justify-center hidden bg-black bg-opacity-50 transition-opacity">
        <div class="bg-white rounded-2xl p-8 w-full max-w-sm shadow-2xl transform transition-transform scale-95 text-center">
            <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                <svg class="w-8 h-8 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            </div>
            <h3 class="text-xl font-bold text-gray-900 mb-2">Hapus Produk?</h3>
            <p class="text-sm text-gray-500 mb-8">Apakah Anda yakin ingin menghapus produk ini? Data yang dihapus tidak dapat dikembalikan.</p>
            <div class="flex justify-center gap-3">
                <button type="button" onclick="closeModal('deleteModal')" class="px-6 py-2.5 text-sm font-medium text-gray-600 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors w-full">Batal</button>
                
                <form id="deleteForm" method="POST" action="" class="w-full">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="px-6 py-2.5 text-sm font-medium text-white bg-rose-600 rounded-lg hover:bg-rose-700 transition-colors w-full">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>
@endpush

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            
            if (searchInput) {
                searchInput.addEventListener('input', function(e) {
                    const searchTerm = e.target.value.toLowerCase();
                    const tableRows = document.querySelectorAll('tbody tr');

                    tableRows.forEach(row => {
                        if (row.querySelector('td[colspan]')) return;

                        const nameCell = row.querySelector('td:nth-child(2) span');
                        
                        if (nameCell) {
                            const productName = nameCell.textContent.toLowerCase();

                            if (productName.includes(searchTerm)) {
                                row.style.display = '';
                            } else {
                                row.style.display = 'none';
                            }
                        }
                    });
                });
            }
        });

        function openModal(modalId) {
            const modal = document.getElementById(modalId);
            modal.classList.remove('hidden');
            setTimeout(() => {
                modal.querySelector('div').classList.remove('scale-95');
                modal.querySelector('div').classList.add('scale-100');
            }, 10);
        }

        function closeModal(modalId) {
            const modal = document.getElementById(modalId);
            modal.querySelector('div').classList.remove('scale-100');
            modal.querySelector('div').classList.add('scale-95');
            setTimeout(() => {
                modal.classList.add('hidden');
            }, 150);
        }

        function openEditModal(id, name, price) {
            document.getElementById('editForm').action = `/produk/${id}`;
            document.getElementById('editName').value = name;
            document.getElementById('editPrice').value = price;
            openModal('editModal');
        }

        function openStockModal(id, currentStock) {
            document.getElementById('stockForm').action = `/produk/${id}/stock`;
            document.getElementById('currentStock').innerText = currentStock;
            document.getElementById('editStock').value = currentStock;
            openModal('updateStokModal');
        }

        function openDeleteModal(id) {
            document.getElementById('deleteForm').action = `/produk/${id}`;
            openModal('deleteModal');
        }
    </script>
@endpush