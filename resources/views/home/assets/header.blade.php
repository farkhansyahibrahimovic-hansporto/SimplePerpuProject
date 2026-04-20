<div id="js-preloader" class="js-preloader">
  <div class="preloader-inner">
    <span class="dot"></span>
    <div class="dots">
      <span></span>
      <span></span>
      <span></span>
    </div>
  </div>
</div>

<header class="header-area header-sticky">
  <div class="container">
    <div class="row">
      <div class="col-12">
        <nav class="main-nav">

          <a href="{{ url('/') }}"
             style="display:inline-flex; align-items:center; gap:8px;
                    font-family:Cambria, Cochin, Georgia, Times, 'Times New Roman', serif;
                    color:white; text-decoration:none;">
            <img src="{{ asset('Library-assets/assets/images/logo.png') }}"
                 style="height:32px;">
            <span style="font-size:10px; font-weight:600;">
              Simple Perpus
            </span>
          </a>

          <ul class="nav">

            <li>
              <a href="{{ url('/') }}"
                 class="{{ request()->is('/') ? 'active' : '' }}">
                Beranda
              </a>
            </li>

            <li>
              <a href="{{ url('kontak') }}"
                 class="{{ request()->is('kontak') ? 'active' : '' }}">
                Kontak
              </a>
            </li>

            <li>
              <a href="{{ url('tentang') }}"
                 class="{{ request()->is('tentang') ? 'active' : '' }}">
                Tentang
              </a>
            </li>

            <li>
              <a href="{{ url('jelajah') }}"
                 class="{{ request()->is('jelajah') ? 'active' : '' }}">
                Jelajah
              </a>
            </li>

            @auth
              <li>
                <a href="{{ url('riwayat_buku') }}">Riwayat</a>
              </li>

              <li class="nav-user">
                <a href="javascript:void(0)" class="user-toggle">
                  {{ Auth::user()->name }}
                  <i class="fa fa-angle-down"></i>
                </a>

                <ul class="user-dropdown">
                  <li>
                    <a href="{{ url('/profile') }}" class="profile-link">
                      Profile
                    </a>
                  </li>

                  <li>
                    <form method="POST" action="{{ route('logout') }}">
                      @csrf
                      <button type="submit" class="logout-btn">
                        Logout
                      </button>
                    </form>
                  </li>
                </ul>
              </li>
            @else
              <li><a href="{{ route('login') }}">Login</a></li>
            @endauth

          </ul>

          <a class="menu-trigger">
            <span>Menu</span>
          </a>

        </nav>
      </div>
    </div>
  </div>
</header>

<style>
.nav-user {
  position: relative;
}

.user-toggle {
  display: flex;
  align-items: center;
  gap: 6px;
  cursor: pointer;
}

.user-dropdown {
  position: absolute;
  top: 100%;
  right: 0;
  background: #1f2122;
  border-radius: 12px;
  min-width: 160px;
  padding: 6px 0;
  display: none;
  box-shadow: 0 10px 30px rgba(0,0,0,.35);
}

.user-dropdown li {
  margin: 0;
}

/* PROFILE LINK */
.profile-link {
  display: block;
  width: 100%;
  color: #fff;
  padding: 10px 18px;
  font-size: 14px;
  text-decoration: none;
}

.profile-link:hover {
  background: rgba(255,255,255,.08);
}

/* LOGOUT BUTTON */
.logout-btn {
  width: 100%;
  background: transparent;
  border: none;
  color: #fff;
  padding: 10px 18px;
  text-align: left;
  font-size: 14px;
  cursor: pointer;
}

.logout-btn:hover {
  background: rgba(255,255,255,.08);
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function () {
  const toggle = document.querySelector('.user-toggle');
  const dropdown = document.querySelector('.user-dropdown');

  toggle.addEventListener('click', function (e) {
    e.stopPropagation();
    dropdown.style.display =
      dropdown.style.display === 'block' ? 'none' : 'block';
  });

  document.addEventListener('click', function () {
    dropdown.style.display = 'none';
  });
});
</script>
