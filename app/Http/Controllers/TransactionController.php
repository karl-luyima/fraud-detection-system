<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class TransactionController extends Controller
{
    public function index()
    {
        return view('transactions');
    }

    public function predict(Request $request)
    {
        try {
            $featuresInput = $request->input('features');

            // Convert string to float array
            $features = array_map('floatval', explode(',', $featuresInput));

            // Validate feature count (must match Flask model, 30 features)
            $expected_features = 30;
            if (count($features) !== $expected_features) {
                return view('transactions', [
                    'result' => [
                        'prediction' => "Error: Expected $expected_features features, got " . count($features)
                    ]
                ]);
            }

            // Call Flask API
            $response = Http::post('http://127.0.0.1:5000/predict', [
                'features' => $features
            ]);

            $result = $response->json() ?? [];

            // Ensure 'prediction' key exists
            if (isset($result['error'])) {
                $result['prediction'] = "Error: " . $result['error'];
            } elseif (!isset($result['prediction'])) {
                $result['prediction'] = "Error: No prediction returned from API";
            }

            return view('transactions', ['result' => $result]);

        } catch (\Exception $e) {
            return view('transactions', [
                'result' => [
                    'prediction' => "Error: " . $e->getMessage()
                ]
            ]);
        }
    }
}