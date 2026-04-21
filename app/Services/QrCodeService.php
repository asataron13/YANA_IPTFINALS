<?php

namespace App\Services;

class QrCodeService
{
    public function generate(string $url): string
    {
        if (class_exists(\SimpleSoftwareIO\QrCode\Facades\QrCode::class)) {
            return \SimpleSoftwareIO\QrCode\Facades\QrCode::format('svg')->size(180)->generate($url);
        }

        $safe = htmlspecialchars($url, ENT_QUOTES, 'UTF-8');

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="180" height="180" viewBox="0 0 180 180">
    <rect width="180" height="180" fill="#ffffff"/>
    <rect x="10" y="10" width="160" height="160" fill="#0f172a" rx="10"/>
    <rect x="24" y="24" width="45" height="45" fill="#ffffff"/>
    <rect x="111" y="24" width="45" height="45" fill="#ffffff"/>
    <rect x="24" y="111" width="45" height="45" fill="#ffffff"/>
    <text x="90" y="92" text-anchor="middle" fill="#ffffff" font-size="10" font-family="Arial">QR</text>
    <text x="90" y="108" text-anchor="middle" fill="#ffffff" font-size="10" font-family="Arial">Install package</text>
    <text x="90" y="140" text-anchor="middle" fill="#ffffff" font-size="8" font-family="Arial">{$safe}</text>
</svg>
SVG;
    }
}
