<?php

namespace App\Livewire\QrCode;

use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Livewire\Component;

class Generator extends Component
{
    public string $type = 'url';

    // URL
    public string $url = '';

    // Plain Text
    public string $text = '';

    // Wi-Fi
    public string $wifiSsid = '';
    public string $wifiPassword = '';
    public string $wifiEncryption = 'WPA';
    public bool $wifiHidden = false;

    // WhatsApp
    public string $whatsappPhone = '';
    public string $whatsappMessage = '';

    // Phone
    public string $phone = '';

    // SMS
    public string $smsPhone = '';
    public string $smsMessage = '';

    // Email
    public string $emailTo = '';
    public string $emailSubject = '';
    public string $emailBody = '';

    // vCard
    public string $vcardName = '';
    public string $vcardPhone = '';
    public string $vcardEmail = '';
    public string $vcardCompany = '';
    public string $vcardTitle = '';
    public string $vcardWebsite = '';

    // Location
    public string $latitude = '';
    public string $longitude = '';

    // Generated state
    public ?string $qrDataUri = null;
    public ?string $generatedPayload = null;
    public ?string $generatedLabel = null;
    public ?string $generatedType = null;

    public function setType(string $type): void
    {
        $allowed = ['url', 'text', 'wifi', 'whatsapp', 'phone', 'sms', 'email', 'vcard', 'location'];

        if (! in_array($type, $allowed, true)) {
            return;
        }

        $this->type = $type;
        $this->resetValidation();
    }

    protected function rules(): array
    {
        return match ($this->type) {
            'url' => [
                'url' => ['required', 'url', 'max:2048'],
            ],
            'text' => [
                'text' => ['required', 'string', 'max:2000'],
            ],
            'wifi' => [
                'wifiSsid' => ['required', 'string', 'max:100'],
                'wifiEncryption' => ['required', 'in:WPA,WEP,nopass'],
                'wifiPassword' => $this->wifiEncryption === 'nopass'
                    ? ['nullable', 'string', 'max:100']
                    : ['required', 'string', 'max:100'],
            ],
            'whatsapp' => [
                'whatsappPhone' => ['required', 'string', 'min:7', 'max:20'],
                'whatsappMessage' => ['nullable', 'string', 'max:1000'],
            ],
            'phone' => [
                'phone' => ['required', 'string', 'min:5', 'max:25'],
            ],
            'sms' => [
                'smsPhone' => ['required', 'string', 'min:5', 'max:25'],
                'smsMessage' => ['nullable', 'string', 'max:500'],
            ],
            'email' => [
                'emailTo' => ['required', 'email', 'max:255'],
                'emailSubject' => ['nullable', 'string', 'max:200'],
                'emailBody' => ['nullable', 'string', 'max:1000'],
            ],
            'vcard' => [
                'vcardName' => ['required', 'string', 'max:120'],
                'vcardPhone' => ['nullable', 'string', 'max:30'],
                'vcardEmail' => ['nullable', 'email', 'max:255'],
                'vcardCompany' => ['nullable', 'string', 'max:120'],
                'vcardTitle' => ['nullable', 'string', 'max:120'],
                'vcardWebsite' => ['nullable', 'url', 'max:255'],
            ],
            'location' => [
                'latitude' => ['required', 'numeric', 'between:-90,90'],
                'longitude' => ['required', 'numeric', 'between:-180,180'],
            ],
            default => [],
        };
    }

    protected function messages(): array
    {
        return [
            'url.required' => 'Please enter a website link.',
            'url.url' => 'Please enter a valid URL (e.g. https://example.com).',
            'text.required' => 'Please enter some text to encode.',
            'wifiSsid.required' => 'Please enter the Wi-Fi network name (SSID).',
            'wifiPassword.required' => 'Please enter the Wi-Fi password.',
            'whatsappPhone.required' => 'Please enter a WhatsApp phone number with country code.',
            'phone.required' => 'Please enter a phone number.',
            'smsPhone.required' => 'Please enter a recipient phone number.',
            'emailTo.required' => 'Please enter a recipient email address.',
            'emailTo.email' => 'Please enter a valid email address.',
            'vcardName.required' => 'Please enter a contact name.',
            'latitude.required' => 'Please enter latitude (e.g. 6.9271).',
            'longitude.required' => 'Please enter longitude (e.g. 79.8612).',
        ];
    }

    public function generate(): void
    {
        if ($this->type === 'url') {
            $this->url = trim($this->url);
            if ($this->url !== '' && ! preg_match('/^https?:\/\//i', $this->url)) {
                $this->url = 'https://' . $this->url;
            }
        }

        if ($this->type === 'vcard' && trim($this->vcardWebsite) !== '') {
            $this->vcardWebsite = trim($this->vcardWebsite);
            if (! preg_match('/^https?:\/\//i', $this->vcardWebsite)) {
                $this->vcardWebsite = 'https://' . $this->vcardWebsite;
            }
        }

        $this->validate();

        [$payload, $label] = $this->buildPayload();

        $qrCode = new QrCode(
            data: $payload,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::High,
            size: 600,
            margin: 20,
        );

        $writer = new PngWriter();
        $result = $writer->write($qrCode);

        $this->qrDataUri = $result->getDataUri();
        $this->generatedPayload = $payload;
        $this->generatedLabel = $label;
        $this->generatedType = $this->type;
    }

