<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class InstructorPayout extends Model
{
    use HasFactory;

    protected $table = 'instructor_payouts';

    protected $fillable = [
        'instructor_id',
        'amount',
        'status',
        'receipt_image',
        'note',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
    ];

    public function instructor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'instructor_id');
    }
}
