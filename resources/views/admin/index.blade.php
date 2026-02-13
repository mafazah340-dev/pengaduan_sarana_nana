@extends('admin.Layouts.LayoutUtama')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <!-- 4 CARDS DENGAN PINGGIR MERAH -->
    <div class="row g-3 mb-3">
        <!-- Card 1: Total Aspirasi -->
        <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card border-0 shadow-sm h-100" style="border: 3px solid #dc3545; border-radius: 12px; background: white;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <div class="flex-fill">
                            <div class="text-muted mb-1" style="font-size: 0.75rem; font-weight: 600; color: #666;">
                                TOTAL ASPIRASI
                            </div>
                            <h3 class="mb-0 fw-bold" style="color: #dc3545;">{{ $totalAspirasi }}</h3>
                            <div class="mt-2">
                            </div>
                        </div>
                        <div class="ms-2">
                            <div style="background: #dc3545; border-radius: 50%; width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-comments text-white"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 2: Menunggu -->
        <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card border-0 shadow-sm h-100" style="border: 3px solid #dc3545; border-radius: 12px; background: white;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <div class="flex-fill">
                            <div class="text-muted mb-1" style="font-size: 0.75rem; font-weight: 600; color: #666;">
                                MENUNGGU
                            </div>
                            <h3 class="mb-0 fw-bold" style="color: #dc3545;">{{ $menunggu }}</h3>
                            <div class="mt-2">
                            </div>
                        </div>
                        <div class="ms-2">
                            <div style="background: #fd7e14; border-radius: 50%; width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-clock text-white"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 3: Diproses -->
        <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card border-0 shadow-sm h-100" style="border: 3px solid #dc3545; border-radius: 12px; background: white;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <div class="flex-fill">
                            <div class="text-muted mb-1" style="font-size: 0.75rem; font-weight: 600; color: #666;">
                                DIPROSES
                            </div>
                            <h3 class="mb-0 fw-bold" style="color: #dc3545;">{{ $diproses }}</h3>
                            <div class="mt-2">
                            </div>
                        </div>
                        <div class="ms-2">
                            <div style="background: #0d6efd; border-radius: 50%; width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-sync-alt text-white"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Card 4: Selesai -->
        <div class="col-xxl-3 col-xl-3 col-lg-3 col-md-6 col-sm-6 col-12">
            <div class="card border-0 shadow-sm h-100" style="border: 3px solid #dc3545; border-radius: 12px; background: white;">
                <div class="card-body p-3">
                    <div class="d-flex align-items-center">
                        <div class="flex-fill">
                            <div class="text-muted mb-1" style="font-size: 0.75rem; font-weight: 600; color: #666;">
                                SELESAI
                            </div>
                            <h3 class="mb-0 fw-bold" style="color: #dc3545;">{{ $selesai }}</h3>
                            <div class="mt-2">
                            </div>
                        </div>
                        <div class="ms-2">
                            <div style="background: #198754; border-radius: 50%; width: 45px; height: 45px; display: flex; align-items: center; justify-content: center;">
                                <i class="fas fa-check-circle text-white"></i>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- CHART SEJAJAR - DIKECILKAN TINGGINYA -->
    <div class="row g-3">
        <!-- Chart 1: Trend Aspirasi -->
        <div class="col-xl-12 col-lg-12 col-md-12">
            <div class="card border-0 shadow-sm h-100" style="border: 3px solid #dc3545; border-radius: 12px; background: white;">
                <div class="card-header bg-white border-0 py-2 px-3">
                    <h6 class="mb-0 fw-bold" style="color: #333; font-size: 0.9rem;">
                        <i class="fas fa-chart-line me-2" style="color: #dc3545;"></i>Statistik Aspirasi
                    </h6>
                </div>
                <div class="card-body p-2">
                    <div style="height: 200px;">
                        <canvas id="trendChart"></canvas>
                    </div>
                </div>
            </div>
        </div>

      
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Trend Chart
    const trendCtx = document.getElementById('trendChart').getContext('2d');
    new Chart(trendCtx, {
        type: 'line',
        data: {
            labels: {!! json_encode($monthlyLabels) !!},
            datasets: [{
                label: 'Aspirasi',
                data: {!! json_encode($monthlyData) !!},
                borderColor: '#dc3545',
                backgroundColor: 'rgba(220, 53, 69, 0.1)',
                borderWidth: 2,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: '#fff',
                pointBorderColor: '#dc3545',
                pointBorderWidth: 2,
                pointRadius: 3
            }]
        },
        options: {
            maintainAspectRatio: false,
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    grid: {
                        color: 'rgba(0,0,0,0.05)'
                    },
                    ticks: {
                        font: {
                            size: 10
                        }
                    }
                },
                x: {
                    grid: {
                        display: false
                    },
                    ticks: {
                        font: {
                            size: 10
                        }
                    }
                }
            },
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });

    // Distribution Chart
    const distCtx = document.getElementById('distributionChart').getContext('2d');
    new Chart(distCtx, {
        type: 'doughnut',
        data: {
            labels: ['Menunggu', 'Diproses', 'Selesai'],
            datasets: [{
                data: [{{ $menunggu }}, {{ $diproses }}, {{ $selesai }}],
                backgroundColor: [
                    'rgba(255, 193, 7, 0.8)',
                    'rgba(13, 110, 253, 0.8)',
                    'rgba(25, 135, 84, 0.8)'
                ],
                borderColor: [
                    '#ffc107',
                    '#0d6efd',
                    '#198754'
                ],
                borderWidth: 1
            }]
        },
        options: {
            maintainAspectRatio: false,
            responsive: true,
            cutout: '65%',
            plugins: {
                legend: {
                    display: false
                }
            }
        }
    });
});
</script>


@endsection