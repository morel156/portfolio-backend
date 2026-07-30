<?php

namespace App\Mail\Transport;

use Illuminate\Support\Facades\Http;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\AbstractTransport;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\MessageConverter;

/**
 * Transport d'envoi via l'API HTTPS de Brevo (port 443).
 *
 * Render bloque les connexions SMTP sortantes (ports 25/465/587) sur le
 * plan gratuit : joindre smtp.gmail.com y est impossible (timeout). Ce
 * transport contourne le blocage en passant par l'API REST de Brevo —
 * du simple HTTPS, jamais filtré. Tous les Mailables existants restent
 * inchangés : seul le transport diffère (MAIL_MAILER=brevo).
 */
class BrevoApiTransport extends AbstractTransport
{
    private const API_URL = 'https://api.brevo.com/v3/smtp/email';

    public function __construct(private readonly string $apiKey)
    {
        parent::__construct();
    }

    protected function doSend(SentMessage $message): void
    {
        $email = MessageConverter::toEmail($message->getOriginalMessage());

        $payload = [
            'sender' => self::address($email->getFrom()[0]),
            'to' => array_map(self::address(...), $email->getTo()),
            'subject' => (string) $email->getSubject(),
        ];

        if ($email->getHtmlBody() !== null) {
            $payload['htmlContent'] = (string) $email->getHtmlBody();
        }

        if ($email->getTextBody() !== null) {
            $payload['textContent'] = (string) $email->getTextBody();
        }

        if ($email->getCc() !== []) {
            $payload['cc'] = array_map(self::address(...), $email->getCc());
        }

        if ($email->getBcc() !== []) {
            $payload['bcc'] = array_map(self::address(...), $email->getBcc());
        }

        if ($email->getReplyTo() !== []) {
            $payload['replyTo'] = self::address($email->getReplyTo()[0]);
        }

        foreach ($email->getAttachments() as $part) {
            $payload['attachment'][] = [
                'name' => $part->getFilename() ?: 'piece-jointe.txt',
                'content' => base64_encode($part->getBody()),
            ];
        }

        $response = Http::withHeaders(['api-key' => $this->apiKey])
            ->acceptJson()
            ->timeout(15)
            ->post(self::API_URL, $payload);

        if ($response->failed()) {
            throw new TransportException(
                'Brevo API ' . $response->status() . ' : ' . $response->body()
            );
        }
    }

    public function __toString(): string
    {
        return 'brevo+api';
    }

    /** @return array{email: string, name?: string} */
    private static function address(Address $address): array
    {
        return $address->getName() !== ''
            ? ['email' => $address->getAddress(), 'name' => $address->getName()]
            : ['email' => $address->getAddress()];
    }
}
