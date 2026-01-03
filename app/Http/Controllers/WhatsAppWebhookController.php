<?php

namespace App\Http\Controllers;

use App\Models\Shop;
use App\Models\WhatsAppLog;
use App\Services\CommandParserService;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WhatsAppWebhookController extends Controller
{
    /**
     * Webhook Verification for Meta
     */
    public function verify(Request $request)
    {
        $mode = $request->query('hub_mode');
        $token = $request->query('hub_verify_token');
        $challenge = $request->query('hub_challenge');

        if ($mode && $token) {
            if ($mode === 'subscribe' && $token === env('WHATSAPP_VERIFY_TOKEN')) {
                return response($challenge, 200);
            }
        }

        return response('Forbidden', 403);
    }

    /**
     * Handle Incoming Messages
     */
    public function handle(Request $request)
    {
        $payload = $request->all();
        
        // Basic check for WhatsApp Cloud API message structure
        if (!isset($payload['entry'][0]['changes'][0]['value']['messages'][0])) {
            return response('No message found', 200);
        }

        $messageData = $payload['entry'][0]['changes'][0]['value']['messages'][0];
        $from = $messageData['from'];
        $text = $messageData['text']['body'] ?? '';

        if (empty($text)) {
            return response('Empty message', 200);
        }

        // Find the shop by mobile number
        $shop = Shop::where('mobile', $from)->first();

        if (!$shop) {
             // Optional: Log unregistered number
             Log::warning("Message from unregistered number: {$from}");
             return response('Unregistered shop', 200);
        }

        // Check trial status
        if (!$shop->is_active || ($shop->trial_ends_at && $shop->trial_ends_at->isPast())) {
            WhatsAppService::send($from, "⏳ Trial expired. Please contact support to renew.");
            return response('Trial expired', 200);
        }

        // Parse and process command
        $responseSent = CommandParserService::parse($shop, $text);

        // Log the interaction
        WhatsAppLog::create([
            'shop_id' => $shop->id,
            'incoming_message' => $text,
            'response_sent' => $responseSent ?: 'Error/Empty',
        ]);

        return response()->json([
            'status' => 'success',
            'response' => $responseSent
        ], 200);
    }
}
