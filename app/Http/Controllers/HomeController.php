<?php

namespace App\Http\Controllers;

use App\Models\AboutSection;
use App\Models\Book;
use App\Models\Category;
use App\Models\Contact;
use App\Models\ContactSetting;
use Illuminate\Http\Request;

class HomeController extends Controller
{

    public function home(Request $request)
    {
        if ($request->user()->usertype === 'user') {
            // Load data for user dashboard
            $totalBooks = Book::count();
            $myBooks = Book::where('user_id', auth()->id())->count();
            $totalCategories = Category::count();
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

            return view('dashboard', compact(
                'totalBooks',
                'myBooks',
                'totalCategories',
                'recentMyBooks',
                'months',
                'booksPerMonth'
            ));
        } else {
            return redirect()->route('admin.dashboard');
        }
    }

    public function index(Request $request)
    {
        if ($request->user()->usertype == 'admin') {
            return view('admin.dashboard');
        } else {
            return redirect()->route('dashboard');
        }
    }

    public function showDataInHome()
    {
        $categories = Category::all();
        $books = Book::where('status', 'approved')->latest()->get();
        $about = AboutSection::first();
        $contact = ContactSetting::first();
        return view('home', compact('categories', 'books', 'about', 'contact'));
    }

    public function search(Request $request)
    {
        $q = $request->input('query');

        $books = Book::with('user', 'category')
            ->where('title', 'like', "%$q%")
            ->orWhere('author', 'like', "%$q%")
            ->orWhereHas('category', function ($query) use ($q) {
                $query->where('name', 'like', "%$q%");
            })
            ->get();

        $categories = Category::all();
        $about = AboutSection::first();

        return view('home', compact('books', 'q', 'categories', 'about'));
    }

    public function show(Book $book)
    {
        $isFavorite = auth()->check()
            ? auth()->user()->favorites()
            ->where('book_id', $book->id)
            ->exists()
            : false;

        return view('books.show', compact('book', 'isFavorite'));
    }

    public function showCategory($id)
    {
        $categories = Category::all();

        $books = Book::with('user', 'category')
            ->where('category_id', $id)
            ->get();
        $about = AboutSection::first();

        return view('home', compact('books', 'categories', 'about'));
    }
}
