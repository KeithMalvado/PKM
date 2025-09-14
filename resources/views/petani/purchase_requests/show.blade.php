@extends('layouts.app')

@section('title', 'Nota Transaksi')

@section('content')
<div class="bg-white shadow-md rounded-lg overflow-hidden">
    <div class="px-6 py-4 border-b border-gray-200">
        <div class="flex justify-between items-center">
            <h3 class="text-lg font-semibold">Nota Transaksi #{{ $purchaseRequest->id }}</h3>
            <a href="{{ route('petani.purchase-requests.index') }}" class="text-blue-600 hover:text-blue-900">
                &larr; Kembali
            </a>
        </div>
    </div>

    <div class="p-6">
        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="bg-gray-50 p-4 rounded-lg mb-6">
            <h4 class="text-lg font-medium text-gray-900 mb-4">Detail Transaksi</h4>
            <dl class="grid grid-cols-1 md:grid-cols-2 gap-y-4">
                <div class="sm:grid sm:grid-cols-3 sm:gap-4">
                    <dt class="text-sm font-medium text-gray-500">ID Transaksi</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                        #{{ $purchaseRequest->id }}
                    </dd>
                </div>
                <div class="sm:grid sm:grid-cols-3 sm:gap-4">
                    <dt class="text-sm font-medium text-gray-500">Tanggal Transaksi</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                        {{ $purchaseRequest->created_at->format('d M Y H:i') }}
                    </dd>
                </div>
                <div class="sm:grid sm:grid-cols-3 sm:gap-4">
                    <dt class="text-sm font-medium text-gray-500">Status Transaksi</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                        @if($purchaseRequest->status === 'pending')
                            <span class="px-3 py-1 text-sm rounded-full bg-yellow-100 text-yellow-800">
                                Menunggu Persetujuan
                            </span>
                        @elseif($purchaseRequest->status === 'approved')
                            <span class="px-3 py-1 text-sm rounded-full bg-green-100 text-green-800">
                                Disetujui
                            </span>
                        @else
                            <span class="px-3 py-1 text-sm rounded-full bg-red-100 text-red-800">
                                Ditolak
                            </span>
                        @endif
                    </dd>
                </div>
                <div class="sm:grid sm:grid-cols-3 sm:gap-4">
                    <dt class="text-sm font-medium text-gray-500">Metode Pembayaran</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                        {{ ucfirst($purchaseRequest->payment) }}
                    </dd>
                </div>
                @if($purchaseRequest->proof_image)
                <div class="sm:grid sm:grid-cols-3 sm:gap-4">
                    <dt class="text-sm font-medium text-gray-500">Bukti Pembayaran</dt>
                    <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                        <a href="{{ asset('storage/' . $purchaseRequest->proof_image) }}" target="_blank" class="text-blue-600 hover:underline">
                            Lihat Bukti Pembayaran
                        </a>
                    </dd>
                </div>
                @endif
            </dl>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <div>
                <h5 class="text-md font-medium text-gray-700 mb-3">Informasi Pembelian</h5>
                <dl class="grid grid-cols-1 gap-y-4">
                    <div class="sm:grid sm:grid-cols-3 sm:gap-4">
                        <dt class="text-sm font-medium text-gray-500">Jenis Pupuk</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                            {{ $purchaseRequest->fertilizer->name }}
                        </dd>
                    </div>
                    <div class="sm:grid sm:grid-cols-3 sm:gap-4">
                        <dt class="text-sm font-medium text-gray-500">Jumlah</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                            {{ number_format($purchaseRequest->quantity, 0) }} kg
                        </dd>
                    </div>
                    <div class="sm:grid sm:grid-cols-3 sm:gap-4">
                        <dt class="text-sm font-medium text-gray-500">Harga Satuan</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                            Rp {{ number_format($purchaseRequest->fertilizer->price, 0) }}
                        </dd>
                    </div>
                    <div class="sm:grid sm:grid-cols-3 sm:gap-4">
                        <dt class="text-sm font-medium text-gray-500">Total Harga</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                            Rp {{ number_format($purchaseRequest->total_price, 0) }}
                        </dd>
                    </div>
                    <div class="sm:grid sm:grid-cols-3 sm:gap-4">
                        <dt class="text-sm font-medium text-gray-500">Catatan</dt>
                        <dd class="mt-1 text-sm text-gray-900 sm:mt-0 sm:col-span-2">
                            {{ $purchaseRequest->notes ?: '-' }}
                        </dd>
                    </div>
                </dl>
            </div>
        </div>
        <div class="mt-6 border-t pt-6 flex justify-end space-x-4">
            <!-- Tombol Batalkan Permintaan -->
            @if($purchaseRequest->status === 'pending')
                <form action="{{ route('petani.purchase-requests.cancel', $purchaseRequest) }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-white hover:bg-red-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500" onclick="return confirm('Apakah Anda yakin ingin membatalkan permintaan ini?')">
                        Batalkan
                    </button>
                </form>
            @endif

            <!-- Tombol Cetak Nota -->
            <button onclick="window.print()"
                    class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                Cetak Nota
            </button>
        </div>
    </div>
</div>
@endsection
