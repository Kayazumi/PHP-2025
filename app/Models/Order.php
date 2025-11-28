<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    protected $table = 'orders';
    protected $primaryKey = 'order_id';

    protected $fillable = [
        'order_code',
        'customer_id',
        'customer_name',
        'customer_phone',
        'customer_email',
        'shipping_address',
        'ward',
        'district',
        'city',
        'total_amount',
        'discount_amount',
        'shipping_fee',
        'final_amount',
        'payment_method',
        'payment_status',
        'order_status',
        'note',
        'cancel_reason',
        'delivery_date',
        'delivery_time',
        'promotion_code',
        'staff_id',
        'confirmed_at',
        'completed_at',
        'cancelled_at',
        'cancellation_reason',
    ];

    protected $casts = [
        'total_amount' => 'float',
        'discount_amount' => 'float',
        'shipping_fee' => 'float',
        'final_amount' => 'float',
        'delivery_date' => 'date',
        'confirmed_at' => 'datetime',
        'completed_at' => 'datetime',
        'cancelled_at' => 'datetime',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id', 'user_id');
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'staff_id', 'user_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class, 'order_id', 'order_id');
    }

    public function histories(): HasMany
    {
        return $this->hasMany(OrderStatusHistory::class, 'order_id', 'order_id')
            ->orderBy('created_at');
    }
}
