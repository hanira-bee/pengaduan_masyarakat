@extends('layouts.app')

@section('title')
    Edit Data Admin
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

            {{-- EDIT ADMIN --}}
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="card-title my-2">Edit Admin</h4>
                </div>
                <div class="card-body">
                    {{-- pesan eror --}}
                     @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('admin.update', $admins->id) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="form-group my-2 ">
                            <label for="nama" class="form-label">Nama Admin</label>
                            <input type="text" class="form-control" id="nama" name="nama"
                                placeholder="Masukkan nama admin baru..."
                                value="{{ old('nama', $admins->nama) }}" required autofocus>
                        </div>

                        <div class="form-group my-2">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" class="form-control" id="email" name="email"
                                placeholder="email@gmail.com"
                                value="{{ old('email', $admins->email) }}" required autofocus>
                        </div>

                        <div class="form-group my-2">
                            <label for="password" class="form-label">password</label>
                            <input type="password" class="form-control" id="password" name="password"
                                value="{{ old('password', $admins->password) }}" required autofocus>
                        </div>

                        <div class="my-2 d-flex justify-content-between">
                            <a href="{{ route('admin.index') }}" class="btn btn-secondary">Kembali</a>
                            <button class="btn btn-primary" type="submit">Simpan Data</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
