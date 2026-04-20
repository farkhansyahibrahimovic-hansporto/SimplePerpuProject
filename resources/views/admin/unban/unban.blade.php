<!DOCTYPE html>
<html lang="id">
<head>
  @include('admin.assets.css')
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

  <style>
    .page-content { background:#1f232a; min-height:100vh; padding:15px; }
    h3 { color:#e5e7eb; font-weight:600; font-size:16px; }
    .content-card { background:#1b1f26; border:1px solid #2f3540; border-radius:12px; padding:15px; }
    table { color:#d1d5db; font-size:12px; width:100%; border-collapse:collapse; }
    th, td { border:1px solid #2f3540; padding:8px; text-align:center; vertical-align:middle; }
    thead th { color:#9ca3af; }
    tbody tr:hover { background:#262b34; }
    .badge-status { font-size:11px; padding:3px 8px; border-radius:6px; }
    .btn { font-size:11px; padding:4px 10px; border-radius:999px; cursor:pointer; }
    .alert-custom { background:#1b1f26; border:1px solid #2f3540; border-radius:10px; padding:8px 12px; margin-bottom:15px; display:flex; justify-content:space-between; align-items:center; font-size:12px; }
    .alert-custom.success { border-left:3px solid #22c55e; }
    .alert-custom.error { border-left:3px solid #ef4444; }
  </style>
</head>

<body>

@include('admin.assets.header')
<div class="d-flex align-items-stretch">
@include('admin.assets.sidebar')

<div class="page-content">
<div class="container-fluid py-2">

{{-- ALERT --}}
@if(session('message'))
<div class="alert-custom success">
  <span>{{ session('message') }}</span>
  <button onclick="this.parentElement.remove()">×</button>
</div>
@endif

@if(session('error'))
<div class="alert-custom error">
  <span>{{ session('error') }}</span>
  <button onclick="this.parentElement.remove()">×</button>
</div>
@endif

<h3 class="mb-3">Permintaan Unban User</h3>

<div class="content-card">
<div class="table-responsive">
<table>
<thead>
<tr>
  <th>User</th>
  <th>Email</th>
  <th>Status Akun</th>
  <th>Alasan User</th>
  <th>Status Permintaan</th>
  <th>Diproses Pada</th>
  <th>Aksi</th>
</tr>
</thead>
<tbody>

@forelse($requests as $r)
<tr>
  <td>{{ $r->user->name }}</td>
  <td>{{ $r->user->email }}</td>

  <td>
    @if($r->user->is_banned)
      <span class="badge-status bg-danger text-white">Diblokir</span>
    @else
      <span class="badge-status bg-success text-white">Aktif</span>
    @endif
  </td>

  <td style="text-align:left">{{ $r->alasan_user }}</td>

  <td>
    @if($r->status === 'pending')
      <span class="badge-status bg-warning text-dark">Pending</span>
    @elseif($r->status === 'disetujui')
      <span class="badge-status bg-success text-white">Disetujui</span>
    @elseif($r->status === 'ditolak')
      <span class="badge-status bg-danger text-white">Ditolak</span>
    @endif
  </td>

  <td>
    {{ $r->diproses_pada
        ? \Carbon\Carbon::parse($r->diproses_pada)->format('d M Y H:i')
        : '-' }}
  </td>

  <td>
    @if($r->status === 'pending')
      <button class="btn btn-success"
        onclick="approveUnban({{ $r->id }})">
        Setujui
      </button>

      <button class="btn btn-danger"
        onclick="rejectUnban({{ $r->id }})">
        Tolak
      </button>
    @else
      -
    @endif
  </td>
</tr>
@empty
<tr>
  <td colspan="7"><strong>Belum ada permintaan unban</strong></td>
</tr>
@endforelse

</tbody>
</table>
</div>
</div>

</div>
</div>
</div>

@include('admin.assets.footer')

<script>
function approveUnban(id){
  Swal.fire({
    title:'Setujui Unban',
    input:'textarea',
    inputLabel:'Catatan Admin',
    inputPlaceholder:'Alasan persetujuan...',
    showCancelButton:true,
    confirmButtonText:'Setujui',
    confirmButtonColor:'#22c55e',
    preConfirm:(value)=>{
      if(!value){
        Swal.showValidationMessage('Alasan wajib diisi');
      }
      return value;
    }
  }).then(result=>{
    if(result.isConfirmed){
      submitForm(`/unban/approve/${id}`, result.value);
    }
  });
}

function rejectUnban(id){
  Swal.fire({
    title:'Tolak Unban',
    input:'textarea',
    inputLabel:'Alasan Penolakan',
    inputPlaceholder:'Masukkan alasan penolakan...',
    showCancelButton:true,
    confirmButtonText:'Tolak',
    confirmButtonColor:'#ef4444',
    preConfirm:(value)=>{
      if(!value){
        Swal.showValidationMessage('Alasan wajib diisi');
      }
      return value;
    }
  }).then(result=>{
    if(result.isConfirmed){
      submitForm(`/unban/reject/${id}`, result.value);
    }
  });
}

function submitForm(url, alasan){
  const form = document.createElement('form');
  form.method = 'POST';
  form.action = url;
  form.innerHTML = `
    @csrf
    <input type="hidden" name="alasan_admin" value="${alasan}">
  `;
  document.body.appendChild(form);
  form.submit();
}
</script>

</body>
</html>
