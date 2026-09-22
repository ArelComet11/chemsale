<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ArticleController extends Controller
{
    public function index(Request $request): View
    {
        $articles = Article::terbit()
            ->search($request->get('q'))
            ->orderByDesc('tanggal_terbit')
            ->paginate(9);

        return view('web.berita-index', compact('articles'));
    }

    public function show(Article $article): View
    {
        abort_unless($article->status === 'terbit', 404);

        $terbaru = Article::terbit()
            ->where('id', '!=', $article->id)
            ->orderByDesc('tanggal_terbit')
            ->take(3)
            ->get();

        return view('web.berita-show', compact('article', 'terbaru'));
    }
}
