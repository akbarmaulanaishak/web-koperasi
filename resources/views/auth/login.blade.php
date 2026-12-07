<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Kopwan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen flex items-center justify-center bg-cover bg-center bg-no-repeat p-4"
      style="background-color: #169c4b; background-image: url('{{ asset('background/loginBG.jpeg') }}');">

    <div class="w-full max-w-[400px] bg-white rounded-2xl shadow-2xl px-8 py-10">
        
        <div class="flex justify-center mb-8">
            <img src="{{ asset('logo/koperasi.png') }}" alt="Logo Koperasi" class="w-24 h-24 object-contain">
        </div>

        @if ($errors->any())
            <div class="mb-4 bg-red-50 border border-red-200 text-red-600 text-xs rounded-lg p-3 text-center">
                Email atau Password yang Anda masukkan salah.
            </div>
        @endif

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-xs font-bold tracking-wider text-gray-800 uppercase mb-2">
                    EMAIL
                </label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus
                    class="w-full bg-[#e0e0e0] text-gray-800 px-5 py-3 rounded-full outline-none focus:ring-2 focus:ring-[#18a851] text-sm transition">
            </div>

            <div>
                <label for="password" class="block text-xs font-bold tracking-wider text-gray-800 uppercase mb-2">
                    PASSWORD
                </label>
                <input id="password" type="password" name="password" required
                    class="w-full bg-[#e0e0e0] text-gray-800 px-5 py-3 rounded-full outline-none focus:ring-2 focus:ring-[#18a851] text-sm transition">
            </div>

            <div class="pt-3">
                <button type="submit"
                    class="w-full bg-[#18a851] hover:bg-[#148f44] text-white font-bold tracking-wider uppercase py-3 rounded-full shadow-md transition duration-200 text-sm">
                    LOGIN
                </button>
            </div>
        </form>

        <div class="mt-6 text-center">
            <a href="{{ route('register') }}" class="text-xs text-gray-500 hover:text-[#18a851] transition">
                Belum punya akun? Daftar Anggota
            </a>
        </div>

    </div>

</body>
</html>