<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Favorite;

class FavoriteController extends Controller
{

    public function toggleFavorite($id)
    {
        $favorite = Favorite::where('user_id', auth()->id())
            ->where('book_id', $id)
            ->first();

        if ($favorite) {

            // remove from favorites
            $favorite->delete();

            return back()->with('success', 'Removed from favorites');
        } else {

            // add to favorites
            Favorite::create([
                'user_id' => auth()->id(),
                'book_id' => $id
            ]);

            return back()->with('success', 'Added to favorites');
        }
    }

    public function myFavorites()
    {
        $favorites = auth()->user()->favorites()->with('book')->get();

        return view('favorites', compact('favorites'));
    }
}
