<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;
use App\Models\Download;

class DownloadController extends Controller
{
    public function downloadBook($id)
    {
        $book = Book::findOrFail($id);

        Download::create([
            'user_id' => auth()->id(),
            'book_id' => $book->id
        ]);

        return response()->download(storage_path('app/public/' . $book->pdf_file));
       
    }
    public function myDownloads()
    {
        $downloads = Download::with('book')
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('my-downloads', compact('downloads'));
    }
}
