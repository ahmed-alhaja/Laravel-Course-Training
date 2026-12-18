<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $posts = Post::latest()->get();

        return view('posts.index', compact('posts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('posts.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['required'],
            'image' => ['nullable', 'image', 'max:2048',  'mimes:jpg,jpeg,png,webp'],
        ]);
        if ($request->hasFile('image')) {

            $imagePath = $request->file('image')->store('images/posts', 'public');
            // dd($imagePath);
            $validated['image'] = $imagePath;
        }
        //    echo $validated['image'];
        // die('here');
        Post::create($validated);

        return redirect()->route('posts.index')->with('success', 'تم إضافة البوست بنجاح');
    }

    /**
     * Display the specified resource.
     */
    public function show(Post $post)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Post $post, Request $request)
    {
        return view('posts.edit', compact('post', 'request'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        $validated = $request->validate(
            [
                'name' => ['required', 'string', 'max:255'],
                'description' => ['required'],
                'image' => ['nullable', 'image', 'max:2048',  'mimes:jpg,jpeg,png,webp'],
            ],
            [
                'name.required' => 'حقل الاسم مطلوب.',
                'description.required' => 'حقل الوصف مطلوب.',
                'image.image' => 'يجب أن يكون الملف صورة.',
                'image.max' => 'حجم الصورة يجب ألا يتجاوز 2 ميغابايت.',
                'image.mimes' => 'صيغة الصورة يجب أن تكون jpg أو jpeg أو png أو webp.',
            ]
        );

        if ($request->hasFile('image')) {

            if ($post->getRawOriginal('image')) {
                if ($post->image && Storage::disk('public')->exists($post->getRawOriginal('image'))) {
                    Storage::disk('public')->delete($post->getRawOriginal('image'));
                }
            }

            $imagePath = $request->file('image')->store('images/posts', 'public');
            $validated['image'] = $imagePath;
        }
        $post->update($validated);
        return redirect()->route('posts.index')->with('success', 'تم تحديث البوست بنجاح');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Post $post)
    {
        if ($post->getRawOriginal('image')) {
            Storage::disk('public')->delete($post->getRawOriginal('image'));
        }
        $post->delete();
        return redirect()->route('posts.index')->with('success', 'Post deleted successfully.');
    }
}
