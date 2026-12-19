<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Field;

class FieldController extends Controller
{
    public function index()
    {
        $fields = Field::with('images')->paginate(9);
        $categories = Category::all();

        return view('home', compact('fields', 'categories'));
    }

    public function show($id)
    {
        $field = Field::with('images')->findOrFail($id);

        return view('detail', compact('field'));
    }
}
