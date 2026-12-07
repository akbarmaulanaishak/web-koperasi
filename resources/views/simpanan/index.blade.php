<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Simpanan - Kopwan Sekar Wangi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-[#f4f7f6] font-sans antialiased text-gray-800"
      x-data="{
          openTambah: false,
          openDetail: false,
          detailNama: '',
          detailSaldo: { pokok: 0, wajib: 0, sukarela: 0, total: 0 },
          nominalPokok: 0,
          nominalSukarela: 0,
          previewBukti: null,
          get totalAjuan() {
              return (Number(this.nominalPokok) || 0) + (Number(this.nominalSukarela) || 0);
          }
      }">

    <div class="min-h-screen flex">
        
        <!-- SIDEBAR KIRI -->
        <aside class="w-64 bg-[#0b6633] text-white flex flex-col justify-between shrink-0 shadow-xl">
            <div>
                <div class="p-6 flex items-center gap-3 border-b border-white/10">
                    <img src="{{ asset('logo/koperasi.png') }}" alt="Logo" class="w-11 h-11 rounded-full bg-white p-1 object-contain">
                    <div>
                        <h1 class="font-bold text-base tracking-wide uppercase leading-tight">SEKAR WANGI</h1>
                        <p class="text-[11px] text-emerald-200">Koperasi Simpan Pinjam</p>
                    </div>
                </div>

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

        <!-- KONTEN UTAMA -->
        <main class="flex-1 p-8 overflow-y-auto">
            
            <!-- Header Atas -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
                <h2 class="text-2xl font-extrabold text-[#0b6633] tracking-wide uppercase">
                    DATA SIMPANAN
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

            <!-- Notifikasi -->
            @if(session('success'))
                <div class="mb-5 bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl text-sm font-medium">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-5 bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-xl text-sm">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Kartu Utama -->
            <div class="bg-white rounded-2xl p-6 shadow-sm border border-gray-100">
                
                @if(Auth::user()->role === 'admin')
                    <!-- ==================== TAMPILAN ADMIN (DAFTAR TRANSAKSI & VERIFIKASI) ==================== -->
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                        <form method="GET" action="{{ route('simpanan.index') }}" class="flex items-center gap-2 w-full sm:w-96">
                            <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama atau jenis simpanan..."
                                class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-[#18a851] outline-none">
                            <button type="submit" class="bg-[#18a851] hover:bg-[#148f44] text-white p-2.5 rounded-lg transition" title="Cari">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                                </svg>
                            </button>
                            @if(!empty($search))
                                <a href="{{ route('simpanan.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-3 py-2 rounded-lg text-xs font-bold transition">
                                    Reset
                                </a>
                            @endif
                        </form>

                        <button @click="openTambah = true"
                            class="bg-[#18a851] hover:bg-[#148f44] text-white px-5 py-2.5 rounded-lg text-sm font-bold shadow-sm transition">
                            + Tambah Simpanan
                        </button>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left border-collapse">
                            <thead>
                                <tr class="border-b border-gray-100 text-gray-500 font-semibold text-xs">
                                    <th class="py-3.5 px-4">No</th>
                                    <th class="py-3.5 px-4">Nama Anggota</th>
                                    <th class="py-3.5 px-4">Jenis Simpanan</th>
                                    <th class="py-3.5 px-4">Jumlah (Rp)</th>
                                    <th class="py-3.5 px-4">Tanggal Simpan</th>
                                    <th class="py-3.5 px-4">Status</th>
                                    <th class="py-3.5 px-4 text-center">Bukti</th>
                                    <th class="py-3.5 px-4 text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @forelse($simpanan as $index => $item)
                                    @php
                                        $saldoUser = $rekapSaldo[$item->user_id] ?? (object)['pokok' => 0, 'wajib' => 0, 'sukarela' => 0, 'total' => 0];
                                    @endphp
                                    <tr class="hover:bg-gray-50/70 transition">
                                        <td class="py-4 px-4 text-gray-600">{{ $index + 1 }}</td>
                                        <td class="py-4 px-4 font-bold text-gray-800">{{ $item->user->nama_lengkap ?? '-' }}</td>
                                        <td class="py-4 px-4">
                                            @if($item->jenis_simpanan === 'pokok')
                                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-blue-100 text-blue-700">Pokok</span>
                                            @elseif($item->jenis_simpanan === 'wajib')
                                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">Wajib</span>
                                            @else
                                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-purple-100 text-purple-700">Sukarela</span>
                                            @endif
                                        </td>
                                        <td class="py-4 px-4 text-gray-700 font-medium">Rp {{ number_format($item->jumlah, 0, ',', '.') }}</td>
                                        <td class="py-4 px-4 text-gray-700">{{ \Carbon\Carbon::parse($item->tanggal_simpan)->format('d-m-Y') }}</td>
                                        <td class="py-4 px-4">
                                            @if($item->status === 'disetujui')
                                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">Disetujui</span>
                                            @elseif($item->status === 'pending')
                                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">Menunggu Verifikasi</span>
                                            @else
                                                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-gray-200 text-gray-600">Ditolak</span>
                                            @endif
                                        </td>
                                        <td class="py-4 px-4 text-center">
                                            @if($item->bukti_transfer)
                                                <a href="{{ asset('storage/' . $item->bukti_transfer) }}" target="_blank"
                                                   class="text-xs font-bold text-blue-600 hover:underline">
                                                    Lihat Bukti
                                                </a>
                                            @else
                                                <span class="text-xs text-gray-400">-</span>
                                            @endif
                                        </td>
                                        <td class="py-4 px-4 text-center">
                                            <div class="inline-flex items-center gap-2">
                                                @if($item->status === 'pending')
                                                    <form method="POST" action="{{ route('simpanan.approve', $item->id) }}">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" title="Setujui Simpanan"
                                                            class="bg-emerald-500 hover:bg-emerald-600 text-white p-2 rounded-md shadow-sm transition">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                                            </svg>
                                                        </button>
                                                    </form>

                                                    <form method="POST" action="{{ route('simpanan.reject', $item->id) }}">
                                                        @csrf
                                                        @method('PATCH')
                                                        <button type="submit" title="Tolak Simpanan"
                                                            class="bg-amber-500 hover:bg-amber-600 text-white p-2 rounded-md shadow-sm transition">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                                            </svg>
                                                        </button>
                                                    </form>
                                                @endif

                                                <button @click="
                                                        openDetail = true;
                                                        detailNama = '{{ addslashes($item->user->nama_lengkap ?? '-') }}';
                                                        detailSaldo = {
                                                            pokok: {{ $saldoUser->pokok }},
                                                            wajib: {{ $saldoUser->wajib }},
                                                            sukarela: {{ $saldoUser->sukarela }},
                                                            total: {{ $saldoUser->total }}
                                                        };
                                                    " title="Rincian Saldo Simpanan"
                                                    class="bg-blue-500 hover:bg-blue-600 text-white p-2 rounded-md shadow-sm transition">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                    </svg>
                                                </button>

                                                <form method="POST" action="{{ route('simpanan.destroy', $item->id) }}" onsubmit="return confirm('Yakin ingin menghapus transaksi simpanan ini?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" title="Hapus"
                                                        class="bg-red-500 hover:bg-red-600 text-white p-2 rounded-md shadow-sm transition">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="py-8 text-center text-gray-400">Belum ada data simpanan.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                @else
                    <!-- ==================== TAMPILAN ANGGOTA (REKAP BULANAN JAN - DES + TOTAL) ==================== -->
                    @php
                        $saldoSaya = $rekapSaldo[Auth::id()] ?? (object)['pokok' => 0, 'wajib' => 0, 'sukarela' => 0, 'total' => 0];
                    @endphp

                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                        <div class="flex items-center gap-3">
                            <span class="text-sm font-bold text-gray-700">Rekap Simpanan Tahun:</span>
                            <form method="GET" action="{{ route('simpanan.index') }}">
                                <select name="tahun" onchange="this.form.submit()"
                                    class="border border-gray-200 rounded-lg px-3.5 py-2 text-sm font-bold text-[#0b6633] focus:ring-2 focus:ring-[#18a851] outline-none">
                                    @foreach($daftarTahun as $th)
                                        <option value="{{ $th }}" {{ $tahun == $th ? 'selected' : '' }}>{{ $th }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </div>

                        <!-- Tombol Rekap Saldo (Kiri) + Ajukan Simpanan (Kanan) -->
                        <div class="flex items-center gap-2.5">
                            <button type="button"
                                @click="
                                    openDetail = true;
                                    detailNama = '{{ addslashes(Auth::user()->nama_lengkap) }}';
                                    detailSaldo = {
                                        pokok: {{ $saldoSaya->pokok }},
                                        wajib: {{ $saldoSaya->wajib }},
                                        sukarela: {{ $saldoSaya->sukarela }},
                                        total: {{ $saldoSaya->total }}
                                    };
                                "
                                class="inline-flex items-center gap-2 bg-blue-500 hover:bg-blue-600 text-white px-4 py-2.5 rounded-lg text-sm font-bold shadow-sm transition">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <span>Rekap Saldo</span>
                            </button>

                            <button type="button"
                                @click="openTambah = true; nominalPokok = 0; nominalSukarela = 0; previewBukti = null"
                                class="bg-[#18a851] hover:bg-[#148f44] text-white px-5 py-2.5 rounded-lg text-sm font-bold shadow-sm transition">
                                + Ajukan Simpanan
                            </button>
                        </div>
                    </div>

                    <div class="overflow-x-auto">
                        <table class="w-full text-sm text-left border-collapse">
                            <thead>
                                <tr class="bg-emerald-50/70 border-b border-emerald-100 text-[#0b6633] font-bold text-xs uppercase">
                                    <th class="py-3.5 px-4 w-14">No</th>
                                    <th class="py-3.5 px-4">Bulan</th>
                                    <th class="py-3.5 px-4 text-right">Pokok</th>
                                    <th class="py-3.5 px-4 text-right">Wajib</th>
                                    <th class="py-3.5 px-4 text-right">Sukarela</th>
                                    <th class="py-3.5 px-4 text-right">Jumlah</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100">
                                @foreach($rekapBulanan as $row)
                                    <tr class="hover:bg-gray-50/80 transition">
                                        <td class="py-3.5 px-4 text-gray-500">{{ $row['no'] }}</td>
                                        <td class="py-3.5 px-4 font-bold text-gray-800">{{ $row['bulan'] }}</td>
                                        <td class="py-3.5 px-4 text-right text-gray-700">
                                            {{ $row['pokok'] > 0 ? 'Rp ' . number_format($row['pokok'], 0, ',', '.') : '-' }}
                                        </td>
                                        <td class="py-3.5 px-4 text-right text-gray-700">
                                            {{ $row['wajib'] > 0 ? 'Rp ' . number_format($row['wajib'], 0, ',', '.') : '-' }}
                                        </td>
                                        <td class="py-3.5 px-4 text-right text-gray-700">
                                            {{ $row['sukarela'] > 0 ? 'Rp ' . number_format($row['sukarela'], 0, ',', '.') : '-' }}
                                        </td>
                                        <td class="py-3.5 px-4 text-right font-bold text-gray-900">
                                            {{ $row['jumlah'] > 0 ? 'Rp ' . number_format($row['jumlah'], 0, ',', '.') : 'Rp 0' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                            <tfoot>
                                <tr class="bg-[#0b6633] text-white font-extrabold text-sm">
                                    <td colspan="2" class="py-4 px-4 uppercase tracking-wider rounded-bl-xl">
                                        Total Tahun {{ $tahun }}
                                    </td>
                                    <td class="py-4 px-4 text-right">
                                        Rp {{ number_format($totalPokok, 0, ',', '.') }}
                                    </td>
                                    <td class="py-4 px-4 text-right">
                                        Rp {{ number_format($totalWajib, 0, ',', '.') }}
                                    </td>
                                    <td class="py-4 px-4 text-right">
                                        Rp {{ number_format($totalSukarela, 0, ',', '.') }}
                                    </td>
                                    <td class="py-4 px-4 text-right text-emerald-200 text-base rounded-br-xl">
                                        Rp {{ number_format($totalKeseluruhan, 0, ',', '.') }}
                                    </td>
                                </tr>
                            </tfoot>
                        </table>
                    </div>
                @endif

            </div>
        </main>
    </div>

    <!-- MODAL 1: TAMBAH SIMPANAN (ADMIN) / AJUKAN SIMPANAN (ANGGOTA) -->
    <div x-show="openTambah" style="display: none;" class="fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-50">
        <div @click.away="openTambah = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl max-h-[90vh] overflow-y-auto">
            <h3 class="text-lg font-bold text-gray-800 mb-4">
                {{ Auth::user()->role === 'admin' ? 'Tambah Transaksi Simpanan' : 'Ajukan Setoran Simpanan' }}
            </h3>

            @if(Auth::user()->role === 'admin')
                <form method="POST" action="{{ route('simpanan.store') }}" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Pilih Anggota</label>
                        <select name="user_id" required class="w-full px-3.5 py-2 border rounded-lg text-sm outline-none focus:ring-2 focus:ring-[#18a851]">
                            <option value="">-- Pilih Nama --</option>
                            @foreach($daftarUser as $u)
                                <option value="{{ $u->id }}">{{ $u->nama_lengkap }} ({{ ucfirst($u->role) }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Jenis Simpanan</label>
                        <select name="jenis_simpanan" required class="w-full px-3.5 py-2 border rounded-lg text-sm outline-none focus:ring-2 focus:ring-[#18a851]">
                            <option value="pokok">Simpanan Pokok</option>
                            <option value="wajib" selected>Simpanan Wajib</option>
                            <option value="sukarela">Simpanan Sukarela</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Jumlah (Rp)</label>
                            <input type="number" name="jumlah" min="1000" step="1000" placeholder="Contoh: 200000" required
                                class="w-full px-3.5 py-2 border rounded-lg text-sm outline-none focus:ring-2 focus:ring-[#18a851]">
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Tanggal Simpan</label>
                            <input type="date" name="tanggal_simpan" value="{{ date('Y-m-d') }}" required
                                class="w-full px-3.5 py-2 border rounded-lg text-sm outline-none focus:ring-2 focus:ring-[#18a851]">
                        </div>
                    </div>

                    <div class="flex justify-end gap-2 pt-3">
                        <button type="button" @click="openTambah = false" class="px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg">Batal</button>
                        <button type="submit" class="px-5 py-2 text-sm font-bold text-white bg-[#18a851] hover:bg-[#148f44] rounded-lg">Simpan Transaksi</button>
                    </div>
                </form>
            @else
                <form method="POST" action="{{ route('simpanan.store') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Simpanan Pokok (Rp)</label>
                        <input type="number" name="nominal_pokok" x-model="nominalPokok" min="0" step="1000" placeholder="0"
                            class="w-full px-3.5 py-2 border rounded-lg text-sm outline-none focus:ring-2 focus:ring-[#18a851]">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Simpanan Wajib (Fixed)</label>
                        <input type="number" name="nominal_wajib" value="0" readonly
                            class="w-full px-3.5 py-2 bg-gray-100 border border-gray-200 rounded-lg text-sm font-bold text-gray-500 cursor-not-allowed outline-none">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Simpanan Sukarela (Rp)</label>
                        <input type="number" name="nominal_sukarela" x-model="nominalSukarela" min="0" step="1000" placeholder="0"
                            class="w-full px-3.5 py-2 border rounded-lg text-sm outline-none focus:ring-2 focus:ring-[#18a851]">
                    </div>

                    <div class="p-3.5 bg-emerald-50 border border-emerald-200 rounded-xl flex items-center justify-between">
                        <span class="text-xs font-bold text-[#0b6633] uppercase">Total Setoran</span>
                        <span class="text-lg font-extrabold text-[#0b6633]" x-text="'Rp ' + totalAjuan.toLocaleString('id-ID')"></span>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Tanggal Simpan</label>
                        <input type="date" name="tanggal_simpan" value="{{ date('Y-m-d') }}" required
                            class="w-full px-3.5 py-2 border rounded-lg text-sm outline-none focus:ring-2 focus:ring-[#18a851]">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Foto Bukti Transfer (Wajib)</label>
                        <input type="file" name="bukti_transfer" accept="image/*" required
                            @change="previewBukti = URL.createObjectURL($event.target.files[0])"
                            class="w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-[#0b6633] hover:file:bg-emerald-100 border border-gray-200 rounded-lg p-1.5">
                        
                        <template x-if="previewBukti">
                            <div class="mt-2">
                                <img :src="previewBukti" alt="Preview Bukti" class="h-24 w-auto rounded-lg border object-cover">
                            </div>
                        </template>
                    </div>

                    <div class="flex justify-end gap-2 pt-3 border-t">
                        <button type="button" @click="openTambah = false" class="px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg">Batal</button>
                        <button type="submit" class="px-5 py-2 text-sm font-bold text-white bg-[#18a851] hover:bg-[#148f44] rounded-lg">Kirim Pengajuan</button>
                    </div>
                </form>
            @endif
        </div>
    </div>

    <!-- MODAL 2: RINCIAN SALDO SIMPANAN ANGGOTA -->
    <div x-show="openDetail" style="display: none;" class="fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-50">
        <div @click.away="openDetail = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl">
            <div class="flex items-center justify-between border-b pb-3 mb-4">
                <div>
                    <h3 class="text-lg font-bold text-gray-800">Rekap Saldo Simpanan</h3>
                    <p class="text-xs text-gray-500" x-text="'Anggota: ' + detailNama"></p>
                </div>
                <button @click="openDetail = false" class="text-gray-400 hover:text-gray-600 text-2xl font-bold leading-none">×</button>
            </div>

            <div class="space-y-3 text-sm">
                <div class="flex justify-between p-3 bg-blue-50/60 rounded-xl">
                    <span class="font-semibold text-blue-800">Simpanan Pokok</span>
                    <span class="font-bold text-gray-800" x-text="'Rp ' + Number(detailSaldo.pokok).toLocaleString('id-ID')"></span>
                </div>
                <div class="flex justify-between p-3 bg-emerald-50/60 rounded-xl">
                    <span class="font-semibold text-emerald-800">Simpanan Wajib</span>
                    <span class="font-bold text-gray-800" x-text="'Rp ' + Number(detailSaldo.wajib).toLocaleString('id-ID')"></span>
                </div>
                <div class="flex justify-between p-3 bg-purple-50/60 rounded-xl">
                    <span class="font-semibold text-purple-800">Simpanan Sukarela</span>
                    <span class="font-bold text-gray-800" x-text="'Rp ' + Number(detailSaldo.sukarela).toLocaleString('id-ID')"></span>
                </div>
                <div class="flex justify-between p-4 bg-[#0b6633] text-white rounded-xl mt-2">
                    <span class="font-bold uppercase text-xs tracking-wider self-center">Total Saldo Disetujui</span>
                    <span class="font-extrabold text-base" x-text="'Rp ' + Number(detailSaldo.total).toLocaleString('id-ID')"></span>
                </div>
            </div>

            <div class="mt-5 text-right">
                <button type="button" @click="openDetail = false" class="px-5 py-2 text-sm font-semibold bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg">
                    Tutup
                </button>
            </div>
        </div>
    </div>

</body>
</html>