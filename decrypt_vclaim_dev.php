<?php

//require_once 'vendor/autoload.php';

// function decrypt
function stringDecrypt($key, $string){
    

    $encrypt_method = 'AES-256-CBC';

    // hash
    $key_hash = hex2bin(hash('sha256', $key));

    // iv - encrypt method AES-256-CBC expects 16 bytes - else you will get a warning
    $iv = substr(hex2bin(hash('sha256', $key)), 0, 16);

    $output = openssl_decrypt(base64_decode($string), $encrypt_method, $key_hash, OPENSSL_RAW_DATA, $iv);

    return $output;
}

// function lzstring decompress 
// download libraries lzstring : https://github.com/nullpunkt/lz-string-php
function decompress($string){

    return \LZCompressor\LZString::decompressFromEncodedURIComponent($string);

}

// $data = "12809";
// $secretKey = "9wK69AEE8F";

$data = "7632";
$secretKey = "9qKC0A0BA1";
$tStamp = '1630982622';
$key = $data.$secretKey.$tStamp;
echo decompress(stringDecrypt($key,'eMi+xeFGVR/Sfg6eF8v7QCPQ/HUPIHY67nBu5kdQ7mflrf2s6uditjkOG9qP6SA4XMDmua4jrEo7CVkDVwMjqAUOLT5/LAzLXTC+PmM7RTIoJEhwN7p250JhRIDgp04uffu75Cmw11IFYfBYDFdeVg=='));
?>