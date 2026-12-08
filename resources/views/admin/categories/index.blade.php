
@extends('layout.admin')

@section('content')

    <!-- Header Halaman -->
    <div class="row page-titles mx-0">
        <div class="col-sm-6 p-md-0">
            <h3>Kategori Buku</h3>
            <p class="mb-0 text-muted">
                Kelola kategori koleksi buku perpustakaan.
            </p>
        </div>

        <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
            <a href="{{ route('categories.create') }}" class="btn btn-primary">
                <i class="fa fa-plus mr-2"></i>
                Tambah Kategori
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

    <!-- Tabel Kategori -->
    <div class="row">
        <div class="col-12">
            <div class="card">

                <div class="card-header">
                    <h4 class="card-title">
                        <i class="fa fa-tags mr-2 text-primary"></i>
                        Daftar Kategori Buku
                    </h4>
                </div>

                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped verticle-middle">

                            <thead class="thead-light">
                                <tr>
                                    <th width="80">No</th>
                                    <th>Nama Kategori</th>
                                    <th width="180">Jumlah Buku</th>
                                    <th width="150">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($categories as $category)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>

                                        <td>
                                            <strong>{{ $category->name }}</strong>
                                        </td>

                                        <td>0</td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <a href="{{ route('categories.edit', $category->id) }}"
                                                   class="btn btn-warning btn-sm mr-1"
                                                   title="Edit Kategori">
                                                    <i class="fa fa-pencil"></i>
                                                </a>

                                                <form action="{{ route('categories.destroy', $category->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="btn btn-danger btn-sm"
                                                            title="Hapus Kategori">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4">
                                            <i class="fa fa-tags fa-2x text-muted mb-2"></i>
                                            <p class="mb-0">
                                                Belum ada data kategori.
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
