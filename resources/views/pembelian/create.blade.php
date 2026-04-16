@extends('layouts.app')

@section('title', 'Tambah Pembelian - GSupply')

@push('styles')
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <style>
        /* CSS Khusus Untuk Cetak Struk Kasir */
        @media print {
            body * {
                visibility: hidden;
            }
            #area-struk, #area-struk * {
                visibility: visible;
            }
            #area-struk {
                position: absolute;
                left: 0;
                top: 0;
                width: 100%;
                max-width: 100%;
                margin: 0;
                padding: 20px;
                box-shadow: none !important;
                border: none !important;
            }
            .no-print {
                display: none !important;
            }
        }
    </style>
@endpush

@section('content')
    <div class="max-w-5xl mx-auto mt-4 pb-20">

        <div id="view-cart" class="block">
            <div class="mb-6">
                <div class="flex items-center gap-2 text-sm text-gray-500 mb-2">
                    <a href="{{ route('pembelian.index') }}" class="hover:text-purple-600 transition-colors">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    </a>
                    <span class="text-gray-300">›</span>
                    <a href="{{ route('pembelian.index') }}" class="font-medium hover:text-purple-600 transition-colors">Pembelian</a>
                    <span class="text-gray-300">›</span>
                    <span class="font-medium text-gray-600">Transaksi Baru</span>
                </div>
                <h1 class="text-3xl font-bold text-gray-900">Pilih Produk</h1>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                @foreach($products as $item)
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 flex flex-col items-center text-center focus-within:ring-2 focus-within:ring-purple-500 transition-shadow {{ $item->stock == 0 ? 'opacity-50' : '' }}">
                    
                    <div class="w-32 h-32 bg-purple-50 rounded-xl mb-4 flex items-center justify-center text-purple-200 overflow-hidden border border-gray-100">
                        @if($item->image)
                            <img src="{{ asset('storage/' . $item->image) }}" alt="{{ $item->name }}" class="w-full h-full object-cover">
                        @else
                            <svg class="w-12 h-12" fill="currentColor" viewBox="0 0 24 24"><path d="M4 4h16v16H4V4zm2 2v12h12V6H6zm2 2h8v2H8V8zm0 4h5v2H8v-2z"></path></svg>
                        @endif
                    </div>

                    <h3 class="text-lg font-bold text-purple-900 mb-1">{{ $item->name }}</h3>
                    <p class="text-sm font-medium {{ $item->stock == 0 ? 'text-red-500' : 'text-gray-500' }} mb-2">Stok <span id="stok-{{ $item->id }}">{{ $item->stock }}</span></p>
                    <p class="text-base font-semibold text-gray-900 mb-6">Rp. {{ number_format($item->price, 0, ',', '.') }}</p>
                    
                    <div class="flex items-center gap-4 mb-4">
                        <button data-id="{{ $item->id }}" onclick="updateQty(this.dataset.id, -1)" class="w-8 h-8 rounded-full bg-purple-100 text-purple-700 hover:bg-purple-200 flex items-center justify-center font-bold transition-colors disabled:opacity-50 disabled:cursor-not-allowed" id="btn-min-{{ $item->id }}" disabled>-</button>
                        <span class="w-8 text-lg font-bold text-purple-700" id="qty-{{ $item->id }}">0</span>
                        <button data-id="{{ $item->id }}" onclick="updateQty(this.dataset.id, 1)" class="w-8 h-8 rounded-full bg-purple-600 text-white hover:bg-purple-700 flex items-center justify-center font-bold transition-colors disabled:opacity-50 disabled:cursor-not-allowed" id="btn-plus-{{ $item->id }}" {{ $item->stock == 0 ? 'disabled' : '' }}>+</button>
                    </div>
                    <div class="text-sm font-medium text-gray-500">
                        Sub Total <span class="text-purple-700 font-bold ml-1" id="subtotal-{{ $item->id }}">Rp. 0</span>
                    </div>
                </div>
                @endforeach
            </div>

            <div class="bg-white rounded-2xl shadow-[0_-4px_20px_rgba(0,0,0,0.05)] border border-gray-100 p-6 flex flex-col md:flex-row justify-between items-center gap-4 sticky bottom-4 z-10">
                <div>
                    <p class="text-sm font-semibold text-gray-500 uppercase tracking-wider mb-1">Total Belanja</p>
                    <p class="text-3xl font-bold text-purple-700" id="grand-total">Rp. 0</p>
                </div>
                <button onclick="goToCheckout()" id="btn-checkout" class="w-full md:w-auto bg-purple-600 hover:bg-purple-700 text-white font-medium px-8 py-3 rounded-lg shadow-sm transition-colors focus:ring-4 focus:ring-purple-200 opacity-50 cursor-not-allowed" disabled>
                    Checkout Sekarang
                </button>
            </div>
        </div>

        <div id="view-checkout" class="hidden">
            <div class="mb-6 flex items-center gap-4">
                <button onclick="navigate('cart')" class="text-gray-400 hover:text-purple-600 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </button>
                <h1 class="text-3xl font-bold text-gray-900">Informasi Pembayaran</h1>
            </div>

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 grid grid-cols-1 md:grid-cols-2 gap-12">
                <div>
                    <h2 class="text-xl font-semibold mb-6 text-purple-900">Ringkasan Pesanan</h2>
                    <div id="checkout-item-list" class="mb-6 space-y-3"></div>
                    <hr class="border-gray-100 mb-6">
                    <div class="flex justify-between items-center">
                        <p class="font-bold text-lg text-gray-700">Total Tagihan</p>
                        <p class="font-bold text-2xl text-purple-700" id="checkout-grand-total">Rp. 0</p>
                    </div>
                </div>

                <div class="flex flex-col gap-6">
                    <div>
                        <label class="text-gray-600 font-medium mb-2 block">Status Pelanggan</label>
                        <select id="input-member-status" onchange="togglePhoneInput()" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-purple-500 focus:outline-none">
                            <option value="Bukan Member">Pelanggan Biasa</option>
                            <option value="Member">Member</option>
                        </select>
                    </div>

                    <div id="phone-container" class="hidden">
                        <label class="text-gray-600 font-medium mb-2 block">Nomor Telepon Member</label>
                        <input type="text" id="input-phone" placeholder="08..." minlength="12" maxlength="15" oninput="this.value = this.value.replace(/[^0-9]/g, '')" class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-purple-500 focus:outline-none">
                        <p id="error-phone" class="text-red-500 text-sm mt-1 hidden">Nomor telepon wajib diisi minimal 12 angka.</p>
                    </div>

                    <div>
                        <label class="text-gray-600 font-medium mb-2 block">Uang Tunai (Pembayaran)</label>
                        <input type="number" id="input-bayar" placeholder="Masukkan nominal..." class="w-full border border-gray-300 rounded-lg px-4 py-2.5 focus:ring-2 focus:ring-purple-500 focus:outline-none">
                        <p id="error-bayar" class="text-red-500 text-sm mt-1 hidden">Uang yang diinput kurang dari total tagihan.</p>
                    </div>

                    <div class="flex justify-end mt-4">
                        <button onclick="processPayment(event)" class="bg-purple-600 hover:bg-purple-700 text-white px-8 py-3 rounded-lg font-medium transition-colors w-full md:w-auto">Lanjutkan</button>
                    </div>
                </div>
            </div>
        </div>

        <div id="view-poin" class="hidden">
            <div class="mb-6 flex items-center gap-4">
                <button onclick="navigate('checkout')" class="text-gray-400 hover:text-purple-600 transition-colors">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                </button>
                <h1 class="text-3xl font-bold text-gray-900">Tukar Poin Member</h1>
            </div>
            
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-8 grid grid-cols-1 md:grid-cols-2 gap-12">
                <div class="flex flex-col gap-6">
                    <div>
                        <label class="text-gray-500 mb-1 block">Nama Member</label>
                        <input type="text" id="display-member-name" class="w-full border border-gray-200 bg-white rounded-lg px-4 py-2.5 text-gray-700 focus:ring-2 focus:ring-purple-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="text-gray-500 mb-1 block">Poin Baru (1% dari transaksi)</label>
                        <input type="text" id="display-poin" readonly class="w-full border border-purple-200 bg-purple-50 rounded-lg px-4 py-2.5 text-purple-700 font-bold outline-none cursor-not-allowed">
                    </div>
                    
                    <div class="mt-2 bg-gray-50 p-5 rounded-xl border border-gray-200">
                        <label class="flex items-center gap-3 cursor-pointer">
                            <input type="checkbox" id="checkbox-use-poin" onchange="updatePoinCalculationUI()" class="w-5 h-5 rounded border-gray-300 text-purple-600 focus:ring-purple-500">
                            <span class="text-gray-700 font-medium">Gunakan poin dari saldo member</span>
                        </label>
                        <p id="poin-warning" class="text-red-500 text-sm mt-2 hidden italic">Nomor belum terdaftar. Daftarkan nama di atas sebagai Member Baru.</p>
                        <p id="poin-info" class="text-green-600 text-sm mt-2 hidden italic font-medium">Saldo poin tersedia: <span id="saldo-poin-text">0</span></p>

                        <div class="mt-4 pt-4 border-t border-gray-200">
                            <div class="flex justify-between text-gray-600 mb-1">
                                <span>Total Belanja:</span>
                                <span id="poin-total-tagihan" class="font-semibold">Rp. 0</span>
                            </div>
                            <div class="flex justify-between text-purple-600 mb-1 hidden" id="poin-diskon-row">
                                <span>Diskon Poin:</span>
                                <span id="poin-diskon-nilai" class="font-semibold">- Rp. 0</span>
                            </div>
                            <div class="flex justify-between items-center text-gray-900 mt-3 pt-2 border-t border-purple-100">
                                <span class="font-bold">Total Tagihan Akhir:</span>
                                <span id="poin-total-akhir" class="font-bold text-xl text-purple-700">Rp. 0</span>
                            </div>

                            <div class="flex justify-between items-center text-gray-600 mt-2">
                                <span class="font-medium">Uang Tunai:</span>
                                <span id="poin-display-tunai" class="font-medium">Rp. 0</span>
                            </div>
                            <div class="flex justify-between items-center text-gray-900 mt-2 pt-2 border-t border-gray-200">
                                <span class="font-bold text-lg">Kembalian:</span>
                                <span id="poin-display-kembalian" class="font-bold text-2xl text-green-600">Rp. 0</span>
                            </div>

                            <p id="error-bayar-poin" class="text-red-500 text-sm mt-3 hidden">Uang tunai (<span id="poin-uang-tunai" class="font-semibold"></span>) tidak cukup untuk membayar tagihan ini.</p>
                        </div>
                    </div>

                    <div class="flex justify-end mt-2">
                        <button id="btn-selesai-transaksi" onclick="processPoin(event)" class="bg-purple-600 hover:bg-purple-700 text-white px-8 py-3 rounded-lg font-medium transition-colors w-full disabled:opacity-50 disabled:cursor-not-allowed">Selesaikan Transaksi</button>
                    </div>
                </div>
            </div>
        </div>

        <div id="view-receipt" class="hidden">
            <div class="flex justify-between items-center mb-6">
                <h1 class="text-3xl font-bold text-gray-900">Transaksi Berhasil</h1>
                
                <div class="flex gap-3">
                    <button onclick="window.print()" class="bg-purple-100 hover:bg-purple-200 text-purple-700 px-6 py-2 rounded-lg font-medium shadow-sm transition-colors flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                        Cetak Struk
                    </button>
                    <a href="{{ route('pembelian.index') }}" class="bg-gray-800 hover:bg-gray-900 text-white px-6 py-2 rounded-lg font-medium shadow-sm transition-colors">
                        Selesai & Kembali
                    </a>
                </div>
            </div>

            <div id="area-struk" class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden max-w-2xl mx-auto">
                <div class="p-8">
                    <div class="text-center mb-8">
                        <h2 class="text-2xl font-bold text-purple-900">GSupply</h2>
                        <p class="text-gray-500 text-sm">Jl. Raya Bogor No. 123</p>
                    </div>
                    
                    <div class="flex justify-between items-start mb-8 text-sm text-gray-600 border-b border-gray-100 pb-6">
                        <div id="struk-member-info" class="hidden">
                            <p class="font-bold text-gray-800">Pelanggan: <span id="struk-phone"></span></p>
                            <p id="struk-poin-sisa" class="text-purple-600 font-medium mt-1">Sisa Poin: 0</p>
                        </div>
                        <div id="struk-nomember-info" class="block">
                            <p class="font-bold text-gray-800">Pelanggan Umum</p>
                        </div>
                        <div class="text-right">
                            <p>No: <span id="struk-invoice" class="font-bold">INV-0000</span></p>
                            <p>Kasir: {{ auth()->user()->name ?? 'Sistem' }}</p>
                        </div>
                    </div>

                    <div id="struk-item-list" class="space-y-4 mb-8 border-b border-gray-100 pb-6 text-sm"></div>

                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between text-gray-500">
                            <p>Subtotal</p>
                            <p id="struk-subtotal">Rp. 0</p>
                        </div>
                        <div id="struk-row-poin" class="flex justify-between text-purple-600 font-medium hidden">
                            <p>Diskon Poin</p>
                            <p id="struk-poin-used">- Rp. 0</p>
                        </div>
                        <div class="flex justify-between items-center py-4 mt-4 border-t border-gray-900">
                            <p class="text-lg font-bold text-gray-900">TOTAL</p>
                            <div class="text-right flex items-center gap-2">
                                <span id="struk-coret" class="line-through text-gray-400 text-sm hidden">Rp. 0</span>
                                <p class="text-2xl font-bold text-gray-900" id="struk-grand-total">Rp. 0</p>
                            </div>
                        </div>
                        <div class="flex justify-between text-gray-600 pt-2">
                            <p>Tunai</p>
                            <p id="struk-tunai">Rp. 0</p>
                        </div>
                        <div class="flex justify-between text-gray-600">
                            <p>Kembalian</p>
                            <p class="font-bold text-green-600" id="struk-kembalian">Rp. 0</p>
                        </div>
                    </div>
                    
                    <div class="text-center mt-10 text-gray-400 text-xs italic">
                        <p>Terima kasih telah berbelanja di GSupply.</p>
                        <p>Barang yang sudah dibeli tidak dapat ditukar/dikembalikan.</p>
                    </div>
                </div>
            </div>
        </div>

    </div>
