<?php

namespace App\Http\Controllers;

use App\Http\Requests\AnalyzeRequest;
use App\Services\AiAnalysisService;
use Illuminate\Http\JsonResponse;

class AnalysisController extends Controller
{
    public function store(AnalyzeRequest $request, AiAnalysisService $service): JsonResponse
    {
        $result = $service->execute($request->input('image_path'));

        return response()->json($result);
    }
}
