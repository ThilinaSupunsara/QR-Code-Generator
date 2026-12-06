<?php

namespace App\Services;

use Endroid\QrCode\Bacon\MatrixFactory;
use Endroid\QrCode\Color\Color;
use Endroid\QrCode\QrCodeInterface;

class StyledQrRenderer
{
    /**
     * Render a styled QR code as PNG, WebP, or SVG binary string.
     */
    public function render(QrCodeInterface $qrCode, string $format, array $options): string
    {
        $matrix = (new MatrixFactory())->create($qrCode);

        if ($format === 'svg') {
            return $this->renderSvg($matrix, $options);
        }

        return $this->renderRaster($matrix, $format, $options);
    }

    protected function isFinderCell(int $row, int $col, int $count): bool
    {
        if ($row < 7 && $col < 7) {
            return true;
        }
        if ($row < 7 && $col >= $count - 7) {
            return true;
        }
        if ($row >= $count - 7 && $col < 7) {
            return true;
        }

        return false;
    }

    protected function finderOrigins(int $count): array
    {
        return [
            [0, 0],
            [0, $count - 7],
            [$count - 7, 0],
        ];
    }

    // -------------------------------------------------------------------------
    // Raster Renderer (PNG / WebP) with 2x Supersampling
    // -------------------------------------------------------------------------

    protected function renderRaster($matrix, string $format, array $options): string
    {
        $ss = 2;
        $count = $matrix->getBlockCount();
        $outerSize = $matrix->getOuterSize();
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
        $fgAlloc = imagecolorallocatealpha($img, $fg->getRed(), $fg->getGreen(), $fg->getBlue(), $fg->getAlpha());

        $csColor = $options['cornerSquareColor'];
        $csAlloc = imagecolorallocatealpha($img, $csColor->getRed(), $csColor->getGreen(), $csColor->getBlue(), $csColor->getAlpha());

        $cdColor = $options['cornerDotColor'];
        $cdAlloc = imagecolorallocatealpha($img, $cdColor->getRed(), $cdColor->getGreen(), $cdColor->getBlue(), $cdColor->getAlpha());

        $patternStyle = $options['patternStyle'] ?? 'square';
        $cornerSquareStyle = $options['cornerSquareStyle'] ?? 'square';
        $cornerDotStyle = $options['cornerDotStyle'] ?? 'square';

        $offsetX = $marginLeft * $ss;
        $offsetY = $marginLeft * $ss;
        $bs = $blockSize * $ss;

        // 1. Draw Data Pattern Modules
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

        // 2. Draw 3 Finder Corners
        foreach ($this->finderOrigins($count) as [$fRow, $fCol]) {
            $fx = $offsetX + ($fCol * $bs);
            $fy = $offsetY + ($fRow * $bs);

            $this->drawRasterCornerSquare($img, $fx, $fy, $bs, $cornerSquareStyle, $csAlloc, $bgAlloc, $transparentBg);
            $this->drawRasterCornerDot($img, $fx + (2 * $bs), $fy + (2 * $bs), $bs * 3, $cornerDotStyle, $cdAlloc);
        }

        // 3. Draw Center Logo
        $logoPath = $options['logoPath'] ?? null;
        if ($logoPath && is_file($logoPath)) {
            $this->drawRasterLogo(
                $img,
                $logoPath,
                $canvasW,
                $outerSize * $ss,
                (int) ($options['logoSizePercent'] ?? 24),
                (bool) ($options['logoWhitePadding'] ?? true)
            );
        }

        // 4. Draw Bottom Label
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

        // Downsample 2x -> 1x
        $qrImg = imagecreatetruecolor($finalW, $finalH);
        imagealphablending($qrImg, false);
        imagesavealpha($qrImg, true);
        if ($transparentBg) {
            $clear = imagecolorallocatealpha($qrImg, 255, 255, 255, 127);
            imagefilledrectangle($qrImg, 0, 0, $finalW, $finalH, $clear);
        }
        imagecopyresampled($qrImg, $img, 0, 0, 0, 0, $finalW, $finalH, $canvasW, $canvasH);
        imagedestroy($img);

        // 5. Wrap in Predefined Frame (if selected)
        $frameStyle = $options['frameStyle'] ?? 'none';
        if ($frameStyle !== 'none') {
            $framedImg = $this->applyRasterFrame($qrImg, $frameStyle, $options);
            imagedestroy($qrImg);
            $qrImg = $framedImg;
        }

        // 6. Composite onto Background Image OR Custom Canvas
        $bgMode = $options['bgMode'] ?? 'none';
        $bgImagePath = $options['bgImagePath'] ?? null;

        if ($bgMode === 'canvas') {
            $composited = $this->compositeOnCustomCanvas($qrImg, $options);
            if ($composited) {
                imagedestroy($qrImg);
                $qrImg = $composited;
            }
        } elseif ($bgMode === 'image' && $bgImagePath && is_file($bgImagePath)) {
            $composited = $this->compositeOnBackgroundImage($qrImg, $bgImagePath, $options);
            if ($composited) {
                imagedestroy($qrImg);
                $qrImg = $composited;
            }
        }

        ob_start();
        if ($format === 'webp' && function_exists('imagewebp')) {
            imagewebp($qrImg, null, 92);
        } else {
            imagepng($qrImg);
        }
        $binary = (string) ob_get_clean();

        imagedestroy($qrImg);

        return $binary;
    }

