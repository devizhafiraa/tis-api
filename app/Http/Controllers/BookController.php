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