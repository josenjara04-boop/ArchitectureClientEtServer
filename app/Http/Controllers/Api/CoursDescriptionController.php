<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Cours;
use App\Services\AiDescriptionService;
use App\Traits\ApiResponse;
use RuntimeException;

class CoursDescriptionController extends Controller
{
    use ApiResponse;

    public function __invoke(Cours $cours, AiDescriptionService $ai)
    {
        // Description efa misy: averina tsy miantso ny API IA
        if (! empty(trim((string) $cours->description))) {
            return $this->success(
                ['course' => $cours, 'generated' => false],
                'Description already exists'
            );
        }

        try {
            $description = $ai->generate($cours);
        } catch (RuntimeException $e) {
            return $this->error('AI service unavailable: ' . $e->getMessage(), 503);
        }

        $cours->update(['description' => $description]);

        return $this->success(
            ['course' => $cours->fresh(), 'generated' => true],
            'Description generated'
        );
    }
}
