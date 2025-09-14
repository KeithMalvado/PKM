@extends('layouts.app')

@section('title', 'Ajukan Pembelian Pupuk')

@section('content')
<div class="bg-white shadow-lg rounded-xl overflow-hidden border border-gray-200">
    <div class="px-6 py-4 bg-gradient-to-r from-blue-600 to-blue-700 text-white">
        <div class="flex justify-between items-center">
            <div>
                <h3 class="text-xl font-bold">Ajukan Pembelian Pupuk</h3>
                <p class="text-blue-100 text-sm mt-1">Lengkapi form di bawah untuk mengajukan pembelian pupuk</p>
            </div>
            <a href="{{ route('petani.purchase-requests.index') }}" 
               class="inline-flex items-center px-4 py-2 bg-white/20 hover:bg-white/30 rounded-lg transition-colors text-white font-medium">
                <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Kembali
            </a>
        </div>
    </div>
    
    <div class="p-6">
        @if ($errors->any())
            <div class="bg-red-50 border-l-4 border-red-400 p-4 rounded-r-lg mb-6 shadow-sm">
                <div class="flex">
                    <div class="flex-shrink-0">
                        <svg class="h-5 w-5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="ml-3">
                        <h3 class="text-sm font-medium text-red-800">Terdapat kesalahan dalam pengisian form:</h3>
                        <ul class="mt-2 text-sm text-red-700 list-disc pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            </div>
        @endif

        <form action="{{ route('petani.purchase-requests.store') }}" method="POST" enctype="multipart/form-data" 
            id="form-pembelian" x-data="formHandler()" @submit="handleSubmit($event)">
            @csrf

            <div class="space-y-8">
                <!-- Pilihan Pupuk -->
                <div class="bg-gray-50 p-6 rounded-xl border border-gray-200">
                    <h4 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10" />
                        </svg>
                        Pilih Jenis Pupuk
                    </h4>
                    
                    <label for="fertilizer_id" class="block text-sm font-medium text-gray-700 mb-2">Jenis Pupuk</label>
                    <select name="fertilizer_id"
                            id="fertilizer_id"
                            class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 transition-colors @error('fertilizer_id') border-red-300 @enderror"
                            required
                            onchange="updateFertilizerInfo(this.value)">
                        <option value="">Pilih Jenis Pupuk</option>
                        @foreach($fertilizers as $fertilizer)
                            <option value="{{ $fertilizer->id }}" {{ old('fertilizer_id') == $fertilizer->id ? 'selected' : '' }}>
                                {{ $fertilizer->name }} (Stok: {{ number_format($fertilizer->current_stock, 0) }} kg)
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Informasi Pupuk -->
                <div class="bg-gradient-to-br from-blue-50 to-indigo-50 rounded-xl p-6 border border-blue-200">
                    <h4 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Informasi Pupuk
                    </h4>

                    <!-- No Selection State -->
                    <div id="no-selection" class="text-center py-8 text-gray-500">
                        <div class="inline-flex items-center justify-center w-16 h-16 bg-gray-100 rounded-full mb-4">
                            <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <p class="text-lg font-medium">Silakan pilih jenis pupuk</p>
                        <p class="text-sm text-gray-400 mt-1">Informasi detail akan ditampilkan setelah memilih pupuk</p>
                    </div>

                    <!-- Fertilizer Info State -->
                    <div id="fertilizer-info" class="hidden">
                        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                            <!-- Kuota Card -->
                            <div class="bg-white rounded-lg p-5 shadow-sm border border-blue-100">
                                <div class="flex items-center mb-3">
                                    <div class="p-2 bg-blue-100 rounded-lg mr-3">
                                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                        </svg>
                                    </div>
                                    <h5 class="text-lg font-semibold text-gray-800">Kuota Anda</h5>
                                </div>
                                <div class="space-y-2">
                                    <div class="flex justify-between items-center">
                                        <span class="text-sm text-gray-600">Sisa Kuota:</span>
                                        <span id="info-quota" class="font-bold text-blue-600 text-lg">-</span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-sm text-gray-600">Telah Digunakan:</span>
                                        <span id="info-used" class="font-medium text-gray-700">-</span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-sm text-gray-600">Total Kuota:</span>
                                        <span id="info-total" class="font-medium text-gray-700">-</span>
                                    </div>
                                </div>
                            </div>

                            <!-- Stok Card -->
                            <div class="bg-white rounded-lg p-5 shadow-sm border border-green-100">
                                <div class="flex items-center mb-3">
                                    <div class="p-2 bg-green-100 rounded-lg mr-3">
                                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4" />
                                        </svg>
                                    </div>
                                    <h5 class="text-lg font-semibold text-gray-800">Stok Gudang</h5>
                                </div>
                                <div class="space-y-2">
                                    <div class="flex justify-between items-center">
                                        <span class="text-sm text-gray-600">Stok Tersedia:</span>
                                        <span id="info-stock" class="font-bold text-green-600 text-lg">-</span>
                                    </div>
                                    <div class="flex justify-between items-center">
                                        <span class="text-sm text-gray-600">Minimum Stok:</span>
                                        <span id="info-min-stock" class="font-medium text-gray-700">-</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Harga dan Maksimum Pembelian -->
                        <div class="mt-6 bg-white rounded-lg p-5 shadow-sm border border-indigo-100">
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="flex items-center">
                                    <div class="p-2 bg-indigo-100 rounded-lg mr-3">
                                        <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </div>
                                    <div>
                                        <div class="text-sm text-gray-600">Harga per kg:</div>
                                        <div id="info-price" class="text-lg font-bold text-indigo-600">Rp -</div>
                                    </div>
                                </div>
                                <div class="flex items-center">
                                    <div class="p-2 bg-purple-100 rounded-lg mr-3">
                                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6" />
                                        </svg>
                                    </div>
                                    <div>
                                        <div class="text-sm text-gray-600">Maksimum pembelian:</div>
                                        <div id="info-max" class="text-lg font-bold text-purple-600">- kg</div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Input Jumlah -->
                <div class="bg-gray-50 p-6 rounded-xl border border-gray-200">
                    <label for="quantity" class="block text-sm font-medium text-gray-700 mb-2">
                        Jumlah Pembelian (kg) <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <input type="number"
                               name="quantity"
                               id="quantity"
                               min="1"
                               step="1"
                               value="{{ old('quantity') }}"
                               class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 pl-4 pr-12 py-3 text-lg @error('quantity') border-red-300 @enderror"
                               oninput="updateTotal()"
                               placeholder="Masukkan jumlah dalam kg"
                               required>
                        <div class="absolute inset-y-0 right-0 flex items-center pr-3 pointer-events-none">
                            <span class="text-gray-500 text-sm font-medium">kg</span>
                        </div>
                    </div>
                    <p class="mt-2 text-sm text-gray-600 flex items-center">
                        <svg class="w-4 h-4 mr-1 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        Jumlah tidak boleh melebihi kuota dan stok yang tersedia
                    </p>
                </div>

                <!-- Total Harga -->
                <div class="bg-gradient-to-r from-green-50 to-emerald-50 p-6 rounded-xl border border-green-200 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="p-2 bg-green-100 rounded-lg mr-3">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z" />
                                </svg>
                            </div>
                            <div>
                                <h5 class="text-lg font-semibold text-gray-800">Total Pembayaran</h5>
                                <p class="text-sm text-gray-600">Harga yang harus dibayar</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <div id="total-price" class="text-2xl font-bold text-green-700">Rp 0</div>
                        </div>
                    </div>
                </div>

                <!-- Catatan -->
                <div class="bg-gray-50 p-6 rounded-xl border border-gray-200">
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">Catatan Tambahan</label>
                    <textarea name="notes"
                              id="notes"
                              rows="3"
                              class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500 resize-none"
                              placeholder="Tambahkan catatan jika diperlukan...">{{ old('notes') }}</textarea>
                </div>

                <!-- Metode Pembayaran -->
                <div x-data="{ metode: '{{ old('metode_pembayaran', 'cash') }}', showUpload: {{ old('metode_pembayaran') === 'qris' ? 'true' : 'false' }}, fileName: '' }" 
                     class="bg-gray-50 p-6 rounded-xl border border-gray-200">
                    <h4 class="text-lg font-semibold text-gray-800 mb-4 flex items-center">
                        <svg class="w-5 h-5 mr-2 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                        </svg>
                        Metode Pembayaran
                    </h4>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                        <!-- Cash Option -->
                        <button type="button"
                                @click="metode = 'cash'; showUpload = false; fileName = ''"
                                :class="metode === 'cash' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-gray-700 border-gray-300 hover:border-blue-400'"
                                class="p-4 rounded-lg border-2 transition-all duration-200 flex items-center justify-center space-x-3 font-medium">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                            <span>Bayar Tunai</span>
                        </button>

                        <!-- QRIS Option -->
                        <button type="button"
                                @click="metode = 'qris'; showUpload = true"
                                :class="metode === 'qris' ? 'bg-blue-600 text-white border-blue-600' : 'bg-white text-gray-700 border-gray-300 hover:border-blue-400'"
                                class="p-4 rounded-lg border-2 transition-all duration-200 flex items-center justify-center space-x-3 font-medium">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z" />
                            </svg>
                            <span>QRIS</span>
                        </button>
                    </div>

                    <input type="hidden" name="metode_pembayaran" :value="metode">

                    <!-- QRIS Payment Section -->
                    <div x-show="showUpload" x-cloak class="bg-white rounded-lg p-6 border border-gray-200">
                        <div class="text-center mb-6">
                            <h5 class="text-lg font-semibold text-gray-800 mb-2">Scan QR Code untuk Pembayaran</h5>
                            <div class="inline-block p-4 bg-white rounded-lg shadow-md border-2 border-gray-200">
                                <img src="{{ asset('storage/QRIS.jpg') }}" alt="QRIS Code" class="w-48 h-48 object-contain mx-auto" />
                            </div>
                            <p class="text-sm text-gray-600 mt-2">Scan menggunakan aplikasi mobile banking atau e-wallet Anda</p>
                        </div>
                        
                        <div class="space-y-4">
                            <label for="bukti_pembayaran" class="block text-sm font-medium text-gray-700">
                                Upload Bukti Pembayaran
                            </label>
                            
                            <div class="file-upload-zone border-2 border-dashed border-gray-300 rounded-lg p-6 text-center bg-gray-50 hover:bg-blue-50 transition-colors cursor-pointer"
                                 onclick="document.getElementById('bukti_pembayaran').click()">
                                <svg class="w-12 h-12 text-gray-400 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12" />
                                </svg>
                                <div x-show="!fileName">
                                    <p class="text-lg font-medium text-gray-700 mb-2">Klik untuk upload bukti pembayaran</p>
                                    <p class="text-sm text-gray-500">atau drag & drop file gambar di sini</p>
                                </div>
                                <div x-show="fileName" class="text-green-600">
                                    <svg class="w-8 h-8 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    <p class="font-medium" x-text="fileName"></p>
                                </div>
                            </div>
                            
                            <input type="file" 
                                   name="bukti_pembayaran" 
                                   id="bukti_pembayaran" 
                                   class="hidden" 
                                   accept="image/*"
                                   @change="fileName = $event.target.files[0]?.name || ''">
                            
                            <p class="text-sm text-gray-500 flex items-center">
                                <svg class="w-4 h-4 mr-1 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Format yang didukung: JPG, JPEG, PNG (maksimal 2MB)
                            </p>
                            
                            @error('bukti_pembayaran')
                                <p class="text-sm text-red-600 flex items-center">
                                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex justify-end pt-6 border-t border-gray-200">
                    <button type="submit"
                            :disabled="isSubmitting"
                            class="inline-flex items-center px-8 py-3 bg-gradient-to-r from-blue-600 to-blue-700 border border-transparent rounded-lg font-semibold text-white hover:from-blue-700 hover:to-blue-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 disabled:opacity-50 disabled:cursor-not-allowed transform transition-all duration-200 hover:scale-105 shadow-lg">
                        <span x-show="!isSubmitting" class="flex items-center">
                            <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 19l9 2-9-18-9 18 9-2zm0 0v-8" />
                            </svg>
                            Ajukan Pembelian
                        </span>
                        <span x-show="isSubmitting" class="flex items-center">
                            <div class="loading mr-2"></div>
                            Memproses...
                        </span>
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Alpine.js component untuk handle form
    function formHandler() {
        return {
            isSubmitting: false,
            handleSubmit(event) {
                // Jangan prevent default jika form valid
                const form = event.target;
                const fertilizerId = document.getElementById('fertilizer_id').value;
                const quantity = document.getElementById('quantity').value;
                
                if (!fertilizerId) {
                    event.preventDefault();
                    alert('Silakan pilih jenis pupuk terlebih dahulu');
                    return false;
                }
                
                if (!quantity || quantity <= 0) {
                    event.preventDefault();
                    alert('Silakan masukkan jumlah pembelian yang valid');
                    return false;
                }

                // Validasi kuota
                const data = fertilizerData[fertilizerId];
                if (data && quantity > data.quota) {
                    event.preventDefault();
                    alert('Jumlah melebihi kuota yang tersedia');
                    return false;
                }

                // Validasi stok
                if (data && quantity > data.stock) {
                    event.preventDefault();
                    alert('Jumlah melebihi stok yang tersedia');
                    return false;
                }
                
                // Set submitting state
                this.isSubmitting = true;
                
                // Reset submitting state after timeout (fallback)
                setTimeout(() => {
                    this.isSubmitting = false;
                }, 15000);
                
                // Allow form submission - jangan prevent default
                return true;
            }
        }
    }

    // Menyimpan data pupuk dalam JavaScript
    const fertilizerData = {
        @foreach($fertilizers as $fertilizer)
            "{{ $fertilizer->id }}": {
                stock: {{ $fertilizer->current_stock }},
                price: {{ $fertilizer->price }},
                quota: {{ isset($quotas[$fertilizer->id]) ? $quotas[$fertilizer->id]->allocated_amount - $quotas[$fertilizer->id]->used_amount : 0 }},
                used: {{ isset($quotas[$fertilizer->id]) ? $quotas[$fertilizer->id]->used_amount : 0 }},
                total: {{ isset($quotas[$fertilizer->id]) ? $quotas[$fertilizer->id]->allocated_amount : 0 }}
            },
        @endforeach
    };

    // Format angka dengan pemisah ribuan
    function formatNumber(num) {
        return new Intl.NumberFormat('id-ID').format(num);
    }

    // Update informasi pupuk saat pilihan berubah
    function updateFertilizerInfo(fertilizerId) {
        const noSelection = document.getElementById('no-selection');
        const fertilizerInfo = document.getElementById('fertilizer-info');

        // Jika tidak ada pupuk yang dipilih
        if (!fertilizerId || !fertilizerData[fertilizerId]) {
            noSelection.classList.remove('hidden');
            fertilizerInfo.classList.add('hidden');
            document.getElementById('total-price').textContent = 'Rp 0';
            document.getElementById('quantity').removeAttribute('max');
            return;
        }

        // Ambil data pupuk yang dipilih
        const data = fertilizerData[fertilizerId];

        // Hitung nilai-nilai yang diperlukan
        const minStockValue = Math.round(data.stock * 0.2);
        const maxBuy = Math.min(data.quota, data.stock);

        // Update tampilan
        document.getElementById('info-quota').textContent = formatNumber(data.quota) + ' kg';
        document.getElementById('info-used').textContent = formatNumber(data.used) + ' kg';
        document.getElementById('info-total').textContent = formatNumber(data.total) + ' kg';

        document.getElementById('info-stock').textContent = formatNumber(data.stock) + ' kg';
        document.getElementById('info-min-stock').textContent = formatNumber(minStockValue) + ' kg';

        document.getElementById('info-price').textContent = 'Rp ' + formatNumber(data.price);
        document.getElementById('info-max').textContent = formatNumber(maxBuy) + ' kg';

        // Set atribut max pada input jumlah
        document.getElementById('quantity').setAttribute('max', maxBuy);

        // Tampilkan panel informasi pupuk
        noSelection.classList.add('hidden');
        fertilizerInfo.classList.remove('hidden');

        // Update total harga
        updateTotal();
    }

    // Update total harga saat jumlah berubah
    function updateTotal() {
        const fertilizerId = document.getElementById('fertilizer_id').value;
        const quantity = parseFloat(document.getElementById('quantity').value);

        if (!fertilizerId || isNaN(quantity) || quantity <= 0 || !fertilizerData[fertilizerId]) {
            document.getElementById('total-price').textContent = 'Rp 0';
            return;
        }

        const data = fertilizerData[fertilizerId];
        const total = data.price * quantity;
        document.getElementById('total-price').textContent = 'Rp ' + formatNumber(total);
    }

    // Inisialisasi form
    document.addEventListener('DOMContentLoaded', function() {
        const fertilizerId = document.getElementById('fertilizer_id').value;
        if (fertilizerId) {
            updateFertilizerInfo(fertilizerId);
        }
    });
</script>
@endsection