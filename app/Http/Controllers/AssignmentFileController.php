<?php

namespace App\Http\Controllers;

use App\Models\AssignmentAttachment;
use App\Models\AssignmentSubmissionAttachment;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AssignmentFileController extends Controller
{
    /**
     * Stream an assignment-related file from the public disk.
     *
     * Serving the file through a route (instead of a direct /storage/... link)
     * keeps every link on the current domain and removes the dependency on the
     * public/storage symlink, which is often missing or forbidden on shared
     * hosting.
     */
    public function __invoke(string $type, int|string $attachment): StreamedResponse
    {
        /** @var Model $file */
        $file = match ($type) {
            'submission' => AssignmentSubmissionAttachment::query()->findOrFail($attachment),
            'assignment' => AssignmentAttachment::query()->findOrFail($attachment),
            default => abort(404),
        };

        $path = $this->toDiskPath((string) ($file->getAttribute('file_path') ?? ''));

        abort_if($path === '', 404);

        $disk = Storage::disk('public');

        abort_if(! $disk->exists($path), 404);

        $name = (string) ($file->getAttribute('original_name') ?: basename($path));
        $mimeType = (string) ($file->getAttribute('mime_type') ?: 'application/octet-stream');

        return $disk->response($path, $name, ['Content-Type' => $mimeType]);
    }

    /**
     * Normalize legacy stored values (full URLs from an old domain, or
     * /storage/... paths) into a disk-relative path such as
     * "submissions/abcd.pdf".
     */
    protected function toDiskPath(string $path): string
    {
        if ($path === '') {
            return '';
        }

        if (str_starts_with($path, 'http://') || str_starts_with($path, 'https://')) {
            $parsedPath = parse_url($path, PHP_URL_PATH);
            $path = is_string($parsedPath) ? $parsedPath : $path;
        }

        $path = ltrim($path, '/');

        if (str_starts_with($path, 'storage/')) {
            $path = substr($path, strlen('storage/'));
        }

        return $path;
    }
}
