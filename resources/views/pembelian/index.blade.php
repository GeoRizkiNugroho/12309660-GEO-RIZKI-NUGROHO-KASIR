@extends('layouts.app')

@section('title', 'Pembelian - GSupply')

@push('styles')
    <style>
        /* CSS Khusus Untuk Cetak Struk di Halaman Ini */
        @media print {
            body * { visibility: hidden; }
            #printable-area, #printable-area * { visibility: visible; }
            #printable-area {
                position: absolute; left: 0; top: 0; width: 100%;
                max-width: 100%; margin: 0; padding: 0;
                box-shadow: none !important; border: none !important;
            }
            #printable-header { background-color: transparent !important; color: black !important; border-bottom: 2px solid #eee; }
            #printable-header h3, #printable-header span { color: black !important; }
            .no-print { display: none !important; }
        }
    </style>
@endpush

@section('search_bar')
    <input type="text" id="searchInput" placeholder="Cari nama pelanggan atau petugas..." class="w-full bg-transparent border-none focus:ring-0 text-sm placeholder-gray-400 outline-none">
@endsection

@section('content')
    <div class="bg-white border border-gray-100 rounded-2xl p-6 shadow-sm">
        <div class="mb-6 flex items-center justify-between">
            <a href="{{ route('pembelian.export') ?? '#' }}" class="bg-[#2b8cf7] hover:bg-blue-600 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors shadow-sm">
                Export Pembelian (.xlsx)
            </a>
            @if(auth()->check() && auth()->user()->role === 'kasir')
                <a href="{{ route('pembelian.create') ?? '#' }}" class="bg-purple-600 hover:bg-purple-700 text-white px-4 py-2 rounded-md text-sm font-medium transition-colors shadow-sm flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                    Tambah Pembelian
                </a>
            @endif
        </div>

        <div class="overflow-x-auto table-container">
            <table id="mainTable" class="w-full text-left border-collapse whitespace-nowrap">
                <thead>
                    <tr class="text-gray-500 text-sm font-semibold border-b border-gray-200">
                        <th class="py-4 px-4 w-12 text-center">#</th>
                        <th class="py-4 px-4">Nama Pelanggan</th>
                        <th class="py-4 px-4">Tanggal Pembelian</th>
                        <th class="py-4 px-4">Total Harga</th>
                        <th class="py-4 px-4">Dibuat Oleh</th>
                        <th class="py-4 px-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="text-gray-600 text-sm">
                    @forelse($transactions as $index => $item)
                    <tr class="border-b border-gray-100 hover:bg-gray-50">
                        <td class="py-3 px-4 font-medium text-center">{{ $transactions->firstItem() + $index }}</td>
                        <td class="py-3 px-4">{{ $item->customer->name ?? 'NON-MEMBER' }}</td>
                        <td class="py-3 px-4">{{ $item->created_at->format('d, F Y') }}</td>
                        <td class="py-3 px-4">Rp. {{ number_format($item->grand_total, 0, ',', '.') }}</td>
                        <td class="py-3 px-4">{{ $item->user->name ?? 'Petugas' }}</td>
                        <td class="py-3 px-4 text-right">
                        <button onclick="openModalDetail('{{ $item->id }}')" class="bg-[#facc15] hover:bg-yellow-500 text-white px-4 py-1.5 rounded text-xs font-semibold transition-colors">Lihat</button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="py-6 text-center text-gray-500 italic">Belum ada data pembelian.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="mt-6">
            {{ $transactions->links() }}
        </div>
    </div>
@endsection

