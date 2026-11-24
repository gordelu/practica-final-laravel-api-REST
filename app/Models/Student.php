<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    /** @use HasFactory<\Database\Factories\StudentFactory> */
    use HasFactory;

    protected $fillable = ['name', 'surname', 'email', 'phone', 'date_of_birth'];

    // Convierte date_of_birth en un objeto fecha (Carbon) al leerla
    protected function casts(): array
    {
        return [
            'date_of_birth' => 'date',
        ];
    }
}
