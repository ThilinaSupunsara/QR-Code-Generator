<?php

namespace App\Services;

use Endroid\QrCode\Bacon\MatrixFactory;
use Endroid\QrCode\Color\Color;
use Endroid\QrCode\QrCodeInterface;

class StyledQrRenderer
{
    /**
     * Render a styled QR code as PNG, WebP, or SVG binary string.
     *
     * @param  array{
     *     patternStyle: string,
     *     cornerSquareStyle: string,
     *     cornerDotStyle: string,
     *     fgColor: Color,
     *     bgColor: Color,
     *     transparentBg: bool,
     *     cornerSquareColor: Color,
     *     cornerDotColor: Color,
     *     logoPath: ?string,
     *     logoSizePercent: int,
     *     logoWhitePadding: bool,
     *     labelText: string,
     *     labelFontSize: int,
     *     labelColor: Color,
     *     labelAlignment: string,
     * }  $options
     */
    public function render(QrCodeInterface $qrCode, string $format, array $options): string
    {
        $matrix = (new MatrixFactory())->create($qrCode);

        if ($format === 'svg') {
            return $this->renderSvg($matrix, $options);
        }

        return $this->renderRaster($matrix, $format, $options);
    }

    /**
     * Check if a cell belongs to one of the 3 finder patterns (7x7 corners).
     */
    protected function isFinderCell(int $row, int $col, int $count): bool
    {
        // Top-left
        if ($row < 7 && $col < 7) {
            return true;
        }
        // Top-right
        if ($row < 7 && $col >= $count - 7) {
            return true;
        }
        // Bottom-left
        if ($row >= $count - 7 && $col < 7) {
            return true;
        }

        return false;
    }

    /**
     * Return the 3 finder pattern top-left origins [row, col].
     */
    protected function finderOrigins(int $count): array
    {
        return [
            [0, 0],
            [0, $count - 7],
            [$count - 7, 0],
        ];
    }

    // -------------------------------------------------------------------------
    // Raster Renderer (PNG / WebP) with 2x Supersampling for smooth anti-aliasing
    // -------------------------------------------------------------------------

