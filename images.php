<?php
function generateImage()
    {
        // Buat gambar kosong (100x50 piksel)
        $image = imagecreatetruecolor(100, 50);

        // Tentukan warna
        $white = imagecolorallocate($image, 255, 255, 255);
        $black = imagecolorallocate($image, 0, 0, 0);

        // Isi latar belakang dengan warna putih
        imagefill($image, 0, 0, $white);

        // Gambar teks "Hello CI4" di gambar
        imagestring($image, 5, 10, 15, 'Hello CI4', $black);

        // Mulai output buffering
        ob_start();
        imagepng($image); // Menghasilkan gambar PNG ke buffer
        $imageData = ob_get_clean(); // Ambil data dari buffer

        // Hancurkan gambar untuk menghemat memori
        imagedestroy($image);

        // Kirimkan respons dengan tipe konten image/png
       // Draw barcode to the screen
	 header ('Content-type: image/png');
	 imagepng($imageData );
	 imagedestroy($imageData );	
    }

 echo generateImage();   
    ?>