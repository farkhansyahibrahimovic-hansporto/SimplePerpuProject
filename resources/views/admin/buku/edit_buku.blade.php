<!DOCTYPE html>
<html>
  <head> 
    @include('admin.assets.css')
    <style type="text/css">
        .div_center{
            text-align: center;
            margin: auto;
        }
        .judul{
            color: white;
            padding: 30px;
            font-size: 30px;
            font-weight: bold;
        }
        label{
            display: inline-block;
            width: 200px;
        }
        .div_pad{
            padding: 15px;
        }
    </style>
  </head>
  <body>  
      @include('admin.assets.header')
    <div class="d-flex align-items-stretch">

     @include('admin.assets.sidebar')

<div class="page-content">

    <div class="page-header">
        <div class="container-fluid">

            <div class="div_center">
                <h1 class="judul">Edit Buku</h1>
                <form action="{{ url('update_buku', $data->id) }}" method="post" enctype="multipart/form-data">
                    @csrf

                    <div class="div_pad">
                        <label>Judul Buku</label>
                        <input type="text" name="judul" value="{{ $data->judul }}">
                    </div>

                    <div class="div_pad">
                        <label>Nama Penulis</label>
                        <input type="text" name="nama_penulis" value="{{ $data->nama_penulis }}">
                    </div>

                    <div class="div_pad">
                        <label>Deskripsi Buku</label>
                        <textarea name="deskripsi">{{ $data->deskripsi }}</textarea>
                    </div>

                    <div class="div_pad">
                        <label>Stok Buku</label>
                        <input type="text" name="stok" value="{{ $data->stok }}">
                    </div>

                    <div class="div_pad">
                        <label>Kategori Buku</label>
                        <div>
                            @foreach ($kategori as $k)
                                <label style="width:auto">
                                    <input type="checkbox" name="kategori_id[]" value="{{ $k->id }}"
                                        {{ $data->kategoris->contains($k->id) ? 'checked' : '' }}>
                                    {{ $k->tema_kategori }}
                                </label><br>
                            @endforeach
                        </div>
                    </div>

                    <div class="div_pad">
                        <label>Gambar Buku</label>
                        <img style="width: 80px; margin: auto;" src="/buku/{{ $data->gambar_buku }}">
                    </div>

                    <div class="div_pad">
                        <label>Ubah Gambar Buku</label>
                        <input type="file" name="gambar_buku">
                    </div>

                    <div class="div_pad">
                        <label>Gambar Penulis</label>
                        <img style="width: 80px; border-radius:50%; margin: auto;" src="/penulis/{{ $data->gambar_penulis }}">
                    </div>

                    <div class="div_pad">
                        <label>Ubah Gambar Penulis</label>
                        <input type="file" name="gambar_penulis">
                    </div>

                    <div class="div_pad d-flex justify-content-between">
                        <a href="{{ url('lihat_buku') }}" class="btn btn-outline-light">
                            Kembali
                        </a>
                        <input class="btn btn-info" type="submit" value="Update Buku">
                    </div>

                </form>
            </div>
        </div>
    </div>
</div>
    </div>
     @include('admin.assets.footer')
  </body>
</html>