    protected function applyRasterFrame($qrImg, string $frameStyle, array $options)
    {
        $qrW = imagesx($qrImg);
        $qrH = imagesy($qrImg);

        $frameText = trim($options['frameText'] ?? 'SCAN ME');
        if ($frameText === '') {
            $frameText = 'SCAN ME';
        }

        $fc = $options['frameColor'] ?? new Color(15, 23, 42);
        $ftc = $options['frameTextColor'] ?? new Color(255, 255, 255);
        $fontPath = base_path('vendor/endroid/qr-code/assets/open_sans.ttf');

        $pad = max(18, (int) round($qrW * 0.065));
        $barH = max(48, (int) round($qrW * 0.16));
        $radius = max(16, (int) round($qrW * 0.055));
        $border = max(5, (int) round($qrW * 0.018));

        if ($frameStyle === 'bottom_banner') {
            $outW = $qrW + ($pad * 2);
            $outH = $qrH + ($pad * 2) + $barH;
            $canvas = $this->newTransparentCanvas($outW, $outH);

            $frameCol = imagecolorallocatealpha($canvas, $fc->getRed(), $fc->getGreen(), $fc->getBlue(), 0);
            $white = imagecolorallocatealpha($canvas, 255, 255, 255, 0);
            $textCol = imagecolorallocatealpha($canvas, $ftc->getRed(), $ftc->getGreen(), $ftc->getBlue(), 0);

            $this->drawRoundedRect($canvas, 0, 0, $outW, $outH, $radius, $frameCol);
            $innerW = $outW - ($border * 2);
            $innerH = $qrH + ($pad * 2) - $border;
            $this->drawRoundedRect($canvas, $border, $border, $innerW, $innerH, max(8, $radius - $border), $white);

            imagecopy($canvas, $qrImg, $pad, $pad, 0, 0, $qrW, $qrH);
            $this->drawCenteredFrameText($canvas, $frameText, $fontPath, $outW, $qrH + ($pad * 2), $barH, $textCol);

            return $canvas;
        }

        if ($frameStyle === 'top_banner') {
            $outW = $qrW + ($pad * 2);
            $outH = $qrH + ($pad * 2) + $barH;
            $canvas = $this->newTransparentCanvas($outW, $outH);

            $frameCol = imagecolorallocatealpha($canvas, $fc->getRed(), $fc->getGreen(), $fc->getBlue(), 0);
            $white = imagecolorallocatealpha($canvas, 255, 255, 255, 0);
            $textCol = imagecolorallocatealpha($canvas, $ftc->getRed(), $ftc->getGreen(), $ftc->getBlue(), 0);

            $this->drawRoundedRect($canvas, 0, 0, $outW, $outH, $radius, $frameCol);
            $innerW = $outW - ($border * 2);
            $innerH = $qrH + ($pad * 2) - $border;
            $this->drawRoundedRect($canvas, $border, $barH, $innerW, $innerH, max(8, $radius - $border), $white);

            imagecopy($canvas, $qrImg, $pad, $barH + $pad - (int) round($border / 2), 0, 0, $qrW, $qrH);
            $this->drawCenteredFrameText($canvas, $frameText, $fontPath, $outW, 0, $barH, $textCol);

            return $canvas;
        }

        if ($frameStyle === 'badge') {
            $pillH = max(42, (int) round($qrW * 0.14));
            $outW = $qrW + ($pad * 2);
            $outH = $qrH + ($pad * 2) + (int) round($pillH * 0.65);
            $canvas = $this->newTransparentCanvas($outW, $outH);

            $frameCol = imagecolorallocatealpha($canvas, $fc->getRed(), $fc->getGreen(), $fc->getBlue(), 0);
            $white = imagecolorallocatealpha($canvas, 255, 255, 255, 0);
            $textCol = imagecolorallocatealpha($canvas, $ftc->getRed(), $ftc->getGreen(), $ftc->getBlue(), 0);

            $boxH = $qrH + ($pad * 2);
            $this->drawRoundedRect($canvas, 0, 0, $outW, $boxH, $radius, $frameCol);
            $this->drawRoundedRect($canvas, $border, $border, $outW - ($border * 2), $boxH - ($border * 2), max(8, $radius - $border), $white);

            imagecopy($canvas, $qrImg, $pad, $pad, 0, 0, $qrW, $qrH);

            $pillW = (int) round($outW * 0.66);
            $pillX = (int) round(($outW - $pillW) / 2);
            $pillY = $boxH - (int) round($pillH * 0.42);
            $this->drawRoundedRect($canvas, $pillX, $pillY, $pillW, $pillH, (int) round($pillH / 2), $frameCol);
            $this->drawCenteredFrameText($canvas, $frameText, $fontPath, $outW, $pillY, $pillH, $textCol, 0.42);

            return $canvas;
        }

        if ($frameStyle === 'polaroid') {
            $outW = $qrW + ($pad * 2);
            $outH = $qrH + ($pad * 2) + $barH;
            $canvas = $this->newTransparentCanvas($outW, $outH);

            $borderCol = imagecolorallocatealpha($canvas, 226, 232, 240, 0);
            $white = imagecolorallocatealpha($canvas, 255, 255, 255, 0);
            $frameCol = imagecolorallocatealpha($canvas, $fc->getRed(), $fc->getGreen(), $fc->getBlue(), 0);

            $this->drawRoundedRect($canvas, 0, 0, $outW, $outH, $radius, $borderCol);
            $this->drawRoundedRect($canvas, 3, 3, $outW - 6, $outH - 6, max(6, $radius - 3), $white);

            imagecopy($canvas, $qrImg, $pad, $pad, 0, 0, $qrW, $qrH);
            $this->drawCenteredFrameText($canvas, $frameText, $fontPath, $outW, $qrH + ($pad * 2) - (int) round($pad * 0.35), $barH, $frameCol);

            return $canvas;
        }

        if ($frameStyle === 'tooltip_top') {
            $arrowH = max(14, (int) round($qrW * 0.04));
            $bubbleH = $barH;
            $boxH = $qrH + ($pad * 2);
            $outW = $qrW + ($pad * 2);
            $outH = $bubbleH + $arrowH + $boxH;
            $canvas = $this->newTransparentCanvas($outW, $outH);

            $frameCol = imagecolorallocatealpha($canvas, $fc->getRed(), $fc->getGreen(), $fc->getBlue(), 0);
            $white = imagecolorallocatealpha($canvas, 255, 255, 255, 0);
            $textCol = imagecolorallocatealpha($canvas, $ftc->getRed(), $ftc->getGreen(), $ftc->getBlue(), 0);

            // Top speech bubble + downward pointer
            $this->drawRoundedRect($canvas, 0, 0, $outW, $bubbleH, $radius, $frameCol);
            $cx = (int) round($outW / 2);
            imagefilledpolygon($canvas, [
                $cx - $arrowH, $bubbleH - 1,
                $cx + $arrowH, $bubbleH - 1,
                $cx, $bubbleH + $arrowH,
            ], $frameCol);
            $this->drawCenteredFrameText($canvas, $frameText, $fontPath, $outW, 0, $bubbleH, $textCol);

            // QR container below
            $boxY = $bubbleH + $arrowH;
            $this->drawRoundedRect($canvas, 0, $boxY, $outW, $boxH, $radius, $frameCol);
            $this->drawRoundedRect($canvas, $border, $boxY + $border, $outW - $border * 2, $boxH - $border * 2, max(8, $radius - $border), $white);
            imagecopy($canvas, $qrImg, $pad, $boxY + $pad, 0, 0, $qrW, $qrH);

            return $canvas;
        }

        if ($frameStyle === 'tooltip_bottom') {
            $arrowH = max(14, (int) round($qrW * 0.04));
            $bubbleH = $barH;
            $boxH = $qrH + ($pad * 2);
            $outW = $qrW + ($pad * 2);
            $outH = $boxH + $arrowH + $bubbleH;
            $canvas = $this->newTransparentCanvas($outW, $outH);

            $frameCol = imagecolorallocatealpha($canvas, $fc->getRed(), $fc->getGreen(), $fc->getBlue(), 0);
            $white = imagecolorallocatealpha($canvas, 255, 255, 255, 0);
            $textCol = imagecolorallocatealpha($canvas, $ftc->getRed(), $ftc->getGreen(), $ftc->getBlue(), 0);

            // QR container above
            $this->drawRoundedRect($canvas, 0, 0, $outW, $boxH, $radius, $frameCol);
            $this->drawRoundedRect($canvas, $border, $border, $outW - $border * 2, $boxH - $border * 2, max(8, $radius - $border), $white);
            imagecopy($canvas, $qrImg, $pad, $pad, 0, 0, $qrW, $qrH);

            // Bottom speech bubble + upward pointer
            $bubY = $boxH + $arrowH;
            $cx = (int) round($outW / 2);
            imagefilledpolygon($canvas, [
                $cx - $arrowH, $bubY + 1,
                $cx + $arrowH, $bubY + 1,
                $cx, $boxH,
            ], $frameCol);
            $this->drawRoundedRect($canvas, 0, $bubY, $outW, $bubbleH, $radius, $frameCol);
            $this->drawCenteredFrameText($canvas, $frameText, $fontPath, $outW, $bubY, $bubbleH, $textCol);

            return $canvas;
        }

        if ($frameStyle === 'ribbon') {
            $ribbonH = max(46, (int) round($qrW * 0.15));
            $notch = (int) round($ribbonH * 0.35);
            $boxW = $qrW + ($pad * 2);
            $boxH = $qrH + ($pad * 2);
            $outW = $boxW + ($notch * 2);
            $outH = $boxH + (int) round($ribbonH * 0.85);
            $canvas = $this->newTransparentCanvas($outW, $outH);

            $frameCol = imagecolorallocatealpha($canvas, $fc->getRed(), $fc->getGreen(), $fc->getBlue(), 0);
            $white = imagecolorallocatealpha($canvas, 255, 255, 255, 0);
            $textCol = imagecolorallocatealpha($canvas, $ftc->getRed(), $ftc->getGreen(), $ftc->getBlue(), 0);

            // QR card centered
            $this->drawRoundedRect($canvas, $notch, 0, $boxW, $boxH, $radius, $frameCol);
            $this->drawRoundedRect($canvas, $notch + $border, $border, $boxW - $border * 2, $boxH - $border * 2, max(8, $radius - $border), $white);
            imagecopy($canvas, $qrImg, $notch + $pad, $pad, 0, 0, $qrW, $qrH);

            // Notched ribbon banner across bottom
            $ry = $boxH - (int) round($ribbonH * 0.25);
            $ryMid = $ry + (int) round($ribbonH / 2);
            $ryBot = $ry + $ribbonH;
            imagefilledpolygon($canvas, [
                0, $ry,
                $outW - 1, $ry,
                $outW - 1 - $notch, $ryMid,
                $outW - 1, $ryBot,
                0, $ryBot,
                $notch, $ryMid,
            ], $frameCol);
            $this->drawCenteredFrameText($canvas, $frameText, $fontPath, $outW, $ry, $ribbonH, $textCol, 0.42);

            return $canvas;
        }

        if ($frameStyle === 'ticket') {
            $outW = $qrW + ($pad * 2);
            $tearY = $qrH + ($pad * 2);
            $outH = $tearY + $barH;
            $canvas = $this->newTransparentCanvas($outW, $outH);

            $frameCol = imagecolorallocatealpha($canvas, $fc->getRed(), $fc->getGreen(), $fc->getBlue(), 0);
            $white = imagecolorallocatealpha($canvas, 255, 255, 255, 0);
            $textCol = imagecolorallocatealpha($canvas, $ftc->getRed(), $ftc->getGreen(), $ftc->getBlue(), 0);
            $clear = imagecolorallocatealpha($canvas, 255, 255, 255, 127);

            // Outer ticket body
            $this->drawRoundedRect($canvas, 0, 0, $outW, $outH, $radius, $frameCol);
            $this->drawRoundedRect($canvas, $border, $border, $outW - $border * 2, $tearY - $border * 2, max(8, $radius - $border), $white);
            imagecopy($canvas, $qrImg, $pad, $pad, 0, 0, $qrW, $qrH);

            // Dashed tear line
            $dashW = max(10, (int) round($qrW * 0.03));
            $gapW = max(8, (int) round($qrW * 0.025));
            for ($dx = $pad; $dx < $outW - $pad; $dx += $dashW + $gapW) {
                imagefilledrectangle($canvas, $dx, $tearY - 2, min($outW - $pad, $dx + $dashW), $tearY + 2, $white);
            }

            // Left & right semi-circle cutouts
            $cutD = max(24, (int) round($qrW * 0.08));
            imagealphablending($canvas, false);
            imagefilledellipse($canvas, 0, $tearY, $cutD, $cutD, $clear);
            imagefilledellipse($canvas, $outW - 1, $tearY, $cutD, $cutD, $clear);
            imagealphablending($canvas, true);

            $this->drawCenteredFrameText($canvas, $frameText, $fontPath, $outW, $tearY, $barH, $textCol);

            return $canvas;
        }

        if ($frameStyle === 'phone') {
            $bezel = max(14, (int) round($qrW * 0.045));
            $topBar = max(34, (int) round($qrW * 0.10));
            $botBar = max(44, (int) round($qrW * 0.14));
            $outW = $qrW + ($pad * 2) + ($bezel * 2);
            $outH = $topBar + $qrH + ($pad * 2) + $botBar + $bezel;
            $phoneR = max(28, (int) round($qrW * 0.10));
            $canvas = $this->newTransparentCanvas($outW, $outH);

            $frameCol = imagecolorallocatealpha($canvas, $fc->getRed(), $fc->getGreen(), $fc->getBlue(), 0);
            $white = imagecolorallocatealpha($canvas, 255, 255, 255, 0);
            $textCol = imagecolorallocatealpha($canvas, $ftc->getRed(), $ftc->getGreen(), $ftc->getBlue(), 0);

            // Outer phone shell
            $this->drawRoundedRect($canvas, 0, 0, $outW, $outH, $phoneR, $frameCol);

            // Speaker pill in top bezel
            $spkW = (int) round($outW * 0.22);
            $spkH = max(6, (int) round($topBar * 0.22));
            $this->drawRoundedRect($canvas, (int) round(($outW - $spkW) / 2), (int) round(($topBar - $spkH) / 2), $spkW, $spkH, (int) round($spkH / 2), $textCol);

            // Inner white screen
            $scrX = $bezel;
            $scrY = $topBar;
            $scrW = $outW - ($bezel * 2);
            $scrH = $qrH + ($pad * 2);
            $this->drawRoundedRect($canvas, $scrX, $scrY, $scrW, $scrH, max(12, $phoneR - $bezel), $white);
            imagecopy($canvas, $qrImg, $scrX + $pad, $scrY + $pad, 0, 0, $qrW, $qrH);

            // Bottom label text inside chin
            $this->drawCenteredFrameText($canvas, $frameText, $fontPath, $outW, $scrY + $scrH, $botBar, $textCol, 0.42);

            return $canvas;
        }

        if ($frameStyle === 'luxury') {
            $outerPad = max(24, (int) round($qrW * 0.08));
            $outW = $qrW + ($outerPad * 2);
            $outH = $qrH + ($outerPad * 2) + $barH;
            $canvas = $this->newTransparentCanvas($outW, $outH);

            $frameCol = imagecolorallocatealpha($canvas, $fc->getRed(), $fc->getGreen(), $fc->getBlue(), 0);
            $white = imagecolorallocatealpha($canvas, 255, 255, 255, 0);

            // Clean white base
            $this->drawRoundedRect($canvas, 0, 0, $outW, $outH, $radius, $white);
            // Outer thick border
            $this->drawRoundedRect($canvas, 0, 0, $outW, $outH, $radius, $frameCol);
            $this->drawRoundedRect($canvas, $border, $border, $outW - $border * 2, $outH - $border * 2, max(8, $radius - $border), $white);
            // Inner thin hairline border
            $inGap = $border + max(6, (int) round($qrW * 0.018));
            $thin = max(2, (int) round($border * 0.4));
            $this->drawRoundedRect($canvas, $inGap, $inGap, $outW - $inGap * 2, $outH - $inGap * 2, max(6, $radius - $inGap), $frameCol);
            $this->drawRoundedRect($canvas, $inGap + $thin, $inGap + $thin, $outW - ($inGap + $thin) * 2, $outH - ($inGap + $thin) * 2, max(4, $radius - $inGap - $thin), $white);

            imagecopy($canvas, $qrImg, $outerPad, $outerPad, 0, 0, $qrW, $qrH);
            $this->drawCenteredFrameText($canvas, $frameText, $fontPath, $outW, $qrH + $outerPad + (int) round($outerPad * 0.4), $barH, $frameCol, 0.40);

            return $canvas;
        }

        if ($frameStyle === 'dashed') {
            $pillH = max(42, (int) round($qrW * 0.14));
            $boxH = $qrH + ($pad * 2);
            $outW = $qrW + ($pad * 2);
            $outH = $boxH + (int) round($pillH * 0.65);
            $canvas = $this->newTransparentCanvas($outW, $outH);

            $frameCol = imagecolorallocatealpha($canvas, $fc->getRed(), $fc->getGreen(), $fc->getBlue(), 0);
            $white = imagecolorallocatealpha($canvas, 255, 255, 255, 0);
            $textCol = imagecolorallocatealpha($canvas, $ftc->getRed(), $ftc->getGreen(), $ftc->getBlue(), 0);

            $this->drawRoundedRect($canvas, 0, 0, $outW, $boxH, $radius, $white);

            // Dashed border around box
            $inset = max(6, (int) round($border * 1.1));
            $dash = max(14, (int) round($qrW * 0.04));
            $gap = max(10, (int) round($qrW * 0.03));
            $thick = max(4, (int) round($border * 0.85));

            for ($x = $inset + $radius; $x < $outW - $inset - $radius; $x += $dash + $gap) {
                $x2 = min($outW - $inset - $radius, $x + $dash);
                imagefilledrectangle($canvas, $x, $inset, $x2, $inset + $thick, $frameCol);
                imagefilledrectangle($canvas, $x, $boxH - $inset - $thick, $x2, $boxH - $inset, $frameCol);
            }
            for ($y = $inset + $radius; $y < $boxH - $inset - $radius; $y += $dash + $gap) {
                $y2 = min($boxH - $inset - $radius, $y + $dash);
                imagefilledrectangle($canvas, $inset, $y, $inset + $thick, $y2, $frameCol);
                imagefilledrectangle($canvas, $outW - $inset - $thick, $y, $outW - $inset, $y2, $frameCol);
            }

            imagecopy($canvas, $qrImg, $pad, $pad, 0, 0, $qrW, $qrH);

            $pillW = (int) round($outW * 0.64);
            $pillX = (int) round(($outW - $pillW) / 2);
            $pillY = $boxH - (int) round($pillH * 0.45);
            $this->drawRoundedRect($canvas, $pillX, $pillY, $pillW, $pillH, (int) round($pillH / 2), $frameCol);
            $this->drawCenteredFrameText($canvas, $frameText, $fontPath, $outW, $pillY, $pillH, $textCol, 0.42);

            return $canvas;
        }

        if ($frameStyle === 'bag') {
            $handleH = max(44, (int) round($qrW * 0.15));
            $outW = $qrW + ($pad * 2);
            $bodyH = $qrH + ($pad * 2) + $barH;
            $outH = $handleH + $bodyH;
            $canvas = $this->newTransparentCanvas($outW, $outH);

            $frameCol = imagecolorallocatealpha($canvas, $fc->getRed(), $fc->getGreen(), $fc->getBlue(), 0);
            $white = imagecolorallocatealpha($canvas, 255, 255, 255, 0);
            $textCol = imagecolorallocatealpha($canvas, $ftc->getRed(), $ftc->getGreen(), $ftc->getBlue(), 0);
            $clear = imagecolorallocatealpha($canvas, 255, 255, 255, 127);

            // Curved handle arch at top
            $hOutW = (int) round($outW * 0.44);
            $hThick = max(10, (int) round($qrW * 0.032));
            $cx = (int) round($outW / 2);
            imagefilledellipse($canvas, $cx, $handleH + (int) round($handleH * 0.2), $hOutW, $handleH * 2, $frameCol);
            imagealphablending($canvas, false);
            imagefilledellipse($canvas, $cx, $handleH + (int) round($handleH * 0.2), $hOutW - $hThick * 2, ($handleH * 2) - $hThick * 2, $clear);
            imagealphablending($canvas, true);

            // Bag body
            $this->drawRoundedRect($canvas, 0, $handleH, $outW, $bodyH, $radius, $frameCol);
            $this->drawRoundedRect($canvas, $border, $handleH + $border, $outW - $border * 2, $qrH + ($pad * 2) - $border, max(8, $radius - $border), $white);
            imagecopy($canvas, $qrImg, $pad, $handleH + $pad, 0, 0, $qrW, $qrH);
            $this->drawCenteredFrameText($canvas, $frameText, $fontPath, $outW, $handleH + $qrH + ($pad * 2), $barH, $textCol);

            return $canvas;
        }

        if ($frameStyle === 'menu_card') {
            $headerH = max(56, (int) round($qrW * 0.18));
            $outW = $qrW + ($pad * 2);
            $outH = $headerH + $qrH + ($pad * 2) + (int) round($pad * 0.5);
            $canvas = $this->newTransparentCanvas($outW, $outH);

            $frameCol = imagecolorallocatealpha($canvas, $fc->getRed(), $fc->getGreen(), $fc->getBlue(), 0);
            $white = imagecolorallocatealpha($canvas, 255, 255, 255, 0);
            $textCol = imagecolorallocatealpha($canvas, $ftc->getRed(), $ftc->getGreen(), $ftc->getBlue(), 0);

            // Card base with colored border
            $this->drawRoundedRect($canvas, 0, 0, $outW, $outH, $radius, $frameCol);
            $this->drawRoundedRect($canvas, $border, $border, $outW - $border * 2, $outH - $border * 2, max(8, $radius - $border), $white);

            // Colored top header band
            $this->drawRoundedRect($canvas, 0, 0, $outW, $headerH, $radius, $frameCol);
            imagefilledrectangle($canvas, 0, (int) round($headerH / 2), $outW - 1, $headerH, $frameCol);

            // Decorative subtle accent underline
            $lineW = (int) round($outW * 0.28);
            imagefilledrectangle($canvas, (int) round(($outW - $lineW) / 2), $headerH - max(6, (int) round($border * 1.1)), (int) round(($outW + $lineW) / 2), $headerH - max(3, (int) round($border * 0.5)), $textCol);

            $this->drawCenteredFrameText($canvas, $frameText, $fontPath, $outW, 0, $headerH - 4, $textCol, 0.40);
            imagecopy($canvas, $qrImg, $pad, $headerH + $pad, 0, 0, $qrW, $qrH);

            return $canvas;
        }

        if ($frameStyle === 'side_bar') {
            $sideW = max(120, (int) round($qrW * 0.34));
            $outW = $sideW + $qrW + ($pad * 2);
            $outH = $qrH + ($pad * 2);
            $canvas = $this->newTransparentCanvas($outW, $outH);

            $frameCol = imagecolorallocatealpha($canvas, $fc->getRed(), $fc->getGreen(), $fc->getBlue(), 0);
            $white = imagecolorallocatealpha($canvas, 255, 255, 255, 0);
            $textCol = imagecolorallocatealpha($canvas, $ftc->getRed(), $ftc->getGreen(), $ftc->getBlue(), 0);

            $this->drawRoundedRect($canvas, 0, 0, $outW, $outH, $radius, $frameCol);
            $this->drawRoundedRect($canvas, $sideW, $border, $outW - $sideW - $border, $outH - $border * 2, max(8, $radius - $border), $white);
            imagecopy($canvas, $qrImg, $sideW + $pad, $pad, 0, 0, $qrW, $qrH);

            // Rotated 90-degree vertical text inside left side strip
            if (is_file($fontPath)) {
                $maxH = $outH * 0.78;
                $fontSize = max(14, $sideW * 0.28);
                while ($fontSize > 10) {
                    $bbox = imagettfbbox($fontSize, 0, $fontPath, $frameText);
                    if (abs($bbox[2] - $bbox[0]) <= $maxH) {
                        break;
                    }
                    $fontSize -= 2;
                }
                $bbox = imagettfbbox($fontSize, 0, $fontPath, $frameText);
                $textW = abs($bbox[2] - $bbox[0]);
                $textH = abs($bbox[7] - $bbox[1]);
                $tx = (int) round(($sideW + $textH) / 2);
                $ty = (int) round(($outH + $textW) / 2);
                imagettftext($canvas, $fontSize, 90, $tx, $ty, $textCol, $fontPath, $frameText);
            }

            return $canvas;
        }

        // 'bracket' — modern viewfinder corner brackets + bottom pill
        $pillH = max(42, (int) round($qrW * 0.14));
        $gap = max(14, (int) round($qrW * 0.04));
        $outW = $qrW + ($pad * 2);
        $outH = $qrH + ($pad * 2) + $gap + $pillH;
        $canvas = $this->newTransparentCanvas($outW, $outH);

        $white = imagecolorallocatealpha($canvas, 255, 255, 255, 0);
        $frameCol = imagecolorallocatealpha($canvas, $fc->getRed(), $fc->getGreen(), $fc->getBlue(), 0);
        $textCol = imagecolorallocatealpha($canvas, $ftc->getRed(), $ftc->getGreen(), $ftc->getBlue(), 0);

        $boxH = $qrH + ($pad * 2);
        $this->drawRoundedRect($canvas, 0, 0, $outW, $outH, $radius, $white);

        // Draw 4 thick L-brackets
        $arm = (int) round($outW * 0.16);
        $thick = max(6, (int) round($qrW * 0.02));
        $inset = max(8, (int) round($pad * 0.35));

        // Top-left
        imagefilledrectangle($canvas, $inset, $inset, $inset + $arm, $inset + $thick, $frameCol);
        imagefilledrectangle($canvas, $inset, $inset, $inset + $thick, $inset + $arm, $frameCol);
        // Top-right
        imagefilledrectangle($canvas, $outW - $inset - $arm, $inset, $outW - $inset, $inset + $thick, $frameCol);
        imagefilledrectangle($canvas, $outW - $inset - $thick, $inset, $outW - $inset, $inset + $arm, $frameCol);
        // Bottom-left
        imagefilledrectangle($canvas, $inset, $boxH - $inset - $thick, $inset + $arm, $boxH - $inset, $frameCol);
        imagefilledrectangle($canvas, $inset, $boxH - $inset - $arm, $inset + $thick, $boxH - $inset, $frameCol);
        // Bottom-right
        imagefilledrectangle($canvas, $outW - $inset - $arm, $boxH - $inset - $thick, $outW - $inset, $boxH - $inset, $frameCol);
        imagefilledrectangle($canvas, $outW - $inset - $thick, $boxH - $inset - $arm, $outW - $inset, $boxH - $inset, $frameCol);

        imagecopy($canvas, $qrImg, $pad, $pad, 0, 0, $qrW, $qrH);

        $pillW = (int) round($outW * 0.68);
        $pillX = (int) round(($outW - $pillW) / 2);
        $pillY = $boxH + (int) round($gap * 0.4);
        $this->drawRoundedRect($canvas, $pillX, $pillY, $pillW, $pillH, (int) round($pillH / 2), $frameCol);
        $this->drawCenteredFrameText($canvas, $frameText, $fontPath, $outW, $pillY, $pillH, $textCol, 0.42);

        return $canvas;
    }

