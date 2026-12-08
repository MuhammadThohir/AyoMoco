
@extends('layout.admin')

@section('content')
<div class="content-body">
    <div class="container-fluid">

        <div class="row page-titles mx-0">
            <div class="col-sm-6 p-md-0">
                <div class="welcome-text">
                    <h4>Detail Anggota Perpustakaan</h4>
                    <p class="mb-0">Informasi lengkap anggota AYOMOCO</p>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-xl-8 col-lg-10">
                <div class="card">

                    <div class="card-header">
                        <h4 class="card-title">Informasi Anggota</h4>
                    </div>

                    <div class="card-body">

                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <tr>
                                    <th width="35%">Kode Anggota</th>
                                    <td>{{ $member->member_code }}</td>
                                </tr>

                                <tr>
                                    <th>Nama Lengkap</th>
                                    <td>{{ $member->name }}</td>
                                </tr>

                                <tr>
                                    <th>Email</th>
                                    <td>{{ $member->email }}</td>
                                </tr>

                                <tr>
                                    <th>Nomor Telepon</th>
                                    <td>{{ $member->phone ?? '-' }}</td>
                                </tr>

                                <tr>
                                    <th>Alamat</th>
                                    <td>{{ $member->address ?? '-' }}</td>
                                </tr>

                                <tr>
                                    <th>Tanggal Bergabung</th>
                                    <td>
                                        {{ $member->joined_at ? $member->joined_at->format('d-m-Y') : '-' }}
                                    </td>
                                </tr>

                                <tr>
                                    <th>Status Anggota</th>
                                    <td>
                                        @if($member->status == 'active')
                                            <span class="badge badge-success">Aktif</span>
                                        @else
                                            <span class="badge badge-danger">Tidak Aktif</span>
                                        @endif
                                    </td>
                                </tr>
                            </table>
                        </div>

                        <div class="mt-4">
                            <a href="{{ route('members.index') }}"
                               class="btn btn-light">
                                <i class="fa fa-arrow-left"></i>
                                Kembali
                            </a>

                            <a href="{{ route('members.edit', $member->id) }}"
                               class="btn btn-primary">
                                <i class="fa fa-edit"></i>
                                Edit Anggota
                            </a>
                        </div>

                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
