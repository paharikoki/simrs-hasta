<?php
/* created by irfani@gmail.com 16 Mar 2021 */
function specialhtml($string) {
    return trim(htmlspecialchars($string, ENT_QUOTES));
}

function html_decode($string) {
    return trim(htmlspecialchars_decode($string, ENT_QUOTES));
}

function time_elapsed_string($datetime, $full = false) {
    $now = new DateTime;
    $ago = new DateTime($datetime);
    $diff = $now->diff($ago);

    $diff->w = floor($diff->d / 7);
    $diff->d -= $diff->w * 7;

    $string = array(
        'y' => 'year',
        'm' => 'month',
        'w' => 'week',
        'd' => 'day',
        'h' => 'hour',
        'i' => 'minute',
        's' => 'second',
    );
    foreach ($string as $k => &$v) {
        if ($diff->$k) {
            $v = $diff->$k . ' ' . $v . ($diff->$k > 1 ? 's' : '');
        } else {
            unset($string[$k]);
        }
    }

    if (!$full) $string = array_slice($string, 0, 1);
    return $string ? implode(', ', $string) . ' ago' : 'just now';
}

 
function dateformatindo($vardate,$type='') 
	{
		$hari = array('Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'); // dateformat --> w
		$bulan = array(1=>'Januari', 2=>'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember');

		
		$dywk = date('w',strtotime($vardate));
		$dywk = $hari[$dywk];
		$dy = date('j',strtotime($vardate));
		$dy1 = date('d',strtotime($vardate));
		$mth1 = date('n',strtotime($vardate));
		$mth2 = date('m',strtotime($vardate));
		$mth = $bulan[$mth1];
		$yr1 = date('y',strtotime($vardate));
		$yr = date('Y',strtotime($vardate));
		$hr = date('H',strtotime($vardate));
		$mi = date('i',strtotime($vardate));
		if ($type=='') {
		return $dywk.', '.$dy.' '.$mth.' '.$yr.' | '.$hr.':'.$mi.' WIB';
		}
		else if ($type=='1') {
		return $dy.'.'.$mth1.'.'.$yr.' | '.$hr.':'.$mi.' WIB';
		}
		else if ($type=='2') {
		return $dy.' '.$mth.' '.$yr;
		}
		else if ($type=='3') {
		return $dywk.', '.$dy.' '.$mth.' '.$yr;
		}
		else if ($type=='4') {
		return $dy.'/'.$mth1.'/'.$yr1;
		}
		else if ($type=='5') {
		return $mth.' '.$yr;
		}
		else if ($type=='6') {
		return $yr.'-'.$mth2.'-'.$dy1;
		}
		
		else if ($type=='7') {
		return $dy.' '.$mth.' '.$yr;
		}
		else if ($type=='71') {
		return $dy1.'-'.$mth2.'-'.$yr;
		}
		else if ($type=='8') {
		return $dy1.'/'.$mth2.'/'.$yr;
		}
     else if ($type=='81') {
            return $dy1.'/'.$mth2.'/'.$yr1;
        }
		else if ($type=='9') {
		return $dy1.'/'.$mth2.'/'.$yr.' '.$hr.':'.$mi;
		}
        else if ($type=='91') {
            return $dy1.'/'.$mth2.'/'.$yr1.' '.$hr.':'.$mi;
        }
        else if ($type=='92') {
            return $dy1.'-'.$mth2.'-'.$yr.' '.$hr.':'.$mi;
        }
		else if ($type=='10') {
		return $hr.':'.$mi;
		}
		else if ($type=='11') {
		return $dywk.' tanggal '.$dy.' bulan '.$mth.' tahun '.$yr;
		}
        else if ($type=='12') {
            return $dywk.', '.$dy.'/'.$mth2.'/'.$yr1;
        } else if  ($type=='13'){
            return $dywk;
        }
	}

