<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'nama_lengkap'  => ['required', 'string', 'max:255'],
            'no_ktp'        => ['required', 'digits:16', 'unique:users,no_ktp'],
            'jenis_kelamin' => ['required', 'in:P,L'],
            'no_hp'         => ['required', 'string', 'max:20'],
            'alamat'        => ['required', 'string', 'max:255'],
            'email'         => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password'      => ['required', 'confirmed', Rules\Password::defaults()],
        ], [
            'nama_lengkap.required'  => 'Nama lengkap wajib diisi.',
            'no_ktp.required'        => 'NIK / No. KTP wajib diisi.',
            'no_ktp.digits'          => 'NIK / No. KTP harus 16 digit angka.',
            'no_ktp.unique'          => 'NIK / No. KTP sudah terdaftar.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'no_hp.required'         => 'No. HP wajib diisi.',
            'alamat.required'        => 'Alamat lengkap wajib diisi.',
        ]);

        $user = User::create([
            'nama_lengkap'  => $request->nama_lengkap,
            'no_ktp'        => $request->no_ktp,
            'jenis_kelamin' => $request->jenis_kelamin,
            'no_hp'         => $request->no_hp,
            'alamat'        => $request->alamat,
            'email'         => $request->email,
            'password'      => Hash::make($request->password),
            'role'          => 'anggota',
        ]);

        event(new Registered($user));

        Auth::login($user);

        return redirect(route('dashboard', absolute: false));
    }
}