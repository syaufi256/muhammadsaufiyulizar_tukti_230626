<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Administrator - UKM POLIBAN</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gradient-to-tr from-slate-900 via-indigo-950 to-slate-950 min-h-screen flex items-center justify-center p-4">

    <div class="w-full max-w-md bg-white/10 backdrop-blur-md border border-white/10 p-8 rounded-3xl shadow-2xl text-white">
        <div class="text-center mb-8">
            <div class="bg-blue-600 w-14 h-14 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg shadow-blue-500/30">
                <i class="fa-solid fa-shield-halved text-2xl text-white"></i>
            </div>
            <h2 class="text-2xl font-bold tracking-tight">Sistem Validasi Satu Pintu</h2>
            <p class="text-xs text-slate-400 mt-1">Gunakan Akun Tunggal Administrator Resmi</p>
        </div>

        @if(session('error'))
            <div class="mb-4 p-3.5 bg-rose-500/20 border border-rose-500/50 text-rose-300 rounded-xl text-sm flex items-center">
                <i class="fa-solid fa-circle-exclamation mr-2.5"></i> {{ session('error') }}
            </div>
        @endif

        <form action="{{ route('login.auth') }}" method="POST" class="space-y-5">
            @csrf
            <div>
                <label class="block text-xs font-semibold tracking-wider uppercase text-slate-400 mb-2">Email Admin</label>
                <div class="relative">
                    <i class="fa-regular fa-envelope absolute left-4 top-3.5 text-slate-400"></i>
                    <input type="email" name="email" value="admin@poliban.ac.id" placeholder="admin@poliban.ac.id" required 
                           class="w-full bg-white/5 border border-white/10 pl-11 pr-4 py-3 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold tracking-wider uppercase text-slate-400 mb-2">Password Akun</label>
                <div class="relative">
                    <i class="fa-solid fa-lock absolute left-4 top-3.5 text-slate-400"></i>
                    <input type="password" name="password" placeholder="••••••••" required 
                           class="w-full bg-white/5 border border-white/10 pl-11 pr-4 py-3 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                </div>
                <p class="text-[11px] text-slate-400 mt-2 italic">*Petunjuk ujian: Password default adalah <span class="text-amber-400 font-mono">admin123</span></p>
            </div>

            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-3 rounded-xl font-bold text-sm tracking-wide shadow-lg shadow-blue-600/20 transition-all active:scale-[0.98]">
                Masuk ke Workspace <i class="fa-solid fa-arrow-right ml-2"></i>
            </button>
        </form>
    </div>

</body>
</html>