<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Promotion extends Model
{
    protected $table = 'promotions';
    protected $primaryKey = 'promotion_id';

    protected $fillable = [
        'promotion_code',
        'promotion_name',
        'description',
        'promotion_type',
        'discount_value',
        'min_order_value',
        'max_discount',
        'quantity',
        'used_count',
        'usage_limit_per_user',
        'start_date',
        'end_date',
        'status',
        'image_url',
        'applicable_products',
        'applicable_categories',
        'customer_type',
        'created_by',
    ];

    protected $casts = [
        'start_date' => 'datetime',
        'end_date' => 'datetime',
        'applicable_products' => 'array',
        'applicable_categories' => 'array',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by', 'user_id');
    }

    public function usages(): HasMany
    {
        return $this->hasMany(PromotionUsage::class, 'promotion_id', 'promotion_id');
    }
}
