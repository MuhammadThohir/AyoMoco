 @extends('layout.admin')

@section('content')
<div class="content-body">
    <div class="container-fluid">

        <div class="row page-titles mx-0">
            <div class="col-sm-6 p-md-0">
                <h3>Tambah Buku</h3>
                <p class="mb-0 text-muted">Tambahkan koleksi buku baru ke perpustakaan.</p>
            </div>

            <div class="col-sm-6 p-md-0 justify-content-sm-end mt-2 mt-sm-0 d-flex">
                <a href="{{ route('books.index') }}" class="btn btn-secondary">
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
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="card-title">
                            <i class="fa fa-book mr-2 text-primary"></i>
                            Form Tambah Buku
                        </h4>
                    </div>

                    <div class="card-body">
                        <form action="{{ route('books.store') }}" method="POST">
                            @csrf

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Kategori Buku <span class="text-danger">*</span></label>
                                        <select name="category_id" class="form-control" required>
                                            <option value="">-- Pilih Kategori --</option>
                                            @foreach ($categories as $category)
                                                <option value="{{ $category->id }}"
                                                    {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                    {{ $category->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>ISBN <span class="text-danger">*</span></label>
                                        <input type="text" name="isbn" class="form-control"
                                            value="{{ old('isbn') }}"
                                            placeholder="Masukkan nomor ISBN" required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Judul Buku <span class="text-danger">*</span></label>
                                        <input type="text" name="title" class="form-control"
                                            value="{{ old('title') }}"
                                            placeholder="Masukkan judul buku" required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Penulis <span class="text-danger">*</span></label>
                                        <input type="text" name="author" class="form-control"
                                            value="{{ old('author') }}"
                                            placeholder="Masukkan nama penulis" required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Penerbit</label>
                                        <input type="text" name="publisher" class="form-control"
                                            value="{{ old('publisher') }}"
                                            placeholder="Masukkan nama penerbit">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Tahun Terbit</label>
                                        <input type="number" name="publication_year"
                                            class="form-control" min="1000" max="2100"
                                            value="{{ old('publication_year') }}"
                                            placeholder="Contoh: 2024">
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Jumlah Stok <span class="text-danger">*</span></label>
                                        <input type="number" name="stock" class="form-control"
                                            min="0" value="{{ old('stock', 0) }}" required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Lokasi Rak</label>
                                        <input type="text" name="shelf_location" class="form-control"
                                            value="{{ old('shelf_location') }}"
                                            placeholder="Contoh: Rak A-01">
                                    </div>
                                </div>

                                <div class="col-12">
                                    <div class="form-group">
                                        <label>Deskripsi Buku</label>
                                        <textarea name="description" class="form-control" rows="4"
                                            placeholder="Masukkan deskripsi buku">{{ old('description') }}</textarea>
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <div class="d-flex justify-content-end">
                                <a href="{{ route('books.index') }}" class="btn btn-light mr-2">
                                    Batal
                                </a>

                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-save mr-2"></i> Simpan Buku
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