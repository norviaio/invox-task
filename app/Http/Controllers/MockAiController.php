<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class MockAiController extends Controller
{
    public function analyze(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'image_path' => ['required', 'string', 'max:255'],
        ]);

        $imagePath = $validated['image_path'];

        if (str_contains($imagePath, 'fail')) {
            return response()->json([
                'success' => false,
                'message' => 'Error:E50012',
                'estimated_data' => (object) [],
            ]);
        }

        return response()->json([
            'success' => true,
            'message' => 'success',
            'estimated_data' => [
                'class' => 3,
                'confidence' => 0.8683,
            ],
        ]);
    }
}
