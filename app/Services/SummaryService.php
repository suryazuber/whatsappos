<?php

namespace App\Services;

use App\Models\Shop;
use App\Models\Sale;
use Carbon\Carbon;

class SummaryService
{
    public static function today(Shop $shop)
    {
        $today = Carbon::today();

        $sales = Sale::where('shop_id', $shop->id)
            ->whereDate('sale_date', $today)
            ->get();

        if ($sales->isEmpty()) {
            return WhatsAppService::send(
                $shop->mobile,
                "📊 *Today's Summary*\n\nNo sales recorded today."
            );
        }

        $totalSales = $sales->sum('amount');
        $cashSales = $sales->where('payment_mode', 'CASH')->sum('amount');
        $upiSales = $sales->where('payment_mode', 'UPI')->sum('amount');
        $cardSales = $sales->where('payment_mode', 'CARD')->sum('amount');
        $onlineSales = $sales->where('payment_mode', 'ONLINE')->sum('amount');

        $message = "📊 *Today's Summary*\n";
        $message .= "📅 " . $today->format('d-M-Y') . "\n\n";
        $message .= "💰 Total Sales: ₹{$totalSales}\n";
        $message .= "📝 Total Transactions: " . $sales->count() . "\n\n";
        $message .= "━━━━━━━━━━━━━━━\n";
        $message .= "*Payment Breakdown*\n\n";

        if ($cashSales > 0) {
            $message .= "💵 Cash: ₹{$cashSales}\n";
        }
        if ($upiSales > 0) {
            $message .= "📱 UPI: ₹{$upiSales}\n";
        }
        if ($cardSales > 0) {
            $message .= "💳 Card: ₹{$cardSales}\n";
        }
        if ($onlineSales > 0) {
            $message .= "🌐 Online: ₹{$onlineSales}\n";
        }

        return WhatsAppService::send($shop->mobile, $message);
    }

    public static function help()
    {
        $message = "📱 *WhatsApp POS Commands*\n\n";
        $message .= "💰 Record Sale:\n";
        $message .= "SALE <amount> <mode>\n";
        $message .= "Example: SALE 500 CASH\n\n";
        $message .= "📝 Record Due:\n";
        $message .= "DUE <name> <amount>\n";
        $message .= "Example: DUE John 1000\n\n";
        $message .= "✅ Mark Due Paid:\n";
        $message .= "PAID <due_id>\n";
        $message .= "Example: PAID 1\n\n";
        $message .= "📋 List Pending Dues:\n";
        $message .= "DUES\n\n";
        $message .= "📊 Today's Summary:\n";
        $message .= "TODAY\n\n";
        $message .= "❓ Show Help:\n";
        $message .= "HELP";

        return $message;
    }
}
