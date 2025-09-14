@extends('layouts.app_admin')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        <!-- Total Pupuk -->
        <div class="bg-blue-600 rounded-lg shadow-lg p-6 text-white">
            <h5 class="text-lg font-semibold">Total Pupuk</h5>
            <h2 class="text-3xl font-bold">{{ $statistics['total_fertilizers'] }}</h2>
        </div>

        <!-- Total Petani -->
        <div class="bg-green-600 rounded-lg shadow-lg p-6 text-white">
            <h5 class="text-lg font-semibold">Total Petani</h5>
            <h2 class="text-3xl font-bold">{{ $statistics['total_farmers'] }}</h2>
        </div>

        <!-- Permintaan Pending -->
        <div class="bg-cyan-600 rounded-lg shadow-lg p-6 text-white">
            <h5 class="text-lg font-semibold">Permintaan Pending</h5>
            <h2 class="text-3xl font-bold">{{ $statistics['pending_requests'] }}</h2>
        </div>
    </div>

    <!-- Diagram Batang -->
    <div class="mt-8 bg-white rounded-lg shadow-lg p-6">
        <h5 class="text-lg font-semibold mb-4">Diagram Pemasukan dan Pengeluaran Pupuk</h5>
        <canvas id="fertilizerChart" width="400" height="200"></canvas>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Data dari controller
    const fertilizerData = @json($fertilizerTransactions);

    // Ekstrak data untuk chart
    const labels = fertilizerData.map(item => item.name);
    const incomingStock = fertilizerData.map(item => item.incoming_stock || 0);
    const outgoingStock = fertilizerData.map(item => item.outgoing_stock || 0);

    // Konfigurasi Chart.js
    const ctx = document.getElementById('fertilizerChart').getContext('2d');
    const fertilizerChart = new Chart(ctx, {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                {
                    label: 'Pemasukan Pupuk',
                    data: incomingStock,
                    backgroundColor: 'rgba(54, 162, 235, 0.6)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1,
                },
                {
                    label: 'Pengeluaran Pupuk',
                    data: outgoingStock,
                    backgroundColor: 'rgba(255, 99, 132, 0.6)',
                    borderColor: 'rgba(255, 99, 132, 1)',
                    borderWidth: 1,
                },
            ],
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                },
            },
        },
    });
</script>
@endsection