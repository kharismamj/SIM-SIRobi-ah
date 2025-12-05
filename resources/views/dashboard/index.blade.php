@extends('layouts.app')

@php
use Illuminate\Support\Str;
@endphp

@section('title', 'Dashboard - SIRobi\'ah')

@section('content')
<div class="container-fluid">
    <h2 class="mb-4" style="color: var(--lilac-400);">
        <i class="bi bi-speedometer2 me-2"></i>Dashboard
    </h2>

    <!-- Statistik Cards -->
    <div class="row g-4 mb-4">
        <div class="col-md-3">
            <div class="card card-lilac">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Total Siswa</h6>
                            <h3 class="mb-0" style="color: var(--lilac-400);">{{ $totalSiswa }}</h3>
                        </div>
                        <div style="width: 60px; height: 60px; background: var(--lilac-100); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-people-fill" style="font-size: 2rem; color: var(--lilac-400);"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-lilac">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Total Guru</h6>
                            <h3 class="mb-0" style="color: var(--lilac-400);">{{ $totalGuru }}</h3>
                        </div>
                        <div style="width: 60px; height: 60px; background: var(--lilac-100); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-person-badge-fill" style="font-size: 2rem; color: var(--lilac-400);"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-lilac">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Total Kelas</h6>
                            <h3 class="mb-0" style="color: var(--lilac-400);">{{ $totalKelas }}</h3>
                        </div>
                        <div style="width: 60px; height: 60px; background: var(--lilac-100); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-building" style="font-size: 2rem; color: var(--lilac-400);"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card card-lilac">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">Jadwal Hari Ini</h6>
                            <h3 class="mb-0" style="color: var(--lilac-400);">{{ $jadwalHariIni }}</h3>
                        </div>
                        <div style="width: 60px; height: 60px; background: var(--lilac-100); border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                            <i class="bi bi-calendar-check" style="font-size: 2rem; color: var(--lilac-400);"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card card-lilac">
                <div class="card-lilac-header">
                    <h5 class="mb-0">Quick Actions</h5>
                </div>
                <div class="card-body">
                    <div class="row g-3">
                        <div class="col-md-3">
                            <a href="{{ route('siswa.create') }}" class="btn btn-lilac w-100">
                                <i class="bi bi-person-plus me-2"></i>Tambah Siswa
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('guru.create') }}" class="btn btn-lilac w-100">
                                <i class="bi bi-person-badge me-2"></i>Tambah Guru
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('jadwal.create') }}" class="btn btn-lilac w-100">
                                <i class="bi bi-calendar-plus me-2"></i>Tambah Jadwal
                            </a>
                        </div>
                        <div class="col-md-3">
                            <a href="{{ route('absensi.create') }}" class="btn btn-lilac w-100">
                                <i class="bi bi-clipboard-check me-2"></i>Input Absensi
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Pengumuman Terbaru -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card card-lilac">
                <div class="card-lilac-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-megaphone me-2"></i>Pengumuman Terbaru
                    </h5>
                    <a href="{{ route('pengumuman.index') }}" class="btn btn-sm btn-lilac">
                        <i class="bi bi-arrow-right me-1"></i>Lihat Semua
                    </a>
                </div>
                <div class="card-body">
                    @forelse($pengumumans as $pengumuman)
                        <div class="border-bottom pb-3 mb-3 @if(!$loop->last) border-bottom @endif">
                            <div class="d-flex justify-content-between align-items-start">
                                <div class="flex-grow-1">
                                    <h6 class="mb-2" style="color: var(--lilac-400);">
                                        <i class="bi bi-bullhorn me-2"></i>{{ $pengumuman->judul }}
                                    </h6>
                                    <p class="text-muted mb-2" style="font-size: 0.9rem;">
                                        {{ Str::limit(strip_tags($pengumuman->isi), 150) }}
                                    </p>
                                    <div class="d-flex align-items-center gap-3">
                                        <small class="text-muted">
                                            <i class="bi bi-person me-1"></i>{{ $pengumuman->user->name ?? '-' }}
                                        </small>
                                        <small class="text-muted">
                                            <i class="bi bi-calendar me-1"></i>{{ $pengumuman->created_at->format('d F Y, H:i') }}
                                        </small>
                                    </div>
                                </div>
                                <a href="{{ route('pengumuman.show', $pengumuman) }}" class="btn btn-sm btn-outline-lilac ms-3">
                                    <i class="bi bi-eye me-1"></i>Baca
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4">
                            <i class="bi bi-megaphone" style="font-size: 3rem; color: var(--lilac-200);"></i>
                            <p class="text-muted mt-3">Belum ada pengumuman</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Statistik Siswa Per Kelas -->
    <div class="row mb-4">
        <div class="col-md-12">
            <div class="card card-lilac">
                <div class="card-lilac-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="bi bi-people-fill me-2"></i>Statistik Siswa Per Kelas
                    </h5>
                    <a href="{{ route('siswa.index') }}" class="btn btn-sm btn-lilac">
                        <i class="bi bi-arrow-right me-1"></i>Lihat Detail
                    </a>
                </div>
                <div class="card-body">
                    @if($statistikKelas->isEmpty())
                        <div class="text-center py-4">
                            <i class="bi bi-building" style="font-size: 3rem; color: var(--lilac-200);"></i>
                            <p class="text-muted mt-3">Belum ada data kelas</p>
                        </div>
                    @else
                        <canvas id="statistikKelasChart" style="max-height: 400px;"></canvas>
                    @endif
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Data untuk chart
    const kelasData = @json($statistikKelas);
    
    if (kelasData.length > 0) {
        // Siapkan data untuk chart
        const labels = kelasData.map(kelas => kelas.nama_kelas);
        const data = kelasData.map(kelas => kelas.siswa_count);
        
        // Warna untuk setiap bar (gradasi lilac)
        const backgroundColors = kelasData.map((kelas, index) => {
            const colors = [
                'rgba(180, 142, 173, 0.8)',  // lilac-400
                'rgba(200, 162, 200, 0.8)',  // lilac-300
                'rgba(216, 191, 216, 0.8)',  // lilac-200
                'rgba(232, 213, 232, 0.8)',  // lilac-100
                'rgba(180, 142, 173, 0.6)',  // lilac-400 lighter
                'rgba(154, 107, 154, 0.8)',  // lilac-800
            ];
            return colors[index % colors.length];
        });
        
        const borderColors = kelasData.map((kelas, index) => {
            const colors = [
                'rgba(180, 142, 173, 1)',  // lilac-400
                'rgba(200, 162, 200, 1)',  // lilac-300
                'rgba(216, 191, 216, 1)',  // lilac-200
                'rgba(232, 213, 232, 1)',  // lilac-100
                'rgba(180, 142, 173, 1)',  // lilac-400
                'rgba(154, 107, 154, 1)',  // lilac-800
            ];
            return colors[index % colors.length];
        });
        
        // Plugin untuk menampilkan label di tengah bar
        const labelPlugin = {
            id: 'barLabel',
            afterDatasetsDraw: (chart) => {
                const ctx = chart.ctx;
                chart.data.datasets.forEach((dataset, datasetIndex) => {
                    const meta = chart.getDatasetMeta(datasetIndex);
                    meta.data.forEach((bar, index) => {
                        const value = dataset.data[index];
                        if (value !== null && value !== undefined) {
                            const x = bar.x;
                            const y = bar.y;
                            const barHeight = bar.height;
                            
                            // Posisi label di tengah bar (vertikal)
                            const labelY = y - (barHeight / 2);
                            
                            // Style untuk label
                            ctx.save();
                            ctx.fillStyle = '#fff';
                            ctx.font = 'bold 13px Inter, sans-serif';
                            ctx.textAlign = 'center';
                            ctx.textBaseline = 'middle';
                            
                            // Tambahkan stroke untuk readability
                            ctx.strokeStyle = 'rgba(0, 0, 0, 0.4)';
                            ctx.lineWidth = 3;
                            ctx.strokeText(value + ' siswa', x, labelY);
                            
                            // Tulis teks
                            ctx.fillText(value + ' siswa', x, labelY);
                            ctx.restore();
                        }
                    });
                });
            }
        };
        
        // Daftarkan plugin label
        Chart.register(labelPlugin);
        
        // Konfigurasi chart
        const ctx = document.getElementById('statistikKelasChart').getContext('2d');
        const chart = new Chart(ctx, {
            type: 'bar',
            data: {
                labels: labels,
                datasets: [{
                    label: 'Jumlah Siswa',
                    data: data,
                    backgroundColor: backgroundColors,
                    borderColor: borderColors,
                    borderWidth: 2,
                    borderRadius: 8,
                    borderSkipped: false,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(0, 0, 0, 0.8)',
                        padding: 12,
                        titleFont: {
                            size: 14,
                            weight: 'bold'
                        },
                        bodyFont: {
                            size: 13
                        },
                        callbacks: {
                            label: function(context) {
                                return 'Jumlah Siswa: ' + context.parsed.y + ' orang';
                            }
                        }
                    },
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            stepSize: 1,
                            font: {
                                size: 12
                            },
                            color: '#666'
                        },
                        grid: {
                            color: 'rgba(0, 0, 0, 0.05)'
                        }
                    },
                    x: {
                        ticks: {
                            font: {
                                size: 12,
                                weight: '500'
                            },
                            color: '#666'
                        },
                        grid: {
                            display: false
                        }
                    }
                },
                animation: {
                    duration: 1000,
                    easing: 'easeInOutQuart'
                }
            }
        });
    }
});
</script>
@endpush





