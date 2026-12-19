<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\TestCase;

class BrevoTransportTest extends TestCase
{
    use RefreshDatabase;

    public function test_brevo_mailer_sends_email_via_http_api(): void
    {
        config([
            'services.brevo.key' => 'xkeysib-test-key',
            'mail.from.address' => 'zeplao.shop@gmail.com',
            'mail.from.name' => 'Tixtak',
        ]);

        Http::fake([
            'https://api.brevo.com/v3/smtp/email' => Http::response(['messageId' => '<msg-1@brevo.com>'], 201),
        ]);

        Mail::mailer('brevo')->raw('Mã xác minh: 12345678', function ($message): void {
            $message->to('user@example.com')->subject('Mã xác minh đăng ký Tixtak');
        });

        Http::assertSent(function (Request $request): bool {
            $data = $request->data();

            return $request->url() === 'https://api.brevo.com/v3/smtp/email'
                && $request->hasHeader('api-key', 'xkeysib-test-key')
                && $data['sender'] === ['email' => 'zeplao.shop@gmail.com', 'name' => 'Tixtak']
                && $data['to'] === [['email' => 'user@example.com']]
                && $data['subject'] === 'Mã xác minh đăng ký Tixtak'
                && $data['textContent'] === 'Mã xác minh: 12345678';
        });
    }

    public function test_brevo_mailer_throws_when_api_key_is_missing(): void
    {
        config(['services.brevo.key' => '']);

        $this->expectException(TransportException::class);

        Mail::mailer('brevo')->raw('Test', function ($message): void {
            $message->to('user@example.com')->subject('Test');
        });
    }

    public function test_registration_sends_otp_using_brevo_mailer(): void
    {
        config([
            'mail.default' => 'brevo',
            'services.brevo.key' => 'xkeysib-test-key',
            'mail.from.address' => 'zeplao.shop@gmail.com',
            'mail.from.name' => 'Tixtak',
        ]);

        Http::fake([
            'https://api.brevo.com/v3/smtp/email' => Http::response(['messageId' => '<msg-2@brevo.com>'], 201),
        ]);

        $response = $this->post(route('register.send-code'), [
            'name' => 'Tuan Anh',
            'email' => 'vuongcongtuan2008@gmail.com',
        ]);

        $response->assertRedirect(route('register'));
        $response->assertSessionHas('status');
        Http::assertSentCount(1);
    }
}
