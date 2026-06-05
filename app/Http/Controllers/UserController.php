<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Language;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class UserController extends Controller
{
    public function myBooks()
    {
        // Fetch the authenticated user's books
        $myBooks = Book::with('category')
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(5); // pagination optional

        return view('books.my_books', compact('myBooks'));
    }

    public function browsBooks(Request $request)
    {
        $q = $request->input('query');

        $books = Book::with('user', 'category')
            ->where('status', 'approved')->latest()

            ->where(function ($query) use ($q) {
                $query->where('title', 'like', "%$q%")
                    ->orWhere('author', 'like', "%$q%")
                    ->orWhereHas('category', function ($q2) use ($q) {
                        $q2->where('name', 'like', "%$q%");
                    });
            })
            ->get();

        $categories = Category::all();

        return view('books.brows_books', compact('books', 'q', 'categories'));
    }

    public function addBook()
    {
        $categories = Category::all();
        $languages = Language::all();
        return view('books.add_book', compact('categories', 'languages'));
    }

    public function createBook(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'co_authors.*' => 'nullable|string|max:255',
            'category_id' => 'required',
            'language_id' => 'nullable|exists:languages,id',
            'new_category' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|max:2048',
            'pdf_file' => 'nullable|mimes:pdf|max:10240',
            'published_at' => 'nullable|date',
            'isbn' => 'nullable|string|max:30|unique:books,isbn',
            'edition' => 'nullable|string|max:30',
            'status' => 'nullable|string|max:20',
        ], [
            'isbn.unique' => 'This book already exists in the library (duplicate ISBN).'
        ]);

        // ✅ HANDLE CATEGORY
        if ($request->category_id === 'other') {

            if (!$request->new_category) {
                return back()->withErrors(['new_category' => 'Please enter a category name'])->withInput();
            }

            $category = Category::create([
                'name' => $request->new_category
            ]);

            $validated['category_id'] = $category->id;
        } else {
            $validated['category_id'] = $request->category_id;
        }

        unset($validated['new_category']);

        // 🔍 CHECK: REJECTED BOOK FIRST
        $rejectedBook = Book::whereRaw('LOWER(title) = ?', [strtolower($request->title)])
            ->where('author', $request->author)
            ->where('edition', $request->edition)
            ->where('status', 'rejected')
            ->first();

        if ($rejectedBook) {
            return back()->withErrors([
                'title' => 'This book was previously rejected and cannot be uploaded again.'
            ])->withInput();
        }

        // Prevent duplicate title + author + edition
        $existingBook = Book::where('title', $request->title)
            ->where('author', $request->author)
            ->where('edition', $request->edition)
            ->first();

        if ($existingBook) {
            return back()->withErrors([
                'title' => 'This book already exists in the library (same title and author).'
            ]);
        }

        $validated['user_id'] = Auth::id();
        $validated['status'] = 'pending';

        // Store cover image in storage/app/public
        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('books/covers', 'public');
        }

        // Store PDF in storage/app/public
        if ($request->hasFile('pdf_file')) {
            $validated['pdf_file'] = $request->file('pdf_file')->store('books/pdfs', 'public');
        }

        unset($validated['co_authors']);
        $book = Book::create($validated);

        // SAVE CO AUTHORS
        if ($request->has('co_authors')) {

            foreach ($request->co_authors as $coAuthor) {

                if (!empty($coAuthor)) {

                    $book->coAuthors()->create([
                        'name' => $coAuthor
                    ]);
                }
            }
        }

        return redirect()->route('addbook')->with('status', 'Book added successfully!');
    }

    public function show(Book $book)
    {
        $isFavorite = auth()->check()
            ? auth()->user()->favorites()
            ->where('book_id', $book->id)
            ->exists()
            : false;

        return view('books.show_book', compact('book', 'isFavorite'));
    }

    public function editBook(Book $book)
    {
        // Ensure the user can only edit their own books
        if ($book->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        $categories = Category::all();
        $languages = Language::all();
        return view('books.edit_book', compact('book', 'categories', 'languages'));
    }

    public function updateBook(Request $request, Book $book)
    {
        // Ensure the user can only update their own books
        if ($book->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'author' => 'required|string|max:255',
            'co_authors.*' => 'nullable|string|max:255',
            'category_id' => 'required|exists:categories,id',
            'language_id' => 'nullable|exists:languages,id',
            'description' => 'nullable|string',
            'cover_image' => 'nullable|image|max:2048',
            'pdf_file' => 'nullable|mimes:pdf|max:10240',
            'published_at' => 'nullable|date',
            'isbn' => 'nullable|string|max:30',
            'edition' => 'nullable|string|max:30',
        ]);

        if ($request->hasFile('cover_image')) {
            $validated['cover_image'] = $request->file('cover_image')->store('books/covers', 'public');
        }

        if ($request->hasFile('pdf_file')) {
            $validated['pdf_file'] = $request->file('pdf_file')->store('books/pdfs', 'public');
        }

        unset($validated['co_authors']);
        $book->update($validated);
        // DELETE OLD CO AUTHORS
        $book->coAuthors()->delete();

        // SAVE NEW CO AUTHORS
        if ($request->has('co_authors')) {

            foreach ($request->co_authors as $coAuthor) {

                if (!empty($coAuthor)) {

                    $book->coAuthors()->create([
                        'name' => $coAuthor
                    ]);
                }
            }
        }

        return redirect()->route('my.books')->with('status', 'Book updated successfully!');
    }

    public function destroyBook(Book $book)
    {
        // Ensure the user can only delete their own book
        if ($book->user_id !== auth()->id()) {
            abort(403, 'Unauthorized');
        }

        // Delete cover image if exists
        if ($book->cover_image && Storage::disk('public')->exists($book->cover_image)) {
            Storage::disk('public')->delete($book->cover_image);
        }

        // Delete PDF file if exists
        if ($book->pdf_file && Storage::disk('public')->exists($book->pdf_file)) {
            Storage::disk('public')->delete($book->pdf_file);
        }

        $book->delete();

        return back()->with('status', 'Book deleted successfully!');
    }
}
