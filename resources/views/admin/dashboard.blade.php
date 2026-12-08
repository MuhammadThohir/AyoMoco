
@extends('layout.admin')

@section('content')

    {{-- JUDUL DASHBOARD --}}
    <div class="row page-titles mx-0">
        <div class="col-sm-12">
            <h3>Dashboard Inventory Perpustakaan</h3>
            <p class="mb-0">
                Selamat datang, {{ auth()->user()->name }}!
            </p>
        </div>
    </div>

    {{-- STATISTIK --}}
    <div class="row">

        {{-- TOTAL BUKU --}}
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="mr-3">
                            <i class="fa fa-book fa-3x text-primary"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-1">Total Buku</h6>
                            <h3 class="mb-0">{{ $totalBooks }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- TOTAL KATEGORI --}}
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="mr-3">
                            <i class="fa fa-folder fa-3x text-info"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-1">Total Kategori</h6>
                            <h3 class="mb-0">{{ $totalCategories }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- TOTAL ANGGOTA / PEMINJAMAN --}}
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="mr-3">
                            <i class="fa fa-users fa-3x text-success"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-1">
                                {{ auth()->user()->role === 'admin' ? 'Total Anggota' : 'Total Peminjaman' }}
                            </h6>
                            <h3 class="mb-0">
                                {{ auth()->user()->role === 'admin' ? $totalMembers : $totalLoans }}
                            </h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- MENUNGGU PERSETUJUAN --}}
        <div class="col-xl-3 col-lg-6 col-md-6">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex align-items-center">
                        <div class="mr-3">
                            <i class="fa fa-clock-o fa-3x text-warning"></i>
                        </div>
                        <div>
                            <h6 class="text-muted mb-1">Menunggu Persetujuan</h6>
                            <h3 class="mb-0">{{ $pendingLoans }}</h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </div>

    {{-- TABEL PEMINJAMAN DAN INFORMASI AKUN --}}
    <div class="row">

        {{-- PEMINJAMAN TERBARU --}}
        <div class="col-xl-8 col-lg-8 col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Peminjaman Terbaru</h4>
                </div>

                <div class="card-body">
                    <div class="table-responsive">

                        <table class="table table-hover table-bordered">
                            <thead>
                                <tr>
                                    <th>No</th>
                                    <th>Kode Peminjaman</th>
                                    <th>Nama Anggota</th>
                                    <th>Tanggal Pinjam</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($latestLoans as $loan)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>

                                        <td>
                                            {{ $loan->loan_code }}
                                        </td>

                                        <td>
                                            {{ $loan->member->name ?? '-' }}
                                        </td>

                                        <td>
                                            {{ $loan->loan_date
                                                ? $loan->loan_date->format('d-m-Y')
                                                : '-' }}
                                        </td>

                                        <td>
                                            @if($loan->status === 'pending')
                                                <span class="badge badge-warning">
                                                    Menunggu
                                                </span>
                                            @elseif($loan->status === 'approved')
                                                <span class="badge badge-success">
                                                    Disetujui
                                                </span>
                                            @elseif($loan->status === 'rejected')
                                                <span class="badge badge-danger">
                                                    Ditolak
                                                </span>
                                            @else
                                                <span class="badge badge-info">
                                                    Selesai
                                                </span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center">
                                            Belum ada data peminjaman.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>

                    </div>
                </div>
            </div>
        </div>

        {{-- INFORMASI AKUN --}}
        <div class="col-xl-4 col-lg-4 col-md-12">
            <div class="card">
                <div class="card-header">
                    <h4 class="card-title">Informasi Akun</h4>
                </div>

                <div class="card-body">

                    <div class="mb-4">
                        <i class="fa fa-user text-primary mr-2"></i>
                        Nama:
                        <strong>{{ auth()->user()->name }}</strong>
                    </div>

                    <div class="mb-4">
                        <i class="fa fa-envelope text-primary mr-2"></i>
                        Email:
                        <strong>{{ auth()->user()->email }}</strong>
                    </div>

                    <div class="mb-4">
                        <i class="fa fa-shield text-primary mr-2"></i>
                        Role:
                        <strong>{{ ucfirst(auth()->user()->role) }}</strong>
                    </div>

                    <div class="mb-0">
                        <i class="fa fa-calendar text-primary mr-2"></i>
                        Bergabung:
                        <strong>
                            {{ auth()->user()->created_at
                                ? auth()->user()->created_at->format('d-m-Y')
                                : '-' }}
                        </strong>
                    </div>

                </div>
            </div>
        </div>

    </div>

@endsection
