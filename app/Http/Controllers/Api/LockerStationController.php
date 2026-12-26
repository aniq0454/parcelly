<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\LockerStation;
use Illuminate\Http\JsonResponse;

class LockerStationController extends Controller
{
    /**
     * List all locker stations with their compartment counts.
     */
    public function index(): JsonResponse
    {
        $stations = LockerStation::withCount([
            'compartments',
            'compartments as vacant_count' => function ($query) {
                $query->where('availability_status', 'vacant');
            },
            'compartments as occupied_count' => function ($query) {
                $query->where('availability_status', 'occupied');
            },
        ])->get();

        return response()->json([
            'data' => $stations,
        ]);
    }

    /**
     * Show a single locker station with all its compartments.
     */
    public function show(LockerStation $lockerStation): JsonResponse
    {
        $lockerStation->load(['compartments' => function ($query) {
            $query->orderBy('compartment_number');
        }]);

        return response()->json([
            'data' => $lockerStation,
        ]);
    }
}