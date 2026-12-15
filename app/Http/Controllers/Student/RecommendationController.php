<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Http\Requests\Student\TopicQueryRequest;
use App\Services\Ai\AiServiceException;
use App\Services\MatchingService;
use Illuminate\Contracts\View\View;

class RecommendationController extends Controller
{
    public function index(\Illuminate\Http\Request $request): View
    {
        return view('student.recommendations', [
            'recommendations' => null,
            'query' => null,
            'hasProject' => $request->user()->studentProject()->exists(),
        ]);
    }

    public function recommend(TopicQueryRequest $request, MatchingService $matching): View
    {
        $query = $request->validated();

        try {
            $recommendations = $matching->recommendSupervisors($query, includeFull: true);
            $offline = false;
        } catch (AiServiceException $e) {
            $recommendations = collect();
            $offline = true;
        }

        return view('student.recommendations', [
            'recommendations' => $recommendations,
            'query' => $query,
            'offline' => $offline ?? false,
            'hasProject' => $request->user()->studentProject()->exists(),
        ]);
    }
}