    protected function renderRaster($matrix, string $format, array $options): string
    {
        $ss = 2; // 2x supersampling for crisp circles & rounded corners
        $count = $matrix->getBlockCount();
        $outerSize = $matrix->getOuterSize();
        $innerSize = $matrix->getInnerSize();
        $marginLeft = $matrix->getMarginLeft();
        $blockSize = $matrix->getBlockSize();

        $labelText = trim($options['labelText'] ?? '');
        $labelFontSize = max(10, (int) ($options['labelFontSize'] ?? 20));
        $labelAreaHeight = $labelText !== '' ? (int) round($labelFontSize * 2.1) : 0;

        $finalW = $outerSize;
        $finalH = $outerSize + $labelAreaHeight;

        $canvasW = $finalW * $ss;
        $canvasH = $finalH * $ss;

        $img = imagecreatetruecolor($canvasW, $canvasH);
        imagealphablending($img, false);
        imagesavealpha($img, true);

        $bgColor = $options['bgColor'];
        $transparentBg = (bool) ($options['transparentBg'] ?? false);

        if ($transparentBg) {
            $bgAlloc = imagecolorallocatealpha($img, 255, 255, 255, 127);
        } else {
            $bgAlloc = imagecolorallocatealpha($img, $bgColor->getRed(), $bgColor->getGreen(), $bgColor->getBlue(), 0);
        }

        imagefilledrectangle($img, 0, 0, $canvasW, $canvasH, $bgAlloc);
        imagealphablending($img, true);

        $fg = $options['fgColor'];
        $fgAlloc = imagecolorallocatealpha($img, $fg->getRed(), $fg->getGreen(), $fg->getBlue(), 0);

        $csColor = $options['cornerSquareColor'];
        $csAlloc = imagecolorallocatealpha($img, $csColor->getRed(), $csColor->getGreen(), $csColor->getBlue(), 0);

        $cdColor = $options['cornerDotColor'];
        $cdAlloc = imagecolorallocatealpha($img, $cdColor->getRed(), $cdColor->getGreen(), $cdColor->getBlue(), 0);

        $patternStyle = $options['patternStyle'] ?? 'square';
        $cornerSquareStyle = $options['cornerSquareStyle'] ?? 'square';
        $cornerDotStyle = $options['cornerDotStyle'] ?? 'square';

        $offsetX = $marginLeft * $ss;
        $offsetY = $marginLeft * $ss;
        $bs = $blockSize * $ss;

        // 1. Draw Data Pattern Modules (skip finder cells)
        for ($row = 0; $row < $count; $row++) {
            for ($col = 0; $col < $count; $col++) {
                if ($this->isFinderCell($row, $col, $count)) {
                    continue;
                }
                if ($matrix->getBlockValue($row, $col) !== 1) {
                    continue;
                }

                $x = $offsetX + ($col * $bs);
                $y = $offsetY + ($row * $bs);

                $this->drawRasterModule($img, $x, $y, $bs, $patternStyle, $fgAlloc);
            }
        }

        // 2. Draw the 3 Finder Corners (Outer Frame + Inner Dot)
        foreach ($this->finderOrigins($count) as [$fRow, $fCol]) {
            $fx = $offsetX + ($fCol * $bs);
            $fy = $offsetY + ($fRow * $bs);

            $this->drawRasterCornerSquare($img, $fx, $fy, $bs, $cornerSquareStyle, $csAlloc, $bgAlloc, $transparentBg);
            $this->drawRasterCornerDot($img, $fx + (2 * $bs), $fy + (2 * $bs), $bs * 3, $cornerDotStyle, $cdAlloc);
        }

        // 3. Draw Center Logo (if provided)
        $logoPath = $options['logoPath'] ?? null;
        if ($logoPath && is_file($logoPath)) {
            $this->drawRasterLogo(
                $img,
                $logoPath,
                $canvasW,
                $outerSize * $ss,
                (int) ($options['logoSizePercent'] ?? 24),
                (bool) ($options['logoWhitePadding'] ?? true),
                $transparentBg ? imagecolorallocatealpha($img, 255, 255, 255, 0) : $bgAlloc
            );
        }

        // 4. Draw Bottom Label (if provided)
        if ($labelText !== '') {
            $fontPath = base_path('vendor/endroid/qr-code/assets/open_sans.ttf');
            if (is_file($fontPath)) {
                $lblColor = $options['labelColor'];
                $lblAlloc = imagecolorallocatealpha($img, $lblColor->getRed(), $lblColor->getGreen(), $lblColor->getBlue(), 0);
                $fontPt = $labelFontSize * $ss * 0.75;
                $bbox = imagettfbbox($fontPt, 0, $fontPath, $labelText);
                $textW = abs($bbox[2] - $bbox[0]);
                $textH = abs($bbox[7] - $bbox[1]);

                $align = $options['labelAlignment'] ?? 'center';
                $tx = match ($align) {
                    'left' => (int) round($offsetX),
                    'right' => (int) round($canvasW - $offsetX - $textW),
                    default => (int) round(($canvasW - $textW) / 2),
                };
                $ty = (int) round(($outerSize * $ss) + (($labelAreaHeight * $ss + $textH) / 2) - ($labelFontSize * $ss * 0.25));

                imagettftext($img, $fontPt, 0, $tx, $ty, $lblAlloc, $fontPath, $labelText);
            }
        }

        // Downsample 2x -> 1x with smooth resampling
        $finalImg = imagecreatetruecolor($finalW, $finalH);
        imagealphablending($finalImg, false);
        imagesavealpha($finalImg, true);
        if ($transparentBg) {
            $clear = imagecolorallocatealpha($finalImg, 255, 255, 255, 127);
            imagefilledrectangle($finalImg, 0, 0, $finalW, $finalH, $clear);
        }
        imagecopyresampled($finalImg, $img, 0, 0, 0, 0, $finalW, $finalH, $canvasW, $canvasH);

        ob_start();
        if ($format === 'webp' && function_exists('imagewebp')) {
            imagewebp($finalImg, null, 92);
        } else {
            imagepng($finalImg);
        }
        $binary = (string) ob_get_clean();

        imagedestroy($img);
        imagedestroy($finalImg);

        return $binary;
    }

