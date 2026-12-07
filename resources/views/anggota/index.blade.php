<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Anggota - Kopwan Sekar Wangi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="bg-[#f4f7f6] font-sans antialiased text-gray-800" x-data="{ openTambah: false, openEdit: false, editData: {} }">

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

                    <a href="{{ route('anggota.index') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-sm transition {{ request()->routeIs('anggota.*') ? 'bg-[#e6f4ea] text-[#0b6633] shadow-sm font-bold' : 'text-white/90 hover:bg-white/10' }}">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                        </svg>
                        <span>ANGGOTA</span>
                    </a>

                    <a href="{{ route('pinjaman.index') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-sm text-white/90 hover:bg-white/10 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                        <span>PINJAMAN</span>
                    </a>

                    <a href="{{ route('simpanan.index') }}"
                       class="flex items-center gap-3 px-4 py-3 rounded-xl font-semibold text-sm text-white/90 hover:bg-white/10 transition">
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

        <!-- KONTEN UTAMA -->
        <main class="flex-1 p-8 overflow-y-auto">
            
            <!-- Header Atas -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
                <h2 class="text-2xl font-extrabold text-[#0b6633] tracking-wide uppercase">
                    DATA ANGGOTA
                </h2>

                <!-- Profil User di Pojok Kanan Atas -->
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
                
                <!-- Baris Pencarian & Tombol Tambah -->
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                    <form method="GET" action="{{ route('anggota.index') }}" class="flex items-center gap-2 w-full sm:w-96">
                        <input type="text" name="search" value="{{ $search }}" placeholder="Cari nama, NIK, email, atau HP..."
                            class="w-full px-4 py-2 text-sm border border-gray-200 rounded-lg focus:ring-2 focus:ring-[#18a851] outline-none">
                        <button type="submit" class="bg-[#18a851] hover:bg-[#148f44] text-white p-2.5 rounded-lg transition" title="Cari">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z" />
                            </svg>
                        </button>
                        @if(!empty($search))
                            <a href="{{ route('anggota.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-600 px-3 py-2 rounded-lg text-xs font-bold transition">
                                Reset
                            </a>
                        @endif
                    </form>

                    <button @click="openTambah = true"
                        class="bg-[#18a851] hover:bg-[#148f44] text-white px-5 py-2.5 rounded-lg text-sm font-bold shadow-sm transition">
                        + Tambah Anggota
                    </button>
                </div>

                <!-- Tabel Data Anggota -->
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left border-collapse">
                        <thead>
                            <tr class="border-b border-gray-100 text-gray-500 font-semibold text-xs">
                                <th class="py-3.5 px-4">No</th>
                                <th class="py-3.5 px-4">Nama Lengkap</th>
                                <th class="py-3.5 px-4">No. KTP</th>
                                <th class="py-3.5 px-4">L/P</th>
                                <th class="py-3.5 px-4">No. HP</th>
                                <th class="py-3.5 px-4">Email</th>
                                <th class="py-3.5 px-4">Alamat</th>
                                <th class="py-3.5 px-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @forelse($anggota as $index => $item)
                                <tr class="hover:bg-gray-50/70 transition">
                                    <td class="py-4 px-4 text-gray-600">{{ $index + 1 }}</td>
                                    <td class="py-4 px-4 font-bold text-gray-800">{{ $item->nama_lengkap }}</td>
                                    <td class="py-4 px-4 text-gray-700 font-mono text-xs">{{ $item->no_ktp ?? '-' }}</td>
                                    <td class="py-4 px-4 text-gray-700">{{ $item->jenis_kelamin }}</td>
                                    <td class="py-4 px-4 text-gray-700">{{ $item->no_hp }}</td>
                                    <td class="py-4 px-4 text-gray-700">{{ $item->email }}</td>
                                    <td class="py-4 px-4 text-gray-700">{{ $item->alamat }}</td>
                                    <td class="py-4 px-4 text-center">
                                        <div class="inline-flex items-center gap-2">
                                            <!-- Tombol Ikon Edit -->
                                            <button @click="openEdit = true; editData = {{ $item->toJson() }}" title="Edit"
                                                class="bg-amber-400 hover:bg-amber-500 text-white p-2 rounded-md shadow-sm transition">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                                </svg>
                                            </button>

                                            <!-- Tombol Ikon Hapus -->
                                            <form method="POST" action="{{ route('anggota.destroy', $item->id) }}" onsubmit="return confirm('Yakin ingin menghapus {{ $item->nama_lengkap }}?')">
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
                                    <td colspan="8" class="py-8 text-center text-gray-400">Belum ada data anggota.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </main>
    </div>

    <!-- MODAL TAMBAH ANGGOTA -->
    <div x-show="openTambah" style="display: none;" class="fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-50">
        <div @click.away="openTambah = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl max-h-[90vh] overflow-y-auto">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Tambah Anggota Baru</h3>
            <form method="POST" action="{{ route('anggota.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" required class="w-full px-3.5 py-2 border rounded-lg text-sm outline-none focus:ring-2 focus:ring-[#18a851]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase mb-1">NIK / No. KTP</label>
                    <input type="text" name="no_ktp" maxlength="16" inputmode="numeric"
                        oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                        placeholder="16 digit NIK KTP" required
                        class="w-full px-3.5 py-2 border rounded-lg text-sm outline-none focus:ring-2 focus:ring-[#18a851]">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Jenis Kelamin</label>
                        <select name="jenis_kelamin" class="w-full px-3.5 py-2 border rounded-lg text-sm outline-none focus:ring-2 focus:ring-[#18a851]">
                            <option value="P">Perempuan (P)</option>
                            <option value="L">Laki-laki (L)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase mb-1">No. HP</label>
                        <input type="text" name="no_hp" required class="w-full px-3.5 py-2 border rounded-lg text-sm outline-none focus:ring-2 focus:ring-[#18a851]">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Email</label>
                    <input type="email" name="email" required class="w-full px-3.5 py-2 border rounded-lg text-sm outline-none focus:ring-2 focus:ring-[#18a851]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Password Awal</label>
                    <input type="password" name="password" required placeholder="Minimal 6 karakter" class="w-full px-3.5 py-2 border rounded-lg text-sm outline-none focus:ring-2 focus:ring-[#18a851]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Alamat</label>
                    <textarea name="alamat" rows="2" required class="w-full px-3.5 py-2 border rounded-lg text-sm outline-none focus:ring-2 focus:ring-[#18a851]"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="openTambah = false" class="px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg">Batal</button>
                    <button type="submit" class="px-5 py-2 text-sm font-bold text-white bg-[#18a851] hover:bg-[#148f44] rounded-lg">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT ANGGOTA -->
    <div x-show="openEdit" style="display: none;" class="fixed inset-0 bg-black/50 flex items-center justify-center p-4 z-50">
        <div @click.away="openEdit = false" class="bg-white rounded-2xl max-w-md w-full p-6 shadow-2xl max-h-[90vh] overflow-y-auto">
            <h3 class="text-lg font-bold text-gray-800 mb-4">Edit Data Anggota</h3>
            <form method="POST" :action="'/anggota/' + editData.id" class="space-y-4">
                @csrf
                @method('PUT')
                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Nama Lengkap</label>
                    <input type="text" name="nama_lengkap" x-model="editData.nama_lengkap" required class="w-full px-3.5 py-2 border rounded-lg text-sm outline-none focus:ring-2 focus:ring-[#18a851]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase mb-1">NIK / No. KTP</label>
                    <input type="text" name="no_ktp" x-model="editData.no_ktp" maxlength="16" inputmode="numeric"
                        oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                        placeholder="16 digit NIK KTP" required
                        class="w-full px-3.5 py-2 border rounded-lg text-sm outline-none focus:ring-2 focus:ring-[#18a851]">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Jenis Kelamin</label>
                        <select name="jenis_kelamin" x-model="editData.jenis_kelamin" class="w-full px-3.5 py-2 border rounded-lg text-sm outline-none focus:ring-2 focus:ring-[#18a851]">
                            <option value="P">Perempuan (P)</option>
                            <option value="L">Laki-laki (L)</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-600 uppercase mb-1">No. HP</label>
                        <input type="text" name="no_hp" x-model="editData.no_hp" required class="w-full px-3.5 py-2 border rounded-lg text-sm outline-none focus:ring-2 focus:ring-[#18a851]">
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Email</label>
                    <input type="email" name="email" x-model="editData.email" required class="w-full px-3.5 py-2 border rounded-lg text-sm outline-none focus:ring-2 focus:ring-[#18a851]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Password Baru (Opsional)</label>
                    <input type="password" name="password" placeholder="Kosongkan jika tidak diubah" class="w-full px-3.5 py-2 border rounded-lg text-sm outline-none focus:ring-2 focus:ring-[#18a851]">
                </div>
                <div>
                    <label class="block text-xs font-bold text-gray-600 uppercase mb-1">Alamat</label>
                    <textarea name="alamat" x-model="editData.alamat" rows="2" required class="w-full px-3.5 py-2 border rounded-lg text-sm outline-none focus:ring-2 focus:ring-[#18a851]"></textarea>
                </div>
                <div class="flex justify-end gap-2 pt-2">
                    <button type="button" @click="openEdit = false" class="px-4 py-2 text-sm text-gray-600 hover:bg-gray-100 rounded-lg">Batal</button>
                    <button type="submit" class="px-5 py-2 text-sm font-bold text-white bg-[#18a851] hover:bg-[#148f44] rounded-lg">Update</button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>