@push('modals')
    <div id="detailModal" class="fixed inset-0 z-50 hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="fixed inset-0 bg-gray-900 bg-opacity-50 transition-opacity no-print" onclick="closeModal()"></div>

        <div class="fixed inset-0 z-10 overflow-y-auto">
            <div class="flex min-h-full items-end justify-center p-4 text-center sm:items-center sm:p-0">
                <div id="printable-area" class="relative transform overflow-hidden rounded-xl bg-white text-left shadow-xl transition-all sm:my-8 sm:w-full sm:max-w-2xl">
                    
                    <div id="printable-header" class="bg-purple-600 px-6 py-4 flex justify-between items-center">
                        <h3 class="text-lg font-semibold text-white" id="modal-title">Detail Transaksi <span id="modal-inv" class="font-normal text-purple-200 text-sm ml-2"></span></h3>
                        <button onclick="closeModal()" class="text-purple-200 hover:text-white transition-colors no-print">
                            <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                            </svg>
                        </button>
                    </div>

                    <div class="bg-white px-6 py-5">
                        <div class="grid grid-cols-2 gap-4 mb-6">
                            <div>
                                <p class="text-xs text-gray-500 uppercase font-semibold tracking-wider">Nama Pelanggan</p>
                                <p class="text-base font-medium text-gray-900 mt-1" id="modal-customer">Loading...</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 uppercase font-semibold tracking-wider">Tanggal Pembelian</p>
                                <p class="text-base font-medium text-gray-900 mt-1" id="modal-date">Loading...</p>
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 uppercase font-semibold tracking-wider">Dibuat Oleh</p>
                                <p class="text-base font-medium text-gray-900 mt-1" id="modal-staff">Loading...</p>
                            </div>
                        </div>

                        <div class="border border-gray-200 rounded-lg overflow-hidden">
                            <table class="min-w-full divide-y divide-gray-200 text-sm">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th scope="col" class="px-4 py-3 text-left font-medium text-gray-500">Nama Produk</th>
                                        <th scope="col" class="px-4 py-3 text-center font-medium text-gray-500">Qty</th>
                                        <th scope="col" class="px-4 py-3 text-right font-medium text-gray-500">Harga</th>
                                        <th scope="col" class="px-4 py-3 text-right font-medium text-gray-500">Subtotal</th>
                                    </tr>
                                </thead>
                                <tbody id="modal-tbody" class="bg-white divide-y divide-gray-200">
                                </tbody>
                                
                                <tfoot class="bg-purple-50 font-semibold text-sm">
                                    <tr id="row-subtotal-awal" class="hidden">
                                        <td colspan="3" class="px-4 py-2 pt-3 text-right text-gray-600">Total Harga:</td>
                                        <td class="px-4 py-2 pt-3 text-right text-gray-900" id="modal-subtotal-awal"></td>
                                    </tr>
                                    <tr id="row-diskon-poin" class="hidden text-red-500 border-b border-purple-100">
                                        <td colspan="3" class="px-4 py-2 pb-3 text-right">Potongan Poin:</td>
                                        <td class="px-4 py-2 pb-3 text-right" id="modal-diskon-poin"></td>
                                    </tr>
                                    <tr>
                                        <td colspan="3" class="px-4 py-3 text-right text-gray-900">Grand Total:</td>
                                        <td class="px-4 py-3 text-right text-purple-700 text-base" id="modal-total"></td>
                                    </tr>
                                    <tr class="border-t border-purple-200">
                                        <td colspan="3" class="px-4 py-2 text-right text-gray-600 pt-3">Tunai:</td>
                                        <td class="px-4 py-2 text-right text-gray-900 pt-3" id="modal-tunai"></td>
                                    </tr>
                                    <tr>
                                        <td colspan="3" class="px-4 py-2 text-right text-gray-600 pb-3">Kembalian:</td>
                                        <td class="px-4 py-2 text-right text-green-600 text-base pb-3" id="modal-kembalian"></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    </div>

                    <div class="bg-gray-50 px-6 py-4 flex justify-end items-center gap-3 rounded-b-xl border-t border-gray-100 no-print">
                        <button type="button" onclick="window.print()" class="rounded-lg bg-purple-600 px-4 py-2 text-sm font-medium text-white hover:bg-purple-700 transition-colors shadow-sm flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                            Cetak Struk
                        </button>
                        <button type="button" onclick="closeModal()" class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50 transition-colors">
                            Tutup
                        </button>
                    </div>

                </div>
            </div>
        </div>
    </div>
@endpush

