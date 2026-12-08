
@extends('layout.admin')

@section('content')
<div class="content-body">
    <div class="container-fluid">

        <div class="row page-titles mx-0">
            <div class="col-sm-6 p-md-0">
                <h3>Edit Anggota</h3>
                <p class="mb-0 text-muted">Perbarui informasi anggota perpustakaan.</p>
            </div>

            <div class="col-sm-6 p-md-0 d-flex justify-content-sm-end mt-2 mt-sm-0">
                <a href="{{ route('members.index') }}" class="btn btn-secondary">
                    <i class="fa fa-arrow-left mr-2"></i> Kembali
                </a>
            </div>
        </div>

        @if ($errors->any())
            <div class="alert alert-danger">
                <strong>Periksa kembali data yang dimasukkan:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="row">
            <div class="col-lg-10 col-xl-8">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">
                            <i class="fa fa-pencil mr-2 text-primary"></i>
                            Form Edit Anggota
                        </h4>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('members.update', $member->id) }}" method="POST">
                            @csrf
                            @method('PUT')

                            <div class="form-group">
                                <label>Kode Anggota <span class="text-danger">*</span></label>
                                <input type="text" name="member_code" class="form-control"
                                    value="{{ old('member_code', $member->member_code) }}" required>
                            </div>

                            <div class="form-group">
                                <label>Nama Lengkap <span class="text-danger">*</span></label>
                                <input type="text" name="name" class="form-control"
                                    value="{{ old('name', $member->name) }}" required>
                            </div>

                            <div class="form-group">
                                <label>Email <span class="text-danger">*</span></label>
                                <input type="email" name="email" class="form-control"
                                    value="{{ old('email', $member->email) }}" required>
                            </div>

                            <div class="form-group">
                                <label>Nomor Telepon</label>
                                <input type="text" name="phone" class="form-control"
                                    value="{{ old('phone', $member->phone) }}">
                            </div>

                            <div class="form-group">
                                <label>Alamat</label>
                                <textarea name="address" class="form-control" rows="3">{{ old('address', $member->address) }}</textarea>
                            </div>

                            <div class="form-group">
                                <label>Tanggal Bergabung <span class="text-danger">*</span></label>
                                <input type="date" name="joined_at" class="form-control"
                                    value="{{ old('joined_at', $member->joined_at ? \Carbon\Carbon::parse($member->joined_at)->format('Y-m-d') : '') }}"
                                    required>
                            </div>

                            <div class="form-group">
                                <label>Status Anggota <span class="text-danger">*</span></label>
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

                            <hr>

                            <div class="d-flex justify-content-end">
                                <a href="{{ route('members.index') }}" class="btn btn-light mr-2">
                                    Batal
                                </a>

                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-save mr-2"></i> Simpan Perubahan
                                </button>
                            </div>

                        </form>
                    </div>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection
