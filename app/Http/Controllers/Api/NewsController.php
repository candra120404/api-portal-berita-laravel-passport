<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\News;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class NewsController extends Controller
{
    public function index()
    {
        $news = News::with('user', 'comments.user')->latest()->get();
        return response()->json($news);
    }

    public function show($id)
    {
        $news = News::with('user', 'comments.user')->findOrFail($id);
        return response()->json($news);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|string',
        ]);

        $news = $request->user()->news()->create($validated);

        return response()->json($news, 201);
    }

    public function update(Request $request, $id)
    {
        $news = News::findOrFail($id);

        if ($request->user()->id !== $news->user_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'title' => 'string|max:255',
            'content' => 'string',
            'image' => 'nullable|string',
        ]);

        $news->update($validated);

        return response()->json($news);
    }

    public function destroy(Request $request, $id)
    {
        $news = News::findOrFail($id);

        if ($request->user()->id !== $news->user_id) {
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $news->delete();

        return response()->json(['message' => 'News deleted']);
    }
}
