<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Professor extends Model
{
    /** @use HasFactory<\Database\Factories\ProfessorsFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
    ];

    // public function course(): BelongsTo
    // {
    //     return $this ->belongsTo(Course::class);
    // }
}

