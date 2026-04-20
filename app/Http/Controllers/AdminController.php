<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use App\Models\User;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Pinjam;
use App\Models\UnbanRequest;
use App\Models\Notification;
use Illuminate\Support\Facades\Hash;

use Illuminate\Support\Facades\Auth;

class AdminController extends Controller
{
    public function index(){

        if(Auth::id()){
            $role = Auth::user()->role;
            if($role == 'admin'){
                $user = User::count();
                $buku = Buku::count();
                $pinjam = Pinjam::where('status', 'disetujui')->count();
                $pengembalian = Pinjam::where('status', 'dikembalikan')->count();
                return view('admin.index', compact('user','buku','pinjam','pengembalian'));
            }
            else if($role == 'user'){
                 $data= Buku::all();
                return view('home.index', compact('data'));
            }
        }

        else {
            return redirect()->back();
        }
    }

    public function pengguna()
    {
       $user = User::where('role', 'user')
        ->withCount([
            'pinjams as pinjaman_aktif' => function ($q) {
                $q->whereIn('status', ['dipinjam', 'disetujui']);
            }
        ])
        ->get();

    return view('admin.pengguna.pengguna', compact('user'));
    }

    public function tambah_user()
    {
        return view('admin.pengguna.tambah');
    }

    public function simpan_user(Request $request)
    {
        $request->validate([
            'name'      => 'required',
            'email'     => 'required|email|unique:users',
            'password'  => 'required|min:6',
            'role'      => 'required'
        ]);

        User::create([
            'name'      => $request->name,
            'email'     => $request->email,
            'nomor_hp'  => $request->nomor_hp,
            'nik'       => $request->nik,
            'alamat'    => $request->alamat,
            'role'      => $request->role,
            'password'  => Hash::make($request->password),
        ]);

        return redirect()->route('pengguna')
            ->with('message', 'Pengguna berhasil ditambahkan');
    }

    public function edit_user($id)
    {
        $user = User::findOrFail($id);
        return view('admin.pengguna.edit', compact('user'));
    }

    public function update_user(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $request->validate([
            'name'  => 'required',
            'email' => 'required|email|unique:users,email,' . $user->id,

        ]);

        $user->update([
            'name'      => $request->name,
            'email'     => $request->email,
            'nomor_hp'  => $request->nomor_hp,
            'nik'       => $request->nik,
            'alamat'    => $request->alamat,

        ]);

        return redirect()->route('pengguna')
            ->with('message', 'Data pengguna berhasil diperbarui');
    }
    public function edit_password_user($id)
    {
        $user = User::findOrFail($id);
        return view('admin.pengguna.password', compact('user'));
    }

    public function update_password_user(Request $request, $id)
    {
        $request->validate([
    'password' => 'nullable|min:8|confirmed'
], [
    'password.confirmed' => 'Konfirmasi password tidak cocok',
    'password.min' => 'Password minimal 8 karakter'
]);


        $user = User::findOrFail($id);

        if ($request->filled('password')) {
            $user->update([
                'password' => Hash::make($request->password)
            ]);
        }

        return redirect()->route('pengguna')
            ->with('message', 'Data password pengguna berhasil diperbarui');
    }


    public function hapus_user($id)
    {
        if (Auth::id() == $id) {
            return redirect()->back()
                ->with('message', 'Tidak bisa menghapus akun sendiri');
        }

        $user = User::findOrFail($id);

        $masihPinjam = $user->pinjams()
            ->whereIn('status', ['dipinjam', 'disetujui'])
            ->exists();

        if ($masihPinjam) {
            return redirect()->back()
                ->with('message', 'User masih memiliki pinjaman aktif, tidak bisa dihapus');
        }

        $user->delete();

        return redirect()->back()
            ->with('message', 'Pengguna berhasil dihapus');
    }

    public function pengguna_terhapus()
    {
        $user = User::onlyTrashed()->get();
        return view('admin.pengguna.terhapus', compact('user'));
    }

