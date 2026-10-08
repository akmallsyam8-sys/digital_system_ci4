<?php
$sourceFile = 'C:\Users\USER\.gemini\antigravity-ide\brain\6dcb739e-fef6-479a-bfe5-532d2aa46f35\feature_graphic_1790937910327.jpg';
$destFile = 'c:\xampp\htdocs\digital_system_ci4\public\assets\img\feature_graphic_1024x500.jpg';

// Load image
$src = imagecreatefromjpeg($sourceFile);
$width = imagesx($src);
$height = imagesy($src);

// Target size
$targetW = 1024;
$targetH = 500;

// Create target canvas
$dst = imagecreatetruecolor($targetW, $targetH);

// Calculate crop (center vertical)
$srcY = ($height - $targetH) / 2;
imagecopy($dst, $src, 0, 0, 0, $srcY, $targetW, $targetH);

imagejpeg($dst, $destFile, 95);
imagedestroy($src);
imagedestroy($dst);

echo "Success! Image cropped and saved to " . $destFile;
