<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Course extends Model
{
    /** @use HasFactory<\Database\Factories\CourseFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
    ];

    

    public function students(): BelongsToMany
    {
        return $this -> belongsToMany(Student::class);
    }

    //removing this for now since we didnt create professors

    // public function professors(): BelongsTo
    // {
    //     return $this ->belongsTo(Professors::class);
    // }
}

//eloquent is used instead of joins in laravel