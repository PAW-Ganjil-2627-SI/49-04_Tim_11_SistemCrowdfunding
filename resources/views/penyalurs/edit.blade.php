
@extends('layouts.app')

@section('title', 'Edit Data Lembaga Penyalur')

@section('content')
<div class="container mt-5 mb-5">
    <div class="row">
        <div class="col-md-12">
            <div class="card border-0 shadow rounded">
                <div class="card-body">

                    <h4 class="mb-4">Edit Data Lembaga Penyalur</h4>

                    <form action="{{ route('penyalurs.update', $penyalur->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label>Gambar / Logo</label>
                            <input type="file" class="form-control @error('image') is-invalid @enderror" name="image">

                            @error('image')
                                <div class="text-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label>Nama Lembaga</label>
                            <input type="text" class="form-control @error('nama_lembaga') is-invalid @enderror"
                                name="nama_lembaga"
                                value="{{ old('nama_lembaga', $penyalur->nama_lembaga) }}"
                                placeholder="Masukkan Nama Lembaga">

                            @error('nama_lembaga')
                                <div class="text-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label>Bidang</label>
                            <input type="text" class="form-control @error('bidang') is-invalid @enderror"
                                name="bidang"
                                value="{{ old('bidang', $penyalur->bidang) }}"
                                placeholder="Masukkan Bidang Penyalur">

                            @error('bidang')
                                <div class="text-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label>Alamat</label>
                            <textarea class="form-control @error('alamat') is-invalid @enderror"
                                name="alamat" rows="4"
                                placeholder="Masukkan Alamat Lembaga">{{ old('alamat', $penyalur->alamat) }}</textarea>

                            @error('alamat')
                                <div class="text-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label>Kontak</label>
                            <input type="text" class="form-control @error('kontak') is-invalid @enderror"
                                name="kontak"
                                value="{{ old('kontak', $penyalur->kontak) }}"
                                placeholder="Masukkan Nomor Kontak">

                            @error('kontak')
                                <div class="text-danger mt-2">{{ $message }}</div>
                            @enderror
                        </div>

                        <hr class="my-4">

                        <h5 class="mb-3">Informasi PIC Lapangan</h5>

                        <div class="mb-3">
                            <label>Nama PIC Lapangan</label>
                            <input type="text" class="form-control"
                                name="nama_pic"
                                value="{{ old('nama_pic', $penyalur->nama_pic) }}"
                                placeholder="Masukkan Nama PIC">
                        </div>

                        <div class="mb-3">
                            <label>Kontak PIC</label>
                            <input type="text" class="form-control"
                                name="kontak_pic"
                                value="{{ old('kontak_pic', $penyalur->kontak_pic) }}"
                                placeholder="Masukkan Kontak PIC">
                        </div>

                        <div class="mb-3">
                            <label>Jabatan PIC</label>
                            <input type="text" class="form-control"
                                name="jabatan_pic"
                                value="{{ old('jabatan_pic', $penyalur->jabatan_pic) }}"
                                placeholder="Masukkan Jabatan PIC">
                        </div>

                        <div class="mt-4">
                            <button type="submit" class="btn btn-primary me-2">UPDATE</button>
                            <a href="{{ route('penyalurs.index') }}" class="btn btn-secondary">KEMBALI</a>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
