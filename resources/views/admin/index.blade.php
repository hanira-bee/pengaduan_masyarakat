@extends('layouts.app')

@section('title')
    Kelola Admin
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

            <a href="{{ route('admin.create') }}" class="btn btn-primary mb-2" role="button" data-bs-toggle="button">Tambah Admin</a>

            {{-- tabel pengaduan --}}
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title my-2">Kelola Admin</h4>
                </div>

                <div class="card-body">
                    <table class="table table-bordered table-hover">
                        <thead>
                            <tr>
                                <th>No</th>
                                <th>Nama</th>
                                <th>Email</th>
                                <th>Password</th>
                                <th>Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($admin as $index => $item)
                                <tr>
                                    <td> {{ $index + 1 }} </td>
                                    <td> {{ $item->nama }}</td>
                                    <td> {{ $item->email }}</td>
                                    <td> {{ $item->password }}</td>
                                    <td>
                                        <div>
                                            <a href="{{ route('admin.edit', $item->id) }}"
                                                class="btn btn-warning mb-2">edit</a>
                                            <form action="{{ route('admin.destroy', $item->id) }}" method="POST"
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
