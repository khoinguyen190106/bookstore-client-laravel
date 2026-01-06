<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Book;

class CategoryController extends Controller
{
    public function show($slug)
    {
        // Tìm danh mục theo slug
        $category = Category::where('slug', $slug)->first();

        if (!$category) {
            abort(404, 'Danh mục không tồn tại');
        }

        // Lấy danh sách sách thuộc danh mục
        $books = Book::where('category_id', $category->id)->get();

        return view('category.books', compact('category', 'books'));
    }
}