    protected function drawRasterModule($img, float $x, float $y, float $bs, string $style, int $color): void
    {
        $ix = (int) round($x);
        $iy = (int) round($y);
        $iw = (int) ceil($x + $bs) - $ix;
        $ih = (int) ceil($y + $bs) - $iy;

        switch ($style) {
            case 'dots':
                $cx = (int) round($x + $bs / 2);
                $cy = (int) round($y + $bs / 2);
                $d = (int) round($bs * 0.84);
                imagefilledellipse($img, $cx, $cy, $d, $d, $color);
                break;

            case 'rounded':
                $pad = max(1, (int) round($bs * 0.06));
                $rx = $ix + $pad;
                $ry = $iy + $pad;
                $rw = max(2, $iw - $pad * 2);
                $rh = max(2, $ih - $pad * 2);
                $r = (int) round(min($rw, $rh) * 0.34);
                $this->drawRoundedRect($img, $rx, $ry, $rw, $rh, $r, $color);
                break;

            case 'diamond':
                $cx = (int) round($x + $bs / 2);
                $cy = (int) round($y + $bs / 2);
                $half = $bs * 0.48;
                $points = [
                    $cx, (int) round($cy - $half),
                    (int) round($cx + $half), $cy,
                    $cx, (int) round($cy + $half),
                    (int) round($cx - $half), $cy,
                ];
                imagefilledpolygon($img, $points, $color);
                break;

            case 'classy':
                $pad = max(0, (int) round($bs * 0.04));
                $rx = $ix + $pad;
                $ry = $iy + $pad;
                $rw = max(2, $iw - $pad * 2);
                $rh = max(2, $ih - $pad * 2);
                $r = (int) round(min($rw, $rh) * 0.45);
                $this->drawLeafRect($img, $rx, $ry, $rw, $rh, $r, $color, true, false, true, false);
                break;

            default: // square
                imagefilledrectangle($img, $ix, $iy, $ix + $iw - 1, $iy + $ih - 1, $color);
                break;
        }
    }

    protected function drawRasterCornerSquare(
        $img,
        float $fx,
        float $fy,
        float $bs,
        string $style,
        int $color,
        int $bgColor,
        bool $transparentBg
    ): void {
        $x = (int) round($fx);
        $y = (int) round($fy);
        $outer = (int) round($bs * 7);
        $inner = (int) round($bs * 5);
        $inX = (int) round($fx + $bs);
        $inY = (int) round($fy + $bs);

        if ($transparentBg) {
            imagealphablending($img, false);
        }

        switch ($style) {
            case 'circle':
                $cx = (int) round($fx + $outer / 2);
                $cy = (int) round($fy + $outer / 2);
                imagealphablending($img, true);
                imagefilledellipse($img, $cx, $cy, $outer, $outer, $color);
                if ($transparentBg) {
                    imagealphablending($img, false);
                }
                imagefilledellipse($img, $cx, $cy, $inner, $inner, $bgColor);
                imagealphablending($img, true);
                break;

            case 'rounded':
                $rOut = (int) round($bs * 1.7);
                $rIn = (int) round($bs * 1.1);
                imagealphablending($img, true);
                $this->drawRoundedRect($img, $x, $y, $outer, $outer, $rOut, $color);
                if ($transparentBg) {
                    imagealphablending($img, false);
                }
                $this->drawRoundedRect($img, $inX, $inY, $inner, $inner, $rIn, $bgColor);
                imagealphablending($img, true);
                break;

            case 'leaf':
                $rOut = (int) round($bs * 2.2);
                $rIn = (int) round($bs * 1.4);
                imagealphablending($img, true);
                $this->drawLeafRect($img, $x, $y, $outer, $outer, $rOut, $color, true, true, false, true);
                if ($transparentBg) {
                    imagealphablending($img, false);
                }
                $this->drawLeafRect($img, $inX, $inY, $inner, $inner, $rIn, $bgColor, true, true, false, true);
                imagealphablending($img, true);
                break;

            default: // square
                imagealphablending($img, true);
                imagefilledrectangle($img, $x, $y, $x + $outer - 1, $y + $outer - 1, $color);
                if ($transparentBg) {
                    imagealphablending($img, false);
                }
                imagefilledrectangle($img, $inX, $inY, $inX + $inner - 1, $inY + $inner - 1, $bgColor);
                imagealphablending($img, true);
                break;
        }
    }

