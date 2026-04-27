<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{

    public function filterBooksByParam($author, $year)
    {
        try {

            $books = Book::where('author', $author)
                ->where('year', $year)
                ->get();

            if ($books->isEmpty()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Book not found'
                ], 404);
            }

            return response()->json([
                'status' => 'success',
                'data' => $books
            ], 200);

        } catch (\Exception $e) {

            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);

        }
    }
    public function create(\Illuminate\Http\Request $request)
{
    $book = \App\Models\Book::create([
        'title' => $request->title,
        'author' => $request->author,
        'year' => $request->year,
        'description' => $request->description
    ]);

    return response()->json([
        'status' => 'success',
        'data' => $book
    ], 201);
}
public function getAll()
{
    $books = \App\Models\Book::all();

    return response()->json([
        'status' => 'success',
        'data' => $books
    ], 200);
}
public function getOne($id)
{
    $book = Book::find($id);

    if (!$book) {
        return response()->json([
            'status' => 'error',
            'message' => 'Book not found'
        ], 404);
    }

    return response()->json([
        'status' => 'success',
        'data' => $book
    ], 200);
}
public function update(Request $request, $id)
{
    $book = Book::find($id);

    if (!$book) {
        return response()->json([
            'status' => 'error',
            'message' => 'Book not found'
        ], 404);
    }

    $book->update([
        'title' => $request->title,
        'author' => $request->author,
        'year' => $request->year,
        'description' => $request->description
    ]);

    return response()->json([
        'status' => 'success',
        'data' => $book
    ], 200);
}
public function delete($id)
{
    $book = Book::find($id);

    if (!$book) {
        return response()->json([
            'status' => 'error',
            'message' => 'Book not found'
        ], 404);
    }

    $book->delete();

    return response()->json([
        'status' => 'success',
        'message' => 'Book deleted'
    ], 200);
}
    public function filterBooksByQuery(Request $request)
    {
        try {

            $author = $request->author;
            $year = $request->year;

            $books = Book::where('author', $author)
                ->where('year', $year)
                ->get();

            if ($books->isEmpty()) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Book not found'
                ], 404);
            }

            return response()->json([
                'status' => 'success',
                'data' => $books
            ], 200);

        } catch (\Exception $e) {

            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);

        }
    }

}
