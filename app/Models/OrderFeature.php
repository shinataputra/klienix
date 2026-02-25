<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class OrderFeature extends Model
{
    use HasFactory;

    protected $fillable = [
        'feature_key',
        'feature_name',
        'description',
        'points',
        'is_auto',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_auto' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function orders(): BelongsToMany
    {
        return $this->belongsToMany(Order::class, 'order_order_feature')
            ->withPivot(['points_snapshot', 'feature_name_snapshot'])
            ->withTimestamps();
    }
}
