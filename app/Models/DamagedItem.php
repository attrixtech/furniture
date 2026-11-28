<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DamagedItem extends Model
{
    protected $fillable = [
        'product_id',
        'variation_id',
        'quantity',
        'loss_amount',
        'reported_date',
        'reason',
        'remarks',
        'status',
        'user_id',
    ];

    protected $casts = [
        'quantity' => 'integer',
        'loss_amount' => 'decimal:2',
        'reported_date' => 'date',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function variation(): BelongsTo
    {
        return $this->belongsTo(ProductVariation::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
