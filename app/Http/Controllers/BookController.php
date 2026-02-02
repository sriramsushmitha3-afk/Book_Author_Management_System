<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Book;

class BookController extends Controller
{
    public function index()
    {
        return Book::with('author')->get();
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title'     => 'required|string|max:255',
            'author_id' => 'required|exists:authors,id'
        ]);

        return Book::create($validated);
    }
    public function show($id)
    {
        return Book::with('author')->findOrFail($id);
    }
    public function update(Request $request, $id)
    {
        $book = Book::findOrFail($id);

        $validated = $request->validate([
            'title'     => 'required|string|max:255',
            'author_id' => 'required|exists:authors,id'
        ]);

        $book->update($validated);
        return $book;
    }
    public function destroy($id)
    {
        Book::findOrFail($id)->delete();
        return response()->json(['message' => 'Book deleted']);
    }
}
