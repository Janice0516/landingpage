<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LandingPage extends Model
{
    protected $fillable = ['client_id', 'page_code', 'name', 'target_url'];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function clickLogs(): HasMany
    {
        return $this->hasMany(ClickLog::class, 'page_code', 'page_code');
    }
}
