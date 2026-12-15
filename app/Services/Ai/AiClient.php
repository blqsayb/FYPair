<?php

namespace App\Services\Ai;

use App\Models\SupervisorProfile;
use App\Models\User;
use App\Models\PastFypProject;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AiClient
{
    public function __construct(
        private readonly string $baseUrl,
        private readonly float $timeout,
    ) {
    }

    public static function make(): self
    {
        return new self(
            rtrim((string) config('fypair.ai_service_url'), '/'),
            (float) config('fypair.ai_service_timeout'),
        );
    }

    public function isAvailable(): bool
    {
        try {
            return Http::timeout(3)
                ->get($this->baseUrl . '/health')
                ->ok();
        } catch (\Throwable $e) {
            return false;
        }
    }

    /**
     * @param array<int, string> $texts
     * @return array<int, array<float>>
     *
     * @throws AiServiceException
     */
    public function embed(array $texts): array
    {
        $response = $this->post('/embed', ['texts' => array_values($texts)]);

        return $response['vectors'] ?? [];
    }

    /**
     * Cosine-similarity screen of a proposed topic against archived past FYPs.
     *
     * @return array<int, array{id: int, score: float}>
     *
     * @throws AiServiceException
     */
    public function checkTitleSimilarity(array $query, array $candidates): array
    {
        $response = $this->post('/check-title-similarity', [
            'query' => $query,
            'candidates' => array_values($candidates),
        ]);

        return $response['matches'] ?? [];
    }

    /**
     * Ranked supervisor recommendations for a proposed topic.
     *
     * @return array<int, array{id: int, score: float, available_slots: int}>
     *
     * @throws AiServiceException
     */
    public function recommendSupervisors(array $query, array $supervisors): array
    {
        $response = $this->post('/recommend-supervisors', [
            'query' => $query,
            'supervisors' => array_values($supervisors),
        ]);

        return $response['recommendations'] ?? [];
    }

    private function post(string $endpoint, array $payload): array
    {
        try {
            $response = Http::timeout($this->timeout)
                ->acceptJson()
                ->post($this->baseUrl . $endpoint, $payload);
        } catch (\Throwable $e) {
            Log::warning('FYPair AI service unreachable', ['endpoint' => $endpoint]);
            throw new AiServiceException('The AI matching service is unreachable.');
        }

        if ($response->status() === 422) {
            throw new AiServiceException($response->json('detail.0.msg') ?? 'Invalid request to the AI service.');
        }

        if ($response->failed()) {
            Log::warning('FYPair AI service error', ['endpoint' => $endpoint, 'status' => $response->status()]);
            throw new AiServiceException('The AI matching service returned an error.');
        }

        return $response->json() ?? [];
    }

    /**
     * Build the supervisor text the embeddings are computed from.
     */
    public static function supervisorText(User $supervisor): string
    {
        $profile = $supervisor->supervisorProfile;
        if (! $profile) {
            return $supervisor->name;
        }

        return implode(' ', array_filter([
            $supervisor->name,
            $profile->expertise_areas,
            $profile->research_interests,
            $profile->bio,
        ]));
    }

    /**
     * Build the past-project text the embeddings are computed from.
     */
    public static function pastProjectText(PastFypProject $project): string
    {
        return implode(' ', array_filter([
            $project->title,
            $project->abstract,
            $project->keywords,
        ]));
    }
}