    protected function drawRasterCornerDot($img, float $dx, float $dy, float $size, string $style, int $color): void
    {
        $x = (int) round($dx);
        $y = (int) round($dy);
        $s = (int) round($size);

        switch ($style) {
            case 'dot':
                $cx = (int) round($dx + $size / 2);
                $cy = (int) round($dy + $size / 2);
                imagefilledellipse($img, $cx, $cy, $s, $s, $color);
                break;

            case 'rounded':
                $r = (int) round($s * 0.34);
                $this->drawRoundedRect($img, $x, $y, $s, $s, $r, $color);
                break;

            case 'diamond':
                $cx = (int) round($dx + $size / 2);
                $cy = (int) round($dy + $size / 2);
                $half = $size * 0.52;
                $points = [
                    $cx, (int) round($cy - $half),
                    (int) round($cx + $half), $cy,
                    $cx, (int) round($cy + $half),
                    (int) round($cx - $half), $cy,
                ];
                imagefilledpolygon($img, $points, $color);
                break;

            default: // square
                imagefilledrectangle($img, $x, $y, $x + $s - 1, $y + $s - 1, $color);
                break;
        }
    }

    protected function drawRoundedRect($img, int $x, int $y, int $w, int $h, int $r, int $color): void
    {
        $r = max(0, min($r, (int) floor(min($w, $h) / 2)));
        if ($r === 0) {
            imagefilledrectangle($img, $x, $y, $x + $w - 1, $y + $h - 1, $color);

            return;
        }

        imagefilledrectangle($img, $x + $r, $y, $x + $w - $r - 1, $y + $h - 1, $color);
        imagefilledrectangle($img, $x, $y + $r, $x + $w - 1, $y + $h - $r - 1, $color);

        $d = $r * 2;
        imagefilledellipse($img, $x + $r, $y + $r, $d, $d, $color);
        imagefilledellipse($img, $x + $w - $r - 1, $y + $r, $d, $d, $color);
        imagefilledellipse($img, $x + $r, $y + $h - $r - 1, $d, $d, $color);
        imagefilledellipse($img, $x + $w - $r - 1, $y + $h - $r - 1, $d, $d, $color);
    }

    protected function drawLeafRect(
        $img,
        int $x,
        int $y,
        int $w,
        int $h,
        int $r,
        int $color,
        bool $tl,
        bool $tr,
        bool $br,
        bool $bl
    ): void {
        $this->drawRoundedRect($img, $x, $y, $w, $h, $r, $color);

        $r = max(1, min($r, (int) floor(min($w, $h) / 2)));
        if (! $tl) {
            imagefilledrectangle($img, $x, $y, $x + $r, $y + $r, $color);
        }
        if (! $tr) {
            imagefilledrectangle($img, $x + $w - $r - 1, $y, $x + $w - 1, $y + $r, $color);
        }
        if (! $br) {
            imagefilledrectangle($img, $x + $w - $r - 1, $y + $h - $r - 1, $x + $w - 1, $y + $h - 1, $color);
        }
        if (! $bl) {
            imagefilledrectangle($img, $x, $y + $h - $r - 1, $x + $r, $y + $h - 1, $color);
        }
    }

