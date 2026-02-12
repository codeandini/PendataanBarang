@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <h1 class="mb-4">Dashboard</h1>
    <p>Login berhasil 🎉</p>

    <div class="row mt-4">

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h5>Total Buku</h5>
                    <h2 class="text-primary">{{ $totalBuku }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h5>Total Rak</h5>
                    <h2 class="text-success">{{ $totalRak }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm border-0">
                <div class="card-body text-center">
                    <h5>Total Kategori</h5>
                    <h2 class="text-warning">{{ $totalKategori }}</h2>
                </div>
            </div>
        </div>

    </div>

    <!-- CHART -->
    <div class="card mt-4 shadow-sm border-0">
        <div class="card-body">
            <h5 class="mb-3">Grafik Jumlah Buku per Kategori</h5>
            <canvas id="chartKategori" height="120"></canvas>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('chartKategori');

new Chart(ctx, {
    type: 'bar',
    data: {
        labels: {!! json_encode($kategoriData->pluck('NamaKategori')) !!},
        datasets: [{
            label: 'Jumlah Buku',
            data: {!! json_encode($kategoriData->pluck('buku_count')) !!}
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                display: true
            }
        }
    }
});
</script>
@endsection