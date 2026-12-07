<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AnggotaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $anggota = User::where('role', 'anggota')
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_lengkap', 'like', "%{$search}%")
                      ->orWhere('no_ktp', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%")
                      ->orWhere('no_hp', 'like', "%{$search}%");
                });
            })
            ->latest('id')
            ->get();

        return view('anggota.index', compact('anggota', 'search'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_lengkap'  => 'required|string|max:255',
            'no_ktp'        => 'required|digits:16|unique:users,no_ktp',
            'jenis_kelamin' => 'required|in:L,P',
            'no_hp'         => 'required|string|max:20',
            'alamat'        => 'required|string',
            'email'         => 'required|email|unique:users,email',
            'password'      => 'required|min:6',
        ], [
            'no_ktp.required' => 'NIK / No. KTP wajib diisi.',
            'no_ktp.digits'   => 'NIK / No. KTP harus terdiri dari 16 digit angka.',
            'no_ktp.unique'   => 'NIK / No. KTP ini sudah terdaftar.',
        ]);

        User::create([
            'nama_lengkap'  => $request->nama_lengkap,
            'no_ktp'        => $request->no_ktp,
            'jenis_kelamin' => $request->jenis_kelamin,
            'no_hp'         => $request->no_hp,
            'alamat'        => $request->alamat,
            'email'         => $request->email,
            'password'      => Hash::make($request->password),
            'role'          => 'anggota',
        ]);

        return redirect()->route('anggota.index')->with('success', 'Data anggota berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'nama_lengkap'  => 'required|string|max:255',
            'no_ktp'        => 'required|digits:16|unique:users,no_ktp,' . $user->id,
            'jenis_kelamin' => 'required|in:L,P',
            'no_hp'         => 'required|string|max:20',
            'alamat'        => 'required|string',
            'email'         => 'required|email|unique:users,email,' . $user->id,
        ], [
            'no_ktp.required' => 'NIK / No. KTP wajib diisi.',
            'no_ktp.digits'   => 'NIK / No. KTP harus terdiri dari 16 digit angka.',
            'no_ktp.unique'   => 'NIK / No. KTP ini sudah terdaftar pada anggota lain.',
        ]);

        $data = [
            'nama_lengkap'  => $request->nama_lengkap,
            'no_ktp'        => $request->no_ktp,
            'jenis_kelamin' => $request->jenis_kelamin,
            'no_hp'         => $request->no_hp,
            'alamat'        => $request->alamat,
            'email'         => $request->email,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('anggota.index')->with('success', 'Data anggota berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $user = User::findOrFail($id);
        $user->delete();

        return redirect()->route('anggota.index')->with('success', 'Data anggota berhasil dihapus!');
    }
}