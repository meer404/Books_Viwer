<?php
// Run this file once to create a placeholder image for PDFs without covers

$width = 400;
$height = 550;

$image = imagecreatetruecolor($width, $height);

// Colors
$bgColor = imagecolorallocate($image, 230, 230, 230);
$textColor = imagecolorallocate($image, 100, 100, 100);
$iconColor = imagecolorallocate($image, 150, 150, 150);

// Fill background
imagefilledrectangle($image, 0, 0, $width, $height, $bgColor);

// Draw PDF icon (simple rectangle)
$iconWidth = 150;
$iconHeight = 200;
$iconX = ($width - $iconWidth) / 2;
$iconY = ($height - $iconHeight) / 2 - 50;

imagefilledrectangle($image, $iconX, $iconY, $iconX + $iconWidth, $iconY + $iconHeight, $iconColor);

// Add text
$text = "PDF";
$font = 5; // Built-in font
$textWidth = imagefontwidth($font) * strlen($text);
$textX = ($width - $textWidth) / 2;
$textY = $iconY + $iconHeight + 30;

imagestring($image, $font, $textX, $textY, $text, $textColor);

// Create directory if not exists
if (!file_exists('uploads/covers')) {
    mkdir('uploads/covers', 0777, true);
}

// Save image
imagejpeg($image, 'placeholder.jpg', 85);
imagedestroy($image);

echo "Placeholder image created successfully!";
?>