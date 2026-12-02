@extends('layouts.app')

@section('title', 'Tambah Data Lembaga Penyalur')

@section('content')
<div class="container mt-5 mb-5">
    <div class="row">
        <div class="col-md-12">
            <div class="card border-0 shadow rounded">
                <div class="card-body">
                    <h4 class="mb-4">Tambah Data Lembaga Penyalur</h4>

                    <form action="{{ route('penyalurs.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <div class="mb-3">
                            <label>Gambar / Logo</label>
                            <input type="file" name="image" class="form-control">
                        </div>

                        <div class="mb-3">
                            <label>Nama Lembaga</label>
                            <input type="text" name="nama_lembaga" class="form-control"
                                value="{{ old('nama_lembaga') }}" placeholder="Masukkan nama lembaga">
                        </div>

                        <div class="mb-3">
                            <label>Bidang</label>
                            <input type="text" name="bidang" class="form-control"
                                value="{{ old('bidang') }}" placeholder="Masukkan bidang lembaga">
                        </div>

                        <div class="mb-3">
                            <label>Alamat</label>
                            <textarea name="alamat" class="form-control" rows="3"
                                placeholder="Masukkan alamat lembaga">{{ old('alamat') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label>Kontak</label>
                            <input type="text" name="kontak" class="form-control"
                                value="{{ old('kontak') }}" placeholder="Masukkan nomor kontak">
                        </div>

                        <hr class="my-4">

                        <h5 class="mb-3">Informasi PIC Lapangan</h5>

                        <div class="mb-3">
                            <label>Nama PIC Lapangan</label>
                            <input type="text" name="nama_pic" class="form-control"
                                value="{{ old('nama_pic') }}" placeholder="Masukkan nama PIC">
                        </div>

                        <div class="mb-3">
                            <label>Kontak PIC</label>
                            <input type="text" name="kontak_pic" class="form-control"
                                value="{{ old('kontak_pic') }}" placeholder="Masukkan nomor kontak PIC">
                        </div>

                        <div class="mb-3">
                            <label>Jabatan PIC</label>
                            <input type="text" name="jabatan_pic" class="form-control"
                                value="{{ old('jabatan_pic') }}" placeholder="Masukkan jabatan PIC">
                        </div>

                        <div class="d-flex gap-2 mt-4">
                            <button type="submit" class="btn btn-primary">Simpan</button>
                            <a href="{{ route('penyalurs.index') }}" class="btn btn-secondary">Kembali</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