    public function restore_user($id)
    {
        $user = User::onlyTrashed()->findOrFail($id);
        $user->restore();

        return redirect()->back()
            ->with('message', 'Pengguna berhasil dipulihkan');
    }

    public function force_delete_user($id)
    {
        if (Auth::id() == $id) {
            return redirect()->back()
                ->with('message', 'Tidak bisa menghapus akun sendiri');
        }

        $user = User::onlyTrashed()->findOrFail($id);

        $masihAdaRelasi = $user->pinjams()->exists();

        if ($masihAdaRelasi) {
            return redirect()->back()
                ->with('message', 'User masih memiliki relasi data, hapus permanen tidak diizinkan');
        }

        $user->forceDelete();

        return redirect()->back()
            ->with('message', 'Pengguna dihapus permanen');
    }

     public function halaman_kategori()
    {
        $data = Kategori::all();
        return view('admin.kategori.kategori', compact('data'));
    }

    public function form_tambah_kategori(){
        return view('admin.kategori.tambah_kategori');
    }
    public function tambah_kategori(Request $request)
    {
        $request->validate([
            'kategori' => 'required'
        ]);

        Kategori::create([
            'tema_kategori' => $request->kategori
        ]);

        return redirect('/halaman_kategori')->with('message', 'Tambah kategori berhasil!');
    }

    public function hapus_kategori($id)
    {
        $data = Kategori::findOrFail($id);
        $data->delete();

        return redirect()->back()
            ->with('message', 'Kategori berhasil dihapus');
    }

    public function kategori_terhapus()
    {
        $data = Kategori::onlyTrashed()->get();
        return view('admin.kategori.terhapus', compact('data'));
    }

    public function restore_kategori($id)
    {
        $data = Kategori::onlyTrashed()->findOrFail($id);
        $data->restore();

        return redirect()->back()
            ->with('message', 'Kategori berhasil dipulihkan');
    }

    public function force_delete_kategori($id)
    {
        $data = Kategori::onlyTrashed()->findOrFail($id);

        if ($data->bukus()->exists()) {
            return redirect()->back()
                ->with('error', 'Kategori masih digunakan buku');
        }

        $data->forceDelete();

        return redirect()->back()
            ->with('message', 'Kategori dihapus permanen');
    }

    public function edit_kategori($id)
    {
        $data = Kategori::findOrFail($id);
        return view('admin.kategori.edit_kategori', compact('data'));
    }

    public function update_kategori(Request $request, $id)
    {
        $request->validate([
            'nama_kategori' => 'required'
        ]);

        $data = Kategori::findOrFail($id);
        $data->tema_kategori = $request->nama_kategori;
        $data->save();

        return redirect('/halaman_kategori')
            ->with('message', 'Kategori berhasil diperbarui!');
    }
    public function tambah_buku(){
        $data = Kategori::all();

        return view('admin.buku.tambah_buku',compact('data'));
    }

    public function store_buku(Request $request)
    {
        $request->validate([
            'judul_buku' => 'required',
            'nama_penulis' => 'required',
            'stok' => 'required|integer',
            'kategori_id' => 'required|array',
            'kategori_id.*' => 'exists:kategoris,id',
        ]);

        $data = new Buku;
        $data->judul = $request->judul_buku;
        $data->nama_penulis = $request->nama_penulis;
        $data->deskripsi = $request->deskripsi;
        $data->stok = $request->stok;


        if ($request->file('gambar_buku')) {
            $nama = time().'_buku.'.$request->gambar_buku->extension();
            $request->gambar_buku->move(public_path('buku'), $nama);
            $data->gambar_buku = $nama;
        }

        if ($request->file('gambar_penulis')) {
            $nama = time().'_penulis.'.$request->gambar_penulis->extension();
            $request->gambar_penulis->move(public_path('penulis'), $nama);
            $data->gambar_penulis = $nama;
        }

        $data->save();

        $data->kategoris()->sync($request->kategori_id);

        return redirect('/lihat_buku')->with('message', 'Buku berhasil ditambahkan');
    }


        public function lihat_buku(){
            $buku = Buku::all();
            return view('admin.buku.lihat_buku', compact('buku'));
        }

