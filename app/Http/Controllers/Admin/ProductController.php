<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use Inertia\Inertia;
use Illuminate\Support\Str;
use Intervention\Image\Facades\Image;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $this->authorize('viewAny', Product::class);
        $products = Product::with('category')->orderBy('created_at','desc')->paginate(12);
        return Inertia::render('Admin/Products/Index', compact('products'));
    }


public function create()
{
$this->authorize('create', Product::class);
$categories = Category::all();
return Inertia::render('Admin/Products/Create', compact('categories'));
}


public function store(StoreProductRequest $request)
{
$data = $request->validated();
$data['slug'] = $data['slug'] ?? Str::slug($data['name']);
// unique slug
$base = $data['slug']; $i=1;
while(Product::where('slug',$data['slug'])->exists()){
$data['slug'] = $base . '-' . $i++;
}

// handle image
if ($request->hasFile('image')) {
$file = $request->file('image');
$path = 'products/' . uniqid() . '.' . $file->getClientOriginalExtension();
$img = Image::make($file)->resize(800, null, function ($constraint) {
$constraint->aspectRatio();
$constraint->upsize();
})->encode();
Storage::disk('public')->put($path, (string) $img);
$data['image'] = $path;
}


$product = Product::create($data);
return redirect()->route('products.index')->with('success','Product created');
}


public function edit(Product $product)
{
$this->authorize('update', $product);
$categories = Category::all();
return Inertia::render('Admin/Products/Edit', compact('product','categories'));
}


public function update(UpdateProductRequest $request, Product $product)
{
$data = $request->validated();
if (empty($data['slug'])) $data['slug'] = Str::slug($data['name']);


if ($request->hasFile('image')) {
        // delete old
    if ($product->image && Storage::disk('public')->exists($product->image)) {
    Storage::disk('public')->delete($product->image);
    }
    $file = $request->file('image');
    $path = 'products/' . uniqid() . '.' . $file->getClientOriginalExtension();
    $img = Image::make($file)->resize(800, null, function ($constraint) {
    $constraint->aspectRatio();
    $constraint->upsize();
    })->encode();
    Storage::disk('public')->put($path, (string) $img);
    $data['image'] = $path;
    }


    $product->update($data);
    return redirect()->route('products.index')->with('success','Product updated');
    }


    public function destroy(Product $product)
    {
    $this->authorize('delete', $product);
    if ($product->image && Storage::disk('public')->exists($product->image)) {
    Storage::disk('public')->delete($product->image);
    }
    $product->delete();
    return back()->with('success','Product deleted');
    }
}
