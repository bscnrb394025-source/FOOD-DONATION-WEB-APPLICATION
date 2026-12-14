<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatbotController extends Controller
{
    public function message(Request $request)
    {
        // Validate the message sent by the visitor
        $validated = $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        // Get the OpenAI API key from the configuration
        $apiKey = config('services.openai.key');

        // Check whether the API key exists
        if (empty($apiKey)) {
            Log::error('FoodShare chatbot: OpenAI API key is missing.');

            return response()->json([
                'reply' => 'The FoodShare chatbot is not configured yet.'
            ], 500);
        }

        try {
            // Send the visitor's message to OpenAI
            $response = Http::withToken($apiKey)
                ->timeout(60)
                ->post('https://api.openai.com/v1/responses', [
                    'model' => 'gpt-4.1-mini',

                    'instructions' => 'You are FoodShare AI Assistant, a friendly and helpful assistant for a food donation platform. Help visitors understand how to register, donate food, request food, track donations and use the FoodShare platform. Explain everything in simple language. Do not claim to access actual user accounts or live donation records. Encourage visitors to contact the administrator for account-specific assistance.',

                    'input' => $validated['message'],

                    'store' => false,
                ]);

            // Check whether OpenAI returned an error
            if (!$response->successful()) {

                Log::error('FoodShare OpenAI API error', [
                    'status' => $response->status(),
                    'response' => $response->json(),
                ]);

                return response()->json([
                    'reply' => 'Sorry, the chatbot service is temporarily unavailable. Please try again.'
                ], 502);
            }

            // Extract the response from OpenAI
            $data = $response->json();

            $reply = collect($data['output'] ?? [])
                ->flatMap(function ($item) {
                    return $item['content'] ?? [];
                })
                ->where('type', 'output_text')
                ->pluck('text')
                ->implode("\n");

            // Return the chatbot's response
            return response()->json([
                'reply' => $reply ?: 'Sorry, I could not generate a response.'
            ]);

        } catch (\Throwable $e) {

            // Record the error in Laravel logs
            report($e);

            return response()->json([
                'reply' => 'The chatbot is temporarily unavailable. Please try again later.'
            ], 500);
        }
    }
}
