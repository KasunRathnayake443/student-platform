<?php

namespace App\Http\Controllers;

use App\Models\PastPaper;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PastPaperFileController extends Controller
{
    public function __invoke(PastPaper $pastPaper): StreamedResponse
    {
        $path = (string) $pastPaper->file_path;

        abort_if($path === '', 404);

        $disk = Storage::disk('public');

        abort_if(! $disk->exists($path), 404);

        return $disk->response(
            $path,
            $pastPaper->original_name ?: basename($path),
            ['Content-Type' => $pastPaper->mime_type ?: 'application/octet-stream']
        );
    }
}
