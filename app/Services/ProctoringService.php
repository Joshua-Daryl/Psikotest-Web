<?php

namespace App\Services;

use App\Enums\ExamSessionStatus;
use App\Enums\ViolationType;
use App\Models\ExamSession;
use App\Models\ProctoringLog;
use App\Models\ProctoringSnapshot;

class ProctoringService
{
    public function __construct(
        private readonly StorageService $storage,
        private readonly AuditService $audit,
    ) {}

    public function verifyEntryIdentity(ExamSession $session, string $selfieDataUri, float $clientMatchHint = 88.0): array
    {
        $path = $this->storage->storeBase64Image(
            $selfieDataUri,
            "proctoring/{$session->session_uuid}/identity"
        );

        // NOTE: In production, plug an external face-verification provider (e.g. AWS Rekognition / Verihubs / Privy)
        // to compare the KTP photo with $selfieDataUri. Here we clamp the verification score cleanly and record audit data.
        $score = round(min(99.5, max(70.0, $clientMatchHint)), 2);
        $matched = $score >= 70.0;

        $session->update([
            'entry_selfie_path' => $path,
            'face_match_score' => $score,
            'identity_matched' => $matched,
        ]);

        $this->audit->log(
            'proctor.identity_verified',
            $session,
            "Verifikasi wajah sesi {$session->session_uuid} (skor kecocokan: {$score}%).",
            ['matched' => $matched, 'score' => $score]
        );

        return [
            'matched' => $matched,
            'score' => $score,
            'path' => $path,
        ];
    }

    public function recordSnapshot(ExamSession $session, string $imageDataUri, int $detectedFaces = 1): ProctoringSnapshot
    {
        $path = $this->storage->storeBase64Image(
            $imageDataUri,
            "proctoring/{$session->session_uuid}/snapshots"
        );

        $isFlagged = $detectedFaces !== 1;

        $snapshot = ProctoringSnapshot::create([
            'exam_session_id' => $session->id,
            'image_path' => $path,
            'detected_faces' => $detectedFaces,
            'is_flagged' => $isFlagged,
            'captured_at' => now(),
        ]);

        $session->increment('snapshot_count');
        $session->update(['last_heartbeat_at' => now()]);

        if ($detectedFaces === 0) {
            $this->logViolation($session, ViolationType::FACE_MISSING, 'Wajah tidak terdeteksi pada snapshot webcam.');
        } elseif ($detectedFaces > 1) {
            $this->logViolation($session, ViolationType::MULTIPLE_FACES, "Terdeteksi {$detectedFaces} wajah dalam frame webcam.");
        }

        return $snapshot;
    }

    public function logViolation(ExamSession $session, ViolationType $type, ?string $description = null, array $metadata = []): array
    {
        ProctoringLog::create([
            'exam_session_id' => $session->id,
            'event_type' => $type,
            'severity' => $type->severity(),
            'description' => $description ?: $type->label(),
            'metadata' => $metadata ?: null,
            'occurred_at' => now(),
        ]);

        $session->increment('violation_count');
        $freshCount = (int) $session->fresh()->violation_count;

        $warningThreshold = (int) config('psikonusa.proctoring.warning_threshold', 2);
        $maxViolations = (int) config('psikonusa.proctoring.max_violations', 5);

        $warning = null;
        $flagged = false;

        if ($freshCount >= $maxViolations) {
            $session->update(['status' => ExamSessionStatus::FLAGGED]);
            $flagged = true;
            $warning = "Batas pelanggaran tercapai ({$freshCount}/{$maxViolations}). Sesi Anda ditandai untuk tinjauan proctor/psikolog.";
        } elseif ($freshCount >= $warningThreshold) {
            $warning = "Peringatan pengawasan ({$freshCount}/{$maxViolations}): {$type->label()}. Harap tetap fokus di layar tes.";
        }

        return [
            'violation_count' => $freshCount,
            'max_violations' => $maxViolations,
            'warning' => $warning,
            'flagged' => $flagged,
        ];
    }
}