    protected function drawRasterLogo(
        $canvas,
        string $logoPath,
        int $canvasW,
        int $qrH,
        int $logoSizePercent,
        bool $whitePadding,
        int $frameBgColor
    ): void {
        $info = @getimagesize($logoPath);
        if (! $info) {
            return;
        }

        $src = match ($info[2]) {
            IMAGETYPE_PNG => @imagecreatefrompng($logoPath),
            IMAGETYPE_JPEG => @imagecreatefromjpeg($logoPath),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($logoPath) : null,
            default => null,
        };

        if (! $src) {
            return;
        }

        $srcW = imagesx($src);
        $srcH = imagesy($src);

        $targetW = (int) round($qrH * ($logoSizePercent / 100));
        $targetH = (int) round($targetW * ($srcH / max(1, $srcW)));

        if ($targetH > $targetW) {
            $targetH = $targetW;
            $targetW = (int) round($targetH * ($srcW / max(1, $srcH)));
        }

        $cx = (int) round(($canvasW - $targetW) / 2);
        $cy = (int) round(($qrH - $targetH) / 2);

        if ($whitePadding) {
            $pad = (int) round(max($targetW, $targetH) * 0.14);
            $r = (int) round(max($targetW, $targetH) * 0.16);
            $white = imagecolorallocatealpha($canvas, 255, 255, 255, 0);
            $this->drawRoundedRect($canvas, $cx - $pad, $cy - $pad, $targetW + $pad * 2, $targetH + $pad * 2, $r, $white);
        }

        imagecopyresampled($canvas, $src, $cx, $cy, 0, 0, $targetW, $targetH, $srcW, $srcH);
        imagedestroy($src);
    }

    // -------------------------------------------------------------------------
    // Pure Vector SVG Renderer
    // -------------------------------------------------------------------------

    protected function renderSvg($matrix, array $options): string
    {
        $count = $matrix->getBlockCount();
        $outerSize = $matrix->getOuterSize();
        $marginLeft = $matrix->getMarginLeft();
        $bs = $matrix->getBlockSize();

        $labelText = trim($options['labelText'] ?? '');
        $labelFontSize = max(10, (int) ($options['labelFontSize'] ?? 20));
        $labelAreaHeight = $labelText !== '' ? (int) round($labelFontSize * 2.1) : 0;

        $totalW = $outerSize;
        $totalH = $outerSize + $labelAreaHeight;

        $fgHex = $options['fgColor']->getHex();
        $bgHex = $options['bgColor']->getHex();
        $transparentBg = (bool) ($options['transparentBg'] ?? false);
        $csHex = $options['cornerSquareColor']->getHex();
        $cdHex = $options['cornerDotColor']->getHex();

        $patternStyle = $options['patternStyle'] ?? 'square';
        $cornerSquareStyle = $options['cornerSquareStyle'] ?? 'square';
        $cornerDotStyle = $options['cornerDotStyle'] ?? 'square';

        $svg = [];
        $svg[] = sprintf(
            '<svg xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" width="%d" height="%d" viewBox="0 0 %d %d">',
            $totalW,
            $totalH,
            $totalW,
            $totalH
        );

        if (! $transparentBg) {
            $svg[] = sprintf('<rect x="0" y="0" width="%d" height="%d" fill="%s"/>', $totalW, $totalH, $bgHex);
        }

        // 1. Data Pattern Modules
        $svg[] = sprintf('<g fill="%s">', $fgHex);
        for ($row = 0; $row < $count; $row++) {
            for ($col = 0; $col < $count; $col++) {
                if ($this->isFinderCell($row, $col, $count)) {
                    continue;
                }
                if ($matrix->getBlockValue($row, $col) !== 1) {
                    continue;
                }

                $x = $marginLeft + ($col * $bs);
                $y = $marginLeft + ($row * $bs);

                $svg[] = $this->svgModule($x, $y, $bs, $patternStyle);
            }
        }
        $svg[] = '</g>';

        // 2. Finder Corners (Outer Ring via evenodd path so transparent backgrounds work cleanly!)
        foreach ($this->finderOrigins($count) as [$fRow, $fCol]) {
            $fx = $marginLeft + ($fCol * $bs);
            $fy = $marginLeft + ($fRow * $bs);

            $svg[] = $this->svgCornerSquare($fx, $fy, $bs, $cornerSquareStyle, $csHex);
            $svg[] = $this->svgCornerDot($fx + 2 * $bs, $fy + 2 * $bs, $bs * 3, $cornerDotStyle, $cdHex);
        }

        // 3. Center Logo (embedded base64)
        $logoPath = $options['logoPath'] ?? null;
        if ($logoPath && is_file($logoPath)) {
            $info = @getimagesize($logoPath);
            if ($info) {
                $mime = $info['mime'] ?? 'image/png';
                $b64 = base64_encode((string) file_get_contents($logoPath));
                $srcW = $info[0];
                $srcH = $info[1];
                $logoSizePercent = (int) ($options['logoSizePercent'] ?? 24);
                $targetW = $outerSize * ($logoSizePercent / 100);
                $targetH = $targetW * ($srcH / max(1, $srcW));
                if ($targetH > $targetW) {
                    $targetH = $targetW;
                    $targetW = $targetH * ($srcW / max(1, $srcH));
                }
                $lx = ($totalW - $targetW) / 2;
                $ly = ($outerSize - $targetH) / 2;

                if (! empty($options['logoWhitePadding'])) {
                    $pad = max($targetW, $targetH) * 0.14;
                    $r = max($targetW, $targetH) * 0.16;
                    $svg[] = sprintf(
                        '<rect x="%.2f" y="%.2f" width="%.2f" height="%.2f" rx="%.2f" fill="#ffffff"/>',
                        $lx - $pad,
                        $ly - $pad,
                        $targetW + $pad * 2,
                        $targetH + $pad * 2,
                        $r
                    );
                }

                $svg[] = sprintf(
                    '<image x="%.2f" y="%.2f" width="%.2f" height="%.2f" href="data:%s;base64,%s" preserveAspectRatio="xMidYMid meet"/>',
                    $lx,
                    $ly,
                    $targetW,
                    $targetH,
                    $mime,
                    $b64
                );
            }
        }

        // 4. Bottom Label
        if ($labelText !== '') {
            $lblHex = $options['labelColor']->getHex();
            $align = $options['labelAlignment'] ?? 'center';
            $anchor = match ($align) {
                'left' => 'start',
                'right' => 'end',
                default => 'middle',
            };
            $tx = match ($align) {
                'left' => $marginLeft,
                'right' => $totalW - $marginLeft,
                default => $totalW / 2,
            };
            $ty = $outerSize + ($labelAreaHeight * 0.62);

            $svg[] = sprintf(
                '<text x="%.2f" y="%.2f" text-anchor="%s" font-family="\'Open Sans\', \'Outfit\', sans-serif" font-size="%d" font-weight="600" fill="%s">%s</text>',
                $tx,
                $ty,
                $anchor,
                $labelFontSize,
                $lblHex,
                htmlspecialchars($labelText, ENT_XML1 | ENT_QUOTES, 'UTF-8')
            );
        }

        $svg[] = '</svg>';

        return implode("\n", $svg);
    }

