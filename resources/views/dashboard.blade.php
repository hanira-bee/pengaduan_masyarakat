@extends('layouts.app')

@section('title')
    Kelola Pengaduan
@endsection

@section('content')
    <div>
        <div class="container">
            {{-- pesan sukses --}}
            @if ($message = Session::get('success'))
                <div class="alert alert-success alert-dismissible fade-show" role="alert">
                    {{ $message }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            @endif
            
            {{-- tabel pengaduan --}}
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title my-2">Kelola Pengaduan</h4>
                </div>

                <div class="card-body">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Pelapor</th>
                                <th>Judul Pengaduan</th>
                                <th>tgl Lapor</th>
                                <th>Status Laporan</th>
                                <th>Lokasi</th>
                                <th>Kategori</th>
                                <th>Deskripsi</th>
                                <th>Lampiran</th>
                                <th>Admin</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($pengaduan as $index => $item)
                                <tr>
                                    <td> {{ $index + 1 }} </td>
                                    <td> {{ $item->nama_pengguna }}</td>
                                    <td> {{ $item->judul_pengaduan }}</td>
                                    <td> {{ $item->tgl_lapor }}</td>
                                    <td> {{ $item->status_laporan }}</td>
                                    <td> {{ $item->lokasi }}</td>
                                    <td> {{ $item->kategori }}</td>
                                    <td> {{ $item->deskripsi }}</td>
                                    <td> {{ $item->lampiran }}</td>
                                    <td> {{ $item->admin->nama ?? 'Belum di proses' }}</td>
                                    <td>
                                        <div>
                                            <a href="{{ route('dashboard.edit', $item->id) }}"
                                                class="btn btn-warning mb-2">edit</a>
                                            <form action="{{ route('dashboard.destroy', $item->id) }}" method="POST"
                                                onsubmit="return confirm('Yakin ingin menghapus data ini?')">

                                                @csrf
                                                @method('DELETE')

                                                <button type="submit" class="btn btn-danger">Delete</button>
                                            </form>

                                        </div>

                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
@endsection
