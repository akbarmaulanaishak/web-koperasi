<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Akun Baru - Kopwan Sekar Wangi</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body class="min-h-screen bg-[#f4f7f6] font-sans antialiased text-gray-800 flex flex-col lg:flex-row"
      x-data="{ showPass: false, showConfirm: false }">

    <!-- PANEL KIRI: HIJAU TUA (#0b6633) SESUAI MOCKUP -->
    <div class="hidden lg:flex lg:w-1/2 bg-[#0b6633] text-white flex-col items-center justify-center p-12 relative overflow-hidden">
        <!-- Ornamen Lingkaran Latar -->
        <div class="absolute -top-24 -left-24 w-80 h-80 rounded-full bg-white/5 pointer-events-none"></div>
        <div class="absolute -bottom-28 -right-24 w-96 h-96 rounded-full bg-emerald-400/10 pointer-events-none"></div>

        <div class="relative z-10 max-w-md w-full flex flex-col items-center text-center">
            <!-- Logo Koperasi Bulat di Tengah Atas -->
            <div class="mb-6">
                <img src="{{ asset('logo/koperasi.png') }}" alt="Logo Kopwan Sekar Wangi"
                     class="w-24 h-24 rounded-full bg-white p-2 object-contain shadow-lg mx-auto">
            </div>

            <!-- Judul Sambutan -->
            <h1 class="text-3xl xl:text-4xl font-extrabold leading-tight tracking-tight mb-8">
                Bergabung Bersama<br>Kopwan Sekar Wangi
            </h1>

            <!-- 3 Poin Keunggulan -->
            <ul class="space-y-4 text-left text-base font-medium text-white/95 w-full max-w-sm mx-auto">
                <li class="flex items-center gap-3.5">
                    <svg class="w-5 h-5 text-[#4ade80] shrink-0" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>Akses Simpanan & Pinjaman Aman</span>
                </li>
                <li class="flex items-center gap-3.5">
                    <svg class="w-5 h-5 text-[#4ade80] shrink-0" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>Layanan Mandiri & Transparan</span>
                </li>
                <li class="flex items-center gap-3.5">
                    <svg class="w-5 h-5 text-[#4ade80] shrink-0" fill="none" stroke="currentColor" stroke-width="3" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                    </svg>
                    <span>Tumbuh & Sejahtera Bersama Anggota</span>
                </li>
            </ul>
        </div>
    </div>

    <!-- PANEL KANAN: KARTU FORM REGISTRASI -->
    <div class="w-full lg:w-1/2 flex items-center justify-center p-6 sm:p-10 bg-white lg:bg-[#f8faf9] overflow-y-auto">
        <div class="w-full max-w-xl bg-white rounded-3xl shadow-[0_10px_40px_rgba(0,0,0,0.06)] border border-gray-100 p-7 sm:p-10">
            
            <!-- Logo versi Mobile -->
            <div class="flex lg:hidden flex-col items-center mb-5">
                <img src="{{ asset('logo/koperasi.png') }}" alt="Logo" class="w-16 h-16 rounded-full bg-emerald-50 p-1.5 object-contain shadow-sm mb-2">
                <span class="font-extrabold text-sm text-[#0b6633] tracking-wide uppercase">KOPWAN SEKAR WANGI</span>
            </div>

            <!-- Header Kartu Form -->
            <div class="text-center mb-7">
                <h2 class="text-2xl sm:text-3xl font-extrabold text-[#0b6633]">Daftar Akun Baru</h2>
                <p class="text-xs sm:text-sm text-gray-500 mt-1.5">Silakan lengkapi data diri Anda untuk bergabung</p>
            </div>

            <!-- Pesan Error Validasi -->
            @if($errors->any())
                <div class="mb-5 bg-red-50 border border-red-200 text-red-600 px-4 py-3 rounded-xl text-xs sm:text-sm">
                    <ul class="list-disc pl-5 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- 1. Nama Lengkap -->
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Nama Lengkap</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                </svg>
                            </span>
                            <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" placeholder="Nama Lengkap" required
                                class="w-full pl-10 pr-3.5 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#18a851] focus:border-[#18a851] outline-none transition">
                        </div>
                    </div>

                    <!-- 2. NIK / No. KTP -->
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">NIK / No. KTP</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2" />
                                </svg>
                            </span>
                            <input type="text" name="no_ktp" value="{{ old('no_ktp') }}" maxlength="16" inputmode="numeric"
                                oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                placeholder="NIK / No. KTP (16 digit)" required
                                class="w-full pl-10 pr-3.5 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#18a851] focus:border-[#18a851] outline-none transition">
                        </div>
                    </div>

                    <!-- 3. No. HP -->
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">No. HP</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z" />
                                </svg>
                            </span>
                            <input type="tel" name="no_hp" value="{{ old('no_hp') }}"
                                oninput="this.value = this.value.replace(/[^0-9+]/g, '')"
                                placeholder="No. HP" required
                                class="w-full pl-10 pr-3.5 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#18a851] focus:border-[#18a851] outline-none transition">
                        </div>
                    </div>

                    <!-- 4. Alamat Lengkap -->
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Alamat Lengkap</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                            </span>
                            <input type="text" name="alamat" value="{{ old('alamat') }}" placeholder="Alamat Lengkap" required
                                class="w-full pl-10 pr-3.5 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#18a851] focus:border-[#18a851] outline-none transition">
                        </div>
                    </div>

                    <!-- 5. Jenis Kelamin -->
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Jenis Kelamin</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197" />
                                </svg>
                            </span>
                            <select name="jenis_kelamin" required
                                class="w-full pl-10 pr-3.5 py-2.5 text-sm border border-gray-200 rounded-xl bg-white focus:ring-2 focus:ring-[#18a851] focus:border-[#18a851] outline-none transition">
                                <option value="P" {{ old('jenis_kelamin', 'P') === 'P' ? 'selected' : '' }}>Perempuan (P)</option>
                                <option value="L" {{ old('jenis_kelamin') === 'L' ? 'selected' : '' }}>Laki-laki (L)</option>
                            </select>
                        </div>
                    </div>

                    <!-- 6. Email -->
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Email</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                            </span>
                            <input type="email" name="email" value="{{ old('email') }}" placeholder="Email" required
                                class="w-full pl-10 pr-3.5 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#18a851] focus:border-[#18a851] outline-none transition">
                        </div>
                    </div>

                    <!-- 7. Password -->
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Password</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </span>
                            <input :type="showPass ? 'text' : 'password'" name="password" placeholder="Password" required
                                class="w-full pl-10 pr-10 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#18a851] focus:border-[#18a851] outline-none transition">
                            <button type="button" @click="showPass = !showPass"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                                <svg x-show="!showPass" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg x-show="showPass" style="display: none;" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- 8. Konfirmasi Password -->
                    <div>
                        <label class="block text-xs font-bold text-gray-700 mb-1.5">Konfirmasi Password</label>
                        <div class="relative">
                            <span class="absolute inset-y-0 left-0 pl-3.5 flex items-center text-gray-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                                </svg>
                            </span>
                            <input :type="showConfirm ? 'text' : 'password'" name="password_confirmation" placeholder="Konfirmasi Password" required
                                class="w-full pl-10 pr-10 py-2.5 text-sm border border-gray-200 rounded-xl focus:ring-2 focus:ring-[#18a851] focus:border-[#18a851] outline-none transition">
                            <button type="button" @click="showConfirm = !showConfirm"
                                class="absolute inset-y-0 right-0 pr-3 flex items-center text-gray-400 hover:text-gray-600">
                                <svg x-show="!showConfirm" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                </svg>
                                <svg x-show="showConfirm" style="display: none;" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Tombol Hijau Full-Width -->
                <div class="pt-3">
                    <button type="submit"
                        class="w-full py-3 bg-[#18a851] hover:bg-[#148f44] text-white font-extrabold text-sm tracking-wider uppercase rounded-full shadow-md hover:shadow-lg transition">
                        DAFTAR SEKARANG
                    </button>
                </div>

                <!-- Tautan ke Halaman Login -->
                <p class="text-center text-xs sm:text-sm text-gray-500 pt-2">
                    Sudah punya akun?
                    <a href="{{ route('login') }}" class="font-bold text-[#18a851] hover:underline">
                        Masuk di sini
                    </a>
                </p>
            </form>

        </div>
    </div>

</body>
</html>