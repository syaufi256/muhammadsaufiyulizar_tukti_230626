<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mahasiswa;
use App\Models\Ukm;
use App\Models\Pendaftaran;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UkmController extends Controller
{
    // =========================================================================
    // SYSTEM AUTENTIKASI (LOGIN / LOGOUT)
    // =========================================================================
    public function showLogin() 
    {
        if (User::count() == 0) {
            User::create([
                'name' => 'Administrator POLIBAN',
                'email' => 'admin@poliban.ac.id',
                'password' => Hash::make('admin123'),
            ]);
        }
        return view('login');
    }

    public function login(Request $request) 
    {
        $credentials = $request->validate([
            'email' => 'required|email', 
            'password' => 'required'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            return redirect()->intended('/');
        }

        return redirect()->back()->with('error', 'Email atau Password Admin salah!');
    }

    public function logout(Request $request) 
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/login');
    }

    // =========================================================================
    // DASHBOARD UTAMA (Mendukung Multi-Filter & Memory Tab - Fixed Tab Redirection)
    // =========================================================================
    public function index(Request $request)
    {
        $search = $request->input('search');
        $ukm_filter = $request->input('ukm_id'); 
        $prodi_filter = $request->input('prodi');
        $sort_filter = $request->input('sort', 'baru');

        // PINTU KEAMANAN TAB UTAMA
        $default_tab = 'anggota';
        
        if (session('session_tab')) {
            $default_tab = session('session_tab');
        } elseif ($errors = session('errors')) {
            if (old('form_type') === 'mahasiswa') {
                $default_tab = 'mahasiswa';
            } elseif (old('form_type') === 'ukm') {
                $default_tab = 'ukm';
            }
        } elseif ($request->has('prodi') || $request->has('sort')) {
            $default_tab = 'mahasiswa';
        } elseif ($ukm_filter) {
            $default_tab = 'anggota';
        }

        // Ambil data Anggota Terdaftar + Filter Search + Filter Klik Unit UKM
        $pendaftarans = Pendaftaran::with(['mahasiswa', 'ukm'])
            ->when($search, function($query) use ($search) {
                return $query->whereHas('mahasiswa', function($q) use ($search) {
                    $q->where('nama', 'like', "%{$search}%")->orWhere('nim', 'like', "%{$search}%");
                })->orWhereHas('ukm', function($q) use ($search) {
                    $q->where('nama_ukm', 'like', "%{$search}%");
                });
            })
            ->when($ukm_filter, function($query) use ($ukm_filter) {
                return $query->where('ukm_id', $ukm_filter);
            })->get();

        // Ambil data Master Mahasiswa + Pencarian + Filter Prodi + Sortir
        $mahasiswas = Mahasiswa::query()
            ->when($search, function($query) use ($search) {
                return $query->where('nama', 'like', "%{$search}%")->orWhere('nim', 'like', "%{$search}%");
            })
            ->when($prodi_filter, function($query) use ($prodi_filter) {
                return $query->where('prodi', $prodi_filter);
            })
            ->orderBy('created_at', $sort_filter === 'baru' ? 'desc' : 'asc')
            ->get();

        // Ambil data Master Lembaga Organisasi UKM + Pencarian
        $ukms = Ukm::withCount('pendaftarans')
            ->when($search, function($query) use ($search) {
                return $query->where('nama_ukm', 'like', "%{$search}%");
            })->get();

        $list_prodi = Mahasiswa::distinct()->pluck('prodi');
        $selected_ukm = $ukm_filter ? Ukm::find($ukm_filter) : null;

        return view('dashboard', compact(
            'pendaftarans', 'mahasiswas', 'ukms', 'search', 
            'selected_ukm', 'list_prodi', 'prodi_filter', 'sort_filter', 'default_tab'
        ));
    }

    // =========================================================================
    // CRUD MASTER DATA MAHASISWA (Locked to 'mahasiswa' tab)
    // =========================================================================
    public function storeMahasiswa(Request $request) 
    {
        $request->merge(['form_type' => 'mahasiswa']);
        $request->flashOnly(['form_type']);

        $request->validate([
            'nim' => 'required|unique:mahasiswas,nim', 
            'nama' => 'required', 
            'prodi' => 'required', 
            'email' => 'required|email|unique:mahasiswas,email',
        ], [
            'nim.unique' => 'Gagal! Mahasiswa dengan NIM ini sudah terdaftar di sistem.',
            'email.unique' => 'Gagal! Email ini sudah digunakan oleh mahasiswa lain.'
        ]);

        $data = $request->all();
        
        if (!isset($data['jalur_pendaftaran']) || empty($data['jalur_pendaftaran'])) {
            $data['jalur_pendaftaran'] = 'Wakil Direktur III';
        }

        Mahasiswa::create($data);
        return redirect()->back()->with([
            'success' => 'Mahasiswa berhasil ditambahkan!', 
            'session_tab' => 'mahasiswa'
        ]);
    }

    public function updateMahasiswa(Request $request, $id) 
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $request->validate([
            'nim' => 'required|unique:mahasiswas,nim,'.$id, 
            'nama' => 'required', 
            'prodi' => 'required', 
            'email' => 'required|email|unique:mahasiswas,email,'.$id,
        ]);

        $data = $request->all();
        if (!isset($data['jalur_pendaftaran']) || empty($data['jalur_pendaftaran'])) {
            $data['jalur_pendaftaran'] = 'Wakil Direktur III';
        }

        $mahasiswa->update($data);
        return redirect()->back()->with([
            'success' => 'Data Mahasiswa berhasil diperbarui!', 
            'session_tab' => 'mahasiswa'
        ]);
    }

    public function destroyMahasiswa($id) 
    {
        Mahasiswa::findOrFail($id)->delete();
        return redirect()->back()->with([
            'success' => 'Data Mahasiswa berhasil dihapus dari sistem!', 
            'session_tab' => 'mahasiswa'
        ]);
    }

    // =========================================================================
    // CRUD MASTER UNIT UKM (Locked to 'ukm' tab)
    // =========================================================================
    public function storeUkm(Request $request) 
    {
        $request->merge(['form_type' => 'ukm']);
        $request->flashOnly(['form_type']);

        $request->validate(['nama_ukm' => 'required']);
        Ukm::create($request->all());
        return redirect()->back()->with([
            'success' => 'Unit Lembaga UKM berhasil didaftarkan!', 
            'session_tab' => 'ukm'
        ]);
    }

    public function updateUkm(Request $request, $id) 
    {
        $ukm = Ukm::findOrFail($id);
        $request->validate(['nama_ukm' => 'required']);
        
        $ukm->update($request->all());
        return redirect()->back()->with([
            'success' => 'Data Unit Organisasi UKM berhasil diperbarui!', 
            'session_tab' => 'ukm'
        ]);
    }

    public function destroyUkm($id) 
    {
        Ukm::findOrFail($id)->delete();
        return redirect()->back()->with([
            'success' => 'Data Unit Kegiatan Mahasiswa berhasil dihapus!', 
            'session_tab' => 'ukm'
        ]);
    }

    // =========================================================================
    // PROSES KEANGGOTAAN / PENDAFTARAN (Locked to 'anggota' tab)
    // =========================================================================
    public function storePendaftaran(Request $request) 
    {
        $request->validate([
            'mahasiswa_id' => 'required', 
            'ukm_id' => 'required', 
            'tanggal_daftar' => 'required|date',
        ]);

        $exists = Pendaftaran::where('mahasiswa_id', $request->mahasiswa_id)->exists();
        if ($exists) {
            return redirect()->back()->with([
                'error' => 'Penolakan Akses! Mahasiswa tersebut sudah terdaftar dan aktif di keanggotaan UKM.', 
                'session_tab' => 'anggota'
            ]);
        }

        Pendaftaran::create([
            'mahasiswa_id'   => $request->mahasiswa_id,
            'ukm_id'         => $request->ukm_id,
            'tanggal_daftar' => $request->tanggal_daftar,
            'disetujui_oleh' => Auth::user()->name ?? 'Ketua atau Sekretaris UKM yang dituju', 
        ]);

        return redirect()->back()->with([
            'success' => 'Anggota baru berhasil didaftarkan ke unit UKM!', 
            'session_tab' => 'anggota'
        ]);
    }

    public function destroyPendaftaran($id) 
    {
        Pendaftaran::findOrFail($id)->delete();
        return redirect()->back()->with([
            'success' => 'Status keanggotaan mahasiswa pada UKM resmi dibatalkan.', 
            'session_tab' => 'anggota'
        ]);
    }

    // =========================================================================
    // CETAK LAPORAN (Mendukung Filter Dinamis)
    // =========================================================================
    public function cetak(Request $request) 
    {
        $ukm_id = $request->input('ukm_id');
        $type = $request->input('type', 'all'); 
        $prodi_filter = $request->input('prodi');
        $sort_filter = $request->input('sort', 'baru');

        if ($type === 'mahasiswa') {
            $data = Mahasiswa::query()
                ->when($prodi_filter, function($query) use ($prodi_filter) {
                    return $query->where('prodi', $prodi_filter);
                })
                ->orderBy('created_at', $sort_filter === 'baru' ? 'desc' : 'asc')
                ->get();
                
            $sub_judul = ($prodi_filter ? "Program Studi: $prodi_filter" : "Semua Program Studi") . " | Urutan: (" . ($sort_filter === 'baru' ? "Pendaftar Terbaru" : "Pendaftar Terlama") . ")";
            return view('cetak_mahasiswa', compact('data', 'sub_judul'));
        } elseif ($type === 'ukm') {
            $data = Ukm::all();
            return view('cetak_ukm', compact('data'));
        } else {
            $data = Pendaftaran::with(['mahasiswa', 'ukm'])
                ->when($ukm_id, function($q) use ($ukm_id) { 
                    return $q->where('ukm_id', $ukm_id); 
                })->get();
                
            $target_ukm = $ukm_id ? Ukm::find($ukm_id)->nama_ukm : 'Semua UKM';
            return view('cetak', compact('data', 'target_ukm'));
        }
    }

    // =========================================================================
    // EXPORT FILE EXCEL RAW (Mendukung Filter Dinamis)
    // =========================================================================
    public function exportExcel(Request $request) 
    {
        $ukm_id = $request->input('ukm_id');
        $type = $request->input('type', 'all');
        $prodi_filter = $request->input('prodi');
        $sort_filter = $request->input('sort', 'baru');

        header("Content-Type: application/vnd.ms-excel");
        header("Pragma: no-cache");
        header("Expires: 0");

        if ($type === 'mahasiswa') {
            header("Content-Disposition: attachment; filename=Laporan_Master_Mahasiswa_Filtered.xls");
            
            $data = Mahasiswa::query()
                ->when($prodi_filter, function($query) use ($prodi_filter) {
                    return $query->where('prodi', $prodi_filter);
                })
                ->orderBy('created_at', $sort_filter === 'baru' ? 'desc' : 'asc')
                ->get();

            echo '<table border="1">';
            echo '<tr><th colspan="6" style="font-size:16px; font-weight:bold; text-align:center;">DATA MASTER MAHASISWA POLIBAN</th></tr>';
            echo '<tr><th colspan="6" style="text-align:center;">Kriteria Filter &rarr; Prodi: '.($prodi_filter ?? 'Semua Prodi').' | Penyortiran: '.($sort_filter == 'baru' ? 'Terbaru' : 'Terlama').'</th></tr>';
            echo '<tr><th>No</th><th>NIM</th><th>Nama Lengkap</th><th>Program Studi</th><th>Email Resmi</th><th>Jalur Validasi (Poin 3)</th></tr>';
            foreach ($data as $i => $r) {
                echo "<tr><td>".($i+1)."</td><td>'".$r->nim."</td><td>".$r->nama."</td><td>".$r->prodi."</td><td>".$r->email."</td><td>".$r->jalur_pendaftaran."</td></tr>";
            }
        } elseif ($type === 'ukm') {
            header("Content-Disposition: attachment; filename=Data_Master_UKM.xls");
            
            echo '<table border="1"><tr><th>No</th><th>Nama UKM</th><th>Deskripsi/Keterangan</th></tr>';
            foreach (Ukm::all() as $i => $r) {
                echo "<tr><td>".($i+1)."</td><td>".$r->nama_ukm."</td><td>".$r->deskripsi."</td></tr>";
            }
        } else {
            header("Content-Disposition: attachment; filename=Laporan_Anggota_UKM.xls");
            
            $data = Pendaftaran::with(['mahasiswa', 'ukm'])
                ->when($ukm_id, function($q) use ($ukm_id) { 
                    return $q->where('ukm_id', $ukm_id); 
                })->get();
                
            echo '<table border="1"><tr><th>No</th><th>NIM</th><th>Nama Mahasiswa</th><th>Prodi</th><th>UKM</th><th>Tanggal Daftar</th><th>Otorisasi Kelola (Poin 4)</th></tr>';
            foreach ($data as $i => $r) {
                echo "<tr><td>".($i+1)."</td><td>'".$r->mahasiswa->nim."</td><td>".$r->mahasiswa->nama."</td><td>".$r->mahasiswa->prodi."</td><td>".$r->ukm->nama_ukm."</td><td>".$r->tanggal_daftar."</td><td>".$r->disetujui_oleh."</td></tr>";
            }
        }
        echo '</table>'; 
        exit;
    }
}