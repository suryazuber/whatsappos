<?php

namespace App\Services;

use App\Models\Shop;
use App\Models\Sale;
use Carbon\Carbon;

class SaleService
{
    public static function record(Shop $shop, string $message, string $type = 'SALE')
    {
        // Expected format: SALE 500 CASH or SALE 1200 UPI
        $parts = preg_split('/\s+/', trim($message));

        if (count($parts) < 3) {
            return WhatsAppService::send(
                $shop->mobile,
                "❌ Invalid format. Use: {$type} <amount> <mode>\nExample: {$type} 500 CASH"
            );
        }

        $amount = $parts[1];
        $paymentMode = strtoupper($parts[2]);

        // Validate amount
        if (!is_numeric($amount) || $amount <= 0) {
            return WhatsAppService::send(
                $shop->mobile,
                "❌ Invalid amount. Please enter a valid number."
            );
        }

        // Validate payment mode
        $validModes = ['CASH', 'UPI', 'CARD', 'ONLINE'];
        if (!in_array($paymentMode, $validModes)) {
            return WhatsAppService::send(
                $shop->mobile,
                "❌ Invalid payment mode. Use: CASH, UPI, CARD, or ONLINE"
            );
        }

        // Create sale record
        Sale::create([
            'shop_id' => $shop->id,
            'amount' => $amount,
            'type' => $type,
            'payment_mode' => $paymentMode,
            'sale_date' => Carbon::today(),
        ]);

        $label = ($type === 'REFUND') ? 'Refund' : 'Sale';
        return WhatsAppService::send(
            $shop->mobile,
            "✅ {$label} recorded!\n💰 Amount: ₹{$amount}\n💳 Mode: {$paymentMode}\n📅 Date: " . Carbon::today()->format('d-M-Y')
        );
    }
}
