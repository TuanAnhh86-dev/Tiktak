<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Symfony\Component\Mailer\Exception\TransportException;
use Tests\TestCase;

class GoogleAppsScriptTransportTest extends TestCase
{
    use RefreshDatabase;

    public function test_gas_mailer_sends_email_via_webhook(): void
    {
        config([
            'services.gas.url' => 'https://script.google.com/macros/s/test-deploy-id/exec',
            'services.gas.token' => 'secret-token',
            'mail.from.address' => 'zeplao.shop@gmail.com',
            'mail.from.name' => 'Tixtak',
        ]);

        Http::fake([
            'https://script.google.com/macros/s/test-deploy-id/exec' => Http::response(['ok' => true], 200),
        ]);

        Mail::mailer('gas')->raw('Mã xác minh: 87654321', function ($message): void {
            $message->to('user@example.com')->subject('Mã xác minh đăng ký Tixtak');
        });

        Http::assertSent(function (Request $request): bool {
            $data = $request->data();

            return $request->url() === 'https://script.google.com/macros/s/test-deploy-id/exec'
                && $data['token'] === 'secret-token'
                && $data['to'] === 'user@example.com'
                && $data['subject'] === 'Mã xác minh đăng ký Tixtak'
                && $data['text'] === 'Mã xác minh: 87654321'
                && $data['fromName'] === 'Tixtak';
        });
    }

    public function test_gas_mailer_throws_when_url_is_missing(): void
    {
        config(['services.gas.url' => '']);

        $this->expectException(TransportException::class);

        Mail::mailer('gas')->raw('Test', function ($message): void {
            $message->to('user@example.com')->subject('Test');
        });
    }

    public function test_gas_mailer_throws_when_script_returns_error(): void
    {
        config([
            'services.gas.url' => 'https://script.google.com/macros/s/test-deploy-id/exec',
            'services.gas.token' => 'wrong',
        ]);

        Http::fake([
            'https://script.google.com/macros/s/test-deploy-id/exec' => Http::response(['ok' => false, 'error' => 'Unauthorized'], 200),
        ]);

        $this->expectException(TransportException::class);

        Mail::mailer('gas')->raw('Test', function ($message): void {
            $message->to('user@example.com')->subject('Test');
        });
    }

    public function test_registration_sends_otp_using_gas_mailer(): void
    {
        config([
            'mail.default' => 'gas',
            'services.gas.url' => 'https://script.google.com/macros/s/test-deploy-id/exec',
            'services.gas.token' => '',
            'mail.from.name' => 'Tixtak',
        ]);

        Http::fake([
            'https://script.google.com/macros/s/test-deploy-id/exec' => Http::response(['ok' => true], 200),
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
