<?php

declare(strict_types=1);

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

final class Dish extends Model
{
    protected $fillable = ['name', 'price'];

    protected $casts = ['price' => 'decimal:2'];

    public function orders(): BelongsToMany
    {
        return $this->belongsToMany(Order::class);
    }
}

