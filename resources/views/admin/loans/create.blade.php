
@extends('layout.admin')

@section('content')
<div class="content-body">
    <div class="container-fluid">

        <div class="row page-titles mx-0">
            <div class="col-sm-6 p-md-0">
                <div class="welcome-text">
                    <h4>Tambah Peminjaman Buku</h4>
                    <p class="mb-0">Catat transaksi peminjaman buku perpustakaan</p>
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
            <div class="col-xl-10 col-lg-12">
                <div class="card">

                    <div class="card-header">
                        <h4 class="card-title">Form Peminjaman</h4>
                    </div>

                    <div class="card-body">

                        <form action="{{ route('loans.store') }}" method="POST">
                            @csrf

                            <div class="form-group">
                                <label>Anggota Perpustakaan</label>
                                <select name="member_id" class="form-control" required>
                                    <option value="">-- Pilih Anggota --</option>
                                    @foreach($members as $member)
                                        <option value="{{ $member->id }}"
                                            {{ old('member_id') == $member->id ? 'selected' : '' }}>
                                            {{ $member->member_code }} - {{ $member->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Tanggal Peminjaman</label>
                                        <input type="date"
                                               name="loan_date"
                                               class="form-control"
                                               value="{{ old('loan_date', date('Y-m-d')) }}"
                                               required>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label>Tanggal Jatuh Tempo</label>
                                        <input type="date"
                                               name="due_date"
                                               class="form-control"
                                               value="{{ old('due_date', date('Y-m-d', strtotime('+7 days'))) }}"
                                               min="{{ date('Y-m-d') }}"
                                               required>
                                    </div>
                                </div>
                            </div>

                            <hr>

                            <h5 class="mb-3">Pilih Buku</h5>

                            <div class="table-responsive">
                                <table class="table table-bordered" id="bookTable">
                                    <thead class="thead-light">
                                        <tr>
                                            <th width="55%">Nama Buku</th>
                                            <th width="20%">Stok Tersedia</th>
                                            <th width="20%">Jumlah</th>
                                            <th width="5%">Aksi</th>
                                        </tr>
                                    </thead>

                                    <tbody id="bookRows">
                                        <tr>
                                            <td>
                                                <select name="book_ids[]" class="form-control book-select" required>
                                                    <option value="">-- Pilih Buku --</option>
                                                    @foreach($books as $book)
                                                        <option value="{{ $book->id }}"
                                                                data-stock="{{ $book->available_stock }}">
                                                            {{ $book->title }}
                                                        </option>
                                                    @endforeach
                                                </select>
                                            </td>

                                            <td>
                                                <span class="stock-label text-muted">-</span>
                                            </td>

                                            <td>
                                                <input type="number"
                                                       name="quantities[]"
                                                       class="form-control quantity-input"
                                                       value="1"
                                                       min="1"
                                                       required>
                                            </td>

                                            <td>
                                                <button type="button" class="btn btn-danger btn-sm remove-row">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>

                            <button type="button" id="addBook" class="btn btn-info btn-sm mb-3">
                                <i class="fa fa-plus"></i> Tambah Buku
                            </button>

                            <hr>

                            <div class="form-group">
                                <label>Catatan (Opsional)</label>
                                <textarea name="notes"
                                          class="form-control"
                                          rows="3"
                                          placeholder="Tambahkan catatan jika diperlukan">{{ old('notes') }}</textarea>
                            </div>

                            <div class="mt-4">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fa fa-save"></i> Simpan Peminjaman
                                </button>

                                <a href="{{ route('loans.index') }}" class="btn btn-light">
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

<script>
document.addEventListener('DOMContentLoaded', function () {
    const bookRows = document.getElementById('bookRows');
    const addBook = document.getElementById('addBook');

    function updateRow(row) {
        const select = row.querySelector('.book-select');
        const stockLabel = row.querySelector('.stock-label');
        const quantity = row.querySelector('.quantity-input');

        const selectedOption = select.options[select.selectedIndex];
        const stock = selectedOption.dataset.stock;

        stockLabel.textContent = stock ? stock + ' buku' : '-';

        quantity.max = stock || '';
        quantity.value = 1;
    }

    function updateBookOptions() {
        const selectedValues = Array.from(
            bookRows.querySelectorAll('.book-select')
        ).map(select => select.value).filter(Boolean);

        bookRows.querySelectorAll('.book-select').forEach(select => {
            const currentValue = select.value;

            Array.from(select.options).forEach(option => {
                if (!option.value) return;

                option.disabled = selectedValues.includes(option.value)
                    && option.value !== currentValue;
            });
        });
    }

    addBook.addEventListener('click', function () {
        const firstRow = bookRows.querySelector('tr');
        const newRow = firstRow.cloneNode(true);

        newRow.querySelector('.book-select').value = '';
        newRow.querySelector('.stock-label').textContent = '-';
        newRow.querySelector('.quantity-input').value = 1;
        newRow.querySelector('.quantity-input').removeAttribute('max');

        bookRows.appendChild(newRow);
        updateBookOptions();
    });

    bookRows.addEventListener('change', function (event) {
        if (event.target.classList.contains('book-select')) {
            updateRow(event.target.closest('tr'));
            updateBookOptions();
        }
    });

    bookRows.addEventListener('input', function (event) {
        if (event.target.classList.contains('quantity-input')) {
            const max = parseInt(event.target.max);

            if (max && parseInt(event.target.value) > max) {
                event.target.value = max;
            }
        }
    });

    bookRows.addEventListener('click', function (event) {
        const button = event.target.closest('.remove-row');

        if (button) {
            if (bookRows.querySelectorAll('tr').length > 1) {
                button.closest('tr').remove();
                updateBookOptions();
            } else {
                alert('Minimal harus ada satu buku dalam peminjaman.');
            }
        }
    });

    updateBookOptions();
});
</script>
@endsection
