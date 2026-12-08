
@extends('layout.admin')

@section('content')

    <!-- Header Halaman -->
    <div class="row page-titles mx-0">
        <div class="col-sm-6 p-md-0">
            <h3>Manajemen User</h3>
            <p class="mb-0 text-muted">
                Kelola akun pengguna dan hak akses sistem perpustakaan.
            </p>
        </div>

        <div class="col-sm-6 p-md-0 d-flex justify-content-sm-end mt-2 mt-sm-0">
            <a href="{{ route('users.create') }}" class="btn btn-primary">
                <i class="fa fa-plus mr-2"></i>
                Tambah User
            </a>
        </div>
    </div>

    <!-- Notifikasi -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    <!-- Daftar User -->
    <div class="row">
        <div class="col-12">
            <div class="card">

                <div class="card-header">
                    <h4 class="card-title">
                        <i class="fa fa-users mr-2 text-primary"></i>
                        Daftar Pengguna Sistem
                    </h4>
                </div>

                <div class="card-body">

                    <!-- Tabel User -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped verticle-middle">

                            <thead class="thead-light">
                                <tr>
                                    <th width="80">No</th>
                                    <th>Nama</th>
                                    <th>Email</th>
                                    <th width="150">Role</th>
                                    <th width="150">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($users as $user)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>

                                        <td>
                                            <strong>{{ $user->name }}</strong>
                                            @if($user->id === Auth::id())
                                                <span class="badge badge-info ml-1">
                                                    Anda
                                                </span>
                                            @endif
                                        </td>

                                        <td>{{ $user->email }}</td>

                                        <td>
                                            @if($user->role == 'admin')
                                                <span class="badge badge-primary">
                                                    Admin
                                                </span>
                                            @else
                                                <span class="badge badge-success">
                                                    Employer
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">

                                                <a href="{{ route('users.edit', $user->id) }}"
                                                   class="btn btn-warning btn-sm mr-1"
                                                   title="Edit User">
                                                    <i class="fa fa-pencil"></i>
                                                </a>

                                                @if($user->id !== Auth::id())
                                                    <form action="{{ route('users.destroy', $user->id) }}"
                                                          method="POST"
                                                          onsubmit="return confirm('Yakin ingin menghapus user ini?')">
                                                        @csrf
                                                        @method('DELETE')

                                                        <button type="submit"
                                                                class="btn btn-danger btn-sm"
                                                                title="Hapus User">
                                                            <i class="fa fa-trash"></i>
                                                        </button>
                                                    </form>
                                                @endif

                                            </div>
                                        </td>
                                    </tr>

                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4">
                                            <i class="fa fa-users fa-2x text-muted mb-2"></i>
                                            <p class="mb-0">
                                                Belum ada data user.
                                            </p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>

@endsection
