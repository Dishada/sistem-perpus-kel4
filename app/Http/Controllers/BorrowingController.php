<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrowing;
use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class BorrowingController extends Controller
{
    public function index()
    {
        $borrowings = Borrowing::with(['user', 'member', 'book'])->latest()->get();

        return view('borrowing.index', compact('borrowings'));
    }

    public function create()
    {
        $members = Member::all();
        $books = Book::where('stock', '>', 0)->get();

        return view('borrowing.create', compact('members', 'books'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'member_id' => 'required|exists:members,id',
            'book_id'   => 'required|exists:books,id',
        ]);

        try {
            DB::transaction(function () use ($request) {
                // Lock baris buku agar aman jika ada akses bersamaan
                $book = Book::lockForUpdate()->findOrFail($request->book_id);

                if ($book->stock < 1) {
                    throw new \RuntimeException('Stok buku habis!');
                }

                Borrowing::create([
                    'user_id'     => Auth::id(),
                    'member_id'   => $request->member_id,
                    'book_id'     => $request->book_id,
                    'borrow_date' => now()->toDateString(),
                    'due_date'    => now()->addDays(7)->toDateString(),
                    'status'      => 'borrowed',
                ]);

                $book->decrement('stock');
            });

            return redirect()
                ->route('borrowings.index')
                ->with('success', 'Peminjaman berhasil dicatat!');
        } catch (\RuntimeException $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        } catch (\Throwable $e) {
            return back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat menyimpan data peminjaman.');
        }
    }

    public function returnBook(Borrowing $borrowing)
    {
        if ($borrowing->status === 'returned') {
            return back()->with('error', 'Buku ini sudah dikembalikan.');
        }

        try {
            DB::transaction(function () use ($borrowing) {
                $borrowing->update([
                    'return_date' => now()->toDateString(),
                    'status'      => 'returned',
                ]);

                $borrowing->book()->increment('stock');
            });

            return redirect()
                ->route('borrowings.index')
                ->with('success', 'Buku berhasil dikembalikan!');
        } catch (\Throwable $e) {
            return back()
                ->with('error', 'Terjadi kesalahan saat memproses pengembalian buku.');
        }
    }
}