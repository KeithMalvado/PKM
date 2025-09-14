@extends('layouts.app')

@section('title', 'Stok Pupuk')

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="bg-gradient-to-r from-green-600 to-emerald-600 rounded-xl shadow-lg overflow-hidden">
        <div class="px-8 py-6 text-white">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-2xl font-bold mb-2">Informasi Stok Pupuk</h1>
                    <p class="text-green-100">Pantau ketersediaan pupuk bersubsidi secara real-time</p>
                </div>
                <div class="hidden md:block">
                    <div class="flex items-center space-x-4">
                        <div class="text-center">
                            <div class="text-2xl font-bold">{{ $fertilizers->count() }}</div>
                            <div class="text-sm text-green-100">Jenis Pupuk</div>
                        </div>
                        <div class="text-center">
                            <div class="text-2xl font-bold">{{ $fertilizers->where('current_stock', '>', 0)->count() }}</div>
                            <div class="text-sm text-green-100">Tersedia</div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Fertilizer Cards Grid -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse($fertilizers as $fertilizer)
        <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden hover:shadow-xl transition-all duration-300 transform hover:-translate-y-1">
            <!-- Card Header -->
            <div class="px-6 py-4 border-b border-gray-100">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-bold text-gray-900">{{ $fertilizer->name }}</h3>
                    @if($fertilizer->current_stock > $fertilizer->minimum_stock)
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                            <div class="w-2 h-2 bg-green-400 rounded-full mr-2 animate-pulse"></div>
                            Tersedia
                        </span>
                    @elseif($fertilizer->current_stock > 0)
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                            <div class="w-2 h-2 bg-yellow-400 rounded-full mr-2 animate-pulse"></div>
                            Menipis
                        </span>
                    @else
                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                            <div class="w-2 h-2 bg-red-400 rounded-full mr-2"></div>
                            Habis
                        </span>
                    @endif
                </div>
            </div>

            <!-- Card Body -->
            <div class="p-6">
                <!-- Description -->
                <p class="text-gray-600 text-sm mb-4 line-clamp-2">{{ $fertilizer->description ?? 'Tidak ada deskripsi' }}</p>

                <!-- Stock Information -->
                <div class="space-y-4">
                    <!-- Current Stock -->
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="p-2 bg-blue-100 rounded-lg mr-3">
                                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-700">Stok Saat Ini</p>
                                <p class="text-xs text-gray-500">Tersedia untuk pembelian</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-xl font-bold text-gray-900">{{ number_format($fertilizer->current_stock, 0) }}</p>
                            <p class="text-xs text-gray-500">kg</p>
                        </div>
                    </div>

                    <!-- Minimum Stock -->
                    <div class="flex items-center justify-between">
                        <div class="flex items-center">
                            <div class="p-2 bg-orange-100 rounded-lg mr-3">
                                <svg class="w-4 h-4 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L3.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                                </svg>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-gray-700">Stok Minimum</p>
                                <p class="text-xs text-gray-500">Batas peringatan</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-lg font-semibold text-gray-700">{{ number_format($fertilizer->minimum_stock, 0) }}</p>
                            <p class="text-xs text-gray-500">kg</p>
                        </div>
                    </div>

                    <!-- Stock Progress Bar -->
                    <div class="mt-4">
                        <div class="flex justify-between mb-2">
                            <span class="text-xs font-medium text-gray-700">Ketersediaan</span>
                            @php
                                $maxStock = max($fertilizer->minimum_stock * 3, $fertilizer->current_stock);
                                $stockPercentage = $maxStock > 0 ? ($fertilizer->current_stock / $maxStock) * 100 : 0;
                            @endphp
                            <span class="text-xs font-medium text-gray-700">{{ number_format($stockPercentage, 1) }}%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-3 overflow-hidden">
                            @php
                                if ($fertilizer->current_stock > $fertilizer->minimum_stock) {
                                    $barColor = 'bg-gradient-to-r from-green-400 to-green-600';
                                    $shadowColor = 'shadow-green-200';
                                } elseif ($fertilizer->current_stock > 0) {
                                    $barColor = 'bg-gradient-to-r from-yellow-400 to-yellow-600';
                                    $shadowColor = 'shadow-yellow-200';
                                } else {
                                    $barColor = 'bg-gradient-to-r from-red-400 to-red-600';
                                    $shadowColor = 'shadow-red-200';
                                }
                            @endphp
                            <div class="{{ $barColor }} h-3 rounded-full transition-all duration-500 ease-out {{ $shadowColor }} shadow-lg" 
                                 style="width: {{ $stockPercentage }}%"></div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Card Footer -->
            <div class="px-6 py-4 bg-gray-50 border-t border-gray-100">
                <div class="flex items-center justify-between">
                    <div class="flex items-center text-xs text-gray-500">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        Update terakhir: {{ $fertilizer->updated_at->diffForHumans() }}
                    </div>
                    @if($fertilizer->current_stock > 0)
                        <a href="{{ route('petani.purchase-requests.create') }}" 
                           class="inline-flex items-center px-3 py-1 text-xs font-medium text-blue-600 bg-blue-100 rounded-full hover:bg-blue-200 transition-colors duration-200">
                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                            </svg>
                            Beli Sekarang
                        </a>
                    @else
                        <span class="inline-flex items-center px-3 py-1 text-xs font-medium text-gray-500 bg-gray-100 rounded-full">
                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            Tidak Tersedia
                        </span>
                    @endif
                </div>
            </div>
        </div>
        @empty
        <div class="col-span-full">
            <div class="bg-white rounded-xl shadow-lg border border-gray-200 p-12 text-center">
                <div class="mx-auto w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mb-6">
                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
                <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak Ada Data Stok</h3>
                <p class="text-gray-500 mb-6">Saat ini tidak ada informasi stok pupuk yang tersedia.</p>
                <button onclick="window.location.reload()" 
                        class="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors duration-200">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"/>
                    </svg>
                    Refresh Halaman
                </button>
            </div>
        </div>
        @endforelse
    </div>

    <!-- Detailed Analytics Section -->
    @if($fertilizers->count() > 0)
    <div class="bg-white rounded-xl shadow-lg border border-gray-200 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-indigo-50">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-lg font-semibold text-gray-900">Analisis Ketersediaan Stok</h3>
                    <p class="text-sm text-gray-600 mt-1">Visualisasi detail tingkat stok setiap jenis pupuk</p>
                </div>
                <div class="text-xs text-gray-500">
                    <svg class="w-4 h-4 inline mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    Real-time data
                </div>
            </div>
        </div>
        
        <div class="p-6">
            <div class="space-y-6">
                @foreach($fertilizers as $fertilizer)
                <div class="bg-gray-50 rounded-lg p-4 border border-gray-200">
                    <div class="flex items-center justify-between mb-3">
                        <div class="flex items-center">
                            <div class="w-4 h-4 rounded-full mr-3 {{ $fertilizer->current_stock > $fertilizer->minimum_stock ? 'bg-green-400' : ($fertilizer->current_stock > 0 ? 'bg-yellow-400' : 'bg-red-400') }}"></div>
                            <div>
                                <h4 class="font-semibold text-gray-900">{{ $fertilizer->name }}</h4>
                                <p class="text-sm text-gray-600">{{ $fertilizer->description ?? 'Tidak ada deskripsi' }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <div class="text-xl font-bold text-gray-900">{{ number_format($fertilizer->current_stock, 0) }}</div>
                            <div class="text-sm text-gray-500">kg tersedia</div>
                        </div>
                    </div>
                    
                    @php
                        $maxStock = max($fertilizer->minimum_stock * 3, $fertilizer->current_stock);
                        $currentPercentage = $maxStock > 0 ? ($fertilizer->current_stock / $maxStock) * 100 : 0;
                        $minPercentage = $maxStock > 0 ? ($fertilizer->minimum_stock / $maxStock) * 100 : 0;
                    @endphp
                    
                    <!-- Enhanced Progress Bar -->
                    <div class="relative">
                        <div class="flex justify-between text-xs text-gray-600 mb-2">
                            <span>0 kg</span>
                            <span>{{ number_format($fertilizer->minimum_stock, 0) }} kg (Min)</span>
                            <span>{{ number_format($maxStock, 0) }} kg</span>
                        </div>
                        
                        <div class="relative w-full bg-gray-200 rounded-full h-4 overflow-hidden">
                            <!-- Minimum stock indicator -->
                            <div class="absolute top-0 bg-orange-300 h-full opacity-50 rounded-full" 
                                 style="width: {{ $minPercentage }}%"></div>
                            
                            <!-- Current stock bar -->
                            @php
                                if ($fertilizer->current_stock > $fertilizer->minimum_stock) {
                                    $barColor = 'bg-gradient-to-r from-green-400 to-green-600';
                                } elseif ($fertilizer->current_stock > 0) {
                                    $barColor = 'bg-gradient-to-r from-yellow-400 to-yellow-600';
                                } else {
                                    $barColor = 'bg-gradient-to-r from-red-400 to-red-600';
                                }
                            @endphp
                            <div class="{{ $barColor }} h-full rounded-full transition-all duration-700 ease-out shadow-lg relative" 
                                 style="width: {{ $currentPercentage }}%">
                                <div class="absolute inset-0 bg-white opacity-20 rounded-full"></div>
                            </div>
                            
                            <!-- Minimum stock line -->
                            <div class="absolute top-0 w-0.5 h-full bg-orange-600" 
                                 style="left: {{ $minPercentage }}%"></div>
                        </div>
                        
                        <div class="flex justify-between text-xs text-gray-500 mt-2">
                            <span>Stok Kosong</span>
                            <span>Batas Minimum</span>
                            <span>Stok Optimal</span>
                        </div>
                    </div>
                    
                    <!-- Stock Status Indicator -->
                    <div class="mt-3 flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            @if($fertilizer->current_stock > $fertilizer->minimum_stock)
                                <div class="flex items-center text-green-600">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                    </svg>
                                    <span class="text-sm font-medium">Stok Aman</span>
                                </div>
                            @elseif($fertilizer->current_stock > 0)
                                <div class="flex items-center text-yellow-600">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                    </svg>
                                    <span class="text-sm font-medium">Perlu Restock</span>
                                </div>
                            @else
                                <div class="flex items-center text-red-600">
                                    <svg class="w-4 h-4 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                    </svg>
                                    <span class="text-sm font-medium">Stok Habis</span>
                                </div>
                            @endif
                        </div>
                        
                        @php
                            $stockDifference = $fertilizer->current_stock - $fertilizer->minimum_stock;
                        @endphp
                        <div class="text-sm text-gray-600">
                            @if($stockDifference > 0)
                                <span class="text-green-600 font-medium">+{{ number_format($stockDifference, 0) }} kg</span> dari minimum
                            @elseif($stockDifference < 0)
                                <span class="text-red-600 font-medium">{{ number_format($stockDifference, 0) }} kg</span> dari minimum
                            @else
                                <span class="text-yellow-600 font-medium">Tepat di batas minimum</span>
                            @endif
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
    @endif
</div>

@push('styles')
<style>
    .line-clamp-2 {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }
    
    /* Custom animations */
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .animate-fade-in-up {
        animation: fadeInUp 0.6s ease-out;
    }
    
    /* Enhanced card hover effects */
    .card-hover {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
    }
    
    .card-hover:hover {
        transform: translateY(-4px);
        box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
    }
</style>
@endpush
@endsection