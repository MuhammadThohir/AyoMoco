<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class LoanReturnDetail extends Model
{
    protected $fillable = [
        'loan_return_id',
        'loan_detail_id',
        'quantity',
        'condition',
        'notes',
    ];

    public function loanReturn(): BelongsTo
    {
        return $this->belongsTo(LoanReturn::class, 'loan_return_id');
    }

    public function loanDetail(): BelongsTo
    {
        return $this->belongsTo(LoanDetail::class);
    }
}
