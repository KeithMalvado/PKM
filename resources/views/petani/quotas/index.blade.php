@extends('layouts.app')

@section('title', 'Kuota Pupuk - Dashboard Petani')

@section('content')
<div class="min-h-screen bg-gray-50 py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Header Section -->
        <div class="mb-8">
            <div class="flex items-center justify-between">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Kuota Pupuk</h1>
                    <p class="mt-2 text-gray-600">Kelola dan pantau penggunaan kuota pupuk Anda</p>
                </div>
                <div class="flex items-center space-x-4">
                    <div class="bg-white rounded-lg px-4 py-2 shadow-sm border border-gray-200">
                        <div class="flex items-center space-x-2 text-sm">
                            <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                            <span class="text-gray-600">Kuota Aktif: {{ auth()->user()->quotas->where('allocated_amount', '>', 0)->count() }}</span>
                        </div>
                    </div>
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center px-4 py-2 bg-gray-100 text-gray-700 rounded-lg hover:bg-gray-200 transition-colors duration-200">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
                        </svg>
                        Kembali
                    </a>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">
            <!-- Kuota Section -->
            <div class="xl:col-span-2">
                <div class="bg-white shadow-lg rounded-2xl overflow-hidden border border-gray-100">
                    <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-blue-50 to-indigo-50">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-blue-100 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                            </div>
                            <h5 class="text-xl font-semibold text-gray-900">Detail Kuota Pupuk</h5>
                        </div>
                    </div>
                    <div class="p-6">
                        <div class="grid gap-6">
                            @forelse(auth()->user()->quotas as $quota)
                            <div class="group bg-gradient-to-r from-white to-gray-50 border border-gray-200 rounded-2xl p-6 hover:shadow-lg transition-all duration-300 hover:border-blue-200">
                                <div class="flex justify-between items-start mb-4">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-12 h-12 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center shadow-lg">
                                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <h6 class="text-lg font-semibold text-gray-900">{{ $quota->fertilizer->name }}</h6>
                                            <p class="text-sm text-gray-500">Pupuk Bersubsidi</p>
                                        </div>
                                    </div>
                                    @php
                                        $percentage = $quota->allocated_amount > 0 
                                            ? (($quota->allocated_amount - $quota->used_amount) / $quota->allocated_amount) * 100 
                                            : 0;
                                        $remaining = $quota->allocated_amount - $quota->used_amount;
                                    @endphp
                                    <div class="text-right">
                                        <span class="inline-flex items-center px-3 py-1.5 text-sm font-semibold rounded-full {{ $percentage <= 20 ? 'bg-red-100 text-red-700' : ($percentage <= 50 ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700') }}">
                                            {{ number_format($percentage, 0) }}% Tersisa
                                        </span>
                                    </div>
                                </div>
                                
                                <div class="space-y-4">
                                    <!-- Progress Bar -->
                                    <div class="space-y-2">
                                        <div class="flex justify-between text-sm font-medium">
                                            <span class="text-gray-600">Penggunaan Kuota</span>
                                            <span class="text-gray-900">{{ number_format($quota->used_amount, 0) }} / {{ number_format($quota->allocated_amount, 0) }} kg</span>
                                        </div>
                                        <div class="w-full bg-gray-200 rounded-full h-3 overflow-hidden">
                                            @php
                                                $usedPercentage = $quota->allocated_amount > 0 ? ($quota->used_amount / $quota->allocated_amount) * 100 : 0;
                                            @endphp
                                            <div class="h-3 rounded-full transition-all duration-700 {{ $usedPercentage >= 80 ? 'bg-gradient-to-r from-red-400 to-red-500' : ($usedPercentage >= 50 ? 'bg-gradient-to-r from-yellow-400 to-yellow-500' : 'bg-gradient-to-r from-blue-400 to-blue-500') }}" 
                                                 style="width: {{ $usedPercentage }}%">
                                            </div>
                                        </div>
                                    </div>
                                    
                                    <!-- Stats Grid -->
                                    <div class="grid grid-cols-3 gap-4 pt-4 border-t border-gray-100">
                                        <div class="text-center">
                                            <div class="text-2xl font-bold text-blue-600">{{ number_format($quota->allocated_amount, 0) }}</div>
                                            <div class="text-xs text-gray-500 mt-1">Total Kuota (kg)</div>
                                        </div>
                                        <div class="text-center">
                                            <div class="text-2xl font-bold text-green-600">{{ number_format($remaining, 0) }}</div>
                                            <div class="text-xs text-gray-500 mt-1">Sisa Kuota (kg)</div>
                                        </div>
                                        <div class="text-center">
                                            <div class="text-2xl font-bold {{ $usedPercentage >= 80 ? 'text-red-600' : 'text-gray-600' }}">{{ number_format($quota->used_amount, 0) }}</div>
                                            <div class="text-xs text-gray-500 mt-1">Terpakai (kg)</div>
                                        </div>
                                    </div>
                                </div>
                                
                                @if($percentage <= 20 && $quota->allocated_amount > 0)
                                <div class="mt-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                                    <div class="flex items-center space-x-2">
                                        <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.08 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                                        </svg>
                                        <span class="text-sm text-red-700 font-medium">Kuota hampir habis! Gunakan dengan bijak.</span>
                                    </div>
                                </div>
                                @endif
                            </div>
                            @empty
                            <div class="text-center py-16">
                                <div class="w-32 h-32 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-6">
                                    <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                    </svg>
                                </div>
                                <h3 class="text-xl font-semibold text-gray-900 mb-3">Belum Ada Kuota Pupuk</h3>
                                <p class="text-gray-500 mb-6">Kuota pupuk belum dialokasikan untuk akun Anda</p>
                                <div class="inline-flex items-center px-4 py-2 bg-blue-50 text-blue-700 rounded-lg">
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                    Hubungi administrator untuk informasi lebih lanjut
                                </div>
                            </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
            
            <!-- Stok Pupuk Section -->
            <div class="xl:col-span-1">
                <div class="bg-white shadow-lg rounded-2xl overflow-hidden border border-gray-100">
                    <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-green-50 to-emerald-50">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-green-100 rounded-xl flex items-center justify-center">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                            </div>
                            <h5 class="text-lg font-semibold text-gray-900">Stok Pupuk di Gudang</h5>
                        </div>
                    </div>
                    <div class="p-6 space-y-4 max-h-96 overflow-y-auto">
                        @forelse($fertilizers as $fertilizer)
                        <div class="bg-gradient-to-r from-gray-50 to-white border border-gray-200 rounded-xl p-4 hover:shadow-md transition-all duration-200">
                            <div class="flex justify-between items-start mb-3">
                                <div class="flex items-center space-x-2">
                                    <div class="w-3 h-3 {{ $fertilizer->current_stock > $fertilizer->minimum_stock ? 'bg-green-500' : 'bg-yellow-500' }} rounded-full"></div>
                                    <h6 class="font-semibold text-gray-900 text-sm">{{ $fertilizer->name }}</h6>
                                </div>
                                @php
                                    $stockStatus = $fertilizer->current_stock > $fertilizer->minimum_stock ? 'Tersedia' : 'Menipis';
                                    $statusColor = $fertilizer->current_stock > $fertilizer->minimum_stock ? 'bg-green-100 text-green-700' : 'bg-yellow-100 text-yellow-700';
                                @endphp
                                <span class="px-2 py-1 text-xs font-semibold rounded-full {{ $statusColor }}">
                                    {{ $stockStatus }}
                                </span>
                            </div>
                            <div class="space-y-3">
                                <div class="w-full bg-gray-200 rounded-full h-2 overflow-hidden">
                                    @php
                                        $maxStock = max($fertilizer->minimum_stock * 2, $fertilizer->current_stock);
                                        $stockPercentage = ($fertilizer->current_stock / $maxStock) * 100;
                                    @endphp
                                    <div class="h-2 rounded-full transition-all duration-500 {{ $fertilizer->current_stock > $fertilizer->minimum_stock ? 'bg-gradient-to-r from-green-400 to-green-500' : 'bg-gradient-to-r from-yellow-400 to-yellow-500' }}" 
                                         style="width: {{ $stockPercentage }}%">
                                    </div>
                                </div>
                                <div class="flex justify-between text-xs">
                                    <span class="text-gray-600 font-medium">Min: {{ number_format($fertilizer->minimum_stock, 0) }} kg</span>
                                    <span class="text-gray-900 font-semibold">Stok: {{ number_format($fertilizer->current_stock, 0) }} kg</span>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-8">
                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                </svg>
                            </div>
                            <p class="text-sm text-gray-500">Tidak ada data stok pupuk</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection