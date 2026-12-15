<?php

namespace App\Http\Controllers\Supervisor;

use App\Http\Controllers\Controller;
use App\Http\Requests\Supervisor\ExpertiseUpdateRequest;
use App\Services\Ai\AiClient;
use App\Services\Ai\AiServiceException;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;

class ProfileController extends Controller
{
    public function edit(): View
    {
        return view('supervisor.profile', [
            'user' => auth()->user(),
            'profile' => auth()->user()->supervisorProfile,
        ]);
    }

    public function update(ExpertiseUpdateRequest $request): RedirectResponse
    {
        $user = $request->user();
        $profile = $user->supervisorProfile;

        $data = $request->validated();
        $maxCapacity = (int) $data['max_capacity'];

        if ($maxCapacity < $profile->current_load) {
            return back()->withErrors(['max_capacity' => 'Capacity cannot be below your current supervision load of ' . $profile->current_load . '.']);
        }

        $profile->update($data);

        // Expertise text changed — invalidate the stored embedding so the
        // next embedding run recomputes it.
        if ($profile->wasChanged(['expertise_areas', 'research_interests', 'bio'])) {
            $profile->embedding_vector = null;
            $profile->embedding_generated_at = null;
            $profile->save();
        }

        return back()->with('status', 'Expertise profile updated. Run "php artisan fypair:generate-embeddings" to refresh your AI recommendation embedding.');
    }
}
