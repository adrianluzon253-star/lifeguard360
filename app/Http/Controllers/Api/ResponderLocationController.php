<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Responder;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\DB;

class ResponderLocationController extends Controller
{
    /**
     * Get responders with location data for the live map
     */
    public function index(): JsonResponse
    {
        try {
            // Build the query dynamically to handle missing columns
            $query = Responder::query();

            // Only add location filters if columns exist
            if ($this->columnExists('responders', 'latitude') &&
                $this->columnExists('responders', 'longitude')) {
                $query->whereNotNull('latitude')
                    ->whereNotNull('longitude');
            }

            // Get only columns that exist in the table
            $columns = ['id', 'name'];

            // Add optional columns if they exist
            $optionalColumns = ['unit', 'role', 'status', 'badge_number', 'phone', 'email', 'location', 'latitude', 'longitude'];
            foreach ($optionalColumns as $col) {
                if ($this->columnExists('responders', $col)) {
                    $columns[] = $col;
                }
            }

            $responders = $query->select($columns)->get();

            return response()->json([
                'success' => true,
                'data' => $responders,
                'count' => $responders->count()
            ]);
        } catch (\Exception $e) {
            \Log::error('Failed to fetch responder locations: ' . $e->getMessage(), [
                'exception' => $e,
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);

            return response()->json([
                'success' => false,
                'error' => 'Failed to fetch responder locations',
                'message' => $e->getMessage(),
                'data' => []
            ], 500);
        }
    }

    /**
     * Get all available responders
     */
    public function available(): JsonResponse
    {
        try {
            $responders = Responder::where('status', 'available')
                ->get();

            return response()->json([
                'success' => true,
                'data' => $responders,
                'count' => $responders->count()
            ]);
        } catch (\Exception $e) {
            \Log::error('Failed to fetch available responders: ' . $e->getMessage());

            return response()->json([
                'success' => false,
                'error' => 'Failed to fetch available responders',
                'data' => []
            ], 500);
        }
    }

    /**
     * Check if a column exists in a table
     */
    private function columnExists(string $table, string $column): bool
    {
        try {
            return \Schema::hasColumn($table, $column);
        } catch (\Exception $e) {
            \Log::warning("Failed to check column existence: {$table}.{$column}", ['error' => $e->getMessage()]);
            return false;
        }
    }
}
