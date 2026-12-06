<?php

namespace App\Livewire\QrCode;

use App\Services\StyledQrRenderer;
use Endroid\QrCode\Color\Color;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\Label\Font\OpenSans;
use Endroid\QrCode\Label\Label;
use Endroid\QrCode\Label\LabelAlignment;
use Endroid\QrCode\Logo\Logo;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\EpsWriter;
use Endroid\QrCode\Writer\PngWriter;
use Endroid\QrCode\Writer\SvgWriter;
use Endroid\QrCode\Writer\WebPWriter;
use Illuminate\Support\Facades\File;
use Livewire\Attributes\Renderless;
use Livewire\Component;
use Livewire\WithFileUploads;

class Generator extends Component
{
    use WithFileUploads;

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

    // Design & Customization Options
    public string $foregroundColor = '#0F172A';
    public string $backgroundColor = '#FFFFFF';
    public bool $transparentBackground = false;
    public int $qrOpacity = 100;

    public string $patternStyle = 'square';
    public string $cornerSquareStyle = 'square';
    public string $cornerDotStyle = 'square';
    public bool $useCustomCornerColors = false;
    public string $cornerSquareColor = '#4338CA';
    public string $cornerDotColor = '#0EA5E9';

    // Predefined Frame Options
    public string $frameStyle = 'none';
    public string $frameText = 'SCAN ME';
    public string $frameColor = '#0F172A';
    public string $frameTextColor = '#FFFFFF';

    // Background Canvas & Image Overlay Options
    public string $bgMode = 'none'; // none | canvas | image
    public int $canvasWidth = 1080;
    public int $canvasHeight = 1080;
    public string $canvasFillType = 'gradient'; // solid | gradient
    public string $canvasColor1 = '#0F172A';
    public string $canvasColor2 = '#312E81';
    public $bgImageFile = null;
    public int $bgQrScale = 45;
    public string $bgQrPosition = 'center';
    public bool $bgQrCardBackdrop = true;

    // Interactive Free-Transform State (Photoshop/Canva canvas controls)
    public float $qrPosX = 50.0;        // % of canvas width (0-100)
    public float $qrPosY = 50.0;        // % of canvas height (0-100)
    public float $qrRotation = 0.0;     // degrees (-180 to 180)
    public float $bgImgScale = 100.0;   // % zoom of background image (50-300)
    public float $bgImgOffsetX = 0.0;   // % pan X (-100 to 100)
    public float $bgImgOffsetY = 0.0;   // % pan Y (-100 to 100)
    public int $bgImgOpacity = 100;     // % opacity of background image (10-100)
    public int $bgImgOverlay = 0;       // % dark overlay tint (0-80)
    public int $bgImgBlur = 0;          // blur strength (0-12)
    public string $bgImgBaseColor = '#FFFFFF';
    public bool $bgImgTransparentBase = false;

    public $logoFile = null;
    public int $logoSizePercent = 24;
    public bool $logoWhitePadding = true;

    public string $labelText = '';
    public int $labelFontSize = 20;
    public string $labelColor = '#0F172A';
    public string $labelAlignment = 'center';

    public int $size = 1000;
    public int $margin = 20;
    public string $errorCorrection = 'high';
    public string $roundBlockSizeMode = 'margin';

    // Generated state
    public ?string $qrDataUri = null;
    public ?string $qrLayerDataUri = null;
    public int $bgImageNaturalW = 1080;
    public int $bgImageNaturalH = 1080;
    public ?string $generatedPayload = null;
    public ?string $generatedLabel = null;
    public ?string $generatedType = null;

    public function setType(string $type): void
    {
        if (! array_key_exists($type, $this->contentTypes())) {
            return;
        }

        $this->type = $type;
        $this->resetValidation();
    }

    protected function contentTypes(): array
    {
        return [
            'url' => ['label' => 'URL', 'icon' => 'M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1'],
            'text' => ['label' => 'Text', 'icon' => 'M4 6h16M4 12h16M4 18h10'],
            'wifi' => ['label' => 'Wi-Fi', 'icon' => 'M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.141 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0'],
            'whatsapp' => ['label' => 'WhatsApp', 'icon' => 'M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z'],
            'phone' => ['label' => 'Phone', 'icon' => 'M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z'],
            'sms' => ['label' => 'SMS', 'icon' => 'M7 8h10M7 12h6m-2 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z'],
            'email' => ['label' => 'Email', 'icon' => 'M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z'],
            'vcard' => ['label' => 'vCard', 'icon' => 'M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-5 8a2 2 0 100-4 2 2 0 000 4zm0 0c1.306 0 2.417.835 2.83 2M9 14a3.001 3.001 0 00-2.83 2M15 11h3m-3 4h2'],
            'location' => ['label' => 'Location', 'icon' => 'M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z M15 11a3 3 0 11-6 0 3 3 0 016 0z'],
        ];
    }

    protected function colorPresets(): array
    {
        return [
            ['name' => 'Classic', 'fg' => '#000000', 'bg' => '#FFFFFF'],
            ['name' => 'Slate', 'fg' => '#0F172A', 'bg' => '#FFFFFF'],
            ['name' => 'Indigo', 'fg' => '#4338CA', 'bg' => '#FFFFFF'],
            ['name' => 'Ocean', 'fg' => '#0369A1', 'bg' => '#F0F9FF'],
            ['name' => 'Emerald', 'fg' => '#047857', 'bg' => '#FFFFFF'],
            ['name' => 'Crimson', 'fg' => '#BE123C', 'bg' => '#FFFFFF'],
            ['name' => 'Midnight', 'fg' => '#FFFFFF', 'bg' => '#0F172A'],
        ];
    }

