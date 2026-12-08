
@extends('layout.admin')

@section('content')

    <!-- Header Halaman -->
    <div class="row page-titles mx-0">
        <div class="col-sm-6 p-md-0">
            <h4>Data Pengembalian Buku</h4>
            <p class="mb-0 text-muted">
                Kelola transaksi pengembalian buku perpustakaan.
            </p>
        </div>

        <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
            <a href="{{ route('returns.create') }}" class="btn btn-primary">
                <i class="fa fa-plus mr-2"></i>
                Tambah Pengembalian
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

    <!-- Daftar Pengembalian -->
    <div class="row">
        <div class="col-12">
            <div class="card">

                <div class="card-header">
                    <h4 class="card-title">
                        <i class="fa fa-undo mr-2 text-primary"></i>
                        Daftar Pengembalian Buku
                    </h4>
                </div>

                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-bordered table-striped verticle-middle">

                            <thead class="thead-light">
                                <tr>
                                    <th>No</th>
                                    <th>Kode Pengembalian</th>
                                    <th>Kode Peminjaman</th>
                                    <th>Anggota</th>
                                    <th>Tanggal Pengembalian</th>
                                    <th>Detail Buku</th>
                                    <th>Jumlah</th>
                                    <th>Status</th>
                                    <th>Disetujui Oleh</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($returns as $return)
                                    <tr>
                                        <td>
                                            {{ $returns->firstItem() + $loop->index }}
                                        </td>

                                        <td>
                                            <strong>
                                                PGM-{{ str_pad($return->id, 5, '0', STR_PAD_LEFT) }}
                                            </strong>
                                        </td>

                                        <td>
                                            {{ $return->loan->loan_code ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $return->loan->member->name ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $return->return_date ? $return->return_date->format('d-m-Y') : '-' }}
                                        </td>

                                        <!-- Detail Buku -->
                                        <td>
                                            @forelse($return->details as $detail)
                                                <div class="mb-2">
                                                    <strong>
                                                        {{ $detail->loanDetail->book->title ?? 'Buku tidak ditemukan' }}
                                                    </strong>

                                                    <div class="mt-1">
                                                        <small class="text-muted">
                                                            {{ $detail->quantity }} buku -
                                                            @if($detail->condition == 'good')
                                                                <span class="text-success">Baik</span>
                                                            @elseif($detail->condition == 'damaged')
                                                                <span class="text-danger">Rusak</span>
                                                            @else
                                                                <span class="text-warning">Hilang</span>
                                                            @endif
                                                        </small>
                                                    </div>
                                                </div>
                                            @empty
                                                <span class="text-muted">
                                                    Tidak ada detail buku.
                                                </span>
                                            @endforelse
                                        </td>

                                        <td>
                                            {{ $return->details->sum('quantity') }} buku
                                        </td>

                                        <!-- Status -->
                                        <td>
                                            @if($return->status == 'pending')
                                                <span class="badge badge-warning">Menunggu</span>
                                            @elseif($return->status == 'approved')
                                                <span class="badge badge-success">Disetujui</span>
                                            @else
                                                <span class="badge badge-danger">Ditolak</span>
                                            @endif
                                        </td>

                                        <td>
                                            {{ $return->approver->name ?? '-' }}
                                        </td>

                                        <!-- Aksi -->
                                        <td>
                                            @if($return->status == 'pending')
                                                <div class="d-flex flex-column">

                                                    <form action="{{ route('returns.approve', $return->id) }}"
                                                          method="POST"
                                                          class="mb-1"
                                                          onsubmit="return confirm('Yakin ingin menyetujui pengembalian ini?')">
                                                        @csrf
                                                        @method('PATCH')

                                                        <button type="submit"
                                                                class="btn btn-success btn-sm">
                                                            <i class="fa fa-check"></i>
                                                            Setujui
                                                        </button>
                                                    </form>

                                                    <form action="{{ route('returns.reject', $return->id) }}"
                                                          method="POST"
                                                          onsubmit="return confirm('Yakin ingin menolak pengembalian ini?')">
                                                        @csrf
                                                        @method('PATCH')

                                                        <button type="submit"
                                                                class="btn btn-danger btn-sm">
                                                            <i class="fa fa-times"></i>
                                                            Tolak
                                                        </button>
                                                    </form>

                                                </div>
                                            @else
                                                <span class="text-muted">
                                                    Sudah diproses
                                                </span>
                                            @endif
                                        </td>
                                    </tr>

                                @empty
                                    <tr>
                                        <td colspan="10" class="text-center py-4">
                                            <i class="fa fa-undo fa-3x text-muted mb-3"></i>
                                            <h5>Belum Ada Data Pengembalian</h5>
                                            <p class="text-muted mb-0">
                                                Belum ada transaksi pengembalian buku.
                                            </p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>

                    <!-- Pagination -->
                    <div class="mt-3">
                        {{ $returns->links() }}
                    </div>

                </div>
            </div>
        </div>
    </div>

@endsection
