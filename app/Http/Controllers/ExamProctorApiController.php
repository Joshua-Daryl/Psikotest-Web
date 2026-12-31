<?php

namespace App\Http\Controllers;

use App\Enums\ViolationType;
use App\Models\ExamSession;
use App\Services\ProctoringService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ExamProctorApiController extends Controller
{
    public function __construct(
        private readonly ProctoringService $proctoring,
    ) {}

    public function snapshot(Request $request, string $uuid): JsonResponse
    {
        $session = ExamSession::with('participant')->where('session_uuid', $uuid)->firstOrFail();
        abort_unless($session->participant->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'image' => 'required|string',
            'detected_faces' => 'nullable|integer|min:0|max:10',
        ]);

        $snapshot = $this->proctoring->recordSnapshot(
            $session,
            $validated['image'],
            (int) ($validated['detected_faces'] ?? 1)
        );

        return response()->json([
            'ok' => true,
            'snapshot_id' => $snapshot->id,
            'violation_count' => $session->fresh()->violation_count,
        ]);
    }

    public function violation(Request $request, string $uuid): JsonResponse
    {
        $session = ExamSession::with('participant')->where('session_uuid', $uuid)->firstOrFail();
        abort_unless($session->participant->user_id === $request->user()->id, 403);

        $validated = $request->validate([
            'event_type' => 'required|string',
            'description' => 'nullable|string|max:500',
        ]);

        $type = ViolationType::tryFrom($validated['event_type']) ?? ViolationType::WINDOW_BLUR;
        $result = $this->proctoring->logViolation($session, $type, $validated['description'] ?? null);

        return response()->json(['ok' => true] + $result);
    }

    public function heartbeat(Request $request, string $uuid): JsonResponse
    {
        $session = ExamSession::with('participant')->where('session_uuid', $uuid)->firstOrFail();
        abort_unless($session->participant->user_id === $request->user()->id, 403);

        $session->update(['last_heartbeat_at' => now()]);

        return response()->json([
            'ok' => true,
            'remaining_seconds' => $session->remaining_seconds,
            'status' => $session->status->value,
        ]);
    }
}