    protected function svgModule(float $x, float $y, float $bs, string $style): string
    {
        return match ($style) {
            'dots' => sprintf(
                '<circle cx="%.2f" cy="%.2f" r="%.2f"/>',
                $x + $bs / 2,
                $y + $bs / 2,
                $bs * 0.42
            ),
            'rounded' => sprintf(
                '<rect x="%.2f" y="%.2f" width="%.2f" height="%.2f" rx="%.2f"/>',
                $x + $bs * 0.06,
                $y + $bs * 0.06,
                $bs * 0.88,
                $bs * 0.88,
                $bs * 0.30
            ),
            'diamond' => sprintf(
                '<polygon points="%.2f,%.2f %.2f,%.2f %.2f,%.2f %.2f,%.2f"/>',
                $x + $bs / 2, $y + $bs * 0.03,
                $x + $bs * 0.97, $y + $bs / 2,
                $x + $bs / 2, $y + $bs * 0.97,
                $x + $bs * 0.03, $y + $bs / 2
            ),
            'classy' => $this->svgLeafPath($x + $bs * 0.04, $y + $bs * 0.04, $bs * 0.92, $bs * 0.42, true, false, true, false),
            default => sprintf(
                '<rect x="%.2f" y="%.2f" width="%.2f" height="%.2f"/>',
                $x,
                $y,
                $bs + 0.15,
                $bs + 0.15
            ),
        };
    }

