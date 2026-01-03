<?php

namespace App\Http\Controllers;

use App\Models\Shop;
use Illuminate\Http\Request;

class SimulatorController extends Controller
{
    public function index()
    {
        $shops = Shop::all();
        return view('simulator', compact('shops'));
    }

    public function simulate(Request $request)
    {
        $request->validate([
            'mobile' => 'required',
            'message' => 'required',
        ]);

        // Construct the Meta-like payload
        $payload = [
            'entry' => [
                [
                    'changes' => [
                        [
                            'value' => [
                                'messages' => [
                                    [
                                        'from' => $request->mobile,
                                        'text' => [
                                            'body' => $request->message
                                        ]
                                    ]
                                ]
                            ]
                        ]
                    ]
                ]
            ]
        ];

        try {
            // Create a fake request that Laravel's controller can understand
            $innerRequest = Request::create(
                '/api/webhook/whatsapp', 
                'POST', 
                [], 
                [], 
                [], 
                ['CONTENT_TYPE' => 'application/json'], 
                json_encode($payload)
            );

            // Call the webhook controller
            $webhook = new WhatsAppWebhookController();
            $response = $webhook->handle($innerRequest);

            // Ensure we return JSON for the simulator UI
            if ($response instanceof \Illuminate\Http\JsonResponse) {
                return $response;
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Processed'
            ]);
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error("Simulation Error: " . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
