<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Donation;
use Illuminate\Http\JsonResponse;

class DonationApiController extends Controller
{
    public function index(): JsonResponse
    {
        $donations = Donation::available()
            ->with('donor')
            ->latest('date_posted')
            ->get();

        return response()->json([
            'success' => true,
            'message' => 'Available donations retrieved successfully.',
            'data' => $donations,
        ]);
    }

    
    public function show(int $id): JsonResponse
    {
        $donation = Donation::with('donor')->find($id);

        if (!$donation) {
            return response()->json([
                'success' => false,
                'message' => 'Donation not found.',
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $donation,
        ]);
    }
}
