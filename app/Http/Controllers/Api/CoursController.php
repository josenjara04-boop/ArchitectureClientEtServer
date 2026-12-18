<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cours;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class CoursController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        $request->validate([
            'per_page' => 'integer|min:1|max:100',
            'sort'     => 'in:titre,duree_heures,created_at',
            'order'    => 'in:asc,desc',
        ]);

        $query = Cours::with('formateur')->withCount('etudiants');

        if ($request->filled('search')) {
            $query->where('titre', 'like', '%' . $request->search . '%');
        }
        if ($request->filled('instructor_id')) {
            $query->where('formateur_id', $request->instructor_id);
        }
        if ($request->filled('min_duration')) {
            $query->where('duree_heures', '>=', $request->min_duration);
        }

        $query->orderBy($request->get('sort', 'created_at'), $request->get('order', 'desc'));

        return $this->paginated($query->paginate($request->get('per_page', 10)));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'titre'        => 'required|string|max:255',
            'description'  => 'nullable|string',
            'duree_heures' => 'required|integer|min:1',
            'formateur_id' => 'required|exists:formateurs,id',
        ]);

        $cours = Cours::create($data);

        return $this->success($cours->load('formateur'), 'Course created', 201);
    }

    public function show(Cours $cours)
    {
        return $this->success($cours->load('formateur', 'etudiants'));
    }

    public function update(Request $request, Cours $cours)
    {
        $data = $request->validate([
            'titre'        => 'sometimes|required|string|max:255',
            'description'  => 'nullable|string',
            'duree_heures' => 'sometimes|required|integer|min:1',
            'formateur_id' => 'sometimes|required|exists:formateurs,id',
        ]);

        $cours->update($data);

        return $this->success($cours->load('formateur'), 'Course updated');
    }

    public function destroy(Cours $cours)
    {
        if ($cours->etudiants()->wherePivot('status', 'active')->exists()) {
            return $this->error('Cannot delete a course with active enrollments', 409);
        }

        $cours->delete();

        return response()->noContent();
    }
}