    protected function drawCenteredFrameText($canvas, string $text, string $fontPath, int $canvasW, int $barY, int $barH, int $color, float $sizeRatio = 0.44): void
    {
        if (! is_file($fontPath) || trim($text) === '') {
            return;
        }

        $maxW = $canvasW * 0.82;
        $fontSize = max(12, $barH * $sizeRatio);

        // Shrink font if text is long so it never overflows
        while ($fontSize > 10) {
            $bbox = imagettfbbox($fontSize, 0, $fontPath, $text);
            $textW = abs($bbox[2] - $bbox[0]);
            if ($textW <= $maxW) {
                break;
            }
            $fontSize -= 2;
        }

        $bbox = imagettfbbox($fontSize, 0, $fontPath, $text);
        $textW = abs($bbox[2] - $bbox[0]);
        $textH = abs($bbox[7] - $bbox[1]);

        $tx = (int) round(($canvasW - $textW) / 2);
        $ty = (int) round($barY + (($barH + $textH) / 2) - 2);

        imagettftext($canvas, $fontSize, 0, $tx, $ty, $color, $fontPath, $text);
    }

    protected function compositeOnBackgroundImage($qrImg, string $bgImagePath, array $options)
    {
        $info = @getimagesize($bgImagePath);
        if (! $info) {
            return null;
        }

        $srcW = $info[0];
        $srcH = $info[1];

        $targetMax = max(800, min(2000, (int) ($options['bgMaxDimension'] ?? 1200)));
        $scaleRatio = min(1.0, $targetMax / max($srcW, $srcH));
        $bgW = max(1, (int) round($srcW * $scaleRatio));
        $bgH = max(1, (int) round($srcH * $scaleRatio));

        $canvas = $this->newTransparentCanvas($bgW, $bgH);
        $baseTransparent = (bool) ($options['bgImgTransparentBase'] ?? false);
        if (! $baseTransparent) {
            $baseCol = $options['bgImgBaseColor'] ?? new Color(255, 255, 255);
            $fill = imagecolorallocatealpha($canvas, $baseCol->getRed(), $baseCol->getGreen(), $baseCol->getBlue(), 0);
            imagefilledrectangle($canvas, 0, 0, $bgW - 1, $bgH - 1, $fill);
        }

        $this->drawTransformedBgImage($canvas, $bgImagePath, $bgW, $bgH, $options);
        $this->placeTransformedQrOnCanvas($canvas, $qrImg, $bgW, $bgH, $options);

        return $canvas;
    }

