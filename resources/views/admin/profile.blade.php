
@extends('layout.admin')

@section('content')

<div class="row">
    <div class="col-lg-12">
        <div class="card">
            <div class="card-body">

                <h4 class="card-title">Profil Anggota Perpustakaan</h4>
                <hr>

                {{-- Pesan berhasil --}}
                @if(session('success'))
                    <div class="alert alert-success">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- Informasi Anggota --}}
                <div class="row mb-4">

                    <div class="col-md-12">
                        <div class="alert alert-info">
                            <h5>Informasi Keanggotaan</h5>

                            <p class="mb-1">
                                <strong>Kode Anggota:</strong>
                                {{ $member?->member_code ?? 'Belum tersedia' }}
                            </p>

                            <p class="mb-1">
                                <strong>Status:</strong>

                                @if($member?->status === 'active')
                                    <span class="badge badge-success">
                                        Aktif
                                    </span>
                                @elseif($member?->status === 'inactive')
                                    <span class="badge badge-danger">
                                        Tidak Aktif
                                    </span>
                                @else
                                    <span class="badge badge-secondary">
                                        Belum tersedia
                                    </span>
                                @endif
                            </p>

                            <p class="mb-0">
                                <strong>Tanggal Bergabung:</strong>
                                {{ $member?->joined_at?->format('d-m-Y') ?? '-' }}
                            </p>
                        </div>
                    </div>

                </div>

                {{-- Form Edit Profil --}}
                <h5>Informasi Pribadi</h5>
                <hr>

                <form action="{{ route('profile.update') }}" method="POST">

                    @csrf
                    @method('PATCH')

                    {{-- Nama --}}
                    <div class="form-group">
                        <label>Nama Lengkap</label>

                        <input
                            type="text"
                            name="name"
                            class="form-control @error('name') is-invalid @enderror"
                            value="{{ old('name', $user->name) }}"
                            required
                        >

                        @error('name')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Email --}}
                    <div class="form-group">
                        <label>Email</label>

                        <input
                            type="email"
                            name="email"
                            class="form-control @error('email') is-invalid @enderror"
                            value="{{ old('email', $user->email) }}"
                            required
                        >

                        @error('email')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Nomor Telepon --}}
                    <div class="form-group">
                        <label>Nomor Telepon</label>

                        <input
                            type="text"
                            name="phone"
                            class="form-control @error('phone') is-invalid @enderror"
                            value="{{ old('phone', $member?->phone) }}"
                            placeholder="Masukkan nomor telepon"
                        >

                        @error('phone')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    {{-- Alamat --}}
                    <div class="form-group">
                        <label>Alamat</label>

                        <textarea
                            name="address"
                            class="form-control @error('address') is-invalid @enderror"
                            rows="3"
                            placeholder="Masukkan alamat lengkap"
                        >{{ old('address', $member?->address) }}</textarea>

                        @error('address')
                            <div class="invalid-feedback">
                                {{ $message }}
                            </div>
                        @enderror
                    </div>

                    <button type="submit" class="btn btn-primary">
                        <i class="fa fa-save"></i>
                        Simpan Perubahan
                    </button>

                </form>

            </div>
        </div>

        {{-- Form Ubah Password --}}
        <div class="card mt-4">
            <div class="card-body">

                <h4 class="card-title">Ubah Password</h4>
                <hr>

                @if(session('status') === 'password-updated')
                    <div class="alert alert-success">
                        Password berhasil diperbarui.
                    </div>
                @endif

                @if($errors->updatePassword->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->updatePassword->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('password.update') }}">

                    @csrf
                    @method('PUT')

                    <div class="form-group">
                        <label>Password Saat Ini</label>

                        <input
                            type="password"
                            name="current_password"
                            class="form-control"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Password Baru</label>

                        <input
                            type="password"
                            name="password"
                            class="form-control"
                            required
                        >
                    </div>

                    <div class="form-group">
                        <label>Konfirmasi Password Baru</label>

                        <input
                            type="password"
                            name="password_confirmation"
                            class="form-control"
                            required
                        >
                    </div>

                    <button type="submit" class="btn btn-primary">
                        Update Password
                    </button>

                </form>

            </div>
        </div>

    </div>
</div>

@endsection
