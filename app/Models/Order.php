<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'user_id',
        'package_id',
        'client_name',
        'contact_whatsapp',
        'client_type',
        'app_title',
        'main_problem',
        'target_users',
        'database_type',
        'framework_preference',
        'deployment_type',
        'existing_system',
        'core_modules',
        'integrations',
        'reference_examples',
        'technical_notes',
        'app_flow_brief',
        'feature_scope_details',
        'deadline',
        'hosting_required',
        'hosting_package',
        'additional_notes',
        'total_points',
        'package_price',
        'spec_adjustment_fee',
        'feature_addon_fee',
        'server_setup_fee',
        'total_payment',
        'down_payment',
        'estimated_finish_date',
        'order_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'deadline' => 'date',
            'estimated_finish_date' => 'date',
            'order_date' => 'date',
            'hosting_required' => 'boolean',
            'feature_scope_details' => 'array',
            'package_price' => 'decimal:2',
            'spec_adjustment_fee' => 'decimal:2',
            'feature_addon_fee' => 'decimal:2',
            'server_setup_fee' => 'decimal:2',
            'total_payment' => 'decimal:2',
            'down_payment' => 'decimal:2',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function features(): BelongsToMany
    {
        return $this->belongsToMany(OrderFeature::class, 'order_order_feature')
            ->withPivot(['points_snapshot', 'feature_name_snapshot'])
            ->withTimestamps();
    }

    public function prompt(): HasOne
    {
        return $this->hasOne(Prompt::class);
    }
}
