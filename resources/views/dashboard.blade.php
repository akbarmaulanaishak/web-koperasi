<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Kopwan Sekar Wangi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-[#f4f7f6] font-sans antialiased text-gray-800">

    <div class="min-h-screen flex">
        
        <!-- SIDEBAR KIRI -->
        <aside class="w-64 bg-[#0b6633] text-white flex flex-col justify-between shrink-0 shadow-xl">
            <div>
                <!-- Logo & Nama Koperasi -->
                <div class="p-6 flex items-center gap-3 border-b border-white/10">
                    <img src="{{ asset('logo/koperasi.png') }}" alt="Logo" class="w-11 h-11 rounded-full bg-white p-1 object-contain">
                    <div>
                        <h1 class="font-bold text-base tracking-wide uppercase leading-tight">SEKAR WANGI</h1>
                        <p class="text-[11px] text-emerald-200">Koperasi Simpan Pinjam</p>
                    </div>
                </div>

                <!-- Menu Navigasi -->
                <nav class="mt-6 px-4 space-y-2">
                    <a href="{{ route('dashboard') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-sm transition {{ request()->routeIs('dashboard') ? 'bg-[#e6f4ea] text-[#0b6633] shadow-sm font-bold' : 'text-white/90 hover:bg-white/10' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                        </svg>
                        <span>DASHBOARD</span>
                    </a>

                    @if(Auth::user()->role === 'admin')
                        <a href="{{ route('anggota.index') }}"
                           class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-sm transition {{ request()->routeIs('anggota.*') ? 'bg-[#e6f4ea] text-[#0b6633] shadow-sm font-bold' : 'text-white/90 hover:bg-white/10' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                            </svg>
                            <span>ANGGOTA</span>
                        </a>
                    @endif

                    <a href="{{ route('pinjaman.index') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-sm transition {{ request()->routeIs('pinjaman.*') ? 'bg-[#e6f4ea] text-[#0b6633] shadow-sm font-bold' : 'text-white/90 hover:bg-white/10' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>PINJAMAN</span>
                    </a>

                    <a href="{{ route('simpanan.index') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-sm transition {{ request()->routeIs('simpanan.*') ? 'bg-[#e6f4ea] text-[#0b6633] shadow-sm font-bold' : 'text-white/90 hover:bg-white/10' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                        </svg>
                        <span>SIMPANAN</span>
                    </a>

                    <!-- Tombol Logout -->
                    <form method="POST" action="{{ route('logout') }}" class="pt-4">
                        @csrf
                        <button type="submit"
                            class="w-full flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-sm text-white/90 hover:bg-red-600/80 transition text-left">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                            </svg>
                            <span>LOGOUT</span>
                        </button>
                    </form>
                </nav>
            </div>

            <div class="p-4 text-center text-[11px] text-emerald-200/70 border-t border-white/10">
                Kopwan Sekar Wangi © {{ date('Y') }}
            </div>
        </aside>

        <!-- KONTEN UTAMA KANAN -->
        <main class="flex-1 p-8 overflow-y-auto">
            
            <!-- Header Atas -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
                <h2 class="text-2xl font-extrabold text-[#0b6633] tracking-wide uppercase">
                    DASHBOARD
                </h2>

                <!-- Tombol Notifikasi + Profil User di Pojok Kanan Atas -->
                <div class="flex items-center gap-3">
                    @include('partials.notifikasi-anggota')

                    <div class="flex items-center gap-3 bg-white px-4 py-2 rounded-full shadow-sm border border-gray-100">
                        <div class="w-9 h-9 rounded-full bg-emerald-100 text-[#0b6633] flex items-center justify-center font-bold text-sm">
                            {{ strtoupper(substr(Auth::user()->nama_lengkap, 0, 1)) }}
                        </div>
                        <div class="text-right pr-1">
                            <p class="text-xs font-bold text-gray-800 uppercase">{{ Auth::user()->nama_lengkap }}</p>
                            <p class="text-[11px] text-gray-400">
                                {{ ucfirst(Auth::user()->role) }} • {{ strtoupper(now()->translatedFormat('d M Y')) }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>

            @if(Auth::user()->role === 'admin')
                <!-- ==================== TAMPILAN ADMIN ==================== -->
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    
                    <!-- Kartu 1: Total Anggota -->
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl bg-blue-500 text-white flex items-center justify-center shadow-sm">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </div>
                            <div>
                                <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">TOTAL ANGGOTA</p>
                                <p class="text-2xl font-extrabold text-gray-800 mt-0.5">{{ $totalAnggota }} Orang</p>
                            </div>
                        </div>
                        <svg class="w-14 h-8 text-blue-500" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 60 30">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M2 24 L15 16 L28 20 L42 10 L58 4" />
                        </svg>
                    </div>

                    <!-- Kartu 2: Total Simpanan -->
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-[#18a851] text-white flex items-center justify-center shadow-sm">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">TOTAL SIMPANAN</p>
                            <p class="text-2xl font-extrabold text-gray-800 mt-0.5">Rp {{ number_format($totalSimpanan, 0, ',', '.') }}</p>
                            <p class="text-xs font-medium text-[#18a851] mt-0.5">Kas Aktif Koperasi</p>
                        </div>
                    </div>

                    <!-- Kartu 3: Total Pinjaman -->
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-purple-600 text-white flex items-center justify-center shadow-sm">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">TOTAL PINJAMAN</p>
                            <p class="text-2xl font-extrabold text-gray-800 mt-0.5">Rp {{ number_format($totalPinjaman, 0, ',', '.') }}</p>
                            <p class="text-xs font-medium text-emerald-600 mt-0.5">Disetujui & Berjalan</p>
                        </div>
                    </div>

                </div>

                <!-- KARTU GRAFIK TRANSAKSI ADMIN -->
                <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                        <h3 class="text-lg font-bold text-gray-800">Grafik Transaksi Tahun {{ $tahun }}</h3>

                        <form method="GET" action="{{ route('dashboard') }}">
                            <select name="tahun" onchange="this.form.submit()"
                                class="border border-gray-200 rounded-lg px-3 py-1.5 text-sm font-medium text-gray-700 focus:ring-2 focus:ring-[#18a851] outline-none">
                                @foreach($daftarTahun as $th)
                                    <option value="{{ $th }}" {{ $tahun == $th ? 'selected' : '' }}>Tahun {{ $th }}</option>
                                @endforeach
                            </select>
                        </form>
                    </div>

                    <div class="relative h-80 w-full">
                        <canvas id="transaksiChart"></canvas>
                    </div>
                </div>

                <script>
                    const ctx = document.getElementById('transaksiChart').getContext('2d');
                    new Chart(ctx, {
                        type: 'bar',
                        data: {
                            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                            datasets: [
                                {
                                    label: 'Simpanan (Rp)',
                                    data: @json($grafikSimpanan),
                                    backgroundColor: '#10b981',
                                    hoverBackgroundColor: '#059669',
                                    borderRadius: { topLeft: 8, topRight: 8 },
                                    barPercentage: 0.7,
                                    categoryPercentage: 0.65
                                },
                                {
                                    label: 'Pinjaman Disetujui (Rp)',
                                    data: @json($grafikPinjaman),
                                    backgroundColor: '#8b5cf6',
                                    hoverBackgroundColor: '#7c3aed',
                                    borderRadius: { topLeft: 8, topRight: 8 },
                                    barPercentage: 0.7,
                                    categoryPercentage: 0.65
                                }
                            ]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            interaction: { mode: 'index', intersect: false },
                            plugins: {
                                legend: {
                                    position: 'top',
                                    labels: { usePointStyle: true, pointStyle: 'rectRounded', padding: 20, font: { size: 12, weight: '600' } }
                                },
                                tooltip: {
                                    backgroundColor: '#1f2937',
                                    padding: 12,
                                    cornerRadius: 10,
                                    callbacks: {
                                        label: function(context) {
                                            let value = context.parsed.y || 0;
                                            return context.dataset.label + ': Rp ' + value.toLocaleString('id-ID');
                                        }
                                    }
                                }
                            },
                            scales: {
                                x: { grid: { display: false }, ticks: { font: { size: 12 } } },
                                y: {
                                    beginAtZero: true,
                                    border: { display: false },
                                    grid: { color: '#f1f5f9' },
                                    ticks: {
                                        font: { size: 11 },
                                        callback: function(value) { return 'Rp ' + value.toLocaleString('id-ID'); }
                                    }
                                }
                            }
                        }
                    });
                </script>

            @else
                <!-- ==================== TAMPILAN KHUSUS ANGGOTA ==================== -->

                <!-- 4 KARTU RINCIAN SIMPANAN PRIBADI -->
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
                    
                    <!-- Total Simpanan Saya -->
                    <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-[#18a851] text-white flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">TOTAL SIMPANAN</p>
                            <p class="text-xl font-extrabold text-[#0b6633] mt-0.5">Rp {{ number_format($totalSimpanan, 0, ',', '.') }}</p>
                        </div>
                    </div>

                    <!-- Simpanan Pokok -->
                    <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-blue-500 text-white flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">SIMPANAN POKOK</p>
                            <p class="text-xl font-extrabold text-gray-800 mt-0.5">Rp {{ number_format($simpananPokok, 0, ',', '.') }}</p>
                        </div>
                    </div>

                    <!-- Simpanan Wajib -->
                    <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-teal-500 text-white flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">SIMPANAN WAJIB</p>
                            <p class="text-xl font-extrabold text-gray-800 mt-0.5">Rp {{ number_format($simpananWajib, 0, ',', '.') }}</p>
                        </div>
                    </div>

                    <!-- Simpanan Sukarela -->
                    <div class="bg-white p-5 rounded-2xl shadow-sm border border-gray-100 flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-purple-500 text-white flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                            </svg>
                        </div>
                        <div>
                            <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">SIMPANAN SUKARELA</p>
                            <p class="text-xl font-extrabold text-gray-800 mt-0.5">Rp {{ number_format($simpananSukarela, 0, ',', '.') }}</p>
                        </div>
                    </div>

                </div>

                <!-- GRID BAWAH: GRAFIK SIMPANAN SAYA (KIRI) & STATUS PINJAMAN AKTIF (KANAN) -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                    
                    <!-- Grafik Setoran Simpanan Saya -->
                    <div class="lg:col-span-2 bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                        <div class="flex items-center justify-between mb-4">
                            <div>
                                <h3 class="text-base font-bold text-gray-800">Riwayat Setoran Simpanan Saya</h3>
                                <p class="text-xs text-gray-400">Akumulasi simpanan masuk per bulan tahun {{ $tahun }}</p>
                            </div>
                            <a href="{{ route('simpanan.index') }}" class="text-xs font-bold text-[#18a851] hover:underline">
                                Lihat Detail →
                            </a>
                        </div>
                        <div class="relative h-64 w-full">
                            <canvas id="anggotaSimpananChart"></canvas>
                        </div>
                    </div>

                    <!-- Kartu Status Pinjaman Aktif Saya -->
                    <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100 flex flex-col justify-between">
                        <div>
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-base font-bold text-gray-800">Pinjaman Aktif Saya</h3>
                                @if($pinjamanAktif)
                                    <span class="px-3 py-1 rounded-full text-xs font-bold uppercase
                                        {{ $pinjamanAktif->status === 'disetujui' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700' }}">
                                        {{ $pinjamanAktif->status }}
                                    </span>
                                @endif
                            </div>

                            @if($pinjamanAktif)
                                <div class="space-y-4">
                                    <div class="p-4 bg-gray-50 rounded-xl">
                                        <p class="text-xs text-gray-400 uppercase font-bold">Total Pinjaman</p>
                                        <p class="text-2xl font-extrabold text-gray-800 mt-1">
                                            Rp {{ number_format($pinjamanAktif->jumlah_pinjaman, 0, ',', '.') }}
                                        </p>
                                        <p class="text-xs text-gray-500 mt-1">
                                            Tenor {{ $pinjamanAktif->tenor }} Bulan • Mulai {{ \Carbon\Carbon::parse($pinjamanAktif->tanggal_pinjam)->format('d M Y') }}
                                        </p>
                                    </div>

                                    @if($pinjamanAktif->status === 'disetujui')
                                        @php
                                            $persenLunas = $pinjamanAktif->tenor > 0 ? round(($angsuranLunas / $pinjamanAktif->tenor) * 100) : 0;
                                        @endphp
                                        <div>
                                            <div class="flex justify-between text-xs font-semibold mb-1.5">
                                                <span class="text-gray-600">Progress Pelunasan</span>
                                                <span class="text-[#18a851]">{{ $angsuranLunas }} / {{ $pinjamanAktif->tenor }} Bulan ({{ $persenLunas }}%)</span>
                                            </div>
                                            <div class="w-full bg-gray-100 rounded-full h-2.5 overflow-hidden">
                                                <div class="bg-[#18a851] h-2.5 rounded-full transition-all duration-500" style="width: {{ $persenLunas }}%"></div>
                                            </div>
                                        </div>

                                        <div class="grid grid-cols-2 gap-3 pt-1 text-xs">
                                            <div class="p-3 bg-emerald-50/70 rounded-xl">
                                                <span class="text-gray-500 block">Cicilan / Bulan</span>
                                                <span class="font-bold text-gray-800 text-sm">Rp {{ number_format($cicilanPerBulan, 0, ',', '.') }}</span>
                                            </div>
                                            <div class="p-3 bg-amber-50/70 rounded-xl">
                                                <span class="text-gray-500 block">Sisa Tenor</span>
                                                <span class="font-bold text-amber-700 text-sm">{{ $sisaAngsuran }} Bulan Lagi</span>
                                            </div>
                                        </div>
                                    @else
                                        <div class="p-3.5 bg-amber-50 border border-amber-200 rounded-xl text-xs text-amber-700">
                                            Pengajuan pinjaman Anda sedang menunggu persetujuan pengurus koperasi.
                                        </div>
                                    @endif
                                </div>
                            @else
                                <div class="text-center py-8 px-4 bg-gray-50 rounded-xl">
                                    <p class="text-sm font-semibold text-gray-600">Tidak Ada Pinjaman Aktif</p>
                                    <p class="text-xs text-gray-400 mt-1">Anda saat ini bebas dari tanggungan pinjaman.</p>
                                </div>
                            @endif
                        </div>

                        <div class="mt-6 pt-4 border-t border-gray-100">
                            <a href="{{ route('pinjaman.index') }}"
                               class="w-full block text-center bg-[#18a851] hover:bg-[#148f44] text-white font-bold text-xs uppercase tracking-wider py-3 rounded-xl shadow-sm transition">
                                {{ $pinjamanAktif ? 'Lihat Jadwal Angsuran' : '+ Ajukan Pinjaman Baru' }}
                            </a>
                        </div>
                    </div>

                </div>

                <script>
                    const ctxAnggota = document.getElementById('anggotaSimpananChart').getContext('2d');
                    new Chart(ctxAnggota, {
                        type: 'bar',
                        data: {
                            labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'],
                            datasets: [{
                                label: 'Total Simpanan Masuk (Rp)',
                                data: @json($grafikSimpananPribadi),
                                backgroundColor: '#10b981',
                                hoverBackgroundColor: '#059669',
                                borderRadius: { topLeft: 8, topRight: 8 },
                                barPercentage: 0.55
                            }]
                        },
                        options: {
                            responsive: true,
                            maintainAspectRatio: false,
                            plugins: {
                                legend: { display: false },
                                tooltip: {
                                    backgroundColor: '#1f2937',
                                    padding: 10,
                                    cornerRadius: 8,
                                    callbacks: {
                                        label: function(context) {
                                            return 'Rp ' + (context.parsed.y || 0).toLocaleString('id-ID');
                                        }
                                    }
                                }
                            },
                            scales: {
                                x: { grid: { display: false } },
                                y: {
                                    beginAtZero: true,
                                    border: { display: false },
                                    grid: { color: '#f1f5f9' },
                                    ticks: {
                                        font: { size: 11 },
                                        callback: function(value) { return 'Rp ' + value.toLocaleString('id-ID'); }
                                    }
                                }
                            }
                        }
                    });
                </script>
            @endif

        </main>
    </div>

</body>
</html>