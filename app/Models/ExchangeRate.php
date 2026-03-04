<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ExchangeRate extends Model
{
    protected $fillable = ['rate', 'effective_date', 'devise_id'];

    public function devise(): BelongsTo
    {
        return $this->belongsTo(Devise::class);
    }
}
