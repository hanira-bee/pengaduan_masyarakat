@extends('layouts.app')

@section('title')
    Pengaduan Masyarakat
@endsection

@section('content')
    <div>
        <div class="container">
            {{-- pesan sukses --}}
            @if ($message = Session::get('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ $message }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif

            {{-- PENGADUAN --}}
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title my-2">Isi Pengaduan Disini</h4>
                </div>
                <div class="card-body">
                    {{-- pesan eror --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->keys() as $field)
                                    <li>Kolom bermasalah: <strong>{{ $field }}</strong></li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('pengaduan.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        <div class="form-group my-2 ">
                            <label for="nama_pengguna" class="form-label">Nama</label>
                            <input type="text" class="form-control"
                                id="nama_pengguna" name="nama_pengguna" placeholder="Masukkan nama anda..."
                                value="{{ old('nama_pengguna') }}" required autofocus>
                        </div>

                        <div class="form-group my-2">
                            <label for="judul_pengaduan" class="form-label">Judul Pengaduan</label>
                            <input type="text" class="form-control" id="judul_pengaduan" name="judul_pengaduan"
                                placeholder="Masukkan judul pengaduan anda..." value="{{ old('judul_pengaduan') }}" required
                                autofocus>
                        </div>

                        <div class="form-group my-2">
                            <label for="tgl_lapor" class="form-label">Tanggal Lapor</label>
                            <input type="date" class="form-control" id="tgl_lapor" name="tgl_lapor"
                                value="{{ old('tgl_lapor') }}" required autofocus>
                        </div>

                        <div class="form-group my-2">
                            <label for="kategori" class="form-label">Kategori</label>
                            <select class="form-control" id="kategori" name="kategori" required autofocus>
                                <option value="">Pilih Kategori</option>
                                <option value="fasilitas_rusak">Fasilitas Rusak</option>
                                <option value="kebersihan">Kebersihan</option>
                                <option value="jalan_rusak">Jalan Rusak</option>
                                <option value="lainnya">Lainnya</option>
                            </select>
                        </div>

                        <div class="form-group my-2">
                            <label for="status_laporan" class="form-label" hidden>Status Laporan</label>
                            <select name="status_laporan" id="status_laporan" class="form-control" hidden>
                                <option value="diterima" selected>Diterima</option>
                                <option value="proses">Proses</option>
                                <option value="selesai">Selesai</option>
                                <option value="ditolak">Ditolak</option>
                            </select>
                        </div>


                        <div class="form-group my-2">
                            <label for="lokasi" class="form-label">Lokasi</label>
                            <input type="url" class="form-control" id="lokasi" name="lokasi"
                                placeholder="Masukkan lokasi pengaduan anda atau link url gmaps..."
                                value="{{ old('lokasi') }}" required autofocus>
                        </div>

                        <div class="form-group my-2">
                            <label for="deskripsi" class="form-label">Deskripsi</label>
                            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"
                                placeholder="Masukkan deskripsi pengaduan anda..." required autofocus>{{ old('deskripsi') }}</textarea>
                        </div>

                        <div class="form-group my-2">
                            <label for="lampiran" class="form-label">Lampiran</label>
                            <input type="file" class="form-control" id="lampiran" name="lampiran"
                                value="{{ old('lampiran') }}" required autofocus>
                        </div>

                        <div class="my-2 d-flex justify-content-between">
                            <button class="btn btn-primary" type="submit">Simpan Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
