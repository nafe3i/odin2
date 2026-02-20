<?php

namespace App\Http\Controllers;

use App\Models\Link;
use App\Models\Favorite;
use Illuminate\Http\Request;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class FavoriteController extends Controller
{
    use AuthorizesRequests;

    public function index()
    {
        $favorites = auth()->user()->favoriteLinks()
            ->with(['categorie', 'tags'])
            ->latest()
            ->get();

        return view('favorites.index', compact('favorites'));
    }

    public function toggle(Link $link)
    {
        $favorite = Favorite::where('user_id', auth()->id())
            ->where('link_id', $link->id)
            ->first();

        if ($favorite) {
            $favorite->delete();
            return response()->json(['favorited' => false]);
        } else {
            Favorite::create([
                'user_id' => auth()->id(),
                'link_id' => $link->id
            ]);
            return response()->json(['favorited' => true]);
        }
    }

    public function destroy(Link $link)
    {
        Favorite::where('user_id', auth()->id())
            ->where('link_id', $link->id)
            ->delete();

        return redirect()->route('favorites.index')
            ->with('success', 'Lien retiré des favoris');
    }
}
