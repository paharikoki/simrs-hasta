<table class="table table-bordered" width="100%">
    <tr>
      <td width="15%">Rekonsiliasi Obat Saat</td>
      <td width="35%">
      <?php $_array_item = ['Admisi ( Awal Masuk Ranap )'=>'1','Transfer'=>'2','Discharge / pulang'=>'3'];
        echo radio_keyval( 'selrekonsiliasi', @$REKONSILIASI, $_array_item, 'required');
      ?>
      </td>
      <td width="15%">Tanggal Memakai</td>
      <td width="35%"><?php echo text_date('txttgl_pemberian',@$TANGGAL_PEMBERIAN,'required'); ?></td>
    </tr> 
    <tr>
      <td>Nama Obat</td>
      <td>
      <?php 
        echo text_('txtnama_obat',@$NAMA_OBAT,'255','required','[Nama Obat]');
      ?>
      </td>
      <td>Dosis</td>
      <td><?php echo text_('txtdosis',@$DOSIS,'255','required','[Dosis]'); ?></td>
    </tr> 
    <tr>
      <td>Frekuensi</td>
      <td>
     <?php echo text_('txtfrekuensi',@$FREKUENSI,'255','required','[Frekuensi]'); ?>
      </td>
      <td>Cara Pemberian</td>
      <td><?php echo text_('txtcara_pemberian',@$CARA_PEMBERIAN,'255','required','[Cara Pemberian]'); ?></td>
    </tr>
    <tr>
      <td>Tindak Lanjut Dokter</td>
      <td>
      <?php $_array_item = ['Lanjut dengan aturan pakai sama seperti semula'=>'1','Stop'=>'2','Obat Baru'=>'3'];
        echo checkbox_1( 'seltindak_lanjut', @$TINDAK_LANJUT, $_array_item, 'required');
      ?>
      </td>
      <td>Keterangan</td>
      <td><?php echo text_('txtketerangan',@$KETERANGAN,'255','','[Perubahan Aturan Pakai / Keterangan]'); ?></td>
    </tr>
</table>     