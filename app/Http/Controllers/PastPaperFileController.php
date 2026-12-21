<?php

namespace App\Http\Controllers;

use App\Models\PastPaper;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PastPaperFileController extends Controller
{
    public function __invoke(Request $request, PastPaper $pastPaper): StreamedResponse
    {
        $this->authorizeDownload($request->user(), $pastPaper);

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

    /**
     * Super admins can manage every file. Students can only open published
     * papers from subjects assigned to one of their classes.
     */
    private function authorizeDownload(?User $user, PastPaper $pastPaper): void
    {
        abort_if(! $user, 403);

        if ($user->hasRole('super_admin')) {
            return;
        }

        $student = $user->student;
        $subject = $pastPaper->subject;

        abort_if(
            ! $student
            || ! $pastPaper->is_published
            || ! $subject
            || ! $subject->is_active
            || ! $subject->learningClasses()
                ->whereIn('learning_classes.id', $student->classes()->pluck('learning_classes.id'))
                ->exists(),
            403
        );
    }
}