@push('scripts')
    <script> 
        // Pencarian Tabel
        document.addEventListener('DOMContentLoaded', function() {
            const searchInput = document.getElementById('searchInput');
            
            if (searchInput) {
                searchInput.addEventListener('input', function(e) {
                    const searchTerm = e.target.value.toLowerCase();
                    const tableRows = document.querySelectorAll('#mainTable tbody tr');

                    tableRows.forEach(row => { 
                        if (row.querySelector('td[colspan]')) return;

                        const customerCell = row.querySelector('td:nth-child(2)');
                        const staffCell = row.querySelector('td:nth-child(5)');
                        
                        if (customerCell && staffCell) {
                            const customerName = customerCell.textContent.toLowerCase();
                            const staffName = staffCell.textContent.toLowerCase();

                            if (customerName.includes(searchTerm) || staffName.includes(searchTerm)) {
                                row.style.display = '';
                            } else {
                                row.style.display = 'none';
                            }
                        }
                    });
                });
            }
        });

        // Fetch Modal Detail Transaksi via AJAX
        const modal = document.getElementById('detailModal');

        async function openModalDetail(id) {
            modal.classList.remove('hidden');

            document.getElementById('modal-customer').textContent = 'Memuat...';
            document.getElementById('modal-date').textContent = 'Memuat...';
            document.getElementById('modal-staff').textContent = 'Memuat...';
            document.getElementById('modal-total').textContent = 'Rp. 0';
            
            // RESET TUNAI DAN KEMBALIAN
            document.getElementById('modal-tunai').textContent = 'Rp. 0';
            document.getElementById('modal-kembalian').textContent = 'Rp. 0';

            document.getElementById('modal-tbody').innerHTML = '<tr><td colspan="4" class="text-center py-4">Memuat data...</td></tr>';

            document.getElementById('row-subtotal-awal').classList.add('hidden');
            document.getElementById('row-diskon-poin').classList.add('hidden');

            try {
                const response = await fetch(`/pembelian/detail/${id}`);
                const data = await response.json();

                const formatRupiah = (number) => new Intl.NumberFormat('id-ID', { style: 'currency', currency: 'IDR', minimumFractionDigits: 0 }).format(number);

                document.getElementById('modal-inv').textContent = `#INV-${String(data.id).padStart(4, '0')}`;
                document.getElementById('modal-customer').textContent = data.customer?.name || 'NON-MEMBER';
                document.getElementById('modal-date').textContent = new Date(data.created_at).toLocaleDateString('id-ID', { day: 'numeric', month: 'long', year: 'numeric' });
                document.getElementById('modal-staff').textContent = data.user?.name || 'Petugas';

                const nominalDiskonPoin = Number(data.points_used) || 0; 
                
                if (nominalDiskonPoin > 0) { 
                    document.getElementById('row-subtotal-awal').classList.remove('hidden');
                    document.getElementById('row-diskon-poin').classList.remove('hidden');

                    document.getElementById('modal-subtotal-awal').textContent = formatRupiah(data.total_amount);
                    document.getElementById('modal-diskon-poin').textContent = `- ${formatRupiah(nominalDiskonPoin)}`;
                } else { 
                    document.getElementById('row-subtotal-awal').classList.add('hidden');
                    document.getElementById('row-diskon-poin').classList.add('hidden');
                }

                document.getElementById('modal-total').textContent = formatRupiah(data.grand_total);
                
                // INJECT DATA TUNAI DAN KEMBALIAN DARI JSON KE HTML
                const tunai = Number(data.cash_provided) || 0;
                const kembalian = Number(data.change_amount) || 0;
                
                document.getElementById('modal-tunai').textContent = formatRupiah(tunai);
                document.getElementById('modal-kembalian').textContent = formatRupiah(kembalian);

                let barisHTML = '';
                if(data.details && data.details.length > 0) {
                    data.details.forEach(detail => {
                        barisHTML += `
                            <tr>
                                <td class="px-4 py-3 text-gray-900">${detail.produk?.name || detail.produk?.nama_produk || 'Produk Dihapus'}</td>
                                <td class="px-4 py-3 text-center text-gray-900">${detail.quantity}</td>
                                <td class="px-4 py-3 text-right text-gray-900">${formatRupiah(detail.price_at_time)}</td>
                                <td class="px-4 py-3 text-right text-gray-900">${formatRupiah(detail.subtotal)}</td>
                            </tr>
                        `;
                    });
                } else {
                    barisHTML = '<tr><td colspan="4" class="text-center py-4 text-gray-500">Tidak ada detail produk.</td></tr>';
                }

                document.getElementById('modal-tbody').innerHTML = barisHTML;

            } catch (error) {
                console.error("Gagal mengambil data:", error);
                document.getElementById('modal-tbody').innerHTML = '<tr><td colspan="4" class="text-center py-4 text-red-500">Gagal mengambil data detail transaksi.</td></tr>';
            }
        }

        function closeModal() {
            modal.classList.add('hidden');
        }
    </script>
@endpush