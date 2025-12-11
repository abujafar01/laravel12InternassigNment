<?php

namespace App\Http\Controllers\Admin;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;
use App\Http\Requests\Admin\StoreCategoryRequest;
use App\Http\Requests\Admin\UpdateCategoryRequest;
use Inertia\Inertia;
use Illuminate\Support\Str;


class CategoryController extends Controller
{
    public function index()
        {
        $this->authorize('viewAny', Category::class);
        $categories = Category::orderBy('created_at','desc')->paginate(10);
        return Inertia::render('Admin/Categories/Index', compact('categories'));
        }


    public function create()
        {
        $this->authorize('create', Category::class);
        return Inertia::render('Admin/Categories/Create');
        }


    public function store(StoreCategoryRequest $request)
        {
        $data = $request->validated();
        $data['slug'] = $data['slug'] ?? Str::slug($data['name']);
        // ensure unique
        $base = $data['slug']; $i=1;
        while(Category::where('slug',$data['slug'])->exists()){
        $data['slug'] = $base . '-' . $i++;
        }
    Category::create($data);
        return redirect()->route('categories.index')->with('success','Category created');
        }


    public function edit(Category $category)
        {
        $this->authorize('update', $category);
        return Inertia::render('Admin/Categories/Edit', compact('category'));
        }


    public function update(UpdateCategoryRequest $request, Category $category)
        {
        $data = $request->validated();
        if (empty($data['slug'])) $data['slug'] = Str::slug($data['name']);
        $category->update($data);
        return redirect()->route('categories.index')->with('success','Category updated');
        }


    public function destroy(Category $category)
        {
        $this->authorize('delete', $category);
        $category->delete();
        return back()->with('success','Category deleted');
        }
}
