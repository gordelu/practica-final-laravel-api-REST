<?php

namespace App\Http\Controllers;

use App\Models\Academy;
use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CourseController extends Controller
{
    // GET /api/courses
    public function index()
    {
        $courses = Course::all();

        return response()->json($courses);
    }

    // POST /api/courses
    public function store(Request $request)
    {
        // 1) Validar. Incluye que academy_id exista (exists:academies,id) → si no, 422
        $data = $this->validateCourse($request);

        // 2) Cargar la academia elegida para saber de quién es
        $academy = Academy::findOrFail($data['academy_id']);

        // 3) Solo puedes crear cursos en TUS academias → si no, 403
        if ($academy->user_id !== Auth::id()) {
            abort(403, 'Solo puedes crear cursos en tus academias.');
        }

        // 4) Crear. academy_id ya va dentro de $data (está en el $fillable de Course)
        $course = Course::create($data);

        return response()->json($course, 201);
    }

    // GET /api/courses/{id}
    public function show(string $id)
    {
        $course = Course::findOrFail($id);

        return response()->json($course);
    }

    // PATCH/PUT /api/courses/{id}
    public function update(Request $request, string $id)
    {
        $course = Course::findOrFail($id);

        if ($course->academy->user_id !== Auth::id()) {
            abort(403, 'No eres el propietario de este curso.');
        }

        $data = $this->validateCourse($request);

        $newAcademy = Academy::findOrFail($data['academy_id']);

        if ($newAcademy->user_id !== Auth::id()) {
            abort(403, 'No puedes mover el curso a una academia que no es tuya.');
        }

        $course->update($data);

        return response()->json($course->load('academy'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $course = Course::findOrFail($id);

        if ($course->academy->user_id !== Auth::id()) 
        {
            abort(403, 'No eres el propietario de este curso.');
        }

        $course->delete();

        return response()->noContent();
    }

    // GET /api/course/{course}/students
    public function students(string $id)
    {
        $course = Course::findOrFail($id);

        return response()->json($course->students);
    }

    // Reglas comunes de store y update.
    // Si fallan → 422 con los errores en JSON (automático). Si pasan → array con los campos validados.
    private function validateCourse(Request $request): array
    {
        return $request->validate([
            'academy_id'  => 'required|integer|exists:academies,id',   // la academia tiene que existir
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date'  => 'required|date',
            'end_date'    => 'required|date|after_or_equal:start_date', // el fin no puede ser antes del inicio
            'capacity'    => 'required|integer|min:1',
        ]);
    }
}
