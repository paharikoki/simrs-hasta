<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mranap;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->mranap = new Mranap();
$this->simrs = new Lsimrs();
$this->db = db_connect();
?>
<html>
<style>
.font16 { font-family:Arial, Helvetica, sans-serif; font-size:16px; color:#000000; }
.font14 { font-family:Arial, Helvetica, sans-serif; font-size:14px; color:#000000; }
.font12 { font-family:Arial, Helvetica, sans-serif; font-size:12px; color:#000000; }
.font10 { font-family:Arial, Helvetica, sans-serif; font-size:10px; color:#000000; }
.box {
 border : 1px solid #000000;	
 width : 4.3cm;
 height: 8cm;
 padding-top:5px;
}
</style>
<script type="text/javascript">
var lama = 3000;
t = null;
function Tutup(){
window.print();
t = setTimeout("self.close()",lama);
}
/*OnLoad="Tutup()"*/
</script>
<body OnLoad="Tutup()">
<?php
$q = $this->db->query("select ID,NOMR,NAMA,TGLLAHIR from m_pasien where ID='".$idpasien."' limit 1");
if ($q->getNumRows() > 0 ) :
foreach ($q->getResultArray() as $row)
?>

        <table border="0" class="font12" cellpadding="2" cellspacing="0">
          <tr valign="top">
            <td align="center">
              
            <div class="box">
            <?php
								
									 
								$pathfile = 'images/photo_pasien/p_'.$row['ID'].'.jpeg';
									  if (file_exists(UPLOAD_PATH.$pathfile)) {
									  echo '<img src="'.UPLOAD_URL.$pathfile.'" style="height: 5.5cm; width: 4cm">';
									  }  else {
										 
									  echo '<img src="'.IMG_URL.'person_foto.jpg"  style="height: 5.5cm; width: 4cm">';  
									  }
									  
									  ?><br>
			<strong class="font12"><?=$row['NAMA']?></strong><br>
			<strong><?=$row['NOMR']?></strong> &nbsp; &nbsp; &nbsp; &nbsp; 
            <strong>
			<? if ($row['TGLLAHIR']!='' OR $row['TGLLAHIR']!='-' OR $row['TGLLAHIR']!='0000-00-00') {
			 echo date('d/m/Y',strtotime($row['TGLLAHIR']));
			  } ?>
                </strong>
            <br>
           <p>
            <img alt="<?=$row['ID']?>" src="<?=base_url()?>cetak/cetak_barcode?codetype=Code39&size=50&text=<?=$row['ID']?>" style="height:1cm;width:3.5cm"/>
            </p>
            </div>
            </td>
            <td width="15" align="center" valign="top">&nbsp;</td>
            <td  align="center">
            <div class="box">
            <?php
										$pathfile = 'images/photo_pasien/p_'.$row['ID'].'.jpeg';
									  if (file_exists(UPLOAD_PATH.$pathfile)) {
									  echo '<img src="'.UPLOAD_URL.$pathfile.'" style="height: 5.5cm; width: 4cm">';
									  }  else {
										 
									  echo '<img src="'.IMG_URL.'person_foto.jpg"  style="height: 5.5cm; width: 4cm">';  
									  }
									  
									  ?><br>
			<strong class="font12"><?=$row['NAMA']?></strong><br>
			<strong><?=$row['NOMR']?></strong> &nbsp; &nbsp; &nbsp; &nbsp; 
            <strong>
			<?php if ($row['TGLLAHIR']!='' OR $row['TGLLAHIR']!='-' OR $row['TGLLAHIR']!='0000-00-00') {
			 echo date('d/m/Y',strtotime($row['TGLLAHIR']));
			  } ?>
                </strong>
            
           <p>
            <img alt="<?=$row['ID']?>" src="<?=base_url()?>cetak/cetak_barcode?codetype=Code39&size=50&text=<?=$row['ID']?>" style="height:1cm;width:3.5cm"/>
            </p>
            </div></td>
          </tr>
        </table>
<? endif; ?>        
        </div>
</body>
</html>