<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Download;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{

  public function addcategory()
  {
    return view('admin.add_category');
  }

  public function createcategory(Request $request)
  {
    $category = new Category();
    $category->name = $request->name;
    $category->save();
    return redirect()->route('admin.addcategory')->with('status', 'Added Successfully!');
  }

  public function addBook()
  {
    $categories = Category::all();
    return view('admin.add_book', compact('categories'));
  }

  public function createBook(Request $request)
  {
    $validated = $request->validate([
      'title' => 'required|string|max:255',
      'author' => 'required|string|max:255',
      'category_id' => 'required|exists:categories,id',
      'description' => 'nullable|string',
      'cover_image' => 'nullable|image|max:2048',
      'pdf_file' => 'nullable|mimes:pdf|max:10240',
      'published_at' => 'nullable|date',
      'isbn' => 'nullable|string|max:30|unique:books,isbn',
      'edition' => 'nullable|string|max:30',
    ], [
      'isbn.unique' => 'This book already exists in the library (duplicate ISBN).'
    ]);

    // Prevent duplicate title + author
    $existingBook = Book::where('title', $request->title)
      ->where('author', $request->author)
      ->first();

    if ($existingBook) {
      return back()->withErrors([
        'title' => 'This book already exists in the library (same title and author).'
      ]);
    }

    $validated['user_id'] = Auth::User()->id;

    // if ($request->hasFile('cover_image')) {
    //   $file = $request->file('cover_image');
    //   $filename = time() . '_' . $file->getClientOriginalName();
    //   $file->move(public_path('books/covers'), $filename);
    //   $validated['cover_image'] = 'books/covers/' . $filename;
    // }
    // if ($request->hasFile('pdf_file')) {
    //   $file = $request->file('pdf_file');
    //   $filename = time() . '_' . $file->getClientOriginalName();
    //   $file->move(public_path('books/pdfs'), $filename);
    //   $validated['pdf_file'] = 'books/pdfs/' . $filename;
    // }

    if ($request->hasFile('cover_image')) {
      $path = $request->file('cover_image')->store('books/covers', 'public');
      $validated['cover_image'] = $path;
    }
    if ($request->hasFile('pdf_file')) {
      $path = $request->file('pdf_file')->store('books/pdfs', 'public');
      $validated['pdf_file'] = $path;
    }

    Book::create($validated);

    return redirect()->route('admin.addbook')->with('status', 'Added Successfully!');
  }

  public function destroyBook($id)
  {
    $book = Book::findOrFail($id);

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

  public function allBooks()
  {
    $book = Book::all();
    return view('admin.allbooks', compact('book'));
  }

  public function allCategories() {
    $category = Category::all();
    return view('admin.allcategories', compact('category'));
  }

  public function adminDashboard()
  {
    $totalBooks = Book::count();
    $totalDownloads = Download::count();
    $totalCategories = Category::count();
    $pendingBooks = Book::where('status', 'pending')->count();
    $recentMyBooks = Book::where('user_id', auth()->id())->latest()->take(6)->get();

    // For chart
    $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'];
    $booksPerMonth = Book::selectRaw('MONTH(created_at) as month, COUNT(*) as count')
      ->where('user_id', auth()->id())
      ->groupBy('month')
      ->pluck('count', 'month')
      ->toArray();

    // Fill missing months with 0
    $booksPerMonth = array_map(fn($m) => $booksPerMonth[$m] ?? 0, range(1, 12));

    return view('admin.dashboard', compact(
      'totalBooks',
      'totalDownloads',
      'totalCategories',
      'pendingBooks',
      'recentMyBooks',
      'months',
      'booksPerMonth'
    ));
  }

  public function pendingBooks()
  {
    $books = Book::where('status', 'pending')->get();
    return view('admin.pending_books', compact('books'));
  }

  public function approveBook($id)
  {
    $book = Book::find($id);
    $book->status = 'approved';
    $book->save();

    return back()->with('success', 'Book Approved Successfully');
  }

  public function rejectBook($id)
  {
    $book = Book::find($id);
    $book->status = 'rejected';
    $book->save();

    return back()->with('success', 'Book Rejected');
  }
}
