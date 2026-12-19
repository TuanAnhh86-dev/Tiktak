<?php

namespace App\Mail;

use Illuminate\Support\Facades\Http;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\MessageConverter;

class GoogleAppsScriptTransport extends AbstractTransport
{
    public function __construct(
        private readonly string $webhookUrl,
        private readonly string $token = '',
    ) {
        parent::__construct();
    }

    protected function doSend(SentMessage $message): void
    {
        if ($this->webhookUrl === '') {
            throw new TransportException('Google Apps Script URL (GAS_MAIL_URL) is not configured.');
        }

        $email = MessageConverter::toEmail($message->getOriginalMessage());
        $from = $email->getFrom()[0] ?? $message->getEnvelope()->getSender();
        $recipients = array_map(
            fn (Address $address): string => $address->getAddress(),
            $email->getTo()
        );

        $payload = array_filter([
            'token' => $this->token !== '' ? $this->token : null,
            'to' => implode(',', $recipients),
            'subject' => $email->getSubject(),
            'text' => $email->getTextBody(),
            'html' => $email->getHtmlBody(),
            'fromName' => $from->getName() !== '' ? $from->getName() : null,
        ], fn (mixed $value): bool => $value !== null && $value !== '');

        $response = Http::asJson()
            ->acceptJson()
            ->timeout(15)
            ->post($this->webhookUrl, $payload);

        if (! $response->successful()) {
            throw new TransportException(
                sprintf('Google Apps Script error (%d): %s', $response->status(), $response->body())
            );
        }

        $json = $response->json();
        if (is_array($json) && ($json['ok'] ?? true) === false) {
            throw new TransportException(
                'Google Apps Script error: '.($json['error'] ?? 'Unknown error')
            );
        }
    }

    public function __toString(): string
    {
        return 'gas';
    }
}
