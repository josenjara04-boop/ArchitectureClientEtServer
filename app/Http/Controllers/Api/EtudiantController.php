<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Etudiant;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EtudiantController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        $request->validate([
            'per_page' => 'integer|min:1|max:100',
            'sort'     => 'in:nom,prenom,matricule,created_at',
            'order'    => 'in:asc,desc',
        ]);

        $query = Etudiant::withCount('cours');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn ($q) => $q->where('nom', 'like', "%$s%")
                ->orWhere('prenom', 'like', "%$s%")
                ->orWhere('matricule', 'like', "%$s%")
                ->orWhere('email', 'like', "%$s%"));
        }

        $query->orderBy($request->get('sort', 'created_at'), $request->get('order', 'desc'));

        return $this->paginated($query->paginate($request->get('per_page', 10)));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'matricule' => 'required|string|max:50|unique:etudiants,matricule',
            'nom'       => 'required|string|max:255',
            'prenom'    => 'required|string|max:255',
            'email'     => 'required|email|unique:etudiants,email',
        ]);

        return $this->success(Etudiant::create($data), 'Student created', 201);
    }

    public function show(Etudiant $etudiant)
    {
        return $this->success($etudiant->load('cours'));
    }

    public function update(Request $request, Etudiant $etudiant)
    {
        $data = $request->validate([
            'matricule' => ['sometimes', 'required', 'string', 'max:50', Rule::unique('etudiants', 'matricule')->ignore($etudiant->id)],
            'nom'       => 'sometimes|required|string|max:255',
            'prenom'    => 'sometimes|required|string|max:255',
            'email'     => ['sometimes', 'required', 'email', Rule::unique('etudiants', 'email')->ignore($etudiant->id)],
        ]);

        $etudiant->update($data);

        return $this->success($etudiant, 'Student updated');
    }

    public function destroy(Etudiant $etudiant)
    {
        if ($etudiant->cours()->wherePivot('status', 'active')->exists()) {
            return $this->error('Cannot delete a student with active enrollments', 409);
        }

        $etudiant->delete();

        return response()->noContent();
    }
}
