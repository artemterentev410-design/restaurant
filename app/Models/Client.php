<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

final class Client extends Model
{
    protected $fillable = ['name', 'phone'];

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}