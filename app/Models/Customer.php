<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $fillable = [
        'name',
        'category',
        'email',
        'phone',
        'address',
        'credit_limit',
        'outstanding_balance',
    ];

    protected $casts = [
        'credit_limit' => 'float',
        'outstanding_balance' => 'float',
    ];

    public function prices(): HasMany
    {
        return $this->hasMany(CustomerPrice::class);
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}

