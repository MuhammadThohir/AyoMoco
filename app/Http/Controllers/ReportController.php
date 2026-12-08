<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Member;
use App\Models\Loan;
use App\Models\LoanReturn;

class ReportController extends Controller
{
    public function index()
    {
        // Ringkasan data perpustakaan
        $totalBooks = Book::count();
        $totalMembers = Member::count();
        $totalLoans = Loan::count();
        $totalReturns = LoanReturn::count();

        // Ringkasan status peminjaman
        $pendingLoans = Loan::where('status', 'pending')->count();
        $approvedLoans = Loan::where('status', 'approved')->count();
        $completedLoans = Loan::where('status', 'completed')->count();

        // Ringkasan status pengembalian
        $pendingReturns = LoanReturn::where('status', 'pending')->count();
        $approvedReturns = LoanReturn::where('status', 'approved')->count();
        $rejectedReturns = LoanReturn::where('status', 'rejected')->count();

        // Data terbaru
        $books = Book::with('category')
            ->latest()
            ->take(10)
            ->get();

        $members = Member::latest()
            ->take(10)
            ->get();

        $loans = Loan::with(['member', 'details.book'])
            ->latest()
            ->take(10)
            ->get();

        $returns = LoanReturn::with([
            'loan.member',
            'details.loanDetail.book',
            'approver'
        ])
            ->latest()
            ->take(10)
            ->get();

        return view('admin.reports.index', compact(
            'totalBooks',
            'totalMembers',
            'totalLoans',
            'totalReturns',
            'pendingLoans',
            'approvedLoans',
            'completedLoans',
            'pendingReturns',
            'approvedReturns',
            'rejectedReturns',
            'books',
            'members',
            'loans',
            'returns'
        ));
    }
}
