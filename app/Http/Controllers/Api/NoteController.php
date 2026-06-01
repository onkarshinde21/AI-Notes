<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Note;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class NoteController extends Controller
{
    // Get all notes
    public function index()
    {
        return response()->json(
            Note::latest()->paginate(10)
        );
    }

    // Create note
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|max:255',
            'content' => 'required'
        ]);

        // Generate embedding
        $embedding = $this->generateEmbedding(
            $validated['title'] . ' ' . $validated['content']
        );

        $validated['embedding'] = $embedding;

        $note = Note::create($validated);

        return response()->json([
            'success' => true,
            'message' => 'Note created successfully',
            'data' => $note
        ], 201);
    }

    // Get single note
    public function show(string $id)
    {
        return response()->json(
            Note::findOrFail($id)
        );
    }

    // Update note
    public function update(Request $request, string $id)
    {
        $note = Note::findOrFail($id);

        $validated = $request->validate([
            'title' => 'required|max:255',
            'content' => 'required'
        ]);

        // Regenerate embedding
        $embedding = $this->generateEmbedding(
            $validated['title'] . ' ' . $validated['content']
        );

        $validated['embedding'] = $embedding;

        $note->update($validated);

        return response()->json([
            'success' => true,
            'message' => 'Note updated successfully',
            'data' => $note
        ]);
    }

    // Delete note
    public function destroy(string $id)
    {
        $note = Note::findOrFail($id);

        $note->delete();

        return response()->json([
            'success' => true,
            'message' => 'Note deleted successfully'
        ]);
    }

    // AI Summary
 public function generateSummary($id)
{
    $note = Note::findOrFail($id);

    $response = Http::post(
        'https://generativelanguage.googleapis.com/v1beta/models/gemini-2.0-flash:generateContent?key=' . env('GEMINI_API_KEY'),
        [
            'contents' => [
                [
                    'parts' => [
                        [
                            'text' => 'Summarize this note in 2-3 sentences: ' . $note->content
                        ]
                    ]
                ]
            ]
        ]
    );

    return response()->json($response->json());
}
  // AI Semantic Search
public function search(Request $request)
{
    $query = $request->q;

    if (!$query) {
        return response()->json([
            'success' => false,
            'message' => 'Search query is required'
        ], 400);
    }

    // Generate embedding for query
    $queryEmbedding = $this->generateEmbedding($query);

    if (empty($queryEmbedding)) {
        return response()->json([
            'success' => false,
            'message' => 'Failed to generate query embedding'
        ], 500);
    }

    $notes = Note::all();

    $results = $notes->map(function ($note) use ($queryEmbedding) {

        $noteEmbedding = $note->embedding;

        if (is_string($noteEmbedding)) {
            $noteEmbedding = json_decode($noteEmbedding, true);
        }

        if (!is_array($noteEmbedding)) {
            $noteEmbedding = [];
        }

        $score = $this->cosineSimilarity(
            $queryEmbedding,
            $noteEmbedding
        );

        $note->score = round($score, 4);
        unset($note->embedding);
        return $note;
    })
    ->sortByDesc('score')
    ->values();

    return response()->json([
        'success' => true,
        'query' => $query,
        'results' => $results
    ]);
}

    // Gemini Embedding Generator
    private function generateEmbedding($text)
    {
        $response = Http::post(
            'https://generativelanguage.googleapis.com/v1beta/models/gemini-embedding-001:embedContent?key=' . env('GEMINI_API_KEY'),
            [
                'model' => 'models/gemini-embedding-001',
                'content' => [
                    'parts' => [
                        [
                            'text' => $text
                        ]
                    ]
                ]
            ]
        );

        if (!$response->successful()) {

            \Log::error('Gemini Embedding Error', [
                'response' => $response->body()
            ]);

            return [];
        }

        $data = $response->json();

        return $data['embedding']['values'] ?? [];
    }

    // Cosine Similarity
private function cosineSimilarity($vectorA, $vectorB)
{
    if (!is_array($vectorA) || !is_array($vectorB)) {
        return 0;
    }

    if (empty($vectorA) || empty($vectorB)) {
        return 0;
    }

    $dotProduct = 0;
    $normA = 0;
    $normB = 0;

    $length = min(count($vectorA), count($vectorB));

    for ($i = 0; $i < $length; $i++) {

        $a = (float) $vectorA[$i];
        $b = (float) $vectorB[$i];

        $dotProduct += $a * $b;
        $normA += $a * $a;
        $normB += $b * $b;
    }

    if ($normA == 0 || $normB == 0) {
        return 0;
    }

    return $dotProduct / (sqrt($normA) * sqrt($normB));
}}