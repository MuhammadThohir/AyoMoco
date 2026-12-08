<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // Menampilkan daftar buku
    public function index(Request $request)
    {
        $books = Book::with('category')
            ->when($request->search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('author', 'like', "%{$search}%")
                      ->orWhere('isbn', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.books.index', compact('books'));
    }

    // Form tambah buku
    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.books.create', compact('categories'));
    }

    // Menyimpan buku
    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'isbn' => 'required|string|max:30|unique:books,isbn',
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'publication_year' => 'nullable|integer|min:1000|max:2100',
            'description' => 'nullable|string',
            'stock' => 'required|integer|min:0',
            'shelf_location' => 'nullable|string|max:255',
        ]);

        $validated['available_stock'] = $validated['stock'];

        Book::create($validated);

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil ditambahkan!');
    }

    // Form edit buku
    public function edit(Book $book)
    {
        $categories = Category::orderBy('name')->get();

        return view('admin.books.edit', compact('book', 'categories'));
    }

    // Memperbarui buku
    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'category_id' => 'required|exists:categories,id',
            'isbn' => 'required|string|max:30|unique:books,isbn,' . $book->id,
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'publisher' => 'nullable|string|max:255',
            'publication_year' => 'nullable|integer|min:1000|max:2100',
            'description' => 'nullable|string',
            'stock' => 'required|integer|min:0',
            'shelf_location' => 'nullable|string|max:255',
        ]);

        // Menjaga jumlah buku yang sedang dipinjam
        $borrowed = $book->stock - $book->available_stock;

        if ($validated['stock'] < $borrowed) {
            return back()
                ->withInput()
                ->withErrors([
                    'stock' => 'Stok tidak boleh lebih kecil dari jumlah buku yang sedang dipinjam.'
                ]);
        }

        $validated['available_stock'] =
            $validated['stock'] - $borrowed;

        $book->update($validated);

        return redirect()->route('books.index')
            ->with('success', 'Data buku berhasil diperbarui!');
    }

    // Menghapus buku
    public function destroy(Book $book)
    {
        if (
            $book->loanDetails()->exists() ||
            $book->stockLogs()->exists()
        ) {
            return redirect()->route('books.index')
                ->with('error', 'Buku tidak dapat dihapus karena memiliki riwayat transaksi.');
        }

        $book->delete();

        return redirect()->route('books.index')
            ->with('success', 'Buku berhasil dihapus!');
    }
}
