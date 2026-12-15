# FYPair SBERT Microservice

FastAPI service providing semantic embeddings and cosine-similarity matching for the
FYPair Laravel application. Uses Sentence-BERT (`all-MiniLM-L6-v2`, 384-dim vectors).

## Endpoints

| Method | Path | Purpose |
|---|---|---|
| GET | `/health` | Liveness probe — model name and load state |
| POST | `/embed` | `{ "texts": ["..."] }` → `{ "vectors": [[...]] }` |
| POST | `/check-title-similarity` | `{ "query": {title, abstract, keywords}, "candidates": [{id, text}] }` → ranked `{id, score}` matches (0–100) |
| POST | `/recommend-supervisors` | `{ "query": {...}, "supervisors": [{id, text, max_capacity, current_load}] }` → ranked `{id, score, available_slots}` (full supervisors sink to the bottom) |

Vectors are L2-normalised at encode time, so dot product equals cosine similarity.
Scores are percentages (0–100), rounded to 2 decimals.

## Setup

```bash
cd python-service
python -m venv venv
venv\Scripts\activate                     # Git Bash: source venv/Scripts/activate
pip install -r requirements.txt
uvicorn main:app --port 8001
```

The first start downloads the model from Hugging Face (~90 MB) and caches it in
`~/.cache/huggingface`. Subsequent starts take a few seconds.

## Laravel integration

The Laravel app calls this service at `FYP_AI_SERVICE_URL` (default
`http://127.0.0.1:8001`) via `App\Services\Ai\AiClient`. If the service is down,
screening and recommendation pages show a graceful "AI service offline" notice.

After seeding or editing supervisor expertise / the past-FYP archive, refresh the
stored embeddings:

```bash
php artisan fypair:generate-embeddings
```
