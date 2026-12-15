<?php

namespace App\Http\Controllers;

use App\Http\Requests\MessageStoreRequest;
use App\Models\Consultation;
use App\Models\Message;
use App\Models\Project;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;

class MessageController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $conversations = $this->conversationPartners($user);

        $role = $request->input('role', 'all');
        $q = trim((string) $request->input('q'));

        if (in_array($role, ['student', 'supervisor', 'coordinator'], true)) {
            $conversations = $conversations->filter(fn ($p) => $p->role->value === $role);
        }

        if ($q !== '') {
            $conversations = $conversations->filter(
                fn ($p) => str_contains(strtolower($p->name), strtolower($q)),
            );
        }

        $partner = null;

        if ($request->has('with')) {
            $partner = $this->conversationPartners($user)->firstWhere('id', (int) $request->input('with'));
        }
        $partner ??= $conversations->first();

        $messages = $partner
            ? Message::between($user->id, $partner->id)->orderBy('created_at')->get()
            : collect();

        if ($partner) {
            Message::where('sender_id', $partner->id)
                ->where('receiver_id', $user->id)
                ->where('is_read', false)
                ->update(['is_read' => true]);
        }

        return view('messages.index', compact('conversations', 'partner', 'messages', 'role', 'q'));
    }

    public function store(MessageStoreRequest $request): RedirectResponse
    {
        $user = $request->user();
        $receiver = User::findOrFail($request->validated('receiver_id'));

        if (! $this->conversationPartners($user)->contains('id', $receiver->id)) {
            abort(403, 'You can only message your supervisor, your supervisees, or the coordinator.');
        }

        Message::create([
            'sender_id' => $user->id,
            'receiver_id' => $receiver->id,
            'body' => $request->validated('body'),
        ]);

        return redirect()->route('messages.index', ['with' => $receiver->id]);
    }

    /**
     * Who this user may talk to, with unread counts.
     */
    private function conversationPartners(User $user): Collection
    {
        $partners = match (true) {
            $user->isStudent() => collect([
                $user->studentProject?->supervisor,
                User::where('role', 'coordinator')->first(),
            ]),
            $user->isSupervisor() => collect([
                User::where('role', 'coordinator')->first(),
            ])->merge($user->supervisedProjects()->with('student')->get()->pluck('student')),
            default => collect(
                User::where('role', 'student')->get()
            )->merge(User::where('role', 'supervisor')->get()),
        };

        return $partners
            ->filter()
            ->unique('id')
            ->reject(fn ($p) => $p->id === $user->id)
            ->map(function ($p) use ($user) {
                $p->unread_count = Message::where('sender_id', $p->id)
                    ->where('receiver_id', $user->id)
                    ->where('is_read', false)
                    ->count();
                return $p;
            })
            ->values();
    }
}
