<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ExpenseSplit extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'expense_id',
        'user_id',
        'share_amount',
        'is_paid',
        'payment_method',
        'paid_at',
        'paid_to',
    ];

    protected $casts = [
        'share_amount' => 'decimal:2',
        'is_paid' => 'boolean',
        'paid_at' => 'datetime',
    ];

    /**
     * Get the expense that this split belongs to.
     */
    public function expense(): BelongsTo
    {
        return $this->belongsTo(Expense::class);
    }

    /**
     * Get the user who owes this share.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the user who receives this payment (the original payer).
     */
    public function paidToUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'paid_to');
    }

    /**
     * Get all payments for this expense split.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'expense_split_id');
    }

    /**
     * Get the latest payment for this expense split.
     */
    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payment::class, 'expense_split_id')
                    ->latestOfMany();
    }
}


