@extends('layouts.app')

@section('title')
    Edit Pengaduan Masyarakat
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

            {{-- EDIT PENGADUAN --}}
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title my-2">Edit Pengaduan</h4>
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

                    <form action="{{ route('pengaduan.update', $pengaduans->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="form-group my-2">
                            <label for="admin_id">Admin yg memproses pengaduan</label>
                            <select name="admin_id" id="admin_id" class="form-control">
                                <option value="">Pilih Admin</option>
                                @foreach ($admins as $admin)
                                    <option value="{{ $admin->id }}" {{ old('admin_id', $pengaduans->admin_id) == $admin->id ? 'selected' : ''}}>
                                        {{ $admin->nama }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="form-group my-2 ">
                            <label for="nama_pengguna" class="form-label">Nama Pengguna</label>
                            <input type="text" class="form-control" id="nama_pengguna" name="nama_pengguna"
                                placeholder="Masukkan nama anda..."
                                value="{{ old('nama_pengguna', $pengaduans->nama_pengguna) }}" required autofocus>
                        </div>

                        <div class="form-group my-2">
                            <label for="judul_pengaduan" class="form-label">Judul Pengaduan</label>
                            <input type="text" class="form-control" id="judul_pengaduan" name="judul_pengaduan"
                                placeholder="Masukkan judul pengaduan anda..."
                                value="{{ old('judul_pengaduan', $pengaduans->judul_pengaduan) }}" required autofocus>
                        </div>

                        <div class="form-group my-2">
                            <label for="tgl_lapor" class="form-label">Tanggal Lapor</label>
                            <input type="date" class="form-control" id="tgl_lapor" name="tgl_lapor"
                                value="{{ old('tgl_lapor', $pengaduans->tgl_lapor) }}" required autofocus>
                        </div>

                        <div class="form-group my-2">
                            <label for="kategori" class="form-label">Kategori</label>
                            <select class="form-control" id="kategori" name="kategori" required autofocus>
                                <option value="">Pilih Kategori</option>
                                <option value="fasilitas_rusak"
                                    {{ old('kategori', $pengaduans->kategori) == 'fasilitas_rusak' ? 'selected' : '' }}>
                                    Fasilitas Rusak</option>
                                <option value="kebersihan"
                                    {{ old('kategori', $pengaduans->kategori) == 'kebersihan' ? 'selected' : '' }}>
                                    Kebersihan</option>
                                <option value="jalan_rusak"
                                    {{ old('kategori', $pengaduans->kategori) == 'jalan_rusak' ? 'selected' : '' }}>Jalan
                                    Rusak</option>
                                <option value="lainnya"
                                    {{ old('kategori', $pengaduans->kategori) == 'lainnya' ? 'selected' : '' }}>Lainnya
                                </option>
                            </select>
                        </div>

                        <div class="form-group my-2">
                            <label for="status_laporan" class="form-label">Status Laporan</label>
                            <select name="status_laporan" id="status_laporan" class="form-control">
                                <option value="diterima" {{ old('status_laporan', $pengaduans->status_laporan) == 'diterima' ? 'selected' : '' }}>Diterima</option>
                                <option value="proses" {{ old('status_laporan', $pengaduans->status_laporan) == 'proses' ? 'selected' : '' }}>Proses</option>
                                <option value="selesai" {{ old('status_laporan', $pengaduans->status_laporan) == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                <option value="ditolak" {{ old('status_laporan', $pengaduans->status_laporan) == 'ditolak' ? 'selected' : '' }}>Ditolak</option>
                            </select>
                        </div>


                        <div class="form-group my-2">
                            <label for="lokasi" class="form-label">Lokasi</label>
                            <input type="url" class="form-control" id="lokasi" name="lokasi"
                                placeholder="Masukkan lokasi pengaduan anda atau link url gmaps..."
                                value="{{ old('lokasi', $pengaduans->lokasi) }}" required autofocus>
                        </div>

                        <div class="form-group my-2">
                            <label for="deskripsi" class="form-label">Deskripsi</label>
                            <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3"
                                placeholder="Masukkan deskripsi pengaduan anda..." required autofocus>{{ old('deskripsi', $pengaduans->deskripsi) }}</textarea>
                        </div>

                        <div class="form-group my-2">
                            <label for="lampiran" class="form-label">Lampiran</label>
                            <input type="file" class="form-control" id="lampiran" name="lampiran"
                                value="{{ old('lampiran', $pengaduans->lampiran) }}" autofocus>
                            <p>
                                File saat ini: <a href="{{ asset('storage/lampiran/' . $pengaduans->lampiran) }}" target="_blank">
                                {{ $pengaduans->lampiran  }}</a>
                            </p>
                        </div>

                        <div class="my-2 d-flex justify-content-between">
                            <a href="{{ route('pengaduan') }}" class="btn btn-secondary">Kembali</a>
                            <button class="btn btn-primary" type="submit">Simpan Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
