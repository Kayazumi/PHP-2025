<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Contact extends Model
{
    protected $table = 'contacts';
    protected $primaryKey = 'contact_id';

    protected $fillable = [
        'customer_id',
        'subject',
        'message',
        'status',
        'responded_by',
        'responded_at',
    ];

    protected $casts = [
        'responded_at' => 'datetime',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id', 'user_id');
    }

    public function staff(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responded_by', 'user_id');
    }
}
