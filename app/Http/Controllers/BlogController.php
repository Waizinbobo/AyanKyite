<?php

namespace App\Http\Controllers;

use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BlogController extends Controller
{
    public function index()
    {
        $blogs = Blog::orderBy('created_at', 'desc')->get();
        return response()->json(['success' => true, 'data' => $blogs]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'excerpt' => 'nullable|string|max:500',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'author' => 'nullable|string|max:255',
            'status' => 'boolean'
        ]);

        $data = $request->all();
        $data['published_at'] = $data['status'] ? now() : null;

        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('blogs', 'public');
        }

        $blog = Blog::create($data);

        return response()->json(['success' => true, 'data' => $blog, 'message' => 'Blog created successfully']);
    }

    public function show(Blog $blog)
    {
        return response()->json(['success' => true, 'data' => $blog]);
    }

    public function update(Request $request, Blog $blog)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'content' => 'required|string',
            'excerpt' => 'nullable|string|max:500',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'author' => 'nullable|string|max:255',
            'status' => 'boolean'
        ]);

        $data = $request->all();
        $data['published_at'] = $data['status'] ? now() : null;

        if ($request->hasFile('image')) {
            // Delete old image
            if ($blog->image) {
                Storage::disk('public')->delete($blog->image);
            }
            $data['image'] = $request->file('image')->store('blogs', 'public');
        }

        $blog->update($data);

        return response()->json(['success' => true, 'data' => $blog, 'message' => 'Blog updated successfully']);
    }

    public function destroy(Blog $blog)
    {
        if ($blog->image) {
            Storage::disk('public')->delete($blog->image);
        }

        $blog->delete();
        return response()->json(['success' => true, 'message' => 'Blog deleted successfully']);
    }

    // Public API methods
    public function getPublicBlogs()
    {
        $blogs = Blog::published()->orderBy('published_at', 'desc')->get();
        return response()->json(['success' => true, 'data' => $blogs]);
    }

    public function getPublicBlog($slug)
    {
        $blog = Blog::published()->where('slug', $slug)->first();
        if (!$blog) {
            return response()->json(['success' => false, 'message' => 'Blog not found'], 404);
        }
        return response()->json(['success' => true, 'data' => $blog]);
    }
}
