<?php
session_start();
header('Content-type: image/png');

// Karakter acak 4 digit (Besar, Kecil, Angka)
$chars = "abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789";
$captcha_code = substr(str_shuffle($chars), 0, 4);
$_SESSION['captcha_code'] = $captcha_code;

// Membuat gambar
$image = imagecreate(80, 40);
$background = imagecolorallocate($image, 230, 230, 230); // Abu-abu terang
$text_color = imagecolorallocate($image, 0, 0, 0); // Hitam

// Menambahkan teks ke gambar
imagestring($image, 5, 20, 12, $captcha_code, $text_color);

// Output gambar
imagepng($image);
imagedestroy($image);
?>