    protected function compositeOnCustomCanvas($qrImg, array $options)
    {
        $reqW = max(300, min(2500, (int) ($options['canvasWidth'] ?? 1080)));
        $reqH = max(300, min(2500, (int) ($options['canvasHeight'] ?? 1080)));

        $maxDim = max(800, min(2500, (int) ($options['bgMaxDimension'] ?? 2000)));
        $ratio = min(1.0, $maxDim / max($reqW, $reqH));
        $bgW = max(1, (int) round($reqW * $ratio));
        $bgH = max(1, (int) round($reqH * $ratio));

        $canvas = imagecreatetruecolor($bgW, $bgH);
        imagealphablending($canvas, true);
        imagesavealpha($canvas, true);

        $c1 = $options['canvasColor1'] ?? new Color(15, 23, 42);
        $c2 = $options['canvasColor2'] ?? new Color(49, 46, 129);
        $fillType = $options['canvasFillType'] ?? 'solid';

        if ($fillType === 'image' && ! empty($options['bgImagePath']) && is_file($options['bgImagePath'])) {
            $baseTransparent = (bool) ($options['bgImgTransparentBase'] ?? false);
            if ($baseTransparent) {
                imagedestroy($canvas);
                $canvas = $this->newTransparentCanvas($bgW, $bgH);
            } else {
                $baseCol = $options['bgImgBaseColor'] ?? new Color(255, 255, 255);
                $solid = imagecolorallocatealpha($canvas, $baseCol->getRed(), $baseCol->getGreen(), $baseCol->getBlue(), 0);
                imagefilledrectangle($canvas, 0, 0, $bgW - 1, $bgH - 1, $solid);
            }
            $this->drawTransformedBgImage($canvas, $options['bgImagePath'], $bgW, $bgH, $options);
        } elseif ($fillType === 'gradient') {
            $r1 = $c1->getRed();
            $g1 = $c1->getGreen();
            $b1 = $c1->getBlue();
            $r2 = $c2->getRed();
            $g2 = $c2->getGreen();
            $b2 = $c2->getBlue();

            for ($y = 0; $y < $bgH; $y++) {
                $t = $bgH > 1 ? ($y / ($bgH - 1)) : 0;
                $r = (int) round($r1 + ($r2 - $r1) * $t);
                $g = (int) round($g1 + ($g2 - $g1) * $t);
                $b = (int) round($b1 + ($b2 - $b1) * $t);
                $lineCol = imagecolorallocate($canvas, $r, $g, $b);
                imageline($canvas, 0, $y, $bgW - 1, $y, $lineCol);
            }
        } else {
            $solid = imagecolorallocate($canvas, $c1->getRed(), $c1->getGreen(), $c1->getBlue());
            imagefilledrectangle($canvas, 0, 0, $bgW - 1, $bgH - 1, $solid);
        }

        $this->placeTransformedQrOnCanvas($canvas, $qrImg, $bgW, $bgH, $options);

        return $canvas;
    }