    protected function exportFormats(): array
    {
        return [
            'svg' => ['label' => 'SVG', 'hint' => 'Vector'],
            'webp' => ['label' => 'WebP', 'hint' => 'Web'],
            'pdf' => ['label' => 'PDF', 'hint' => 'Print A4'],
            'eps' => ['label' => 'EPS', 'hint' => 'Print Vector'],
        ];
    }

    protected function patternStyles(): array
    {
        return [
            'square' => 'Square',
            'rounded' => 'Rounded',
            'dots' => 'Dots',
            'diamond' => 'Diamond',
            'classy' => 'Classy',
        ];
    }

    protected function cornerSquareStyles(): array
    {
        return [
            'square' => 'Square',
            'rounded' => 'Rounded',
            'circle' => 'Circle',
            'leaf' => 'Leaf',
        ];
    }

    protected function cornerDotStyles(): array
    {
        return [
            'square' => 'Square',
            'rounded' => 'Rounded',
            'dot' => 'Dot',
            'diamond' => 'Diamond',
        ];
    }

    protected function frameStyles(): array
    {
        return [
            'none' => 'No Frame',
            'bottom_banner' => 'Bottom Bar',
            'top_banner' => 'Top Bar',
            'badge' => 'Pill Badge',
            'polaroid' => 'Card',
            'bracket' => 'Scanner',
            'tooltip_top' => 'Tooltip Top',
            'tooltip_bottom' => 'Tooltip Bot',
            'ribbon' => 'Ribbon',
            'ticket' => 'Ticket',
            'phone' => 'Phone',
            'luxury' => 'Luxury',
            'dashed' => 'Sticker',
            'bag' => 'Shop Bag',
            'menu_card' => 'Menu Card',
            'side_bar' => 'Side Banner',
        ];
    }

    protected function bgPositions(): array
    {
        return [
            'center' => 'Center',
            'top-left' => 'Top Left',
            'top-right' => 'Top Right',
            'bottom-left' => 'Bottom Left',
            'bottom-center' => 'Bottom Center',
            'bottom-right' => 'Bottom Right',
        ];
    }

    protected function canvasPresets(): array
    {
        return [
            ['name' => 'Square Post', 'w' => 1080, 'h' => 1080],
            ['name' => 'Story / Reel', 'w' => 1080, 'h' => 1920],
            ['name' => 'Business Card', 'w' => 1050, 'h' => 600],
            ['name' => 'A4 Poster', 'w' => 1240, 'h' => 1754],
            ['name' => 'Banner 16:9', 'w' => 1600, 'h' => 900],
        ];
    }

    public function applyCanvasPreset(int $w, int $h): void
    {
        $this->bgMode = 'canvas';
        $this->canvasWidth = $w;
        $this->canvasHeight = $h;
        $this->refreshPreviewIfGenerated();
    }

    #[Renderless]
    public function syncTransform(
        float $qrPosX,
        float $qrPosY,
        int $bgQrScale,
        float $qrRotation,
        float $bgImgScale,
        float $bgImgOffsetX,
        float $bgImgOffsetY
    ): void {
        $this->qrPosX = round(max(5, min(95, $qrPosX)), 2);
        $this->qrPosY = round(max(5, min(95, $qrPosY)), 2);
        $this->bgQrScale = max(15, min(95, $bgQrScale));
        $this->qrRotation = round(max(-180, min(180, $qrRotation)), 1);
        $this->bgImgScale = round(max(50, min(300, $bgImgScale)), 1);
        $this->bgImgOffsetX = round(max(-100, min(100, $bgImgOffsetX)), 2);
        $this->bgImgOffsetY = round(max(-100, min(100, $bgImgOffsetY)), 2);
        $this->bgQrPosition = 'custom';
    }

    public function resetTransform(): void
    {
        $this->qrPosX = 50.0;
        $this->qrPosY = 50.0;
        $this->bgQrScale = 45;
        $this->qrRotation = 0.0;
        $this->bgImgScale = 100.0;
        $this->bgImgOffsetX = 0.0;
        $this->bgImgOffsetY = 0.0;
        $this->bgImgOpacity = 100;
        $this->bgImgOverlay = 0;
        $this->bgImgBlur = 0;
        $this->bgImgBaseColor = '#FFFFFF';
        $this->bgImgTransparentBase = false;
        $this->bgQrPosition = 'center';
        $this->dispatch('transform-updated', qrPosX: 50.0, qrPosY: 50.0, bgQrScale: 45, qrRotation: 0.0, bgImgScale: 100.0, bgImgOffsetX: 0.0, bgImgOffsetY: 0.0);
        $this->refreshPreviewIfGenerated();
    }

    public function applyColorPreset(string $fg, string $bg = '#FFFFFF'): void
    {
        $this->foregroundColor = $fg;
        $this->backgroundColor = $bg;
        $this->refreshPreviewIfGenerated();
    }

    public function removeLogo(): void
    {
        $this->logoFile = null;
        $this->resetValidation('logoFile');
        $this->refreshPreviewIfGenerated();
    }

    public function removeBgImage(): void
    {
        $this->bgImageFile = null;
        if ($this->bgMode === 'image') {
            $this->bgMode = 'none';
        }
        $this->resetValidation('bgImageFile');
        $this->refreshPreviewIfGenerated();
    }

