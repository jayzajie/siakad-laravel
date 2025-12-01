@extends('layouts.app')

@section('title', 'Dashboard Administrator')
@section('page-title', 'Dashboard Administrator')

@section('content')
<div class="mb-6">
    <h2 class="text-2xl font-bold text-gray-800">Selamat datang di SMK Negeri 1 Jakarta</h2>
    <p class="text-gray-600 mt-1">Sekolah Menengah Kejuruan yang berbasis pada teknologi informasi dan bisnis modern</p>
</div>

<!-- Statistics Cards -->
<div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="stat-card">
        <div class="flex justify-between items-start mb-3">
            <div class="stat-label">Total Siswa</div>
            <svg class="w-8 h-8 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/>
            </svg>
        </div>
        <div class="stat-value">{{ $totalSiswa }}</div>
        <div class="text-xs text-gray-500 mt-1">+5% dari semester lalu</div>
    </div>

    <div class="stat-card" style="border-left-color: #10b981;">
        <div class="flex justify-between items-start mb-3">
            <div class="stat-label">Total Guru</div>
            <svg class="w-8 h-8 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
        </div>
        <div class="stat-value">{{ $totalGuru }}</div>
        <div class="text-xs text-gray-500 mt-1">Rata-rata sertifikasi</div>
    </div>

    <div class="stat-card" style="border-left-color: #f59e0b;">
        <div class="flex justify-between items-start mb-3">
            <div class="stat-label">Kelas Aktif</div>
            <svg class="w-8 h-8 text-yellow-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
            </svg>
        </div>
        <div class="stat-value">{{ $totalKelas }}</div>
        <div class="text-xs text-gray-500 mt-1">15 tingkat X, 13 tingkat XI, 12 tingkat XII</div>
    </div>

    <div class="stat-card" style="border-left-color: #ef4444;">
        <div class="flex justify-between items-start mb-3">
            <div class="stat-label">Prestasi</div>
            <svg class="w-8 h-8 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/>
            </svg>
        </div>
        <div class="stat-value">{{ $totalPrestasi }}</div>
        <div class="text-xs text-gray-500 mt-1">Total juara (4)</div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
    <!-- Sebaran Siswa per Jurusan -->
    <div class="card">
        <h3 class="card-header">Sebaran Siswa per Jurusan</h3>
        <p class="text-sm text-gray-600 mb-4">Total {{ $totalSiswa }} siswa aktif</p>
        
        <div style="position: relative; height: 300px;">
            <canvas id="jurusanChart"></canvas>
        </div>
    </div>

    <!-- Tingkat Kehadiran Mingguan -->
    <div class="card">
        <h3 class="card-header">Tingkat Kehadiran Mingguan</h3>
        <p class="text-sm text-gray-600 mb-4">Persentase kehadiran siswa dan guru</p>
        
        <div style="position: relative; height: 300px;">
            <canvas id="kehadiranChart"></canvas>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.0/dist/chart.umd.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Pie Chart - Sebaran Siswa per Jurusan
    const jurusanCtx = document.getElementById('jurusanChart').getContext('2d');
    const jurusanData = {
        labels: [
            @foreach($sebaranJurusan as $jurusan)
                '{{ $jurusan->nama }}'{{ !$loop->last ? ',' : '' }}
            @endforeach
        ],
        datasets: [{
            data: [
                @foreach($sebaranJurusan as $jurusan)
                    {{ $jurusan->siswa_count }}{{ !$loop->last ? ',' : '' }}
                @endforeach
            ],
            backgroundColor: [
                '#3b82f6', // Blue
                '#10b981', // Green
                '#f59e0b', // Yellow
                '#ef4444', // Red
                '#8b5cf6', // Purple
                '#ec4899', // Pink
            ],
            borderWidth: 2,
            borderColor: '#fff'
        }]
    };

    new Chart(jurusanCtx, {
        type: 'pie',
        data: jurusanData,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'right',
                    labels: {
                        padding: 15,
                        font: {
                            size: 12
                        },
                        generateLabels: function(chart) {
                            const data = chart.data;
                            if (data.labels.length && data.datasets.length) {
                                return data.labels.map((label, i) => {
                                    const value = data.datasets[0].data[i];
                                    const total = data.datasets[0].data.reduce((a, b) => a + b, 0);
                                    const percentage = Math.round((value / total) * 100);
                                    return {
                                        text: `${label}: ${percentage}%`,
                                        fillStyle: data.datasets[0].backgroundColor[i],
                                        hidden: false,
                                        index: i
                                    };
                                });
                            }
                            return [];
                        }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            const label = context.label || '';
                            const value = context.parsed;
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = Math.round((value / total) * 100);
                            return `${label}: ${value} siswa (${percentage}%)`;
                        }
                    }
                }
            }
        }
    });

    // Bar Chart - Tingkat Kehadiran Mingguan
    const kehadiranCtx = document.getElementById('kehadiranChart').getContext('2d');
    const kehadiranData = {
        labels: ['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat'],
        datasets: [
            {
                label: 'Guru (%)',
                data: [{{ rand(85, 98) }}, {{ rand(85, 98) }}, {{ rand(85, 98) }}, {{ rand(85, 98) }}, {{ rand(85, 98) }}],
                backgroundColor: '#3b82f6',
                borderColor: '#3b82f6',
                borderWidth: 1
            },
            {
                label: 'Siswa (%)',
                data: [{{ rand(80, 95) }}, {{ rand(80, 95) }}, {{ rand(80, 95) }}, {{ rand(80, 95) }}, {{ rand(80, 95) }}],
                backgroundColor: '#10b981',
                borderColor: '#10b981',
                borderWidth: 1
            }
        ]
    };

    new Chart(kehadiranCtx, {
        type: 'bar',
        data: kehadiranData,
        options: {
            responsive: true,
            maintainAspectRatio: false,
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    ticks: {
                        callback: function(value) {
                            return value + '%';
                        }
                    }
                }
            },
            plugins: {
                legend: {
                    display: true,
                    position: 'bottom',
                    labels: {
                        padding: 15,
                        font: {
                            size: 12
                        }
                    }
                },
                tooltip: {
                    callbacks: {
                        label: function(context) {
                            return context.dataset.label + ': ' + context.parsed.y + '%';
                        }
                    }
                }
            }
        }
    });
});
</script>


