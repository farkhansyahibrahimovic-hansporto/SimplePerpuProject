<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Pinjam;
use App\Models\Notification;
use Carbon\Carbon;

class CheckPeminjaman extends Command
{
    protected $signature = 'check:peminjaman';
    protected $description = 'Cek peminjaman untuk notifikasi admin dan user';

    public function handle()
    {
        $today = Carbon::today();

        // ===============================
        // 1. MENDEKATI JATUH TEMPO (USER)
        // ===============================
        $pinjamMendekati = Pinjam::with(['user', 'buku'])
            ->whereIn('status', ['disetujui', 'dipinjam'])
            ->whereNull('returned_at')
            ->whereNotNull('jatuh_tempo')
            ->whereBetween('jatuh_tempo', [
                $today,
                $today->copy()->addDays(3)
            ])
            ->get();

        foreach ($pinjamMendekati as $p) {
            if (!$p->user || !$p->buku) continue;

            Notification::firstOrCreate(
                [
                    'user_id'  => $p->user_id,
                    'type'     => 'jatuh_tempo',
                    'pinjam_id'=> $p->id,
                ],
                [
                    'message' =>
                        "Peminjaman buku '{$p->buku->judul}' akan jatuh tempo pada " .
                        Carbon::parse($p->jatuh_tempo)->format('d M Y'),
                    'is_read' => false,
                ]
            );
        }

        // ===============================
        // 2. TERLAMBAT (USER + ADMIN)
        // ===============================
        $pinjamTelat = Pinjam::with(['user', 'buku'])
            ->whereIn('status', ['disetujui', 'dipinjam'])
            ->whereNull('returned_at')
            ->whereNotNull('jatuh_tempo')
            ->where('jatuh_tempo', '<', $today)
            ->get();

        foreach ($pinjamTelat as $p) {
            if (!$p->user || !$p->buku) continue;

            Notification::firstOrCreate(
                [
                    'user_id'   => $p->user_id,
                    'type'      => 'overdue',
                    'pinjam_id' => $p->id,
                ],
                [
                    'message' =>
                        "Peminjaman buku '{$p->buku->judul}' sudah melewati jatuh tempo!",
                    'is_read' => false,
                ]
            );

            Notification::firstOrCreate(
                [
                    'user_id'   => null,
                    'type'      => 'overdue_admin',
                    'pinjam_id' => $p->id,
                ],
                [
                    'message' =>
                        "User {$p->user->name} belum mengembalikan buku '{$p->buku->judul}'",
                    'is_read' => false,
                ]
            );
        }

        // ===============================
        // 3. MINTA KEMBALI (ADMIN)
        // ===============================
        $mintaKembali = Pinjam::with(['user', 'buku'])
            ->where('status', 'minta_kembali')
            ->get();

        foreach ($mintaKembali as $p) {
            if (!$p->user || !$p->buku) continue;

            Notification::firstOrCreate(
                [
                    'user_id'   => null,
                    'type'      => 'minta_kembali',
                    'pinjam_id' => $p->id,
                ],
                [
                    'message' =>
                        "User {$p->user->name} meminta pengembalian buku '{$p->buku->judul}'",
                    'is_read' => false,
                ]
            );
        }

        $this->info('Notifikasi peminjaman berhasil dibuat.');
    }
}
