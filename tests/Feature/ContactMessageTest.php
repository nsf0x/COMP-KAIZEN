<?php

namespace Tests\Feature;

use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactMessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_contact_details_link_to_phone_whatsapp_and_email(): void
    {
        config([
            'company.phone' => '0811-1305-1007',
            'company.whatsapp' => '6281113051007',
            'company.email' => 'kaizenkreasi@gmail.com',
        ]);

        $this->get(route('contact'))
            ->assertOk()
            ->assertSee('href="tel:081113051007"', false)
            ->assertSee('href="https://wa.me/6281113051007"', false)
            ->assertSee('href="mailto:kaizenkreasi@gmail.com"', false);

        $this->get(route('privacy'))
            ->assertOk()
            ->assertSee('href="mailto:kaizenkreasi@gmail.com"', false);
    }

    public function test_contact_form_saves_a_message_without_an_email_address(): void
    {
        Mail::fake();
        config([
            'company.email' => 'kaizenkreasi@gmail.com',
            'company.contact_email' => 'kaizenkreasi@gmail.com',
            'services.google_analytics.measurement_id' => 'G-TEST123456',
            'services.google_ads.id' => 'AW-TEST123456',
            'services.google_ads.labels.form' => 'form-test-label',
        ]);

        $response = $this->post(route('contact.store'), [
            'name' => 'Nama Pengirim',
            'phone' => '081234567890',
            'subject' => 'Pertanyaan acara',
            'message' => 'Saya ingin bertanya tentang layanan.',
            'event_date' => '2027-01-20',
            'event_location' => 'Bekasi',
        ]);

        $response->assertRedirect(route('terima-kasih'));
        $response->assertSessionHas('form_submitted', true);
        $this->assertDatabaseHas('contact_messages', [
            'name' => 'Nama Pengirim',
            'email' => null,
            'phone' => '081234567890',
            'subject' => 'Pertanyaan acara',
            'event_location' => 'Bekasi',
            'is_read' => false,
        ]);

        $this->assertSame(
            '2027-01-20',
            ContactMessage::query()->firstOrFail()->event_date->format('Y-m-d'),
        );
        $this->assertSame(
            'Saya ingin bertanya tentang layanan.',
            ContactMessage::query()->firstOrFail()->message,
        );
        Mail::assertSent(ContactMessageReceived::class, fn (ContactMessageReceived $mail) => $mail->hasTo('kaizenkreasi@gmail.com'));

        $this->get(route('terima-kasih'))
            ->assertOk()
            ->assertSee('<meta name="robots" content="noindex, nofollow">', false)
            ->assertSee("window.gtag('event', 'conversion'", false)
            ->assertSee('send_to: "AW-TEST123456\\/form-test-label"', false)
            ->assertSee('Chat WhatsApp')
            ->assertSee('href="https://wa.me/6281113051007"', false);

        $this->get(route('terima-kasih'))->assertRedirect(route('contact'));
    }

    public function test_contact_form_rejects_invalid_indonesian_phone_numbers_and_preserves_input(): void
    {
        Mail::fake();

        $this->from(route('contact'))
            ->post(route('contact.store'), [
                'name' => 'Nama Pengirim',
                'phone' => '123456',
                'email' => 'not-an-email',
                'subject' => 'Pertanyaan',
                'message' => 'Isi pesan.',
            ])
            ->assertRedirect(route('contact'))
            ->assertSessionHasErrors(['phone', 'email'])
            ->assertSessionHas('_old_input.phone', '123456');

        $this->assertDatabaseCount('contact_messages', 0);
        Mail::assertNothingSent();
    }

    public function test_direct_thank_you_access_redirects_to_contact(): void
    {
        $this->get(route('terima-kasih'))->assertRedirect(route('contact'));
    }
}
