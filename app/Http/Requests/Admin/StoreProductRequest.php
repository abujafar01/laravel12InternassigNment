<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;


class StoreProductRequest extends FormRequest
{
public function authorize() { return auth()->check() && auth()->user()->can('manage products'); }


public function rules()
    {
    return [
    'name' => 'required|string|max:255',
    'slug' => 'nullable|string|max:255|unique:products,slug',
    'description' => 'nullable|string',
    'price' => 'required|numeric|min:0',
    'stock' => 'required|integer|min:0',
    'category_id' => 'nullable|exists:categories,id',
    'image' => 'nullable|image|max:2048',
    'is_active' => 'nullable|boolean',
    ];
    }
}
