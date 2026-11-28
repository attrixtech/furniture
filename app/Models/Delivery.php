<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Delivery extends Model
{
    protected $fillable = [
        'delivery_number',
        'sale_id',
        'quotation_id',
        'custom_order_id',
        'customer_id',
        'delivery_address',
        'customer_phone',
        'delivery_date',
        'delivery_time_slot',
        'delivery_charges',
        'delivery_person_name',
        'delivery_person_phone',
        'vehicle_details',
        'status',
        'delivery_notes',
        'recipient_name',
        'delivered_at',
    ];

    protected $casts = [
        'delivery_date' => 'date',
        'delivery_charges' => 'decimal:2',
        'delivered_at' => 'datetime',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function quotation(): BelongsTo
    {
        return $this->belongsTo(Quotation::class);
    }

    public function customOrder(): BelongsTo
    {
        return $this->belongsTo(CustomOrder::class);
    }
}
