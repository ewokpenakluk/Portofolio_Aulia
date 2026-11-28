<?php

namespace Tests\Feature;

use App\Mail\ContactMessage;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactMessageTest extends TestCase
{
    /**
     * Test that a valid submission is emailed to the portfolio owner.
     */
    public function test_contact_form_sends_email_to_the_owner(): void
    {
        Mail::fake();

        $response = $this->postJson(route('contact.send'), [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'subject' => 'Peluang PKRS',
            'message' => 'Halo Aulia, kami ingin mengajak kerja sama di bidang PKRS.',
        ]);

        $response->assertOk();
        $response->assertJson(['ok' => true]);

        Mail::assertSent(ContactMessage::class, function (ContactMessage $mail): bool {
            return $mail->hasTo(config('mail.contact_address'))
                && $mail->senderName === 'Budi Santoso'
                && $mail->senderEmail === 'budi@example.com'
                && $mail->subjectLine === 'Peluang PKRS';
        });
    }

    /**
     * Test that the reply-to address points at the person who wrote in.
     */
    public function test_contact_email_replies_to_the_sender(): void
    {
        Mail::fake();

        $this->postJson(route('contact.send'), [
            'name' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'subject' => '',
            'message' => 'Saya ingin bertanya mengenai media edukasi kesehatan.',
        ])->assertOk();

        Mail::assertSent(ContactMessage::class, function (ContactMessage $mail): bool {
            $envelope = $mail->envelope();

            return $mail->subjectLine === 'Pesan tanpa subjek'
                && $envelope->replyTo[0]->address === 'siti@example.com';
        });
    }

    /**
     * Test that invalid submissions are rejected without sending mail.
     */
    public function test_contact_form_rejects_invalid_input(): void
    {
        Mail::fake();

        $response = $this->postJson(route('contact.send'), [
            'name' => '',
            'email' => 'bukan-email',
            'message' => 'pendek',
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['name', 'email', 'message']);

        Mail::assertNothingSent();
    }

    /**
     * Test that the contact form posts to the email endpoint.
     */
    public function test_home_page_exposes_the_contact_endpoint(): void
    {
        $response = $this->get(route('home'));

        $response->assertOk();
        $response->assertSee('action="'.route('contact.send').'"', false);
        $response->assertSee('name="_token"', false);
    }
}
