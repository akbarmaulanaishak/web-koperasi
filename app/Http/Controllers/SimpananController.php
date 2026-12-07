<?php

namespace App\Http\Controllers;

use App\Models\Simpanan;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SimpananController extends Controller
{
    public function index(Request $request)
    {
        $search = trim($request->input('search', ''));
        $tahun = (int) $request->input('tahun', date('Y'));
        $user = Auth::user();

        $query = Simpanan::with('user')
            ->leftJoin('users', 'simpanan.user_id', '=', 'users.id')
            ->select('simpanan.*')
            ->orderByRaw("FIELD(simpanan.status, 'pending', 'disetujui', 'ditolak')")
            ->orderByDesc('simpanan.tanggal_simpan')
            ->orderByDesc('simpanan.id');

        if ($user->role !== 'admin') {
            $query->where('simpanan.user_id', $user->id);
        }

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('users.nama_lengkap', 'like', "%{$search}%")
                  ->orWhere('simpanan.jenis_simpanan', 'like', "%{$search}%")
                  ->orWhere('simpanan.status', 'like', "%{$search}%");
            });
        }

        $simpanan = $query->get();

        // Daftar tahun untuk filter rekap bulanan Anggota
        $daftarTahun = Simpanan::selectRaw('YEAR(tanggal_simpan) as tahun')
            ->pluck('tahun')
            ->push((int) date('Y'))
            ->unique()
            ->sortDesc()
            ->values();

        // Susun Rekap Bulanan (Januari - Desember) khusus untuk Anggota (hanya status disetujui)
        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $rekapBulanan = [];
        $totalPokok = 0;
        $totalWajib = 0;
        $totalSukarela = 0;
        $totalKeseluruhan = 0;

        if ($user->role !== 'admin') {
            $dataTahunIni = Simpanan::where('user_id', $user->id)
                ->where('status', 'disetujui')
                ->whereYear('tanggal_simpan', $tahun)
                ->get();

            foreach ($namaBulan as $num => $bulanNama) {
                $itemBulan = $dataTahunIni->filter(function ($item) use ($num) {
                    return (int) date('n', strtotime($item->tanggal_simpan)) === $num;
                });

                $pokok = (float) $itemBulan->where('jenis_simpanan', 'pokok')->sum('jumlah');
                $wajib = (float) $itemBulan->where('jenis_simpanan', 'wajib')->sum('jumlah');
                $sukarela = (float) $itemBulan->where('jenis_simpanan', 'sukarela')->sum('jumlah');
                $jumlah = $pokok + $wajib + $sukarela;

                $rekapBulanan[] = [
                    'no'       => $num,
                    'bulan'    => $bulanNama,
                    'pokok'    => $pokok,
                    'wajib'    => $wajib,
                    'sukarela' => $sukarela,
                    'jumlah'   => $jumlah,
                ];

                $totalPokok += $pokok;
                $totalWajib += $wajib;
                $totalSukarela += $sukarela;
                $totalKeseluruhan += $jumlah;
            }
        }

        // Rekap saldo total sepanjang waktu untuk modal biru Admin
        $rekapSaldo = Simpanan::where('status', 'disetujui')
            ->selectRaw("
                user_id,
                SUM(CASE WHEN jenis_simpanan = 'pokok' THEN jumlah ELSE 0 END) as pokok,
                SUM(CASE WHEN jenis_simpanan = 'wajib' THEN jumlah ELSE 0 END) as wajib,
                SUM(CASE WHEN jenis_simpanan = 'sukarela' THEN jumlah ELSE 0 END) as sukarela,
                SUM(jumlah) as total
            ")
            ->groupBy('user_id')
            ->get()
            ->keyBy('user_id');

        $daftarUser = User::orderBy('nama_lengkap')->get();

        return view('simpanan.index', compact(
            'simpanan',
            'daftarUser',
            'rekapSaldo',
            'search',
            'tahun',
            'daftarTahun',
            'rekapBulanan',
            'totalPokok',
            'totalWajib',
            'totalSukarela',
            'totalKeseluruhan'
        ));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $request->validate([
                'user_id'        => 'required|exists:users,id',
                'jenis_simpanan' => 'required|in:pokok,wajib,sukarela',
                'jumlah'         => 'required|numeric|min:1000',
                'tanggal_simpan' => 'required|date',
            ]);

            Simpanan::create([
                'user_id'        => $request->user_id,
                'jenis_simpanan' => $request->jenis_simpanan,
                'jumlah'         => $request->jumlah,
                'tanggal_simpan' => $request->tanggal_simpan,
                'status'         => 'disetujui',
                'is_notified'    => false,
            ]);

            return redirect()->route('simpanan.index')->with('success', 'Transaksi simpanan berhasil ditambahkan!');
        }

        $request->validate([
            'nominal_pokok'    => 'nullable|numeric|min:0',
            'nominal_sukarela' => 'nullable|numeric|min:0',
            'tanggal_simpan'   => 'required|date',
            'bukti_transfer'   => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'bukti_transfer.required' => 'Foto bukti transfer wajib diunggah.',
            'bukti_transfer.image'    => 'File bukti transfer harus berupa gambar (JPG/PNG/WEBP).',
            'bukti_transfer.max'      => 'Ukuran foto maksimal 2MB.',
        ]);

        $pokok = (float) ($request->nominal_pokok ?? 0);
        $sukarela = (float) ($request->nominal_sukarela ?? 0);

        if ($pokok <= 0 && $sukarela <= 0) {
            return back()->withErrors(['nominal' => 'Isi minimal salah satu nominal Simpanan Pokok atau Simpanan Sukarela.'])->withInput();
        }

        $pathBukti = $request->file('bukti_transfer')->store('bukti_simpanan', 'public');

        if ($pokok > 0) {
            Simpanan::create([
                'user_id'        => $user->id,
                'jenis_simpanan' => 'pokok',
                'jumlah'         => $pokok,
                'tanggal_simpan' => $request->tanggal_simpan,
                'status'         => 'pending',
                'bukti_transfer' => $pathBukti,
                'is_notified'    => false,
            ]);
        }

        if ($sukarela > 0) {
            Simpanan::create([
                'user_id'        => $user->id,
                'jenis_simpanan' => 'sukarela',
                'jumlah'         => $sukarela,
                'tanggal_simpan' => $request->tanggal_simpan,
                'status'         => 'pending',
                'bukti_transfer' => $pathBukti,
                'is_notified'    => false,
            ]);
        }

        return redirect()->route('simpanan.index')->with('success', 'Pengajuan simpanan berhasil dikirim dan menunggu verifikasi Admin!');
    }

    public function approve($id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $simpanan = Simpanan::findOrFail($id);
        $simpanan->update([
            'status'      => 'disetujui',
            'is_notified' => false,
        ]);

        return redirect()->route('simpanan.index')->with('success', 'Pengajuan simpanan berhasil disetujui!');
    }

    public function reject($id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403);
        }

        $simpanan = Simpanan::findOrFail($id);
        $simpanan->update(['status' => 'ditolak']);

        return redirect()->route('simpanan.index')->with('success', 'Pengajuan simpanan ditolak.');
    }

    public function destroy($id)
    {
        $simpanan = Simpanan::findOrFail($id);
        $simpanan->delete();

        return redirect()->route('simpanan.index')->with('success', 'Data simpanan berhasil dihapus!');
    }
}