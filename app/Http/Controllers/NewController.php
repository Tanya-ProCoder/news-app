<?php

namespace App\Http\Controllers;

use App\Models\News;
use Illuminate\Http\Request;

class NewController extends Controller
{
    public function index()
    {
        $news = News::all();
        return view('news.index', compact('news'));
    }

    public function show($id)
    {
        $news = News::findOrFail($id);
        return view('news.newView', compact('news'));
    }

    public function create()
    {
        return view('news.addNew');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $news = new News();
        $news->title = $request->title;
        $news->content = $request->content;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $news->image = file_get_contents($image->getRealPath());
        }

        $news->save();

        return redirect()->route('news.index')->with('success', 'Новость успешно добавлена!');
    }

    public function edit($id)
    {
        $news = News::findOrFail($id);
        return view('news.addNew', compact('news'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $news = News::findOrFail($id);
        $news->title = $request->title;
        $news->content = $request->content;

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $news->image = file_get_contents($image->getRealPath());
        }

        $news->save();

        return redirect()->route('news.show', $id)->with('success', 'Новость успешно обновлена!');
    }
}