<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <!-- Partisipasi Ekstrakurikuler -->
    <div class="card">
        <h3 class="card-header">Partisipasi Ekstrakurikuler</h3>
        <p class="text-sm text-gray-600 mb-4">Tingkat partisipasi siswa dalam kegiatan ekstrakurikuler</p>
        
        <div class="space-y-3">
            @foreach($topEkskul as $ekskul)
            @php
                $persentase = $totalSiswa > 0 ? round(($ekskul->peserta_count / $totalSiswa) * 100) : 0;
            @endphp
            <div>
                <div class="flex justify-between text-sm mb-1">
                    <span class="font-medium">{{ $ekskul->nama }}</span>
                    <span class="text-gray-600">{{ $ekskul->peserta_count }} siswa</span>
                </div>
                <div class="w-full bg-gray-200 rounded-full h-2">
                    <div class="bg-purple-600 h-2 rounded-full" style="width: {{ $persentase }}%"></div>
                </div>
                <div class="text-xs text-gray-500 mt-1">{{ $persentase }}%</div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Aktivitas Terkini -->
    <div class="card">
        <h3 class="card-header">Aktivitas Terkini</h3>
        <p class="text-sm text-gray-600 mb-4">Update terbaru sistem</p>
        
        <div class="space-y-4">
            @foreach($aktivitasTerkini as $aktivitas)
            <div class="flex gap-3">
                <div class="flex-shrink-0">
                    <div class="w-2 h-2 rounded-full {{ $aktivitas['color'] }} mt-2"></div>
                </div>
                <div class="flex-1">
                    <p class="text-sm font-medium">{{ $aktivitas['title'] }}</p>
                    <p class="text-xs text-gray-500">{{ $aktivitas['time'] }}</p>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

<!-- Aksi Cepat -->
<div class="card mt-6">
    <h3 class="card-header">Aksi Cepat</h3>
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
        <a href="{{ route('absensi.create') }}" class="flex flex-col items-center justify-center p-6 bg-blue-50 rounded-lg hover:bg-blue-100 transition">
            <svg class="w-12 h-12 text-blue-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"/>
            </svg>
            <span class="text-sm font-medium text-gray-700">Absensi Hari Ini</span>
        </a>

        <a href="{{ route('jadwal.index') }}" class="flex flex-col items-center justify-center p-6 bg-green-50 rounded-lg hover:bg-green-100 transition">
            <svg class="w-12 h-12 text-green-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
            </svg>
            <span class="text-sm font-medium text-gray-700">Jadwal Hari Ini</span>
        </a>

        <a href="{{ route('nilai.create') }}" class="flex flex-col items-center justify-center p-6 bg-yellow-50 rounded-lg hover:bg-yellow-100 transition">
            <svg class="w-12 h-12 text-yellow-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
            </svg>
            <span class="text-sm font-medium text-gray-700">Input Nilai</span>
        </a>

        <a href="{{ route('laporan.absensi') }}" class="flex flex-col items-center justify-center p-6 bg-red-50 rounded-lg hover:bg-red-100 transition">
            <svg class="w-12 h-12 text-red-600 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
            </svg>
            <span class="text-sm font-medium text-gray-700">Laporan Bulanan</span>
        </a>
    </div>
</div>
@endsection