        public function hapus_buku($id){
            $data = Buku::find($id);
            $data->delete();
            return redirect()->back()->with('message', 'Hapus buku berhasil!');
        }

        public function buku_terhapus()
        {
            $buku = Buku::onlyTrashed()->get();
            return view('admin.buku.buku_terhapus', compact('buku'));
        }

        public function restore_buku($id)
        {
            $data = Buku::onlyTrashed()->findOrFail($id);
            $data->restore();

            return redirect()->back()->with('message', 'Buku berhasil dipulihkan');
        }

        public function force_delete_buku($id)
        {
            $data = Buku::onlyTrashed()->findOrFail($id);
            $data->forceDelete();

            return redirect()->back()->with('message', 'Buku dihapus permanen');
        }


        public function edit_buku($id){
            $data = Buku::find($id);
            $kategori = Kategori::all();
            return view('admin.buku.edit_buku',compact('data', 'kategori'));
        }

        public function update_buku(Request $request, $id)
        {
            $request->validate([
                'judul' => 'required',
                'nama_penulis' => 'required',
                'stok' => 'required|integer',
                'kategori_id' => 'required|array',
                'kategori_id.*' => 'exists:kategoris,id',
            ]);

            $data = Buku::findOrFail($id);

            $data->judul = $request->judul;
            $data->nama_penulis = $request->nama_penulis;
            $data->deskripsi = $request->deskripsi;
            $data->stok = $request->stok;

            if ($request->file('gambar_buku')) {
                $nama = time().'_buku.'.$request->gambar_buku->extension();
                $request->gambar_buku->move(public_path('buku'), $nama);
                $data->gambar_buku = $nama;
            }

            if ($request->file('gambar_penulis')) {
                $nama = time().'_penulis.'.$request->gambar_penulis->extension();
                $data->gambar_penulis = $nama;
            }

            $data->save();

            $data->kategoris()->sync($request->kategori_id);

            return redirect('/lihat_buku')->with('message', 'Update buku berhasil');
        }

        public function permintaan_pinjam()
        {
            $data = Pinjam::whereNull('deleted_at')->get();
            return view('admin.pinjam.permintaan_pinjam', compact('data'));
        }

        public function buku_disetujui($id)
        {
            $pinjam = Pinjam::findOrFail($id);

            if ($pinjam->status === 'disetujui') {
                return redirect()->back();
            }

            $buku = $pinjam->buku;

            if (!$buku || $buku->trashed()) {
                return redirect()->back()->with('error', 'Buku sudah dihapus dari sistem.');
            }

            if ($buku->stok <= 0) {
                return redirect()->back()->with('error', 'Stok buku habis.');
            }

            if (!$pinjam->jatuh_tempo) {
                $jatuhTempo = now()->addDays(7);
            } else {
                $jatuhTempo = $pinjam->jatuh_tempo;
            }

            $pinjam->update([
                'status' => 'disetujui',
                'tanggal_pinjam' => now(),
                'jatuh_tempo' => $jatuhTempo
            ]);

            $buku->decrement('stok');
            $pinjam->user->updateBanStatus();

            return redirect()->back()->with('message', 'Peminjaman disetujui');
        }


        public function pengembalian_manual($id)
        {
            $pinjam = Pinjam::findOrFail($id);

            if ($pinjam->status !== 'disetujui') {
                return redirect()->back();
            }

            $buku = $pinjam->buku;

            $pinjam->update([
                'status' => 'dikembalikan',
                'returned_at' => now()
            ]);

            if ($buku && !$buku->trashed()) {
                $buku->increment('stok');
            }

            return redirect()->back()->with('message', 'Buku dikembalikan secara manual oleh admin');
        }

        public function buku_ditolak($id)
        {
            $pinjam = Pinjam::findOrFail($id);

            $pinjam->update(['status' => 'ditolak']);

            return redirect()->back()->with('message', 'Peminjaman ditolak');
        }

