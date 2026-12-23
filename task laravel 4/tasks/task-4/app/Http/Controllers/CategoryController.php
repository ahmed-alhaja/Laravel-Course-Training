<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories = Category::with(['parent', 'children'])->paginate(5);
        return view('categories.index', compact('categories'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $categories = Category::get();
        return view('categories.create', compact('categories'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Category $category)
    {
            $reqValidated = $request->validate(
                [
                    'name' => 'required|string|max:255',
                    'parent_id' => ['nullable', 'integer', 'exists:categories,id'],
                    'image' => 'image|mimes:jpeg,png,jpg,webp|max:2048',
                ],
                [
                    'name.required' => 'The title field is required.',
                    'name.max' => 'max name is 255.',
                    'image.image' => 'The file must be an image.',
                    'image.mimes' => 'The image must be a file of type: jpeg, png, jpg, webp.',
                    'image.max' => 'The image size must not exceed 2MB.',
                ]
            );
        if ($request->hasFile('image')) {

            if ($category->getRawOriginal('image')) {
                if ($category->image && Storage::disk('public')->exists($category->getRawOriginal('image'))) {
                    Storage::disk('public')->delete($category->getRawOriginal('image'));
                }
            }

            $imagePath = $request->file('image')->store('images/categories', 'public');
            $reqValidated['image'] = $imagePath;
        }
            Category::create($reqValidated);
            
            return redirect()->route('categories.index')->with('success', 'Category created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Category $category)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Category $category)
    {
        $categories = Category::where('id', '!=', $category->id)->get();
        return view('categories.edit', compact('category', 'categories'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Category $category)
    {
        $reqValidated = $request->validate(
            [
                'name' => ['required', 'string', 'max:255'],
                'parent_id' => [
                    'nullable',
                    'integer',
                    'exists:categories,id',
                    Rule::notIn([$category->id]),
                ],
                'image' => ['image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            ],
            [
                'name.required' => 'The title field is required.',
                'name.max' => 'max name is 255.',
                'parent_id.not_in' => 'A category cannot be its own parent.',
                'image.image' => 'The file must be an image.',
                'image.mimes' => 'The image must be a file of type: jpeg, png, jpg, webp.',
                'image.max' => 'The image size must not exceed 2MB.',
            ]
        );

        if ($request->hasFile('image')) {
            if ($category->image && Storage::disk('public')->exists($category->image)) {
                Storage::disk('public')->delete($category->image);
            }

            $reqValidated['image'] = $request->file('image')->store('images/categories', 'public');
        } else {
            unset($reqValidated['image']);
        }

        $category->update($reqValidated);

        return redirect()
            ->route('categories.index')
            ->with('success', 'Category updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Category $category)
    {
        if ($category->getRawOriginal('image')) {
            Storage::disk('public')->delete($category->getRawOriginal('image'));
        }
        $category->delete();
        return redirect()->route('categories.index')->with('success', 'Category deleted successfully.');
    }
}
