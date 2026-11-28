<?php

namespace App\Http\Controllers;

use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class CvController extends Controller
{
    /**
     * Display the curriculum vitae with an inline preview.
     */
    public function show(): View
    {
        $cv = config('profile.cv');
        $path = public_path($cv['path']);
        $exists = is_file($path);

        return view('cv', [
            'cv' => $cv,
            'cvUrl' => asset($cv['path']),
            'cvExists' => $exists,
            'cvSize' => $exists ? $this->humanFileSize((int) filesize($path)) : null,
            'updatedAt' => Carbon::parse($cv['updated'])->locale('id')->translatedFormat('j F Y'),
        ]);
    }

    /**
     * Stream the curriculum vitae as a download with a readable file name.
     */
    public function download(): BinaryFileResponse
    {
        $cv = config('profile.cv');
        $path = public_path($cv['path']);

        abort_unless(is_file($path), 404);

        return response()->download($path, $cv['filename'], [
            'Content-Type' => 'application/pdf',
        ]);
    }

    /**
     * Format a byte count into a short human readable string.
     */
    private function humanFileSize(int $bytes): string
    {
        if ($bytes >= 1024 * 1024) {
            return number_format($bytes / (1024 * 1024), 1, ',', '.').' MB';
        }

        return number_format($bytes / 1024, 0, ',', '.').' KB';
    }
}
