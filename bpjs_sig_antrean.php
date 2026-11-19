  <?php 
    $consId = "7632";
    $secretKey = "9qKC0A0BA1";
    $userkey_antrol = '6d55eb73e4e4404b56c44737c73c0d6d';
    // Computes the timestamp
    date_default_timezone_set('UTC');
    $tStamp = strval(time()-strtotime('1970-01-01 00:00:00'));
    // Computes the signature by hashing the salt with the secret key as the key
    $signature = hash_hmac('sha256', $consId."&".$tStamp, $secretKey, true);

    // base64 encode 
    $encodedSignature = base64_encode($signature);

    // urlencode 
    // $encodedSignature = urlencode($encodedSignature);

    echo "X-cons-id : " .$consId ."<br>";
    echo "X-timestamp : " .$tStamp ."<br>";
    echo "X-signature : " .$encodedSignature ."<br>";
    echo "user_key : " .$userkey_antrol ."<br>";
  ?>
