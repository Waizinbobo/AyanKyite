<?php

namespace App\Http\Controllers;

use App\Models\Table;
use App\Models\TableReservation;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rule;

class TableReservationController extends Controller
{
    /**
     * Display a listing of reservations (Admin)
     */
    public function index(Request $request): JsonResponse
    {
        try {
            $query = TableReservation::with(['user', 'table'])
                ->orderBy('reservation_date', 'desc')
                ->orderBy('reservation_time', 'desc');

            // Filter by table_id if provided
            if ($request->has('table_id')) {
                $query->where('table_id', $request->table_id);
            }

            $reservations = $query->get();

            return response()->json([
                'success' => true,
                'data' => $reservations,
                'message' => 'Reservations retrieved successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to retrieve reservations: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve reservations'
            ], 500);
        }
    }

    /**
     * Store a newly created reservation (User)
     */
    public function store(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'email' => 'required|email',
                'phone' => 'required|string|max:20',
                'guests' => 'required|integer|min:1|max:20',
                'reservation_date' => 'required|date|after_or_equal:today',
                'reservation_time' => 'required|date_format:H:i',
                'special_requests' => 'nullable|string|max:1000',
                'table_type' => ['required', Rule::in(['indoor', 'outdoor', 'window', 'bar', 'private'])],
                'user_id' => 'nullable|exists:users,id'
            ]);

            // Map table type to location
            $locationMap = [
                'indoor' => 'Indoor',
                'outdoor' => 'Outdoor',
                'window' => 'Window',
                'bar' => 'Bar',
                'private' => 'Private'
            ];

            $location = $locationMap[$validated['table_type']] ?? 'Indoor';

            // Find available table based on requirements
            $availableTable = $this->findAvailableTable(
                $validated['guests'],
                $location,
                $validated['reservation_date'],
                $validated['reservation_time']
            );

            if (!$availableTable) {
                return response()->json([
                    'success' => false,
                    'message' => 'No available tables for your requirements at the selected time'
                ], 422);
            }

            // Create reservation
            $reservation = TableReservation::create([
                'user_id' => $validated['user_id'] ?? null,
                'table_id' => $availableTable->id,
                'name' => $validated['name'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'guests' => $validated['guests'],
                'reservation_date' => $validated['reservation_date'],
                'reservation_time' => $validated['reservation_time'],
                'special_requests' => $validated['special_requests'],
                'table_type' => $validated['table_type'],
                'status' => 'pending'
            ]);

            // Update table status to reserved
            $availableTable->update(['status' => 'reserved']);

            return response()->json([
                'success' => true,
                'data' => $reservation->load('table'),
                'message' => 'Reservation created successfully'
            ], 201);

        } catch (\Illuminate\Validation\ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Reservation creation error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to create reservation'
            ], 500);
        }
    }

    /**
     * Display the specified reservation
     */
    public function show(TableReservation $reservation): JsonResponse
    {
        try {
            return response()->json([
                'success' => true,
                'data' => $reservation->load(['user', 'table']),
                'message' => 'Reservation retrieved successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve reservation'
            ], 500);
        }
    }

    /**
     * Update the specified reservation (Admin)
     */
    public function update(Request $request, TableReservation $reservation): JsonResponse
    {
        try {
            $validated = $request->validate([
                'status' => ['sometimes', 'required', Rule::in(['pending', 'confirmed', 'cancelled', 'completed'])],
                'admin_notes' => 'nullable|string|max:1000',
                'table_id' => 'sometimes|exists:tables,id'
            ]);

            $reservation->update($validated);

            // Update table status based on reservation status
            if (isset($validated['status'])) {
                $this->updateTableStatus($reservation, $validated['status']);
            }

            return response()->json([
                'success' => true,
                'data' => $reservation->load(['user', 'table']),
                'message' => 'Reservation updated successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Reservation update error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to update reservation'
            ], 500);
        }
    }

    /**
     * Remove the specified reservation
     */
    public function destroy(TableReservation $reservation): JsonResponse
    {
        try {
            // Update table status back to available
            $table = $reservation->table;
            if ($table) {
                $table->update(['status' => 'available']);
            }

            $reservation->delete();

            return response()->json([
                'success' => true,
                'message' => 'Reservation deleted successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Reservation deletion error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to delete reservation'
            ], 500);
        }
    }

    /**
     * Get user's reservations
     */
    public function getUserReservations(Request $request): JsonResponse
    {
        try {
            $userId = $request->user_id;

            if (!$userId) {
                return response()->json([
                    'success' => false,
                    'message' => 'User ID is required'
                ], 400);
            }

            $reservations = TableReservation::with('table')
                ->where('user_id', $userId)
                ->orderBy('reservation_date', 'desc')
                ->orderBy('reservation_time', 'desc')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $reservations,
                'message' => 'User reservations retrieved successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to retrieve user reservations: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve user reservations'
            ], 500);
        }
    }

    /**
     * Cancel reservation (User)
     */
    public function cancelReservation(TableReservation $reservation): JsonResponse
    {
        try {
            if (!$reservation->canBeCancelled()) {
                return response()->json([
                    'success' => false,
                    'message' => 'This reservation cannot be cancelled'
                ], 422);
            }

            $reservation->cancel();

            // Update table status back to available
            $table = $reservation->table;
            if ($table) {
                $table->update(['status' => 'available']);
            }

            return response()->json([
                'success' => true,
                'message' => 'Reservation cancelled successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Reservation cancellation error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to cancel reservation'
            ], 500);
        }
    }

    /**
     * Confirm reservation (Admin)
     */
    public function confirmReservation(TableReservation $reservation): JsonResponse
    {
        try {
            if ($reservation->confirm()) {
                return response()->json([
                    'success' => true,
                    'message' => 'Reservation confirmed successfully'
                ]);
            }

            return response()->json([
                'success' => false,
                'message' => 'Reservation cannot be confirmed'
            ], 422);
        } catch (\Exception $e) {
            Log::error('Reservation confirmation error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to confirm reservation'
            ], 500);
        }
    }

    /**
     * Get available tables for reservation
     */
    public function getAvailableTables(Request $request): JsonResponse
    {
        try {
            $validated = $request->validate([
                'guests' => 'required|integer|min:1|max:20',
                'table_type' => ['required', Rule::in(['indoor', 'outdoor', 'window', 'bar', 'private'])],
                'date' => 'required|date|after_or_equal:today',
                'time' => 'required|date_format:H:i'
            ]);

            // Map table type to location
            $locationMap = [
                'indoor' => 'Indoor',
                'outdoor' => 'Outdoor',
                'window' => 'Window',
                'bar' => 'Bar',
                'private' => 'Private'
            ];

            $location = $locationMap[$validated['table_type']] ?? 'Indoor';

            $availableTables = Table::where('status', 'available')
                ->where('is_active', true)
                ->where('seats', '>=', $validated['guests'])
                ->where('location', $location)
                ->whereDoesntHave('reservations', function ($query) use ($validated) {
                    $query->whereIn('status', ['pending', 'confirmed'])
                        ->where('reservation_date', $validated['date'])
                        ->where('reservation_time', $validated['time']);
                })
                ->get();

            return response()->json([
                'success' => true,
                'data' => $availableTables,
                'message' => 'Available tables retrieved successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get available tables: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to get available tables'
            ], 500);
        }
    }

    /**
     * Get reservation statistics
     */
    public function getStats(): JsonResponse
    {
        try {
            $stats = [
                'total' => TableReservation::count(),
                'pending' => TableReservation::pending()->count(),
                'confirmed' => TableReservation::confirmed()->count(),
                'cancelled' => TableReservation::cancelled()->count(),
                'today' => TableReservation::today()->count(),
                'upcoming' => TableReservation::upcoming()->count(),
                'by_status' => TableReservation::selectRaw('status, COUNT(*) as count')
                    ->groupBy('status')
                    ->pluck('count', 'status')
                    ->toArray()
            ];

            return response()->json([
                'success' => true,
                'data' => $stats,
                'message' => 'Reservation statistics retrieved successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Failed to get reservation stats: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Failed to get reservation statistics'
            ], 500);
        }
    }

    /**
     * Find available table based on requirements
     */
    private function findAvailableTable($guests, $location, $date, $time): ?Table
    {
        return Table::where('status', 'available')
            ->where('is_active', true)
            ->where('seats', '>=', $guests)
            ->where('location', $location)
            ->whereDoesntHave('reservations', function ($query) use ($date, $time) {
                $query->whereIn('status', ['pending', 'confirmed'])
                    ->where('reservation_date', $date)
                    ->where('reservation_time', $time);
            })
            ->orderBy('seats', 'asc')
            ->first();
    }

    /**
     * Update table status based on reservation status
     */
    private function updateTableStatus(TableReservation $reservation, string $status): void
    {
        $table = $reservation->table;
        if (!$table) return;

        switch ($status) {
            case 'confirmed':
                $table->update(['status' => 'reserved']);
                break;
            case 'cancelled':
            case 'completed':
                // Check if table has other active reservations
                $hasActiveReservations = $table->activeReservations()
                    ->where('id', '!=', $reservation->id)
                    ->exists();

                if (!$hasActiveReservations) {
                    $table->update(['status' => 'available']);
                }
                break;
        }
    }
}
