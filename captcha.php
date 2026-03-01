<?php
session_start();

// Generate a random string for the CAPTCHA
$captcha_code = '';
$characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZabcdefghijklmnopqrstuvwxyz0123456789';
$characters_length = strlen($characters);
for ($i = 0; $i < 6; $i++) {
    $captcha_code .= $characters[rand(0, $characters_length - 1)];
}

// Store the CAPTCHA code in the session
$_SESSION['captcha'] = $captcha_code;

// Create an image
$image_width = 200;
$image_height = 80;
$image = imagecreatetruecolor($image_width, $image_height);

// Set colors
$background_color = imagecolorallocate($image, 255, 255, 255); // White background
$text_color = imagecolorallocate($image, 0, 0, 0); // Black text
$shape_color = imagecolorallocate($image, 200, 200, 255); // Light blue shape color

// Fill the background
imagefilledrectangle($image, 0, 0, $image_width, $image_height, $background_color);

// Add random shapes for added security
for ($i = 0; $i < 5; $i++) {
    $shape_width = rand(20, 60);
    $shape_height = rand(20, 60);
    $x = rand(0, $image_width - $shape_width);
    $y = rand(0, $image_height - $shape_height);
    imagefilledrectangle($image, $x, $y, $x + $shape_width, $y + $shape_height, $shape_color);
}

// Add the CAPTCHA text with bold style
$font_path = __DIR__ . '/arialbd.ttf'; // Ensure this path points to a valid .ttf font file (bold)
$font_size = 24; // Font size
$angle = 0; // Angle for text rotation
$x = 10; // X-coordinate for text placement
$y = $image_height - 20; // Y-coordinate for text placement
imagettftext($image, $font_size, $angle, $x, $y, $text_color, $font_path, $captcha_code);

// Set the content type
header('Content-Type: image/png');

// Output the image
imagepng($image);

// Free memory
imagedestroy($image);
?>
