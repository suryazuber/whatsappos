<?php

namespace App\Services;

use App\Models\Shop;

class CommandParserService
{
    public static function parse(Shop $shop, string $message)
    {
        $message = strtoupper(trim($message));

        // SALE or REFUND command
        if (str_starts_with($message, 'SALE')) {
            return SaleService::record($shop, $message, 'SALE');
        }

        if (str_starts_with($message, 'REFUND')) {
            return SaleService::record($shop, $message, 'REFUND');
        }

        // DUE command
        if (str_starts_with($message, 'DUE')) {
            return DueService::record($shop, $message);
        }

        // PAID command
        if (str_starts_with($message, 'PAID')) {
            return DueService::markPaid($shop, $message);
        }

        // DUES command (list all pending)
        if ($message === 'DUES') {
            return DueService::listPending($shop);
        }

        // TODAY command
        if ($message === 'TODAY') {
            return SummaryService::today($shop);
        }

        // HELP command
        if ($message === 'HELP') {
            $helpMessage = SummaryService::help();
            return WhatsAppService::send($shop->mobile, $helpMessage);
        }

        // Invalid command
        return WhatsAppService::send(
            $shop->mobile,
            "❓ Invalid command. Send HELP for available commands."
        );
    }
}
