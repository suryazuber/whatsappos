<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    public static function send($to, $text)
    {
        try {
            $phoneId = config('services.whatsapp.phone_id');
            $token = config('services.whatsapp.token');

            // Log locally for debugging/simulation even if credentials are missing
            Log::channel('single')->info("Sending WhatsApp to {$to}: {$text}");

            if (!$phoneId || !$token) {
                // If credentials are missing, we still return the text so the simulator can show it
                return $text;
            }

            $response = Http::withToken($token)
                ->post("https://graph.facebook.com/v18.0/{$phoneId}/messages", [
                    'messaging_product' => 'whatsapp',
                    'to' => $to,
                    'type' => 'text',
                    'text' => ['body' => $text]
                ]);

            if ($response->successful()) {
                Log::info("WhatsApp message sent to {$to}");
                return $text;
            }

            Log::error("WhatsApp API error: " . $response->body());
            return $text; // Still return text for logging/simulation

        } catch (\Exception $e) {
            Log::error("WhatsApp send error: " . $e->getMessage());
            return "Error: " . $e->getMessage();
        }
    }
}
