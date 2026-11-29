<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\BorrowingDetail;
use App\Models\Member;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalTitles = Book::count();
        $totalStock = Book::sum('stock');
        $totalMembers = Member::count();
        $activeBorrowings = Borrowing::where('status', 'borrowed')->count();
        $activeCopies = BorrowingDetail::whereHas('borrowing', function ($query) {
            $query->where('status', 'borrowed');
        })->sum('quantity');

        return view('dashboard', compact(
            'totalTitles',
            'totalStock',
            'totalMembers',
            'activeBorrowings',
            'activeCopies',
        ));
    }
}
