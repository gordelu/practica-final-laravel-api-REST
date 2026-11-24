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

    // N:1 → academia que imparte el curso
    // (el propietario del curso es el de su academia: $course->academy->user_id)
    public function academy()
    {
        return $this->belongsTo(Academy::class);
    }

    // N:N → estudiantes matriculados (tabla pivote course_student)
    public function students()
    {
        return $this->belongsToMany(Student::class)
                    ->withPivot('enrolled_at')   // columna extra de la pivote
                    ->withTimestamps();          // rellena created_at/updated_at de la pivote
    }
}
