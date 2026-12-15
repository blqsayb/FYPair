<?php

namespace App\Console\Commands;

use App\Models\PastFypProject;
use App\Models\User;
use App\Services\Ai\AiClient;
use App\Services\Ai\AiServiceException;
use Illuminate\Console\Command;

class GenerateEmbeddings extends Command
{
    protected $signature = 'fypair:generate-embeddings';

    protected $description = 'Compute and store SBERT embeddings for past FYP projects and supervisor profiles';

    public function handle(AiClient $ai): int
    {
        if (! $ai->isAvailable()) {
            $this->error('AI service is not reachable. Start it first: cd python-service && uvicorn main:app --port 8001');

            return self::FAILURE;
        }

        $supervisors = User::with('supervisorProfile')
            ->where('role', 'supervisor')
            ->get()
            ->filter(fn (User $u) => $u->supervisorProfile !== null);

        $this->info('Embedding ' . $supervisors->count() . ' supervisor profiles...');
        $texts = $supervisors->map(fn (User $u) => AiClient::supervisorText($u))->values()->all();
        try {
            $vectors = $ai->embed($texts);
        } catch (AiServiceException $e) {
            $this->error($e->getMessage());

            return self::FAILURE;
        }

        foreach ($supervisors->values() as $i => $supervisor) {
            if (isset($vectors[$i])) {
                $supervisor->supervisorProfile->embedding_vector = $vectors[$i];
                $supervisor->supervisorProfile->embedding_generated_at = now();
                $supervisor->supervisorProfile->save();
            }
        }
        $this->info('Supervisor embeddings stored.');

        $chunk = 64;
        PastFypProject::query()->chunkById($chunk, function ($projects) use ($ai) {
            $texts = $projects->map(fn (PastFypProject $p) => AiClient::pastProjectText($p))->values()->all();
            $vectors = $ai->embed($texts);
            foreach ($projects->values() as $i => $project) {
                if (isset($vectors[$i])) {
                    $project->embedding_vector = $vectors[$i];
                    $project->save();
                }
            }
            $this->info('Embedded up to past-project ID ' . $projects->last()->id);
        });

        $this->info('All embeddings generated.');

        return self::SUCCESS;
    }
}
