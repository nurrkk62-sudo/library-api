<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index()
    {
        return response()->json(Book::with('genre')->get());
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required',
            'author' => 'required',
            'year' => 'required',
            'genre_id' => 'required|exists:genres,id',
        ]);

        $book = Book::create($request->all());

        return response()->json([
            'message' => 'Book berhasil ditambahkan',
            'data' => $book
        ], 201);
    }

    public function show(string $id)
    {
        $book = Book::with('genre')->findOrFail($id);

        return response()->json($book);
    }

    public function update(Request $request, string $id)
    {
        $book = Book::findOrFail($id);

        $request->validate([
            'title' => 'required',
            'author' => 'required',
            'year' => 'required',
            'genre_id' => 'required|exists:genres,id',
        ]);

        $book->update($request->all());

        return response()->json([
            'message' => 'Book berhasil diperbarui',
            'data' => $book
        ]);
    }

    public function destroy(string $id)
    {
        $book = Book::findOrFail($id);
        $book->delete();

        return response()->json([
            'message' => 'Book berhasil dihapus'
        ]);
    }
}