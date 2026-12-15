<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\TopicQueryRequest;
use App\Services\Ai\AiServiceException;
use App\Services\MatchingService;
use Illuminate\Contracts\View\View;

class TopicScreeningController extends Controller
{
    public function index(\Illuminate\Http\Request $request): View
    {
        return view('student.screening', [
            'results' => null,
            'query' => null,
            'threshold' => config('fypair.similarity_alert_threshold'),
            'hasProject' => $request->user()->studentProject()->exists(),
        ]);
    }

    public function check(TopicQueryRequest $request, MatchingService $matching): View
    {
        $query = $request->validated();

        try {
            $results = $matching->screenTopic($query);
            $offline = false;
        } catch (AiServiceException $e) {
            $results = collect();
            $offline = true;
        }

        return view('student.screening', [
            'results' => $results,
            'query' => $query,
            'threshold' => config('fypair.similarity_alert_threshold'),
            'offline' => $offline ?? false,
            'hasProject' => $request->user()->studentProject()->exists(),
        ]);
    }
}
