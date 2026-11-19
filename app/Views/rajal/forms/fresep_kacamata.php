<div class="text-bold text-lg-center mb-2">UKURAN KACAMATA</div>
<table class="table table-bordered table-hover" width="100%">
  <tr>
    <td width="15%">Dokter</td>
    <td width="35%"><?php echo $this->simrs->get_alldokter_spesifik(@$KDDOKTER, 1, 'seldokter',' AND GELAR_BELAKANG LIKE \'%Sp.M%\''); ?></td>
    <td width="15%">Tanggal Resep</td>
    <td width="35%"><?php echo text_datetime('txttgl_resep',@$TGL_RESEP,'20','required','[Tanggal Resep]') ?></td>
  </tr>
</table>
  <div class="text-center"><img src="<?=UPLOAD_URL?>images/asesmen/gambar_resep_kacamata.png" class="img-fluid" alt="kacamata" style="width: 50%"></div>

<table class="table" width="100%">
<tr>
  <td width="50%" align="center">
     <table width="100%" class="table table-bordered table-hover">
        <tr>
          <td width="20%" rowspan="2">&nbsp;</td>
          <td width="25%" align="center">Sph</td>
          <td colspan="2" align="center">Cyl</td>
        </tr>
        <tr>
          <td width="25%" align="center">D</td>
          <td width="25%" align="center">D</td>
          <td width="30%" align="center">axis</td>
        </tr>
        <tr>
          <td width="20%">buat jauh</td>
          <td width="25%"><?php echo text_('txtsphd_jauh_1',@$SPHD_JAUH_1,'6','','[Sph D Jauh]')?></td>
          <td width="25%"><?php echo text_('txtcyld_jauh_1',@$CYLD_JAUH_1,'6','','[Cyl D Jauh]')?></td>
          <td width="30%"><?php echo text_number_satuan('txtaxis_jauh_1',@$AXIS_JAUH_1,'6','col-8','[Axis Jauh]','<sup style="margin-top:0.7em">o</sup>'); ?></td>
        </tr>
        <tr>
          <td width="20%">buat dekat</td>
          <td width="25%"><?php echo text_('txtsphd_dekat_1',@$SPHD_DEKAT_1,'6','','[Sph D Dekat]')?></td>
          <td width="25%"><?php echo text_('txtcyld_dekat_1',@$CYLD_DEKAT_1,'6','','[Cyl D Dekat]')?></td>
          <td width="30%"><?php echo text_number_satuan('txtaxis_dekat_1',@$AXIS_DEKAT_1,'6','col-8','[Axis Dekat]','<sup style="margin-top:0.7em">o</sup>'); ?></td>
        </tr>
    </table>
    <table class="table table-bordered table-hover" width="100%">
        <tr>
          <td width="20%">Prisma</td>
          <td width="80%"> <?php echo text_awalan_satuan('txtprisma_kanan_1',@$PRISMA_KANAN_1,'5','col-8','[Prisma Kanan]','gr.',''); ?>
  <?php echo text_awalan_satuan('txtprisma_kanan_2',@$PRISMA_KANAN_2,'5','col-8','[Prisma Kanan]','bas',''); ?>
          </td>
      
        </tr>
    </table>   
  </td>
  <td width="50%" align="center">
    <table width="100%" class="table table-bordered table-hover">
        <tr>
          <td width="20%" rowspan="2">&nbsp;</td>
          <td width="25%" align="center">Sph</td>
          <td colspan="2" align="center">Cyl</td>
        </tr>
        <tr>
          <td width="25%" align="center">D</td>
          <td width="25%" align="center">D</td>
          <td width="30%" align="center">axis</td>
        </tr>
        <tr>
          <td width="20%">buat jauh</td>
          <td width="25%"><?php echo text_('txtsphd_jauh_2',@$SPHD_JAUH_2,'6','','[Sph D Jauh]')?></td>
          <td width="25%"><?php echo text_('txtcyld_jauh_2',@$CYLD_JAUH_2,'6','','[Cyl D Jauh]')?></td>
          <td width="30%"><?php echo text_number_satuan('txtaxis_jauh_2',@$AXIS_JAUH_2,'6','col-8','[Axis Jauh]','<sup style="margin-top:0.7em">o</sup>'); ?></td>
        </tr>
        <tr>
          <td width="20%">buat dekat</td>
          <td width="25%"><?php echo text_('txtsphd_dekat_2',@$SPHD_DEKAT_2,'6','','[Sph D Dekat]')?></td>
          <td width="25%"><?php echo text_('txtcyld_dekat_2',@$CYLD_DEKAT_2,'6','','[Cyl D Dekat]')?></td>
          <td width="30%"><?php echo text_number_satuan('txtaxis_dekat_2',@$AXIS_DEKAT_2,'6','col-8','[Axis Dekat]','<sup style="margin-top:0.7em">o</sup>'); ?></td>
        </tr>
    </table>
      <table class="table table-bordered table-hover" width="100%">
        <tr>
          <td width="20%">Prisma</td>
          <td width="80%"><?php echo text_awalan_satuan('txtprisma_kiri_1',@$PRISMA_KIRI_1,'5','col-8','[Prisma Kiri]','gr.',''); ?>
  <?php echo text_awalan_satuan('txtprisma_kiri_2',@$PRISMA_KIRI_2,'5','col-8','[Prisma Kiri]','bas',''); ?></td>
      
        </tr>
    </table>
  </td>