function cleanteks($teks,$pola_rep=''){
     $find = array('|[_]{1,}|','|[ ]{1,}|','|[^a-zA-Z0-9\/\:\-.]|','|[-]{2,}|','|[,]|','|:|','|quot|','|039|','|[.]{2,}|','|[.]{3,}|','|amp|','|/|','|-|'); 
     
     if ($pola_rep=='') {
     $replace = array('','','','','','','','','','','','',''); 
     } else if ($pola_rep==1) {
     $replace = array('-','-','-','-','-','-','-','-','-','-','-','-','-'); 	
     }
     
     
     $titik_akhir = substr(trim($teks), -1);
     if ($titik_akhir=='-') {
         $new_teks = substr_replace($teks,'',-1); 
         $newname = preg_replace($find,$replace,$new_teks);
     } else {
     $newname = preg_replace($find,$replace,$teks);
     }
     return strtolower($newname);
}

function get_ip() {
    $ipaddress = '';
    if (isset($_SERVER['HTTP_CLIENT_IP'])) {
     $ipaddress = $_SERVER['HTTP_CLIENT_IP'];
    } 
    else if (isset($_SERVER['HTTP_X_FORWARDED_FOR'])) {
     $ipaddress = $_SERVER['HTTP_X_FORWARDED_FOR'];
    } 
    else if (isset($_SERVER['HTTP_X_FORWARDED'])) {
     $ipaddress = $_SERVER['HTTP_X_FORWARDED'];
    } 
     else if (isset($_SERVER['HTTP_FORWARDED_FOR'])) {
     $ipaddress = $_SERVER['HTTP_FORWARDED_FOR'];
     } 
    else if (isset($_SERVER['HTTP_FORWARDED'])) {
     $ipaddress = $_SERVER['HTTP_FORWARDED'];
    } 
     else if (isset($_SERVER['REMOTE_ADDR'])) {
     $ipaddress = $_SERVER['REMOTE_ADDR'];
    }
    return $ipaddress;
}

function exportWithPage($php_page,$excel_file_name) {
    header("Content-type: application/octet-stream");
    header("Content-Disposition: attachment; filename=".$excel_file_name."");
    header("Pragma: no-cache");  header("Expires: 0");
    echo $php_page;
}
  
function card_element() {
    $output='<div class="card-tools">
                <button type="button" class="btn btn-tool btn-xs" data-card-widget="maximize">
                    <i class="fas fa-expand"></i>
                </button>
                <button type="button" class="btn btn-tool btn-xs" data-card-widget="collapse" title="Collapse">
                    <i class="fas fa-minus"></i>
                </button>
            </div>';
    return $output;	  
}

function card_element_1() {
    $output='<div class="card-tools">
                <button type="button" class="btn btn-tool btn-xs" data-card-widget="maximize">
                    <i class="fas fa-expand"></i>
                </button>
                <button type="button" class="btn btn-tool btn-xs" data-card-widget="collapse" title="Collapse">
                    <i class="fas fa-plus"></i>
                </button>
            </div>';
    return $output;	  
}

function a2o($a)
{
    return (object) $a;
}

function o2a($o)
{
    return (array) $o;
}

function date_saveto_db($vardate,$type='')
{
    if ($type==1) {
        $tgl =  date('Y-m-d',strtotime($vardate));  
    } else {
        $tgl =  date('Y-m-d H:i:s',strtotime($vardate));  
    }
    return $tgl;
}

function printJSON($v)
{
    header('Access-Control-Allow-Origin: *');
    header("Content-type: application/json");
    echo json_encode($v, JSON_PRETTY_PRINT);
    exit;
}

function enc_dec($type = 1, $teks='') {
    $key128 = "abcdef0123456789abcdef0123456789";
    $iv = "1234567891011121";
    $ciphering = "AES-128-CTR";
    $options = 0;
    $cryption_key = $key128;

    if ($type == 1) {
        $encrypted = openssl_encrypt(trim($teks), $ciphering, $cryption_key, $options, $iv);
        $output = strtr($encrypted, '+/', '-_');
        $output = rtrim($output, '='); 
    } else {
        $teks = strtr($teks, '-_', '+/');
        $mod = strlen($teks) % 4;
        if ($mod) $teks .= str_repeat('=', 4 - $mod);
        $output = openssl_decrypt($teks, $ciphering, $cryption_key, $options, $iv);
    }

    return $output;
}

// function enc_dec($type = 1, $teks = null) {
//     $key128 = "abcdef0123456789abcdef0123456789";
//     $iv = "1234567891011121";
//     $ciphering = "AES-128-CTR";
//     $options = OPENSSL_RAW_DATA; 

