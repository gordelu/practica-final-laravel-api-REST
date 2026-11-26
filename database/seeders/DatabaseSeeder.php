<?php

namespace Database\Seeders;

use App\Models\Academy;
use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Dos usuarios con contraseña conocida (la UserFactory pone "password")
        // para probar en Postman la autenticación y la autorización (que A no toque lo de B)
        $ana  = User::factory()->create(['name' => 'Ana',  'email' => 'ana@example.com']);
        $luis = User::factory()->create(['name' => 'Luis', 'email' => 'luis@example.com']);

        // 2 academias de cada usuario, con 3 cursos cada academia
        Academy::factory(2)->for($ana)->has(Course::factory(3))->create();    // academias 1 y 2
        Academy::factory(2)->for($luis)->has(Course::factory(3))->create();   // academias 3 y 4

        // 15 estudiantes sueltos (no pertenecen a nadie)
        $students = Student::factory(15)->create();

        // Cada curso con entre 1 y 3 estudiantes matriculados al azar
        // (la capacidad mínima de la factory es 5, así que nunca se supera)
        foreach (Course::all() as $course) {
            $course->students()->attach(
                $students->random(rand(1, 3))->pluck('id'),
                ['enrolled_at' => now()]
            );
        }
    }
}
