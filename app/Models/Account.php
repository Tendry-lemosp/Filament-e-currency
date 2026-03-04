<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Account extends Model
{
    protected $fillable = ['number', 'balance', 'user_id', 'devise_id'];


    public static function generateAccountNumber(): string
    {
        $lastAccount = self::latest('id')->first();

        if (! $lastAccount) {
            $number = 1;
        } else {
            $lastNumber = intval(str_replace('ACC-', '', $lastAccount->number));
            $number = $lastNumber + 1;
        }

        return 'ACC-' . str_pad($number, 3, '0', STR_PAD_LEFT);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function devise()
    {
        return $this->belongsTo(Devise::class);
    }
}
