<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Course extends Model
{
    /** @use HasFactory<\Database\Factories\CourseFactory> */
    use HasFactory;

    // academy_id SÍ: el cliente elige en qué academia crea el curso.
    // El controlador comprobará que esa academia es suya.
    protected $fillable = ['academy_id', 'name', 'description', 'start_date', 'end_date', 'capacity'];

    // Convierte las fechas en objetos fecha (Carbon) al leerlas
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date'   => 'date',
        ];
    }
}
