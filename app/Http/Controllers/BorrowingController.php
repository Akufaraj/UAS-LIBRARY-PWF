<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class BorrowingController extends Controller
{
    public function index(): View
    {
        $borrowings = Borrowing::with(['member', 'user'])
            ->withCount('details')
            ->orderByDesc('borrow_date')
            ->orderByDesc('id')
            ->get();

        return view('borrowings.index', compact('borrowings'));
    }

    public function create(): View
    {
        $members = Member::orderBy('name')->get();
        $books = Book::with('category')->orderBy('title')->get();

        return view('borrowings.create', compact('members', 'books'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'member_id' => ['required', 'exists:members,id'],
            'borrow_date' => ['required', 'date'],
            'books' => ['required', 'array', 'min:1'],
            'books.*.book_id' => ['required', 'exists:books,id'],
            'books.*.quantity' => ['required', 'integer', 'min:1'],
        ]);

        $items = collect($data['books'])
            ->groupBy('book_id')
            ->map(function ($rows, $bookId) {
                return [
                    'book_id' => (int) $bookId,
                    'quantity' => $rows->sum('quantity'),
                ];
            })
            ->values();

        $borrowing = DB::transaction(function () use ($data, $items) {
            $borrowing = Borrowing::create([
                'user_id' => Auth::id(),
                'member_id' => $data['member_id'],
                'borrow_date' => $data['borrow_date'],
                'due_date' => Carbon::parse($data['borrow_date'])->addDays(7)->toDateString(),
                'return_date' => null,
                'status' => 'borrowed',
            ]);

            foreach ($items as $item) {
                $book = Book::lockForUpdate()->find($item['book_id']);

                if ($book->stock < $item['quantity']) {
                    throw ValidationException::withMessages([
                        'books' => 'Stok buku "'.$book->title.'" tidak mencukupi. Stok tersedia: '.$book->stock.'.',
                    ]);
                }

                $borrowing->details()->create([
                    'book_id' => $book->id,
                    'quantity' => $item['quantity'],
                ]);

                $book->decrement('stock', $item['quantity']);
            }

            return $borrowing;
        });

        return redirect()->route('borrowings.show', $borrowing)->with('success', 'Peminjaman berhasil dicatat.');
    }

    public function show(Borrowing $borrowing): View
    {
        $borrowing->load(['user', 'member', 'details.book']);

        return view('borrowings.show', compact('borrowing'));
    }

    public function returnBook(Borrowing $borrowing): RedirectResponse
    {
        DB::transaction(function () use ($borrowing) {
            $borrowing = Borrowing::lockForUpdate()->findOrFail($borrowing->id);

            if ($borrowing->status === 'returned') {
                throw ValidationException::withMessages([
                    'borrowing' => 'Transaksi peminjaman ini sudah dikembalikan.',
                ]);
            }

            $borrowing->update([
                'return_date' => now()->toDateString(),
                'status' => 'returned',
            ]);

            foreach ($borrowing->details as $detail) {
                Book::whereKey($detail->book_id)->increment('stock', $detail->quantity);
            }
        });

        return redirect()->route('borrowings.show', $borrowing)->with('success', 'Buku berhasil dikembalikan.');
    }
}
