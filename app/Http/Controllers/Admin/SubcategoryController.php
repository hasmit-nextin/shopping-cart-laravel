<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Models\Subcategory;

class SubcategoryController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    // LIST
    public function index()
    {
        $subcategories = Subcategory::with('category')->orderBy('subcategory_id', 'desc')->paginate(15);
        return view('Admin.Subcategory.Index', compact('subcategories'));
    }

    // ADD FORM
    public function create()
    {
        $categories = Category::all();
        return view('Admin.Subcategory.Create', compact('categories'));
    }

    // STORE
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,category_id',
            'name' => 'required|string|max:255|unique:subcategories,name',
            'description' => 'nullable|string',
        ]);

        Subcategory::create($request->only('category_id', 'name', 'description'));

        return response()->json(['status' => 200, 'msg' => 'Subcategory created successfully!']);
    }

    // EDIT FORM
    public function edit($id)
    {
        $subcategory = Subcategory::findOrFail($id);
        $categories = Category::all();
        return view('Admin.Subcategory.Edit', compact('subcategory', 'categories'));
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $request->validate([
            'category_id' => 'required|exists:categories,category_id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        $subcategory = Subcategory::findOrFail($id);
        $subcategory->update($request->only('category_id', 'name', 'description'));

        return response()->json(['status' => 200, 'msg' => 'Subcategory updated successfully!']);
    }

    // DELETE
    public function destroy($id)
    {
        $subcategory = Subcategory::findOrFail($id);
        $subcategory->delete();

        return response()->json(['status' => 200, 'msg' => 'Subcategory deleted successfully!']);
    }
}
