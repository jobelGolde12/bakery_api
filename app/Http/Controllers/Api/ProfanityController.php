<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Profanity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Validator;

class ProfanityController extends Controller
{
     // Get all profanity words
    public function index()
    {
        $words = Cache::remember('profanity_words', 3600, function () {
            return Profanity::orderBy('word')->pluck('word')->toArray();
        });

        return response()->json([
            'success' => true,
            'count' => count($words),
            'data' => $words
        ]);
    }

    // Add a new profanity word
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'word' => 'required|string|min:2|max:50|unique:profanities,word'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $profanity = Profanity::create($request->only('word'));
        Cache::forget('profanity_words'); // Clear cache

        return response()->json([
            'success' => true,
            'message' => 'Profanity word added successfully',
            'data' => $profanity
        ], 201);
    }

    // Check text for profanity
    public function check(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'text' => 'required|string|max:5000',
            'replace_with' => 'nullable|string|max:5',
            'return_matches' => 'nullable|boolean'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        // Get profanity words from cache or database
        $profanityWords = Cache::remember('profanity_words', 3600, function () {
            return Profanity::pluck('word')->toArray();
        });

        $text = $request->input('text');
        $replaceWith = $request->input('replace_with', '***');
        $returnMatches = $request->input('return_matches', false);

        $detected = [];
        $cleanedText = $text;
        
        foreach ($profanityWords as $badWord) {
            $pattern = '/\b' . preg_quote($badWord, '/') . '\b/i';
            if (preg_match($pattern, $text)) {
                $detected[] = $badWord;
                $cleanedText = preg_replace($pattern, $replaceWith, $cleanedText);
            }
        }

        $response = [
            'success' => true,
            'has_profanity' => !empty($detected),
            'detected_count' => count($detected),
            'cleaned_text' => $cleanedText,
            'original_length' => strlen($text),
            'cleaned_length' => strlen($cleanedText)
        ];

        if ($returnMatches) {
            $response['detected_words'] = $detected;
        }

        return response()->json($response);
    }

    // Check multiple texts in bulk
    public function bulkCheck(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'texts' => 'required|array|max:20',
            'texts.*' => 'string|max:2000',
            'replace_with' => 'nullable|string|max:5'
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'errors' => $validator->errors()
            ], 422);
        }

        $profanityWords = Cache::remember('profanity_words', 3600, function () {
            return Profanity::pluck('word')->toArray();
        });

        $replaceWith = $request->input('replace_with', '***');
        $results = [];

        foreach ($request->input('texts') as $index => $text) {
            $detected = [];
            $cleanedText = $text;
            
            foreach ($profanityWords as $badWord) {
                $pattern = '/\b' . preg_quote($badWord, '/') . '\b/i';
                if (preg_match($pattern, $text)) {
                    $detected[] = $badWord;
                    $cleanedText = preg_replace($pattern, $replaceWith, $cleanedText);
                }
            }

            $results[] = [
                'id' => $index,
                'has_profanity' => !empty($detected),
                'detected_count' => count($detected),
                'detected_words' => $detected,
                'cleaned_text' => $cleanedText
            ];
        }

        return response()->json([
            'success' => true,
            'total_checked' => count($results),
            'total_with_profanity' => count(array_filter($results, fn($r) => $r['has_profanity'])),
            'results' => $results
        ]);
    }

    // Delete a profanity word
    public function destroy($id)
    {
        $profanity = Profanity::find($id);

        if (!$profanity) {
            return response()->json([
                'success' => false,
                'message' => 'Profanity word not found'
            ], 404);
        }

        $profanity->delete();
        Cache::forget('profanity_words'); // Clear cache

        return response()->json([
            'success' => true,
            'message' => 'Profanity word deleted successfully'
        ]);
    }
}
