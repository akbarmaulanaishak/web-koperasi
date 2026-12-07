<?php

namespace App\Http\Controllers;

use App\Models\Angsuran;
use App\Models\Pinjaman;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PinjamanController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        $user = Auth::user();

        $query = Pinjaman::with(['user', 'angsuran' => function ($q) {
            $q->orderBy('bulan_ke', 'asc');
        }])
        ->withCount(['angsuran as menunggu_verifikasi_count' => function ($q) {
            $q->where('status', 'Menunggu Verifikasi');
        }]);

        if ($user->role === 'admin') {
            $query->orderByDesc('menunggu_verifikasi_count');
        } else {
            $query->where('user_id', $user->id);
        }

        $query->orderByRaw("FIELD(status, 'pending', 'disetujui', 'ditolak')")
              ->latest('id');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('status', 'like', "%{$search}%")
                  ->orWhereHas('user', function ($u) use ($search) {
                      $u->where('nama_lengkap', 'like', "%{$search}%");
                  });
            });
        }

        $pinjaman = $query->get();
        $daftarUser = User::orderBy('nama_lengkap')->get();

        return view('pinjaman.index', compact('pinjaman', 'daftarUser', 'search'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'user_id'         => $user->role === 'admin' ? 'required|exists:users,id' : 'nullable',
            'jumlah_pinjaman' => 'required|numeric|min:100000',
            'tenor'           => 'required|integer|min:1|max:60',
            'tanggal_pinjam'  => 'required|date',
        ]);

        $userId = $user->role === 'admin' ? $request->user_id : $user->id;
        $status = $user->role === 'admin' ? 'disetujui' : 'pending';

        $pinjaman = Pinjaman::create([
            'user_id'         => $userId,
            'jumlah_pinjaman' => $request->jumlah_pinjaman,
            'tenor'           => $request->tenor,
            'tanggal_pinjam'  => $request->tanggal_pinjam,
            'status'          => $status,
        ]);

        if ($status === 'disetujui') {
            $this->generateAngsuran($pinjaman);
        }

        return redirect()->route('pinjaman.index')->with('success', 'Data pinjaman berhasil disimpan!');
    }

    public function approve($id)
    {
        $pinjaman = Pinjaman::findOrFail($id);

        if ($pinjaman->status !== 'disetujui') {
            $pinjaman->update(['status' => 'disetujui']);
            $this->generateAngsuran($pinjaman);
        }

        return redirect()->route('pinjaman.index')->with('success', 'Pinjaman disetujui & jadwal angsuran berhasil dibuat!');
    }

    public function reject($id)
    {
        $pinjaman = Pinjaman::findOrFail($id);
        $pinjaman->update(['status' => 'ditolak']);

        return redirect()->route('pinjaman.index')->with('success', 'Pengajuan pinjaman ditolak.');
    }

    public function bayarAngsuran(Request $request, $pinjamanId)
    {
        $pinjaman = Pinjaman::findOrFail($pinjamanId);
        $user = Auth::user();

        if ($user->role !== 'admin' && $pinjaman->user_id !== $user->id) {
            abort(403, 'Anda tidak berhak membayar angsuran milik anggota lain.');
        }

        $belumBayarList = Angsuran::where('pinjaman_id', $pinjaman->id)
            ->where('status', 'Belum Lunas')
            ->orderBy('bulan_ke', 'asc')
            ->get();

        if ($belumBayarList->isEmpty()) {
            return redirect()->route('pinjaman.index')->with('success', 'Tidak ada angsuran yang perlu dibayar saat ini.');
        }

        $request->validate([
            'jumlah_bulan'   => 'required|integer|min:1|max:' . $belumBayarList->count(),
            'bukti_transfer' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
        ], [
            'bukti_transfer.required' => 'Foto bukti transfer wajib diunggah.',
            'bukti_transfer.image'    => 'File bukti transfer harus berupa gambar (JPG/PNG/WEBP).',
            'bukti_transfer.max'      => 'Ukuran foto maksimal 2MB.',
        ]);

        $pathBukti = $request->file('bukti_transfer')->store('bukti_transfer', 'public');

        $jumlahBulan = (int) $request->jumlah_bulan;
        $angsuranDipilih = $belumBayarList->take($jumlahBulan);

        foreach ($angsuranDipilih as $ang) {
            $ang->update([
                'status'         => 'Menunggu Verifikasi',
                'tanggal_bayar'  => date('Y-m-d'),
                'bukti_transfer' => $pathBukti,
                'is_notified'    => false,
            ]);
        }

        $bulanTeks = $angsuranDipilih->pluck('bulan_ke')->implode(', ');

        return redirect()->route('pinjaman.index')->with('success', "Bukti pembayaran bulan ke-{$bulanTeks} terkirim dan menunggu verifikasi Admin!");
    }

    public function lunasiSatuan($id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Hanya admin yang dapat melunasi angsuran.');
        }

        $angsuran = Angsuran::findOrFail($id);
        $angsuran->update([
            'status'        => 'Lunas',
            'tanggal_bayar' => $angsuran->tanggal_bayar ?? date('Y-m-d'),
            'is_notified'   => false,
        ]);

        return redirect()->route('pinjaman.index')->with('success', 'Angsuran bulan ke-' . $angsuran->bulan_ke . ' berhasil diverifikasi & dilunasi!');
    }

    public function destroy($id)
    {
        $pinjaman = Pinjaman::findOrFail($id);
        Angsuran::where('pinjaman_id', $pinjaman->id)->delete();
        $pinjaman->delete();

        return redirect()->route('pinjaman.index')->with('success', 'Data pinjaman beserta angsurannya berhasil dihapus!');
    }

    private function generateAngsuran(Pinjaman $pinjaman)
    {
        $cicilanPerBulan = round($pinjaman->jumlah_pinjaman / $pinjaman->tenor, 2);

        for ($i = 1; $i <= $pinjaman->tenor; $i++) {
            Angsuran::create([
                'pinjaman_id'   => $pinjaman->id,
                'bulan_ke'      => $i,
                'jumlah_bayar'  => $cicilanPerBulan,
                'status'        => 'Belum Lunas',
                'tanggal_bayar' => null,
                'is_notified'   => true,
            ]);
        }
    }
}