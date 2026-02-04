<!DOCTYPE html>
<html lang="en">
<head>
    @include('home.assets.css')
    <style type="text/css">
        body {
            background: #1e1e1e;
            color: #fff;
            margin: 0;
            padding: 0;
            font-family: sans-serif;
        }

        .tabel_deg {
            border-collapse: collapse;
            margin: 100px auto;
            width: 95%;
            text-align: center;
        }

        .tabel_deg th {
            background-color: #3b82f6;
            color: #fff;
            font-weight: bold;
            font-size: 16px;
            padding: 12px;
        }

        .tabel_deg td {
            background-color: #111;
            color: #fff;
            border: 1px solid #fff;
            padding: 12px;
        }

        .gambar_buku {
            width: 160px;
            height: 200px;
            object-fit: cover;
            border-radius: 8px;
        }

        .btn {
            font-size: 13px;
            padding: 6px 12px;
            border-radius: 999px;
            text-decoration: none;
            cursor: pointer;
        }

        .btn-secondary {
            background-color: #6b7280;
            color: #fff;
        }

        .btn-secondary:hover {
            background-color: #4b5563;
        }

        .btn-primary {
            background-color: #3b82f6;
            color: #fff;
        }

        .btn-primary:hover {
            background-color: #2563eb;
        }

        .btn-warning {
            background-color: #f59e0b;
            color: #fff;
        }

        .btn-warning:hover {
            background-color: #d97706;
        }

        .btn-success {
            background-color: #10b981;
            color: #fff;
        }

        .btn-success:hover {
            background-color: #059669;
        }

        .btn-danger {
            background-color: #ef4444;
            color: #fff;
        }

        .btn-danger:hover {
            background-color: #dc2626;
        }

        @media (max-width: 768px) {
            .tabel_deg td, .tabel_deg th {
                padding: 8px;
                font-size: 12px;
            }

            .gambar_buku {
                width: 120px;
                height: 160px;
            }
        }
    </style>
</head>
<body>

@include('home.assets.header')

<div class="currently-market">
    <div class="container">
        <div class="row">

            @if (session()->has('message'))
                <div style="margin-top:50px" class="alert alert-success">
                    {{ session()->get('message') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <table class="tabel_deg">
                <thead>
                    <tr>
                        <th>Judul</th>
                        <th>Penulis</th>
                        <th>Status</th>
                        <th>Tgl Pinjam</th>
                        <th>Jatuh Tempo</th>
                        <th>Sisa Waktu</th>
                        <th>Gambar</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                @foreach ($data as $d)
                    @php
                        $today = \Carbon\Carbon::today();
                        $jatuhTempo = $d->jatuh_tempo ? \Carbon\Carbon::parse($d->jatuh_tempo) : null;
                        $sisaHari = $jatuhTempo ? $today->diffInDays($jatuhTempo, false) : null;
                    @endphp
                    <tr>
                        <td>{{ $d->buku->judul }}</td>
                        <td>{{ $d->buku->nama_penulis }}</td>
                        <td>
                            @if ($d->status == 'menunggu')
                                <span class="btn btn-secondary btn-sm">Menunggu</span>
                            @elseif ($d->status == 'disetujui')
                                <span class="btn btn-primary btn-sm">Dipinjam</span>
                            @elseif ($d->status == 'minta_kembali')
                                <span class="btn btn-warning btn-sm">Proses Kembali</span>
                            @elseif ($d->status == 'dikembalikan')
                                <span class="btn btn-success btn-sm">Selesai</span>
                            @endif
                        </td>
                        <td>{{ $d->tanggal_pinjam ?? '-' }}</td>
                        <td>{{ $d->jatuh_tempo ?? '-' }}</td>
                        <td>
                            @if ($d->status == 'disetujui' && $sisaHari !== null)
                                @if ($sisaHari > 0)
                                    <span style="color:lightgreen">{{ $sisaHari }} hari</span>
                                @elseif ($sisaHari == 0)
                                    <span style="color:orange">Hari terakhir</span>
                                @else
                                    <span style="color:red">Telat {{ abs($sisaHari) }} hari</span>
                                @endif
                            @else
                                -
                            @endif
                        </td>
                        <td>
                            <img class="gambar_buku" src="{{ asset('buku/'.$d->buku->gambar_buku) }}">
                        </td>
                        <td>
                            @if ($d->status == 'menunggu')
                                <a href="{{ url('batal_pinjam', $d->id) }}" class="btn btn-warning btn-sm mt-1">Batalkan</a>
                            @elseif ($d->status == 'disetujui')
                                <form action="{{ url('kembalikan_buku_user', $d->id) }}" method="POST" class="mt-1">
                                    @csrf
                                    <button class="btn btn-danger btn-sm">Ajukan Pengembalian</button>
                                </form>
                            @elseif ($d->status == 'minta_kembali')
                                <span class="btn btn-secondary btn-sm">Menunggu Admin</span>
                            @elseif ($d->status == 'dikembalikan')
                                <span class="btn btn-success btn-sm">Selesai</span>
                            @endif
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>

        </div>
    </div>
</div>

@include('home.assets.footer')

</body>
</html>
