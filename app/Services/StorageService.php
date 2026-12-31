<?php

namespace App\Services;

use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class StorageService
{
    public function diskName(): string
    {
        $configured = config('psikonusa.storage_disk', 'local');

        if ($configured === 's3' && empty(config('filesystems.disks.s3.bucket'))) {
            return 'local';
        }

        return $configured;
    }

    public function storePrivateUpload(UploadedFile $file, string $directory): string
    {
        $extension = $file->getClientOriginalExtension() ?: 'bin';
        $filename = Str::uuid()->toString().'.'.strtolower($extension);
        $path = trim($directory, '/').'/'.$filename;

        Storage::disk($this->diskName())->putFileAs(
            trim($directory, '/'),
            $file,
            $filename,
            ['visibility' => 'private']
        );

        return $path;
    }

    public function storePrivateBytes(string $path, string $contents, string $mimeType = 'application/octet-stream'): string
    {
        $normalized = ltrim($path, '/');

        Storage::disk($this->diskName())->put($normalized, $contents, [
            'visibility' => 'private',
            'ContentType' => $mimeType,
        ]);

        return $normalized;
    }

    public function storeBase64Image(string $dataUri, string $directory): string
    {
        if (preg_match('/^data:image\/(png|jpeg|jpg|webp);base64,(.+)$/', $dataUri, $matches)) {
            $ext = $matches[1] === 'jpeg' ? 'jpg' : $matches[1];
            $binary = base64_decode($matches[2], true);
            $mime = 'image/'.($ext === 'jpg' ? 'jpeg' : $ext);
        } else {
            $ext = 'jpg';
            $binary = base64_decode($dataUri, true);
            $mime = 'image/jpeg';
        }

        if ($binary === false || strlen($binary) === 0) {
            throw new \InvalidArgumentException('Data gambar tidak valid.');
        }

        $path = trim($directory, '/').'/'.Str::uuid()->toString().'.'.$ext;

        return $this->storePrivateBytes($path, $binary, $mime);
    }

    public function get(string $path): ?string
    {
        $disk = Storage::disk($this->diskName());

        if (! $disk->exists($path)) {
            return null;
        }

        return $disk->get($path);
    }

    public function exists(string $path): bool
    {
        return Storage::disk($this->diskName())->exists($path);
    }

    public function temporaryUrl(string $path, int $minutes = 10): ?string
    {
        $diskName = $this->diskName();

        if ($diskName === 's3') {
            return Storage::disk('s3')->temporaryUrl($path, now()->addMinutes($minutes));
        }

        return null;
    }

    public function download(string $path, string $downloadName, array $headers = []): StreamedResponse
    {
        return Storage::disk($this->diskName())->download($path, $downloadName, $headers);
    }

    public function delete(string $path): bool
    {
        return Storage::disk($this->diskName())->delete($path);
    }
}
