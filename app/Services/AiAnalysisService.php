<?php

namespace App\Services;

use App\Models\AiAnalysisLog;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Client\RequestException;

class AiAnalysisService
{
    public function execute(string $imagePath): array
    {
        $requestTimestamp = Carbon::now();

        try {
            $response = Http::timeout((int) config('services.ai_api.timeout', 5))
                ->acceptJson()
                ->asJson()
                ->post(config('services.ai_api.url'), [
                    'image_path' => $imagePath,
                ]);

            $response->throw();

            $responseData = $response->json();
            $responseTimestamp = Carbon::now();

            $success = (bool) ($responseData['success'] ?? false);
            $message = (string) ($responseData['message'] ?? '');

            $estimatedData = $responseData['estimated_data'] ?? [];
            $class = null;
            $confidence = null;

            if ($success && is_array($estimatedData)) {
                $class = array_key_exists('class', $estimatedData)
                    ? (int) $estimatedData['class']
                    : null;

                $confidence = array_key_exists('confidence', $estimatedData)
                    ? (float) $estimatedData['confidence']
                    : null;
            }

            $log = AiAnalysisLog::create([
                'image_path' => $imagePath,
                'success' => $success,
                'message' => $message,
                'class' => $class,
                'confidence' => $confidence,
                'request_timestamp' => $requestTimestamp,
                'response_timestamp' => $responseTimestamp,
            ]);

            return [
                'saved' => true,
                'log_id' => $log->id,
                'ai_response' => [
                    'success' => $success,
                    'message' => $message,
                    'estimated_data' => $success
                        ? [
                            'class' => $class,
                            'confidence' => $confidence,
                        ]
                        : (object) [],
                ],
            ];
        } catch (RequestException $e) {
            $responseTimestamp = Carbon::now();

            $message = str_contains(strtolower($e->getMessage()), 'timed out')
                ? 'Error:TIMEOUT'
                : 'Error:AI_API_REQUEST_FAILED';

            $log = AiAnalysisLog::create([
                'image_path' => $imagePath,
                'success' => false,
                'message' => $message,
                'class' => null,
                'confidence' => null,
                'request_timestamp' => $requestTimestamp,
                'response_timestamp' => $responseTimestamp,
            ]);

            return [
                'saved' => true,
                'log_id' => $log->id,
                'ai_response' => [
                    'success' => false,
                    'message' => $message,
                    'estimated_data' => (object) [],
                ],
            ];
        } catch (\Throwable $e) {
            $responseTimestamp = Carbon::now();

            $log = AiAnalysisLog::create([
                'image_path' => $imagePath,
                'success' => false,
                'message' => 'Error:INTERNAL',
                'class' => null,
                'confidence' => null,
                'request_timestamp' => $requestTimestamp,
                'response_timestamp' => $responseTimestamp,
            ]);

            return [
                'saved' => true,
                'log_id' => $log->id,
                'ai_response' => [
                    'success' => false,
                    'message' => 'Error:INTERNAL',
                    'estimated_data' => (object) [],
                ],
            ];
        }
    }
}
