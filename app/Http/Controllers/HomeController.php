<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Kategori;
use App\Models\Pinjam;
use App\Models\UnbanRequest;
use App\Models\User;
use App\Models\Notification;

use Illuminate\Support\Facades\Auth;

class HomeController extends Controller
{

public function index(Request $request)
{
    $query = Buku::query();

    if ($request->filter === 'populer') {
        $query->withCount('pinjams')->orderByDesc('pinjams_count');
    } elseif ($request->filter === 'terbaru') {
        $query->orderByDesc('created_at');
    } else {
        $query->orderByDesc('created_at');
    }

    $data = $query->get();

    $approvedNotification = null;
    $rejectedNotification = null;

    if (Auth::check()) {
        $user = Auth::user();

        /** @var \App\Models\User $user */
        $approvedNotification = $user->unbanRequests()
            ->where('status', 'disetujui')
            ->where('notified', false)
            ->latest()
            ->first();

        $rejectedNotification = $user->unbanRequests()
            ->where('status', 'ditolak')
            ->latest()
            ->first();

        if ($approvedNotification) {
            $approvedNotification->update(['notified' => true]);
        }
    }

    return view('home.index', compact(
        'data',
        'approvedNotification',
        'rejectedNotification'
    ));
}


        public function detail_buku($id)
        {
            $buku = Buku::findOrFail($id); 
            return view('home.detail_buku', compact('buku'));
        }
    public function form_pinjam_buku($id)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $buku = Buku::findOrFail($id);

        if ($buku->stok < 1) {
            return redirect()->back()->with('message', 'Stok buku tidak tersedia');
        }

        return view('home.form_pinjam', compact('buku'));
    }

    public function riwayat_buku()
    {
        $data = Pinjam::with('buku')
            ->where('user_id', Auth::id())
            ->orderBy('created_at', 'desc')
            ->get();

        return view('home.riwayat_buku', compact('data'));
    }
    public function pinjam_buku(Request $request)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $request->validate([
            'buku_id' => 'required|exists:bukus,id',
            'durasi' => 'required|in:3,7,14'
        ]);

        $buku = Buku::findOrFail($request->buku_id);

        if ($buku->stok < 1) {
            return back()->with('message', 'Stok buku tidak tersedia');
        }

        $cek = Pinjam::where('buku_id', $buku->id)
            ->where('user_id', Auth::id())
            ->whereIn('status', ['menunggu', 'disetujui'])
            ->exists();

        if ($cek) {
            return back()->with('message', 'Buku ini masih kamu pinjam atau menunggu persetujuan');
        }

        Pinjam::create([
            'buku_id' => $buku->id,
            'user_id' => Auth::id(),
            'status' => 'menunggu',
            'tanggal_pinjam' => now(),
            'jatuh_tempo' => now()->addDays((int)$request->durasi)
        ]);

        return redirect('/riwayat_buku')
            ->with('message', 'Permintaan peminjaman berhasil dikirim');
    }

        public function batal_pinjam($id){
            $data = Pinjam::find($id);
            $data->delete();
            return redirect()->back()->with('message','Peminjaman buku berhasil dibatalkan!');
        }

        public function jelajah(Request $request)
    {
        $kategori = Kategori::all();
        $query = Buku::query();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%')
                ->orWhere('nama_penulis', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->has('kategori') && !in_array('all', (array)$request->kategori)) {
            $query->whereHas('kategoris', function ($q) use ($request) {
                $q->whereIn('kategoris.id', $request->kategori);
            });
        }

        $data = $query->get();

        return view('home.jelajah', compact('data', 'kategori'));
    }

        public function kontak(){
            return view('home.kontak');
        }
        public function tentang(){
            return view('home.tentang');
        }

        public function search(Request $request)
    {
        $kategori = Kategori::all();

        $query = Buku::query();

        if ($request->filled('search')) {
            $query->where(function ($q) use ($request) {
                $q->where('judul', 'like', '%' . $request->search . '%')
                ->orWhere('nama_penulis', 'like', '%' . $request->search . '%');
            });
        }

        if ($request->has('kategori') && !in_array('all', $request->kategori)) {
            $query->whereIn('kategori_id', $request->kategori);
        }

        $data = $query->get();

        return view('home.jelajah', compact('data', 'kategori'));
    }
    public function kembalikan_buku_user($id)
    {
        $pinjam = Pinjam::where('id', $id)
            ->where('user_id', Auth::id())
            ->where('status', 'disetujui')
            ->firstOrFail();

        $pinjam->update([
            'status' => 'minta_kembali'
        ]);

        return redirect()->back()
            ->with('message', 'Permintaan pengembalian dikirim ke admin');
    }

    public function unbanForm()
{
    /** @var \App\Models\User $user */
    $user = Auth::user();

    $lastRequest = $user->unbanRequests()
        ->latest()
        ->first();

    return view('home.unban_request', compact('lastRequest'));
}

    public function requestUnban(Request $request)
    {
        $request->validate([
            'alasan_user' => 'required|min:10'
        ]);

        /** @var \App\Models\User $user */
        $user = Auth::user();

        if (!$user->is_banned) {
            return back()->with('message', 'Akun Anda tidak sedang diblokir');
        }

        $exists = $user->unbanRequests()
            ->where('status', 'pending')
            ->exists();

        if ($exists) {
            return back()->with('message', 'Permohonan unban sudah diajukan');
        }

        UnbanRequest::create([
            'user_id' => $user->id,
            'alasan_user' => $request->alasan_user
        ]);

        return back()->with('message', 'Permohonan unban berhasil dikirim');
    }
    
    public function profile()
    {
        /** @var \App\Models\User $user */
        $user = Auth::user();

        $notifications = $user->notifications()
            ->orderBy('created_at', 'desc')
            ->get();

        return view('home.profile', compact('user', 'notifications'));
    }

    public function notificationRead($id)
    {
        $notif = Notification::where('id', $id)
            ->where('user_id', Auth::id())
            ->firstOrFail();

        if (!$notif->is_read) {
            $notif->update([
                'is_read' => true,
                'read_at' => now(),
            ]);
        }

        return redirect()->back();
    }

    public function notificationDelete($id)
    {
        Notification::where('id', $id)
            ->where('user_id', Auth::id())
            ->delete();

        return redirect()->back();
    }


    }
