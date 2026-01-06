<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;

class HomeController extends Controller
{
    public function index()
    {
        $categories = Category::all();

return view('home', compact('categories'));

    }

    public function category($slug)
    {
        $category = Category::where('slug', $slug)->firstOrFail();
        $books = $category->books()->paginate(12);

        return view('category', compact('category', 'books'));
    }
}
