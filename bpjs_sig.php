  <?php 
  //dev
    // $consId = "7632";
    // $secretKey = "9qKC0A0BA1";
    // $userkey = '0792e141961ee38da8b28236f1fa30f3';
  //live
//   VClaim :
// cons id : 3649
// secretkey : 5fI41A0913
// userkey : 3d80b9f54eba3a3273a6c3e876445eb8
    $consId = "3649";
    $secretKey = "5fI41A0913";
    $userkey = '3d80b9f54eba3a3273a6c3e876445eb8';
    $userkey_antrol = '289827b0b1af2af55909c71269146c5c';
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
    echo "user_key : " .$userkey ."<br>";
  ?>