</tr>
</table>

<table class="table table-bordered table-hover" width="100%">
    <tr>
      <td width="15%">Jauhnya centra buat</td>
      <td width="85%"><?php echo text_awalan_satuan('txtcentra_jauh',@$CENTRA_JAUH,'5','col-4','[Jauh]','jauh','mm'); ?>
  <?php echo text_awalan_satuan('txtcentra_dekat',@$CENTRA_DEKAT,'5','col-4','[Dekat]','dekat','mm'); ?></td>
   
    </tr>
</table>
<table class="table table-bordered table-hover" width="100%">
    <tr>
      <td width="15%">Jembatan Hidung</td>
      <td width="15%"><?php echo text_number_satuan('txtjembatan_hidung',@$JEMBATAN_HIDUNG,'5','col-8','[Jembatan Hidung]','mm'); ?></td>
      <td width="20%"><?php $_array_item = ['Supra Basalis'=>'1','Infra Basalis'=>'2']; echo radio_keyval( 'seljembatan_hidung_ukuran_1', @$JEMBATAN_HIDUNG_UKURAN_1, $_array_item, ''); ?></td>
      <td width="15%"><?php echo text_number_satuan('txtjembatan_hidung_ukuran_2',@$JEMBATAN_HIDUNG_UKURAN_2,'5','col-8','[Jembatan Hidung Ukuran]','mm'); ?></td>
      <td width="20%"><?php $_array_item = ['Pro Basalis'=>'1','Retro Basalis'=>'2']; echo radio_keyval( 'seljembatan_hidung_ukuran_3', @$JEMBATAN_HIDUNG_UKURAN_3, $_array_item, ''); ?></td>
    </tr>
</table>
<table class="table table-bordered table-hover" width="100%">
  <tr>
    <td width="15%">Lebarnya Hidung</td>
    <td width="35%"><?php echo text_number_satuan('txtlebar_hidung',@$LEBAR_HIDUNG,'5','col-8','[Lebar Hidung]','mm'); ?></td>
    <td width="15%">Lebarnya muka</td>
    <td width="35%"><?php  echo text_number_satuan('txtlebar_muka',@$LEBAR_MUKA,'5','col-8','[Lebar Muka]','mm'); ?></td>
  </tr>
  <tr>
    <td>Gait</td>
    <td><?php  echo text_number_satuan('txtgait',@$GAIT,'10','col-8','[Gait]','mm'); ?></td>
    <td>Condongnya</td>
    <td><?php  echo text_('txtcondong',@$CONDONG,'100','','[Condong]'); ?></td>
  </tr>
  <tr>
    <td>Jenis dan warna kaca</td>
    <td><?php  echo text_('txtjenis_kaca',@$JENIS_WARNA_KACA,'100','','[Jenis dan Warna Kaca]'); ?></td>
    <td>Model Regangan</td>
    <td> <?php  echo text_('txtregangan',@$MODEL_REGANGAN,'100','','[Model Regangan]'); ?></td>
  </tr>
</table>