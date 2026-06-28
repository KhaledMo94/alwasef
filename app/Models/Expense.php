<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Expense extends Model
{
    protected $fillable = [
        'expense_category_id',
        'payment_account_id',
        'amount',
        'description',
        'image',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
        ];
    }

    public function expenseCategory(): BelongsTo
    {
        return $this->belongsTo(ExpenseCategory::class);
    }

    public function paymentAccount(): BelongsTo
    {
        return $this->belongsTo(PaymentAccount::class);
    }

    public static function booted(): void
    {
        static::deleted(function (Expense $expense) {
            if($expense->image && Storage::disk('public')->exists($expense->image)) {
                Storage::disk('public')->delete($expense->image);
            }
        });
    }
}
