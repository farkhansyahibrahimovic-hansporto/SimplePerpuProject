<!DOCTYPE html>
<html lang="id">
<head>
  @include('admin.assets.css')
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <style>
    .page-content {
      background-color: #1f232a;
      min-height: 100vh;
    }

    h3 {
      color: #e5e7eb;
      font-weight: 600;
    }

    table th,
    table td {
      vertical-align: middle;
      text-align: center;
    }

    .table {
      color: #d1d5db;
      background-color: transparent;
      font-size: 14px;
      margin-bottom: 0;
    }

    .table thead th {
      color: #9ca3af;
      border-bottom: 1px solid #374151;
      background-color: transparent;
    }

    .table td {
      border-color: #2f3540;
    }

    .table-hover tbody tr:hover {
      background-color: #262b34;
    }

    .btn {
      font-size: 13px;
    }

    .alert-custom {
      background: #1b1f26;
      border: 1px solid #2f3540;
      color: #e5e7eb;
      border-radius: 12px;
      padding: 14px 18px;
      margin-bottom: 20px;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }

    .alert-custom.success {
      border-left: 4px solid #22c55e;
    }

    .alert-close {
      background: transparent;
      border: none;
      color: #9ca3af;
      font-size: 18px;
      cursor: pointer;
    }
  </style>
</head>

<body>
@include('admin.assets.header')

<div class="d-flex align-items-stretch">
@include('admin.assets.sidebar')

<div class="page-content">
<div class="container-fluid py-4">

@if (session('message'))
<div class="alert-custom success">
  <span>{{ session('message') }}</span>
  <button class="alert-close" onclick="this.parentElement.remove()">×</button>
</div>
@endif

<div class="d-flex align-items-center mb-4">
  <a href="{{ url('permintaan_pinjam') }}" class="btn btn-secondary btn-sm me-3">
    Kembali
  </a>
  <h3 class="mb-0">Peminjaman Terhapus</h3>
</div>

<div class="table-responsive">
<table class="table table-hover table-bordered">
<thead>
<tr>
  <th>User</th>
  <th>Judul Buku</th>
  <th>Status</th>
  <th>Dihapus</th>
  <th width="200">Aksi</th>
</tr>
</thead>

<tbody>
@forelse ($data as $d)
<tr>
  <td>{{ $d->user->name ?? '-' }}</td>
  <td>{{ $d->buku->judul ?? '-' }}</td>
  <td>{{ ucfirst($d->status) }}</td>
  <td>{{ $d->deleted_at->format('d M Y H:i') }}</td>
  <td>
    <div class="btn-group btn-group-sm">
      <a href="{{ url('restore_pinjam', $d->id) }}"
         class="btn btn-info"
         onclick="confirmAction(event,this,'Pulihkan data peminjaman ini?')">
        Restore
      </a>
      <a href="{{ url('force_delete_pinjam', $d->id) }}"
         class="btn btn-danger"
         onclick="confirmAction(event,this,'Hapus data ini secara permanen?')">
        Hapus Permanen
      </a>
    </div>
  </td>
</tr>
@empty
<tr>
  <td colspan="5" class="py-4 text-center">
    <strong>Tidak ada data terhapus</strong>
  </td>
</tr>
@endforelse
</tbody>
</table>
</div>

</div>
</div>
</div>

@include('admin.assets.footer')

<script>
function confirmAction(e, el, text) {
  e.preventDefault()
  const url = el.getAttribute('href')

  Swal.fire({
    title: 'Apa aetmin yakin?',
    text: text,
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#ef4444',
    cancelButtonColor: '#6b7280',
    confirmButtonText: 'Ya',
    cancelButtonText: 'Batal'
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = url
    }
  })
}
</script>

</body>
</html>
