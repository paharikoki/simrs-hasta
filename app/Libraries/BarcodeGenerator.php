<?php

class BarcodeGenerator
{
    const TYPE_CODE_39 = 'code39';

    public function getBarcode($text, $type = self::TYPE_CODE_39, $width = 2, $height = 30)
    {
        // Buat gambar kosong
        $image = imagecreate(200, 50);

        // Atur warna
        $white = imagecolorallocate($image, 255, 255, 255);
        $black = imagecolorallocate($image, 0, 0, 0);

        // Isi latar belakang
        imagefill($image, 0, 0, $white);

        // Contoh sederhana, buat garis untuk barcode
        $x = 10;
        for ($i = 0; $i < strlen($text); $i++) {
            if ($i % 2 == 0) {
                imagefilledrectangle($image, $x, 10, $x + $width, 40, $black);
            }
            $x += $width + 2;
        }

        // Output gambar sebagai PNG
        ob_start();
        imagepng($image);
        $output = ob_get_clean();
        imagedestroy($image);

        return $output;
    }
}