    protected function drawTransformedBgImage($canvas, string $bgImagePath, int $bgW, int $bgH, array $options): void
    {
        $info = @getimagesize($bgImagePath);
        if (! $info) {
            return;
        }

        $bgSrc = match ($info[2]) {
            IMAGETYPE_PNG => @imagecreatefrompng($bgImagePath),
            IMAGETYPE_JPEG => @imagecreatefromjpeg($bgImagePath),
            IMAGETYPE_WEBP => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($bgImagePath) : null,
            default => null,
        };

        if (! $bgSrc) {
            return;
        }

        $srcW = imagesx($bgSrc);
        $srcH = imagesy($bgSrc);

        $bgScale = max(50.0, min(300.0, (float) ($options['bgImgScale'] ?? 100.0))) / 100.0;
        $offsetX = (float) ($options['bgImgOffsetX'] ?? 0.0);
        $offsetY = (float) ($options['bgImgOffsetY'] ?? 0.0);

        // Base cover scale fills the canvas; multiplied by user's interactive bgImgScale
        $coverScale = max($bgW / max(1, $srcW), $bgH / max(1, $srcH)) * $bgScale;
        $dstW = (int) round($srcW * $coverScale);
        $dstH = (int) round($srcH * $coverScale);

        $dstX = (int) round(($bgW - $dstW) / 2 + ($bgW * ($offsetX / 100.0)));
        $dstY = (int) round(($bgH - $dstH) / 2 + ($bgH * ($offsetY / 100.0)));

        $opacity = max(10, min(100, (int) ($options['bgImgOpacity'] ?? 100)));
        $blur = max(0, min(12, (int) ($options['bgImgBlur'] ?? 0)));
        $overlay = max(0, min(80, (int) ($options['bgImgOverlay'] ?? 0)));
        $baseTransparent = (bool) ($options['bgImgTransparentBase'] ?? false);

        // Render transformed background into a temp buffer so we can blur & opacity-blend cleanly
        $layer = $this->newTransparentCanvas($bgW, $bgH);
        if (! $baseTransparent) {
            $baseCol = $options['bgImgBaseColor'] ?? new Color(255, 255, 255);
            $baseFill = imagecolorallocatealpha($layer, $baseCol->getRed(), $baseCol->getGreen(), $baseCol->getBlue(), 0);
            imagefilledrectangle($layer, 0, 0, $bgW - 1, $bgH - 1, $baseFill);
        }
        imagecopyresampled($layer, $bgSrc, $dstX, $dstY, 0, 0, $dstW, $dstH, $srcW, $srcH);
        imagedestroy($bgSrc);

        if ($blur > 0) {
            $smallW = max(60, (int) round($bgW / 3));
            $smallH = max(60, (int) round($bgH / 3));
            $tmpBlur = imagecreatetruecolor($smallW, $smallH);
            imagecopyresampled($tmpBlur, $layer, 0, 0, 0, 0, $smallW, $smallH, $bgW, $bgH);
            $passes = min(15, $blur * 2);
            for ($i = 0; $i < $passes; $i++) {
                imagefilter($tmpBlur, IMG_FILTER_GAUSSIAN_BLUR);
            }
            imagecopyresampled($layer, $tmpBlur, 0, 0, 0, 0, $bgW, $bgH, $smallW, $smallH);
            imagedestroy($tmpBlur);
        }

        if ($opacity < 100) {
            if ($baseTransparent) {
                // Apply true alpha transparency to each pixel so PNG exports cleanly with alpha!
                $alphaAdd = (int) round((1 - ($opacity / 100)) * 127);
                imagealphablending($layer, false);
                imagesavealpha($layer, true);
                imagefilter($layer, IMG_FILTER_COLORIZE, 0, 0, 0, $alphaAdd);
                imagealphablending($canvas, true);
                imagecopy($canvas, $layer, 0, 0, 0, 0, $bgW, $bgH);
            } else {
                imagecopymerge($canvas, $layer, 0, 0, 0, 0, $bgW, $bgH, $opacity);
            }
        } else {
            imagecopy($canvas, $layer, 0, 0, 0, 0, $bgW, $bgH);
        }
        imagedestroy($layer);

        if ($overlay > 0) {
            $overlayAlpha = (int) round((1 - ($overlay / 100)) * 127);
            $tint = imagecolorallocatealpha($canvas, 0, 0, 0, max(0, min(127, $overlayAlpha)));
            imagefilledrectangle($canvas, 0, 0, $bgW - 1, $bgH - 1, $tint);
        }
    }

    protected function placeTransformedQrOnCanvas($canvas, $qrImg, int $bgW, int $bgH, array $options): void
    {
        $qrW = imagesx($qrImg);
        $qrH = imagesy($qrImg);

        $scalePercent = max(15, min(95, (int) ($options['bgQrScale'] ?? 45)));
        $shorterSide = min($bgW, $bgH);
        $drawW = (int) round($shorterSide * ($scalePercent / 100));
        $drawH = (int) round($drawW * ($qrH / max(1, $qrW)));

        if ($drawH > $bgH * 0.95) {
            $drawH = (int) round($bgH * 0.95);
            $drawW = (int) round($drawH * ($qrW / max(1, $qrH)));
        }

        $cardBackdrop = (bool) ($options['bgQrCardBackdrop'] ?? true);
        $hasFrame = ($options['frameStyle'] ?? 'none') !== 'none';

        // Build QR sprite (optionally with rounded white card) so rotation rotates both cleanly
        if ($cardBackdrop && ! $hasFrame) {
            $cardPad = max(10, (int) round($drawW * 0.055));
            $cardR = max(12, (int) round($drawW * 0.06));
            $spriteW = $drawW + $cardPad * 2;
            $spriteH = $drawH + $cardPad * 2;
            $sprite = $this->newTransparentCanvas($spriteW, $spriteH);
            $whiteCard = imagecolorallocatealpha($sprite, 255, 255, 255, 4);
            $this->drawRoundedRect($sprite, 0, 0, $spriteW, $spriteH, $cardR, $whiteCard);
            imagecopyresampled($sprite, $qrImg, $cardPad, $cardPad, 0, 0, $drawW, $drawH, $qrW, $qrH);
        } else {
            $spriteW = $drawW;
            $spriteH = $drawH;
            $sprite = $this->newTransparentCanvas($spriteW, $spriteH);
            imagecopyresampled($sprite, $qrImg, 0, 0, 0, 0, $drawW, $drawH, $qrW, $qrH);
        }

        $rotation = (float) ($options['qrRotation'] ?? 0.0);
        if (abs($rotation) >= 0.5) {
            $clear = imagecolorallocatealpha($sprite, 255, 255, 255, 127);
            $rotated = imagerotate($sprite, -$rotation, $clear);
            if ($rotated) {
                imagealphablending($rotated, true);
                imagesavealpha($rotated, true);
                imagedestroy($sprite);
                $sprite = $rotated;
                $spriteW = imagesx($sprite);
                $spriteH = imagesy($sprite);
            }
        }

        $centerX = $bgW * (max(0.0, min(100.0, (float) ($options['qrPosX'] ?? 50.0))) / 100.0);
        $centerY = $bgH * (max(0.0, min(100.0, (float) ($options['qrPosY'] ?? 50.0))) / 100.0);

        $dstX = (int) round($centerX - ($spriteW / 2));
        $dstY = (int) round($centerY - ($spriteH / 2));

        imagecopy($canvas, $sprite, $dstX, $dstY, 0, 0, $spriteW, $spriteH);
        imagedestroy($sprite);
    }

    protected function newTransparentCanvas(int $w, int $h)
    {
        $canvas = imagecreatetruecolor($w, $h);
        imagealphablending($canvas, false);
        imagesavealpha($canvas, true);
        $clear = imagecolorallocatealpha($canvas, 255, 255, 255, 127);
        imagefilledrectangle($canvas, 0, 0, $w, $h, $clear);
        imagealphablending($canvas, true);

        return $canvas;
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

            default:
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

            default:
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

            default:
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

    protected function drawRasterLogo($canvas, string $logoPath, int $canvasW, int $qrH, int $logoSizePercent, bool $whitePadding): void
    {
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
    // Pure Vector SVG Renderer (with Frames & Background Image support)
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

        $qrW = $outerSize;
        $qrH = $outerSize + $labelAreaHeight;

        $fgHex = $options['fgColor']->getHex();
        $bgHex = $options['bgColor']->getHex();
        $transparentBg = (bool) ($options['transparentBg'] ?? false);
        $csHex = $options['cornerSquareColor']->getHex();
        $cdHex = $options['cornerDotColor']->getHex();

        $patternStyle = $options['patternStyle'] ?? 'square';
        $cornerSquareStyle = $options['cornerSquareStyle'] ?? 'square';
        $cornerDotStyle = $options['cornerDotStyle'] ?? 'square';

        $innerSvg = [];
        if (! $transparentBg) {
            $innerSvg[] = sprintf('<rect x="0" y="0" width="%d" height="%d" fill="%s"/>', $qrW, $qrH, $bgHex);
        }

        $fgOpacity = round($options['fgColor']->getOpacity(), 2);
        $innerSvg[] = sprintf('<g fill="%s" fill-opacity="%.2f">', $fgHex, $fgOpacity);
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
                $innerSvg[] = $this->svgModule($x, $y, $bs, $patternStyle);
            }
        }
        $innerSvg[] = '</g>';

        $innerSvg[] = sprintf('<g opacity="%.2f">', $fgOpacity);
        foreach ($this->finderOrigins($count) as [$fRow, $fCol]) {
            $fx = $marginLeft + ($fCol * $bs);
            $fy = $marginLeft + ($fRow * $bs);
            $innerSvg[] = $this->svgCornerSquare($fx, $fy, $bs, $cornerSquareStyle, $csHex);
            $innerSvg[] = $this->svgCornerDot($fx + 2 * $bs, $fy + 2 * $bs, $bs * 3, $cornerDotStyle, $cdHex);
        }
        $innerSvg[] = '</g>';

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
                $lx = ($qrW - $targetW) / 2;
                $ly = ($outerSize - $targetH) / 2;

                if (! empty($options['logoWhitePadding'])) {
                    $pad = max($targetW, $targetH) * 0.14;
                    $r = max($targetW, $targetH) * 0.16;
                    $innerSvg[] = sprintf(
                        '<rect x="%.2f" y="%.2f" width="%.2f" height="%.2f" rx="%.2f" fill="#ffffff"/>',
                        $lx - $pad,
                        $ly - $pad,
                        $targetW + $pad * 2,
                        $targetH + $pad * 2,
                        $r
                    );
                }

                $innerSvg[] = sprintf(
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
                'right' => $qrW - $marginLeft,
                default => $qrW / 2,
            };
            $ty = $outerSize + ($labelAreaHeight * 0.62);

