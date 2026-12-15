"""FYPair SBERT microservice.

Semantic matching service for the FYPair FYP supervisor recommendation
system. Loads Sentence-BERT (all-MiniLM-L6-v2) once at startup and serves:

  GET  /health                      — liveness probe
  POST /embed                       — texts -> embedding vectors
  POST /check-title-similarity      — query vs archived past FYP projects
  POST /recommend-supervisors       — query vs supervisor profiles

Run:
    venv\\Scripts\\activate
    uvicorn main:app --port 8001
"""

from __future__ import annotations

from typing import Optional  # noqa: F401 — kept for API typing back-compat

import numpy as np
from fastapi import FastAPI, HTTPException
from pydantic import BaseModel, Field
from sentence_transformers import SentenceTransformer

MODEL_NAME = "all-MiniLM-L6-v2"

app = FastAPI(title="FYPair SBERT Service", version="1.0.0")
model: SentenceTransformer | None = None


@app.on_event("startup")
def load_model() -> None:
    global model
    model = SentenceTransformer(MODEL_NAME)


def embed(texts: list[str]) -> np.ndarray:
    if model is None:
        raise HTTPException(status_code=503, detail="Model not loaded yet")
    return model.encode(texts, normalize_embeddings=True)


def cosine_matrix(query: str, candidates: list[str]) -> np.ndarray:
    """Cosine similarity of one query against many candidate texts.

    Vectors are L2-normalised, so dot product == cosine similarity.
    """
    q = embed([query])[0]
    c = embed(candidates)
    return c @ q


class EmbedRequest(BaseModel):
    texts: list[str] = Field(min_length=1)


class EmbedResponse(BaseModel):
    vectors: list[list[float]]


class Query(BaseModel):
    title: str = ""
    abstract: str = ""
    keywords: str = ""


class Candidate(BaseModel):
    id: int
    text: str


class SimilarityRequest(BaseModel):
    query: Query
    candidates: list[Candidate]


class SimilarityMatch(BaseModel):
    id: int
    score: float  # percentage 0-100


class SimilarityResponse(BaseModel):
    matches: list[SimilarityMatch]


class SupervisorCandidate(BaseModel):
    id: int
    text: str
    max_capacity: int
    current_load: int


class RecommendationRequest(BaseModel):
    query: Query
    supervisors: list[SupervisorCandidate]


class SupervisorRecommendation(BaseModel):
    id: int
    score: float
    available_slots: int


class RecommendationResponse(BaseModel):
    recommendations: list[SupervisorRecommendation]


@app.get("/health")
def health() -> dict:
    return {"status": "ok", "model": MODEL_NAME, "loaded": model is not None}


@app.post("/embed", response_model=EmbedResponse)
def embed_endpoint(payload: EmbedRequest) -> EmbedResponse:
    vectors = embed(payload.texts)
    return EmbedResponse(vectors=[v.tolist() for v in vectors])


@app.post("/check-title-similarity", response_model=SimilarityResponse)
def check_title_similarity(payload: SimilarityRequest) -> SimilarityResponse:
    query_text = combine(payload.query)
    if not query_text.strip():
        raise HTTPException(status_code=422, detail="Query is empty")
    if not payload.candidates:
        return SimilarityResponse(matches=[])

    texts = [c.text for c in payload.candidates]
    scores = cosine_matrix(query_text, texts)
    matches = [
        SimilarityMatch(id=c.id, score=round(float(s) * 100, 2))
        for c, s in zip(payload.candidates, scores)
    ]
    matches.sort(key=lambda m: m.score, reverse=True)
    return SimilarityResponse(matches=matches)


@app.post("/recommend-supervisors", response_model=RecommendationResponse)
def recommend_supervisors(payload: RecommendationRequest) -> RecommendationResponse:
    query_text = combine(payload.query)
    if not query_text.strip():
        raise HTTPException(status_code=422, detail="Query is empty")
    if not payload.supervisors:
        return RecommendationResponse(recommendations=[])

    texts = [s.text for s in payload.supervisors]
    scores = cosine_matrix(query_text, texts)
    recommendations = [
        SupervisorRecommendation(
            id=s.id,
            score=round(float(sc) * 100, 2),
            available_slots=max(0, s.max_capacity - s.current_load),
        )
        for s, sc in zip(payload.supervisors, scores)
    ]
    # Rank by score; supervisors with no remaining slots sink to the bottom.
    recommendations.sort(key=lambda r: (r.available_slots <= 0, -r.score))
    return RecommendationResponse(recommendations=recommendations)


def combine(q: Query) -> str:
    parts = [q.title.strip(), q.abstract.strip(), q.keywords.strip()]
    return " ".join(p for p in parts if p)


