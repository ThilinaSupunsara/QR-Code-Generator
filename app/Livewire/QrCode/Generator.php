<?php

namespace App\Livewire\QrCode;

use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\Writer\PngWriter;
use Livewire\Component;

class Generator extends Component
{
    public string $url = '';

    public ?string $qrDataUri = null;

    public ?string $generatedUrl = null;

    protected function rules(): array
    {
        return [
            'url' => ['required', 'url', 'max:2048'],
        ];
    }

    protected function messages(): array
    {
        return [
            'url.required' => 'Please enter a link to generate a QR code.',
            'url.url' => 'Please enter a valid URL (e.g. https://example.com).',
        ];
    }

    public function generate(): void
    {
        $this->url = trim($this->url);

        if ($this->url !== '' && ! preg_match('/^https?:\/\//i', $this->url)) {
            $this->url = 'https://' . $this->url;
        }

        $this->validate();

        $qrCode = new QrCode(
            data: $this->url,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::High,
            size: 600,
            margin: 20,
        );

        $writer = new PngWriter();
        $result = $writer->write($qrCode);

        $this->qrDataUri = $result->getDataUri();
        $this->generatedUrl = $this->url;
    }

    public function downloadPng()
    {
        if (! $this->generatedUrl) {
            return null;
        }

        $qrCode = new QrCode(
            data: $this->generatedUrl,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::High,
            size: 1000,
            margin: 20,
        );

        $writer = new PngWriter();
        $result = $writer->write($qrCode);
        $qrCodeImage = $result->getString();

        $host = parse_url($this->generatedUrl, PHP_URL_HOST) ?: 'qr-code';
        $safeHost = preg_replace('/[^A-Za-z0-9\-_]/', '_', $host);
        $fileName = "QR_{$safeHost}_" . date('Y-m-d_H-i-s') . '.png';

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
        $this->reset(['url', 'qrDataUri', 'generatedUrl']);
        $this->resetValidation();
    }

    public function render()
    {
        return view('livewire.qr-code.generator')
            ->layout('layouts.app');
    }
}
