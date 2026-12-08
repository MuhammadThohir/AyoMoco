
@extends('layout.admin')

@section('content')

    <!-- Judul Halaman -->
    <div class="row page-titles mx-0">
        <div class="col-sm-6 p-md-0">
            <h3>Manajemen Buku</h3>
            <p class="mb-0 text-muted">
                Kelola data koleksi buku perpustakaan.
            </p>
        </div>

        <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
            <a href="{{ route('books.create') }}" class="btn btn-primary">
                <i class="fa fa-plus mr-2"></i> Tambah Buku
            </a>
        </div>
    </div>

    <!-- Pesan Notifikasi -->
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

    <!-- Tabel Data Buku -->
    <div class="row">
        <div class="col-12">
            <div class="card">

                <div class="card-header">
                    <h4 class="card-title">
                        <i class="fa fa-book mr-2 text-primary"></i>
                        Daftar Koleksi Buku
                    </h4>
                </div>

                <div class="card-body">

                    <!-- Form Pencarian -->
                    <form action="{{ route('books.index') }}"
                          method="GET"
                          class="mb-4">

                        <div class="row">
                            <div class="col-md-6 col-lg-5">
                                <div class="input-group">
                                    <input type="text"
                                           name="search"
                                           class="form-control"
                                           placeholder="Cari judul, penulis, atau ISBN..."
                                           value="{{ request('search') }}">

                                    <div class="input-group-append">
                                        <button type="submit" class="btn btn-primary">
                                            <i class="fa fa-search"></i>
                                            Cari
                                        </button>
                                    </div>
                                </div>
                            </div>

                            <div class="col-md-2 mt-2 mt-md-0">
                                <a href="{{ route('books.index') }}"
                                   class="btn btn-secondary">
                                    Reset
                                </a>
                            </div>
                        </div>
                    </form>

                    <!-- Tabel Buku -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped verticle-middle">

                            <thead class="thead-light">
                                <tr>
                                    <th width="5%">No</th>
                                    <th>ISBN</th>
                                    <th>Judul Buku</th>
                                    <th>Kategori</th>
                                    <th>Penulis</th>
                                    <th width="8%">Stok</th>
                                    <th width="12%">Tersedia</th>
                                    <th width="15%">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($books as $book)
                                    <tr>
                                        <td>
                                            {{ $books->firstItem() + $loop->index }}
                                        </td>

                                        <td>{{ $book->isbn }}</td>

                                        <td>
                                            <strong>{{ $book->title }}</strong>
                                        </td>

                                        <td>{{ $book->category->name ?? '-' }}</td>

                                        <td>{{ $book->author }}</td>

                                        <td>{{ $book->stock }}</td>

                                        <td>
                                            @if($book->available_stock > 0)
                                                <span class="badge badge-success">
                                                    {{ $book->available_stock }}
                                                </span>
                                            @else
                                                <span class="badge badge-danger">
                                                    0
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            <div class="d-flex align-items-center">
                                                <a href="{{ route('books.edit', $book->id) }}"
                                                   class="btn btn-warning btn-sm mr-1"
                                                   title="Edit Buku">
                                                    <i class="fa fa-pencil"></i>
                                                </a>

                                                <form action="{{ route('books.destroy', $book->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin menghapus buku ini?')">
                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="btn btn-danger btn-sm"
                                                            title="Hapus Buku">
                                                        <i class="fa fa-trash"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4">
                                            <i class="fa fa-book fa-2x text-muted mb-2"></i>
                                            <p class="mb-0">
                                                Belum ada data buku.
                                            </p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-3">
                        {{ $books->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>

@endsection
