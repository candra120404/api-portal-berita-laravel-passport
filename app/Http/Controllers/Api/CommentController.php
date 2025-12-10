<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request, $id)
    {
        $news = News::findOrFail($id);

        $validated = $request->validate([
            'content' => 'required|string',
        ]);

        $comment = $news->comments()->create([
            'content' => $validated['content'],
            'user_id' => $request->user()->id,
        ]);

        return response()->json($comment, 201);
    }
}