    public function resetDesign(): void
    {
        $this->foregroundColor = '#0F172A';
        $this->backgroundColor = '#FFFFFF';
        $this->transparentBackground = false;
        $this->qrOpacity = 100;
        $this->patternStyle = 'square';
        $this->cornerSquareStyle = 'square';
        $this->cornerDotStyle = 'square';
        $this->useCustomCornerColors = false;
        $this->cornerSquareColor = '#4338CA';
        $this->cornerDotColor = '#0EA5E9';
        $this->frameStyle = 'none';
        $this->frameText = 'SCAN ME';
        $this->frameColor = '#0F172A';
        $this->frameTextColor = '#FFFFFF';
        $this->bgMode = 'none';
        $this->canvasWidth = 1080;
        $this->canvasHeight = 1080;
        $this->canvasFillType = 'gradient';
        $this->canvasColor1 = '#0F172A';
        $this->canvasColor2 = '#312E81';
        $this->bgImageFile = null;
        $this->bgQrScale = 45;
        $this->bgQrPosition = 'center';
        $this->bgQrCardBackdrop = true;
        $this->qrPosX = 50.0;
        $this->qrPosY = 50.0;
        $this->qrRotation = 0.0;
        $this->bgImgScale = 100.0;
        $this->bgImgOffsetX = 0.0;
        $this->bgImgOffsetY = 0.0;
        $this->bgImgOpacity = 100;
        $this->bgImgOverlay = 0;
        $this->bgImgBlur = 0;
        $this->bgImgBaseColor = '#FFFFFF';
        $this->bgImgTransparentBase = false;
        $this->logoFile = null;
        $this->logoSizePercent = 24;
        $this->logoWhitePadding = true;
        $this->labelText = '';
        $this->labelFontSize = 20;
        $this->labelColor = '#0F172A';
        $this->labelAlignment = 'center';
        $this->size = 1000;
        $this->margin = 20;
        $this->errorCorrection = 'high';
        $this->roundBlockSizeMode = 'margin';
        $this->resetValidation(['logoFile', 'bgImageFile', 'foregroundColor', 'backgroundColor', 'labelColor']);
        $this->refreshPreviewIfGenerated();
    }

    public function updated(string $property): void
    {
        $designProps = [
            'foregroundColor',
            'backgroundColor',
            'transparentBackground',
            'qrOpacity',
            'patternStyle',
            'cornerSquareStyle',
            'cornerDotStyle',
            'useCustomCornerColors',
            'cornerSquareColor',
            'cornerDotColor',
            'frameStyle',
            'frameText',
            'frameColor',
            'frameTextColor',
            'bgMode',
            'canvasWidth',
            'canvasHeight',
            'canvasFillType',
            'canvasColor1',
            'canvasColor2',
            'bgImageFile',
            'bgQrScale',
            'bgQrPosition',
            'bgQrCardBackdrop',
            'bgImgOpacity',
            'bgImgOverlay',
            'bgImgBlur',
            'bgImgBaseColor',
            'bgImgTransparentBase',
            'logoFile',
            'logoSizePercent',
            'logoWhitePadding',
            'labelText',
            'labelFontSize',
            'labelColor',
            'labelAlignment',
            'size',
            'margin',
            'errorCorrection',
            'roundBlockSizeMode',
        ];

        if ($property === 'logoFile' && $this->logoFile) {
            $this->validateOnly('logoFile', [
                'logoFile' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            ]);
            // Automatically bump error correction to High when a logo is uploaded for best scannability
            $this->errorCorrection = 'high';
        }

        if ($property === 'bgQrPosition') {
            [$this->qrPosX, $this->qrPosY] = match ($this->bgQrPosition) {
                'top-left' => [22.0, 22.0],
                'top-right' => [78.0, 22.0],
                'bottom-left' => [22.0, 78.0],
                'bottom-center' => [50.0, 78.0],
                'bottom-right' => [78.0, 78.0],
                default => [50.0, 50.0],
            };
            $this->dispatch('transform-updated', qrPosX: $this->qrPosX, qrPosY: $this->qrPosY);
        }

        if ($property === 'bgQrScale') {
            $this->dispatch('transform-updated', bgQrScale: $this->bgQrScale);
        }

        if ($property === 'bgImageFile' && $this->bgImageFile) {
            $this->validateOnly('bgImageFile', [
                'bgImageFile' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:4096'],
            ]);
            if (method_exists($this->bgImageFile, 'getRealPath')) {
                $info = @getimagesize($this->bgImageFile->getRealPath());
                if ($info && $info[0] > 0 && $info[1] > 0) {
                    $this->bgImageNaturalW = (int) $info[0];
                    $this->bgImageNaturalH = (int) $info[1];
                }
            }
            $this->bgImgScale = 100.0;
            $this->bgImgOffsetX = 0.0;
            $this->bgImgOffsetY = 0.0;
            if ($this->bgMode === 'canvas') {
                $this->canvasFillType = 'image';
            } else {
                $this->bgMode = 'image';
            }
        }

        if (in_array($property, $designProps, true)) {
            $this->refreshPreviewIfGenerated();
        }
    }

