<?php

namespace App\Http\Controllers;

use App\Models\Angsuran;
use App\Models\Pinjaman;
use App\Models\Simpanan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $tahun = (int) $request->input('tahun', date('Y'));

        // Daftar tahun untuk filter grafik Admin
        $daftarTahun = Simpanan::selectRaw('YEAR(tanggal_simpan) as tahun')
            ->union(Pinjaman::selectRaw('YEAR(tanggal_pinjam) as tahun'))
            ->pluck('tahun')
            ->push((int) date('Y'))
            ->unique()
            ->sortDesc()
            ->values();

        if ($user->role === 'admin') {
            $totalAnggota = User::where('role', 'anggota')->count();
            $totalSimpanan = Simpanan::where('status', 'disetujui')->sum('jumlah');
            $totalPinjaman = Pinjaman::where('status', 'disetujui')->sum('jumlah_pinjaman');

            // Data Grafik Simpanan & Pinjaman per Bulan (Jan - Des)
            $grafikSimpanan = [];
            $grafikPinjaman = [];

            for ($bulan = 1; $bulan <= 12; $bulan++) {
                $grafikSimpanan[] = (float) Simpanan::where('status', 'disetujui')
                    ->whereYear('tanggal_simpan', $tahun)
                    ->whereMonth('tanggal_simpan', $bulan)
                    ->sum('jumlah');

                $grafikPinjaman[] = (float) Pinjaman::where('status', 'disetujui')
                    ->whereYear('tanggal_pinjam', $tahun)
                    ->whereMonth('tanggal_pinjam', $bulan)
                    ->sum('jumlah_pinjaman');
            }

            return view('dashboard', compact(
                'totalAnggota',
                'totalSimpanan',
                'totalPinjaman',
                'tahun',
                'daftarTahun',
                'grafikSimpanan',
                'grafikPinjaman'
            ));
        }

        // ==================== DATA KHUSUS ANGGOTA ====================
        $simpananPokok = Simpanan::where('user_id', $user->id)
            ->where('status', 'disetujui')
            ->where('jenis_simpanan', 'pokok')
            ->sum('jumlah');

        $simpananWajib = Simpanan::where('user_id', $user->id)
            ->where('status', 'disetujui')
            ->where('jenis_simpanan', 'wajib')
            ->sum('jumlah');

        $simpananSukarela = Simpanan::where('user_id', $user->id)
            ->where('status', 'disetujui')
            ->where('jenis_simpanan', 'sukarela')
            ->sum('jumlah');

        $totalSimpanan = $simpananPokok + $simpananWajib + $simpananSukarela;

        // Grafik Riwayat Setoran Simpanan Pribadi per Bulan (Jan - Des)
        $grafikSimpananPribadi = [];
        for ($bulan = 1; $bulan <= 12; $bulan++) {
            $grafikSimpananPribadi[] = (float) Simpanan::where('user_id', $user->id)
                ->where('status', 'disetujui')
                ->whereYear('tanggal_simpan', $tahun)
                ->whereMonth('tanggal_simpan', $bulan)
                ->sum('jumlah');
        }

        // Pinjaman Aktif / Pending Terbaru Milik Anggota
        $pinjamanAktif = Pinjaman::with(['angsuran' => function ($q) {
            $q->orderBy('bulan_ke', 'asc');
        }])
        ->where('user_id', $user->id)
        ->whereIn('status', ['disetujui', 'pending'])
        ->orderByRaw("FIELD(status, 'disetujui', 'pending')")
        ->latest('id')
        ->first();

        $angsuranLunas = 0;
        $sisaAngsuran = 0;
        $cicilanPerBulan = 0;

        if ($pinjamanAktif && $pinjamanAktif->status === 'disetujui') {
            $angsuranLunas = $pinjamanAktif->angsuran->where('status', 'Lunas')->count();
            $sisaAngsuran = $pinjamanAktif->angsuran->where('status', '!=', 'Lunas')->count();
            $cicilanPerBulan = $pinjamanAktif->angsuran->first()->jumlah_bayar
                ?? round($pinjamanAktif->jumlah_pinjaman / max($pinjamanAktif->tenor, 1), 2);
        }

        return view('dashboard', compact(
            'tahun',
            'totalSimpanan',
            'simpananPokok',
            'simpananWajib',
            'simpananSukarela',
            'grafikSimpananPribadi',
            'pinjamanAktif',
            'angsuranLunas',
            'sisaAngsuran',
            'cicilanPerBulan'
        ));
    }

    public function bacaNotifikasi()
    {
        $userId = Auth::id();

        Simpanan::where('user_id', $userId)
            ->where('status', 'disetujui')
            ->where('is_notified', false)
            ->update(['is_notified' => true]);

        Angsuran::whereHas('pinjaman', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            })
            ->where('status', 'Lunas')
            ->where('is_notified', false)
            ->update(['is_notified' => true]);

        return back();
    }
}