<?php

namespace App\Http\Controllers;

use App\Models\Menu;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PageController extends Controller
{
    /**
     * Get menu data for Vue component
     */
    public function getMenuData(): JsonResponse
    {
        try {
            $categories = Category::where('status', true)->get(); // Now filter by status since field exists
            $menuItems = Menu::with('category')
                ->where('status', true)
                ->orderBy('created_at', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'categories' => $categories,
                'menuItems' => $menuItems,
                'message' => 'Menu data retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error retrieving menu data: ' . $e->getMessage()
            ], 500);
        }
    }
}
