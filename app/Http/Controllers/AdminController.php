<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Download;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
  public function addcategory()
  {
    if (!auth()->user()->isActive()) {
      abort(403, 'Your account is inactive. You cannot perform this action');
    }
    return view('admin.add_category');
  }

  public function createcategory(Request $request)
  {
    if (!auth()->user()->isActive()) {
      abort(403, 'Your account is inactive. You cannot perform this action');
    }
    if (!auth()->user()->isActive()) {
      abort(403, 'Your account is inactive.');
    }

    $category = new Category();
    $category->name = $request->name;
    $category->save();
    return redirect()->route('admin.addcategory')->with('status', 'Added Successfully!');
  }
  // End Method

  public function editCategory(Category $cat)
  {
    if (!auth()->user()->isActive()) {
      abort(403, 'Your account is inactive. You cannot perform this action');
    }
    return view('admin.edit_category', ['category' => $cat]);
  }
  // End Method

  public function updateCategory(Request $request, Category $cat)
  {
    if (!auth()->user()->isActive()) {
      abort(403, 'Your account is inactive. You cannot perform this action');
    }
    $validated = $request->validate([
      'name' => 'required|string|max:255',
    ]);

    $cat->update($validated); // ✅ use directly

    return redirect()->route('admin.allcategories')
      ->with('status', 'Category updated successfully!');
  }
  // End Method

  public function destroyCategory($id)
  {
    if (!auth()->user()->isActive()) {
      abort(403, 'Your account is inactive. You cannot perform this action');
    }
    $category = Category::findOrFail($id);
    $category->delete();
    return back()->with('status', 'Category deleted successfully!');
  }

  public function addBook()
  {
    if (!auth()->user()->isActive()) {
      abort(403, 'Your account is inactive. You cannot perform this action');
    }
    $categories = Category::all();
    return view('admin.add_book', compact('categories'));
  }

  public function createBook(Request $request)
  {
    if (!auth()->user()->isActive()) {
      abort(403, 'Your account is inactive. You cannot perform this action');
    }

    $validated = $request->validate([
      'title' => 'required|string|max:255',
      'author' => 'required|string|max:255',
      'category_id' => 'required',
      'new_category' => 'nullable|string|max:255',
      'description' => 'nullable|string',
      'cover_image' => 'nullable|image|max:2048',
      'pdf_file' => 'nullable|mimes:pdf|max:10240',
      'published_at' => 'nullable|date',
      'isbn' => 'nullable|string|max:30|unique:books,isbn',
      'edition' => 'nullable|string|max:30',
    ], [
      'isbn.unique' => 'This book already exists in the library (duplicate ISBN).'
    ]);

    // ✅ HANDLE CATEGORY
    if ($request->category_id === 'other') {

      if (!$request->new_category) {
        return back()->withErrors([
          'new_category' => 'Please enter a category name'
        ])->withInput();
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

    // 🔍 CHECK: NORMAL DUPLICATE
    $existingBook = Book::where('title', $request->title)
      ->where('author', $request->author)
      ->where('edition', $request->edition)
      ->first();

    if ($existingBook) {
      return back()->withErrors([
        'title' => 'This book already exists in the library (same title, author, and edition).'
      ])->withInput();
    }

    $validated['user_id'] = Auth::id();
    $validated['status'] = 'pending'; // ✅ always set default

    // ✅ FILES
    if ($request->hasFile('cover_image')) {
      $validated['cover_image'] = $request->file('cover_image')
        ->store('books/covers', 'public');
    }

    if ($request->hasFile('pdf_file')) {
      $validated['pdf_file'] = $request->file('pdf_file')
        ->store('books/pdfs', 'public');
    }

    // ✅ SAVE
    Book::create($validated);

    return redirect()->route('admin.addbook')
      ->with('status', 'Book Added Successfully!');
  }

  public function showBook(Book $book)
  {
    return view('admin.show_book', compact('book'));
  }
  // End Method

  public function editBook($id)
  {
    if (!auth()->user()->isActive()) {
      abort(403, 'Your account is inactive. You cannot perform this action');
    }
    $book = Book::findOrFail($id);

    $categories = Category::all();
    return view('admin.edit_book', compact('book', 'categories'));
  }
  // End Method

  public function updateBook(Request $request, $id)
  {
    if (!auth()->user()->isActive()) {
      abort(403, 'Your account is inactive. You cannot perform this action');
    }
    $book = Book::findOrFail($id);

    $validated = $request->validate([
      'title' => 'required|string|max:255',
      'author' => 'required|string|max:255',
      'category_id' => 'required|exists:categories,id',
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

    $book->update($validated);

    return redirect()->route('admin.allbooks')->with('status', 'Book updated successfully!');
  }
  // End Method

  public function destroyBook($id)
  {
    if (!auth()->user()->isActive()) {
      abort(403, 'Your account is inactive. You cannot perform this action');
    }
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
  // End Method

  public function allBooks()
  {
    $book = Book::all();
    $category = Category::all();
    return view('admin.allbooks', compact('book', 'category'));
  }
  // End Method

  public function allCategories()
  {
    $category = Category::all();
    return view('admin.allcategories', compact('category'));
  }
  // End Method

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
  // End Method

  public function pendingBooks()
  {
    $books = Book::where('status', 'pending')->get();
    return view('admin.pending_books', compact('books'));
  }
  // End Method

  public function approveBook($id)
  {
    if (!auth()->user()->isActive()) {
      abort(403, 'Your account is inactive. You cannot perform this action');
    }

    $book = Book::find($id);
    $book->status = 'approved';
    $book->save();

    return back()->with('success', 'Book Approved Successfully');
  }
  // End Method

  public function rejectBook($id)
  {
    if (!auth()->user()->isActive()) {
      abort(403, 'Your account is inactive. You cannot perform this action');
    }

    $book = Book::findOrFail($id); // safer

    $book->status = 'rejected';
    $book->save();

    return back()->with('success', 'Book has been rejected successfully.');
  }
  // End Method

  // List all users with search and stats
  public function allUsers(Request $request)
  {
    $search = $request->search;
    $users = User::withCount(['books', 'downloads'])
      ->when($search, function ($query) use ($search) {
        $query->where('name', 'like', "%$search%")
          ->orWhere('email', 'like', "%$search%");
      })
      ->latest()
      ->paginate(10);
    return view('users.all_users', compact('users', 'search'));
  }

  // Toggle ENUM status
  public function toggleStatus($id)
  {
    if (!auth()->user()->isActive()) {
      abort(403, 'Your account is inactive. You cannot perform this action');
    }

    $user = User::findOrFail($id);
    $user->status = $user->status === 'active' ? 'inactive' : 'active';
    $user->save();

    return back()->with('status', 'User status updated');
  }

  // Update role
  public function updateRole(Request $request, $id)
  {
    if (!auth()->user()->isActive()) {
      abort(403, 'Your account is inactive. You cannot perform this action');
    }

    $request->validate([
      'role' => 'required|in:user,admin'
    ]);

    $user = User::findOrFail($id);
    $user->usertype = $request->role;
    $user->save();

    return back()->with('status', 'User role updated');
  }

  // Delete user
  public function destroyUser($id)
  {
    if (!auth()->user()->isActive()) {
      abort(403, 'Your account is inactive. You cannot perform this action');
    }

    $user = User::findOrFail($id);

    if ($user->id == auth()->id()) {
      return back()->withErrors(['error' => 'You cannot delete yourself']);
    }

    $user->delete();
    return back()->with('status', 'User deleted successfully');
  }
}
