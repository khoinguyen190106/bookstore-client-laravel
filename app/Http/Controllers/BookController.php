<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function detail($slug)
    {
        $book = Book::where('slug', $slug)->firstOrFail();

        $relatedBooks = Book::where('category_id', $book->category_id)
                            ->where('id', '!=', $book->id)
                            ->take(5)
                            ->get();

        return view('book-detail', compact('book', 'relatedBooks'));
    }

    //Tìm kiếm sản phẩm
    public function search(Request $request)
{
    $keyword = $request->keyword;

    $books = Book::where('title', 'LIKE', "%$keyword%")
        ->orWhere('description', 'LIKE', "%$keyword%")
        ->get();

    return view('search', compact('books', 'keyword'));
}

}
