<!DOCTYPE html>
<html lang="en" x-data="{ 
    darkMode: false, 
    activeTab: '{{ $default_tab }}', 
    openMhsModal: false, 
    openUkmModal: false, 
    openDaftarModal: false, 
    editMhsData: null, 
    editUkmData: null 
}" :class="{ 'dark': darkMode }">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Aplikasi Pengelolaan Anggota UKM POLIBAN</title>
    
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = { darkMode: 'class' }
    </script>
    
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-slate-50 text-slate-800 dark:bg-slate-900 dark:text-slate-100 min-h-screen font-sans transition-colors duration-300">

    <header class="sticky top-0 z-40 bg-white/80 dark:bg-slate-900/80 backdrop-blur-md border-b border-slate-200 dark:border-slate-800 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <div class="flex items-center space-x-3">
                <div class="bg-blue-600 text-white p-2 rounded-xl shadow-md shadow-blue-500/30">
                    <i class="fa-solid fa-graduation-cap text-xl"></i>
                </div>
                <div>
                    <h1 class="text-lg font-bold tracking-tight text-slate-900 dark:text-white">UKM POLIBAN</h1>
                    <p class="text-xs text-slate-500 dark:text-slate-400 font-medium">Workspace Master Administrator</p>
                </div>
            </div>
            
            <div class="flex items-center space-x-4">
                <button @click="darkMode = !darkMode" class="p-2 rounded-xl bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:scale-105 transition-transform">
                    <i class="fa-solid" :class="darkMode ? 'fa-sun text-yellow-400' : 'fa-moon'"></i>
                </button>
                
                <div class="h-6 w-[1px] bg-slate-200 dark:bg-slate-700"></div>
                
                <div class="flex items-center space-x-2 bg-slate-100 dark:bg-slate-800 py-1.5 px-3 rounded-xl">
                    <div class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></div>
                    <span class="text-xs font-semibold tracking-wide">Admin Resmi</span>
                </div>
                
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" class="p-2 px-3 rounded-xl bg-rose-50 dark:bg-rose-950/40 hover:bg-rose-500 hover:text-white text-rose-600 dark:text-rose-400 text-xs font-bold flex items-center gap-1.5 transition-all shadow-sm">
                        <i class="fa-solid fa-power-off"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        
        @if(session('success'))
            <div class="mb-6 p-4 bg-emerald-500/10 border border-emerald-500 text-emerald-600 dark:text-emerald-400 rounded-2xl flex items-center shadow-sm">
                <i class="fa-solid fa-circle-check mr-3 text-lg"></i> {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
    <div class="mb-6 p-4 bg-rose-500/10 border border-rose-500 text-rose-600 dark:text-rose-400 rounded-2xl">
        <i class="fa-solid fa-triangle-exclamation mr-2"></i> {{ session('error') }}
    </div>
@endif

@if($errors->any())
    <div class="mb-6 p-4 bg-rose-500/10 border border-rose-500 text-rose-600 dark:text-rose-400 rounded-2xl">
        <div class="font-bold mb-1"><i class="fa-solid fa-ban mr-2"></i> Terjadi Kesalahan Input:</div>
        <ul class="list-disc list-inside text-xs space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

        @if(session('error'))
            <div class="mb-6 p-4 bg-rose-500/10 border border-rose-500 text-rose-600 dark:text-rose-400 rounded-2xl flex items-center shadow-sm">
                <i class="fa-solid fa-circle-exclamation mr-3 text-lg"></i> {{ session('error') }}
            </div>
        @endif

        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
            <button @click="activeTab = 'mahasiswa'" :class="activeTab === 'mahasiswa' ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/30 border-transparent' : 'bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700/50 border-slate-200/60 dark:border-slate-700/50'" class="p-4 rounded-2xl flex flex-col items-center justify-center transition-all duration-200 border">
                <i class="fa-solid fa-users text-2xl mb-2"></i>
                <span class="text-sm font-semibold">Data Mahasiswa</span>
            </button>
            <button @click="activeTab = 'ukm'" :class="activeTab === 'ukm' ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/30 border-transparent' : 'bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700/50 border-slate-200/60 dark:border-slate-700/50'" class="p-4 rounded-2xl flex flex-col items-center justify-center transition-all duration-200 border">
                <i class="fa-solid fa-building-columns text-2xl mb-2"></i>
                <span class="text-sm font-semibold">Data Unit UKM</span>
            </button>
            <button @click="openDaftarModal = true" class="bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700/50 p-4 rounded-2xl flex flex-col items-center justify-center transition-all duration-200 border border-slate-200/60 dark:border-slate-700/50 hover:scale-105">
                <i class="fa-solid fa-user-plus text-2xl mb-2 text-indigo-500"></i>
                <span class="text-sm font-semibold">Pendaftaran Anggota</span>
            </button>
            <button @click="activeTab = 'anggota'" :class="activeTab === 'anggota' ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/30 border-transparent' : 'bg-white dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-700/50 border-slate-200/60 dark:border-slate-700/50'" class="p-4 rounded-2xl flex flex-col items-center justify-center transition-all duration-200 border">
                <i class="fa-solid fa-address-book text-2xl mb-2"></i>
                <span class="text-sm font-semibold">Anggota Terdaftar</span>
            </button>
        </div>

        <div x-show="activeTab === 'anggota'" class="bg-white dark:bg-slate-800 rounded-3xl border border-slate-200 dark:border-slate-700 shadow-xl overflow-hidden">
            <div class="p-6 border-b border-slate-200 dark:border-slate-700 flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                <div>
                    <h3 class="text-xl font-bold tracking-tight">
                        @if($selected_ukm) Anggota Terdaftar di: <span class="text-blue-600 dark:text-blue-400">{{ $selected_ukm->nama_ukm }}</span>
                        @else Rekapitulasi Seluruh Anggota UKM POLIBAN @endif
                    </h3>
                    @if($selected_ukm) 
                        <a href="{{ route('dashboard') }}" class="text-xs text-rose-500 hover:text-rose-600 underline font-semibold flex items-center gap-1 mt-1">
                            <i class="fa-solid fa-arrow-left"></i> Kembali ke Semua Data
                        </a> 
                    @else
                        <p class="text-xs text-slate-500 dark:text-slate-400">Laporan gabungan data keanggotaan aktif mahasiswa.</p>
                    @endif
                </div>
                
                <form action="{{ route('dashboard') }}" method="GET" class="flex items-center gap-2 max-w-md w-full">
                    @if(request('ukm_id'))
                        <input type="hidden" name="ukm_id" value="{{ request('ukm_id') }}">
                    @endif
                    <div class="relative w-full">
                        <i class="fa-solid fa-magnifying-glass absolute left-4 top-3.5 text-slate-400"></i>
                        <input type="text" name="search" value="{{ $search }}" placeholder="Cari NIM, Nama, atau UKM..." class="w-full bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 pl-11 pr-4 py-2.5 rounded-xl text-sm focus:outline-none focus:ring-2 focus:ring-blue-500 text-slate-800 dark:text-slate-100">
                    </div>
                    <button type="submit" class="bg-slate-900 dark:bg-slate-700 hover:bg-slate-800 text-white px-4 py-2.5 rounded-xl text-sm font-semibold shadow-sm">Cari</button>
                </form>

                <div class="flex items-center gap-2">
                    <a href="{{ route('cetak', ['ukm_id' => request('ukm_id')]) }}" target="_blank" class="bg-amber-500 hover:bg-amber-600 text-white px-4 py-2.5 rounded-xl text-sm font-semibold flex items-center shadow-md shadow-amber-500/20">
                        <i class="fa-solid fa-print mr-2"></i> Cetak
                    </a>
                    <a href="{{ route('export', ['ukm_id' => request('ukm_id')]) }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2.5 rounded-xl text-sm font-semibold flex items-center shadow-md shadow-emerald-600/20">
                        <i class="fa-solid fa-file-excel mr-2"></i> Excel
                    </a>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50 dark:bg-slate-900/50 text-slate-400 text-xs font-bold uppercase tracking-wider border-b border-slate-200 dark:border-slate-700">
                            <th class="p-4">No</th>
                            <th class="p-4">NIM</th>
                            <th class="p-4">Nama Lengkap</th>
                            <th class="p-4">Program Studi</th>
                            <th class="p-4">Unit UKM</th>
                            <th class="p-4">Tanggal Gabung</th>
                            <th class="p-4 text-center">Aksi Hapus</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-700 text-sm">
                        @forelse($pendaftarans as $index => $p)
                        <tr class="hover:bg-slate-50/80 dark:hover:bg-slate-700/30 transition-colors">
                            <td class="p-4 font-semibold text-slate-400">{{ $index + 1 }}</td>
                            <td class="p-4 font-mono font-medium">{{ $p->mahasiswa->nim }}</td>
                            <td class="p-4 font-bold">{{ $p->mahasiswa->nama }}</td>
                            <td class="p-4 text-slate-500 dark:text-slate-400">{{ $p->mahasiswa->prodi }}</td>
                            <td class="p-4">
                                <span class="bg-blue-100 dark:bg-blue-900/40 text-blue-700 dark:text-blue-300 font-semibold px-2.5 py-1 rounded-lg text-xs border border-blue-200 dark:border-blue-800">
                                    {{ $p->ukm->nama_ukm }}
                                </span>
                            </td>
                            <td class="p-4 text-slate-500 dark:text-slate-400">{{ \Carbon\Carbon::parse($p->tanggal_daftar)->format('d M Y') }}</td>
                            <td class="p-4 text-center">
                                <form action="{{ route('pendaftaran.delete', $p->id) }}" method="POST" onsubmit="return confirm('Hapus keanggotaan mahasiswa ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-500 hover:bg-rose-500/10 p-2 rounded-xl transition-colors">
                                        <i class="fa-regular fa-trash-can text-base"></i>
                                    </button>
                                </form>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="p-12 text-center text-slate-400 dark:text-slate-500">Tidak ada data anggota ditemukan. Silakan lakukan pendaftaran.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div x-show="activeTab === 'mahasiswa'" style="display: none;">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
                <div>
                    <h3 class="text-xl font-bold">Data Master Mahasiswa</h3>
                    <p class="text-xs text-slate-400">Kelola master data mahasiswa resmi di sini.</p>
                </div>

            
            <input type="hidden" name="active_tab" value="mahasiswa"> 
            <div class="relative">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-3 text-slate-400"></i>
                <input type="text" name="search_mhs" value="{{ request('search_mhs') }}" placeholder="Cari NIM/Nama..." 
                    class="pl-9 pr-4 py-2 bg-white dark:bg-slate-800 border border-slate-200 rounded-xl text-sm focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
            <button type="submit" class="bg-slate-800 text-white px-4 py-2 rounded-xl text-sm font-semibold hover:bg-slate-900">Cari</button>
        </form>
        
                <form action="{{ route('dashboard') }}" method="GET" class="flex flex-wrap items-center gap-2 bg-white dark:bg-slate-800 p-2 rounded-2xl border border-slate-200 dark:border-slate-700 shadow-sm">
                    <div>
                        <select name="prodi" onchange="this.form.submit()" class="bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-xs px-3 py-2 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 text-slate-600 dark:text-slate-300">
                            <option value="">-- Semua Prodi --</option>
                            @foreach($list_prodi as $p)
                                <option value="{{ $p }}" {{ $prodi_filter == $p ? 'selected' : '' }}>{{ $p }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <select name="sort" onchange="this.form.submit()" class="bg-slate-50 dark:bg-slate-900 border border-slate-200 dark:border-slate-700 text-xs px-3 py-2 rounded-xl focus:outline-none focus:ring-2 focus:ring-blue-500 text-slate-600 dark:text-slate-300">
                            <option value="baru" {{ $sort_filter == 'baru' ? 'selected' : '' }}>Pendaftar Baru</option>
                            <option value="lama" {{ $sort_filter == 'lama' ? 'selected' : '' }}>Pendaftar Lama</option>
                        </select>
                    </div>

                    @if($prodi_filter || $sort_filter !== 'baru')
                        <a href="{{ route('dashboard') }}" class="text-xs text-rose-500 hover:underline px-2 font-medium">Clear Filter</a>
                    @endif
                </form>
                
                <div class="flex items-center gap-2">
                    <a href="{{ route('cetak', ['type' => 'mahasiswa', 'prodi' => $prodi_filter, 'sort' => $sort_filter]) }}" target="_blank" class="bg-amber-500 hover:bg-amber-600 text-white px-4 py-2 rounded-xl text-sm font-semibold flex items-center shadow-sm transition-all"><i class="fa-solid fa-print mr-2"></i> Cetak</a>
                    <a href="{{ route('export', ['type' => 'mahasiswa', 'prodi' => $prodi_filter, 'sort' => $sort_filter]) }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-4 py-2 rounded-xl text-sm font-semibold flex items-center shadow-sm transition-all"><i class="fa-solid fa-file-excel mr-2"></i> Excel</a>
                    <button @click="openMhsModal = true; editMhsData = null" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl text-sm font-semibold flex items-center shadow-sm transition-all"><i class="fa-solid fa-plus mr-2"></i>Tambah Mahasiswa</button>
                </div>
            </div>
            
            <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-xl overflow-hidden border border-slate-200 dark:border-slate-700">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 dark:bg-slate-900 text-xs font-bold text-slate-400 uppercase tracking-wider border-b border-slate-200 dark:border-slate-700">
                        <tr>
                            <th class="p-4">NIM</th>
                            <th class="p-4">Nama</th>
                            <th class="p-4">Prodi</th>
                            <th class="p-4">Email</th>
                            <th class="p-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-slate-100 dark:divide-slate-700">
                        @foreach($mahasiswas as $m)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors">
                            <td class="p-4 font-mono font-medium">{{ $m->nim }}</td>
                            <td class="p-4 font-bold">{{ $m->nama }}</td>
                            <td class="p-4 text-slate-500 dark:text-slate-400">{{ $m->prodi }}</td>
                            <td class="p-4 text-slate-500 dark:text-slate-400">{{ $m->email }}</td>
                            <td class="p-4 text-center flex justify-center items-center space-x-3">
                                <button @click="editMhsData = {{ json_encode($m) }}; openMhsModal = true" class="text-amber-500 hover:bg-amber-500/10 p-2 rounded-xl transition-colors"><i class="fa-regular fa-pen-to-square text-base"></i></button>
                                <form action="{{ route('mahasiswa.destroy', $m->id) }}" method="POST" onsubmit="return confirm('Hapus data mahasiswa secara permanen?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-500 hover:bg-rose-500/10 p-2 rounded-xl transition-colors"><i class="fa-regular fa-trash-can text-base"></i></button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div x-show="activeTab === 'ukm'" style="display: none;">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-4">
                <div>
                    <h3 class="text-xl font-bold">Data Master Unit Kegiatan Mahasiswa (UKM)</h3>
                    <p class="text-xs text-slate-400">Klik nama organisasi UKM untuk melihat data mahasiswa terdaftar di dalamnya.</p>
                </div>
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('cetak', ['type' => 'ukm']) }}" target="_blank" class="bg-amber-500 hover:bg-amber-600 text-white px-3 py-2 rounded-xl text-sm font-semibold flex items-center shadow-sm"><i class="fa-solid fa-print mr-1"></i> Cetak</a>
                    <a href="{{ route('export', ['type' => 'ukm']) }}" class="bg-emerald-600 hover:bg-emerald-700 text-white px-3 py-2 rounded-xl text-sm font-semibold flex items-center shadow-sm"><i class="fa-solid fa-file-excel mr-1"></i> Excel</a>
                    <button @click="openUkmModal = true; editUkmData = null" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl text-sm font-semibold flex items-center shadow-md shadow-blue-500/20"><i class="fa-solid fa-plus mr-2"></i>Tambah Lembaga UKM</button>
                </div>
            </div>
            
            <div class="bg-white dark:bg-slate-800 rounded-3xl shadow-xl overflow-hidden border border-slate-200 dark:border-slate-700">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-slate-50 dark:bg-slate-900 text-xs font-bold text-slate-400 uppercase tracking-wider border-b border-slate-200 dark:border-slate-700">
                        <tr>
                            <th class="p-4">Nama Unit Organisasi (Klik untuk Filter)</th>
                            <th class="p-4">Total Anggota</th>
                            <th class="p-4">Deskripsi / Keterangan</th>
                            <th class="p-4 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="text-sm divide-y divide-slate-100 dark:divide-slate-700">
                        @foreach($ukms as $u)
                        <tr class="hover:bg-slate-50 dark:hover:bg-slate-700/50 transition-colors">
                            <td class="p-4">
                                <a href="{{ route('dashboard', ['ukm_id' => $u->id]) }}" @click="activeTab = 'anggota'" class="font-bold text-blue-600 dark:text-blue-400 hover:underline flex items-center group">
                                    <i class="fa-solid fa-folder-open mr-2 text-amber-500 transition-transform group-hover:scale-110"></i> {{ $u->nama_ukm }}
                                </a>
                            </td>
                            <td class="p-4 font-semibold">
                                <span class="bg-slate-100 dark:bg-slate-900 text-slate-700 dark:text-slate-300 px-2.5 py-1 rounded-md border border-slate-200 dark:border-slate-700 text-xs">
                                    {{ $u->pendaftarans_count }} Orang
                                </span>
                            </td>
                            <td class="p-4 text-slate-500 dark:text-slate-400">{{ $u->deskripsi ?? 'Tidak ada deskripsi tambahan' }}</td>
                            <td class="p-4 text-center flex justify-center items-center space-x-3">
                                <button @click="editUkmData = {{ json_encode($u) }}; openUkmModal = true" class="text-amber-500 hover:bg-amber-500/10 p-2 rounded-xl transition-colors"><i class="fa-regular fa-pen-to-square text-base"></i></button>
                                <form action="{{ route('ukm.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Hapus unit organisasi UKM resmi ini?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-rose-500 hover:bg-rose-500/10 p-2 rounded-xl transition-colors"><i class="fa-regular fa-trash-can text-base"></i></button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </main>

    <div x-show="openMhsModal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4" style="display: none;" x-transition>
        <div @click.away="openMhsModal = false" class="bg-white dark:bg-slate-800 w-full max-w-md rounded-3xl p-6 shadow-2xl border border-slate-200 dark:border-slate-700">
            <h4 class="text-lg font-bold mb-4" x-text="editMhsData ? 'Edit Data Master Mahasiswa' : 'Input Data Mahasiswa Baru'"></h4>
            
            <form :action="editMhsData ? `/mahasiswa/update/${editMhsData.id}` : '{{ route('mahasiswa.store') }}'" method="POST" class="space-y-4">
                @csrf
                <template x-if="editMhsData">
                    <input type="hidden" name="_method" value="PUT">
                </template>
                
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">NIM Mahasiswa</label>
                    <input type="text" name="nim" :value="editMhsData ? editMhsData.nim : ''" required class="w-full border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 p-2.5 rounded-xl text-sm text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Nama Lengkap</label>
                    <input type="text" name="nama" :value="editMhsData ? editMhsData.nama : ''" required class="w-full border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 p-2.5 rounded-xl text-sm text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Program Studi</label>
                    <input type="text" name="prodi" :value="editMhsData ? editMhsData.prodi : ''" required class="w-full border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 p-2.5 rounded-xl text-sm text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Email Resmi</label>
                    <input type="email" name="email" :value="editMhsData ? editMhsData.email : ''" required class="w-full border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 p-2.5 rounded-xl text-sm text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
                
                <div class="flex justify-end space-x-2 pt-2">
                    <button type="button" @click="openMhsModal = false" class="px-4 py-2 bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300 font-semibold rounded-xl text-sm hover:bg-slate-200 dark:hover:bg-slate-600 transition-colors">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white font-semibold rounded-xl text-sm shadow-md shadow-blue-500/20 hover:bg-blue-700 transition-colors">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>

    <div x-show="openUkmModal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4" style="display: none;" x-transition>
        <div @click.away="openUkmModal = false" class="bg-white dark:bg-slate-800 w-full max-w-md rounded-3xl p-6 shadow-2xl border border-slate-200 dark:border-slate-700">
            <h4 class="text-lg font-bold mb-4" x-text="editUkmData ? 'Edit Organisasi UKM' : 'Daftarkan Lembaga UKM Baru'"></h4>
            
            <form :action="editUkmData ? `/ukm/update/${editUkmData.id}` : '{{ route('ukm.store') }}'" method="POST" class="space-y-4">
                @csrf
                <template x-if="editUkmData">
                    <input type="hidden" name="_method" value="PUT">
                </template>
                
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Nama Organisasi UKM</label>
                    <input type="text" name="nama_ukm" :value="editUkmData ? editUkmData.nama_ukm : ''" placeholder="Contoh: UKM Olahraga, UKM Seni" required class="w-full border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 p-2.5 rounded-xl text-sm text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Deskripsi Kegiatan</label>
                    <textarea name="deskripsi" rows="3" x-text="editUkmData ? editUkmData.deskripsi : ''" class="w-full border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 p-2.5 rounded-xl text-sm text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-blue-500 focus:outline-none"></textarea>
                </div>
                
                <div class="flex justify-end space-x-2 pt-2">
                    <button type="button" @click="openUkmModal = false" class="px-4 py-2 bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300 font-semibold rounded-xl text-sm hover:bg-slate-200 dark:hover:bg-slate-600 transition-colors">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-blue-600 text-white font-semibold rounded-xl text-sm shadow-md shadow-blue-500/20 hover:bg-blue-700 transition-colors">Simpan Unit</button>
                </div>
            </form>
        </div>
    </div>

    <div x-show="openDaftarModal" class="fixed inset-0 z-50 bg-black/60 backdrop-blur-sm flex items-center justify-center p-4" style="display: none;" x-transition>
        <div @click.away="openDaftarModal = false" class="bg-white dark:bg-slate-800 w-full max-w-md rounded-3xl p-6 shadow-2xl border border-slate-200 dark:border-slate-700">
            <h4 class="text-lg font-bold mb-4">Form Pendaftaran Anggota Baru</h4>
            
            <form action="{{ route('pendaftaran.store') }}" method="POST" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Pilih Mahasiswa Resmi</label>
                    <select name="mahasiswa_id" required class="w-full border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 p-2.5 rounded-xl text-sm text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <option value="">-- Pilih Mahasiswa --</option>
                        @foreach($mahasiswas as $m) 
                            <option value="{{ $m->id }}">{{ $m->nim }} - {{ $m->nama }}</option> 
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Pilih Unit UKM Dituju</label>
                    <select name="ukm_id" required class="w-full border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 p-2.5 rounded-xl text-sm text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                        <option value="">-- Pilih UKM Resmi --</option>
                        @foreach($ukms as $u) 
                            <option value="{{ $u->id }}">{{ $u->nama_ukm }}</option> 
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Tanggal Pendaftaran</label>
                    <input type="date" name="tanggal_daftar" value="{{ date('Y-m-d') }}" required class="w-full border border-slate-200 dark:border-slate-700 bg-slate-50 dark:bg-slate-900 p-2.5 rounded-xl text-sm text-slate-800 dark:text-slate-100 focus:ring-2 focus:ring-blue-500 focus:outline-none">
                </div>
                
                <div class="flex justify-end space-x-2 pt-2">
                    <button type="button" @click="openDaftarModal = false" class="px-4 py-2 bg-slate-100 dark:bg-slate-700 text-slate-700 dark:text-slate-300 font-semibold rounded-xl text-sm hover:bg-slate-200 dark:hover:bg-slate-600 transition-colors">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-indigo-600 text-white font-semibold rounded-xl text-sm shadow-md shadow-indigo-500/20 hover:bg-indigo-700 transition-colors">Proses Masuk Anggota</button>
                </div>
            </form>
        </div>
    </div>

</body>
</html>