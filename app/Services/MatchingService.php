<?php

namespace App\Services;

use App\Models\PastFypProject;
use App\Models\SupervisorProfile;
use App\Models\User;
use App\Services\Ai\AiClient;
use App\Services\Ai\AiServiceException;
use Illuminate\Support\Collection;

class MatchingService
{
    public function __construct(private readonly AiClient $ai)
    {
    }

    /**
     * Screen a proposed topic against the archived past FYP repository.
     *
     * Returns a ranked collection of matches, each carrying the past project
     * and its similarity percentage.
     *
     * @param array{title: string, abstract?: string, keywords?: string} $query
     * @return \Illuminate\Support\Collection<int, array{project: PastFypProject, score: float}>
     *
     * @throws AiServiceException
     */
    public function screenTopic(array $query, int $limit = 10): Collection
    {
        $query = $this->normaliseQuery($query);

        $past = PastFypProject::query()->get();

        if ($past->isEmpty()) {
            return collect();
        }

        $candidates = $past->map(fn (PastFypProject $p) => [
            'id' => $p->id,
            'text' => AiClient::pastProjectText($p),
        ])->values()->all();

        $matches = $this->ai->checkTitleSimilarity($query, $candidates);

        $byId = $past->keyBy('id');

        return collect($matches)
            ->filter(fn (array $m) => $byId->has($m['id']))
            ->map(fn (array $m) => ['project' => $byId[$m['id']], 'score' => (float) $m['score']])
            ->take($limit);
    }

    /**
     * Rank supervisors for a proposed topic. Only supervisors with remaining
     * capacity are included in the ranked list (full ones are appended last,
     * marked unavailable, when requested).
     *
     * @param array{title: string, abstract?: string, keywords?: string} $query
     * @return \Illuminate\Support\Collection<int, array{supervisor: User, profile: SupervisorProfile, score: float, available_slots: int}>
     *
     * @throws AiServiceException
     */
    public function recommendSupervisors(array $query, bool $includeFull = false): Collection
    {
        $query = $this->normaliseQuery($query);

        $supervisors = User::with('supervisorProfile')
            ->where('role', 'supervisor')
            ->get()
            ->filter(fn (User $u) => $u->supervisorProfile !== null);

        if ($supervisors->isEmpty()) {
            return collect();
        }

        $candidates = $supervisors->values()->map(function (User $u) {
            return [
                'id' => $u->id,
                'text' => AiClient::supervisorText($u),
                'max_capacity' => $u->supervisorProfile->max_capacity,
                'current_load' => $u->supervisorProfile->current_load,
            ];
        })->all();

        $recommendations = $this->ai->recommendSupervisors($query, $candidates);

        $byId = $supervisors->keyBy('id');

        return collect($recommendations)
            ->filter(function (array $r) use ($includeFull) {
                return $includeFull || $r['available_slots'] > 0;
            })
            ->map(fn (array $r) => [
                'supervisor' => $byId[$r['id']],
                'profile' => $byId[$r['id']]->supervisorProfile,
                'score' => (float) $r['score'],
                'available_slots' => (int) $r['available_slots'],
            ])
            ->values();
    }

    private function normaliseQuery(array $query): array
    {
        return [
            'title' => trim((string) ($query['title'] ?? '')),
            'abstract' => trim((string) ($query['abstract'] ?? '')),
            'keywords' => trim((string) ($query['keywords'] ?? '')),
        ];
    }
}
