<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Member;
use App\Models\Loan;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Statistik umum
        $totalBooks = Book::count();
        $totalCategories = Category::count();

        // Nilai awal statistik
        $totalMembers = 0;
        $totalLoans = 0;
        $pendingLoans = 0;

        $latestLoans = collect();

        if ($user->role === 'admin') {

            // Statistik khusus admin
            $totalMembers = Member::count();
            $totalLoans = Loan::count();

            $pendingLoans = Loan::where('status', 'pending')->count();

            // Lima peminjaman terbaru
            $latestLoans = Loan::with('member')
                ->latest()
                ->take(5)
                ->get();

        } else {

            // Cari data anggota berdasarkan akun login
            $member = Member::where('user_id', $user->id)->first();

            if ($member) {

                // Statistik peminjaman anggota
                $totalLoans = Loan::where('member_id', $member->id)->count();

                $pendingLoans = Loan::where('member_id', $member->id)
                    ->where('status', 'pending')
                    ->count();

                // Riwayat peminjaman anggota
                $latestLoans = Loan::with('member')
                    ->where('member_id', $member->id)
                    ->latest()
                    ->take(5)
                    ->get();
            }
        }

        return view('admin.dashboard', compact(
            'totalBooks',
            'totalCategories',
            'totalMembers',
            'totalLoans',
            'pendingLoans',
            'latestLoans'
        ));
    }
}
