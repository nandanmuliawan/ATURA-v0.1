<?php

namespace App\Modules\Identity\Infrastructure\Mail;

use Illuminate\Support\Facades\Http;
use Symfony\Component\Mailer\Envelope;
use Symfony\Component\Mailer\Exception\TransportException;
use Symfony\Component\Mailer\SentMessage;
use Symfony\Component\Mailer\Transport\TransportInterface;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email;
use Symfony\Component\Mime\RawMessage;

/**
 * Transport mail Brevo melalui HTTP API v3 (https://developers.brevo.com).
 * Menghindari ketergantungan pada koneksi SMTP langsung sehingga lebih
 * andal untuk development Windows maupun production.
 */
class BrevoTransport implements TransportInterface
{
    public function __construct(
        private readonly string $apiKey,
        private readonly string $endpoint = 'https://api.brevo.com/v3/smtp/email',
    ) {}

    public function send(RawMessage $message, ?Envelope $envelope = null): ?SentMessage
    {
        $envelope ??= Envelope::create($message);
        $email = $this->castMessage($message);

        $payload = [
            'sender' => $this->formatAddress($envelope->getSender()),
            'to' => array_map($this->formatAddress(...), $envelope->getRecipients()),
            'subject' => $email->getSubject(),
        ];

        if ($from = $email->getFrom()[0] ?? null) {
            $payload['sender'] = $this->formatAddress($from);
        }

        foreach (['cc' => $email->getCc(), 'bcc' => $email->getBcc()] as $key => $addresses) {
            if ($addresses !== []) {
                $payload[$key] = array_map($this->formatAddress(...), $addresses);
            }
        }

        if ($replyTo = $email->getReplyTo()[0] ?? null) {
            $payload['replyTo'] = $this->formatAddress($replyTo);
        }

        if ($text = $email->getTextBody()) {
            $payload['textContent'] = $text;
        }

        if ($html = $email->getHtmlBody()) {
            $payload['htmlContent'] = $html;
        }

        $attachments = [];

        foreach ($email->getAttachments() as $attachment) {
            $body = $attachment->getBody();
            $headers = $attachment->getPreparedHeaders();

            $attachments[] = [
                'name' => $headers->getHeaderBody('Content-Disposition')->getParameter('filename') ?? 'file',
                'contentType' => $attachment->getMediaType().'/'.$attachment->getMediaSubtype(),
                'content' => base64_encode($body),
            ];
        }

        if ($attachments !== []) {
            $payload['attachment'] = $attachments;
        }

        $response = Http::withHeaders([
            'api-key' => $this->apiKey,
            'accept' => 'application/json',
        ])
            // Verifikasi SSL eksplisit: Windows tidak punya CA bundle bawaan,
            // jadi pakai jalur CA dari php.ini bila tersedia, atau nonaktifkan di local.
            ->withOptions(['verify' => $this->caBundlePath()])
            ->post($this->endpoint, $payload);

        if ($response->failed()) {
            throw new TransportException(
                sprintf('Gagal mengirim email via Brevo: [%d] %s', $response->status(), $response->body()),
            );
        }

        $messageId = $response->json('messageId', str_replace('@local', '', bin2hex(random_bytes(16))).'@brevo');

        $sent = new SentMessage($message, $envelope);
        $sent->setMessageId($messageId);

        return $sent;
    }

    public function __toString(): string
    {
        return 'brevo+api';
    }

    /**
     * Cari jalur CA bundle dari konfigurasi PHP (curl.cainfo / openssl.cafile).
     */
    private function caBundlePath(): string|bool
    {
        foreach (['curl.cainfo', 'openssl.cafile'] as $iniKey) {
            $path = (string) ini_get($iniKey);

            if ($path !== '' && is_file($path)) {
                return $path;
            }
        }

        // Disable SSL verification on local environment if no CA bundle is found
        if (app()->environment('local')) {
            return false;
        }

        return true;
    }

    private function castMessage(RawMessage $message): Email
    {
        if (! $message instanceof Email) {
            throw new TransportException('Brevo transport hanya mendukung instance Symfony Mime Email.');
        }

        return $message;
    }

    /**
     * @return array{name: string|null, email: string}
     */
    private function formatAddress(Address $address): array
    {
        return [
            'name' => $address->getName() !== '' ? $address->getName() : null,
            'email' => $address->getAddress(),
        ];
    }
}