            $innerSvg[] = sprintf(
                '<text x="%.2f" y="%.2f" text-anchor="%s" font-family="\'Open Sans\', \'Outfit\', sans-serif" font-size="%d" font-weight="600" fill="%s">%s</text>',
                $tx,
                $ty,
                $anchor,
                $labelFontSize,
                $lblHex,
                htmlspecialchars($labelText, ENT_XML1 | ENT_QUOTES, 'UTF-8')
            );
        }

        $contentSvg = implode("\n", $innerSvg);
        $finalW = $qrW;
        $finalH = $qrH;

        // Wrap in Predefined Frame (SVG)
        $frameStyle = $options['frameStyle'] ?? 'none';
        if ($frameStyle !== 'none') {
            [$contentSvg, $finalW, $finalH] = $this->wrapSvgInFrame($contentSvg, $qrW, $qrH, $frameStyle, $options);
        }

        // Composite onto Custom Canvas OR Background Image (SVG) with exact free-transform
        $bgMode = $options['bgMode'] ?? 'none';
        $bgImagePath = $options['bgImagePath'] ?? null;

        if ($bgMode === 'canvas' || ($bgMode === 'image' && $bgImagePath && is_file($bgImagePath))) {
            $bgW = max(300, min(2500, (int) ($options['canvasWidth'] ?? 1080)));
            $bgH = max(300, min(2500, (int) ($options['canvasHeight'] ?? 1080)));
            $c1Hex = ($options['canvasColor1'] ?? new Color(15, 23, 42))->getHex();
            $c2Hex = ($options['canvasColor2'] ?? new Color(49, 46, 129))->getHex();
            $fillType = $bgMode === 'image' ? 'image' : ($options['canvasFillType'] ?? 'solid');

            if ($bgMode === 'image' && $bgImagePath && is_file($bgImagePath)) {
                $info = @getimagesize($bgImagePath);
                if ($info) {
                    $bgW = $info[0];
                    $bgH = $info[1];
                }
            }

            $bgScale = max(50.0, min(300.0, (float) ($options['bgImgScale'] ?? 100.0))) / 100.0;
            $bgOx = $bgW * ((float) ($options['bgImgOffsetX'] ?? 0.0) / 100.0);
            $bgOy = $bgH * ((float) ($options['bgImgOffsetY'] ?? 0.0) / 100.0);

            if ($fillType === 'image' && $bgImagePath && is_file($bgImagePath)) {
                $imgInfo = @getimagesize($bgImagePath);
                $imgMime = $imgInfo['mime'] ?? 'image/png';
                $imgB64 = base64_encode((string) file_get_contents($bgImagePath));
                $bgOpacity = round(max(10, min(100, (int) ($options['bgImgOpacity'] ?? 100))) / 100, 2);
                $bgBlur = max(0, min(12, (int) ($options['bgImgBlur'] ?? 0)));
                $bgOverlay = round(max(0, min(80, (int) ($options['bgImgOverlay'] ?? 0))) / 100, 2);
                $blurDef = $bgBlur > 0 ? sprintf('<defs><filter id="bgImgBlur"><feGaussianBlur stdDeviation="%d"/></filter></defs>', $bgBlur) : '';
                $blurAttr = $bgBlur > 0 ? ' filter="url(#bgImgBlur)"' : '';
                $overlayRect = $bgOverlay > 0 ? sprintf('<rect x="0" y="0" width="%d" height="%d" fill="#000000" fill-opacity="%.2f"/>', $bgW, $bgH, $bgOverlay) : '';
                $baseTransparent = (bool) ($options['bgImgTransparentBase'] ?? false);
                $baseHex = ($options['bgImgBaseColor'] ?? new Color(255, 255, 255))->getHex();
                $baseRectSvg = $baseTransparent ? '' : sprintf('<rect x="0" y="0" width="%d" height="%d" fill="%s"/>', $bgW, $bgH, $baseHex);
                $bgRect = sprintf(
                    '%s%s<g opacity="%.2f"%s transform="translate(%.2f, %.2f) translate(%.2f, %.2f) scale(%.4f) translate(%.2f, %.2f)"><image x="0" y="0" width="%d" height="%d" href="data:%s;base64,%s" preserveAspectRatio="xMidYMid slice"/></g>%s',
                    $blurDef,
                    $baseRectSvg,
                    $bgOpacity, $blurAttr,
                    $bgOx, $bgOy, $bgW / 2, $bgH / 2, $bgScale, -($bgW / 2), -($bgH / 2),
                    $bgW, $bgH, $imgMime, $imgB64,
                    $overlayRect
                );
            } elseif ($fillType === 'gradient') {
                $bgRect = sprintf('<defs><linearGradient id="canvasBgGrad" x1="0" y1="0" x2="0" y2="1"><stop offset="0%%" stop-color="%s"/><stop offset="100%%" stop-color="%s"/></linearGradient></defs><rect x="0" y="0" width="%d" height="%d" fill="url(#canvasBgGrad)"/>', $c1Hex, $c2Hex, $bgW, $bgH);
            } else {
                $bgRect = sprintf('<rect x="0" y="0" width="%d" height="%d" fill="%s"/>', $bgW, $bgH, $c1Hex);
            }

            $scalePercent = max(15, min(95, (int) ($options['bgQrScale'] ?? 45)));
            $shorter = min($bgW, $bgH);
            $drawW = $shorter * ($scalePercent / 100);
            $drawH = $drawW * ($finalH / max(1, $finalW));
            if ($drawH > $bgH * 0.95) {
                $drawH = $bgH * 0.95;
                $drawW = $drawH * ($finalW / max(1, $finalH));
            }

            $cx = $bgW * (max(0.0, min(100.0, (float) ($options['qrPosX'] ?? 50.0))) / 100.0);
            $cy = $bgH * (max(0.0, min(100.0, (float) ($options['qrPosY'] ?? 50.0))) / 100.0);
            $rot = (float) ($options['qrRotation'] ?? 0.0);

            $backdropRect = '';
            if (! empty($options['bgQrCardBackdrop']) && $frameStyle === 'none') {
                $cp = max(10, $drawW * 0.055);
                $cr = max(12, $drawW * 0.06);
                $backdropRect = sprintf(
                    '<rect x="%.2f" y="%.2f" width="%.2f" height="%.2f" rx="%.2f" fill="#ffffff" fill-opacity="0.97"/>',
                    -$drawW / 2 - $cp,
                    -$drawH / 2 - $cp,
                    $drawW + $cp * 2,
                    $drawH + $cp * 2,
                    $cr
                );
            }

            $scaleX = $drawW / max(1, $finalW);
            $scaleY = $drawH / max(1, $finalH);

            return sprintf(
                "<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"%d\" height=\"%d\" viewBox=\"0 0 %d %d\">\n%s\n<g transform=\"translate(%.2f, %.2f) rotate(%.2f)\">\n%s\n<g transform=\"translate(%.2f, %.2f) scale(%.5f, %.5f)\">\n%s\n</g>\n</g>\n</svg>",
                $bgW,
                $bgH,
                $bgW,
                $bgH,
                $bgRect,
                $cx,
                $cy,
                $rot,
                $backdropRect,
                -$drawW / 2,
                -$drawH / 2,
                $scaleX,
                $scaleY,
                $contentSvg
            );
        }

        return sprintf(
            "<svg xmlns=\"http://www.w3.org/2000/svg\" width=\"%d\" height=\"%d\" viewBox=\"0 0 %d %d\">\n%s\n</svg>",
            $finalW,
            $finalH,
            $finalW,
            $finalH,
            $contentSvg
        );
    }

    protected function wrapSvgInFrame(string $innerSvg, int $qrW, int $qrH, string $frameStyle, array $options): array
    {
        $frameText = trim($options['frameText'] ?? 'SCAN ME');
        if ($frameText === '') {
            $frameText = 'SCAN ME';
        }
        $safeText = htmlspecialchars($frameText, ENT_XML1 | ENT_QUOTES, 'UTF-8');

        $fcHex = ($options['frameColor'] ?? new Color(15, 23, 42))->getHex();
        $ftcHex = ($options['frameTextColor'] ?? new Color(255, 255, 255))->getHex();

        $pad = max(18, (int) round($qrW * 0.065));
        $barH = max(48, (int) round($qrW * 0.16));
        $radius = max(16, (int) round($qrW * 0.055));
        $border = max(5, (int) round($qrW * 0.018));
        $fontSize = max(16, (int) round($barH * 0.46));

        if ($frameStyle === 'bottom_banner') {
            $outW = $qrW + $pad * 2;
            $outH = $qrH + $pad * 2 + $barH;
            $svg = sprintf(
                '<rect x="0" y="0" width="%d" height="%d" rx="%d" fill="%s"/>'
                . '<rect x="%d" y="%d" width="%d" height="%d" rx="%d" fill="#ffffff"/>'
                . '<g transform="translate(%d, %d)">%s</g>'
                . '<text x="%.1f" y="%.1f" text-anchor="middle" font-family="\'Open Sans\', \'Outfit\', sans-serif" font-size="%d" font-weight="700" fill="%s">%s</text>',
                $outW, $outH, $radius, $fcHex,
                $border, $border, $outW - $border * 2, $qrH + $pad * 2 - $border, max(8, $radius - $border),
                $pad, $pad, $innerSvg,
                $outW / 2, $qrH + $pad * 2 + $barH * 0.65, $fontSize, $ftcHex, $safeText
            );

            return [$svg, $outW, $outH];
        }

        if ($frameStyle === 'top_banner') {
            $outW = $qrW + $pad * 2;
            $outH = $qrH + $pad * 2 + $barH;
            $svg = sprintf(
                '<rect x="0" y="0" width="%d" height="%d" rx="%d" fill="%s"/>'
                . '<rect x="%d" y="%d" width="%d" height="%d" rx="%d" fill="#ffffff"/>'
                . '<text x="%.1f" y="%.1f" text-anchor="middle" font-family="\'Open Sans\', \'Outfit\', sans-serif" font-size="%d" font-weight="700" fill="%s">%s</text>'
                . '<g transform="translate(%d, %d)">%s</g>',
                $outW, $outH, $radius, $fcHex,
                $border, $barH, $outW - $border * 2, $qrH + $pad * 2 - $border, max(8, $radius - $border),
                $outW / 2, $barH * 0.65, $fontSize, $ftcHex, $safeText,
                $pad, $barH + $pad - (int) round($border / 2), $innerSvg
            );

            return [$svg, $outW, $outH];
        }

        if ($frameStyle === 'badge') {
            $pillH = max(42, (int) round($qrW * 0.14));
            $boxH = $qrH + $pad * 2;
            $outW = $qrW + $pad * 2;
            $outH = $boxH + (int) round($pillH * 0.65);
            $pillW = (int) round($outW * 0.66);
            $pillX = (int) round(($outW - $pillW) / 2);
            $pillY = $boxH - (int) round($pillH * 0.42);
            $pFont = max(14, (int) round($pillH * 0.44));

            $svg = sprintf(
                '<rect x="0" y="0" width="%d" height="%d" rx="%d" fill="%s"/>'
                . '<rect x="%d" y="%d" width="%d" height="%d" rx="%d" fill="#ffffff"/>'
                . '<g transform="translate(%d, %d)">%s</g>'
                . '<rect x="%d" y="%d" width="%d" height="%d" rx="%d" fill="%s"/>'
                . '<text x="%.1f" y="%.1f" text-anchor="middle" font-family="\'Open Sans\', \'Outfit\', sans-serif" font-size="%d" font-weight="700" fill="%s">%s</text>',
                $outW, $boxH, $radius, $fcHex,
                $border, $border, $outW - $border * 2, $boxH - $border * 2, max(8, $radius - $border),
                $pad, $pad, $innerSvg,
                $pillX, $pillY, $pillW, $pillH, (int) round($pillH / 2), $fcHex,
                $outW / 2, $pillY + $pillH * 0.66, $pFont, $ftcHex, $safeText
            );

            return [$svg, $outW, $outH];
        }

        if ($frameStyle === 'polaroid') {
            $outW = $qrW + $pad * 2;
            $outH = $qrH + $pad * 2 + $barH;
            $svg = sprintf(
                '<rect x="1.5" y="1.5" width="%d" height="%d" rx="%d" fill="#ffffff" stroke="#e2e8f0" stroke-width="3"/>'
                . '<g transform="translate(%d, %d)">%s</g>'
                . '<text x="%.1f" y="%.1f" text-anchor="middle" font-family="\'Open Sans\', \'Outfit\', sans-serif" font-size="%d" font-weight="700" fill="%s">%s</text>',
                $outW - 3, $outH - 3, $radius,
                $pad, $pad, $innerSvg,
                $outW / 2, $qrH + $pad * 1.7 + $barH * 0.55, $fontSize, $fcHex, $safeText
            );

            return [$svg, $outW, $outH];
        }

        if ($frameStyle === 'tooltip_top') {
            $arrowH = max(14, (int) round($qrW * 0.04));
            $boxH = $qrH + $pad * 2;
            $outW = $qrW + $pad * 2;
            $outH = $barH + $arrowH + $boxH;
            $cx = $outW / 2;
            $boxY = $barH + $arrowH;

            $svg = sprintf(
                '<rect x="0" y="0" width="%d" height="%d" rx="%d" fill="%s"/>'
                . '<polygon points="%.1f,%d %.1f,%d %.1f,%d" fill="%s"/>'
                . '<text x="%.1f" y="%.1f" text-anchor="middle" font-family="\'Open Sans\', \'Outfit\', sans-serif" font-size="%d" font-weight="700" fill="%s">%s</text>'
                . '<rect x="0" y="%d" width="%d" height="%d" rx="%d" fill="%s"/>'
                . '<rect x="%d" y="%d" width="%d" height="%d" rx="%d" fill="#ffffff"/>'
                . '<g transform="translate(%d, %d)">%s</g>',
                $outW, $barH, $radius, $fcHex,
                $cx - $arrowH, $barH - 1, $cx + $arrowH, $barH - 1, $cx, $barH + $arrowH, $fcHex,
                $cx, $barH * 0.65, $fontSize, $ftcHex, $safeText,
                $boxY, $outW, $boxH, $radius, $fcHex,
                $border, $boxY + $border, $outW - $border * 2, $boxH - $border * 2, max(8, $radius - $border),
                $pad, $boxY + $pad, $innerSvg
            );

            return [$svg, $outW, $outH];
        }

        if ($frameStyle === 'tooltip_bottom') {
            $arrowH = max(14, (int) round($qrW * 0.04));
            $boxH = $qrH + $pad * 2;
            $outW = $qrW + $pad * 2;
            $outH = $boxH + $arrowH + $barH;
            $cx = $outW / 2;
            $bubY = $boxH + $arrowH;

            $svg = sprintf(
                '<rect x="0" y="0" width="%d" height="%d" rx="%d" fill="%s"/>'
                . '<rect x="%d" y="%d" width="%d" height="%d" rx="%d" fill="#ffffff"/>'
                . '<g transform="translate(%d, %d)">%s</g>'
                . '<polygon points="%.1f,%d %.1f,%d %.1f,%d" fill="%s"/>'
                . '<rect x="0" y="%d" width="%d" height="%d" rx="%d" fill="%s"/>'
                . '<text x="%.1f" y="%.1f" text-anchor="middle" font-family="\'Open Sans\', \'Outfit\', sans-serif" font-size="%d" font-weight="700" fill="%s">%s</text>',
                $outW, $boxH, $radius, $fcHex,
                $border, $border, $outW - $border * 2, $boxH - $border * 2, max(8, $radius - $border),
                $pad, $pad, $innerSvg,
                $cx - $arrowH, $bubY + 1, $cx + $arrowH, $bubY + 1, $cx, $boxH, $fcHex,
                $bubY, $outW, $barH, $radius, $fcHex,
                $cx, $bubY + $barH * 0.65, $fontSize, $ftcHex, $safeText
            );

            return [$svg, $outW, $outH];
        }

        if ($frameStyle === 'ribbon') {
            $ribbonH = max(46, (int) round($qrW * 0.15));
            $notch = (int) round($ribbonH * 0.35);
            $boxW = $qrW + $pad * 2;
            $boxH = $qrH + $pad * 2;
            $outW = $boxW + $notch * 2;
            $outH = $boxH + (int) round($ribbonH * 0.85);
            $ry = $boxH - (int) round($ribbonH * 0.25);
            $ryMid = $ry + $ribbonH / 2;
            $ryBot = $ry + $ribbonH;

            $svg = sprintf(
                '<rect x="%d" y="0" width="%d" height="%d" rx="%d" fill="%s"/>'
                . '<rect x="%d" y="%d" width="%d" height="%d" rx="%d" fill="#ffffff"/>'
                . '<g transform="translate(%d, %d)">%s</g>'
                . '<polygon points="0,%d %d,%d %d,%.1f %d,%d 0,%d %d,%.1f" fill="%s"/>'
                . '<text x="%.1f" y="%.1f" text-anchor="middle" font-family="\'Open Sans\', \'Outfit\', sans-serif" font-size="%d" font-weight="700" fill="%s">%s</text>',
                $notch, $boxW, $boxH, $radius, $fcHex,
                $notch + $border, $border, $boxW - $border * 2, $boxH - $border * 2, max(8, $radius - $border),
                $notch + $pad, $pad, $innerSvg,
                $ry, $outW, $ry, $outW - $notch, $ryMid, $outW, $ryBot, $ryBot, $notch, $ryMid, $fcHex,
                $outW / 2, $ry + $ribbonH * 0.66, max(15, (int) round($ribbonH * 0.44)), $ftcHex, $safeText
            );

            return [$svg, $outW, $outH];
        }

        if ($frameStyle === 'ticket') {
            $outW = $qrW + $pad * 2;
            $tearY = $qrH + $pad * 2;
            $outH = $tearY + $barH;
            $cutR = max(12, (int) round($qrW * 0.04));

            $svg = sprintf(
                '<defs><mask id="ticketMask"><rect x="0" y="0" width="%d" height="%d" fill="#fff"/><circle cx="0" cy="%d" r="%d" fill="#000"/><circle cx="%d" cy="%d" r="%d" fill="#000"/></mask></defs>'
                . '<g mask="url(#ticketMask)">'
                . '<rect x="0" y="0" width="%d" height="%d" rx="%d" fill="%s"/>'
                . '<rect x="%d" y="%d" width="%d" height="%d" rx="%d" fill="#ffffff"/>'
                . '<g transform="translate(%d, %d)">%s</g>'
                . '<line x1="%d" y1="%d" x2="%d" y2="%d" stroke="#ffffff" stroke-width="3" stroke-dasharray="10 8"/>'
                . '<text x="%.1f" y="%.1f" text-anchor="middle" font-family="\'Open Sans\', \'Outfit\', sans-serif" font-size="%d" font-weight="700" fill="%s">%s</text>'
                . '</g>',
                $outW, $outH, $tearY, $cutR, $outW, $tearY, $cutR,
                $outW, $outH, $radius, $fcHex,
                $border, $border, $outW - $border * 2, $tearY - $border * 2, max(8, $radius - $border),
                $pad, $pad, $innerSvg,
                $pad, $tearY, $outW - $pad, $tearY,
                $outW / 2, $tearY + $barH * 0.65, $fontSize, $ftcHex, $safeText
            );

            return [$svg, $outW, $outH];
        }

        if ($frameStyle === 'phone') {
            $bezel = max(14, (int) round($qrW * 0.045));
            $topBar = max(34, (int) round($qrW * 0.10));
            $botBar = max(44, (int) round($qrW * 0.14));
            $outW = $qrW + ($pad * 2) + ($bezel * 2);
            $outH = $topBar + $qrH + ($pad * 2) + $botBar + $bezel;
            $phoneR = max(28, (int) round($qrW * 0.10));
            $spkW = (int) round($outW * 0.22);
            $spkH = max(6, (int) round($topBar * 0.22));
            $scrW = $outW - $bezel * 2;
            $scrH = $qrH + $pad * 2;

            $svg = sprintf(
                '<rect x="0" y="0" width="%d" height="%d" rx="%d" fill="%s"/>'
                . '<rect x="%.1f" y="%.1f" width="%d" height="%d" rx="%.1f" fill="%s"/>'
                . '<rect x="%d" y="%d" width="%d" height="%d" rx="%d" fill="#ffffff"/>'
                . '<g transform="translate(%d, %d)">%s</g>'
                . '<text x="%.1f" y="%.1f" text-anchor="middle" font-family="\'Open Sans\', \'Outfit\', sans-serif" font-size="%d" font-weight="700" fill="%s">%s</text>',
                $outW, $outH, $phoneR, $fcHex,
                ($outW - $spkW) / 2, ($topBar - $spkH) / 2, $spkW, $spkH, $spkH / 2, $ftcHex,
                $bezel, $topBar, $scrW, $scrH, max(12, $phoneR - $bezel),
                $bezel + $pad, $topBar + $pad, $innerSvg,
                $outW / 2, $topBar + $scrH + $botBar * 0.66, max(15, (int) round($botBar * 0.44)), $ftcHex, $safeText
            );

            return [$svg, $outW, $outH];
        }

        if ($frameStyle === 'luxury') {
            $outerPad = max(24, (int) round($qrW * 0.08));
            $outW = $qrW + $outerPad * 2;
            $outH = $qrH + $outerPad * 2 + $barH;
            $inGap = $border + max(6, (int) round($qrW * 0.018));

            $svg = sprintf(
                '<rect x="%.1f" y="%.1f" width="%.1f" height="%.1f" rx="%d" fill="#ffffff" stroke="%s" stroke-width="%d"/>'
                . '<rect x="%d" y="%d" width="%d" height="%d" rx="%d" fill="none" stroke="%s" stroke-width="2"/>'
                . '<g transform="translate(%d, %d)">%s</g>'
                . '<text x="%.1f" y="%.1f" text-anchor="middle" font-family="\'Open Sans\', \'Outfit\', sans-serif" font-size="%d" font-weight="700" letter-spacing="2" fill="%s">%s</text>',
                $border / 2, $border / 2, $outW - $border, $outH - $border, $radius, $fcHex, $border,
                $inGap, $inGap, $outW - $inGap * 2, $outH - $inGap * 2, max(6, $radius - $inGap), $fcHex,
                $outerPad, $outerPad, $innerSvg,
                $outW / 2, $qrH + $outerPad * 1.4 + $barH * 0.58, max(15, (int) round($barH * 0.42)), $fcHex, $safeText
            );

            return [$svg, $outW, $outH];
        }

        if ($frameStyle === 'dashed') {
            $pillH = max(42, (int) round($qrW * 0.14));
            $boxH = $qrH + $pad * 2;
            $outW = $qrW + $pad * 2;
            $outH = $boxH + (int) round($pillH * 0.65);
            $pillW = (int) round($outW * 0.64);
            $pillX = (int) round(($outW - $pillW) / 2);
            $pillY = $boxH - (int) round($pillH * 0.45);
            $pFont = max(14, (int) round($pillH * 0.44));

            $svg = sprintf(
                '<rect x="%d" y="%d" width="%d" height="%d" rx="%d" fill="#ffffff" stroke="%s" stroke-width="%d" stroke-dasharray="14 10"/>'
                . '<g transform="translate(%d, %d)">%s</g>'
                . '<rect x="%d" y="%d" width="%d" height="%d" rx="%d" fill="%s"/>'
                . '<text x="%.1f" y="%.1f" text-anchor="middle" font-family="\'Open Sans\', \'Outfit\', sans-serif" font-size="%d" font-weight="700" fill="%s">%s</text>',
                $border, $border, $outW - $border * 2, $boxH - $border * 2, $radius, $fcHex, max(4, (int) round($border * 0.85)),
                $pad, $pad, $innerSvg,
                $pillX, $pillY, $pillW, $pillH, (int) round($pillH / 2), $fcHex,
                $outW / 2, $pillY + $pillH * 0.66, $pFont, $ftcHex, $safeText
            );

            return [$svg, $outW, $outH];
        }

        if ($frameStyle === 'bag') {
            $handleH = max(44, (int) round($qrW * 0.15));
            $outW = $qrW + $pad * 2;
            $bodyH = $qrH + $pad * 2 + $barH;
            $outH = $handleH + $bodyH;
            $hRx = (int) round($outW * 0.20);
            $hThick = max(10, (int) round($qrW * 0.032));

            $svg = sprintf(
                '<path d="M %.1f %d A %d %d 0 0 1 %.1f %d" fill="none" stroke="%s" stroke-width="%d" stroke-linecap="round"/>'
                . '<rect x="0" y="%d" width="%d" height="%d" rx="%d" fill="%s"/>'
                . '<rect x="%d" y="%d" width="%d" height="%d" rx="%d" fill="#ffffff"/>'
                . '<g transform="translate(%d, %d)">%s</g>'
                . '<text x="%.1f" y="%.1f" text-anchor="middle" font-family="\'Open Sans\', \'Outfit\', sans-serif" font-size="%d" font-weight="700" fill="%s">%s</text>',
                ($outW / 2) - $hRx, $handleH + 4, $hRx, $handleH - 4, ($outW / 2) + $hRx, $handleH + 4, $fcHex, $hThick,
                $handleH, $outW, $bodyH, $radius, $fcHex,
                $border, $handleH + $border, $outW - $border * 2, $qrH + $pad * 2 - $border, max(8, $radius - $border),
                $pad, $handleH + $pad, $innerSvg,
                $outW / 2, $handleH + $qrH + $pad * 2 + $barH * 0.65, $fontSize, $ftcHex, $safeText
            );

            return [$svg, $outW, $outH];
        }

        if ($frameStyle === 'menu_card') {
            $headerH = max(56, (int) round($qrW * 0.18));
            $outW = $qrW + $pad * 2;
            $outH = $headerH + $qrH + $pad * 2 + (int) round($pad * 0.5);
            $lineW = (int) round($outW * 0.28);

            $svg = sprintf(
                '<rect x="0" y="0" width="%d" height="%d" rx="%d" fill="%s"/>'
                . '<rect x="%d" y="%d" width="%d" height="%d" rx="%d" fill="#ffffff"/>'
                . '<path d="M %d 0 H %d Q %d 0 %d %d V %d H 0 V %d Q 0 0 %d 0 Z" fill="%s"/>'
                . '<rect x="%.1f" y="%d" width="%d" height="4" rx="2" fill="%s"/>'
                . '<text x="%.1f" y="%.1f" text-anchor="middle" font-family="\'Open Sans\', \'Outfit\', sans-serif" font-size="%d" font-weight="700" fill="%s">%s</text>'
                . '<g transform="translate(%d, %d)">%s</g>',
                $outW, $outH, $radius, $fcHex,
                $border, $border, $outW - $border * 2, $outH - $border * 2, max(8, $radius - $border),
                $radius, $outW - $radius, $outW, $outW, $radius, $headerH, $radius, $radius, $fcHex,
                ($outW - $lineW) / 2, $headerH - 10, $lineW, $ftcHex,
                $outW / 2, $headerH * 0.60, max(16, (int) round($headerH * 0.42)), $ftcHex, $safeText,
                $pad, $headerH + $pad, $innerSvg
            );

            return [$svg, $outW, $outH];
        }

        if ($frameStyle === 'side_bar') {
            $sideW = max(120, (int) round($qrW * 0.34));
            $outW = $sideW + $qrW + $pad * 2;
            $outH = $qrH + $pad * 2;

            $svg = sprintf(
                '<rect x="0" y="0" width="%d" height="%d" rx="%d" fill="%s"/>'
                . '<rect x="%d" y="%d" width="%d" height="%d" rx="%d" fill="#ffffff"/>'
                . '<g transform="translate(%d, %d)">%s</g>'
                . '<text x="%.1f" y="%.1f" text-anchor="middle" transform="rotate(-90 %.1f %.1f)" font-family="\'Open Sans\', \'Outfit\', sans-serif" font-size="%d" font-weight="700" letter-spacing="2" fill="%s">%s</text>',
                $outW, $outH, $radius, $fcHex,
                $sideW, $border, $outW - $sideW - $border, $outH - $border * 2, max(8, $radius - $border),
                $sideW + $pad, $pad, $innerSvg,
                $sideW / 2, $outH / 2 + 6, $sideW / 2, $outH / 2, max(16, (int) round($sideW * 0.28)), $ftcHex, $safeText
            );

            return [$svg, $outW, $outH];
        }

        // bracket
        $pillH = max(42, (int) round($qrW * 0.14));
        $gap = max(14, (int) round($qrW * 0.04));
        $boxH = $qrH + $pad * 2;
        $outW = $qrW + $pad * 2;
        $outH = $boxH + $gap + $pillH;
        $arm = (int) round($outW * 0.16);
        $thick = max(6, (int) round($qrW * 0.02));
        $inset = max(10, (int) round($pad * 0.4));
        $pillW = (int) round($outW * 0.68);
        $pillX = (int) round(($outW - $pillW) / 2);
        $pillY = $boxH + (int) round($gap * 0.4);
        $pFont = max(14, (int) round($pillH * 0.44));

        $brackets = sprintf(
            '<path d="M %d %d V %d H %d M %d %d H %d V %d M %d %d V %d H %d M %d %d H %d V %d" fill="none" stroke="%s" stroke-width="%d" stroke-linecap="round"/>',
            $inset, $inset + $arm, $inset, $inset + $arm,
            $outW - $inset - $arm, $inset, $outW - $inset, $inset + $arm,
            $inset, $boxH - $inset - $arm, $boxH - $inset, $inset + $arm,
            $outW - $inset - $arm, $boxH - $inset, $outW - $inset, $boxH - $inset - $arm,
            $fcHex, $thick
        );

        $svg = sprintf(
            '<rect x="0" y="0" width="%d" height="%d" rx="%d" fill="#ffffff"/>'
            . '%s'
            . '<g transform="translate(%d, %d)">%s</g>'
            . '<rect x="%d" y="%d" width="%d" height="%d" rx="%d" fill="%s"/>'
            . '<text x="%.1f" y="%.1f" text-anchor="middle" font-family="\'Open Sans\', \'Outfit\', sans-serif" font-size="%d" font-weight="700" fill="%s">%s</text>',
            $outW, $outH, $radius,
            $brackets,
            $pad, $pad, $innerSvg,
            $pillX, $pillY, $pillW, $pillH, (int) round($pillH / 2), $fcHex,
            $outW / 2, $pillY + $pillH * 0.66, $pFont, $ftcHex, $safeText
        );

        return [$svg, $outW, $outH];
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

            return sprintf(
                '<circle cx="%.2f" cy="%.2f" r="%.2f" fill="none" stroke="%s" stroke-width="%.2f"/>',
                $cx,
                $cy,
                $bs * 3,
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
