
@extends('layout.admin')

@section('content')

<div class="container-fluid">

    {{-- JUDUL HALAMAN --}}
    <div class="row page-titles mx-0">
        <div class="col-sm-6">
            <h4 class="mb-2">Laporan Perpustakaan</h4>
            <p class="mb-0">
                Ringkasan informasi dan aktivitas Sistem Inventory Perpustakaan.
            </p>
        </div>

        <div class="col-sm-6 text-right">
            <button onclick="window.print()" class="btn btn-primary">
                <i class="fa fa-print"></i> Cetak Laporan
            </button>
        </div>
    </div>

    {{-- KARTU STATISTIK --}}
    <div class="row">

        <div class="col-xl-3 col-md-6">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white">Total Buku</h6>
                            <h2 class="text-white mb-0">{{ $totalBooks }}</h2>
                            <small>Judul buku terdaftar</small>
                        </div>
                        <i class="fa fa-book fa-3x"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white">Total Anggota</h6>
                            <h2 class="text-white mb-0">{{ $totalMembers }}</h2>
                            <small>Anggota terdaftar</small>
                        </div>
                        <i class="fa fa-users fa-3x"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white">Peminjaman</h6>
                            <h2 class="text-white mb-0">{{ $totalLoans }}</h2>
                            <small>Total transaksi</small>
                        </div>
                        <i class="fa fa-exchange fa-3x"></i>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-white">Pengembalian</h6>
                            <h2 class="text-white mb-0">{{ $totalReturns }}</h2>
                            <small>Total transaksi</small>
                        </div>
                        <i class="fa fa-check-circle fa-3x"></i>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- STATUS TRANSAKSI --}}
    <div class="row">

        <div class="col-xl-6 col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">
                        <i class="fa fa-book"></i> Status Peminjaman
                    </h4>
                </div>

                <div class="card-body">

                    <div class="d-flex justify-content-between mb-3">
                        <span>Menunggu Persetujuan</span>
                        <span class="badge badge-warning">
                            {{ $pendingLoans }}
                        </span>
                    </div>

                    <div class="progress mb-4" style="height: 8px;">
                        <div class="progress-bar bg-warning"
                            style="width: {{ $totalLoans > 0 ? ($pendingLoans / $totalLoans) * 100 : 0 }}%">
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span>Disetujui</span>
                        <span class="badge badge-success">
                            {{ $approvedLoans }}
                        </span>
                    </div>

                    <div class="progress mb-4" style="height: 8px;">
                        <div class="progress-bar bg-success"
                            style="width: {{ $totalLoans > 0 ? ($approvedLoans / $totalLoans) * 100 : 0 }}%">
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span>Selesai</span>
                        <span class="badge badge-primary">
                            {{ $completedLoans }}
                        </span>
                    </div>

                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-primary"
                            style="width: {{ $totalLoans > 0 ? ($completedLoans / $totalLoans) * 100 : 0 }}%">
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <div class="col-xl-6 col-lg-6">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">
                        <i class="fa fa-check-circle"></i> Status Pengembalian
                    </h4>
                </div>

                <div class="card-body">

                    <div class="d-flex justify-content-between mb-3">
                        <span>Menunggu Persetujuan</span>
                        <span class="badge badge-warning">
                            {{ $pendingReturns }}
                        </span>
                    </div>

                    <div class="progress mb-4" style="height: 8px;">
                        <div class="progress-bar bg-warning"
                            style="width: {{ $totalReturns > 0 ? ($pendingReturns / $totalReturns) * 100 : 0 }}%">
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span>Disetujui</span>
                        <span class="badge badge-success">
                            {{ $approvedReturns }}
                        </span>
                    </div>

                    <div class="progress mb-4" style="height: 8px;">
                        <div class="progress-bar bg-success"
                            style="width: {{ $totalReturns > 0 ? ($approvedReturns / $totalReturns) * 100 : 0 }}%">
                        </div>
                    </div>

                    <div class="d-flex justify-content-between mb-3">
                        <span>Ditolak</span>
                        <span class="badge badge-danger">
                            {{ $rejectedReturns }}
                        </span>
                    </div>

                    <div class="progress" style="height: 8px;">
                        <div class="progress-bar bg-danger"
                            style="width: {{ $totalReturns > 0 ? ($rejectedReturns / $totalReturns) * 100 : 0 }}%">
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>

    {{-- DATA BUKU --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Laporan Data Buku</h4>
                </div>

                <div class="card-body">
                    <div class="table-responsive">

                        <table class="table table-bordered table-striped">
                            <thead class="thead-light">
                                <tr>
                                    <th>No</th>
                                    <th>ISBN</th>
                                    <th>Judul Buku</th>
                                    <th>Penulis</th>
                                    <th>Kategori</th>
                                    <th>Total Stok</th>
                                    <th>Stok Tersedia</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($books as $book)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $book->isbn }}</td>
                                    <td>{{ $book->title }}</td>
                                    <td>{{ $book->author }}</td>
                                    <td>{{ $book->category->name ?? '-' }}</td>
                                    <td>{{ $book->stock }}</td>
                                    <td>
                                        <span class="badge badge-success">
                                            {{ $book->available_stock }}
                                        </span>
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center">
                                        Belum ada data buku.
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

    {{-- DATA PEMINJAMAN --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Laporan Peminjaman Buku</h4>
                </div>

                <div class="card-body">
                    <div class="table-responsive">

                        <table class="table table-bordered table-striped">
                            <thead class="thead-light">
                                <tr>
                                    <th>No</th>
                                    <th>Kode Peminjaman</th>
                                    <th>Nama Anggota</th>
                                    <th>Tanggal Pinjam</th>
                                    <th>Jatuh Tempo</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($loans as $loan)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $loan->loan_code }}</td>
                                    <td>{{ $loan->member->name ?? '-' }}</td>
                                    <td>{{ $loan->loan_date?->format('d-m-Y') }}</td>
                                    <td>{{ $loan->due_date?->format('d-m-Y') }}</td>
                                    <td>
                                        @if($loan->status == 'pending')
                                            <span class="badge badge-warning">Pending</span>
                                        @elseif($loan->status == 'approved')
                                            <span class="badge badge-success">Approved</span>
                                        @elseif($loan->status == 'completed')
                                            <span class="badge badge-primary">Completed</span>
                                        @else
                                            <span class="badge badge-danger">Rejected</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="6" class="text-center">
                                        Belum ada transaksi peminjaman.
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

    {{-- DATA PENGEMBALIAN --}}
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Laporan Pengembalian Buku</h4>
                </div>

                <div class="card-body">
                    <div class="table-responsive">

                        <table class="table table-bordered table-striped">
                            <thead class="thead-light">
                                <tr>
                                    <th>No</th>
                                    <th>Anggota</th>
                                    <th>Kode Peminjaman</th>
                                    <th>Tanggal Pengembalian</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($returns as $return)
                                <tr>
                                    <td>{{ $loop->iteration }}</td>
                                    <td>{{ $return->loan->member->name ?? '-' }}</td>
                                    <td>{{ $return->loan->loan_code ?? '-' }}</td>
                                    <td>{{ $return->return_date?->format('d-m-Y') }}</td>
                                    <td>
                                        @if($return->status == 'pending')
                                            <span class="badge badge-warning">Pending</span>
                                        @elseif($return->status == 'approved')
                                            <span class="badge badge-success">Approved</span>
                                        @else
                                            <span class="badge badge-danger">Rejected</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center">
                                        Belum ada transaksi pengembalian.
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

</div>

<style>
@media print {
    .nk-sidebar,
    .header,
    .nav-header,
    .footer,
    .page-titles button,
    button {
        display: none !important;
    }

    .content-body {
        margin-left: 0 !important;
        padding: 0 !important;
    }

    .card {
        box-shadow: none !important;
        border: 1px solid #ddd !important;
        break-inside: avoid;
    }

    body {
        background: white !important;
    }
}
</style>

@endsection
