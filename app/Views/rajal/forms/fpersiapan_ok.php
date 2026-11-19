
<?php 
if (@$CREATED_BY!='') : 
  echo '<div class="alert alert-default-warning">';
  echo 'Dibuat Oleh : <strong>'.$this->simrs->get_nama_karyawan($CREATED_BY).'</strong> pada <strong>'.dateformatindo($CREATED_DATE,92).'</strong>';
  echo '</div>';
endif;
?>

<table class="table table-bordered" width="100%">
    <tr>
        <td width="15%">Dokter Bedah</td>
        <td width="35%">  <?=$this->simrs->get_alldokter_1($ID_OPERATOR,'1','seloperator')?></td>
        <td width="15%">Dokter Anestesi</td>
        <td width="35%">  
        <?=$this->simrs->get_alldokter_spesifik(@$ID_ANESTESI, '1', 'selanestesi',"AND GELAR_BELAKANG LIKE '%Sp.An%'")?>
        </td>
    </tr>
    <tr>
        <td width="15%">Rencana Operasi</td>
        <td width="35%"><?=text_('selnama_operasi',@$RENCANA_OPERASI,'200','')?></td>
        <td width="15%">Rencana Pembiusan</td>
        <td width="35%"><?=text_('txtrencana_pembiusan',$RENCANA_PEMBIUSAN,'200','')?></td>
    </tr>
    <tr>
        <td width="15%">Tgl. Operasi</td>
        <td width="35%"><?=text_datetime('txttgl_rencana',$TANGGAL_OPERASI,'20','required','[Tgl. Rencana Operasi]')?></td>
        <td width="15%"></td>
        <td width="35%"></td>
    </tr>
</table>    
<table class="table table-bordered" width="100%">
    <tr class="bg-teal">
        <td colspan="4">Persiapan Operasi</td>
       
    </tr>
    <tr>
        <td width="15%">Gelang Pasien</td>
        <td width="35%"><?=radio_ya_tidak_1('selp1',$P1,'')?></td>
        <td width="15%">Penandaan</td>
        <td width="35%"><?=radio_ya_tidak_1('selp2',$P2,'')?></td>
    </tr>
    <tr>
        <td>Puasa</td>
        <td><?php 
        $array_item = array('0'=>'Tidak','1'=>'Ya, Mulai Jam ');
        echo  radio_with_text('p3',$P3,$array_item,'');
        ?>
        </td>
        <td>Profilaksis</td>
        <td><?=radio_ya_tidak_1('selp4',$P4,'')?></td>
    </tr>
    <tr>
        <td>Cukur</td>
        <td><?=radio_ya_tidak_1('selp5',$P5,'')?></td>
        <td>Lavemen</td>
        <td><?php 
         $array_item = array('0'=>'Tidak','1'=>'Ya, Jelaskan');
        echo  radio_with_text('p6',$P6,$array_item,'');
       ?></td>
    </tr>
    <tr>
        <td>Personal Hygiene</td>
        <td><?=radio_ya_tidak_1('selp7',$P7,'')?></td>
        <td>Gigi Palsu</td>
        <td><?php 
        $array_item = array('0'=>'Tidak','1'=>'Ya, Lepas / Tidak ');
        echo  radio_with_text('p8',$P8,$array_item,''); ?></td>
    </tr>
    <tr>
        <td>Soft Lens</td>
        <td><?php
         $array_item = array('0'=>'Tidak','1'=>'Ya, Lepas / Tidak ');
         echo  radio_with_text('p9',$P9,$array_item,'');
        ?></td>
        <td>Cat Kuku</td>
        <td><?=radio_ya_tidak_1('selp10',$P10,'')?></td>
    </tr>
    <tr>
        <td>Aksesoris</td>
        <td><?=radio_ya_tidak_1('selp11',$P11,'')?></td>
        <td>Tampon</td>
        <td><?php 
      $array_item = array('0'=>'Tidak','1'=>'Ya, di bagian');
      echo  radio_with_text('p12',$P12,$array_item,''); ?></td>
    </tr>
</table>    
<table class="table table-bordered" width="100%">
    <tr class="bg-teal">
        <td colspan="4">Dokumen RM Anestesi Regional/General</td>
       
    </tr>
    <tr>
        <td width="15%">Hand Over</td>
        <td width="35%"><?=radio_ya_tidak_1('selanreg1',$DOK_ANLOKAL_1,'')?></td>
        <td width="15%">Asesmen Pra Anestesi</td>
        <td width="35%"><?=radio_ya_tidak_1('selanreg2',$DOK_ANREG_2,'')?></td>
    </tr>
    <tr>
        <td>Asesmen Pra Bedah</td>
        <td><?=radio_ya_tidak_1('selanreg3',$DOK_ANREG_3,'')?></td>
        <td>Persetujuan Tindakan</td>
        <td><?=radio_ya_tidak_1('selanreg4',$DOK_ANREG_4,'')?></td>
    </tr>
    <tr>
        <td>Persetujuan Anestesi Regional</td>
        <td><?=radio_ya_tidak_1('selanreg5',$DOK_ANREG_5,'')?></td>
        <td>Persetujuan Anestesi General</td>
        <td><?=radio_ya_tidak_1('selanreg6',$DOK_ANREG_6,'')?></td>
    </tr>
    <tr>
        <td>Pembayaran</td>
        <td>
        <?php
        $_dok_anreg_7 = explode ('|', $DOK_ANREG_7,2);
        $array_item = array('BPJS'=>'1','Umum'=>'2','Asuransi'=>'3');
        echo radio_keyval('anreg7', @$_dok_anreg_7[0],$array_item,'');
        echo '<br>Motivasi biaya : '.text_simple_size('txtanreg7', @$_dok_anreg_7[1],'100','','30');
       ?></td>
        <td></td>
        <td></td>
    </tr>
   
