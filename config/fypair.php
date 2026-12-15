<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Python SBERT Microservice
    |--------------------------------------------------------------------------
    |
    | URL of the FastAPI sentence-embedding service (see python-service/).
    | When unreachable, FYPair degrades gracefully: similarity screening and
    | supervisor recommendations show an "AI service offline" notice instead
    | of erroring.
    |
    */

    'ai_service_url' => env('FYP_AI_SERVICE_URL', 'http://127.0.0.1:8001'),

    'ai_service_timeout' => (float) env('FYP_AI_SERVICE_TIMEOUT', 15),

    /*
    |--------------------------------------------------------------------------
    | Similarity Screening
    |--------------------------------------------------------------------------
    |
    | Cosine-similarity percentage above which a proposed topic is flagged
    | as near-duplicate of an archived past FYP project.
    |
    */

    'similarity_alert_threshold' => (int) env('FYP_SIMILARITY_ALERT_THRESHOLD', 80),

];
