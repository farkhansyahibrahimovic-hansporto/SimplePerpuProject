<!DOCTYPE html>
<html lang="id">
<head>
  @include('admin.assets.css')
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.all.min.js"></script>
  <style>
    .page-content { background-color: #1f232a; min-height: 100vh; }
    .page-header { background: #262b34; border-radius: 18px; padding: 22px 26px; margin-bottom: 28px; display: flex; align-items: center; justify-content: space-between; }
    .page-header h3 { color: #e5e7eb; font-weight: 600; margin: 0; }
    .header-actions { display: flex; gap: 14px; }
    .content-card { background: #262b34; border-radius: 18px; padding: 26px; }
    .table { color: #d1d5db; font-size: 14px; margin-bottom: 0; }
    .table thead th { color: #9ca3af; font-weight: 500; border-bottom: 1px solid #374151; padding: 16px; }
    .table td { border-color: #2f3540; padding: 18px 14px; vertical-align: middle; }
    .table-hover tbody tr:hover { background-color: #2b313c; }
    .role-wrapper { display: flex; flex-direction: column; align-items: center; gap: 10px; }
    .badge { padding: 7px 14px; font-size: 12px; font-weight: 500; border-radius: 999px; min-width: 90px; text-align: center; }
    .badge-active { background-color: #22c55e; color: #fff; }
    .badge-banned { background-color: #ef4444; color: #fff; }
    .action-wrapper { display: flex; justify-content: center; gap: 12px; }
    .btn { font-size: 13px; padding: 8px 16px; border-radius: 12px; min-width: 92px; }
    .btn-primary { background-color: #6366f1; border-color: #6366f1; }
    .btn-warning { background-color: #f59e0b; border-color: #f59e0b; color: #111827; }
    .btn-info { background-color: #0ea5e9; border-color: #0ea5e9; }
    .btn-danger { background-color: #ef4444; border-color: #ef4444; }
  </style>
</head>

<body>
@include('admin.assets.header')
<div class="d-flex align-items-stretch">
  @include('admin.assets.sidebar')

  <div class="page-content">
    <div class="container-fluid py-4">

      <div class="page-header">
        <h3>Data Pengguna</h3>
        <div class="header-actions">
          <a href="{{ url('pengguna/terhapus') }}" class="btn btn-warning btn-sm">Data Terhapus</a>
          <a href="{{ url('tambah_user') }}" class="btn btn-primary btn-sm">Tambah Pengguna</a>
        </div>
      </div>

      <div class="content-card">
        <div class="table-responsive">
          <table class="table table-hover text-center">
            <thead>
              <tr>
                <th>Nama</th>
                <th>Email</th>
                <th>No HP</th>
                <th>NIK</th>
                <th>Alamat</th>
                <th>Role</th>
                <th>Status</th>
                <th width="200">Aksi</th>
              </tr>
            </thead>
            <tbody>
            @foreach ($user as $u)
              @php
                $u->updateBanStatus();
                $status = $u->is_banned ? 'Nonaktif' : 'Aktif';
              @endphp
              <tr>
                <td>{{ $u->name }}</td>
                <td>{{ $u->email }}</td>
                <td>{{ $u->nomor_hp ?? '-' }}</td>
                <td>{{ $u->nik ?? '-' }}</td>
                <td class="text-left" style="max-width:300px;">{{ $u->alamat ?? '-' }}</td>
                <td>
                  <div class="role-wrapper">
                    <span class="badge badge-info">{{ ucfirst($u->role) }}</span>
                  </div>
                </td>
                <td>
                  @if($u->is_banned)
                    <span class="badge badge-banned">{{ $status }}</span>
                  @else
                    <span class="badge badge-active">{{ $status }}</span>
                  @endif
                </td>
                <td>
                  <div class="action-wrapper">
                    <a href="{{ url('edit_password_user', $u->id) }}" class="btn btn-info btn-sm">Ubah Password</a>
                    <a href="{{ url('edit_user', $u->id) }}" class="btn btn-info btn-sm">Edit</a>
                    <a onclick="confirmation(event,this)" href="{{ url('hapus_user', $u->id) }}" class="btn btn-danger btn-sm">Hapus</a>
                  </div>
                </td>
              </tr>
            @endforeach
            </tbody>
          </table>
        </div>
      </div>

    </div>
  </div>
</div>

@include('admin.assets.footer')

<script>
function confirmation(ev, el) {
  ev.preventDefault()
  Swal.fire({
    title: 'Apa admin yakin?',
    text: 'Data pengguna akan dihapus.',
    icon: 'warning',
    showCancelButton: true,
    confirmButtonColor: '#ef4444',
    cancelButtonColor: '#6b7280',
    confirmButtonText: 'Ya, hapus!',
    cancelButtonText: 'Batal'
  }).then((result) => {
    if (result.isConfirmed) {
      window.location.href = el.getAttribute('href')
    }
  })
}
</script>

@if (session('message'))
<script>
Swal.fire({
  icon: 'info',
  title: 'Informasi',
  text: "{{ session('message') }}",
  background: '#262b34',
  color: '#e5e7eb',
  confirmButtonColor: '#6366f1'
})
</script>
@endif

</body>
</html>
