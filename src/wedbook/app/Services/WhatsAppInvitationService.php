<?php

namespace App\Services;

use App\Models\Event;
use App\Models\Guest;
use App\Models\InvitationTemplate;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppInvitationService
{
    public function sendBulk(Event $event, iterable $guests, ?InvitationTemplate $template = null): array
    {
        $payload = collect($guests)
            ->filter(fn (Guest $guest) => filled($guest->phone))
            ->map(fn (Guest $guest) => [
                'guest_id' => $guest->id,
                'name' => $guest->name,
                'phone' => $this->normalizePhone($guest->phone),
                'message' => $this->messageFor($event, $guest, $template),
            ])
            ->filter(fn (array $item) => filled($item['phone']))
            ->values();

        if ($payload->isEmpty()) {
            return [
                'success' => false,
                'sent' => [],
                'failed' => [],
                'message' => 'Tidak ada tamu dengan nomor WhatsApp yang valid.',
            ];
        }

        $this->ensureServiceStarted();

        try {
            $response = $this->http()
                ->post($this->serviceUrl('/send-bulk'), [
                    'guests' => $payload->all(),
                ]);
        } catch (ConnectionException) {
            return [
                'success' => false,
                'sent' => [],
                'failed' => $payload->pluck('guest_id')->all(),
                'message' => 'Service WhatsApp sedang dicoba dijalankan otomatis, tapi belum bisa dihubungi. Tunggu terminal WhatsApp terbuka, scan QR jika muncul, lalu klik kirim lagi.',
            ];
        }

        if (!$response->successful()) {
            return [
                'success' => false,
                'sent' => [],
                'failed' => $payload->pluck('guest_id')->all(),
                'message' => $response->json('message') ?? 'Service WhatsApp belum siap. Jika terminal WhatsApp baru terbuka, scan QR dulu lalu klik kirim lagi.',
            ];
        }

        return $response->json();
    }

    private function ensureServiceStarted(): void
    {
        if ($this->isServiceReachable()) {
            return;
        }

        $this->startService();

        for ($attempt = 0; $attempt < 6; $attempt++) {
            usleep(500000);

            if ($this->isServiceReachable()) {
                return;
            }
        }
    }

    private function isServiceReachable(): bool
    {
        try {
            $response = $this->http(timeout: 3)
                ->get($this->serviceUrl('/health'));

            return $response->successful();
        } catch (ConnectionException) {
            return false;
        }
    }

    private function startService(): void
    {
        $servicePath = $this->servicePath();

        if (!$servicePath || !is_dir($servicePath)) {
            Log::warning('WhatsApp service path tidak ditemukan.', [
                'path' => config('services.whatsapp.path'),
            ]);

            return;
        }

        if (PHP_OS_FAMILY === 'Windows') {
            $powerShellCommand = "Set-Location -LiteralPath '" . str_replace("'", "''", $servicePath) . "'; npm start";
            $command = 'cmd /c start "WedBook WhatsApp" powershell -NoExit -Command ' . escapeshellarg($powerShellCommand);

            pclose(popen($command, 'r'));
            return;
        }

        $command = sprintf(
            'cd %s && npm start > /tmp/wedbook-whatsapp-service.log 2>&1 &',
            escapeshellarg($servicePath)
        );

        exec($command);
    }

    private function http(?int $timeout = null)
    {
        return Http::connectTimeout(3)
            ->timeout($timeout ?? config('services.whatsapp.timeout'))
            ->acceptJson();
    }

    private function serviceUrl(string $path = ''): string
    {
        return rtrim(config('services.whatsapp.url'), '/') . $path;
    }

    private function servicePath(): ?string
    {
        $configuredPath = (string) config('services.whatsapp.path');
        $isAbsolutePath = preg_match('/^[A-Za-z]:[\\\\\\/]/', $configuredPath) === 1
            || str_starts_with($configuredPath, '/')
            || str_starts_with($configuredPath, '\\\\');

        return realpath($isAbsolutePath ? $configuredPath : base_path($configuredPath)) ?: null;
    }

    public function messageFor(Event $event, Guest $guest, ?InvitationTemplate $template = null): string
    {
        $routeParams = [$event->slug, $guest->id];

        if ($template) {
            $routeParams['template_id'] = $template->id;
        }

        $link = route('invitation.show', $routeParams);

        return "Halo {$guest->name},\n\n"
            . "Kami mengundang Anda untuk hadir di acara *{$event->title}*.\n\n"
            . "Silakan lihat detail undangan dan konfirmasi kehadiran (RSVP) melalui tautan berikut:\n"
            . "{$link}\n\n"
            . "Terima kasih!";
    }

    public function normalizePhone(?string $phone): ?string
    {
        $number = preg_replace('/[^0-9]/', '', $phone ?? '');

        if ($number === '') {
            return null;
        }

        if (str_starts_with($number, '0')) {
            return '62' . substr($number, 1);
        }

        if (str_starts_with($number, '8')) {
            return '62' . $number;
        }

        return $number;
    }
}
