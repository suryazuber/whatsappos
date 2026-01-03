<?php

namespace App\Services;

use App\Models\Shop;
use App\Models\Due;

class DueService
{
    public static function record(Shop $shop, string $message)
    {
        // Expected format: DUE John 500
        $parts = preg_split('/\s+/', trim($message), 3);

        if (count($parts) < 3) {
            return WhatsAppService::send(
                $shop->mobile,
                "❌ Invalid format. Use: DUE <name> <amount>\nExample: DUE John 500"
            );
        }

        $customerName = $parts[1];
        $amount = $parts[2];

        // Validate amount
        if (!is_numeric($amount) || $amount <= 0) {
            return WhatsAppService::send(
                $shop->mobile,
                "❌ Invalid amount. Please enter a valid number."
            );
        }

        // Create due record
        Due::create([
            'shop_id' => $shop->id,
            'customer_name' => $customerName,
            'amount' => $amount,
            'is_paid' => false,
        ]);

        return WhatsAppService::send(
            $shop->mobile,
            "✅ Due recorded!\n👤 Customer: {$customerName}\n💰 Amount: ₹{$amount}"
        );
    }

    public static function markPaid(Shop $shop, string $message)
    {
        // Expected format: PAID 1 (due ID)
        $parts = preg_split('/\s+/', trim($message));

        if (count($parts) < 2) {
            return WhatsAppService::send(
                $shop->mobile,
                "❌ Invalid format. Use: PAID <due_id>\nExample: PAID 1"
            );
        }

        $dueId = $parts[1];

        $due = Due::where('shop_id', $shop->id)
            ->where('id', $dueId)
            ->where('is_paid', false)
            ->first();

        if (!$due) {
            return WhatsAppService::send(
                $shop->mobile,
                "❌ Due not found or already paid."
            );
        }

        $due->update(['is_paid' => true]);

        return WhatsAppService::send(
            $shop->mobile,
            "✅ Due marked as paid!\n👤 Customer: {$due->customer_name}\n💰 Amount: ₹{$due->amount}"
        );
    }

    public static function listPending(Shop $shop)
    {
        $dues = Due::where('shop_id', $shop->id)
            ->where('is_paid', false)
            ->get();

        if ($dues->isEmpty()) {
            return WhatsAppService::send(
                $shop->mobile,
                "✅ No pending dues!"
            );
        }

        $message = "📋 *Pending Dues*\n\n";
        $total = 0;

        foreach ($dues as $due) {
            $message .= "ID: {$due->id}\n";
            $message .= "👤 {$due->customer_name}\n";
            $message .= "💰 ₹{$due->amount}\n";
            $message .= "📅 " . $due->created_at->format('d-M-Y') . "\n\n";
            $total += $due->amount;
        }

        $message .= "━━━━━━━━━━━━━━━\n";
        $message .= "Total: ₹{$total}";

        return WhatsAppService::send($shop->mobile, $message);
    }
}
