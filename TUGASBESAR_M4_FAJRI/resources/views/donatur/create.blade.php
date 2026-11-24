<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Donatur</title>

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark sticky-top">
        <div class="container-fluid">
            <a class="navbar-brand fw-bold" href="{{ url('/') }}">
                <img src="{{ asset('Peduli_Sosial.png') }}" alt="Logo" height="42">
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navContent">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="navContent">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ url('/') }}">Home</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#">About</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link text-warning fw-bold" href="{{ url('/programs') }}">
                            <i class="fas fa-cog"></i> Kelola Program
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Konten Tambah Donatur -->
    <div class="container">
        <div class="form-container">

            <h2>Tambah Data Donatur</h2>
            <p class="form-description">Silakan isi data donatur berikut.</p>

            @if ($errors->any())
                <div class="alert-error">
                    <ul>
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ $formAction }}" method="POST">
                @csrf

                <div class="form-group">
                    <label for="nama">Nama</label>
                    <input
                        type="text"
                        id="nama"
                        name="nama"
                        value="{{ old('nama') }}"
                        required
                    >
                    @error('nama')
                        <small class="error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="kontak">Kontak</label>
                    <input
                        type="text"
                        id="kontak"
                        name="kontak"
                        value="{{ old('kontak') }}"
                        required
                    >
                    @error('kontak')
                        <small class="error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="email">Email</label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                    >
                    @error('email')
                        <small class="error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-group">
                    <label for="tampilkan">Tampilkan</label>
                    <select id="tampilkan" name="tampilkan" required>
                        <option value="">-- Pilih --</option>
                        <option value="Ya" {{ old('tampilkan') == 'Ya' ? 'selected' : '' }}>
                            Ya
                        </option>
                        <option value="Tidak" {{ old('tampilkan') == 'Tidak' ? 'selected' : '' }}>
                            Tidak
                        </option>
                    </select>
                    @error('tampilkan')
                        <small class="error">{{ $message }}</small>
                    @enderror
                </div>

                <div class="form-actions">
                    <button type="submit" class="btn btn-primary">
                        Simpan
                    </button>

                    <a href="{{ $backRoute }}" class="btn btn-secondary">
                        Kembali
                    </a>
                </div>
            </form>

        </div>
    </div>

    <!-- Footer -->
    <footer class="bg-dark text-light pt-4 pb-3 mt-5 border-top border-warning border-3">
        <div class="container text-center">
            <small class="text-secondary">
                Copyright &copy; 2026 Peduli Sosial. All rights reserved.
            </small>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

</body>
</html>
