<?php

namespace App\Http\Controllers;

use App\Models\Post;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index() 
    {
        $posts = Post::with('user')
            ->inRandomOrder()
            ->get();
        // dd($posts->toArray());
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

        $requestValidated = $request->validate(
            [
                'title' => 'required|string|max:255',
                'description' => 'required|string',
                'image' => 'image|mimes:jpeg,png,jpg,webp|max:2048',
            ],
            [
                'title.required' => 'The title field is required.',
                'description.required' => 'The description field is required.',
                'image.image' => 'The file must be an image.',
                'image.mimes' => 'The image must be a file of type: jpeg, png, jpg, webp.',
                'image.max' => 'The image size must not exceed 2MB.',
            ]
        );
        $imagePath = $request->file('image')->store('images/posts', 'public');
        // dd($imagePath);
        $requestValidated['image'] = $imagePath;
        Post::create($requestValidated);
        return redirect()->route('posts.index')->with('success', 'Post created successfully.');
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
    public function edit(Post $post)
    {
        return view('posts.edit', compact('post'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Post $post)
    {
        // dd($request->all());
        // die;
        $validated = $request->validate(
            [
                'title' => 'required|string|max:255',
                'description' => 'required|string',
                'image' => 'image|mimes:jpeg,png,jpg,webp|max:2048',
            ],
            [
                'title.required' => 'The title field is required.',
                'description.required' => 'The description field is required.',
                'image.image' => 'The file must be an image.',
                'image.mimes' => 'The image must be a file of type: jpeg, png, jpg, webp.',
                'image.max' => 'The image size must not exceed 2MB.',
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
        return redirect(request('return_url', route('posts.index')))
            ->with('success', 'Post updated successfully.');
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
