<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;

class CategoriesController extends Controller
{
    public function category(){
        return view('category');
    }

    public function store(Request $request)
    {
        $validated=$request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'status' => 'required|boolean',
        ]);

        $category=new Category();
        $category->name=$request->name;
        $category->status=$request->status;
        $category->save();
        return redirect()->route('category')->with('success', 'Category added successfully!');
    }

    // yaha se categories ko database se fetch kervaya ha 
     public function allcategories(){
        $categories=Category::all();
        return view('categories_list',compact('categories'));
        
    }

    public function deleteCategory($id){
        $categories=Category::find($id);
        $categories->delete();
        return redirect()->back()->with('danger','data deleted successfully');
        
    }

    public function editCategory($id){
        $category=Category::find($id);
        return view('categories_edit',compact('category'));
        
    }

    public function updateCategory(Request $request,$id){
        $validated=$request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
            'status' => 'required|boolean',
        ]);

        $category=Category::find($id);
        $category->name=$request->name;
        $category->status=$request->status;
        $category->save();
        return redirect()->route('categories.all')->with('success', 'Category update successfully!');
        
    }
}
