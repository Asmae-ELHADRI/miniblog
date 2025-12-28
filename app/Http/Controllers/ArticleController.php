<?php

namespace App\Http\Controllers;

use App\Models\Article;
use Illuminate\Http\Request;

class ArticleController extends Controller
{
    public function index()
    {
        $articles = Article::where('user_id', auth()->id())
            ->latest()
            ->paginate(5);

        return view('articles.index', compact('articles'));
    }

    public function create()
    {
        return view('articles.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|min:3',
            'content' => 'required|min:10',
        ]);

        auth()->user()->articles()->create($request->all());

        return redirect()->route('articles.index');
    }

    public function show(Article $article)
    {
        $this->authorizeArticle($article);
        return view('articles.show', compact('article'));
    }

    public function edit(Article $article)
    {
        $this->authorizeArticle($article);
        return view('articles.edit', compact('article'));
    }

    public function update(Request $request, Article $article)
    {
        $this->authorizeArticle($article);

        $request->validate([
            'title' => 'required',
            'content' => 'required',
        ]);

        $article->update($request->all());

        return redirect()->route('articles.index');
    }

    public function destroy(Article $article)
    {
        $this->authorizeArticle($article);
        $article->delete();

        return redirect()->route('articles.index');
    }

    private function authorizeArticle(Article $article)
    {
        if ($article->user_id !== auth()->id()) {
            abort(403);
        }
    }
}
