<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\LoanDetail;
use App\Models\Member;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoanController extends Controller
{
    // Menampilkan daftar peminjaman
    public function index()
    {
        $loans = Loan::with(['member', 'details.book'])
            ->latest()
            ->paginate(10);

        return view('admin.loans.index', compact('loans'));
    }

    // Menampilkan form tambah peminjaman
    public function create()
    {
        $members = Member::where('status', 'active')
            ->orderBy('name')
            ->get();

        $books = Book::where('available_stock', '>', 0)
            ->orderBy('title')
            ->get();

        return view('admin.loans.create', compact('members', 'books'));
    }

    // Menyimpan transaksi peminjaman
    public function store(Request $request)
    {
        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'loan_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:loan_date',
            'notes' => 'nullable|string',
            'book_ids' => 'required|array|min:1',
            'book_ids.*' => 'required|distinct|exists:books,id',
            'quantities' => 'required|array',
            'quantities.*' => 'required|integer|min:1',
        ]);

        // Pastikan jumlah buku dan jumlah kuantitas sesuai
        if (count($validated['book_ids']) !== count($validated['quantities'])) {
            throw ValidationException::withMessages([
                'book_ids' => 'Data buku dan jumlahnya tidak sesuai.',
            ]);
        }

        DB::transaction(function () use ($validated) {

            // Pastikan anggota masih aktif
            $member = Member::where('id', $validated['member_id'])
                ->where('status', 'active')
                ->first();

            if (!$member) {
                throw ValidationException::withMessages([
                    'member_id' => 'Anggota tidak aktif atau tidak ditemukan.',
                ]);
            }

            // Buat kode peminjaman unik
            do {
                $loanCode = 'PJM-' . date('Ymd') . '-' . strtoupper(Str::random(5));
            } while (Loan::where('loan_code', $loanCode)->exists());

            $loan = Loan::create([
                'member_id' => $member->id,
                'loan_code' => $loanCode,
                'loan_date' => $validated['loan_date'],
                'due_date' => $validated['due_date'],
                'status' => 'pending',
                'notes' => $validated['notes'] ?? null,
            ]);

            // Simpan detail buku
            foreach ($validated['book_ids'] as $index => $bookId) {

                $quantity = $validated['quantities'][$index] ?? 0;

                $book = Book::where('id', $bookId)
                    ->lockForUpdate()
                    ->first();

                if (!$book || $quantity < 1 || $book->available_stock < $quantity) {
                    throw ValidationException::withMessages([
                        'book_ids' => 'Stok buku tidak mencukupi. Silakan periksa kembali jumlah buku.',
                    ]);
                }

                LoanDetail::create([
                    'loan_id' => $loan->id,
                    'book_id' => $book->id,
                    'quantity' => $quantity,
                ]);
            }
        });

        return redirect()->route('loans.index')
            ->with('success', 'Peminjaman berhasil dibuat dan menunggu persetujuan admin.');
    }

    // Menyetujui peminjaman
    public function approve(Loan $loan)
    {
        DB::transaction(function () use ($loan) {

            $loan = Loan::where('id', $loan->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($loan->status !== 'pending') {
                throw ValidationException::withMessages([
                    'loan' => 'Peminjaman ini sudah diproses sebelumnya.',
                ]);
            }

            $details = $loan->details()->get();

            foreach ($details as $detail) {
                $book = Book::where('id', $detail->book_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($book->available_stock < $detail->quantity) {
                    throw ValidationException::withMessages([
                        'stock' => 'Stok buku ' . $book->title . ' tidak mencukupi.',
                    ]);
                }

                $book->decrement('available_stock', $detail->quantity);
            }

            $loan->update([
                'status' => 'approved',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
            ]);
        });

        return redirect()->route('loans.index')
            ->with('success', 'Peminjaman berhasil disetujui.');
    }

    // Menolak peminjaman
    public function reject(Loan $loan)
    {
        if ($loan->status !== 'pending') {
            return redirect()->route('loans.index')
                ->with('error', 'Peminjaman ini sudah diproses sebelumnya.');
        }

        $loan->update([
            'status' => 'rejected',
        ]);

        return redirect()->route('loans.index')
            ->with('success', 'Peminjaman berhasil ditolak.');
    }
}
