<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Http;

class AIController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | AI HEALTH CHECK
    |--------------------------------------------------------------------------
    */
   public function health()
    {
        try {

            $response = Http::timeout(3)
                ->get(rtrim(env('CYBERSHIELD_AI_URL', 'http://127.0.0.1:8001'), '/') . '/health');

            if (!$response->successful()) {

                return response()->json([
                    'success' => false,
                    'status' => 'offline',
                    'message' => 'AI service is unavailable.'
                ], 503);
            }

            $ai = $response->json();

            return response()->json([
                'success' => true,
                'status' => 'online',
                'model_loaded' => $ai['behavior_model_loaded'] ?? ($ai['model_loaded'] ?? false),
                'model_version' => $ai['behavior_model'] ?? ($ai['model_version'] ?? null),
                'behavior_model' => $ai['behavior_model'] ?? null,
                'document_model' => $ai['document_model'] ?? null,
            ]);

        } catch (\Exception $e) {

            return response()->json([
                'success' => false,
                'status' => 'offline',
                'message' => 'Unable to connect to AI service.'
            ], 503);
        }
    }


    /*
    |--------------------------------------------------------------------------
    | AI PREDICTION
    |--------------------------------------------------------------------------
    */

    public function predict(array $data)
    {
        try {

            $response = Http::withHeaders([
                'X-API-KEY' => env('CYBERSHIELD_API_KEY')
            ])
            ->timeout(30)
            ->post(
                rtrim(env('CYBERSHIELD_AI_URL', 'http://127.0.0.1:8001'), '/') . '/predict',
                $data
            );


            /*
            |--------------------------------------------------------------------------
            | AI SERVER ERROR
            |--------------------------------------------------------------------------
            */

            if (!$response->successful()) {

                return [
                    'status' => 'error',

                    'message' =>
                        $response->json()['error']
                        ?? 'AI prediction failed.'
                ];
            }


            /*
            |--------------------------------------------------------------------------
            | RETURN AI RESULT
            |--------------------------------------------------------------------------
            */

            return $response->json();


        } catch (\Exception $e) {

            return [
                'status' => 'error',

                'message' =>
                    $e->getMessage()
            ];
        }
    }
}