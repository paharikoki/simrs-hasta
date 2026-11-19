<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
$this->db = db_connect();
// echo datenow();
?>
<table class="table table-bordered table-hover" width="100%" id="tblgambar">
    <tr>
        <td width="40%"><img src="<?=$this->simrs->dsp_diag_img($id_gambar)?>" alt="gambar asesmen" width="400" style="margin: auto;" id="tern"/>
        </td>
        
        <td width="60%"> 
        <?php
             $qnotes = $this->mrajal->get_img_anno($idxpasien,$idxdaftar);

  $jumnotes = $qnotes->getNumRows();
  $z =1;
  foreach ($qnotes->getResultArray() as $rnotes) {
      
    $dsp_note=trim($rnotes['note']);
   echo $z.'. '.$dsp_note.'';
   if (session()->get('idp')==$rnotes['CREATED_BY']): 
   echo '<a href="#" id="delklik" kode="'.$rnotes['ID'].'" title="Hapus"> <i class="fas fa-times"> </i></a>';
   endif;
   echo '<input type="hidden" name="x'.$z.'" value="'.$rnotes['x1'].'" ><input type="hidden" name="y'.$z.'" value="'.$rnotes['y1'].'"><input type="hidden" name="h'.$z.'" value="'.$rnotes['height'].'"><input type="hidden" name="w'.$z.'" value="'.$rnotes['width'].'"><input type="hidden" name="n'.$z.'" value="'.$rnotes['note'].'">';
   echo '<br><br>';
   $z++;
     }
     ?>
      
            <?php
           
			$STATUS_LOKALIS = $this->mrajal->get_status_lokalis($idxdaftar,$idxpasien);
            ?>
  <p>Pemeriksaan Fisik : <br><?=textarea_('txtstatus_lokalis',$STATUS_LOKALIS,'700','','[Pemeriksaan Fisik]')?></p> 
        </td>
    </tr>
</table>

<?php include (APPPATH."Views/rajal/forms/inc.imgnotes_script.php"); ?>	