//     if ($type == 1) {
//         // ENCRYPT → hasil binary
//         $encrypted = openssl_encrypt(
//             trim($teks),
//             $ciphering,
//             $key128,
//             $options,
//             $iv
//         );

//         return bin2hex($encrypted);

//     } else {
//         // DECRYPT
//         $encrypted = hex2bin($teks);

//         return openssl_decrypt(
//             $encrypted,
//             $ciphering,
//             $key128,
//             $options,
//             $iv
//         );
//     }
// }

function pesan_sukses() {
   $output='<div class="alert alert-sm alert-success alert-dismissable">
    <a href="#" class="close" data-dismiss="alert" aria-label="close">X</a> <h4>Save Data Success</h4></div>';
   return $output; 
}


function pesan_gagal() {
    $output='<div class="alert alert-sm alert-danger alert-dismissable">
     <a href="#" class="close" data-dismiss="alert" aria-label="close">X</a> <h4>Failed to Save</h4></div>';
    return $output; 
 }

function split_string($delim,$string) {
    $temp = $temp1='';
   $_arrex = explode($delim,$string);
   if ($string!='' and count($_arrex) > 0 ) {
        foreach ($_arrex as $rex) :
        $temp .="'".$rex."',";
        endforeach;
        $temp1 = substr_replace($temp ,"",-1);
   }  else {
     $temp1 = $string;  
   }
     return $temp1;
}


function countHour($datetime1, $datetime2)
{
    $timestamp1 = strtotime($datetime1);
    $timestamp2 = strtotime($datetime2);
    return abs($timestamp2 - $timestamp1) / (60 * 60);
}

function countPercentage($value = 0, $max_value = 0)
{
    return number_format(abs($value / $max_value) * 100, 2) . '%';
}

function formatDayHours($hour = 0)
{
    return floor($hour / 24) . 'd ' . ($hour % 24) . 'h';
}

function dayago($vardate) {
    if(date("l")=='Monday') {
	  // 3 day ago
	  $x  = mktime(0, 0, 0, date("m"), date("d")-3,  date("Y"));
    } else {
	// 2 day ago
	$x = mktime(0, 0, 0, date("m"), date("d")-2,  date("Y"));
    }
     return date($vardate,$x);
	}
	
function dayago_new($vardate,$backday=1) {
	$vardate=strtotime($vardate);
	$backday1 = $backday-1;
    if(date("l")=='Monday') {
	  // 3 day ago
	 $x = mktime(0, 0, 0, date("m",$vardate), date("d",$vardate)-$backday,  date("Y",$vardate));
    } else {
	// 2 day ago
	$x = mktime(0, 0, 0, date("m",$vardate), date("d",$vardate)-$backday1,  date("Y",$vardate));
    }
	$getdate = date('Ymd',$x);
	
   return $getdate;
}

function daynext($vardate,$howmany) {
	 $date = strtotime($vardate);
     $date = strtotime("+".$howmany." day", $date);
     return date('Ymd', $date);
}
	
function monthnext($vardate,$howmany) {
	 $date = strtotime($vardate);
     $date = strtotime("+".$howmany." month", $date);
     return date('Ymd', $date);
}


function date_substract($vardate,$vardate2='',$type='') {

  if ($vardate2=='') {	
  $date2 = date('Y-n-d H:i:s');
  } else { $date2 =$vardate2; }
  $diff   = abs(strtotime($date2) - strtotime($vardate));
  $years  = floor($diff / (365*60*60*24));
  $months = floor(($diff - $years * 365*60*60*24) / (30*60*60*24));
  $days   = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24)/ (60*60*24));
  $hours  = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24 - $days*60*60*24)/ (60*60));
  $minuts = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24 - $days*60*60*24 - $hours*60*60)/ 60);
  $seconds = floor(($diff - $years * 365*60*60*24 - $months*30*60*60*24 - $days*60*60*24 - $hours*60*60 - $minuts*60));
  //printf("%d years, %d months, %d days, %d hours, %d minuts\n, %d seconds\n", $years, $months, $days, $hours, $minuts, $seconds);
  //echo $days.'<br>';
 
  if ($type=='') {
  return $years.' tahun '.$months.' bulan';
  } else if ($type==1) {
  return $days;	
  } else if ($type==2) {
      return $hours.' jam '.$minuts.' menit';	
  }
}

