<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Shop extends Model
{
    protected $fillable = [
        'name',
        'mobile',
        'trial_ends_at',
        'is_active',
    ];

    protected $casts = [
        'trial_ends_at' => 'date',
        'is_active' => 'boolean',
    ];

    public function sales()
    {
        return $this->hasMany(Sale::class);
    }

    public function dues()
    {
        return $this->hasMany(Due::class);
    }

    public function whatsappLogs()
    {
        return $this->hasMany(WhatsAppLog::class);
    }
}
