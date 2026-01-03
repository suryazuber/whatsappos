<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WhatsAppLog extends Model
{
    protected $table = 'whatsapp_logs';

    protected $fillable = [
        'shop_id',
        'incoming_message',
        'response_sent',
    ];

    public function shop()
    {
        return $this->belongsTo(Shop::class);
    }
}
