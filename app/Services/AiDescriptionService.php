<?php

namespace App\Services;

use App\Models\Cours;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class AiDescriptionService
{
    public function generate(Cours $cours): string
    {
        $key   = config('ai.key');
        $model = config('ai.model');

        if (! $key) {
            throw new RuntimeException('AI provider is not configured');
        }

        $cours->loadMissing('formateur');

        $prompt = sprintf(
            "Rédige en français une description attrayante de 2 à 3 phrases (60 mots maximum) pour le cours « %s » (%d heures), animé par un formateur spécialisé en %s. Réponds uniquement avec la description.",
            $cours->titre,
            $cours->duree_heures,
            $cours->formateur?->specialite ?? 'informatique'
        );

        try {
            $response = Http::timeout(20)
                ->withHeaders(['x-goog-api-key' => $key])
                ->post("https://generativelanguage.googleapis.com/v1beta/models/{$model}:generateContent", [
                    'contents' => [['parts' => [['text' => $prompt]]]],
                ]);
        } catch (ConnectionException $e) {
            throw new RuntimeException('AI provider unreachable');
        }

        if ($response->failed()) {
            throw new RuntimeException('AI provider error');
        }

        $text = data_get($response->json(), 'candidates.0.content.parts.0.text');

        if (! $text) {
            throw new RuntimeException('AI provider returned an empty response');
        }

        return trim($text);
    }
}
