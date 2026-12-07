@if(Auth::check() && Auth::user()->role !== 'admin')
    @php
        $notifSimpanan = \App\Models\Simpanan::where('user_id', Auth::id())
            ->where('status', 'disetujui')
            ->where('is_notified', false)
            ->get();

        $notifAngsuran = \App\Models\Angsuran::with('pinjaman')
            ->whereHas('pinjaman', function ($q) {
                $q->where('user_id', Auth::id());
            })
            ->where('status', 'Lunas')
            ->where('is_notified', false)
            ->orderBy('bulan_ke', 'asc')
            ->get();

        $totalNotif = $notifSimpanan->count() + $notifAngsuran->count();
    @endphp

    <div class="relative" x-data="{ openNotif: false }">
        <!-- Tombol Lonceng -->
        <button type="button" @click="openNotif = !openNotif"
            class="relative w-11 h-11 rounded-full bg-white hover:bg-emerald-50 text-gray-600 hover:text-[#0b6633] flex items-center justify-center shadow-sm border border-gray-100 transition focus:outline-none"
            title="Notifikasi">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V5a2 2 0 10-4 0v.341C7.67 6.165 6 8.388 6 11v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
            </svg>

            @if($totalNotif > 0)
                <span class="absolute -top-1 -right-1 min-w-[20px] h-5 px-1.5 rounded-full bg-red-500 text-white text-[11px] font-extrabold flex items-center justify-center shadow-sm">
                    {{ $totalNotif }}
                </span>
            @endif
        </button>

        <!-- Dropdown Daftar Notifikasi -->
        <div x-show="openNotif" @click.away="openNotif = false" style="display: none;"
             x-transition
             class="absolute right-0 mt-2 w-80 sm:w-96 bg-white rounded-2xl shadow-xl border border-gray-100 z-50 overflow-hidden">
            
            <div class="px-4 py-3 bg-[#0b6633] text-white flex items-center justify-between">
                <span class="text-xs font-bold uppercase tracking-wider">Notifikasi Verifikasi</span>
                @if($totalNotif > 0)
                    <span class="text-[11px] bg-white/20 px-2 py-0.5 rounded-full font-semibold">{{ $totalNotif }} Baru</span>
                @endif
            </div>

            <div class="max-h-72 overflow-y-auto divide-y divide-gray-100">
                @if($totalNotif > 0)
                    @foreach($notifAngsuran as $ang)
                        <div class="p-3.5 hover:bg-emerald-50/40 transition flex items-start gap-3">
                            <span class="w-2 h-2 rounded-full bg-[#18a851] mt-1.5 shrink-0"></span>
                            <p class="text-xs text-gray-700 leading-relaxed">
                                Pembayaran <b>Angsuran Bulan ke-{{ $ang->bulan_ke }}</b> sebesar <b>Rp {{ number_format($ang->jumlah_bayar, 0, ',', '.') }}</b> telah diverifikasi & dinyatakan <b class="text-[#18a851]">Lunas</b>.
                            </p>
                        </div>
                    @endforeach

                    @foreach($notifSimpanan as $simp)
                        <div class="p-3.5 hover:bg-emerald-50/40 transition flex items-start gap-3">
                            <span class="w-2 h-2 rounded-full bg-[#18a851] mt-1.5 shrink-0"></span>
                            <p class="text-xs text-gray-700 leading-relaxed">
                                Pengajuan <b>Simpanan {{ ucfirst($simp->jenis_simpanan) }}</b> sebesar <b>Rp {{ number_format($simp->jumlah, 0, ',', '.') }}</b> telah <b class="text-[#18a851]">Disetujui</b>.
                            </p>
                        </div>
                    @endforeach
                @else
                    <div class="py-8 px-4 text-center">
                        <p class="text-xs font-semibold text-gray-500">Belum ada notifikasi baru</p>
                        <p class="text-[11px] text-gray-400 mt-0.5">Info persetujuan simpanan & cicilan akan muncul di sini.</p>
                    </div>
                @endif
            </div>

            @if($totalNotif > 0)
                <div class="p-2.5 bg-gray-50 border-t border-gray-100 text-center">
                    <form method="POST" action="{{ route('notifikasi.baca') }}">
                        @csrf
                        <button type="submit"
                            class="w-full py-2 px-3 bg-[#18a851] hover:bg-[#148f44] text-white rounded-lg text-xs font-bold transition">
                            ✓ Tandai Semua Sudah Dibaca
                        </button>
                    </form>
                </div>
            @endif
        </div>
    </div>
@endif