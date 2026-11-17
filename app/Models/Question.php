<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Question extends Model
{
    protected $fillable = [
        'category_id',
        'level',
        'content',
        'option_a',
        'option_b',
        'option_c',
        'option_d',
        'correct_answer',
    ];

    // Relacja: pytanie należy do konkretnej kategorii
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }
}