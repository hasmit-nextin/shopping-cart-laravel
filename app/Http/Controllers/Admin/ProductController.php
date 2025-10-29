<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Subcategory;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ProductController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }


    public function index()
    {
        $products = Product::with('subcategory')->orderBy('product_id', 'desc')->paginate(15);
        return view('Admin.Product.Index', compact('products'));
    }


    public function create()
    {
        $subcategories = Subcategory::with('category')->get();
        return view('Admin.Product.Create', compact('subcategories'));
    }


    public function store(Request $request)
    {
        $request->validate([
            'subcategory_id' => 'required|exists:subcategories,subcategory_id',
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|max:5120', // 5MB
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'material' => 'nullable|string|max:255',
        ]);

        $data = $request->only(['subcategory_id','name','description','price','material']);

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('public/products', $filename);
            $data['image'] = $filename;
        }

        Product::create($data);

        return response()->json(['status' => 200, 'msg' => 'Product created successfully!']);
    }


    public function edit($id)
    {
        $product = Product::findOrFail($id);
        $subcategories = Subcategory::with('category')->get();
        return view('Admin.Product.Edit', compact('product', 'subcategories'));
    }


    public function update(Request $request, $id)
    {
        $request->validate([
            'subcategory_id' => 'required|exists:subcategories,subcategory_id',
            'name' => 'required|string|max:255',
            'image' => 'nullable|image|max:5120',
            'description' => 'nullable|string',
            'price' => 'required|numeric|min:0',
            'material' => 'nullable|string|max:255',
        ]);

        $product = Product::findOrFail($id);
        $data = $request->only(['subcategory_id','name','description','price','material']);

        if ($request->hasFile('image')) {

            if ($product->image) {
                Storage::delete('public/products/' . $product->image);
            }
            $file = $request->file('image');
            $filename = time() . '_' . Str::slug(pathinfo($file->getClientOriginalName(), PATHINFO_FILENAME)) . '.' . $file->getClientOriginalExtension();
            $path = $file->storeAs('public/products', $filename);
            $data['image'] = $filename;
        }

        $product->update($data);

        return response()->json(['status' => 200, 'msg' => 'Product updated successfully!']);
    }


    public function destroy($id)
    {
        $product = Product::findOrFail($id);
        if ($product->image) {
            Storage::delete('public/products/' . $product->image);
        }
        $product->delete();

        return response()->json(['status' => 200, 'msg' => 'Product deleted successfully!']);
    }
}
