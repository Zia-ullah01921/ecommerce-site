<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class IndexController extends Controller
{
    public function welcome(){
        $categories = Category::with('products')->get();
        return view('welcome', compact('categories'));
    }
}
