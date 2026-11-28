<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class CustomOrder extends Model
{
    protected $fillable = [
        'order_number',
        'customer_id',
        'product_name',
        'description',
        'custom_dimensions',
        'material',
        'colour',
        'finish',
        'design_image',
        'agreed_price',
        'advance_amount',
        'balance_amount',
        'expected_completion_date',
        'actual_completion_date',
        'status',
        'progress_percentage',
        'production_notes',
        'user_id',
    ];

    protected $casts = [
        'agreed_price' => 'decimal:2',
        'advance_amount' => 'decimal:2',
        'balance_amount' => 'decimal:2',
        'expected_completion_date' => 'date',
        'actual_completion_date' => 'date',
        'progress_percentage' => 'integer',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function progressLogs(): HasMany
    {
        return $this->hasMany(CustomOrderProgressLog::class)->latest();
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function delivery(): HasOne
    {
        return $this->hasOne(Delivery::class);
    }

    public function installation(): HasOne
    {
        return $this->hasOne(Installation::class);
    }
}
