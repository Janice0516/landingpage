<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ClickLog extends Model
{
    protected $fillable = ['page_code', 'ip_address', 'user_agent', 'referrer', 'clicked_at'];

    protected $casts = [
        'clicked_at' => 'datetime',
    ];

    public function landingPage(): BelongsTo
    {
        return $this->belongsTo(LandingPage::class, 'page_code', 'page_code');
    }
}
