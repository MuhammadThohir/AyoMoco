
@extends('layout.admin')

@section('content')

    <!-- Header Halaman -->
    <div class="row page-titles mx-0">
        <div class="col-sm-6 p-md-0">
            <div class="welcome-text">
                <h4>Data Peminjaman</h4>
                <p class="mb-0 text-muted">
                    Kelola transaksi peminjaman buku perpustakaan.
                </p>
            </div>
        </div>

        <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
            <a href="{{ route('loans.create') }}" class="btn btn-primary">
                <i class="fa fa-plus mr-2"></i>
                Tambah Peminjaman
            </a>
        </div>
    </div>

    <!-- Pesan Sukses -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    <!-- Pesan Error -->
    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <strong>Terjadi kesalahan:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- Daftar Peminjaman -->
    <div class="row">
        <div class="col-12">
            <div class="card">

                <div class="card-header">
                    <h4 class="card-title">
                        <i class="fa fa-book mr-2 text-primary"></i>
                        Daftar Peminjaman Buku
                    </h4>
                </div>

                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped verticle-middle">

                            <thead class="thead-light">
                                <tr>
                                    <th>No</th>
                                    <th>Kode Peminjaman</th>
                                    <th>Nama Anggota</th>
                                    <th>Tanggal Pinjam</th>
                                    <th>Jatuh Tempo</th>
                                    <th>Jumlah Buku</th>
                                    <th>Status</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($loans as $loan)
                                    <tr>
                                        <td>
                                            {{ $loop->iteration + ($loans->currentPage() - 1) * $loans->perPage() }}
                                        </td>

                                        <td>
                                            <strong>{{ $loan->loan_code }}</strong>
                                        </td>

                                        <td>
                                            {{ $loan->member->name ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $loan->loan_date->format('d-m-Y') }}
                                        </td>

                                        <td>
                                            {{ $loan->due_date->format('d-m-Y') }}
                                        </td>

                                        <td>
                                            {{ $loan->details->sum('quantity') }} buku
                                        </td>

                                        <td>
                                            @if($loan->status == 'pending')
                                                <span class="badge badge-warning">Menunggu</span>
                                            @elseif($loan->status == 'approved')
                                                <span class="badge badge-success">Disetujui</span>
                                            @elseif($loan->status == 'rejected')
                                                <span class="badge badge-danger">Ditolak</span>
                                            @elseif($loan->status == 'completed')
                                                <span class="badge badge-info">Selesai</span>
                                            @endif
                                        </td>

                                        <td>
                                            @if($loan->status == 'pending')
                                                <div class="d-flex align-items-center">

                                                    <form action="{{ route('loans.approve', $loan->id) }}"
                                                          method="POST"
                                                          class="mr-1"
                                                          onsubmit="return confirm('Setujui peminjaman ini?')">
                                                        @csrf
                                                        @method('PATCH')

                                                        <button type="submit"
                                                                class="btn btn-success btn-sm"
                                                                title="Setujui">
                                                            <i class="fa fa-check"></i>
                                                        </button>
                                                    </form>

                                                    <form action="{{ route('loans.reject', $loan->id) }}"
                                                          method="POST"
                                                          onsubmit="return confirm('Tolak peminjaman ini?')">
                                                        @csrf
                                                        @method('PATCH')

                                                        <button type="submit"
                                                                class="btn btn-danger btn-sm"
                                                                title="Tolak">
                                                            <i class="fa fa-times"></i>
                                                        </button>
                                                    </form>

                                                </div>
                                            @else
                                                <span class="text-muted">Tidak ada aksi</span>
                                            @endif
                                        </td>
                                    </tr>

                                    <!-- Detail Buku -->
                                    <tr>
                                        <td colspan="8" class="bg-light">
                                            <strong>
                                                <i class="fa fa-book mr-1 text-primary"></i>
                                                Daftar Buku:
                                            </strong>

                                            @forelse($loan->details as $detail)
                                                <span class="d-inline-block mr-3 mt-1">
                                                    {{ $detail->book->title ?? 'Buku tidak ditemukan' }}
                                                    <span class="badge badge-secondary">
                                                        {{ $detail->quantity }} buku
                                                    </span>
                                                </span>
                                            @empty
                                                <span class="text-muted">
                                                    Tidak ada detail buku.
                                                </span>
                                            @endforelse
                                        </td>
                                    </tr>

                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center py-4">
                                            <i class="fa fa-book fa-3x text-muted mb-3"></i>
                                            <h5>Belum Ada Data Peminjaman</h5>
                                            <p class="text-muted">
                                                Silakan tambahkan transaksi peminjaman buku.
                                            </p>
                                            <a href="{{ route('loans.create') }}"
                                               class="btn btn-primary">
                                                <i class="fa fa-plus mr-2"></i>
                                                Tambah Peminjaman
                                            </a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-3">
                        {{ $loans->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>

@endsection
