@extends('layouts.app')

@section('title', 'Dashboard Petani')

@section('content')
<div class="min-h-screen bg-gray-50 py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <!-- Welcome Section -->
        <div class="relative bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-800 rounded-2xl shadow-xl p-8 mb-8 overflow-hidden">
            <div class="absolute inset-0 bg-black opacity-10"></div>
            <div class="absolute -top-4 -right-4 w-32 h-32 bg-white opacity-10 rounded-full"></div>
            <div class="absolute -bottom-8 -left-8 w-40 h-40 bg-white opacity-5 rounded-full"></div>
            
            <div class="relative flex items-center justify-between">
                <div class="flex-1">
                    <div class="flex items-center space-x-3 mb-2">
                        <div class="w-12 h-12 bg-white bg-opacity-20 rounded-xl flex items-center justify-center">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-3xl font-bold text-white">Selamat datang, {{ Auth::user()->name }}!</h1>
                            <p class="text-blue-100 text-lg">Kelola kuota pupuk dan permintaan Anda dengan mudah</p>
                        </div>
                    </div>
                    
                    <!-- Quick Stats -->
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mt-6">
                        <div class="bg-white bg-opacity-10 backdrop-blur-sm rounded-lg p-4">
                            <div class="text-white">
                                <p class="text-sm opacity-80">Total Kuota</p>
                                <p class="text-2xl font-bold">{{ auth()->user()->quotas->count() }}</p>
                            </div>
                        </div>
                        <div class="bg-white bg-opacity-10 backdrop-blur-sm rounded-lg p-4">
                            <div class="text-white">
                                <p class="text-sm opacity-80">Kuota Aktif</p>
                                <p class="text-2xl font-bold">{{ auth()->user()->quotas->where('allocated_amount', '>', 0)->count() }}</p>
                            </div>
                        </div>
                        <div class="bg-white bg-opacity-10 backdrop-blur-sm rounded-lg p-4">
                            <div class="text-white">
                                <p class="text-sm opacity-80">Permintaan</p>
                                <p class="text-2xl font-bold">{{ auth()->user()->purchaseRequests->count() }}</p>
                            </div>
                        </div>
                        <div class="bg-white bg-opacity-10 backdrop-blur-sm rounded-lg p-4">
                            <div class="text-white">
                                <p class="text-sm opacity-80">Disetujui</p>
                                <p class="text-2xl font-bold">{{ auth()->user()->purchaseRequests->where('status', 'approved')->count() }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="hidden lg:block">
                    <div class="w-32 h-32 bg-white bg-opacity-10 rounded-2xl flex items-center justify-center">
                        <svg class="w-16 h-16 text-white opacity-60" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 3L1 9l4 2.18v6L12 21l7-3.82v-6l2-1.09V17h2V9L12 3zm6.82 6L12 12.72 5.18 9 12 5.28 18.82 9zM17 15.99l-5 2.73-5-2.73v-3.72L12 15l5-2.73v3.72z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- Kuota Section -->
            <div class="lg:col-span-1">
                <div class="bg-white shadow-lg rounded-2xl overflow-hidden border border-gray-100">
                    <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
                        <div class="flex items-center justify-between">
                            <div class="flex items-center space-x-3">
                                <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                    </svg>
                                </div>
                                <h5 class="text-lg font-semibold text-gray-900">Kuota Pupuk</h5>
                            </div>
                            <a href="{{ route('quotas.index') }}" class="inline-flex items-center px-3 py-1.5 text-sm font-medium text-blue-600 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors duration-200">
                                Lihat Semua
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                    <div class="p-6 space-y-4 max-h-96 overflow-y-auto">
                        @forelse(auth()->user()->quotas->take(3) as $quota)
                        <div class="group bg-gradient-to-r from-gray-50 to-white border border-gray-200 rounded-xl p-4 hover:shadow-md transition-all duration-200">
                            <div class="flex justify-between items-start mb-3">
                                <div class="flex items-center space-x-2">
                                    <div class="w-3 h-3 bg-blue-500 rounded-full"></div>
                                    <h6 class="font-semibold text-gray-900">{{ $quota->fertilizer->name }}</h6>
                                </div>
                                @php
                                    $percentage = $quota->allocated_amount > 0 
                                        ? (($quota->allocated_amount - $quota->used_amount) / $quota->allocated_amount) * 100 
                                        : 0;
                                @endphp
                                <span class="px-3 py-1 text-xs font-semibold rounded-full {{ $percentage <= 20 ? 'bg-red-100 text-red-700' : ($percentage <= 50 ? 'bg-yellow-100 text-yellow-700' : 'bg-green-100 text-green-700') }}">
                                    {{ number_format($percentage, 0) }}%
                                </span>
                            </div>
                            <div class="space-y-3">
                                <div class="w-full bg-gray-200 rounded-full h-2.5 overflow-hidden">
                                    <div class="h-2.5 rounded-full transition-all duration-500 {{ $percentage <= 20 ? 'bg-gradient-to-r from-red-400 to-red-500' : ($percentage <= 50 ? 'bg-gradient-to-r from-yellow-400 to-yellow-500' : 'bg-gradient-to-r from-green-400 to-green-500') }}" 
                                         style="width: {{ $percentage }}%">
                                    </div>
                                </div>
                                <div class="flex justify-between text-sm">
                                    <span class="text-gray-600 font-medium">Sisa: {{ number_format($quota->allocated_amount - $quota->used_amount, 0) }} kg</span>
                                    <span class="text-gray-500">Total: {{ number_format($quota->allocated_amount, 0) }} kg</span>
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center py-12">
                            <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                            </div>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">Belum Ada Kuota</h3>
                            <p class="text-gray-500">Kuota pupuk belum dialokasikan untuk Anda</p>
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Recent Activities -->
            <div class="lg:col-span-2">
                <div class="bg-white shadow-lg rounded-2xl overflow-hidden border border-gray-100">
                    <div class="px-6 py-5 border-b border-gray-100 bg-gradient-to-r from-gray-50 to-white">
                        <div class="flex items-center space-x-3">
                            <div class="w-8 h-8 bg-green-100 rounded-lg flex items-center justify-center">
                                <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <h5 class="text-lg font-semibold text-gray-900">Aktivitas Terbaru</h5>
                        </div>
                    </div>
                    <div class="p-6">
                        @php
                            $recentRequests = auth()->user()->purchaseRequests()->latest()->take(5)->get();
                        @endphp
                        
                        @if($recentRequests->count() > 0)
                        <div class="flow-root">
                            <ul role="list" class="-mb-8">
                                @foreach($recentRequests as $request)
                                <li>
                                    <div class="relative pb-8">
                                        @unless($loop->last)
                                            <span class="absolute top-4 left-4 -ml-px h-full w-0.5 bg-gray-200" aria-hidden="true"></span>
                                        @endunless
                                        <div class="relative flex space-x-4">
                                            <div>
                                                <span class="h-10 w-10 rounded-full flex items-center justify-center ring-8 ring-white shadow-sm
                                                    {{ $request->status === 'approved' ? 'bg-green-500' : 
                                                       ($request->status === 'pending' ? 'bg-yellow-500' : 'bg-red-500') }}">
                                                    <svg class="h-5 w-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        @if($request->status === 'approved')
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                        @elseif($request->status === 'pending')
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                        @else
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                        @endif
                                                    </svg>
                                                </span>
                                            </div>
                                            <div class="min-w-0 flex-1 bg-gray-50 rounded-lg p-4">
                                                <div class="flex items-start justify-between">
                                                    <div class="flex-1">
                                                        <div class="text-sm font-semibold text-gray-900">
                                                            Permintaan Pupuk {{ $request->fertilizer->name }}
                                                        </div>
                                                        <div class="mt-1 flex items-center space-x-2 text-sm text-gray-600">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                                            </svg>
                                                            <span>{{ number_format($request->quantity, 0) }} kg</span>
                                                        </div>
                                                    </div>
                                                    <div class="flex flex-col items-end space-y-2">
                                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-semibold
                                                            {{ $request->status === 'approved' ? 'bg-green-100 text-green-700' : 
                                                               ($request->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : 'bg-red-100 text-red-700') }}">
                                                            {{ $request->status === 'approved' ? 'Disetujui' : ($request->status === 'pending' ? 'Menunggu' : 'Ditolak') }}
                                                        </span>
                                                        <span class="text-xs text-gray-500">{{ $request->created_at->diffForHumans() }}</span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </li>
                                @endforeach
                            </ul>
                        </div>
                        @else
                        <div class="text-center py-12">
                            <div class="w-24 h-24 bg-gray-100 rounded-full flex items-center justify-center mx-auto mb-4">
                                <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"/>
                                </svg>
                            </div>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">Belum Ada Aktivitas</h3>
                            <p class="text-gray-500">Aktivitas permintaan pupuk akan muncul di sini</p>
                        </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection