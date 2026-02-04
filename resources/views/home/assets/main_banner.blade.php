<div class="main-banner">
  <div class="container">
    <div class="row">
      <div>
        @if(session()->has('message'))
        <div class="alert alert-success">
        {{ session()->get('message') }}
         <button type="button" class="close" data-bs-dismiss="alert" aria-hidden="true">x</button>
        </div>
        @endif
      </div>
      <div class="col-lg-6 align-self-center">
        <div class="header-text">
          <h6>Buku Adalah Pengetahuan</h6>
          <h2>Pengetahuan Adalah Buku (xixixi)</h2>
          <p>
            Simple Perpus adalah platform modern untuk mengelola dan menjelajahi koleksi buku.
            Dibangun dengan Laravel dan Bootstrap 5 untuk pengalaman yang cepat dan responsif.
          </p>

          <div class="buttons">
            <div class="border-button">
              <a href="{{ url('jelajah') }}">Jelajah Buku</a>
            </div>
            <div class="main-button">
              <a href="{{ url('kontak') }}">
                Kontak Kami
              </a>
            </div>
          </div>
        </div>
      </div>

      <div class="col-lg-5 offset-lg-1">
        <div class="banner-images">
          <div class="item">
            <img src="{{ asset('Library-assets/assets/images/banner.png') }}"
                 alt="Banner 1"
                 class="img-fluid">
          </div>
          <div class="item">
            <img src="{{ asset('Library-assets/assets/images/bannerOWI.png') }}"
                 alt="Banner 2"
                 class="img-fluid">
          </div>
        </div>
      </div>

    </div>
  </div>
</div>

