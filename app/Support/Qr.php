<?php

namespace App\Support;

use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;

class Qr
{
    public static function svg(string $texto, int $tamano = 240): string
    {
        $renderer = new ImageRenderer(new RendererStyle($tamano, 1), new SvgImageBackEnd());
        $svg = (new Writer($renderer))->writeString($texto);

        return preg_replace('/^<\?xml.*?\?>\s*/', '', $svg);
    }
}
