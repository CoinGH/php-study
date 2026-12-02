<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, News $news): RedirectResponse
    {
        $data = $request->validate([
            'body' => ['required', 'string', 'max:2000'],
        ]);

        $comment = $news->comments()->make($data);
        $comment->author()->associate($request->user());
        $comment->save();

        return to_route('news.show', $news)->withFragment('comments');
    }
}
