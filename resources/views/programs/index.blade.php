<!DOCTYPE html>
<html lang="id">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Peduli Sosial</title>
    <link
      rel="stylesheet"
      href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css"
      crossorigin="anonymous"
    />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" />
    <link rel="stylesheet" href="{{ asset('style.css') }}" type="text/css" />
  </head>
  <body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
      <div class="container">
        <a class="navbar-brand" href="{{ url('/') }}">
          <img src="{{ asset('Peduli_Sosial.png') }}" alt="Logo" height="60" />
        </a>
        <button
          class="navbar-toggler"
          type="button"
          data-toggle="collapse"
          data-target="#navbarSupportedContent"
        >
          <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="navbarSupportedContent">
          <ul class="navbar-nav mr-auto">
            <li class="nav-item active"><a class="nav-link" href="{{ url('/') }}">Home</a></li>
            <li class="nav-item"><a class="nav-link" href="#">About</a></li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-toggle="dropdown">
                Partner
              </a>
              <div class="dropdown-menu">
                <a class="dropdown-item" href="#">Mitra</a>
                <a class="dropdown-item" href="#">Lembaga</a>
                <div class="dropdown-divider"></div>
                <a class="dropdown-item" href="#">Donatur</a>
              </div>
            </li>
            <li class="nav-item"><a class="nav-link" href="#">Kontak Kami</a></li>
            <li class="nav-item">
              <a class="nav-link text-warning font-weight-bold" href="{{ url('/programs') }}">
                <i class="fas fa-cog"></i> Kelola Program
              </a>
            </li>
          </ul>
          <form class="form-inline my-2 my-lg-0">
            <input class="form-control mr-sm-2" type="search" placeholder="Cari program..." />
            <button class="btn btn-outline-success my-2 my-sm-0" type="submit">Cari</button>
          </form>
        </div>
      </div>
    </nav>

    <!-- Jumbotron Deskripsi -->
    <div class="container my-4">
      <div class="jumbotron">
        <h1 class="display-4 font-weight-bold">Selamat Datang di Peduli Sosial</h1>
        <p class="lead">
          Mari meningkatkan kepedulian kita ke level masyarakat. Dunia akan jauh lebih baik melalui kerja-kerja kolektif.
        </p>
        <hr class="my-4 bg-light" />
        <p>
          Platform ini hadir sebagai ruang bersama untuk memperjuangkan keadilan sosial, kemanusiaan, dan keberlanjutan lingkungan.
        </p>
        <p class="lead mb-0">
          <a class="btn btn-primary btn-lg" href="#" role="button">Pelajari Lebih Lanjut</a>
        </p>
      </div>
    </div>

    <!-- Carousel Kategori Bantuan -->
    <div class="container my-5">
      <h2 class="text-center font-weight-bold mb-4">Kategori Bantuan</h2>
      <div id="carouselExampleControls" class="carousel slide custom-carousel" data-ride="carousel">
        <ol class="carousel-indicators">
          <li data-target="#carouselExampleControls" data-slide-to="0" class="active"></li>
          <li data-target="#carouselExampleControls" data-slide-to="1"></li>
          <li data-target="#carouselExampleControls" data-slide-to="2"></li>
        </ol>

        <div class="carousel-inner">
          <div class="carousel-item active">
            <img class="d-block w-100 carousel-img" src="{{ asset('Carousel1.webp') }}" alt="Bencana Darurat" />
            <div class="carousel-caption d-none d-md-block">
              <h5>Kategori Bencana Darurat</h5>
              <p>Bantuan cepat dan efektif kepada korban bencana darurat di seluruh Indonesia.</p>
            </div>
          </div>
          <div class="carousel-item">
            <img class="d-block w-100 carousel-img" src="{{ asset('carousel2.jpg') }}" alt="Sosial Ekonomi" />
            <div class="carousel-caption d-none d-md-block">
              <h5>Kategori Sosial Ekonomi</h5>
              <p>Meningkatkan kesejahteraan ekonomi masyarakat yang membutuhkan.</p>
            </div>
          </div>
          <div class="carousel-item">
            <img class="d-block w-100 carousel-img" src="{{ asset('carousel3.jpg') }}" alt="Peduli Disabilitas" />
            <div class="carousel-caption d-none d-md-block">
              <h5>Kategori Peduli Disabilitas</h5>
              <p>Mendukung komunitas disabilitas agar mandiri dan berdaya.</p>
            </div>
          </div>
        </div>

        <a class="carousel-control-prev" href="#carouselExampleControls" role="button" data-slide="prev">
          <span class="carousel-control-prev-icon"></span>
        </a>
        <a class="carousel-control-next" href="#carouselExampleControls" role="button" data-slide="next">
          <span class="carousel-control-next-icon"></span>
        </a>
      </div>
    </div>

    <!-- Program Bantuan dari Database -->
    <div class="container my-5 program-section">
      <h2 class="text-center font-weight-bold mb-4">Program Bantuan Mendesak</h2>
      <div class="row justify-content-center">
        
        @forelse($programs as $program)
          <div class="col-12 col-sm-6 col-lg-3 mb-4 d-flex align-items-stretch">
            <div class="card shadow-sm w-100">
              <img src="{{ asset($program->gambar) }}" class="card-img-top" alt="{{ $program->judul }}" />
              <div class="card-body d-flex flex-column">
                <h5 class="card-title font-weight-bold" style="font-size: 1.05rem;">
                  {{ $program->judul }}
                </h5>
                <p class="card-text small text-muted flex-grow-1">
                  {{ $program->deskripsi }}
                </p>
                <div class="mb-2">
                  <small class="text-muted">Terkumpul:</small>
                  <strong class="text-success small d-block">
                    Rp {{ number_format($program->dana_terkumpul, 0, ',', '.') }}
                  </strong>
                </div>
                <a href="#" class="btn btn-primary btn-sm btn-block mt-auto">Donasi Sekarang</a>
              </div>
            </div>
          </div>
        @empty
          <div class="col-12 text-center text-muted">
            <p>Belum ada program bantuan di database.</p>
          </div>
        @endforelse

      </div>
    </div>

    <!-- Target Bantuan Keseluruhan -->
    <div class="container text-center my-5 py-3">
      <p class="text-muted text-uppercase mb-1 small font-weight-bold" style="letter-spacing: 1px;">
        Total Dana Terkumpul
      </p>
      <h2 class="display-4 font-weight-bold text-success mb-0">
        Rp 17.600.000
      </h2>
      <p class="h5 text-secondary font-weight-normal mt-2 mb-3">
        dari target <strong>Rp 70.000.000</strong>
      </p>
      <p class="text-muted">
        <span class="mr-3">⏱ <strong>12 Hari</strong> Lagi</span>
        <span>👥 <strong>142</strong> Donatur</span>
      </p>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-light pt-4 pb-2 border-top border-warning">
      <div class="container border-bottom border-secondary pb-4 mb-4">
        <div class="row text-center text-md-left">
          <div class="col-md-4 mb-3 mb-md-0 d-flex align-items-center justify-content-center justify-content-md-start">
            <div class="h3 mr-3 mb-0 text-warning"><i class="fas fa-hand-holding-heart"></i></div>
            <div>
              <h6 class="mb-0 font-weight-bold">Transparan & Terpercaya</h6>
              <small class="text-muted">Laporan donasi dapat diakses publik</small>
            </div>
          </div>
          <div class="col-md-4 mb-3 mb-md-0 d-flex align-items-center justify-content-center justify-content-md-start">
            <div class="h3 mr-3 mb-0 text-warning"><i class="fas fa-bolt"></i></div>
            <div>
              <h6 class="mb-0 font-weight-bold">Penyaluran Cepat</h6>
              <small class="text-muted">Bantuan langsung ke lokasi terdampak</small>
            </div>
          </div>
          <div class="col-md-4 d-flex align-items-center justify-content-center justify-content-md-start">
            <div class="h3 mr-3 mb-0 text-warning"><i class="fas fa-headset"></i></div>
            <div>
              <h6 class="mb-0 font-weight-bold">Layanan 24 Jam</h6>
              <small class="text-muted">Siap melayani pertanyaan Anda</small>
            </div>
          </div>
        </div>
      </div>

      <div class="container py-3">
        <div class="row">
          <div class="col-lg-4 col-md-6 mb-4">
            <img src="{{ asset('Peduli_Sosial.png') }}" alt="Logo Peduli Sosial" height="50" class="mb-3">
            <p class="small text-muted mb-2">Daftarkan akun untuk update program kebaikan:</p>

            {{-- Pesan Berhasil --}}
            @if(session('dbMessage'))
              <div class="alert alert-success py-2 small mb-2">
                {{ session('dbMessage') }}
              </div>
            @endif

            <form method="POST" action="{{ route('register.user') }}" class="footer-form">
              @csrf
              <div class="form-group mb-2">
                <input
                  type="email"
                  name="email"
                  class="form-control form-control-sm"
                  placeholder="Masukkan email..."
                  value="{{ old('email') }}"
                  required
                />
                @error('email')
                  <small class="text-danger font-weight-bold">{{ $message }}</small>
                @enderror
              </div>

              <div class="form-group mb-2">
                <input
                  type="password"
                  name="password"
                  class="form-control form-control-sm"
                  placeholder="Masukkan password..."
                  required
                />
                @error('password')
                  <small class="text-danger font-weight-bold">{{ $message }}</small>
                @enderror
              </div>

              <button type="submit" class="btn btn-primary btn-sm btn-block font-weight-bold">
                <i class="fas fa-user-plus mr-1"></i> Daftar Akun
              </button>
            </form>
          </div>

          <div class="col-lg-3 col-md-6 mb-4">
            <h6 class="text-uppercase font-weight-bold text-white mb-3">Bantuan</h6>
            <ul class="list-unstyled small">
              <li class="mb-2"><a href="#" class="text-muted">Cara Berdonasi</a></li>
              <li class="mb-2"><a href="#" class="text-muted">Metode Pembayaran</a></li>
              <li class="mb-2"><a href="#" class="text-muted">FAQ</a></li>
              <li class="mb-2"><a href="#" class="text-muted">Kebijakan Privasi</a></li>
            </ul>
          </div>

          <div class="col-lg-2 col-md-6 mb-4">
            <h6 class="text-uppercase font-weight-bold text-white mb-3">Peduli Sosial</h6>
            <ul class="list-unstyled small">
              <li class="mb-2"><a href="#" class="text-muted">Tentang Kami</a></li>
              <li class="mb-2"><a href="#" class="text-muted">Karir / Relawan</a></li>
              <li class="mb-2"><a href="#" class="text-muted">Kisah Dampak</a></li>
            </ul>
          </div>

          <div class="col-lg-3 col-md-6 mb-4">
            <h6 class="text-uppercase font-weight-bold text-white mb-3">Hubungi Kami</h6>
            <p class="small text-muted mb-1"><i class="fas fa-envelope mr-2"></i> kontak@pedulisosial.id</p>
            <p class="small text-muted mb-3"><i class="fab fa-whatsapp mr-2"></i> +62 812-3456-7890</p>
            <p class="small font-weight-bold mb-2">Ikuti Media Sosial:</p>
            <div class="h5">
              <a href="#" class="text-light mr-3"><i class="fab fa-instagram"></i></a>
              <a href="#" class="text-light mr-3"><i class="fab fa-tiktok"></i></a>
              <a href="#" class="text-light mr-3"><i class="fab fa-facebook"></i></a>
            </div>
          </div>
        </div>
      </div>

      <div class="bg-secondary py-2 mt-3">
        <div class="container text-center">
          <small class="text-light">Copyright &copy; 2026 Peduli Sosial. All rights reserved.</small>
        </div>
      </div>
    </footer>

    <!-- Bootstrap Scripts -->
    <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"></script>
  </body>
</html>