<!DOCTYPE html>
<html lang="id">
<head>
  @include('admin.assets.css')

  <style>
    .page-content {
      background-color: #1f232a;
      min-height: 100vh;
    }

    table th, table td {
      text-align: center;
      vertical-align: middle;
    }

    .table {
      color: #d1d5db;
      font-size: 14px;
    }

    .table thead th {
      color: #9ca3af;
      border-bottom: 1px solid #374151;
    }
  </style>
</head>

<body>
@include('admin.assets.header')

<div class="d-flex align-items-stretch">
@include('admin.assets.sidebar')

<div class="page-content">
<div class="container-fluid py-4">

<h3 class="mb-4">Riwayat Peminjaman Buku</h3>

<div class="table-responsive">
<table class="table table-bordered table-hover">
<thead>
<tr>
  <th>User</th>
  <th>Email</th>
  <th>Judul Buku</th>
  <th>Penulis</th>
  <th>Tanggal Pinjam</th>
  <th>Tanggal Kembali</th>
</tr>
</thead>

<tbody>
@forelse ($data as $d)
<tr>
  <td>{{ $d->user->name ?? '-' }}</td>
  <td>{{ $d->user->email ?? '-' }}</td>
  <td>{{ $d->buku->judul ?? '-' }}</td>
  <td>{{ $d->buku->nama_penulis ?? '-' }}</td>
  <td>{{ $d->created_at->format('d M Y') }}</td>
  <td>{{ $d->updated_at->format('d M Y') }}</td>
</tr>
@empty
<tr>
  <td colspan="6">Belum ada riwayat peminjaman</td>
</tr>
@endforelse
</tbody>
</table>
</div>

</div>
</div>
</div>

@include('admin.assets.footer')
</body>
</html>