function numformat($var,$desimal=0,$opt='') {
    $var=  str_replace(',', '', $var);
    if ($opt=='') {	
      $nomer = number_format((float) $var,$desimal,',','.');
    } else if ($opt=='1') {	
        $nomer = number_format((float) $var,$desimal,'','');
      } 
    return $nomer;
 }


 function rupiah($rp) {
	$rupiah = "";
	$p = strlen($rp);
	while($p > 3)
	{
		$rupiah = "." . substr($rp,-3) . $rupiah;
		$l = strlen($rp) - 3;
		$rp = substr($rp,0,$l);
		$p = strlen($rp);
	}
	$rupiah = "" . $rp . $rupiah . "";
	return $rupiah;
    }

function parseEuropeanNumber($input): float {
    $cleaned = str_replace('.', '', $input);  // hapus pemisah ribuan
    $cleaned = str_replace(',', '.', $cleaned); // ganti desimal
    return (float) $cleaned;
}
	
	function Money($number,$fractional=true){
		if ($fractional) {
        $number = sprintf('%.2f', $number);
		}
		while (true) {
			$replaced = preg_replace('/(-?\d+)(\d\d\d)/', '$1,$2', $number);
			if ($replaced != $number) {
				$number = $replaced;
			} else {
				break;
			}
		}
		$pos = stripos($number,'-'); 
		if ($pos !== false && strlen($number) != '1')
			$number = '('.substr($number,1,strlen($number)-1).')';
		return $number; 
	}

function Terbilang($x)
{
    $x = (int) $x; // fix root cause

    $abil = array("", "satu", "dua", "tiga", "empat", "lima", "enam", "tujuh", "delapan", "sembilan", "sepuluh", "sebelas");
    if ($x < 1)
        return "";
    elseif ($x < 12)
        return " " . $abil[$x];
    elseif ($x < 20)
        return Terbilang($x - 10) . "belas";
    elseif ($x < 100)
        return Terbilang((int)($x / 10)) . " puluh" . Terbilang($x % 10);
    elseif ($x < 200)
        return " seratus" . Terbilang($x - 100);
    elseif ($x < 1000)
        return Terbilang((int)($x / 100)) . " ratus" . Terbilang($x % 100);
    elseif ($x < 2000)
        return " seribu" . Terbilang($x - 1000);
    elseif ($x < 1000000)
        return Terbilang((int)($x / 1000)) . " ribu" . Terbilang($x % 1000);
    elseif ($x < 1000000000)
        return Terbilang((int)($x / 1000000)) . " juta" . Terbilang($x % 1000000);
    
    return ""; // fallback
}
    
function number2roman($num,$isUpper=true) {
    $n = intval($num);
    $res = '';

    /*** roman_numerals array ***/
    $roman_numerals = array(
        'M' => 1000,
        'CM' => 900,
        'D' => 500,
        'CD' => 400,
        'C' => 100,
        'XC' => 90,
        'L' => 50,
        'XL' => 40,
        'X' => 10,
        'IX' => 9,
        'V' => 5,
        'IV' => 4,
        'I' => 1
    );

    foreach ($roman_numerals as $roman => $number)
    {
      
        $matches = intval($n / $number);
				$res .= str_repeat($roman, $matches);
				$n = $n % $number;
    }

    if($isUpper) return $res;
    else return strtolower($res);
}

function prosen($nilaibagian, $nilaitotal) {
    if ($nilaitotal > 0) {
        // $prosentase = ($nilaibagian / $nilaitotal) * 100;
        $prosentase = ($nilaibagian / $nilaitotal);
    } else {
        $prosentase = 0;
    }
    return $prosentase ;
}
 
     
function cutstr($string, $charcount) {
 $x='';
 $countspace=$charcount-1;
 if(strlen($string)>$charcount){
   while($x!=' '){
     $x=substr($string,$countspace,1);
     $countspace--;
   }
   return substr($string,0,$countspace+1)."...";		
   
 }
 else{
   return $string;
 }
} 