    protected function svgCornerSquare(float $fx, float $fy, float $bs, string $style, string $hex): string
    {
        $outer = $bs * 7;
        $inner = $bs * 5;

        if ($style === 'circle') {
            $cx = $fx + $outer / 2;
            $cy = $fy + $outer / 2;
            $rMid = $bs * 3;

            return sprintf(
                '<circle cx="%.2f" cy="%.2f" r="%.2f" fill="none" stroke="%s" stroke-width="%.2f"/>',
                $cx,
                $cy,
                $rMid,
                $hex,
                $bs
            );
        }

        if ($style === 'rounded') {
            return sprintf(
                '<rect x="%.2f" y="%.2f" width="%.2f" height="%.2f" rx="%.2f" fill="none" stroke="%s" stroke-width="%.2f"/>',
                $fx + $bs / 2,
                $fy + $bs / 2,
                $bs * 6,
                $bs * 6,
                $bs * 1.4,
                $hex,
                $bs
            );
        }

        if ($style === 'leaf') {
            $dOuter = $this->svgLeafPathD($fx, $fy, $outer, $bs * 2.2, true, true, false, true);
            $dInner = $this->svgLeafPathD($fx + $bs, $fy + $bs, $inner, $bs * 1.4, true, true, false, true);

            return sprintf('<path d="%s %s" fill="%s" fill-rule="evenodd"/>', $dOuter, $dInner, $hex);
        }

        return sprintf(
            '<rect x="%.2f" y="%.2f" width="%.2f" height="%.2f" fill="none" stroke="%s" stroke-width="%.2f"/>',
            $fx + $bs / 2,
            $fy + $bs / 2,
            $bs * 6,
            $bs * 6,
            $hex,
            $bs
        );
    }

    protected function svgCornerDot(float $dx, float $dy, float $size, string $style, string $hex): string
    {
        return match ($style) {
            'dot' => sprintf(
                '<circle cx="%.2f" cy="%.2f" r="%.2f" fill="%s"/>',
                $dx + $size / 2,
                $dy + $size / 2,
                $size / 2,
                $hex
            ),
            'rounded' => sprintf(
                '<rect x="%.2f" y="%.2f" width="%.2f" height="%.2f" rx="%.2f" fill="%s"/>',
                $dx,
                $dy,
                $size,
                $size,
                $size * 0.34,
                $hex
            ),
            'diamond' => sprintf(
                '<polygon points="%.2f,%.2f %.2f,%.2f %.2f,%.2f %.2f,%.2f" fill="%s"/>',
                $dx + $size / 2, $dy,
                $dx + $size, $dy + $size / 2,
                $dx + $size / 2, $dy + $size,
                $dx, $dy + $size / 2,
                $hex
            ),
            default => sprintf(
                '<rect x="%.2f" y="%.2f" width="%.2f" height="%.2f" fill="%s"/>',
                $dx,
                $dy,
                $size,
                $size,
                $hex
            ),
        };
    }

    protected function svgLeafPath(float $x, float $y, float $s, float $r, bool $tl, bool $tr, bool $br, bool $bl): string
    {
        return sprintf('<path d="%s"/>', $this->svgLeafPathD($x, $y, $s, $r, $tl, $tr, $br, $bl));
    }

    protected function svgLeafPathD(float $x, float $y, float $s, float $r, bool $tl, bool $tr, bool $br, bool $bl): string
    {
        $rTL = $tl ? $r : 0;
        $rTR = $tr ? $r : 0;
        $rBR = $br ? $r : 0;
        $rBL = $bl ? $r : 0;

        return sprintf(
            'M %.2f %.2f H %.2f Q %.2f %.2f %.2f %.2f V %.2f Q %.2f %.2f %.2f %.2f H %.2f Q %.2f %.2f %.2f %.2f V %.2f Q %.2f %.2f %.2f %.2f Z',
            $x + $rTL, $y,
            $x + $s - $rTR,
            $x + $s, $y, $x + $s, $y + $rTR,
            $y + $s - $rBR,
            $x + $s, $y + $s, $x + $s - $rBR, $y + $s,
            $x + $rBL,
            $x, $y + $s, $x, $y + $s - $rBL,
            $y + $rTL,
            $x, $y, $x + $rTL, $y
        );
    }
}
