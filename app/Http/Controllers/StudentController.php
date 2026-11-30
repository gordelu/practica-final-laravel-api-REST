<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    // GET /api/students
    public function index()
    {
        $students = Student::all();

        return response()->json($students);
    }

    // POST /api/students
    public function store(Request $request)
    {
        $data = $this->validateStudent($request);

        $student = Student::create($data);
        
        return response()->json($student, 201);
    }

    // GET /api/students/{id}
    public function show(string $id)
    {
        $student = Student::findOrFail($id);

        return response()->json($student);

    }

    // PUT/PATCH /api/students/{id}
    public function update(Request $request, string $id)
    {
        $student = Student::findOrFail($id);

        $data = $this->validateStudent($request, $id);

        $student->update($data);

        return response()->json($student);
    }

    // DELETE /api/students/{id}
    public function destroy(string $id)
    {
        $student = Student::findOrFail($id);

        $student->delete();

        return response()->noContent();
    }

    // Reglas comunes de store y update.
    // Si fallan → 422 con los errores en JSON (automático). Si pasan → array con los campos validados.
    // $id: en store no se pasa (null); en update se pasa el id del estudiante que se edita.
    private function validateStudent(Request $request, ?string $id = null): array
    {
        return $request->validate([
            'name'          => 'required|string|max:255',
            'surname'       => 'required|string|max:255',
            // Email único en students, pero en update se ignora el del propio estudiante
            // (si no, al guardarlo sin cambiar el email diría "ya está en uso")
            'email'         => ['required', 'email', 'max:255', Rule::unique('students', 'email')->ignore($id)],
            'phone'         => 'nullable|string|max:20',
            'date_of_birth' => 'nullable|date|before:today',
        ]);
    }
}
