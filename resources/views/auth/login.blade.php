<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Portal - SiteProgress Enterprise</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-[#0b0f19] text-slate-100 min-h-screen flex items-center justify-center p-4 font-sans">

    <div class="max-w-md w-full bg-[#121827] border border-slate-800 rounded-2xl p-8 shadow-2xl space-y-6">
        <div class="text-center space-y-2">
            <div class="inline-flex items-center justify-center w-12 h-12 rounded-xl bg-blue-600 text-white font-extrabold text-xl shadow-lg shadow-blue-600/30">
                SP
            </div>
            <h1 class="text-2xl font-bold text-white tracking-tight">SiteProgress Login</h1>
            <p class="text-xs text-slate-400">PT Tiga Cipta Selaras — Role-Based Access Control</p>
        </div>

        @if($errors->any())
            <div class="p-3 rounded-xl bg-rose-950/90 border border-rose-700 text-rose-300 text-xs">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.post') }}" method="POST" class="space-y-4 text-xs">
            @csrf
            <div>
                <label class="text-slate-300 font-semibold block mb-1">Email Akun</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required placeholder="nama@tigaciptaselaras.co.id" class="w-full bg-slate-900 border border-slate-700 rounded-xl p-3 text-white">
            </div>

            <div>
                <label class="text-slate-300 font-semibold block mb-1">Password</label>
                <input type="password" id="password" name="password" required placeholder="••••••••" class="w-full bg-slate-900 border border-slate-700 rounded-xl p-3 text-white">
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-500 text-white font-bold py-3 px-4 rounded-xl shadow-lg shadow-blue-600/30 transition-all text-sm">
                Masuk ke Sistem &rarr;
            </button>
        </form>

        <div class="pt-4 border-t border-slate-800 space-y-2">
            <p class="text-[11px] text-slate-400 font-semibold uppercase tracking-wider">Isi Cepat Akun Demo (Password: password):</p>
            <div class="grid grid-cols-3 gap-2 text-[11px]">
                <button type="button" onclick="fillLogin('direktur@tigaciptaselaras.co.id')" class="p-2 rounded-lg bg-purple-950/60 border border-purple-800/70 text-purple-300 hover:bg-purple-900 transition-all font-semibold">
                    🏢 Owner TCS
                </button>
                <button type="button" onclick="fillLogin('klien@jababeka.co.id')" class="p-2 rounded-lg bg-blue-950/60 border border-blue-800/70 text-blue-300 hover:bg-blue-900 transition-all font-semibold">
                    👤 Klien
                </button>
                <button type="button" onclick="fillLogin('pic@tigaciptaselaras.co.id')" class="p-2 rounded-lg bg-amber-950/60 border border-amber-800/70 text-amber-300 hover:bg-amber-900 transition-all font-semibold">
                    👷‍♂️ PIC
                </button>
            </div>
        </div>
    </div>

    <script>
        function fillLogin(email) {
            document.getElementById('email').value = email;
            document.getElementById('password').value = 'password';
        }
    </script>
</body>
</html>