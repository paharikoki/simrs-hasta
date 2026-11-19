<table class="table table-bordered table-hover" width="100%">
  <tr>
    <td width="15%">Tgl periksa</td>
    <td width="35%"><?=text_datetime('txttgl',@$TANGGAL,'20','required','[Tanggal Periksa]')?></td>
    <td width="15%">Petugas Medis</td>
    <td width="35%"><?php echo $this->simrs->get_karyawan_medis(@$PETUGAS_MEDIS, 1) ?></td>
  </tr>

  <tr>
    <td width="15%">No. Abokat</td>
    <td width="35%"><?=text_('txtabokat',@$NO_ABOKAT,'50','required','[No. Abokat]')?></td>
    <td width="15%">Cara Dirawat</td>
    <td width="35%"><?php echo ($jenis_layanan == 2) ? 'IGD' : (($jenis_layanan == 3) ? 'Rawat jalan' : 'Rawat inap'); ?></td>
  </tr>
</table>
<table class="table table-bordered table-hover" width="100%">
  <tr class="bg-teal">
    <td>Tempat dirawat</td>
  </tr>
   <tr>
    <td>
      <?php
        $qr = $this->db->query("select a.JAMREG,a.KELUARPOLY,b.NAMA as poly
from t_pendaftaran a 
left join m_poly b on a.KDPOLY=b.ID
where a.IDXDAFTAR='".$idxdaftar."' and a.BATAL=0 order by a.JAMREG asc");
   $qr1 = $this->db->query("select a.TGL_MASUKRS,a.TGL_KELUARRS,b.NAMA as namaruang,a.NOTT
from t_history_ranap a 
left join m_ruang b on a.IDRUANG=b.ID
where a.IDXDAFTAR='".$idxdaftar."' and a.STATUSID=1 order by a.TGL_MASUKRS asc");
        echo '<table class="table table-bordered table-hover" width="100%">';
        echo '<tr class="bg-secondary">';
        echo '<td width="20%">Klinik/Ruang</td>';
        echo '<td width="40%">Tanggal Masuk</td>';
        echo '<td width="40%">Tanggal Keluar</td>';
        echo '</tr>';
        foreach ($qr->getResultArray() as $rr) {
          echo '<tr>';
          echo '<td width="20%">'.$rr['poly'].'</td>';
          echo '<td width="40%">'.date_empty_1970(dateformatindo($rr['JAMREG'],92)).'</td>';
          echo '<td width="40%">'.date_empty_1970(dateformatindo($rr['KELUARPOLY'],92)).'</td>';
          echo '</tr>';
        }
         foreach ($qr1->getResultArray() as $rr1) {
          echo '<tr>';
          echo '<td width="20%">'.$rr1['namaruang'].' / '.$rr1['NOTT'].'</td>';
          echo '<td width="40%">'.date_empty_1970(dateformatindo($rr1['TGL_MASUKRS'],92)).'</td>';
          echo '<td width="40%">'.date_empty_1970(dateformatindo($rr1['TGL_KELUARRS'],92)).'</td>';
          echo '</tr>';
        }
        echo '</table>';
      ?>
    </td>
  </tr>
</table>
<table class="table table-bordered table-hover" width="100%">
  <tr>
    <td width="15%">Tanggal Keluar</td>
    <td width="35%"><?=text_datetime('txttglkeluar',@$TANGGAL_KELUAR,'20','required','[Tanggal Keluar]')?></td>
     <td width="15%">Sebab Keluar</td>
    <td width="35%"><?=text_('txtsebab_keluar',@$SEBAB_KELUAR,'100','required','[Sebab Keluar]')?></td>
  </tr>
   <tr>
    <td width="15%">Diagnosa Akhir</td>
    <td width="35%"><?=text_('txtdiagnosa_akhir',@$DIAGNOSA_AKHIR,'100','required','[Diagnosa Akhir]')?></td>
     <td width="15%">Faktor Resiko</td>
    <td width="35%"><?=text_('txtfaktor_resiko',@$FAKTOR_RESIKO,'100','','[Faktor Resiko]')?></td>
  </tr>
</table>
<table class="table table-bordered table-hover" width="100%">
  <tr  class="bg-teal">
    <td colspan="4">Operasi</td>
  </tr>
  <tr>
    <td width="15%">Ahli Bedah</td>
    <td width="35%"><?=$this->simrs->get_alldokter(@$DOKTER_OP,'')?></td>
    <td width="15%">Scrub Nurse</td>
    <td width="35%"><?=$this->simrs->get_allperawat(@$PERAWAT_SCRUB, '')?></td>
  </tr>
  <tr>
    <td width="15%">Jenis Operasi</td>
    <td width="35%"><?php $array_item = array('App' => '1', 'Hernia' => '2', 'CABG' => '3'); echo checkbox_lain('seljenis_operasi',@$JENIS_OP,$array_item,'100','','30'); ?></td>
    <td width="15%">Tipe Operasi</td>
    <td width="35%"><?php $array_item = array('Terbuka'=>'1','Tertutup'=>'2'); echo radio_keyval('seltipe_operasi',@$TIPE_OP,$array_item,'100','','30'); ?></td>
  </tr>
   <tr>
    <td width="15%">Lama Operasi</td>
    <td width="35%"><?php $array_item = array('Bersih'=>'1','Bersih Kontaminasi'=>'2','Kontaminasi'=>'3','Kotor'=>'4'); echo radio_keyval('sellama_operasi',@$LAMA_OP,$array_item,'100','','30'); ?></td>
    <td width="15%">ASA Score</td>
    <td width="35%"><?php $array_item = array('1 jam'=>'1','2 jam'=>'2','5 jam'=>'3'); echo radio_keyval('selasa_skor',@$ASA_SKOR,$array_item,'100','','30'); ?></td>
  </tr>
   <tr>
    <td width="15%">Risk Score</td>
    <td width="35%"><?=text_('txtrisk_skor',@$RISK_SKOR,'10','','[Risk Score]')?></td>
    <td width="15%"></td>
    <td width="35%"></td>
  </tr>
</table>
<table class="table table-bordered table-hover" width="100%">
  <tr  class="bg-teal">
    <td colspan="4">Pemasangan Alat</td>
  </tr>
  <tr>
    <td width="15%">Intra vena cateter perifer</td>
    <td width="35%"><?=text_datetime('txtintra_vena_cateter_perifer_1',@$CATETER_PERIFER_1,'20','','[Intra vena cateter perifer]')?> s/d 
    <?=text_datetime('txtintra_vena_cateter_perifer_2',@$CATETER_PERIFER_2,'20','','[Intra vena cateter perifer]')?>
    </td>
    <td width="15%">Intra vena cateter sentral</td>
    <td width="35%"><?=text_datetime('txtintra_vena_cateter_sentral_1',@$CATETER_SENTRAL_1,'20','','[Intra vena cateter sentral]')?> s/d 
    <?=text_datetime('txtintra_vena_cateter_sentral_2',@$CATETER_SENTRAL_2,'20','','[Intra vena cateter sentral]')?></td>
  </tr>
  <tr>
    <td width="15%">Kateter Urine</td>
    <td width="35%"><?=text_datetime('txtkateter_urine_1',@$CATETER_URINE_1,'20','','[Kateter Urine]')?> s/d 
    <?=text_datetime('txtkateter_urine_2',@$CATETER_URINE_2,'20','','[Kateter Urine]')?></td>
    <td width="15%">Ventilasi Mekanik</td>
    <td width="35%"><?=text_datetime('txtventilasi_mekanik_1',@$VENTILASI_MEKANIK_1,'20','','[Ventilasi Mekanik]')?> s/d 
    <?=text_datetime('txtventilasi_mekanik_2',@$VENTILASI_MEKANIK_2,'20','','[Ventilasi Mekanik]')?>
    </td>
  </tr>
  
</table>
<table class="table table-bordered table-hover" width="100%">
 
  <tr>
    <td width="15%">Nama Antibiotika</td>
    <td width="35%"><?php	
    $array_item = [ '1' => 'Tidak Ada', '2' => 'Ada' ];
    echo radio_with_text( 'antibiotika', @$ANTIBIOTIKA, $array_item, 'required' );
    ?></td>

    <td width="15%">Profilaksis / Pengobatan</td>
    <td width="35%"><?=text_('txtprofilaksis',@$PROFILAKSIS,'250','','[Profilaksis / Pengobatan]')?></td>
  </tr>
  <tr>
    <td width="15%">Nama / Jenis Obat</td>
    <td width="35%"><?=text_('txtjenis_obat',@$JENIS_OBAT,'250','','[Nama / Jenis Obat]')?></td>
    <td width="15%"></td>
    <td width="35%"></td>
  </tr>
  
</table>
<table class="table table-bordered table-hover" width="100%">
  <tr  class="bg-teal">
    <td colspan="4">Infeksi Nosokomial yang terjadi</td>
  </tr>
  <tr>
    <td width="15%">Bakteremia / sepsis</td>
    <td width="35%"><?=text_('txtbakteremia',@$BAKTEREMIA,'250','required','[Bakteremia/sepsis]')?></td>
    <td width="15%">VAP</td>
    <td width="35%"><?=text_('txtvap',@$VAP,'250','required','[VAP]')?></td>
  </tr>
  <tr>
    <td width="15%">Infeksi saluran kemih</td>
    <td width="35%"><?=text_('txtinfeksi_saluran_kemih',@$INFEKSI_KEMIH,'250','required','[Infeksi saluran kemih]')?></td>
    <td width="15%">Infeksi luka operasi</td>
    <td width="35%"><?=text_('txtinfeksi_luka_operasi',@$INFEKSI_LUKA_OP,'250','required','[Infeksi luka operasi]')?></td>
  </tr>
   <tr>
    <td width="15%">Dekubitus</td>
    <td width="35%"><?=text_('txtdekubitus',@$DEKUBITUS,'250','required','[Dekubitus]')?></td>
    <td width="15%">Phlebitis</td>
    <td width="35%"><?=text_('txtplenitis',@$PLENITIS,'250','required','[Phlebitis]')?></td>
  </tr>
</table>