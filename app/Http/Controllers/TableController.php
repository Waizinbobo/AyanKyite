<?php

namespace App\Http\Controllers;

use App\Models\Table;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Log;

class TableController extends Controller
{
    /**
     * Display a listing of tables
     */
    public function index(): JsonResponse
    {
        try {
            $tables = Table::active()->orderBy('number')->get();

            return response()->json([
                'success' => true,
                'data' => $tables,
                'message' => 'Tables retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve tables: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Store a newly created table
     */
    public function store(Request $request): JsonResponse
    {
        try {
            // Log the incoming request data for debugging
            Log::info('Table creation request:', $request->all());

            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'number' => 'required|integer|min:1|unique:tables,number',
                'seats' => 'required|integer|min:1|max:20',
                'status' => ['required', Rule::in(['available', 'occupied', 'reserved', 'maintenance'])],
                'location' => ['required', Rule::in(['Indoor', 'Outdoor', 'Window', 'Bar', 'Private'])],
                'description' => 'nullable|string|max:1000',
                'is_active' => 'boolean'
            ]);

            $table = Table::create($validated);

            return response()->json([
                'success' => true,
                'data' => $table,
                'message' => 'Table created successfully'
            ], 201);
        } catch (\Illuminate\Validation\ValidationException $e) {
            Log::error('Table validation failed:', $e->errors());
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Table creation error:', ['message' => $e->getMessage()]);
            return response()->json([
                'success' => false,
                'message' => 'Failed to create table: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified table
     */
    public function show(Table $table): JsonResponse
    {
        try {
            return response()->json([
                'success' => true,
                'data' => $table,
                'message' => 'Table retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve table: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update the specified table
     */
    public function update(Request $request, Table $table): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'sometimes|required|string|max:255',
                'number' => ['sometimes', 'required', 'integer', 'min:1', Rule::unique('tables', 'number')->ignore($table->id)],
                'seats' => 'sometimes|required|integer|min:1|max:20',
                'status' => ['sometimes', 'required', Rule::in(['available', 'occupied', 'reserved', 'maintenance'])],
                'location' => ['sometimes', 'required', Rule::in(['Indoor', 'Outdoor', 'Window', 'Bar', 'Private'])],
                'description' => 'nullable|string|max:1000',
                'is_active' => 'sometimes|boolean'
            ]);

            $table->update($validated);

            return response()->json([
                'success' => true,
                'data' => $table->fresh(),
                'message' => 'Table updated successfully'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update table: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Remove the specified table
     */
    public function destroy(Table $table): JsonResponse
    {
        try {
            $table->delete();

            return response()->json([
                'success' => true,
                'message' => 'Table deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete table: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get table statistics
     */
    public function getStats(): JsonResponse
    {
        try {
            $stats = [
                'total' => Table::active()->count(),
                'available' => Table::active()->where('status', 'available')->count(),
                'occupied' => Table::active()->where('status', 'occupied')->count(),
                'reserved' => Table::active()->where('status', 'reserved')->count(),
                'maintenance' => Table::active()->where('status', 'maintenance')->count(),
                'by_location' => Table::active()
                    ->selectRaw('location, COUNT(*) as count')
                    ->groupBy('location')
                    ->pluck('count', 'location')
                    ->toArray()
            ];

            return response()->json([
                'success' => true,
                'data' => $stats,
                'message' => 'Table statistics retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve table statistics: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Update table status
     */
    public function updateStatus(Request $request, Table $table): JsonResponse
    {
        try {
            $validated = $request->validate([
                'status' => ['required', Rule::in(['available', 'occupied', 'reserved', 'maintenance'])]
            ]);

            $table->update(['status' => $validated['status']]);

            return response()->json([
                'success' => true,
                'data' => $table->fresh(),
                'message' => 'Table status updated successfully'
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to update table status: ' . $e->getMessage()
            ], 500);
        }
    }
}
