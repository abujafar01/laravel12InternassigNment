<?php


namespace App\Http\Controllers;


use App\Models\Product;
use App\Models\Category;
use Illuminate\Http\Request;


class ShopController extends Controller
{
public function index(Request $request)
{
$q = $request->query('q');
$category = $request->query('category');


$query = Product::with('category');
if($q) $query->where('name','like','%'.$q.'%');
if($category) $query->where('category_id', $category);


$products = $query->paginate(12);
$categories = Category::all();
return view('shop.index', compact('products','categories'));
}


public function category($slug)
{
$cat = Category::where('slug',$slug)->firstOrFail();
$products = Product::where('category_id', $cat->id)->paginate(12);
$categories = Category::all();
return view('shop.index', compact('products','categories','cat'));
}


public function product($slug)
{
$product = Product::where('slug',$slug)->firstOrFail();
return view('shop.product', compact('product'));
}
}
