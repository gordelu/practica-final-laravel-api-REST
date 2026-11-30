<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Support\Facades\Auth;

class CourseStudentController extends Controller
{
    // POST /api/courses/{course}/enroll/{student}
    public function store(string $courseId, string $studentId)
    {
        $course = Course::findOrFail($courseId);
        $student = Student::findOrFail($studentId);

        $this->authorizeOwner($course);

        if ($course->students->contains($student->id)) {
            abort(409, 'El estudiante ya está matriculado en este curso.');
        }

        if ($course->students->count() >= $course->capacity) {
            abort(409, 'No quedan plazas en este curso.');
        }

        $course->students()->attach($student->id, ['enrolled_at' => now()]);

        return response()->json([
            'message' => 'Estudiante matriculado.',
            'students' => $course->load('students')->students,
        ], 201);
    }

    // DELETE /api/courses/{course}/unenroll/{student}
    public function destroy(string $courseId, string $studentId)
    {
        $course = Course::findOrFail($courseId);
        $student = Student::findOrFail($studentId);

        $this->authorizeOwner($course);

        if (! $course->students->contains($student->id)) {
            abort(404, 'El estudiante no está matriculado en este curso.');
        }

        $course->students()->detach($student->id);

        return response()->json(['message' => 'Estudiante desmatriculado.']);
    }

    // Solo el propietario de la academia puede gestionar las matrículas → si no, 403
    private function authorizeOwner(Course $course): void
    {
        if ($course->academy->user_id !== Auth::id()) {
            abort(403, 'No eres el propietario de la academia de este curso.');
        }
    }
}
