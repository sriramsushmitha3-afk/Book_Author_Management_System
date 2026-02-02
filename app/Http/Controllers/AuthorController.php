<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Author;

class AuthorController extends Controller
{
    public function index()
    {
        return Author::all();
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|unique:authors,email'
        ]);

        return Author::create($validated);
    }
    public function show($id)
    {
        return Author::with('books')->findOrFail($id);
    }
    public function update(Request $request, $id)
    {
        // dd($request->all());

        $author = Author::findOrFail($id);

        $validated = $request->validate([
            'name'  => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:authors,email,' . $id
        ]);

        $author->update($validated);
        return response()->json($author);
    }
    public function destroy($id)
    {
        Author::findOrFail($id)->delete();
        return response()->json(['message' => 'Author deleted']);
    }
}
