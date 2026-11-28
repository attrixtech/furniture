<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Installation extends Model
{
    protected $fillable = [
        'installation_number',
        'sale_id',
        'custom_order_id',
        'delivery_id',
        'customer_id',
        'customer_address',
        'customer_phone',
        'installation_date',
        'technician_name',
        'technician_phone',
        'installation_charges',
        'status',
        'customer_confirmation_notes',
        'technician_notes',
        'completed_at',
    ];

    protected $casts = [
        'installation_date' => 'date',
        'installation_charges' => 'decimal:2',
        'completed_at' => 'datetime',
    ];

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class);
    }

    public function sale(): BelongsTo
    {
        return $this->belongsTo(Sale::class);
    }

    public function customOrder(): BelongsTo
    {
        return $this->belongsTo(CustomOrder::class);
    }

    public function delivery(): BelongsTo
    {
        return $this->belongsTo(Delivery::class);
    }
}
