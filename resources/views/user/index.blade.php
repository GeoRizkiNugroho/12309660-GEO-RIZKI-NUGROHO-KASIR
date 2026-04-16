@extends('layouts.app')

@section('title', 'User - GSupply')

@section('search_bar')
    <form action="{{ route('user.index') }}" method="GET" class="w-full">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama atau email user..." class="w-full bg-transparent border-none focus:ring-0 text-sm placeholder-gray-400 outline-none text-gray-700">
    </form>
@endsection

@section('content')
    <div class="flex items-center gap-2 text-sm text-gray-500 mb-3">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
        <span class="text-gray-300">›</span>
        <span class="font-medium text-gray-600">User</span>
    </div>

    <h2 class="text-[32px] font-bold text-[#0F172A] mb-8">User</h2>

    @if(session('success'))
    <div class="bg-green-50 border-l-4 border-green-500 p-4 mb-6 rounded-r-lg shadow-sm">
        <p class="text-sm text-green-700 font-medium">{{ session('success') }}</p>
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
        
        <div class="flex justify-end mb-6">
            <a href="{{ route('user.create') }}" class="bg-[#2563EB] hover:bg-blue-700 text-white px-5 py-2.5 rounded-lg text-sm font-medium transition-colors shadow-sm inline-block">
                Tambah User
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="text-gray-400 text-sm font-medium border-b border-gray-100">
                        <th class="py-4 px-4 w-16">#</th>
                        <th class="py-4 px-4">Nama</th>
                        <th class="py-4 px-4">Email</th>
                        <th class="py-4 px-4">Role</th>
                        <th class="py-4 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700 text-sm">
                    @forelse($users as $index => $user)
                    <tr class="border-b border-gray-50 hover:bg-gray-50 transition-colors">
                        <td class="py-4 px-4 font-semibold">{{ $index + 1 }}</td>
                        <td class="py-4 px-4 font-medium text-gray-600">
                            {{ $user->name }}
                            @if($user->id == 1)
                                <span class="ml-2 inline-block px-2 py-0.5 bg-yellow-100 text-yellow-800 text-[10px] font-bold rounded-full" title="Admin Sistem Utama">UTAMA</span>
                            @endif
                        </td>
                        <td class="py-4 px-4 text-gray-500">{{ $user->email }}</td>
                        <td class="py-4 px-4">
                            <span class="px-3 py-1 rounded-full text-xs font-medium {{ $user->role === 'admin' ? 'bg-purple-100 text-purple-700' : 'bg-gray-100 text-gray-600' }}">
                                {{ $user->role }}
                            </span>
                        </td>
                        <td class="py-4 px-4 flex justify-end gap-2">
                            <button onclick="openEditModal('{{ $user->id }}', '{{ addslashes($user->name) }}', '{{ $user->email }}', '{{ $user->role }}')" class="bg-[#FACC15] hover:bg-yellow-500 text-white px-4 py-1.5 rounded-md font-medium transition-colors">Edit</button>
                            
                            @if(auth()->id() !== $user->id && $user->id != 1)
                            <button onclick="openDeleteModal('{{ $user->id }}')" class="bg-[#FB7185] hover:bg-rose-500 text-white px-4 py-1.5 rounded-md font-medium transition-colors">Hapus</button>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="py-8 text-center text-gray-400 italic">Belum ada data user.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection

