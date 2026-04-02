<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CaptchaController extends Controller
{
    public function generate()
    {
        $code = strtoupper(Str::random(6));
        session(['captcha_code' => $code]);
        session()->save();

        $width = 180;
        $height = 50;
        $image = imagecreatetruecolor($width, $height);

        // Colors
        $bgColor = imagecolorallocate($image, 255, 255, 255); // White background
        $lineColor = imagecolorallocate($image, 200, 200, 200); // Light gray lines
        $pixelColor = imagecolorallocate($image, 220, 220, 220); // Light gray pixels

        imagefilledrectangle($image, 0, 0, $width, $height, $bgColor);

        // Add minimal noise (lines) - Reduced significantly
        for ($i = 0; $i < 2; $i++) {
            imageline($image, 0, rand(0, $height), $width, rand(0, $height), $lineColor);
        }

        // Add minimal noise (pixels) - Reduced significantly
        for ($i = 0; $i < 50; $i++) {
            imagesetpixel($image, rand(0, $width), rand(0, $height), $pixelColor);
        }

        // Try to find a font
        $fontPath = 'C:\Windows\Fonts\arial.ttf';
        if (!file_exists($fontPath)) {
            $fontPath = public_path('fonts/kalpurush.ttf');
        }

        // Add text
        if (file_exists($fontPath) && function_exists('imagettftext')) {
            $fontSize = 22;
            $x = 20;
            $y = 35; // Baseline

            $colors = [
                imagecolorallocate($image, 0, 0, 0),       // Black
                imagecolorallocate($image, 180, 0, 0),     // Dark Red
                imagecolorallocate($image, 0, 100, 0),     // Dark Green
                imagecolorallocate($image, 0, 0, 180),     // Dark Blue
                imagecolorallocate($image, 100, 0, 100),   // Dark Purple
            ];

            for ($i = 0; $i < strlen($code); $i++) {
                $char = $code[$i];
                $color = $colors[rand(0, count($colors) - 1)];
                $angle = rand(-10, 10); // Slight rotation
                imagettftext($image, $fontSize, $angle, $x, $y, $color, $fontPath, $char);
                $x += 25;
            }
        } else {
            // Fallback to built-in font if no TTF found
            $x = 20;
            for ($i = 0; $i < strlen($code); $i++) {
                $char = $code[$i];
                $color = imagecolorallocate($image, rand(0, 80), rand(0, 80), rand(0, 80)); // Dark colors
                imagestring($image, 5, $x, rand(15, 20), $char, $color);
                $x += 25;
            }
        }

        header('Content-type: image/png');
        imagepng($image);
        imagedestroy($image);
    }

    public function refresh()
    {
        return response()->json(['url' => route('captcha.generate') . '?v=' . time()]);
    }
}
