<?php
/**
 * PDF Cover Generator
 * Generates cover image from PDF first page
 */

class CoverGenerator {
    
    /**
     * Generate cover from PDF
     * @param string $pdfPath Path to PDF file
     * @param string $outputPath Output path for cover image
     * @return bool Success status
     */
    public static function generate($pdfPath, $outputPath) {
        // Try ImageMagick first (best quality)
        if (self::generateWithImageMagick($pdfPath, $outputPath)) {
            return true;
        }
        
        // Fallback to GD placeholder
        return self::generatePlaceholder($outputPath);
    }
    
    /**
     * Generate cover using ImageMagick
     */
    private static function generateWithImageMagick($pdfPath, $outputPath) {
        if (!extension_loaded('imagick')) {
            return false;
        }
        
        try {
            // Check if file exists
            if (!file_exists($pdfPath)) {
                throw new Exception("PDF file not found: $pdfPath");
            }
            
            $imagick = new Imagick();
            
            // Set resolution before reading
            $imagick->setResolution(150, 150);
            
            // Read only first page: filename[0]
            $imagick->readImage($pdfPath . '[0]');
            
            // Set format
            $imagick->setImageFormat('jpeg');
            $imagick->setImageCompression(Imagick::COMPRESSION_JPEG);
            $imagick->setImageCompressionQuality(85);
            
            // Set white background (in case of transparency)
            $imagick->setImageBackgroundColor('white');
            $imagick = $imagick->mergeImageLayers(Imagick::LAYERMETHOD_FLATTEN);
            
            // Resize to standard cover size
            $imagick->thumbnailImage(400, 550, true);
            
            // Write image
            $result = $imagick->writeImage($outputPath);
            
            // Cleanup
            $imagick->clear();
            $imagick->destroy();
            
            return $result && file_exists($outputPath);
            
        } catch (Exception $e) {
            error_log("ImageMagick Error: " . $e->getMessage());
            return false;
        }
    }
    
    /**
     * Generate placeholder image using GD
     */
    private static function generatePlaceholder($outputPath) {
        try {
            $width = 400;
            $height = 550;
            
            // Create image
            $image = imagecreatetruecolor($width, $height);
            
            if ($image === false) {
                return false;
            }
            
            // Colors
            $bgColor = imagecolorallocate($image, 240, 240, 245);
            $borderColor = imagecolorallocate($image, 200, 200, 210);
            $iconBgColor = imagecolorallocate($image, 220, 220, 230);
            $textColor = imagecolorallocate($image, 100, 100, 120);
            
            // Fill background
            imagefilledrectangle($image, 0, 0, $width, $height, $bgColor);
            
            // Draw border
            imagerectangle($image, 0, 0, $width - 1, $height - 1, $borderColor);
            imagerectangle($image, 1, 1, $width - 2, $height - 2, $borderColor);
            
            // Draw PDF icon background
            $iconWidth = 120;
            $iconHeight = 160;
            $iconX = (int)(($width - $iconWidth) / 2);
            $iconY = (int)(($height - $iconHeight) / 2 - 40);
            
            imagefilledrectangle($image, $iconX, $iconY, 
                                $iconX + $iconWidth, $iconY + $iconHeight, 
                                $iconBgColor);
            
            imagerectangle($image, $iconX, $iconY, 
                          $iconX + $iconWidth, $iconY + $iconHeight, 
                          $borderColor);
            
            // Add "PDF" text
            $fontSize = 5;
            $text = "PDF";
            $textWidth = imagefontwidth($fontSize) * strlen($text);
            $textX = (int)(($width - $textWidth) / 2);
            $textY = (int)($iconY + $iconHeight + 30);
            
            imagestring($image, $fontSize, $textX, $textY, $text, $textColor);
            
            // Add subtitle
            $subtitle = "Document";
            $subtextWidth = imagefontwidth(3) * strlen($subtitle);
            $subtextX = (int)(($width - $subtextWidth) / 2);
            $subtextY = (int)($textY + 20);
            
            imagestring($image, 3, $subtextX, $subtextY, $subtitle, $textColor);
            
            // Save image
            $result = imagejpeg($image, $outputPath, 85);
            
            // Cleanup
            imagedestroy($image);
            
            return $result && file_exists($outputPath);
            
        } catch (Exception $e) {
            error_log("GD Error: " . $e->getMessage());
            return false;
        }
    }
}
?>