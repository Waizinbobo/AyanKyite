<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Log;

class MenuController extends Controller
{
    /**
     * Display a listing of menus
     */
    public function index(): JsonResponse
    {
        try {
            $menus = Menu::with('category')->latest()->get();

            return response()->json([
                'success' => true,
                'data' => $menus,
                'message' => 'Menus retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving menus: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created menu
     */
    public function store(Request $request): JsonResponse
    {
        try {
            // Debug: Log request data
            Log::info('Menu store request:', $request->all());
            Log::info('Has file:', ['image' => $request->hasFile('image')]);
            if ($request->hasFile('image')) {
                Log::info('Image file:', [
                    'name' => $request->file('image')->getClientOriginalName(),
                    'size' => $request->file('image')->getSize(),
                    'mime' => $request->file('image')->getMimeType()
                ]);
            }
            $validator = Validator::make($request->all(), [
                'category_id' => 'required|exists:categories,id',
                'name' => 'required|string|max:255|unique:menus',
                'description' => 'nullable|string|max:500',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'price' => 'required|numeric|min:0',
                'status' => 'required|in:0,1'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

                        $imagePath = null;
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '_' . $image->getClientOriginalName();

                // Move file to storage directory
                $image->move(storage_path('app/public/menus'), $imageName);

                // Convert to web-accessible path
                $imagePath = 'menus/' . $imageName;

                Log::info('Image uploaded:', [
                    'original_name' => $image->getClientOriginalName(),
                    'stored_path' => storage_path('app/public/menus/' . $imageName),
                    'web_path' => $imagePath
                ]);
            }

            $menu = Menu::create([
                'category_id' => $request->category_id,
                'name' => $request->name,
                'description' => $request->description,
                'image' => $imagePath,
                'price' => $request->price,
                'status' => (bool) $request->status
            ]);

            return response()->json([
                'success' => true,
                'data' => $menu->load('category'),
                'message' => 'Menu created successfully'
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error creating menu: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified menu
     */
    public function show(Menu $menu): JsonResponse
    {
        try {
            return response()->json([
                'success' => true,
                'data' => $menu->load('category'),
                'message' => 'Menu retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving menu: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified menu
     */
    public function update(Request $request, Menu $menu): JsonResponse
    {
        try {
            $validator = Validator::make($request->all(), [
                'category_id' => 'required|exists:categories,id',
                'name' => 'required|string|max:255|unique:menus,name,' . $menu->id,
                'description' => 'nullable|string|max:500',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
                'price' => 'required|numeric|min:0',
                'status' => 'required|in:0,1'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

                                    $imagePath = $menu->image; // Keep existing image by default
            if ($request->hasFile('image')) {
                $image = $request->file('image');
                $imageName = time() . '_' . $image->getClientOriginalName();

                // Move file to storage directory
                $image->move(storage_path('app/public/menus'), $imageName);

                // Convert to web-accessible path
                $imagePath = 'menus/' . $imageName;

                Log::info('Image updated:', [
                    'original_name' => $image->getClientOriginalName(),
                    'stored_path' => storage_path('app/public/menus/' . $imageName),
                    'web_path' => $imagePath
                ]);
            } else {
                // Keep the existing image path
                Log::info('Keeping existing image:', ['image_path' => $imagePath]);
            }

            $menu->update([
                'category_id' => $request->category_id,
                'name' => $request->name,
                'description' => $request->description,
                'image' => $imagePath,
                'price' => $request->price,
                'status' => (bool) $request->status
            ]);

            return response()->json([
                'success' => true,
                'data' => $menu->load('category'),
                'message' => 'Menu updated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error updating menu: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified menu
     */
    public function destroy(Menu $menu): JsonResponse
    {
        try {
            $menu->delete();

            return response()->json([
                'success' => true,
                'message' => 'Menu deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error deleting menu: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get public menu items for frontend
     */
    public function getPublicMenuItems(): JsonResponse
    {
        try {
            $menus = Menu::with('category')
                ->where('status', true)
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $menus,
                'message' => 'Menu items retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving menu items: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get categories for menu management
     */
    public function getCategories(): JsonResponse
    {
        try {
            $categories = Category::where('status', true)->get();

            return response()->json([
                'success' => true,
                'data' => $categories,
                'message' => 'Categories retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving categories: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Search menu items
     */
    public function search(Request $request): JsonResponse
    {
        try {
            $query = $request->get('q', '');

            if (empty($query)) {
                return response()->json([
                    'success' => true,
                    'results' => [],
                    'message' => 'No search query provided'
                ]);
            }

            $results = Menu::with('category')
                ->where('status', true)
                ->where(function($q) use ($query) {
                    $q->where('name', 'LIKE', "%{$query}%")
                      ->orWhere('description', 'LIKE', "%{$query}%")
                      ->orWhereHas('category', function($categoryQuery) use ($query) {
                          $categoryQuery->where('name', 'LIKE', "%{$query}%");
                      });
                })
                ->limit(10)
                ->get()
                ->map(function($menu) {
                    return [
                        'id' => $menu->id,
                        'name' => $menu->name,
                        'description' => $menu->description,
                        'price' => $menu->price,
                        'image' => $menu->image,
                        'category_name' => $menu->category->name,
                        'category_slug' => $menu->category->slug
                    ];
                });

            return response()->json([
                'success' => true,
                'results' => $results,
                'message' => 'Search completed successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error performing search: ' . $e->getMessage()
            ], 500);
        }
    }
}