@push('modals')
    <div id="editModal" class="hidden fixed inset-0 z-50 flex items-center justify-center">
        <div class="absolute inset-0 bg-black/40 backdrop-blur-sm transition-opacity" onclick="closeEditModal()"></div>
        
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-md mx-4 relative z-10 transform scale-95 transition-transform duration-300" id="editModalContent">
            <div class="px-6 py-4 border-b border-gray-100 flex justify-between items-center">
                <h3 class="text-lg font-bold text-gray-900">Edit User</h3>
                <button onclick="closeEditModal()" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                </button>
            </div>
            
            <form id="editForm" method="POST" action="" class="p-6 space-y-4">
                @csrf
                @method('PUT')
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama</label>
                    <input type="text" id="edit-nama" name="name" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-500 focus:outline-none" required>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" id="edit-email" name="email" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-500 focus:outline-none" required>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Role <span id="role-warning" class="text-xs text-red-500 hidden">(Terkunci untuk Admin Utama)</span></label>
                    <select id="edit-role" name="role" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-500 focus:outline-none" required>
                        <option value="kasir">Kasir</option>
                        <option value="admin">Admin</option>
                    </select>
                </div>
                
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password Baru (Opsional)</label>
                    <input type="password" id="edit-password" name="password" placeholder="••••••••" class="w-full border border-gray-300 rounded-lg px-4 py-2 focus:ring-2 focus:ring-purple-500 focus:outline-none">
                    <p class="text-xs text-gray-500 mt-1">* Kosongkan jika tidak ingin mengubah password</p>
                </div>

                <div class="pt-4 border-t border-gray-100 flex justify-end gap-3 mt-6">
                    <button type="button" onclick="closeEditModal()" class="px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">Batal</button>
                    <button type="submit" class="px-4 py-2 text-sm font-medium text-white bg-purple-600 rounded-lg hover:bg-purple-700 transition-colors">Simpan Perubahan</button>
                </div>
            </form>
        </div>
    </div>

    <div id="deleteModal" class="hidden fixed inset-0 z-50 flex items-center justify-center">
        <div class="absolute inset-0 bg-black/40 backdrop-blur-sm transition-opacity" onclick="closeDeleteModal()"></div>
        
        <div class="bg-white rounded-2xl shadow-xl w-full max-w-sm mx-4 relative z-10 text-center transform scale-95 transition-transform duration-300" id="deleteModalContent">
            <div class="p-6">
                <div class="w-16 h-16 bg-red-100 rounded-full flex items-center justify-center mx-auto mb-4">
                    <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                </div>
                <h3 class="text-xl font-bold text-gray-900 mb-2">Hapus User?</h3>
                <p class="text-gray-500 text-sm">Apakah Anda yakin ingin menghapus user ini? Tindakan ini tidak dapat dibatalkan.</p>
            </div>
            
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-100 rounded-b-2xl flex justify-center gap-3">
                <button type="button" onclick="closeDeleteModal()" class="w-full px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors">Batal</button>
                
                <form id="deleteForm" method="POST" action="" class="w-full">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="w-full px-4 py-2 text-sm font-medium text-white bg-rose-500 rounded-lg hover:bg-rose-600 transition-colors">Ya, Hapus</button>
                </form>
            </div>
        </div>
    </div>
@endpush

@push('scripts')
    <script>
        const editModal = document.getElementById('editModal');
        const editModalContent = document.getElementById('editModalContent');

        function openEditModal(id, nama, email, role) {
            document.getElementById('editForm').action = `/user/${id}`;
            document.getElementById('edit-nama').value = nama;
            document.getElementById('edit-email').value = email;
            document.getElementById('edit-password').value = '';
            
            const roleSelect = document.getElementById('edit-role');
            const roleWarning = document.getElementById('role-warning');
            roleSelect.value = role;

            if (id === '1' || id === 1) {
                roleSelect.disabled = true; 
                roleSelect.classList.add('bg-gray-100', 'cursor-not-allowed');
                roleWarning.classList.remove('hidden');
                
                if (!document.getElementById('hidden-role-input')) {
                    const hiddenInput = document.createElement('input');
                    hiddenInput.type = 'hidden';
                    hiddenInput.id = 'hidden-role-input';
                    hiddenInput.name = 'role';
                    hiddenInput.value = 'admin';
                    document.getElementById('editForm').appendChild(hiddenInput);
                }
            } else {
                roleSelect.disabled = false;
                roleSelect.classList.remove('bg-gray-100', 'cursor-not-allowed');
                roleWarning.classList.add('hidden');
                
                const hiddenInput = document.getElementById('hidden-role-input');
                if (hiddenInput) hiddenInput.remove();
            }

            editModal.classList.remove('hidden');
            setTimeout(() => {
                editModalContent.classList.remove('scale-95');
                editModalContent.classList.add('scale-100');
            }, 10);
        }

        function closeEditModal() {
            editModalContent.classList.remove('scale-100');
            editModalContent.classList.add('scale-95');
            setTimeout(() => {
                editModal.classList.add('hidden');
            }, 200);
        }

        const deleteModal = document.getElementById('deleteModal');
        const deleteModalContent = document.getElementById('deleteModalContent');

        function openDeleteModal(id) {
            document.getElementById('deleteForm').action = `/user/${id}`;
            
            deleteModal.classList.remove('hidden');
            setTimeout(() => {
                deleteModalContent.classList.remove('scale-95');
                deleteModalContent.classList.add('scale-100');
            }, 10);
        }

        function closeDeleteModal() {
            deleteModalContent.classList.remove('scale-100');
            deleteModalContent.classList.add('scale-95');
            setTimeout(() => {
                deleteModal.classList.add('hidden');
            }, 200);
        }
    </script>
@endpush