</table>    
<table class="table table-bordered" width="100%">
    <tr class="bg-teal">
        <td colspan="4">Dokumen RM Anestesi Lokal</td>
       
    </tr>
    <tr>
        <td width="15%">Hand Over</td>
        <td width="35%"><?=radio_ya_tidak_1('selanlokal1',$DOK_ANLOKAL_1,'')?></td>
        <td width="15%">Asesmen Pra Anestesi Lokal</td>
        <td width="35%"><?=radio_ya_tidak_1('selanlokal2',$DOK_ANLOKAL_2,'')?></td>
    </tr>
    <tr>
        <td>Asesmen Pra Bedah</td>
        <td><?=radio_ya_tidak_1('selanlokal3',$DOK_ANLOKAL_3,'')?></td>
        <td>Persetujuan Tindakan</td>
        <td><?=radio_ya_tidak_1('selanlokal4',$DOK_ANLOKAL_4,'')?></td>
    </tr>
    <tr>
        <td>Persetujuan Anestesi Lokal</td>
        <td><?=radio_ya_tidak_1('selanlokal5',$DOK_ANLOKAL_5,'')?></td>
        <td>SSC Anestesi Lokal</td>
        <td><?=radio_ya_tidak_1('selanlokal6',$DOK_ANLOKAL_6,'')?></td>
    </tr>
    <tr>
        <td>Pemantauan Anestesi Lokal</td>
        <td><?=radio_ya_tidak_1('selanlokal7',$DOK_ANLOKAL_7,'')?></td>
        <td>Pembayaran</td>
        <td><?php 
      $_dok_anlokal_8 = explode ('|', $DOK_ANLOKAL_8,2);
      $array_item = array('BPJS'=>'1','Umum'=>'2','Asuransi'=>'3');
      echo radio_keyval('anlokal8',  @$_dok_anlokal_8[0],$array_item,'');
      echo '<br>Motivasi biaya : '.text_simple_size('txtanlokal8',  @$_dok_anlokal_8[1],'100','','30');
       ?>
       
    </tr>
   
</table>    
<table class="table table-bordered" width="100%">
    <tr class="bg-teal">
        <td colspan="4">Dokumen RM Sedasi</td>
       
    </tr>
    <tr>
        <td width="15%">Hand Over</td>
        <td width="35%"><?=radio_ya_tidak_1('selsedasi1',$DOK_SEDASI_1,'')?></td>
        <td width="15%">Asesmen Pra Sedasi</td>
        <td width="35%"><?=radio_ya_tidak_1('selsedasi2',$DOK_SEDASI_2,'')?></td>
    </tr>
    <tr>
        <td>Persetujuan Sedasi</td>
        <td><?=radio_ya_tidak_1('selsedasi3',$DOK_SEDASI_3,'')?></td>
        <td>Catatan Pemantauan Sedasi</td>
        <td><?=radio_ya_tidak_1('selsedasi4',$DOK_SEDASI_4,'')?></td>
    </tr>
    <tr>
        <td>Catatan Pemantauan Pasca Sedasi</td>
        <td><?=radio_ya_tidak_1('selsedasi5',$DOK_SEDASI_5,'')?></td>
        <td>Pembayaran</td>
        <td>
        <?php 
         $_dok_sedasi_6 = explode ('|', $DOK_SEDASI_6,2);
         $array_item = array('BPJS'=>'1','Umum'=>'2','Asuransi'=>'3');
         echo radio_keyval('sedasi6',   @$_dok_sedasi_6[0],$array_item,'');
         echo '<br>Motivasi biaya : '.text_simple_size('txtsedasi6',   @$_dok_sedasi_6[1],'100','','30');
         ?>    
       </td>
    </tr>
</table>    
<table class="table table-bordered" width="100%">
    <tr>
        <td width="15%">Alat / Barang yang dibawakan ke IB</td>
        <td width="85%"><?=radio_ya_tidak_1('selalat_bantu',$ALAT_BANTU,1)?>
            <table class="table table-bordered" width="80%"  id="tbl_alat" >
                <tr>
                    <td width=7%">No</td>
                    <td width="50%">Nama Alat Bantu</td>
                    <td width="23%">Jumlah</td>  
                </tr>
                <tr>
                    <td>1.</td>
                    <td><?=text_('txtalat1',$alat1,'200','')?></td>
                    <td><?=text_('txtalat1_jumlah',$alat1_jumlah,'10','')?></td>  
                </tr>
                <tr>
                    <td>2.</td>
                    <td><?=text_('txtalat2',$alat2,'200','')?></td>
                    <td><?=text_('txtalat2_jumlah',$alat2_jumlah,'10','')?></td>  
                </tr>
                <tr>
                    <td>3.</td>
                    <td><?=text_('txtalat3',$alat3,'200','')?></td>
                    <td><?=text_('txtalat3_jumlah',$alat3_jumlah,'10','')?></td>  
                </tr>
               
            </table>    
        </td>
    </tr>
    <tr>
        <td>Catatan</td>
        <td><?=textarea_('txtcatatan',$CATATAN,'255','ckeditor','[Catatan]')?></td>
    </tr>
</table> 
<table class="table table-bordered" width="80%">
    <tr>
        <td width="15%">Perawat Pemindah</td>
        <td width="35%"><?=$this->simrs->get_allperawat_1($PERAWAT_PEMINDAH,'1','selperawat_pemindah')?></td>  
        <td width="15%">Perawat Penerima</td>
        <td width="35%"><?=$this->simrs->get_allperawat_1($PERAWAT_PENERIMA,'','selperawat_penerima')?></td>  
    </tr>
</table>   