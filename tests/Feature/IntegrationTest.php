<?php

namespace Tests\Feature;

use App\Mail\RequestConfirmation;
use App\Mail\RequestReceived;
use App\Models\Category;
use App\Models\Service;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Tests\TestCase;

class IntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_brevo_delivers_owner_and_customer_messages_over_https(): void
    {
        config([
            'mail.default' => 'brevo',
            'mail.brevo_api_key' => 'test-key',
            'mail.from.address' => 'sender@example.com',
            'mail.notification_address' => 'owner@example.com',
        ]);
        Http::fake(['api.brevo.com/*' => Http::response(['messageId' => 'test'], 201)]);

        $this->post('/enquiries/contact', [
            'name' => 'Example',
            'mobile' => '9000000000',
            'email' => 'customer@example.com',
            'message' => 'Private question',
        ])->assertRedirect();

        Http::assertSentCount(2);
        foreach (['owner@example.com', 'customer@example.com'] as $recipient) {
            Http::assertSent(fn ($request) => $request->url() === 'https://api.brevo.com/v3/smtp/email'
                && $request->hasHeader('api-key', 'test-key')
                && $request['to'][0]['email'] === $recipient
                && str_contains($request['htmlContent'], 'ENQ-1')
                && ! str_contains($request['textContent'], 'Private question'));
        }
    }

    public function test_owner_gets_notification_without_personal_details(): void
    {
        Mail::fake();
        Setting::create(['notification_email' => 'test@example.invalid']);
        $this->post('/enquiries/contact', ['name' => 'Example', 'mobile' => '9000000000', 'message' => 'Private question'])->assertRedirect();
        Mail::assertSent(RequestReceived::class, function ($mail) {
            return $mail->hasTo('test@example.invalid') && $mail->kind === 'contact enquiry' && ! str_contains($mail->render(), 'Private question');
        });
    }

    public function test_customer_confirmation_requires_an_email(): void
    {
        Mail::fake();
        $request = ['name' => 'Example', 'mobile' => '9000000000', 'message' => 'Test'];
        $this->post('/enquiries/contact', $request)->assertRedirect();
        Mail::assertNotSent(RequestConfirmation::class);

        $this->post('/enquiries/contact', $request + ['email' => 'customer@example.com'])->assertRedirect();
        Mail::assertSent(RequestConfirmation::class, fn ($mail) => $mail->hasTo('customer@example.com') && $mail->reference === 'ENQ-2');
        $confirmation = new RequestConfirmation('enquiry', 'ENQ-2');
        $confirmation->assertSeeInHtml('Thank you for contacting us')->assertSeeInHtml('ENQ-2');
        $confirmation->assertSeeInText('ENQ-2');
        $admin = new RequestReceived('contact enquiry', 'ENQ-2');
        $admin->assertSeeInHtml('Open the admin panel')->assertSeeInText('ENQ-2');
    }

    public function test_failed_mail_does_not_lose_booking(): void
    {
        $this->seed();
        Mail::shouldReceive('mailer')->once()->andThrow(new \RuntimeException('Offline'));
        $this->post('/book/'.Service::firstOrFail()->id, ['token' => (string) Str::uuid(), 'name' => 'Test', 'mobile' => '9000000000', 'address' => 'Demo', 'pin' => '700001', 'date' => today()->addDay()->toDateString(), 'slot' => '9 am – 12 pm'])->assertRedirect('/confirmation');
        $this->assertDatabaseCount('bookings', 1);
    }

    public function test_public_sitemap_and_metadata(): void
    {
        $this->seed();
        Category::whereSlug('tv')->update(['active' => false]);
        $this->get('/sitemap.xml')->assertOk()->assertSee('/services/ac')->assertDontSee('/services/tv')->assertDontSee('/confirmation');
        $this->get('/services/ac')->assertSee('rel="canonical"', false)->assertSee('og:title')->assertSee('application/ld+json');
    }
}
