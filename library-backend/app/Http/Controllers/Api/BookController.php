<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class BookController extends Controller
{
    // GET ALL BOOKS
    public function index()
    {
        try {
            $books = Book::all();
            return response()->json([
                'success' => true,
                'message' => $books->isEmpty() ? 'No books found' : 'Books retrieved successfully',
                'data' => $books,
                'count' => $books->count()
            ], 200);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving books',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    // CREATE BOOK
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'judul' => 'required|string|max:255',
            'pengarang' => 'required|string|max:255',
            'penerbit' => 'required|string|max:255',
            'tahun_terbit' => 'required|integer|min:1900|max:' . date('Y'),
            'jumlah_halaman' => 'required|integer|min:1',
            'kategori' => 'required|in:Fiksi,Non-Fiksi,Komik,Biografi,Ilmiah',
            'isbn' => 'required|string|unique:books,isbn',
            'status' => 'required|in:Tersedia,Dipinjam'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $book = Book::create($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Book created successfully',
            'data' => $book
        ], 201);
    }

    // GET SINGLE BOOK
    public function show($id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'success' => false,
                'message' => 'Book not found'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $book
        ], 200);
    }

    // UPDATE BOOK
    public function update(Request $request, $id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'success' => false,
                'message' => 'Book not found'
            ], 404);
        }

        $validator = Validator::make($request->all(), [
            'judul' => 'string|max:255',
            'pengarang' => 'string|max:255',
            'penerbit' => 'string|max:255',
            'tahun_terbit' => 'integer|min:1900|max:' . date('Y'),
            'jumlah_halaman' => 'integer|min:1',
            'kategori' => 'in:Fiksi,Non-Fiksi,Komik,Biografi,Ilmiah',
            'isbn' => 'string|unique:books,isbn,' . $id,
            'status' => 'in:Tersedia,Dipinjam'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $book->update($request->all());

        return response()->json([
            'success' => true,
            'message' => 'Book updated successfully',
            'data' => $book
        ], 200);
    }

    // DELETE BOOK
    public function destroy($id)
    {
        $book = Book::find($id);

        if (!$book) {
            return response()->json([
                'success' => false,
                'message' => 'Book not found'
            ], 404);
        }

        $book->delete();

        return response()->json([
            'success' => true,
            'message' => 'Book deleted successfully'
        ], 200);
    }
}