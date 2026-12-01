<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use HasFactory;

    public const METHODS = [
        'bank_transfer' => 'Bank Transfer',
        'paypal' => 'PayPal',
    ];

    protected $fillable = [
        'client_id',
        'month_number',
        'method',
        'reference_number',
        'amount',
        'bank_name',
        'paid_on',
        'plan_sent',
    ];

    protected function casts(): array
    {
        return [
            'month_number' => 'integer',
            'amount' => 'decimal:2',
            'paid_on' => 'date',
            'plan_sent' => 'boolean',
        ];
    }

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class);
    }

    public function methodLabel(): string
    {
        return self::METHODS[$this->method] ?? ucfirst($this->method);
    }
}
