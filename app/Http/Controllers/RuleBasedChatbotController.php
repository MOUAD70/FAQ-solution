<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ChatbotIntent;

class RuleBasedChatbotController extends Controller
{
    public function chat(Request $request)
    {
        $request->validate([
            "message" => "required|string|max:2000"
        ]);

        $message = strtolower(trim($request->message));

        // Load all intents from DB
        $intents = ChatbotIntent::all();

        foreach ($intents as $intent) {

            foreach ($intent->patterns as $pattern) {

                $pattern = strtolower(trim($pattern));

                // Simple matching
                if (str_contains($message, $pattern)) {
                    return response()->json([
                        "reply" => $intent->answer,
                        "intent" => $intent->intent,
                        "method" => "rule_based"
                    ]);
                }
            }
        }

        // Default fallback response
        return response()->json([
            "reply" => "Sorry, I couldn't understand your request. Please contact SSIAP2 or SSIAP3.",
            "intent" => null,
            "method" => "rule_based"
        ]);
    }
}
