<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Enrollment;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
    use ApiResponse;

    public function index(Request $request)
    {
        $request->validate([
            'per_page'       => 'integer|min:1|max:100',
            'status'         => 'in:pending,active,cancelled',
            'payment_status' => 'in:unpaid,paid',
            'sort'           => 'in:date_inscription,created_at',
            'order'          => 'in:asc,desc',
        ]);

        $query = Enrollment::with(['etudiant', 'cours']);

        foreach (['status', 'payment_status'] as $f) {
            if ($request->filled($f)) {
                $query->where($f, $request->$f);
            }
        }
        if ($request->filled('student_id')) {
            $query->where('etudiant_id', $request->student_id);
        }
        if ($request->filled('course_id')) {
            $query->where('cours_id', $request->course_id);
        }

        $query->orderBy($request->get('sort', 'created_at'), $request->get('order', 'desc'));

        return $this->paginated($query->paginate($request->get('per_page', 10)));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'student_id' => 'required|exists:etudiants,id',
            'course_id'  => 'required|exists:cours,id',
        ]);

        $exists = Enrollment::where('etudiant_id', $data['student_id'])
            ->where('cours_id', $data['course_id'])
            ->exists();

        if ($exists) {
            return $this->error('Student is already enrolled in this course', 409);
        }

        $enrollment = Enrollment::create([
            'etudiant_id'      => $data['student_id'],
            'cours_id'         => $data['course_id'],
            'date_inscription' => now()->toDateString(),
            'status'           => 'pending',
            'payment_status'   => 'unpaid',
        ]);

        return $this->success($enrollment->load(['etudiant', 'cours']), 'Enrollment created', 201);
    }

    public function show(Enrollment $enrollment)
    {
        return $this->success($enrollment->load(['etudiant', 'cours']));
    }

    public function update(Request $request, Enrollment $enrollment)
    {
        $data = $request->validate([
            'status'         => 'sometimes|in:pending,active,cancelled',
            'payment_status' => 'sometimes|in:unpaid,paid',
            'note'           => 'nullable|numeric|min:0|max:20',
        ]);

        $enrollment->update($data);

        return $this->success($enrollment->load(['etudiant', 'cours']), 'Enrollment updated');
    }

    public function destroy(Enrollment $enrollment)
    {
        $enrollment->delete();

        return response()->noContent();
    }
}
