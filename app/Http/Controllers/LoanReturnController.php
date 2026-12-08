<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\LoanDetail;
use App\Models\LoanReturn;
use App\Models\LoanReturnDetail;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class LoanReturnController extends Controller
{
    // Menampilkan daftar pengembalian
    public function index()
    {
        $returns = LoanReturn::with([
            'loan.member',
            'details.loanDetail.book',
            'approver'
        ])
            ->latest()
            ->paginate(10);

        return view('admin.returns.index', compact('returns'));
    }

    // Form tambah pengembalian
    public function create()
    {
        $loans = Loan::with(['member', 'details.book'])
            ->where('status', 'approved')
            ->latest()
            ->get();

        // Hitung jumlah buku yang masih boleh dikembalikan
        $loanOptions = $loans->map(function ($loan) {
            $details = $loan->details->map(function ($detail) {
                $reserved = LoanReturnDetail::where('loan_detail_id', $detail->id)
                    ->whereHas('loanReturn', function ($query) {
                        $query->whereIn('status', ['pending', 'approved']);
                    })
                    ->sum('quantity');

                return [
                    'id' => $detail->id,
                    'title' => $detail->book->title ?? 'Buku tidak ditemukan',
                    'borrowed' => $detail->quantity,
                    'remaining' => max(0, $detail->quantity - $reserved),
                ];
            })->filter(function ($detail) {
                return $detail['remaining'] > 0;
            })->values();

            return [
                'id' => $loan->id,
                'code' => $loan->loan_code,
                'member' => $loan->member->name ?? '-',
                'details' => $details,
            ];
        })->filter(function ($loan) {
            return $loan['details']->isNotEmpty();
        })->values();

        return view('admin.returns.create', compact('loanOptions'));
    }

    // Menyimpan pengajuan pengembalian
    public function store(Request $request)
    {
        $validated = $request->validate([
            'loan_id' => 'required|exists:loans,id',
            'return_date' => 'required|date',
            'notes' => 'nullable|string',
            'loan_detail_ids' => 'required|array|min:1',
            'loan_detail_ids.*' => 'required|distinct|exists:loan_details,id',
            'quantities' => 'required|array',
            'quantities.*' => 'required|integer|min:1',
            'conditions' => 'required|array',
            'conditions.*' => 'required|in:good,damaged,lost',
            'detail_notes' => 'nullable|array',
            'detail_notes.*' => 'nullable|string',
        ]);

        $count = count($validated['loan_detail_ids']);

        if (
            count($validated['quantities']) !== $count ||
            count($validated['conditions']) !== $count
        ) {
            throw ValidationException::withMessages([
                'loan_detail_ids' => 'Data buku, jumlah, dan kondisi tidak sesuai.',
            ]);
        }

        DB::transaction(function () use ($validated) {
            $loan = Loan::where('id', $validated['loan_id'])
                ->lockForUpdate()
                ->firstOrFail();

            if ($loan->status !== 'approved') {
                throw ValidationException::withMessages([
                    'loan_id' => 'Peminjaman belum disetujui atau sudah selesai.',
                ]);
            }

            foreach ($validated['loan_detail_ids'] as $index => $detailId) {
                $loanDetail = LoanDetail::where('id', $detailId)
                    ->where('loan_id', $loan->id)
                    ->lockForUpdate()
                    ->first();

                if (!$loanDetail) {
                    throw ValidationException::withMessages([
                        'loan_detail_ids' => 'Buku tidak sesuai dengan transaksi peminjaman.',
                    ]);
                }

                $reserved = LoanReturnDetail::where('loan_detail_id', $detailId)
                    ->whereHas('loanReturn', function ($query) {
                        $query->whereIn('status', ['pending', 'approved']);
                    })
                    ->sum('quantity');

                $remaining = $loanDetail->quantity - $reserved;
                $quantity = $validated['quantities'][$index];

                if ($quantity > $remaining) {
                    throw ValidationException::withMessages([
                        'quantities' => 'Jumlah pengembalian melebihi sisa buku yang belum dikembalikan.',
                    ]);
                }
            }

            $return = LoanReturn::create([
                'loan_id' => $loan->id,
                'return_date' => $validated['return_date'],
                'status' => 'pending',
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($validated['loan_detail_ids'] as $index => $detailId) {
                LoanReturnDetail::create([
                    'loan_return_id' => $return->id,
                    'loan_detail_id' => $detailId,
                    'quantity' => $validated['quantities'][$index],
                    'condition' => $validated['conditions'][$index],
                    'notes' => $validated['detail_notes'][$index] ?? null,
                ]);
            }
        });

        return redirect()->route('returns.index')
            ->with('success', 'Pengembalian berhasil dicatat dan menunggu persetujuan admin.');
    }

    // Menyetujui pengembalian
    public function approve(LoanReturn $return)
    {
        DB::transaction(function () use ($return) {
            $return = LoanReturn::where('id', $return->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($return->status !== 'pending') {
                throw ValidationException::withMessages([
                    'return' => 'Pengembalian ini sudah diproses sebelumnya.',
                ]);
            }

            // Kunci transaksi peminjaman agar persetujuan tidak tumpang tindih
            $loan = Loan::where('id', $return->loan_id)
                ->lockForUpdate()
                ->firstOrFail();

            $return->load('details');

            foreach ($return->details as $detail) {
                $loanDetail = LoanDetail::where('id', $detail->loan_detail_id)
                    ->where('loan_id', $loan->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $alreadyApproved = LoanReturnDetail::where('loan_detail_id', $loanDetail->id)
                    ->whereHas('loanReturn', function ($query) use ($return) {
                        $query->where('status', 'approved')
                            ->where('id', '!=', $return->id);
                    })
                    ->sum('quantity');

                if (($alreadyApproved + $detail->quantity) > $loanDetail->quantity) {
                    throw ValidationException::withMessages([
                        'return' => 'Jumlah pengembalian melebihi jumlah buku yang dipinjam.',
                    ]);
                }

                $book = Book::where('id', $loanDetail->book_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($detail->condition === 'good') {
                    if (($book->available_stock + $detail->quantity) > $book->stock) {
                        throw ValidationException::withMessages([
                            'stock' => 'Jumlah stok tersedia tidak valid untuk buku ' . $book->title . '.',
                        ]);
                    }

                    $book->increment('available_stock', $detail->quantity);
                } elseif ($detail->condition === 'lost') {
                    if ($book->stock < $detail->quantity) {
                        throw ValidationException::withMessages([
                            'stock' => 'Stok keseluruhan tidak mencukupi untuk penyesuaian buku hilang.',
                        ]);
                    }

                    $book->decrement('stock', $detail->quantity);
                }

                // Buku rusak tidak ditambahkan ke stok tersedia.
            }

            $return->update([
                'status' => 'approved',
                'approved_by' => auth()->id(),
                'approved_at' => now(),
            ]);

            // Periksa apakah semua buku dalam transaksi sudah dikembalikan
            $loan->load('details');

            $allReturned = true;

            foreach ($loan->details as $loanDetail) {
                $approvedQuantity = LoanReturnDetail::where('loan_detail_id', $loanDetail->id)
                    ->whereHas('loanReturn', function ($query) {
                        $query->where('status', 'approved');
                    })
                    ->sum('quantity');

                if ($approvedQuantity < $loanDetail->quantity) {
                    $allReturned = false;
                    break;
                }
            }

            if ($allReturned) {
                $loan->update([
                    'status' => 'completed',
                ]);
            }
        });

        return redirect()->route('returns.index')
            ->with('success', 'Pengembalian berhasil disetujui dan stok telah diperbarui.');
    }

    // Menolak pengembalian
    public function reject(LoanReturn $return)
    {
        if ($return->status !== 'pending') {
            return redirect()->route('returns.index')
                ->with('error', 'Pengembalian ini sudah diproses sebelumnya.');
        }

        $return->update([
            'status' => 'rejected',
        ]);

        return redirect()->route('returns.index')
            ->with('success', 'Pengajuan pengembalian berhasil ditolak.');
    }
}
