
<table class="table table-bordered table-hover" width="100%">
    <tr>
        <td width="15%">Nama Operasi</td>
        <td width="35%"><?=text_('txtnama_operasi',$nama_operasi,'255','required','[Nama Operasi]')?></td>
        <td width="15%">Ruang Operasi </td>
        <td width="35%"><?php
      $qruang = $this->mok->qkamar_ok();
      echo '<select name="selidkamar_ok" id="selidkamar_ok" class="form-control form-control-sm select2 required">';
      echo '<option value="">[Pilih NoTT]</option>';
      foreach ($qruang->getResult() as $row) {
        $sel = ($row->NOTT==@$nott_ok)?' selected':'';
        echo '<option value="'.$row->NOTT.'"'.$sel.'>'.$row->NOTT.'</option>';

      }  
      echo '</select>';
      ?></td>
    </tr>
    <tr>
        <td width="15%">Tanggal, Jam Mulai</td>
        <td width="35%"><?=text_datetime('txtjam_mulai',date('d-m-Y H:i',strtotime($jam_mulai)),'20','required col-6','[Tgl. Jam Mulai Operasi]')?></td>
        <td width="15%">Tanggal, Jam Selesai</td>
        <td width="35%"><?=text_datetime('txtjam_selesai',date('d-m-Y H:i',strtotime($jam_selesai)),'20','required col-6','[Tgl. Jam Selesai Operasi]')?></td>
    </tr>
    <tr>
        <td width="15%">Jenis Operasi</td>
        <td width="35%"><?php
      $array_item =['Cito'=>'c','Elektif'=>'e'];
			echo radio_keyval('seljenis',$jenis,$array_item,'required');
      ?></td>
        <td width="15%">Golongan Operasi</td>
        <td width="35%"><?php
      $array_item =['Kecil'=>'1','Sedang'=>'2','Besar'=>'3','Khusus'=>'4'];
			echo checkbox_1('selgolongan_op',$GOLONGAN_OP,$array_item,'required');
      ?></td>
    </tr>
    <tr>
        <td width="15%">Jenis Anestesi</td>
        <td width="35%"><?php
      $array_item =['General'=>'1','Regional'=>'2','Lokal'=>'3'];
			echo checkbox_1('seljenis_anestesi',$JENIS_ANESTESI,$array_item,'required');
      ?></td>
        <td width="15%">Komplikasi</td>
        <td width="35%">
        <?php
        $array_item =['0'=>'Tidak','1'=>'Ya, Sebutkan'];
        echo radio_with_text('komplikasi',$KOMPLIKASI,$array_item,'');
        ?>

        </td>
    </tr>
    <tr>
        <td width="15%">Dikirim Untuk Pemeriksaan</td>
        <td width="35%"><?=radio_ya_tidak('seldikirim',$DIKIRIM_PEMERIKSAAN,'')?>
            <div id="dikirim_ya">
            <?php
            $array_item = ['PA'=>'1','VC'=>'2','Kultur'=>'3','Analisa'=>'4'];
			echo checkbox_lain('seldikirim_ya',$DIKIRIM_PEMERIKSAAN_YA,$array_item,'150','','30'); 
            ?>
            </div>
        </td>
        <td width="15%">Jaringan yang di eksisi / insisi</td>
        <td width="35%"><?=text_('txtjaringan',$JARINGAN_SISI,'255','','[Jaringan yang di eksisi / insisi]')?></td>
    </tr>
    <tr>
        <td width="15%">Transfusi</td>
        <td width="35%"><?=text_('txttranfusi',$TRANFUSI,'255','','[Transfusi]')?>
            Labu
        </td>
        <td width="15%">Drain/Tampon</td>
        <td width="35%"><?=radio_ya_tidak('seldrain_tampon',$DRAIN_TAMPON,'')?></td>
    </tr>
    <tr>
        <td width="15%">Perdarahan</td>
        <td width="35%"><?=text_('txtperdarahan',$PERDARAHAN,'10','','[Perdarahan]')?></td>
        <td width="15%">Nomor dan Jenis Implan</td>
        <td width="35%"><?=text_('txtjenis_implan',$JENIS_IMPLAN,'100','','[Nomor dan Jenis Implan]')?></td>
    </tr>

</table>
<table class="table table-bordered table-hover" width="100%">
    <tr>
        <td width="15%">Operator</td>
        <td width="35%"><?=$this->simrs->get_alldokter_1(@$operator,'1','seloperator')?></td>
        <td width="15%">Anestesi</td>
        <td width="35%"><?=$this->simrs->get_alldokter_spesifik(@$anestesi,'1','selanestesi'," AND GELAR_BELAKANG LIKE '%Sp.An%'")?></td>
    </tr>
    <tr>
        <td width="15%">Asisten I</td>
        <td width="35%"><?=$this->simrs->get_allperawat_1(@$asisten_1,'1','selasisten_1')?></td>
        <td width="15%">Asisten II</td>
        <td width="35%"><?=$this->simrs->get_allperawat_1(@$asisten_2,'','selasisten_2')?></td>
    </tr>
    <tr>
        <td width="15%">Instrumen</td>
        <td width="35%"><?=$this->simrs->get_allperawat_1(@$instrumen,'','selinstrumen')?></td>
        <td width="15%"></td>
        <td width="35%"></td>
    </tr>
</table>
<table class="table table-bordered table-hover" width="100%">
    <tr>
        <td colspan="4">Diagnosa</td>
    </tr>
    <tr>
        <td width="15%">Diagnosa pra bedah</td>
        <td width="35%"><?=text_('txtdiag_pra_bedah',$diag_pra_bedah,'255','required','[Diagnosa Pra Bedah]')?></td>
        <td width="15%">Diagnosa pasca bedah</td>
        <td width="35%"><?=text_('txtdiag_pasca_bedah',$diag_pasca_bedah,'255','required','[Diagnosa Pasca Bedah]')?></td>
    </tr>
   
</table>
<table class="table table-bordered table-hover" width="100%">
 
    <tr>
        <td width="15%">Laporan Prosedur Operasi dan Rincian Temuan</td>
        <td width="35%"><?=textarea_('txtlaporan',$LAPORAN_RINCIAN,'2000','required ckeditor','[Laporan Prosedur Operasi dan Rincian Temuan]')?></td>
        <td width="15%">Instruksi Pasca Bedah</td>
        <td width="35%"><?=textarea_('txtinstruksi_pasca',$INSTRUKSI_PASCA,'2000','required ckeditor','[Instruksi Pasca Bedah]')?></td>
    </tr>
   
</table>