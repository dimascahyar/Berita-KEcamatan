<?php

namespace App\Http\Controllers;

use App\Models\News;
use App\Models\NewsCategory;
use Illuminate\Http\Request;

class NewsController extends Controller
{
    // app/Http/Controllers/NewsController.php

// ...
public function show(string $slug)
{
    // Menggunakan firstOrFail untuk mencari berita berdasarkan slug
    $news = News::where('slug', $slug)->firstOrFail();

    $newests = News::latest()->limit(5)->get();

    return view('news.show', compact('news', 'newests'));
}

    public function category($slug)
    {
        $category = NewsCategory::where('slug', $slug)->first();

        return view('news.category', compact('category'));
    }
}