    protected function rules(): array
    {
        $contentRules = match ($this->type) {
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

        $designRules = [
            'patternStyle' => ['in:square,rounded,dots,diamond,classy'],
            'cornerSquareStyle' => ['in:square,rounded,circle,leaf'],
            'cornerDotStyle' => ['in:square,rounded,dot,diamond'],
            'frameStyle' => ['in:' . implode(',', array_keys($this->frameStyles()))],
            'frameText' => ['nullable', 'string', 'max:30'],
            'bgMode' => ['in:none,canvas,image'],
            'canvasWidth' => ['integer', 'min:300', 'max:2500'],
            'canvasHeight' => ['integer', 'min:300', 'max:2500'],
            'canvasFillType' => ['in:solid,gradient,image'],
            'bgImageFile' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:4096'],
            'bgQrScale' => ['integer', 'min:15', 'max:95'],
            'bgImgOpacity' => ['integer', 'min:10', 'max:100'],
            'bgImgOverlay' => ['integer', 'min:0', 'max:80'],
            'bgImgBlur' => ['integer', 'min:0', 'max:12'],
            'qrOpacity' => ['integer', 'min:20', 'max:100'],
            'bgQrPosition' => ['in:center,top-left,top-right,bottom-left,bottom-center,bottom-right,custom'],
            'logoFile' => ['nullable', 'image', 'mimes:png,jpg,jpeg,webp', 'max:2048'],
            'logoSizePercent' => ['integer', 'min:10', 'max:50'],
            'labelText' => ['nullable', 'string', 'max:60'],
            'labelFontSize' => ['integer', 'min:10', 'max:48'],
            'labelAlignment' => ['in:left,center,right'],
            'size' => ['integer', 'in:300,600,1000,1500,2000'],
            'margin' => ['integer', 'min:0', 'max:80'],
            'errorCorrection' => ['in:low,medium,quartile,high'],
            'roundBlockSizeMode' => ['in:margin,enlarge,shrink,none'],
        ];

        return array_merge($contentRules, $designRules);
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
            'logoFile.image' => 'Logo must be a valid image (PNG, JPG, or WEBP).',
            'logoFile.max' => 'Logo image must be smaller than 2MB.',
            'bgImageFile.image' => 'Background must be a valid image (PNG, JPG, or WEBP).',
            'bgImageFile.max' => 'Background image must be smaller than 4MB.',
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

        $this->generatedPayload = $payload;
        $this->generatedLabel = $label;
        $this->generatedType = $this->type;

        $this->updatePreviewImages($payload);
        $this->dispatch('qr-generated', message: 'QR Code rendered on canvas');
    }

    protected function refreshPreviewIfGenerated(): void
    {
        if (! $this->generatedPayload) {
            return;
        }

        try {
            $this->updatePreviewImages($this->generatedPayload);
        } catch (\Throwable $e) {
            // Keep existing preview if transient invalid hex while typing
        }
    }

    protected function updatePreviewImages(string $payload): void
    {
        $isInteractive = $this->bgMode === 'canvas' || ($this->bgMode === 'image' && $this->bgImageFile !== null);

        if ($isInteractive) {
            // Interactive stage only needs the crisp QR layer — avoids double rendering & cuts payload in half!
            $this->qrLayerDataUri = $this->renderQrOutput($payload, 520, true, 'png', true);
            $this->qrDataUri = $this->qrLayerDataUri;
        } else {
            $this->qrDataUri = $this->renderQrOutput($payload, 600, true, 'png', false);
            $this->qrLayerDataUri = $this->qrDataUri;
        }
    }

    protected function renderQrOutput(string $payload, int $renderSize, bool $asDataUri = false, string $format = 'png', bool $qrLayerOnly = false): string
    {
        $scale = $renderSize / 600;
        $scaledMargin = (int) round($this->margin * $scale);

        $useTransparent = $this->transparentBackground && ! in_array($format, ['eps', 'pdf'], true);
        $fgAlpha = (! in_array($format, ['eps', 'pdf'], true) && $this->qrOpacity < 100)
            ? (int) round((100 - max(20, min(100, $this->qrOpacity))) * 1.27)
            : 0;
        $fgColor = $this->hexToColor($this->foregroundColor, $fgAlpha);
        $bgColor = $useTransparent
            ? new Color(255, 255, 255, 127)
            : $this->hexToColor($this->backgroundColor, 0);

        $qrCode = new QrCode(
            data: $payload,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: $this->resolveErrorCorrectionLevel(),
            size: $renderSize,
            margin: $scaledMargin,
            roundBlockSizeMode: $this->resolveRoundBlockSizeMode(),
            foregroundColor: $fgColor,
            backgroundColor: $bgColor,
        );

        $bgImageRealPath = null;
        if ($this->bgImageFile && method_exists($this->bgImageFile, 'getRealPath')) {
            $candidateBg = $this->bgImageFile->getRealPath();
            if ($candidateBg && File::exists($candidateBg)) {
                $bgImageRealPath = $candidateBg;
            }
        }

        $effectiveBgMode = $qrLayerOnly ? 'none' : $this->bgMode;

        $useCustomStyle = $this->patternStyle !== 'square'
            || $this->cornerSquareStyle !== 'square'
            || $this->cornerDotStyle !== 'square'
            || $this->useCustomCornerColors
            || $this->qrOpacity < 100
            || $this->frameStyle !== 'none'
            || $effectiveBgMode === 'canvas'
            || ($effectiveBgMode === 'image' && $bgImageRealPath !== null);

        if ($useCustomStyle && $format !== 'eps') {
            $logoRealPath = null;
            if ($this->logoFile && method_exists($this->logoFile, 'getRealPath')) {
                $candidate = $this->logoFile->getRealPath();
                if ($candidate && File::exists($candidate)) {
                    $logoRealPath = $candidate;
                }
            }

            $styledRenderer = new StyledQrRenderer();
            $targetFormat = $format === 'pdf' ? 'png' : $format;

            $binary = $styledRenderer->render($qrCode, $targetFormat, [
                'patternStyle' => $this->patternStyle,
                'cornerSquareStyle' => $this->cornerSquareStyle,
                'cornerDotStyle' => $this->cornerDotStyle,
                'fgColor' => $fgColor,
                'bgColor' => $bgColor,
                'transparentBg' => $useTransparent,
                'cornerSquareColor' => $this->useCustomCornerColors
                    ? $this->hexToColor($this->cornerSquareColor, $fgAlpha)
                    : $fgColor,
                'cornerDotColor' => $this->useCustomCornerColors
                    ? $this->hexToColor($this->cornerDotColor, $fgAlpha)
                    : $fgColor,
                'logoPath' => $logoRealPath,
                'logoSizePercent' => $this->logoSizePercent,
                'logoWhitePadding' => $this->logoWhitePadding,
                'labelText' => trim($this->labelText),
                'labelFontSize' => max(10, (int) round($this->labelFontSize * $scale)),
                'labelColor' => $this->hexToColor($this->labelColor, 0),
                'labelAlignment' => $this->labelAlignment,
                'frameStyle' => $this->frameStyle,
                'frameText' => trim($this->frameText),
                'frameColor' => $this->hexToColor($this->frameColor, 0),
                'frameTextColor' => $this->hexToColor($this->frameTextColor, 0),
                'bgMode' => $effectiveBgMode,
                'canvasWidth' => $this->canvasWidth,
                'canvasHeight' => $this->canvasHeight,
                'canvasFillType' => $this->canvasFillType,
                'canvasColor1' => $this->hexToColor($this->canvasColor1, 0),
                'canvasColor2' => $this->hexToColor($this->canvasColor2, 0),
                'bgImagePath' => $bgImageRealPath,
                'bgMaxDimension' => $asDataUri ? 900 : max(1200, $renderSize, $this->canvasWidth, $this->canvasHeight),
                'bgQrScale' => $this->bgQrScale,
                'bgQrPosition' => $this->bgQrPosition,
                'bgQrCardBackdrop' => $this->bgQrCardBackdrop,
                'qrPosX' => $this->qrPosX,
                'qrPosY' => $this->qrPosY,
                'qrRotation' => $this->qrRotation,
                'bgImgScale' => $this->bgImgScale,
                'bgImgOffsetX' => $this->bgImgOffsetX,
                'bgImgOffsetY' => $this->bgImgOffsetY,
                'bgImgOpacity' => $this->bgImgOpacity,
                'bgImgOverlay' => $this->bgImgOverlay,
                'bgImgBlur' => $this->bgImgBlur,
                'bgImgBaseColor' => $this->hexToColor($this->bgImgBaseColor, 0),
                'bgImgTransparentBase' => $this->bgImgTransparentBase && ! in_array($format, ['eps', 'pdf'], true),
            ]);

            if ($format === 'pdf') {
                return $this->wrapPngInPdf($binary);
            }

            if ($asDataUri) {
                $mime = $targetFormat === 'svg' ? 'image/svg+xml' : ($targetFormat === 'webp' ? 'image/webp' : 'image/png');

                return 'data:' . $mime . ';base64,' . base64_encode($binary);
            }

            return $binary;
        }

        $tempLogoPath = null;
        $logo = null;

        if ($this->logoFile && method_exists($this->logoFile, 'getRealPath')) {
            $realPath = $this->logoFile->getRealPath();
            if ($realPath && File::exists($realPath)) {
                $logoTargetPath = $realPath;

                if ($this->logoWhitePadding) {
                    $paddedPath = $this->createPaddedLogo($realPath);
                    if ($paddedPath) {
                        $tempLogoPath = $paddedPath;
                        $logoTargetPath = $paddedPath;
                    }
                }

                $logoWidth = (int) round($renderSize * ($this->logoSizePercent / 100));

                $logo = new Logo(
                    path: $logoTargetPath,
                    resizeToWidth: max(40, $logoWidth),
                    punchoutBackground: $this->logoWhitePadding,
                );
            }
        }

        $label = null;
        if (trim($this->labelText) !== '') {
            $scaledFontSize = max(10, (int) round($this->labelFontSize * $scale));
            $label = new Label(
                text: trim($this->labelText),
                font: new OpenSans($scaledFontSize),
                alignment: $this->resolveLabelAlignment(),
                textColor: $this->hexToColor($this->labelColor, 0),
            );
        }

        try {
            $writer = match ($format) {
                'svg' => new SvgWriter(),
                'webp' => new WebPWriter(),
                'eps' => new EpsWriter(),
                default => new PngWriter(),
            };

            $result = $writer->write($qrCode, $logo, $label);

            if ($format === 'pdf') {
                return $this->wrapPngInPdf($result->getString());
            }

            return $asDataUri ? $result->getDataUri() : $result->getString();
        } finally {
            if ($tempLogoPath && File::exists($tempLogoPath)) {
                File::delete($tempLogoPath);
            }
        }
    }

    /**
     * Build a clean, standards-compliant print-ready A4 PDF embedding the rendered QR image.
     */
    protected function wrapPngInPdf(string $pngBinary): string
    {
        $gdImg = @imagecreatefromstring($pngBinary);
        if (! $gdImg) {
            throw new \RuntimeException('Unable to prepare image for PDF export.');
        }

        $w = imagesx($gdImg);
        $h = imagesy($gdImg);

        // Flatten onto pure white canvas and encode as high-quality baseline JPEG for PDF DCTDecode
        $flat = imagecreatetruecolor($w, $h);
        $white = imagecolorallocate($flat, 255, 255, 255);
        imagefilledrectangle($flat, 0, 0, $w, $h, $white);
        imagecopy($flat, $gdImg, 0, 0, 0, 0, $w, $h);

        ob_start();
        imagejpeg($flat, null, 95);
        $jpegBinary = (string) ob_get_clean();

        imagedestroy($gdImg);
        imagedestroy($flat);

        // A4 page size in points: 595.28 x 841.89
        $pageW = 595.28;
        $pageH = 841.89;
        $drawW = 360.0;
        $drawH = $drawW * ($h / max(1, $w));
        $x = ($pageW - $drawW) / 2;
        $y = ($pageH - $drawH) / 2;

        $contentStream = sprintf(
            "q\n%.2F 0 0 %.2F %.2F %.2F cm\n/Im1 Do\nQ\n",
            $drawW,
            $drawH,
            $x,
            $y
        );

        $objects = [];
        $objects[1] = "<< /Type /Catalog /Pages 2 0 R >>";
        $objects[2] = "<< /Type /Pages /Kids [3 0 R] /Count 1 >>";
        $objects[3] = sprintf(
            "<< /Type /Page /Parent 2 0 R /MediaBox [0 0 %.2F %.2F] /Resources << /XObject << /Im1 4 0 R >> >> /Contents 5 0 R >>",
            $pageW,
            $pageH
        );
        $objects[4] = sprintf(
            "<< /Type /XObject /Subtype /Image /Width %d /Height %d /ColorSpace /DeviceRGB /BitsPerComponent 8 /Filter /DCTDecode /Length %d >>\nstream\n%s\nendstream",
            $w,
            $h,
            strlen($jpegBinary),
            $jpegBinary
        );
        $objects[5] = sprintf(
            "<< /Length %d >>\nstream\n%s\nendstream",
            strlen($contentStream),
            $contentStream
        );

        $pdf = "%PDF-1.4\n";
        $offsets = [0];

        foreach ($objects as $num => $body) {
            $offsets[$num] = strlen($pdf);
            $pdf .= "{$num} 0 obj\n{$body}\nendobj\n";
        }

        $xrefOffset = strlen($pdf);
        $count = count($objects) + 1;
        $pdf .= "xref\n0 {$count}\n0000000000 65535 f \n";
        for ($i = 1; $i < $count; $i++) {
            $pdf .= sprintf("%010d 00000 n \n", $offsets[$i]);
        }

        $pdf .= "trailer\n<< /Size {$count} /Root 1 0 R >>\nstartxref\n{$xrefOffset}\n%%EOF";

        return $pdf;
    }

    protected function createPaddedLogo(string $sourcePath): ?string
    {
        $info = @getimagesize($sourcePath);
        if (! $info) {
            return null;
        }

        $originalImage = match ($info[2]) {
            IMAGETYPE_PNG => @imagecreatefrompng($sourcePath),
            IMAGETYPE_JPEG => @imagecreatefromjpeg($sourcePath),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($sourcePath) : null,
            default => null,
        };

        if (! $originalImage) {
            return null;
        }

        $origWidth = imagesx($originalImage);
        $origHeight = imagesy($originalImage);

        $paddingX = (int) round($origWidth * 0.14);
        $paddingY = (int) round($origHeight * 0.14);
        $newWidth = $origWidth + ($paddingX * 2);
        $newHeight = $origHeight + ($paddingY * 2);

        $paddedImage = imagecreatetruecolor($newWidth, $newHeight);
        $white = imagecolorallocate($paddedImage, 255, 255, 255);
        imagefilledrectangle($paddedImage, 0, 0, $newWidth, $newHeight, $white);

        imagealphablending($paddedImage, true);
        imagecopyresampled(
            $paddedImage,
            $originalImage,
            $paddingX,
            $paddingY,
            0,
            0,
            $origWidth,
            $origHeight,
            $origWidth,
            $origHeight
        );

        $tempDir = storage_path('app/temp');
        if (! File::exists($tempDir)) {
            File::makeDirectory($tempDir, 0755, true);
        }

        $tempLogoPath = $tempDir . '/qr_padded_logo_' . uniqid() . '.png';
        imagepng($paddedImage, $tempLogoPath);

        imagedestroy($originalImage);
        imagedestroy($paddedImage);

        return $tempLogoPath;
    }

    protected function hexToColor(string $hex, int $alpha = 0): Color
    {
        $clean = ltrim(trim($hex), '#');

        if (strlen($clean) === 3) {
            $clean = $clean[0] . $clean[0] . $clean[1] . $clean[1] . $clean[2] . $clean[2];
        }

        if (! preg_match('/^[0-9A-Fa-f]{6}$/', $clean)) {
            return new Color(0, 0, 0, $alpha);
        }

        return new Color(
            hexdec(substr($clean, 0, 2)),
            hexdec(substr($clean, 2, 2)),
            hexdec(substr($clean, 4, 2)),
            $alpha
        );
    }

    protected function resolveErrorCorrectionLevel(): ErrorCorrectionLevel
    {
        return match ($this->errorCorrection) {
            'low' => ErrorCorrectionLevel::Low,
            'medium' => ErrorCorrectionLevel::Medium,
            'quartile' => ErrorCorrectionLevel::Quartile,
            default => ErrorCorrectionLevel::High,
        };
    }

    protected function resolveRoundBlockSizeMode(): RoundBlockSizeMode
    {
        return match ($this->roundBlockSizeMode) {
            'enlarge' => RoundBlockSizeMode::Enlarge,
            'shrink' => RoundBlockSizeMode::Shrink,
            'none' => RoundBlockSizeMode::None,
            default => RoundBlockSizeMode::Margin,
        };
    }

    protected function resolveLabelAlignment(): LabelAlignment
    {
        return match ($this->labelAlignment) {
            'left' => LabelAlignment::Left,
            'right' => LabelAlignment::Right,
            default => LabelAlignment::Center,
        };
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

    public function download(string $format = 'png')
    {
        if (! $this->generatedPayload) {
            return null;
        }

        $allowedFormats = [
            'png' => ['ext' => 'png', 'mime' => 'image/png'],
            'svg' => ['ext' => 'svg', 'mime' => 'image/svg+xml'],
            'webp' => ['ext' => 'webp', 'mime' => 'image/webp'],
            'pdf' => ['ext' => 'pdf', 'mime' => 'application/pdf'],
            'eps' => ['ext' => 'eps', 'mime' => 'application/postscript'],
        ];

        $format = strtolower($format);
        if (! isset($allowedFormats[$format])) {
            $format = 'png';
        }

        $binary = $this->renderQrOutput($this->generatedPayload, $this->size, false, $format);

        $typeSlug = $this->generatedType ?: 'qr';
        $ext = $allowedFormats[$format]['ext'];
        $mime = $allowedFormats[$format]['mime'];
        $fileName = "QR_{$typeSlug}_{$this->size}px_" . date('Y-m-d_H-i-s') . ".{$ext}";

        return response()->streamDownload(
            function () use ($binary) {
                echo $binary;
            },
            $fileName,
            ['Content-Type' => $mime]
        );
    }

    public function downloadPng()
    {
        return $this->download('png');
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

    public function loadSample(): void
    {
        $this->type = 'url';
        $this->url = config('app.url', 'https://example.com');
        $this->generate();
    }

    public function clearLayer(string $layer): void
    {
        match ($layer) {
            'label' => $this->labelText = '',
            'logo' => $this->removeLogo(),
            'frame' => $this->frameStyle = 'none',
            'bgimage' => (function () {
                $this->bgMode = 'none';
                $this->removeBgImage();
            })(),
            default => null,
        };

        $this->refreshPreviewIfGenerated();
    }

    protected function studioTools(): array
    {
        return [
            'content' => ['label' => 'Content', 'title' => 'QR Content & Type', 'icon' => 'M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1'],
            'colors' => ['label' => 'Colors', 'title' => 'Colors & Presets', 'icon' => 'M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01'],
            'pattern' => ['label' => 'Pattern', 'title' => 'Data Dots Pattern', 'icon' => 'M4 5a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1V5zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1V5zM4 15a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1H5a1 1 0 01-1-1v-4zm10 0a1 1 0 011-1h4a1 1 0 011 1v4a1 1 0 01-1 1h-4a1 1 0 01-1-1v-4z'],
            'corners' => ['label' => 'Corners', 'title' => 'Finder Eye Corners', 'icon' => 'M4 8V6a2 2 0 012-2h2M4 16v2a2 2 0 002 2h2m8-16h2a2 2 0 012 2v2m-4 12h2a2 2 0 002-2v-2'],
            'frames' => ['label' => 'Frames', 'title' => 'Predefined Frames (15)', 'icon' => 'M3 7a2 2 0 012-2h14a2 2 0 012 2v10a2 2 0 01-2 2H5a2 2 0 01-2-2V7zm4 3h10v4H7v-4z'],
            'logo' => ['label' => 'Logo', 'title' => 'Center Brand Logo', 'icon' => 'M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z'],
            'label' => ['label' => 'Label', 'title' => 'Bottom Label Text', 'icon' => 'M7 7h.01M7 3h5a1.99 1.99 0 011.414.586l7 7a2 2 0 010 2.828l-5 5a2 2 0 01-2.828 0l-7-7A2 2 0 013 8V5a2 2 0 012-2z'],
            'bgimage' => ['label' => 'Canvas', 'title' => 'Background Canvas & Image', 'icon' => 'M4 6a2 2 0 012-2h12a2 2 0 012 2v12a2 2 0 01-2 2H6a2 2 0 01-2-2V6zm0 9l4-4 4 4 3-3 5 5'],
            'output' => ['label' => 'Quality', 'title' => 'Size & Export Quality', 'icon' => 'M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4'],
        ];
    }

    protected function tabBadges(): array
    {
        return [
            'content' => $this->generatedPayload !== null,
            'colors' => $this->foregroundColor !== '#0F172A' || $this->backgroundColor !== '#FFFFFF' || $this->transparentBackground || $this->qrOpacity < 100,
            'pattern' => $this->patternStyle !== 'square',
            'corners' => $this->cornerSquareStyle !== 'square' || $this->cornerDotStyle !== 'square' || $this->useCustomCornerColors,
            'frames' => $this->frameStyle !== 'none',
            'logo' => $this->logoFile !== null,
            'label' => trim($this->labelText) !== '',
            'bgimage' => $this->bgMode !== 'none',
            'output' => $this->size !== 1000 || $this->errorCorrection !== 'high' || $this->margin !== 20 || $this->roundBlockSizeMode !== 'margin',
        ];
    }

    protected function studioLayers(): array
    {
        $frames = $this->frameStyles();
        $patterns = $this->patternStyles();

        return [
            [
                'id' => 'label',
                'name' => 'Bottom Label',
                'detail' => trim($this->labelText) !== '' ? '"' . trim($this->labelText) . '"' : 'None',
                'active' => trim($this->labelText) !== '',
                'tool' => 'label',
                'clearable' => trim($this->labelText) !== '',
            ],
            [
                'id' => 'logo',
                'name' => 'Center Logo',
                'detail' => $this->logoFile ? $this->logoFile->getClientOriginalName() : 'None',
                'active' => $this->logoFile !== null,
                'tool' => 'logo',
                'clearable' => $this->logoFile !== null,
            ],
            [
                'id' => 'frame',
                'name' => 'Frame Template',
                'detail' => $frames[$this->frameStyle] ?? 'No Frame',
                'active' => $this->frameStyle !== 'none',
                'tool' => 'frames',
                'clearable' => $this->frameStyle !== 'none',
            ],
            [
                'id' => 'qr',
                'name' => 'QR Matrix',
                'detail' => ($patterns[$this->patternStyle] ?? 'Square') . ' · ' . strtoupper($this->foregroundColor),
                'active' => $this->generatedPayload !== null,
                'tool' => 'pattern',
                'clearable' => false,
            ],
            [
                'id' => 'bgimage',
                'name' => 'Background',
                'detail' => match ($this->bgMode) {
                    'canvas' => "Canvas · {$this->canvasWidth}×{$this->canvasHeight}" . ($this->canvasFillType === 'image' && $this->bgImageFile ? ' · Image' : ''),
                    'image' => $this->bgImageFile ? $this->bgImageFile->getClientOriginalName() : 'Image',
                    default => $this->transparentBackground ? 'Transparent (Alpha)' : strtoupper($this->backgroundColor),
                },
                'active' => $this->bgMode !== 'none' || $this->transparentBackground || $this->backgroundColor !== '#FFFFFF',
                'tool' => $this->bgMode !== 'none' ? 'bgimage' : 'colors',
                'clearable' => $this->bgMode !== 'none',
            ],
        ];
    }

    /**
     * Calculate a real-time QR scannability score (Easy / Medium / Hard) using local math.
     */
    protected function scannabilityReport(): array
    {
        $score = 100;
        $tips = [];

        // 1. Color contrast ratio (WCAG relative luminance)
        $fg = $this->hexToColor($this->foregroundColor, 0);
        $bg = $this->transparentBackground
            ? new Color(255, 255, 255, 0)
            : $this->hexToColor($this->backgroundColor, 0);

        $fgLum = $this->relativeLuminance($fg);
        $bgLum = $this->relativeLuminance($bg);
        $lighter = max($fgLum, $bgLum);
        $darker = min($fgLum, $bgLum);
        $contrast = round(($lighter + 0.05) / ($darker + 0.05), 1);

        if ($contrast < 2.5) {
            $score -= 50;
            $tips[] = "Very low contrast ({$contrast}:1) — use a much darker QR color.";
        } elseif ($contrast < 4.5) {
            $score -= 28;
            $tips[] = "Low contrast ({$contrast}:1) — aim for 7:1+ for fast scanning.";
        } elseif ($contrast < 7.0) {
            $score -= 10;
            $tips[] = "Moderate contrast ({$contrast}:1) — darker foreground scans faster.";
        }

        if (! $this->transparentBackground && $fgLum > $bgLum + 0.05) {
            $score -= 18;
            $tips[] = 'Inverted colors (light QR on dark background) can fail on older scanners.';
        }

        // 2. Logo size vs Error Correction
        if ($this->logoFile !== null) {
            if ($this->errorCorrection === 'low') {
                $score -= 40;
                $tips[] = 'Logo requires High error correction (currently Low).';
            } elseif ($this->errorCorrection === 'medium') {
                $score -= 22;
                $tips[] = 'Switch Error Correction to High for reliable logo scanning.';
            } elseif ($this->errorCorrection === 'quartile') {
                $score -= 8;
            }

            if ($this->logoSizePercent > 40) {
                $score -= 32;
                $tips[] = "Logo ({$this->logoSizePercent}%) is very large — recommended max is 35%.";
            } elseif ($this->logoSizePercent > 35) {
                $score -= 16;
                $tips[] = "Logo ({$this->logoSizePercent}%) is above recommended 35% — test scan carefully.";
            }
        }

        // 3. Payload density
        $payloadLen = strlen($this->generatedPayload ?? '');
        if ($payloadLen > 300) {
            $score -= 18;
            $tips[] = 'Very dense content — print larger so tiny modules stay sharp.';
        } elseif ($payloadLen > 160) {
            $score -= 8;
            $tips[] = 'Dense content — avoid tiny print sizes.';
        }

        // 4. Quiet zone margin
        if ($this->margin < 6) {
            $score -= 22;
            $tips[] = "Margin ({$this->margin}px) is too tight — recommended 16px–30px.";
        } elseif ($this->margin < 12) {
            $score -= 8;
            $tips[] = "Small margin ({$this->margin}px) — 16px+ helps cameras lock on faster.";
        }

        // 5. Pattern complexity
        if (in_array($this->patternStyle, ['dots', 'diamond'], true)) {
            $score -= 6;
        }

        // 6. Background image without white card
        if ($this->bgImageFile !== null && ! $this->bgQrCardBackdrop && $this->frameStyle === 'none') {
            $score -= 25;
            $tips[] = 'Enable "Rounded white card behind QR" over busy background images.';
        }

        // 7. QR Opacity
        if ($this->qrOpacity < 55) {
            $score -= 35;
            $tips[] = "QR Opacity ({$this->qrOpacity}%) is very low — recommended 85–100%.";
        } elseif ($this->qrOpacity < 80) {
            $score -= 15;
            $tips[] = "Semi-transparent QR ({$this->qrOpacity}%) — test scan with a phone.";
        }

        $score = max(0, min(100, $score));

        if ($score >= 80) {
            $level = 'Easy';
            $tone = 'emerald';
        } elseif ($score >= 55) {
            $level = 'Medium';
            $tone = 'amber';
        } else {
            $level = 'Hard';
            $tone = 'rose';
        }

        return [
            'score' => $score,
            'level' => $level,
            'tone' => $tone,
            'contrast' => $contrast,
            'tips' => array_slice($tips, 0, 3),
        ];
    }

    protected function relativeLuminance(Color $c): float
    {
        $channels = [$c->getRed() / 255, $c->getGreen() / 255, $c->getBlue() / 255];
        $linear = array_map(
            fn (float $v) => $v <= 0.03928 ? $v / 12.92 : (($v + 0.055) / 1.055) ** 2.4,
            $channels
        );

        return (0.2126 * $linear[0]) + (0.7152 * $linear[1]) + (0.0722 * $linear[2]);
    }

    public function render()
    {
        return view('livewire.qr-code.generator', [
            'studioTools' => $this->studioTools(),
            'tabBadges' => $this->tabBadges(),
            'studioLayers' => $this->studioLayers(),
            'scannability' => $this->scannabilityReport(),
            'types' => $this->contentTypes(),
            'presets' => $this->colorPresets(),
            'exportFormats' => $this->exportFormats(),
            'patternStyles' => $this->patternStyles(),
            'cornerSquareStyles' => $this->cornerSquareStyles(),
            'cornerDotStyles' => $this->cornerDotStyles(),
            'frameStyles' => $this->frameStyles(),
            'bgPositions' => $this->bgPositions(),
            'canvasPresets' => $this->canvasPresets(),
        ])->layout('layouts.studio');
    }
}
