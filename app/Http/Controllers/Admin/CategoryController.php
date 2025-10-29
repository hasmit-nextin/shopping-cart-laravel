<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $categories = Category::orderBy('category_id', 'desc')->paginate(15);
        return view('Admin.Category.Index', compact('categories'));
    }

    public function create()
    {
        return view('Admin.Category.Create');
    }

  public function store(Request $request)
{
    try {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name',
        ]);

        Category::create(['name' => $request->name]);

        return response()->json([
            'status' => 200,
            'msg' => 'Category created successfully!',
        ]);
    } catch (\Exception $e) {
        return response()->json([
            'status' => 500,
            'msg' => $e->getMessage(),
        ]);
    }
}


    public function edit($id)
    {
        $category = Category::findOrFail($id);
        return view('Admin.Category.Edit', compact('category'));
    }

    public function update(Request $request, $id)
    {
        $request->validate(['name' => 'required|string|max:255']);
        $category = Category::findOrFail($id);
        $category->update(['name' => $request->name]);

        return response()->json([
            'status' => 200,
            'msg' => 'Category updated successfully!',
        ]);
    }

    public function destroy($id)
    {
        $category = Category::findOrFail($id);
        $category->delete();

        return response()->json([
            'status' => 200,
            'msg' => 'Category deleted successfully!',
        ]);
    }
}
