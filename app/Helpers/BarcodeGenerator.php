<?php

namespace App\Helpers;

class BarcodeGenerator
{
    private static $patterns = [
        '212222', '222122', '222221', '121223', '121322', '131222', '122213', '122312', '132212', '221213',
        '221312', '231212', '112232', '122132', '122231', '113222', '123122', '123221', '223211', '221132',
        '221231', '213212', '223112', '312131', '311222', '321122', '321221', '312212', '322112', '322211',
        '212123', '212321', '232121', '111323', '131123', '131321', '112313', '132113', '132311', '211313',
        '231113', '231311', '112133', '112331', '132131', '113123', '113321', '133121', '313121', '211331',
        '231131', '213113', '213311', '213131', '311123', '311321', '331121', '312113', '312311', '332111',
        '314111', '221411', '431111', '111224', '111422', '121124', '121421', '141122', '141221', '112214',
        '112412', '122114', '122411', '142112', '142211', '241211', '221114', '413111', '241112', '134111',
        '111242', '121142', '121241', '114212', '124112', '124211', '411212', '421112', '421211', '212141',
        '214121', '412121', '111143', '111341', '131141', '114113', '114311', '411113', '411311', '113141',
        '114131', '311141', '411131', '211412', '211214', '211232', '2331112'
    ];

    /**
     * Generate HTML SVG for a given text using Code 128 Type B.
     *
     * @param string $text
     * @param int $height
     * @param int $barWidth
     * @return string
     */
    public static function generateSVG($text, $height = 50, $barWidth = 2)
    {
        $text = (string)$text;
        if (empty($text)) {
            return '';
        }

        // Start B is value 104
        $startValue = 104;
        $checksum = $startValue;
        $encoded = [$startValue];

        $len = strlen($text);
        for ($i = 0; $i < $len; $i++) {
            $char = $text[$i];
            $value = ord($char) - 32;
            if ($value < 0 || $value > 95) {
                $value = 0; // fallback to space
            }
            $encoded[] = $value;
            $checksum += $value * ($i + 1);
        }

        $checkDigit = $checksum % 103;
        $encoded[] = $checkDigit;
        $encoded[] = 106; // Stop character

        $widths = '';
        foreach ($encoded as $val) {
            $widths .= self::$patterns[$val];
        }

        $totalModules = 0;
        for ($i = 0; $i < strlen($widths); $i++) {
            $totalModules += (int)$widths[$i];
        }
        $svgWidth = $totalModules * $barWidth;

        $svg = "<svg width=\"{$svgWidth}\" height=\"{$height}\" viewBox=\"0 0 {$svgWidth} {$height}\" class=\"inline-block max-w-full\" xmlns=\"http://www.w3.org/2000/svg\">\n";
        $x = 0;
        $isBar = true;
        for ($i = 0; $i < strlen($widths); $i++) {
            $w = (int)$widths[$i] * $barWidth;
            if ($isBar) {
                $svg .= "  <rect x=\"{$x}\" y=\"0\" width=\"{$w}\" height=\"{$height}\" fill=\"currentColor\" />\n";
            }
            $x += $w;
            $isBar = !$isBar;
        }
        $svg .= "</svg>";

        return $svg;
    }
}
