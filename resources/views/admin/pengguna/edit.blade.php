<!DOCTYPE html>
<html lang="id">
<head>
  @include('admin.assets.css')

  <style>
    .page-content {
      background-color: #1f232a;
      min-height: 100vh;
    }

    .page-header {
      background: #262b34;
      border-radius: 18px;
      padding: 22px 26px;
      margin-bottom: 26px;
      display: flex;
      align-items: center;
      gap: 16px;
    }

    .page-header h3 {
      color: #e5e7eb;
      font-weight: 600;
      margin: 0;
    }

    label {
      color: #d1d5db;
      font-weight: 500;
      margin-bottom: 6px;
    }

    .content-card {
      background: #262b34;
      border-radius: 18px;
      padding: 28px;
    }

    .form-group {
      margin-bottom: 18px;
    }

    .form-control {
      background-color: #1f232a;
      border: 1px solid #374151;
      color: #e5e7eb;
      font-size: 14px;
      padding: 10px 14px;
      border-radius: 12px;
    }

    .form-control:focus {
      background-color: #1f232a;
      color: #e5e7eb;
      border-color: #6366f1;
      box-shadow: none;
    }

    textarea.form-control {
      resize: none;
    }

    .btn {
      font-size: 13px;
      padding: 9px 18px;
      border-radius: 12px;
      min-width: 110px;
    }

    .btn-info {
      background-color: #6366f1;
      border-color: #6366f1;
    }

    .btn-secondary {
      background-color: #6b7280;
      border-color: #6b7280;
    }

    .form-actions {
      margin-top: 26px;
      display: flex;
      gap: 14px;
    }
  </style>
</head>

<body>
@include('admin.assets.header')

<div class="d-flex align-items-stretch">
@include('admin.assets.sidebar')

<div class="page-content">
<div class="container-fluid py-4">

  <div class="page-header">
    <a href="{{ route('pengguna') }}" class="btn btn-secondary btn-sm">
      ← Kembali
    </a>
    <h3>Edit Pengguna</h3>
  </div>

  <div class="content-card">
    <form action="{{ url('update_user', $user->id) }}" method="POST">
    @csrf

      <div class="form-group">
        <label>Nama</label>
        <input type="text" name="name" class="form-control"
               value="{{ $user->name }}" required>
      </div>

      <div class="form-group">
        <label>Email</label>
        <input type="email" name="email" class="form-control"
               value="{{ $user->email }}" required>
      </div>

      {{-- <div class="form-group">
        <label>Password Baru (opsional)</label>
        <input type="password" name="password" class="form-control"
               placeholder="Kosongkan jika tidak diubah">
      </div>

      <div class="form-group">
        <label>Konfirmasi Password</label>
        <input type="password" name="password_confirmation" class="form-control">
      </div> --}}

      <div class="form-group">
        <label>No HP</label>
        <input type="text" name="nomor_hp" class="form-control"
               value="{{ $user->nomor_hp }}">
      </div>

      <div class="form-group">
        <label>NIK</label>
        <input type="text" name="nik" class="form-control"
               value="{{ $user->nik }}">
      </div>

      <div class="form-group">
        <label>Alamat</label>
        <textarea name="alamat" class="form-control" rows="3">
{{ $user->alamat }}</textarea>
      </div>
      
      <div class="form-actions">
        <button class="btn btn-info btn-sm">
          Update Data
        </button>
      </div>

    </form>
  </div>

</div>
</div>
</div>

@include('admin.assets.footer')
</body>
</html>