    protected function buildPayload(): array
    {
        return match ($this->type) {
            'url' => [$this->url, $this->url],

            'text' => [trim($this->text), trim($this->text)],

            'wifi' => [
                sprintf(
                    'WIFI:T:%s;S:%s;P:%s;H:%s;;',
                    $this->wifiEncryption,
                    $this->escapeWifi($this->wifiSsid),
                    $this->wifiEncryption === 'nopass' ? '' : $this->escapeWifi($this->wifiPassword),
                    $this->wifiHidden ? 'true' : 'false'
                ),
                'Wi-Fi: ' . $this->wifiSsid . ' (' . $this->wifiEncryption . ')',
            ],

            'whatsapp' => (function () {
                $digits = preg_replace('/[^0-9]/', '', $this->whatsappPhone);
                $link = 'https://wa.me/' . $digits;
                if (trim($this->whatsappMessage) !== '') {
                    $link .= '?text=' . rawurlencode(trim($this->whatsappMessage));
                }

                return [$link, 'WhatsApp: +' . $digits];
            })(),

            'phone' => (function () {
                $clean = preg_replace('/[^0-9+]/', '', $this->phone);

                return ['tel:' . $clean, 'Call: ' . $clean];
            })(),

            'sms' => (function () {
                $clean = preg_replace('/[^0-9+]/', '', $this->smsPhone);
                $payload = 'SMSTO:' . $clean . ':' . trim($this->smsMessage);

                return [$payload, 'SMS: ' . $clean];
            })(),

            'email' => (function () {
                $params = [];
                if (trim($this->emailSubject) !== '') {
                    $params['subject'] = trim($this->emailSubject);
                }
                if (trim($this->emailBody) !== '') {
                    $params['body'] = trim($this->emailBody);
                }
                $query = $params ? '?' . http_build_query($params, '', '&', PHP_QUERY_RFC3986) : '';

                return ['mailto:' . trim($this->emailTo) . $query, 'Email: ' . trim($this->emailTo)];
            })(),

            'vcard' => (function () {
                $lines = [
                    'BEGIN:VCARD',
                    'VERSION:3.0',
                    'FN:' . trim($this->vcardName),
                ];
                if (trim($this->vcardCompany) !== '') {
                    $lines[] = 'ORG:' . trim($this->vcardCompany);
                }
                if (trim($this->vcardTitle) !== '') {
                    $lines[] = 'TITLE:' . trim($this->vcardTitle);
                }
                if (trim($this->vcardPhone) !== '') {
                    $lines[] = 'TEL;TYPE=CELL:' . trim($this->vcardPhone);
                }
                if (trim($this->vcardEmail) !== '') {
                    $lines[] = 'EMAIL:' . trim($this->vcardEmail);
                }
                if (trim($this->vcardWebsite) !== '') {
                    $lines[] = 'URL:' . trim($this->vcardWebsite);
                }
                $lines[] = 'END:VCARD';

                return [implode("\n", $lines), 'vCard: ' . trim($this->vcardName)];
            })(),

            'location' => [
                'geo:' . trim($this->latitude) . ',' . trim($this->longitude),
                'Location: ' . trim($this->latitude) . ', ' . trim($this->longitude),
            ],
        };
    }

    protected function escapeWifi(string $value): string
    {
        return str_replace(['\\', ';', ',', ':'], ['\\\\', '\;', '\,', '\:'], $value);
    }

    public function downloadPng()
    {
        if (! $this->generatedPayload) {
            return null;
        }

        $qrCode = new QrCode(
            data: $this->generatedPayload,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::High,
            size: 1000,
            margin: 20,
        );

        $writer = new PngWriter();
        $result = $writer->write($qrCode);
        $qrCodeImage = $result->getString();

        $typeSlug = $this->generatedType ?: 'qr';
        $fileName = "QR_{$typeSlug}_" . date('Y-m-d_H-i-s') . '.png';

        return response()->streamDownload(
            function () use ($qrCodeImage) {
                echo $qrCodeImage;
            },
            $fileName,
            ['Content-Type' => 'image/png']
        );
    }

    public function clear(): void
    {
        $this->reset([
            'url',
            'text',
            'wifiSsid',
            'wifiPassword',
            'wifiHidden',
            'whatsappPhone',
            'whatsappMessage',
            'phone',
            'smsPhone',
            'smsMessage',
            'emailTo',
            'emailSubject',
            'emailBody',
            'vcardName',
            'vcardPhone',
            'vcardEmail',
            'vcardCompany',
            'vcardTitle',
            'vcardWebsite',
            'latitude',
            'longitude',
            'qrDataUri',
            'generatedPayload',
            'generatedLabel',
            'generatedType',
        ]);
        $this->wifiEncryption = 'WPA';
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.qr-code.generator')
            ->layout('layouts.app');
    }
}
