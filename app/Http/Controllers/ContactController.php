<?php

namespace App\Http\Controllers;

use App\Mail\ContactMessage;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;
use Throwable;

class ContactController extends Controller
{
    /**
     * Send a contact form submission to the portfolio owner's inbox.
     *
     * Responds with JSON for the JavaScript-enhanced form and redirects
     * back to the contact section when JavaScript is unavailable.
     */
    public function __invoke(Request $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'min:2', 'max:100'],
            'email' => ['required', 'string', 'email', 'max:150'],
            'subject' => ['nullable', 'string', 'max:150'],
            'message' => ['required', 'string', 'min:10', 'max:5000'],
        ], [
            'name.required' => 'Nama wajib diisi.',
            'name.min' => 'Nama minimal 2 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email belum benar.',
            'message.required' => 'Pesan wajib diisi.',
            'message.min' => 'Pesan minimal 10 karakter.',
            'message.max' => 'Pesan maksimal 5.000 karakter.',
        ]);

        $subjectLine = filled($validated['subject'] ?? null)
            ? $validated['subject']
            : 'Pesan tanpa subjek';

        try {
            Mail::to(config('mail.contact_address'))
                ->send(new ContactMessage(
                    senderName: $validated['name'],
                    senderEmail: $validated['email'],
                    subjectLine: $subjectLine,
                    bodyText: $validated['message'],
                ));
        } catch (Throwable $exception) {
            Log::error('Contact form delivery failed.', [
                'sender' => $validated['email'],
                'error' => $exception->getMessage(),
            ]);

            if ($request->expectsJson()) {
                return response()->json([
                    'ok' => false,
                    'message' => 'Pesan gagal dikirim. Silakan coba lagi atau hubungi lewat WhatsApp.',
                ], 500);
            }

            throw ValidationException::withMessages([
                'message' => 'Pesan gagal dikirim. Silakan coba lagi atau hubungi lewat WhatsApp.',
            ]);
        }

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Terima kasih, '.$validated['name'].'. Pesanmu sudah terkirim ke email Aulia.',
            ]);
        }

        return redirect()
            ->to(route('home').'#kontak')
            ->with('contact_sent', 'Terima kasih, '.$validated['name'].'. Pesanmu sudah terkirim.');
    }
}
