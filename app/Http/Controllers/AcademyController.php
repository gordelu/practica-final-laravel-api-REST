<?php

namespace App\Http\Controllers;

use App\Models\Academy;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AcademyController extends Controller
{
    //Get /api/academies
    public function index()
    {
        $Academies = Academy::all();

        return response()->json($Academies);
    }

    // Post /api/academies
    public function store(Request $request)
    {
        $data = $this->validateAcademy($request);

        $academy = new Academy($data);
        $academy->user_id = Auth::id();
        $academy->save();

        return response()->json($academy, 201);
    }

    //Get api/academies/{id}
    public function show(string $id)
    {
        $academy = Academy::findOrFail($id);

        return response()->json($academy);
    }

    // PUT/PATCH api/academies/{id}
    public function update(Request $request, string $id)
    {
        $academy = Academy::findOrFail($id);

        if ($academy->user_id !== Auth::id()) 
        {
            abort(403, 'No eres el propietario de esta academia.');
        }

        $data = $this->validateAcademy($request);
        $academy->update($data);

        return response()->json($academy);

    }

    // Delete /api/academies/{id}
    public function destroy(string $id)
    {
        $academy = Academy::findOrFail($id);

        if ($academy->user_id !== Auth::id()) 
        {
            abort(403, 'No eres el propietario de esta academia.');
        }

        $academy->delete();
        
        return response()->noContent();
    }

    // GET /api/academy/{academy}/courses (pública)
    public function courses(string $id)
    {
        $academy = Academy::findOrFail($id);

        return response()->json($academy->courses);
    }

    // Reglas comunes de store y update.
    // Si fallan → 422 con los errores en JSON (automático). Si pasan → array con los campos validados.
    // user_id NO se valida: lo pone el servidor con Auth::id().
    private function validateAcademy(Request $request): array
    {
        return $request->validate([
            'name'        => 'required|string|max:255',
            'description' => 'nullable|string',
            'address'     => 'required|string|max:255',
            'phone'       => 'nullable|string|max:20',
            'email'       => 'nullable|email|max:255',
        ]);
    }
}
