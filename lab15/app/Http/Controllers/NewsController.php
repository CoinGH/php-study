<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class NewsController extends Controller
{
    public function index(): View
    {
        $news = News::with('author')->latest()->orderByDesc('id')->get();

        return view('news.index', ['articles' => $news]);
    }

    public function create(): View
    {
        return view('news.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'body' => ['required', 'string', 'max:10000'],
        ]);

        $news = new News($data);
        $news->author()->associate($request->user());
        $news->save();

        return to_route('news.show', $news);
    }

    public function show(News $news): View
    {
        $news->load(['author', 'comments' => fn ($comments) => $comments->with('author')->oldest()->orderBy('id')]);

        return view('news.show', ['news' => $news]);
    }
}