@endsection

@push('scripts')
    <script>
        let appState = {
            customerName: '', totalBelanja: 0, uangTunai: 0, 
            isMember: false, phone: '', isFirstPurchase: true, 
            usePoin: false, poinAvailable: 0, poinBalance: 0
        };

        const rawData = <?php echo json_encode($products); ?>;
        const products = {};
        rawData.forEach(item => {
            products[item.id] = {
                id: item.id, name: item.name, price: item.price, stock: item.stock, qty: 0
            };
        });

        function formatRupiah(number) {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency', currency: 'IDR', minimumFractionDigits: 0
            }).format(number).replace('Rp', 'Rp. ');
        }

        function navigate(viewName) {
            ['cart', 'checkout', 'poin', 'receipt'].forEach(v => {
                const el = document.getElementById(`view-${v}`);
                if (el) { el.classList.add('hidden'); el.classList.remove('block'); }
            });
            const target = document.getElementById(`view-${viewName}`);
            if (target) { target.classList.remove('hidden'); target.classList.add('block'); }
            window.scrollTo(0, 0);
        }

        function updateQty(id, change) {
            let product = products[id];
            if (change === 1 && product.qty < product.stock) product.qty++;
            else if (change === -1 && product.qty > 0) product.qty--;

            document.getElementById(`qty-${id}`).innerText = product.qty;
            document.getElementById(`subtotal-${id}`).innerText = formatRupiah(product.qty * product.price);
            document.getElementById(`btn-min-${id}`).disabled = (product.qty === 0);
            document.getElementById(`btn-plus-${id}`).disabled = (product.qty === product.stock);

            calculateGrandTotal();
        }

        function calculateGrandTotal() {
            appState.totalBelanja = Object.values(products).reduce((sum, p) => sum + (p.qty * p.price), 0);
            document.getElementById('grand-total').innerText = formatRupiah(appState.totalBelanja);
            
            const btnCheckout = document.getElementById('btn-checkout');
            const isEmpty = appState.totalBelanja === 0;
            btnCheckout.disabled = isEmpty;
            btnCheckout.classList.toggle('opacity-50', isEmpty);
            btnCheckout.classList.toggle('cursor-not-allowed', isEmpty);
        }

        function goToCheckout() {
            if(appState.totalBelanja === 0) return;
            
            const listContainer = document.getElementById('checkout-item-list');
            listContainer.innerHTML = '';
            Object.values(products).forEach(p => {
                if(p.qty > 0) {
                    listContainer.innerHTML += `
                        <div class="flex justify-between items-center text-gray-700">
                            <span>${p.name} <span class="text-gray-400 text-sm ml-2">x${p.qty}</span></span>
                            <span>${formatRupiah(p.qty * p.price)}</span>
                        </div>`;
                }
            });

            document.getElementById('checkout-grand-total').innerText = formatRupiah(appState.totalBelanja);
            navigate('checkout');
        }

        function togglePhoneInput() {
            const status = document.getElementById('input-member-status').value;
            appState.isMember = (status === 'Member');
            document.getElementById('phone-container').classList.toggle('hidden', !appState.isMember);
        }

        async function checkMemberFromDatabase(phone) {
            try {
                const response = await fetch(`/member/check?phone=${phone}`);
                const data = await response.json();
                
                if (data.exists) {
                    appState.isFirstPurchase = false;
                    appState.poinBalance = data.poin_balance ?? data.poin ?? data.saldo_poin ?? 0;
                    
                    const nameInput = document.getElementById('display-member-name');
                    nameInput.value = data.name;
                    nameInput.readOnly = true;
                    nameInput.classList.add('bg-gray-100'); 
                } else {
                    appState.isFirstPurchase = true;
                    appState.poinBalance = 0;
                    
                    const nameInput = document.getElementById('display-member-name');
                    nameInput.value = '';
                    nameInput.readOnly = false;
                    nameInput.classList.remove('bg-gray-100');
                    nameInput.placeholder = 'Ketik Nama Member Baru Di Sini...';
                }
                updatePoinUI();
            } catch (error) {
                console.error("Gagal cek member:", error);
                appState.isFirstPurchase = true;
                appState.poinBalance = 0;
                updatePoinUI();
            }
        }

        function updatePoinUI() {
            const checkbox = document.getElementById('checkbox-use-poin');
            const warning = document.getElementById('poin-warning');
            const info = document.getElementById('poin-info');
            
            document.getElementById('poin-total-tagihan').innerText = formatRupiah(appState.totalBelanja);
            
            if (appState.isFirstPurchase) {
                checkbox.disabled = true;
                checkbox.checked = false;
                warning.innerText = "Nomor belum terdaftar. Daftarkan nama di atas sebagai Member Baru.";
                warning.classList.remove('hidden', 'text-yellow-600');
                warning.classList.add('text-red-500');
                info.classList.add('hidden');
                
            } else if (appState.poinBalance <= 0) {
                checkbox.disabled = true;
                checkbox.checked = false;
                warning.innerText = "Pelanggan terdaftar, namun saldo poin saat ini Rp. 0 (Tidak bisa ditukar).";
                warning.classList.remove('hidden', 'text-red-500');
                warning.classList.add('text-yellow-600');
                info.classList.add('hidden');
                
            } else {
                checkbox.disabled = false;
                warning.classList.add('hidden');
                info.classList.remove('hidden');
                document.getElementById('saldo-poin-text').innerText = formatRupiah(appState.poinBalance);
            }
            updatePoinCalculationUI();
        }

        function updatePoinCalculationUI() {
            const isChecked = document.getElementById('checkbox-use-poin').checked;
            const discountRow = document.getElementById('poin-diskon-row');
            const btnSelesai = document.getElementById('btn-selesai-transaksi');
            
            let finalTotal = appState.totalBelanja;
            let poinYangDipakai = 0;
            
            if (isChecked && appState.poinBalance > 0) {
                poinYangDipakai = Math.min(appState.poinBalance, appState.totalBelanja);
                discountRow.classList.remove('hidden');
                document.getElementById('poin-diskon-nilai').innerText = `- ${formatRupiah(poinYangDipakai)}`;
                finalTotal = appState.totalBelanja - poinYangDipakai;
            } else {
                discountRow.classList.add('hidden');
            }
            
            document.getElementById('poin-total-akhir').innerText = formatRupiah(finalTotal);
            
            document.getElementById('poin-display-tunai').innerText = formatRupiah(appState.uangTunai);
            let kembalian = appState.uangTunai - finalTotal;
            document.getElementById('poin-display-kembalian').innerText = formatRupiah(kembalian > 0 ? kembalian : 0);
            
            const errorPoin = document.getElementById('error-bayar-poin');
            if (appState.uangTunai < finalTotal) {
                errorPoin.classList.remove('hidden');
                document.getElementById('poin-uang-tunai').innerText = formatRupiah(appState.uangTunai);
                if(btnSelesai) btnSelesai.disabled = true;
            } else {
                errorPoin.classList.add('hidden');
                if(btnSelesai) btnSelesai.disabled = false;
            }
        }

        async function processPayment(event) {
            const bayarInput = document.getElementById('input-bayar').value;
            appState.uangTunai = parseInt(bayarInput) || 0;
            appState.phone = document.getElementById('input-phone').value;

            if (!appState.isMember && appState.uangTunai < appState.totalBelanja) {
                document.getElementById('error-bayar').classList.remove('hidden');
                return;
            }
            document.getElementById('error-bayar').classList.add('hidden');

            if (appState.isMember) {
                
                // VALIDASI BARU: Cek Nomor Telepon wajib 12 Angka
                if(!appState.phone || appState.phone.length < 12) {
                    document.getElementById('error-phone').classList.remove('hidden');
                    return;
                } else {
                    document.getElementById('error-phone').classList.add('hidden');
                }

                const btn = event.target;
                btn.innerText = 'Mengecek Database...';
                btn.disabled = true;

                await checkMemberFromDatabase(appState.phone);
                
                appState.poinAvailable = appState.totalBelanja * 0.01;
                document.getElementById('display-poin').value = formatRupiah(appState.poinAvailable);
                
                btn.innerText = 'Lanjutkan';
                btn.disabled = false;
                navigate('poin');
            } else {
                appState.customerName = 'Pelanggan Umum';
                simpanKeDatabase(event);
            }
        }

        function processPoin(event) {
            appState.usePoin = document.getElementById('checkbox-use-poin').checked;
            
            let poinYangDipakai = appState.usePoin ? Math.min(appState.poinBalance, appState.totalBelanja) : 0;
            let finalTotal = appState.totalBelanja - poinYangDipakai;

            if (appState.uangTunai < finalTotal) {
                document.getElementById('error-bayar-poin').classList.remove('hidden');
                return; 
            }

            appState.customerName = document.getElementById('display-member-name').value;
            
            if (appState.isFirstPurchase && !appState.customerName) {
                alert("Harap ketik nama untuk mendaftarkan member baru ini!");
                return;
            }

            simpanKeDatabase(event);
        }

        async function simpanKeDatabase(event) {
            const keranjang = Object.values(products).filter(p => p.qty > 0);
            const btnElement = event.target;
            btnElement.innerText = 'Menyimpan...';
            btnElement.disabled = true;

            let poinYangDipakai = appState.usePoin ? Math.min(appState.poinBalance, appState.totalBelanja) : 0;

            try {
                const response = await fetch('/pembelian/store', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({
                        nama_pelanggan: appState.customerName,
                        keranjang: keranjang,
                        total_belanja: appState.totalBelanja,
                        uang_tunai: appState.uangTunai,
                        
                        is_member: appState.isMember,
                        is_new_member: appState.isFirstPurchase, 
                        phone: appState.phone,
                        
                        use_poin: appState.usePoin,
                        poin_digunakan: poinYangDipakai, 
                        poin_didapat: appState.isMember ? appState.poinAvailable : 0
                    })
                });

                const result = await response.json();
                if(result.success) {
                    generateReceipt(result.invoice_id);
                } else {
                    alert("Gagal: " + result.message);
                    btnElement.innerText = 'Selesaikan Transaksi';
                    btnElement.disabled = false;
                }
            } catch (error) {
                alert("Koneksi Server Bermasalah!");
                btnElement.disabled = false;
                btnElement.innerText = 'Selesaikan Transaksi';
            }
        }

        function generateReceipt(invoice_id) {
            let poinYangDipakai = appState.usePoin ? Math.min(appState.poinBalance, appState.totalBelanja) : 0;
            let grandTotalFinal = appState.totalBelanja;
            
            document.getElementById('struk-invoice').innerText = invoice_id;

            const strukItems = document.getElementById('struk-item-list');
            strukItems.innerHTML = '';
            Object.values(products).forEach(p => {
                if(p.qty > 0) {
                    strukItems.innerHTML += `
                        <div class="flex justify-between">
                            <p>${p.name} <br><span class="text-gray-400 text-xs">${p.qty} x ${formatRupiah(p.price)}</span></p>
                            <p class="font-medium text-gray-800">${formatRupiah(p.qty * p.price)}</p>
                        </div>`;
                }
            });

            document.getElementById('struk-subtotal').innerText = formatRupiah(appState.totalBelanja);
            document.getElementById('struk-tunai').innerText = formatRupiah(appState.uangTunai);

            if (appState.isMember) {
                document.getElementById('struk-member-info').classList.remove('hidden');
                document.getElementById('struk-nomember-info').classList.add('hidden');
                
                document.getElementById('struk-phone').innerText = `${appState.customerName} (${appState.phone})`;
                
                if (appState.usePoin) {
                    grandTotalFinal = appState.totalBelanja - poinYangDipakai;

                    document.getElementById('struk-row-poin').classList.remove('hidden');
                    document.getElementById('struk-poin-used').innerText = `- ${formatRupiah(poinYangDipakai)}`;
                    document.getElementById('struk-coret').classList.remove('hidden');
                    document.getElementById('struk-coret').innerText = formatRupiah(appState.totalBelanja);
                }
                
                let sisaPoinAkhir = appState.poinBalance - poinYangDipakai + appState.poinAvailable;
                document.getElementById('struk-poin-sisa').innerText = `Sisa Poin: ${formatRupiah(sisaPoinAkhir).replace('Rp. ', '')}`;
            }

            document.getElementById('struk-grand-total').innerText = formatRupiah(grandTotalFinal);
            
            let kembalian = appState.uangTunai - grandTotalFinal;
            document.getElementById('struk-kembalian').innerText = formatRupiah(kembalian > 0 ? kembalian : 0);

            navigate('receipt');
        }
    </script>
@endpush