function replace_base_url($var) {
    return str_replace('{BASE_URL}',MYPATH,$var);
}

function replace_dot($var) {
    return str_replace('.','',$var);
}

function createDir_2($foldernya)
{
    $datenow = date('Ymd');
    if(!is_dir($foldernya)){
        @mkdir($foldernya,0755);
    }
    return $foldernya;
}


function datediff_($start, $end)
{
    $start = date("Y-m-d H:i:s",strtotime($start));
    $end = date("Y-m-d H:i:s",strtotime($end));

    $dobObject = new DateTime($start);
    $nowObject = new DateTime($end);

    $diff = $dobObject->diff($nowObject);

    return array($diff->y,$diff->m,$diff->d);
} 

// function datediff_getday($start, $end)
// {
//   $start = date("Y-m-d",strtotime($start));
//   $end = date("Y-m-d",strtotime($end));	 
//   $date1 = new DateTime($start);
//   $date2 = new DateTime($end);
//   $diff = $date2->diff($date1)->format("%a");
//   return $diff;
// } 	

// function datediff_getday($start, $end) {
    

//     $start = date("Y-m-d",strtotime($start));
//     $end = date("Y-m-d",strtotime($end));	 

//     $tanggal1 = new DateTime($start);
//     $tanggal2 = new DateTime($end);

//     $selisih = $tanggal1->diff($tanggal2);

//     // Hari penuh
//     $diff = $selisih->days;

//     // Hitung sisa waktu dalam detik
//     $sisaDetik = ($selisih->h * 3600) + ($selisih->i * 60) + $selisih->s;

//     // Jika sisa waktu lebih dari 1 jam (3600 detik), tambah 1 hari
//     if ($sisaDetik >= 3600) {
//         $diff++;
//     }

//     return  $diff;
// }
function datediff_getday($start, $end)
{
    $tanggal1 = new DateTime($start);
    $tanggal2 = new DateTime($end);

    $selisih = $tanggal1->diff($tanggal2);

    // Hari penuh
    $diff = $selisih->days;

    // Sisa waktu (jam, menit, detik)
    $sisaDetik = ($selisih->h * 3600) +
                 ($selisih->i * 60) +
                 $selisih->s;

    // Jika sisa waktu >= 1 jam, tambah 1 hari
    if ($sisaDetik >= 3600) {
        $diff++;
    }

    return $diff;
}




function TrimArray($Input){ 
	if (!is_array($Input))
		return trim($Input);
	return array_map('TrimArray', $Input);
}

function datenow() : string
{
    return date("Y-m-d H:i:s");
}

function curdate() : string
{
    return date("Y-m-d");
}

function curtime() : string
{
    return date("H:i:s");
}

function digitnorm($var) : string
{
    return str_pad($var, DIGIT_NOMR, "0", STR_PAD_LEFT);
}


function implode_wrapper($split, $arr, $wrapper)
{
    $aux = $arr;
    foreach ($aux as $key=>$value)
    {
        $arr[$key] = $wrapper . $value . $wrapper;
    }
    $str = implode($split, $arr);

    return $str;
}

function replace_paragraf($string)
{
    $string = str_replace(['<p>','</p>'],['','<br>'],$string);
    return $string;
}


function clean_data_attr($text) {
    $text = html_entity_decode($text, ENT_QUOTES, 'UTF-8');
    $text = preg_replace('/<br\s*\/?>/i', "\n", $text);
    $text = strip_tags($text);
    $text = preg_replace('/\s+/', ' ', $text);
    return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
}


function image_base64($path)
{
    // file_exists() is true for directories too, which makes file_get_contents()
    // fail with "Is a directory" when the caller passes an empty/missing filename.
    if (!is_file($path) || !is_readable($path)) {
        return false;
    }

    $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));

    $mimeMap = [
        'png'  => 'image/png',
        'jpg'  => 'image/jpeg',
        'jpeg' => 'image/jpeg',
        'gif'  => 'image/gif',
        'webp' => 'image/webp',
    ];

    $mime = isset($mimeMap[$ext]) ? $mimeMap[$ext] : 'application/octet-stream';

    return 'data:' . $mime . ';base64,' . base64_encode(file_get_contents($path));
}


?>