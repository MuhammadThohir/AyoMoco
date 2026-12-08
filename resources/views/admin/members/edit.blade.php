
@extends('layout.admin')

@section('content')
<div class="content-body">
    <div class="container-fluid">

        <div class="row page-titles mx-0">
            <div class="col-sm-6 p-md-0">
                <div class="welcome-text">
                    <h4>Edit Anggota Perpustakaan</h4>
                    <p class="mb-0">Perbarui informasi anggota perpustakaan</p>
                </div>
            </div>
        </div>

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

        <div class="row">
            <div class="col-xl-8 col-lg-10">
                <div class="card">

                    <div class="card-header">
                        <h4 class="card-title">Form Edit Data Anggota</h4>
                    </div>

                    <div class="card-body">

                        <form action="{{ route('members.update', $member->id) }}"
                              method="POST">

                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label>Kode Anggota</label>
                                <input type="text"
                                       name="member_code"
                                       class="form-control"
                                       value="{{ old('member_code', $member->member_code) }}"
                                       required>
                            </div>

                            <div class="form-group">
                                <label>Nama Lengkap</label>
                                <input type="text"
                                       name="name"
                                       class="form-control"
                                       value="{{ old('name', $member->name) }}"
                                       required>
                            </div>

                            <div class="form-group">
                                <label>Email</label>
                                <input type="email"
                                       name="email"
                                       class="form-control"
                                       value="{{ old('email', $member->email) }}"
                                       required>
                            </div>

                            <div class="form-group">
                                <label>Nomor Telepon</label>
                                <input type="text"
                                       name="phone"
                                       class="form-control"
                                       value="{{ old('phone', $member->phone) }}"
                                       placeholder="Masukkan nomor telepon">
                            </div>

                            <div class="form-group">
                                <label>Alamat</label>
                                <textarea name="address"
                                          class="form-control"
                                          rows="3"
                                          placeholder="Masukkan alamat">{{ old('address', $member->address) }}</textarea>
                            </div>

                            <div class="form-group">
                                <label>Tanggal Bergabung</label>
                                <input type="date"
                                       name="joined_at"
                                       class="form-control"
                                       value="{{ old('joined_at', $member->joined_at ? $member->joined_at->format('Y-m-d') : '') }}"
                                       required>
                            </div>

                            <div class="form-group">
                                <label>Status Anggota</label>
                                <select name="status" class="form-control" required>
                                    <option value="active"
                                        {{ old('status', $member->status) == 'active' ? 'selected' : '' }}>
                                        Aktif
                                    </option>

                                    <option value="inactive"
                                        {{ old('status', $member->status) == 'inactive' ? 'selected' : '' }}>
                                        Tidak Aktif
                                    </option>
                                </select>
                            </div>

                            <div class="form-group mt-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-save"></i>
                                    Simpan Perubahan
                                </button>

                                <a href="{{ route('members.index') }}"
                                   class="btn btn-light">
                                    Kembali
                                </a>
                            </div>

                        </form>

                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