        public function hapus_pinjam($id)
        {
            $pinjam = Pinjam::findOrFail($id);

            if ($pinjam->status === 'disetujui') {
                return redirect()->back()->with('error', 'Pinjaman aktif tidak boleh dihapus');
            }

            $pinjam->delete();

            return redirect()->back()->with('message', 'Data pinjaman disembunyikan');
        }

        public function pinjam_terhapus()
        {
            $data = Pinjam::onlyTrashed()->get();
            return view('admin.pinjam.terhapus', compact('data'));
        }

        public function restore_pinjam($id)
        {
            $pinjam = Pinjam::onlyTrashed()->findOrFail($id);
            $pinjam->restore();

            return redirect()->back()->with('message', 'Data pinjaman dipulihkan');
        }

        public function force_delete_pinjam($id)
        {
            $pinjam = Pinjam::onlyTrashed()->findOrFail($id);
            $pinjam->forceDelete();

            return redirect()->back()->with('message', 'Data pinjaman dihapus permanen');
        }

        public function permintaan_pengembalian()
        {
            $data = Pinjam::where('status', 'minta_kembali')->get();
            return view('admin.pinjam.permintaan_pengembalian', compact('data'));
        }

        public function konfirmasi_pengembalian($id)
        {
            $pinjam = Pinjam::findOrFail($id);

            if ($pinjam->status !== 'minta_kembali') {
                return redirect()->back();
            }

            $buku = $pinjam->buku;

            $pinjam->update([
                'status' => 'dikembalikan',
                'returned_at' => now()
            ]);

            if ($buku && !$buku->trashed()) {
                $buku->increment('stok');
            }

            $pinjam->user->updateBanStatus();

            return redirect()->back()->with('message', 'Pengembalian buku berhasil dikonfirmasi');
        }

        public function riwayat_pinjam()
        {
            $data = Pinjam::with(['user', 'buku'])
                ->where('status', 'dikembalikan')
                ->orderBy('updated_at', 'desc')
                ->get();

            return view('admin.pinjam.riwayat', compact('data'));
        }

        public function permintaan_unban()
{
    $requests = \App\Models\UnbanRequest::with('user')
        ->where('status', 'pending')
        ->latest()
        ->get();

    return view('admin.unban.unban', compact('requests'));
}


       public function approve_unban(Request $request, $id)
{
    $request->validate([
        'alasan_admin' => 'required'
    ]);

    $unban = UnbanRequest::findOrFail($id);
    $user = $unban->user;

    if ($user->hasOverduePinjam()) {
        return back()->with('error', 'User masih memiliki pinjaman overdue');
    }

    $unban->update([
        'status' => 'disetujui',
        'alasan_admin' => $request->alasan_admin,
        'admin_id' => Auth::id(),
        'diproses_pada' => now(),
        'notified' => false 
    ]);

    $user->update([
        'is_banned' => false,
        'banned_until' => null
    ]);

    Notification::create([
        'user_id' => $user->id,
        'type' => 'unban_approved',
        'title' => 'Permohonan Unban Disetujui',
        'message' => 'Akun kamu telah diaktifkan kembali. Silakan gunakan sistem perpustakaan dengan bijak.',
        'is_read' => false,
        'action_url' => url('/profile')
    ]);

    return back()->with('message', 'User berhasil di-unban');
}

      public function reject_unban(Request $request, $id)
{
    $request->validate([
        'alasan_admin' => 'required'
    ]);

    $unban = UnbanRequest::findOrFail($id);
    $user = $unban->user;

    $unban->update([
        'status' => 'ditolak',
        'alasan_admin' => $request->alasan_admin,
        'admin_id' => Auth::id(),
        'diproses_pada' => now(),
        'notified' => false
    ]);


    Notification::create([
        'user_id' => $user->id,
        'type' => 'unban_rejected',
        'title' => 'Permohonan Unban Ditolak',
        'message' => 'Permohonan unban ditolak. Alasan admin: '.$request->alasan_admin,
        'is_read' => false,
        'action_url' => url('/profile')
    ]);

    return back()->with('message', 'Permohonan unban ditolak');
}
}