<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Formateur;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class FormateurController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        $request->validate([
            'per_page' => 'integer|min:1|max:100',
            'sort'     => 'in:nom,prenom,created_at',
            'order'    => 'in:asc,desc',
        ]);

        $query = Formateur::withCount('cours');

        if ($request->filled('search')) {
            $s = $request->search;
            $query->where(fn ($q) => $q->where('nom', 'like', "%$s%")
                ->orWhere('prenom', 'like', "%$s%")
                ->orWhere('email', 'like', "%$s%"));
        }
        if ($request->filled('specialty')) {
            $query->where('specialite', 'like', '%' . $request->specialty . '%');
        }

        $query->orderBy($request->get('sort', 'created_at'), $request->get('order', 'desc'));

        return $this->paginated($query->paginate($request->get('per_page', 10)));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom'        => 'required|string|max:255',
            'prenom'     => 'required|string|max:255',
            'email'      => 'required|email|unique:formateurs,email',
            'specialite' => 'required|string|max:255',
        ]);

        return $this->success(Formateur::create($data), 'Instructor created', 201);
    }

    public function show(Formateur $formateur)
    {
        return $this->success($formateur->load('cours'));
    }

    public function update(Request $request, Formateur $formateur)
    {
        $data = $request->validate([
            'nom'        => 'sometimes|required|string|max:255',
            'prenom'     => 'sometimes|required|string|max:255',
            'email'      => ['sometimes', 'required', 'email', Rule::unique('formateurs', 'email')->ignore($formateur->id)],
            'specialite' => 'sometimes|required|string|max:255',
        ]);

        $formateur->update($data);

        return $this->success($formateur, 'Instructor updated');
    }

    public function destroy(Formateur $formateur)
    {
        if ($formateur->cours()->exists()) {
            return $this->error('Cannot delete an instructor who still has courses', 409);
        }

        $formateur->delete();

        return response()->noContent();
    }
}
