<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Series;

class SeriesController extends Controller
{
    public function show($slug)
    {
        $series = Series::where('slug', $slug)->firstOrFail();

        $books = $series->books()
                        ->paginate(12);


        return view('series.show', compact('series', 'books'));
    }
}

