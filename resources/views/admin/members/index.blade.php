
@extends('layout.admin')

@section('content')

    <!-- HEADER HALAMAN -->
    <div class="row page-titles mx-0">
        <div class="col-sm-6 p-md-0">
            <div class="welcome-text">
                <h4>Anggota Perpustakaan</h4>
                <p class="mb-0">Kelola data anggota perpustakaan AYOMOCO.</p>
            </div>
        </div>

        <div class="col-sm-6 p-md-0 d-flex justify-content-sm-end mt-2 mt-sm-0">
            <a href="{{ route('members.create') }}" class="btn btn-primary">
                <i class="fa fa-plus mr-2"></i>
                Tambah Anggota
            </a>
        </div>
    </div>

    <!-- NOTIFIKASI -->
    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fa fa-check-circle mr-2"></i>
            {{ session('success') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="fa fa-exclamation-circle mr-2"></i>
            {{ session('error') }}
            <button type="button" class="close" data-dismiss="alert">
                <span>&times;</span>
            </button>
        </div>
    @endif

    <!-- KARTU DAFTAR ANGGOTA -->
    <div class="row">
        <div class="col-12">
            <div class="card">

                <div class="card-header">
                    <h4 class="card-title">
                        <i class="fa fa-users text-primary mr-2"></i>
                        Daftar Anggota Perpustakaan
                    </h4>
                </div>

                <div class="card-body">

                    <!-- PENCARIAN -->
                    <form action="{{ route('members.index') }}"
                          method="GET"
                          class="mb-4">

                        <div class="row">
                            <div class="col-md-6 col-lg-5">
                                <div class="input-group">

                                    <input type="text"
                                           name="search"
                                           class="form-control"
                                           placeholder="Cari nama, kode anggota, atau email..."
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
                                <a href="{{ route('members.index') }}"
                                   class="btn btn-light border">
                                    <i class="fa fa-refresh mr-1"></i>
                                    Reset
                                </a>
                            </div>
                        </div>
                    </form>

                    <!-- TABEL ANGGOTA -->
                    <div class="table-responsive">
                        <table class="table table-bordered table-striped table-hover">

                            <thead class="thead-light">
                                <tr>
                                    <th width="5%" class="text-center">No</th>
                                    <th>Kode Anggota</th>
                                    <th>Nama Lengkap</th>
                                    <th>Email</th>
                                    <th>Telepon</th>
                                    <th class="text-center">Status</th>
                                    <th width="17%" class="text-center">Aksi</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($members as $member)
                                    <tr>
                                        <td class="text-center">
                                            {{ $members->firstItem() + $loop->index }}
                                        </td>

                                        <td>
                                            <strong>{{ $member->member_code }}</strong>
                                        </td>

                                        <td>
                                            {{ $member->name }}
                                        </td>

                                        <td>
                                            {{ $member->email }}
                                        </td>

                                        <td>
                                            {{ $member->phone ?? '-' }}
                                        </td>

                                        <td class="text-center">
                                            @if($member->status == 'active')
                                                <span class="badge badge-success">
                                                    Aktif
                                                </span>
                                            @else
                                                <span class="badge badge-danger">
                                                    Tidak Aktif
                                                </span>
                                            @endif
                                        </td>

                                        <!-- AKSI -->
                                        <td>
                                            <div class="d-flex justify-content-center">

                                                <a href="{{ route('members.show', $member->id) }}"
                                                   class="btn btn-info btn-sm mr-1"
                                                   title="Detail Anggota">
                                                    <i class="fa fa-eye"></i>
                                                </a>

                                                <a href="{{ route('members.edit', $member->id) }}"
                                                   class="btn btn-warning btn-sm mr-1"
                                                   title="Edit Anggota">
                                                    <i class="fa fa-pencil"></i>
                                                </a>

                                                <form action="{{ route('members.destroy', $member->id) }}"
                                                      method="POST"
                                                      onsubmit="return confirm('Yakin ingin menghapus anggota ini?')">

                                                    @csrf
                                                    @method('DELETE')

                                                    <button type="submit"
                                                            class="btn btn-danger btn-sm"
                                                            title="Hapus Anggota">
                                                        <i class="fa fa-trash"></i>
                                                    </button>

                                                </form>

                                            </div>
                                        </td>
                                    </tr>

                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-4">
                                            <i class="fa fa-users fa-2x text-muted mb-2"></i>
                                            <p class="mb-0">
                                                Belum ada data anggota perpustakaan.
                                            </p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>

                        </table>
                    </div>

                    <!-- INFORMASI DATA DAN PAGINATION -->
                    <div class="row align-items-center mt-3">

                        <div class="col-md-6">
                            <p class="text-muted mb-2">
                                Menampilkan
                                {{ $members->firstItem() ?? 0 }}
                                sampai
                                {{ $members->lastItem() ?? 0 }}
                                dari
                                {{ $members->total() }} anggota
                            </p>
                        </div>

                        <div class="col-md-6 d-flex justify-content-md-end">
                            {{ $members->links() }}
                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>

@endsection
