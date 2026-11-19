<?php 
        require_once 'vendor/autoload.php';
    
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

        $key = '';
        $string = 'HHo+dUhPMB435T574BpcazFXlXIay3MTl2FqS8DbudQgGSvaLrjGEMwH4cZ0RdCB8uVok2q4HJ66P3J5dIHI0Anh50hORnIXflz7G/qtiWH0v+i4WAwfZkBn+kleYABQC91jNQXejxtosvc7H5Pecal4nsL1eaWKeSa33y6fG/zkukASeoCAVz+pPPdbMenr8HdNIElpFClwsXIwsxkUFj5tcur1GHdwpRdLXfosoCvgAyJyMxW/C9YGUqWBfG9SVjxvC8ZwWchRU0f/DmhPGOOCt42LrBLNAUdr5dE3kWeCnkdb3M6DIsf1yf85Nefq2OxjcL2s57He2XJbKjFQZclb8e6PV73/fWyNWBsLKxBMTnfGKi2hp1UfUQBuD6mx4TlSkClaR4W8x1MwksEJ/cjUvrjPbHbLKSaVn4huxvcjvp773NPbykYf13L6TFarv9361ayEdOiorAqNhZAEUrVzaAKKutRhfjfc6VJ4ZJGH6KKMGZ2My66TxLJTrcIetU8OetA0YdBQ4h7tSu/ikqpeanEyknTnip9F8EQyvWJmFD3znk0Q+58RFr6UamHLbIl8Ki19wEB+u2Fgv1vnqQ==';
        echo stringDecrypt($key, $string);
    ?>