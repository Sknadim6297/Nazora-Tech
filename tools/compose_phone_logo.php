<?php
$phonePath = 'C:/Users/SK NADIM/.cursor/projects/c-xampp-htdocs-SNF-TEAM/assets/a7fc6f62-8ab1-407b-867b-357878e2ae53.png';
$logoPath = __DIR__ . '/../assets/images/logo/nazora-logo.png';
$outPath = __DIR__ . '/../assets/images/home/hero-phone-logo.png';
$outJpg = __DIR__ . '/../assets/images/home/hero-phone-logo.jpg';

$phone = imagecreatefrompng($phonePath);
$logoSrc = imagecreatefrompng($logoPath);
if (!$phone || !$logoSrc) {
    fwrite(STDERR, "Failed to load images\n");
    exit(1);
}

$lw = imagesx($logoSrc);
$lh = imagesy($logoSrc);

// Crop opaque logo content (drop black/empty margins)
$minX = $lw;
$minY = $lh;
$maxX = 0;
$maxY = 0;
for ($y = 0; $y < $lh; $y++) {
    for ($x = 0; $x < $lw; $x++) {
        $c = imagecolorat($logoSrc, $x, $y);
        $a = ($c & 0x7F000000) >> 24;
        $rr = ($c >> 16) & 0xFF;
        $gg = ($c >> 8) & 0xFF;
        $bb = $c & 0xFF;
        $isBg = ($a >= 120) || ($rr < 18 && $gg < 18 && $bb < 18);
        if ($isBg) {
            continue;
        }
        if ($x < $minX) {
            $minX = $x;
        }
        if ($y < $minY) {
            $minY = $y;
        }
        if ($x > $maxX) {
            $maxX = $x;
        }
        if ($y > $maxY) {
            $maxY = $y;
        }
    }
}

$pad = 4;
$minX = max(0, $minX - $pad);
$minY = max(0, $minY - $pad);
$maxX = min($lw - 1, $maxX + $pad);
$maxY = min($lh - 1, $maxY + $pad);
$cw = $maxX - $minX + 1;
$ch = $maxY - $minY + 1;

$crop = imagecreatetruecolor($cw, $ch);
imagealphablending($crop, false);
imagesavealpha($crop, true);
$clear = imagecolorallocatealpha($crop, 0, 0, 0, 127);
imagefilledrectangle($crop, 0, 0, $cw, $ch, $clear);
imagealphablending($crop, true);
imagecopy($crop, $logoSrc, 0, 0, $minX, $minY, $cw, $ch);

// Recolor dark ink to white for navy header; keep red accents
imagealphablending($crop, false);
for ($y = 0; $y < $ch; $y++) {
    for ($x = 0; $x < $cw; $x++) {
        $c = imagecolorat($crop, $x, $y);
        $a = ($c & 0x7F000000) >> 24;
        $rr = ($c >> 16) & 0xFF;
        $gg = ($c >> 8) & 0xFF;
        $bb = $c & 0xFF;
        if ($a >= 120 || ($rr < 18 && $gg < 18 && $bb < 18 && $a > 90)) {
            imagesetpixel($crop, $x, $y, $clear);
            continue;
        }
        // Red accents (TECH + star)
        if ($rr > 120 && $gg < 90 && $bb < 90) {
            $col = imagecolorallocatealpha($crop, 220, 40, 55, $a);
            imagesetpixel($crop, $x, $y, $col);
            continue;
        }
        // Navy / dark / grey outline -> white
        if ($rr < 140 && $gg < 150 && $bb < 170) {
            $col = imagecolorallocatealpha($crop, 255, 255, 255, $a);
            imagesetpixel($crop, $x, $y, $col);
        }
    }
}
imagealphablending($crop, true);

imagesavealpha($phone, true);
imagealphablending($phone, true);
$pw = imagesx($phone);

$navy = imagecolorallocate($phone, 6, 25, 55);
$coverTop = 64;
$coverBottom = 98;
$maxLogoW = (int) ($pw * 0.55);
$targetW = $maxLogoW;
$targetH = (int) round($targetW * ($ch / $cw));
$maxH = $coverBottom - $coverTop - 2;
if ($targetH > $maxH) {
    $targetH = $maxH;
    $targetW = (int) round($targetH * ($cw / $ch));
}

$dstX = (int) (($pw - $targetW) / 2);
$dstY = (int) ($coverTop + (($coverBottom - $coverTop) - $targetH) / 2);
$coverLeft = max(40, $dstX - 10);
$coverRight = min($pw - 40, $dstX + $targetW + 10);
imagefilledrectangle($phone, $coverLeft, $coverTop, $coverRight, $coverBottom, $navy);

$scaled = imagecreatetruecolor($targetW, $targetH);
imagealphablending($scaled, false);
imagesavealpha($scaled, true);
imagefilledrectangle($scaled, 0, 0, $targetW, $targetH, imagecolorallocatealpha($scaled, 0, 0, 0, 127));
imagealphablending($scaled, true);
imagecopyresampled($scaled, $crop, 0, 0, 0, 0, $targetW, $targetH, $cw, $ch);

imagecopy($phone, $scaled, $dstX, $dstY, 0, 0, $targetW, $targetH);

imagepng($phone, $outPath);
imagejpeg($phone, $outJpg, 92);

echo "crop={$cw}x{$ch} from {$minX},{$minY}\n";
echo "logo={$targetW}x{$targetH} at {$dstX},{$dstY}\n";
echo "png=" . filesize($outPath) . " jpg=" . filesize($outJpg) . "\n";

imagedestroy($scaled);
imagedestroy($crop);
imagedestroy($logoSrc);
imagedestroy($phone);
