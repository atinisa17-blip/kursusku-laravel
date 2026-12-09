@extends('layouts.app')

@section('content')

<style>
    .dashboard-wrapper {
        padding: 25px;
    }

    .dashboard-title {
        color: #c2185b;
        font-weight: 800;
        margin-bottom: 5px;
    }

    .dashboard-subtitle {
        color: #777;
        margin-bottom: 25px;
    }

    .kpi-card {
        background: white;
        border-radius: 16px;
        padding: 23px;
        border: 1px solid #f8bbd0;
        box-shadow: 0 4px 15px rgba(194, 24, 91, 0.08);
        height: 100%;
    }

    .kpi-label {
        color: #777;
        font-size: 14px;
        margin-bottom: 10px;
    }

    .kpi-number {
        color: #c2185b;
        font-size: 32px;
        font-weight: 800;
    }

    .kpi-icon {
        font-size: 28px;
        margin-bottom: 12px;
    }

    .chart-card {
        background: white;
        border-radius: 16px;
        padding: 22px;
        border: 1px solid #f8bbd0;
        box-shadow: 0 4px 15px rgba(194, 24, 91, 0.08);
        height: 100%;
    }

    .chart-title {
        color: #ad1457;
        font-weight: 700;
        margin-bottom: 20px;
    }

    .chart-container {
        position: relative;
        height: 320px;
    }
</style>

<div class="dashboard-wrapper">

    {{-- JUDUL DASHBOARD --}}
    <div class="mb-4">
        <h2 class="dashboard-title">
            Advanced Analytics Dashboard
        </h2>

        <p class="dashboard-subtitle">
            Ringkasan dan analisis data KursusKu secara real-time.
        </p>
    </div>

    {{-- 3 KPI --}}
    <div class="row g-4 mb-4">

        <div class="col-md-4">
            <div class="kpi-card">
                <div class="kpi-icon">👥</div>
                <div class="kpi-label">Total Peserta</div>
                <div class="kpi-number">
                    {{ number_format($totalPeserta, 0, ',', '.') }}
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="kpi-card">
                <div class="kpi-icon">📚</div>
                <div class="kpi-label">Total Kursus</div>
                <div class="kpi-number">
                    {{ number_format($totalKursus, 0, ',', '.') }}
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="kpi-card">
                <div class="kpi-icon">📝</div>
                <div class="kpi-label">Total Pendaftaran</div>
                <div class="kpi-number">
                    {{ number_format($totalPendaftaran, 0, ',', '.') }}
                </div>
            </div>
        </div>

    </div>

    {{-- 2 GRAFIK --}}
    <div class="row g-4">

        <div class="col-lg-6">
            <div class="chart-card">
                <h5 class="chart-title">
                    Pendaftaran per Kursus
                </h5>

                <div class="chart-container">
                    <canvas id="courseChart"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-6">
            <div class="chart-card">
                <h5 class="chart-title">
                    Tren Pendaftaran
                </h5>

                <div class="chart-container">
                    <canvas id="trendChart"></canvas>
                </div>
            </div>
        </div>

    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    // DATA GRAFIK DARI DATABASE
    const courseLabels = @json($enrollmentPerCourse->pluck('course_name'));
    const courseTotals = @json($enrollmentPerCourse->pluck('total'));

    const trendLabels = @json($enrollmentTrend->pluck('bulan'));
    const trendTotals = @json($enrollmentTrend->pluck('total'));

    // GRAFIK PENDAFTARAN PER KURSUS
    new Chart(document.getElementById('courseChart'), {
        type: 'bar',
        data: {
            labels: courseLabels,
            datasets: [{
                label: 'Jumlah Pendaftaran',
                data: courseTotals,
                backgroundColor: '#ec407a',
                borderRadius: 7
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });

    // GRAFIK TREN PENDAFTARAN
    new Chart(document.getElementById('trendChart'), {
        type: 'line',
        data: {
            labels: trendLabels,
            datasets: [{
                label: 'Jumlah Pendaftaran',
                data: trendTotals,
                borderColor: '#c2185b',
                backgroundColor: 'rgba(236, 64, 122, 0.15)',
                fill: true,
                tension: 0.35,
                pointRadius: 5
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        precision: 0
                    }
                }
            }
        }
    });
</script>

@endsection
