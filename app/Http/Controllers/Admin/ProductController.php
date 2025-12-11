<?php

namespace App\Http\Controllers\Admin;


use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;


class ProductController extends Controller
{
public function index()
{
$products = Product::with('category')->paginate(10);
return view('admin.products.index', compact('products'));
}


public function create()
{
$categories = Category::all();
return view('admin.products.create', compact('categories'));
}


public function store(Request $request)
{
$request->validate([
'name' => 'required',
'price' => 'required',
'category_id' => 'required',
'image' => 'nullable|image'
]);


public function destroy(Product $product)
{
if ($product->image)
Storage::disk('public')->delete($product->image);


$product->delete();
return redirect()->back()->with('success', 'Deleted');
}
}

$imagePath = null;
if ($request->hasFile('image')) {
$imagePath = $request->file('image')->store('products', 'public');
}


Product::create([
'name' => $request->name,
'price' => $request->price,
'category_id' => $request->category_id,
'image' => $imagePath
]);


return redirect()->route('admin.products.index')->with('success', 'Product Added');
}


public function edit(Product $product)
{
$categories = Category::all();
return view('admin.products.edit', compact('product', 'categories'));
}

public function update(Request $request, Product $product)
{
$request->validate([
'name' => 'required',
'price' => 'required',
'category_id' => 'required',
'image' => 'nullable|image'
]);


$imagePath = $product->image;


if ($request->hasFile('image')) {
if ($product->image)
Storage::disk('public')->delete($product->image);


$imagePath = $request->file('image')->store('products', 'public');
}


$product->update([
'name' => $request->name,
'price' => $request->price,
'category_id' => $request->category_id,
'image' => $imagePath
]);


return redirect()->route('admin.products.index')->with('success', 'Updated Successfully');
}


public function destroy(Product $product)
{
if ($product->image)
Storage::disk('public')->delete($product->image);


$product->delete();
return redirect()->back()->with('success', 'Deleted');
}
}
