<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\Request;

class TagController extends Controller
{
    public function index()
    {
        $tags = Tag::where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('tags.index', compact('tags'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'color' => 'nullable|string|max:7',
        ]);

        Tag::create([
            'user_id' => auth()->id(),
            'name' => $validated['name'],
            'color' => $validated['color'] ?? '#6366f1',
        ]);

        return redirect()->route('tags.index');
    }

    public function destroy(Tag $tag)
    {
        abort_if($tag->user_id !== auth()->id(), 403);

        $tag->delete();

        return redirect()->route('tags.index');
    }
}