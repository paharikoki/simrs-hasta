<?php
use App\Models\Mapp;
$this->mapp = new Mapp();
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Print Stiker Pasien</title>

<style>

body{
    margin:0;
    padding:0;
    font-family: Arial, sans-serif;
}

/* Lebar mengikuti label roll */
.wrapper{
    width:55mm;
}

/* Label utama */
.label{
    width:55mm;
    height:20mm;
    box-sizing:border-box;
    padding:2mm;
    border:1px solid #000;  
    margin-bottom:2mm; /* jarak antar label */
}

.label:last-child{
    margin-bottom:0;
}



.line{
    border-top:1px solid #000;
    margin:2mm 0;
}

@media print {

  html, body {
      width: 55mm;
      margin: 0;
      padding: 0;
      font-family: Arial, sans-serif;
  }

  .wrapper {
      width: 55mm;
  }

 /* Label utama */
.label{
    width:55mm;
    height:20mm;
    box-sizing:border-box;
    padding:2mm;
    border:1px solid #000;  
    margin-bottom:2mm; /* jarak antar label */
}

.label:last-child{
    margin-bottom:0;
}
}
</style>
<link rel="stylesheet" type="text/css" href="<?=STATIC_PATH?>css/print.css">
</head>

<body onload="window.print()">

<div class="wrapper">

    <!-- <div class="label">
        <div class="title">TOM & JERRY 1</div>
        <div class="line"></div>
        <div class="content">
            Kode : TJ001
        </div>
    </div> -->

    <div class="label">
        <div class="font10"><?= METATITLE?> <?=KOTARS?> <br>
        <strong><?= $row[0]['NOMR'] ?></strong> &nbsp; &nbsp;  &nbsp; <?= $row[0]['TGLLAHIR'] ?> &nbsp; &nbsp;  &nbsp; <?=get_jenis_kelamin($row[0]['JENISKELAMIN'])?> <br></div>
        <div class="font10" align="center">
          <strong><?php if (trim($row[0]['TITLE'])!='') { echo $row[0]['TITLE']; } ?> <?= $row[0]['NAMA'] ?></strong> <br>
          NIK : <?= $row[0]['NOKTP'] ?><br>
        </div>  
        <div class="font10"><?= $row[0]['ALAMAT'] ?>
       
         <?php
         if ($row[0]['IDKECAMATAN']!='' || $row[0]['IDKECAMATAN']!='0') {
          $qkec = $this->mapp->qkecamatan($row[0]['IDKECAMATAN'])->getRowArray();
          echo 'KEC.'. $qkec['NAMAKECAMATAN'];
          }
         
       ?>
        
         </div>
        </div>
    </div>


</div>

</body>
</html>