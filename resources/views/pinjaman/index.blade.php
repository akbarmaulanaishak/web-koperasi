<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Pinjaman - Kopwan Sekar Wangi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-[#f4f7f6] font-sans antialiased text-gray-800"
      x-data="{
          openTambah: false,
          openAngsuran: false,
          openBayar: false,
          detailPinjaman: null,
          jumlahBulan: 1,
          previewBukti: null,
          get belumDibayar() {
              if (!this.detailPinjaman || !this.detailPinjaman.angsuran) return [];
              return this.detailPinjaman.angsuran.filter(a => a.status === 'Belum Lunas');
          },
          get sisaBelumLunas() {
              if (!this.detailPinjaman || !this.detailPinjaman.angsuran) return [];
              return this.detailPinjaman.angsuran.filter(a => a.status !== 'Lunas');
          },
          get nominalPerBulan() {
              if (this.belumDibayar.length === 0) return 0;
              return Number(this.belumDibayar[0].jumlah_bayar);
          },
          get totalBayar() {
              return this.nominalPerBulan * Number(this.jumlahBulan || 1);
          },
          bukaModalBayar() {
              this.jumlahBulan = 1;
              this.previewBukti = null;
              this.openBayar = true;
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
                    DATA PINJAMAN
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
                
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                    <form method="GET" action="{{ route('pinjaman.index') }}" class="flex items-center gap-2 w-full sm:w-96">
                        <input type="text" name="search" value="{{ $search }}" placeholder="Cari peminjam atau status..."
                            class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-[#18a851] outline-none">
                        <button type="submit" class="bg-[#18a851] hover:bg-[#148f44] text-white p-2.5 rounded-lg transition" title="Cari">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                            </svg>
                        </button>
                    </form>

                    <button @click="openTambah = true"
                        class="bg-[#18a851] hover:bg-[#148f44] text-white px-5 py-2.5 rounded-lg text-sm font-bold shadow-sm transition">
                        + Ajukan Pinjaman
                    </button>
                </div>

                <!-- Tabel Data Pinjaman -->
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left border-collapse">
                        <thead>
                            <tr class="border-b border-gray-100 text-gray-500 font-semibold text-xs">
                                <th class="py-3.5 px-4">No</th>
                                <th class="py-3.5 px-4">Nama Anggota</th>
                                <th class="py-3.5 px-4">Jumlah Pinjaman</th>
                                <th class="py-3.5 px-4">Tenor</th>
                                <th class="py-3.5 px-4">Tanggal Pinjam</th>
                                <th class="py-3.5 px-4">Status</th>
                                <th class="py-3.5 px-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($pinjaman as $index => $item)
                                @php
                                    $adaVerifikasi = $item->angsuran->where('status', 'Menunggu Verifikasi')->count();
                                @endphp
                                <tr class="hover:bg-gray-50/70 transition">
                                    <td class="py-4 px-4 text-gray-600">{{ $index + 1 }}</td>
                                    <td class="py-4 px-4 font-bold text-gray-800">
                                        {{ $item->user->nama_lengkap ?? '-' }}
                                        @if(Auth::user()->role === 'admin' && $adaVerifikasi > 0)
                                            <span class="ml-1.5 inline-block px-2 py-0.5 text-[10px] font-bold bg-red-100 text-red-700 rounded-full">
                                                {{ $adaVerifikasi }} Bukti Baru
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-4 text-gray-700 font-medium">Rp {{ number_format($item->jumlah_pinjaman, 0, ',', '.') }}</td>
                                    <td class="py-4 px-4 text-gray-700">{{ $item->tenor }} Bulan</td>
                                    <td class="py-4 px-4 text-gray-700">{{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d-m-Y') }}</td>
                                    <td class="py-4 px-4">
                                        @if($item->status === 'disetujui')
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-700">
                                                Disetujui
                                            </span>
                                        @elseif($item->status === 'pending')
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-amber-100 text-amber-700">
                                                Pending
                                            </span>
                                        @else
                                            <span class="px-3 py-1 rounded-full text-xs font-semibold bg-red-100 text-red-700">
                                                Ditolak
                                            </span>
                                        @endif
                                    </td>
                                    <td class="py-4 px-4 text-center">
                                        <div class="inline-flex items-center gap-2">
                                            
                                            @if($item->status === 'pending' && Auth::user()->role === 'admin')
                                                <form method="POST" action="{{ route('pinjaman.approve', $item->id) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" title="Setujui Pinjaman"
                                                        class="bg-emerald-500 hover:bg-emerald-600 text-white p-2 rounded-md shadow-sm transition">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                                                        </svg>
                                                    </button>
                                                </form>

                                                <form method="POST" action="{{ route('pinjaman.reject', $item->id) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit" title="Tolak Pinjaman"
                                                        class="bg-amber-500 hover:bg-amber-600 text-white p-2 rounded-md shadow-sm transition">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                                        </svg>
                                                    </button>
                                                </form>
                                            @endif

                                            @if($item->status === 'disetujui')
                                                <button @click="openAngsuran = true; detailPinjaman = {{ $item->toJson() }}" title="Lihat Rincian Angsuran"
                                                    class="bg-blue-500 hover:bg-blue-600 text-white p-2 rounded-md shadow-sm transition">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                    </svg>
                                                </button>
                                            @endif

                                            @if(Auth::user()->role === 'admin')
                                                <form method="POST" action="{{ route('pinjaman.destroy', $item->id) }}" onsubmit="return confirm('Yakin ingin menghapus data pinjaman ini beserta jadwal angsurannya?')">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" title="Hapus"
                                                        class="bg-red-500 hover:bg-red-600 text-white p-2 rounded-md shadow-sm transition">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                                        </svg>
                                                    </button>
                                                </form>
                                            @endif

                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="py-8 text-center text-gray-400">Belum ada data pinjaman.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </main>
    </div>

    <!-- MODAL 1: AJUKAN PINJAMAN BARU -->
    <div x-show="openTambah" style="display: none;" class="fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-40">
        <div @click.away="openTambah = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Ajukan Pinjaman Baru</h3>
            <form method="POST" action="{{ route('pinjaman.store') }}" class="space-y-4">
                @csrf
                @if(Auth::user()->role === 'admin')
                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Pilih Anggota / Peminjam</label>
                        <select name="user_id" required class="w-full px-3.5 py-2 border rounded-lg text-sm outline-none focus:ring-2 focus:ring-[#18a851]">
                            <option value="">-- Pilih Nama --</option>
                            @foreach($daftarUser as $u)
                                <option value="{{ $u->id }}">{{ $u->nama_lengkap }} ({{ ucfirst($u->role) }})</option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Jumlah Pinjaman (Rp)</label>
                    <input type="number" name="jumlah_pinjaman" min="100000" step="50000" placeholder="Contoh: 2000000" required
                        class="w-full px-3.5 py-2 border rounded-lg text-sm outline-none focus:ring-2 focus:ring-[#18a851]">
                </div>

                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Tenor (Bulan)</label>
                        <select name="tenor" required class="w-full px-3.5 py-2 border rounded-lg text-sm outline-none focus:ring-2 focus:ring-[#18a851]">
                            <option value="3">3 Bulan</option>
                            <option value="6">6 Bulan</option>
                            <option value="12" selected>12 Bulan</option>
                            <option value="24">24 Bulan</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Tanggal Pinjam</label>
                        <input type="date" name="tanggal_pinjam" value="{{ date('Y-m-d') }}" required
                            class="w-full px-3.5 py-2 border rounded-lg text-sm outline-none focus:ring-2 focus:ring-[#18a851]">
                    </div>
                </div>

                <div class="flex justify-end gap-2 pt-3">
                    <button type="button" @click="openTambah = false" class="px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg">Batal</button>
                    <button type="submit" class="px-5 py-2 text-sm font-bold text-white bg-[#18a851] hover:bg-[#148f44] rounded-lg">Simpan Pinjaman</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL 2: RINCIAN JADWAL ANGSURAN (TOMBOL BIRU) -->
    <div x-show="openAngsuran" style="display: none;" class="fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-40">
        <div @click.away="openAngsuran = false" class="bg-white rounded-2xl max-w-3xl w-full p-6 shadow-2xl max-h-[85vh] flex flex-col">
            <div class="flex flex-wrap items-center justify-between gap-3 border-b pb-3 mb-4">
                <div>
                    <h3 class="text-lg font-bold text-gray-800">Rincian Angsuran Pinjaman</h3>
                    <p class="text-xs text-gray-500" x-text="detailPinjaman ? ('Peminjam: ' + (detailPinjaman.user ? detailPinjaman.user.nama_lengkap : '-') + ' • Tenor ' + detailPinjaman.tenor + ' Bulan') : ''"></p>
                </div>

                <div class="flex items-center gap-2">
                    @if(Auth::user()->role !== 'admin')
                        <template x-if="belumDibayar.length > 0">
                            <button type="button" @click="bukaModalBayar()"
                                class="bg-[#18a851] hover:bg-[#148f44] text-white text-xs font-bold px-4 py-2 rounded-lg shadow-sm transition">
                                + Bayar Angsuran
                            </button>
                        </template>
                    @endif
                    <button @click="openAngsuran = false" class="text-gray-400 hover:text-gray-600 text-2xl font-bold leading-none ml-2">×</button>
                </div>
            </div>

            <div class="overflow-y-auto flex-1">
                <table class="w-full text-sm text-left border-collapse">
                    <thead>
                        <tr class="bg-gray-50 text-gray-600 text-xs uppercase border-b">
                            <th class="py-2.5 px-3">Bulan Ke</th>
                            <th class="py-2.5 px-3">Nominal Cicilan</th>
                            <th class="py-2.5 px-3">Status</th>
                            <th class="py-2.5 px-3">Tanggal Bayar</th>
                            <th class="py-2.5 px-3 text-center">Bukti Transfer</th>
                            @if(Auth::user()->role === 'admin')
                                <th class="py-2.5 px-3 text-center">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        <template x-if="detailPinjaman && detailPinjaman.angsuran">
                            <template x-for="ang in detailPinjaman.angsuran" :key="ang.id">
                                <tr>
                                    <td class="py-3 px-3 font-semibold" x-text="'Bulan ke-' + ang.bulan_ke"></td>
                                    <td class="py-3 px-3" x-text="'Rp ' + Number(ang.jumlah_bayar).toLocaleString('id-ID')"></td>
                                    <td class="py-3 px-3">
                                        <span class="px-2.5 py-0.5 rounded-full text-xs font-semibold"
                                              :class="{
                                                  'bg-emerald-100 text-emerald-700': ang.status === 'Lunas',
                                                  'bg-red-100 text-red-700': ang.status === 'Menunggu Verifikasi',
                                                  'bg-amber-100 text-amber-700': ang.status === 'Belum Lunas'
                                              }"
                                              x-text="ang.status"></span>
                                    </td>
                                    <td class="py-3 px-3 text-gray-500" x-text="ang.tanggal_bayar ? ang.tanggal_bayar : '-'"></td>
                                    <td class="py-3 px-3 text-center">
                                        <template x-if="ang.bukti_transfer">
                                            <a :href="'/storage/' + ang.bukti_transfer" target="_blank"
                                               class="inline-flex items-center gap-1 text-xs font-bold text-blue-600 hover:underline">
                                                Lihat Bukti
                                            </a>
                                        </template>
                                        <template x-if="!ang.bukti_transfer">
                                            <span class="text-xs text-gray-400">-</span>
                                        </template>
                                    </td>

                                    @if(Auth::user()->role === 'admin')
                                        <td class="py-3 px-3 text-center">
                                            <template x-if="ang.status !== 'Lunas'">
                                                <form method="POST" :action="'/angsuran/' + ang.id + '/lunasi'" onsubmit="return confirm('Verifikasi & lunasi angsuran bulan ke-' + ang.bulan_ke + '?')">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button type="submit"
                                                        class="bg-[#18a851] hover:bg-[#148f44] text-white text-xs font-bold px-3.5 py-1.5 rounded-md shadow-sm transition">
                                                        Lunasi
                                                    </button>
                                                </form>
                                            </template>
                                            <template x-if="ang.status === 'Lunas'">
                                                <span class="text-xs text-emerald-600 font-semibold">✓ Lunas</span>
                                            </template>
                                        </td>
                                    @endif
                                </tr>
                            </template>
                        </template>
                    </tbody>
                </table>
            </div>

            <div class="mt-4 pt-3 border-t flex justify-between items-center">
                <span class="text-xs text-gray-500" x-text="'Sisa tanggungan: ' + sisaBelumLunas.length + ' bulan belum lunas'"></span>
                <button type="button" @click="openAngsuran = false" class="px-5 py-2 text-sm font-semibold bg-gray-100 hover:bg-gray-200 text-gray-700 rounded-lg">
                    Tutup
                </button>
            </div>
        </div>
    </div>

    <!-- MODAL 3: POP-UP FORM BAYAR ANGSURAN (KHUSUS ANGGOTA) -->
    @if(Auth::user()->role !== 'admin')
        <div x-show="openBayar" style="display: none;" class="fixed inset-0 bg-black/60 flex items-center justify-center p-4 z-50">
            <div @click.away="openBayar = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl">
                <div class="flex items-center justify-between border-b pb-3 mb-4">
                    <h3 class="text-lg font-bold text-gray-800">Pembayaran Angsuran</h3>
                    <button @click="openBayar = false" class="text-gray-400 hover:text-gray-600 text-xl font-bold">×</button>
                </div>

                <template x-if="detailPinjaman">
                    <form method="POST" :action="'/pinjaman/' + detailPinjaman.id + '/bayar-angsuran'" enctype="multipart/form-data" class="space-y-4">
                        @csrf

                        <div>
                            <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Nominal Cicilan per Bulan (Fixed)</label>
                            <input type="text" readonly
                                :value="'Rp ' + nominalPerBulan.toLocaleString('id-ID')"
                                class="w-full px-3.5 py-2.5 bg-gray-100 border border-gray-200 rounded-lg text-sm font-bold text-gray-700 cursor-not-allowed outline-none">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Jumlah Bulan yang Dibayar</label>
                            <select name="jumlah_bulan" x-model="jumlahBulan" required
                                class="w-full px-3.5 py-2.5 border border-gray-200 rounded-lg text-sm font-semibold outline-none focus:ring-2 focus:ring-[#18a851]">
                                <template x-for="n in belumDibayar.length" :key="n">
                                    <option :value="n" x-text="n + ' Bulan Sekaligus'"></option>
                                </template>
                            </select>
                            <p class="text-[11px] text-gray-400 mt-1"
                               x-text="'Untuk angsuran bulan ke-' + belumDibayar.slice(0, jumlahBulan).map(a => a.bulan_ke).join(', ')"></p>
                        </div>

                        <div class="p-4 bg-emerald-50 border border-emerald-200 rounded-xl">
                            <span class="block text-[11px] font-bold text-[#0b6633] uppercase">Total Pembayaran</span>
                            <span class="text-2xl font-extrabold text-[#0b6633]" x-text="'Rp ' + totalBayar.toLocaleString('id-ID')"></span>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Foto Bukti Transfer (Wajib)</label>
                            <input type="file" name="bukti_transfer" accept="image/*" required
                                @change="previewBukti = URL.createObjectURL($event.target.files[0])"
                                class="w-full text-xs text-gray-600 file:mr-3 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-emerald-50 file:text-[#0b6633] hover:file:bg-emerald-100 border border-gray-200 rounded-lg p-1.5">
                            
                            <template x-if="previewBukti">
                                <div class="mt-2">
                                    <img :src="previewBukti" alt="Preview Bukti" class="h-28 w-auto rounded-lg border object-cover">
                                </div>
                            </template>
                        </div>

                        <p class="text-[11px] text-amber-700 bg-amber-50 p-2.5 rounded-lg border border-amber-200">
                            Status angsuran akan berubah menjadi <b>Menunggu Verifikasi</b> hingga dikonfirmasi lunas oleh Admin.
                        </p>

                        <div class="flex justify-end gap-2 pt-3 border-t">
                            <button type="button" @click="openBayar = false" class="px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg">Batal</button>
                            <button type="submit" class="px-5 py-2 text-sm font-bold text-white bg-[#18a851] hover:bg-[#148f44] rounded-lg shadow-sm">
                                Kirim Bukti Pembayaran
                            </button>
                        </div>
                    </form>
                </template>
            </div>
        </div>
    @endif

</body>
</html>