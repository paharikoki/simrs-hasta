<table class="table table-bordered table-hover" width="100%">
        <tr class="bg-teal">
          <td width="30%"><p><strong>TRIASE (DIISI   OLEH DOKTER/ PERAWAT TRIASE IGD)</strong></p></td>
          <td><?php
          if ( $CREATED_BY != '' ):
            echo ' <strong>&nbsp; &nbsp; Diisi Oleh : ';
          $qu = $this->mapp->users_select($CREATED_BY);
          $ru = $qu->getResult('array');
          $title = ( @$ru[ 0 ][ 'GELAR_DEPAN' ] != '' ) ? $ru[ 0 ][ 'GELAR_DEPAN' ] : '';
          $gelar = ( @$ru[ 0 ][ 'GELAR_BELAKANG' ] != '' ) ? $ru[ 0 ][ 'GELAR_BELAKANG' ] : '';
          $nama = @$ru[ 0 ][ 'FIRSTNAME' ].' '. @$ru[ 0 ][ 'LASTNAME' ];
          echo $title . '' .  $nama . '' . $gelar . '</strong><br>';
          endif;
          ?>
            Tanggal dan Jam Masuk Triase <br>
            <?=text_datetime('txttgl_masuk',dateformatindo($TANGGAL_MASUK,92),'20','required col-sm-4','')?></td>
        </tr>
      </table>
      <table class="table table-bordered table-hover" width="100%">
        <tr>
          <td width="15%">Cara Masuk</td>
          <td width="30%"><?=get_jenis_rujukan($cara_masuk)?>
           </td>
          <td width="15%"> Transportasi ke IGD </td>
          <td><?php
          $array_item = jenis_transportasi();
          echo radio_with_text( 'transportasi', $TRANSPORTASI, $array_item, 'required' );
          ?></td>
        </tr>
        <tr>
          <td width="15%">Jenis Pelayanan</td>
          <td colspan="3"><?php
          $array_item = [ 'Bedah' => '1', 'Non Bedah' => '2', 'Kebidanan' => '3', 'Anak' => '4', 'Psikiatrik' => '5' ];
          echo radio_keyval( 'seljenis_pelayanan', $JENIS_PELAYANAN, $array_item, 'required' );

          ?></td>
        </tr>
      </table>
      <table class="table table-bordered table-hover" width="100%">
        <tr>
          <td width="20%">Keluhan Utama</td>
          <td><?php echo textarea_('txtkeluhan_utama', $KELUHAN_UTAMA, '255','required ckeditor', '[Keluhan Utama]'); ?></td>
        </tr>
        <tr>
          <td width="20%">Alergi</td>
          <td><?php
          $array_item = [ '0' => 'Tidak', '1' => 'Ada ' ];
          echo radio_with_text( 'alergi', $ALERGI, $array_item, '' );
          ?></td>
        </tr>
        <tr>
          <td width="20%">Pemeriksaan Fisik</td>
          <td>
          <?php
           echo text_awalan_satuan('txtkeadaan_umum',@$KEADAAN_UMUM,'255','col-10','[Keadaan Umum]','Keadaan Umum','');
          echo text_awalan_satuan('txtgcs',@$GCS,'5','col-3','[GCS]','GCS','');

          ?>
           </td>
        </tr>
        <tr>
          <td width="20%">Tanda-tanda Vital</td>
          <td><table width="100%">
              <tr class="border-bottom">
                <td width="15%">Tekanan Darah</td>
                <td width="35%"><?php
			
          echo text_awalan_satuan('txttekanan_darah',@$TEKANAN_DARAH,'5','col-3','[Tekanan Darah Sistole]','Sistole','mmHg');
          echo text_awalan_satuan('txttekanan_darah_diastole',$TEKANAN_DARAH_DIASTOLE,'5','col-3','[Tekanan Darah Diastole]','Diastole','mmHg');
          ?></td>
								 <td>Nadi</td>
                <td><?php
                echo text_number_satuan('txtnadi',@$NADI,'5','col-3','[Nadi]','x/menit');
                  $array_item = [ 'Reguler' => '1', 'Ireguler' => '0' ];
                  echo radio_keyval( 'selnadi_note', $NADI_NOTE, $array_item, 'required');

                  ?></td>
              
              </tr>
              <tr>
                 <td width="15%">RR</td>
                <td><?php
                  echo text_number_satuan('txtrr',@$PERNAFASAN,'5','col-3','[RR]','x/menit');
              
                ?>
                 </td>
                <td>SpO2</td>
                <td><?php
                echo text_number_satuan('txtspo2',@$SPO2,'5','col-3','[SpO2]',' % ');
                ?>
                </td>
              </tr>
              <tr>
                <td>Suhu</td>
                <td><?php
                echo text_number_satuan('txtsuhu',@$SUHU,'5','col-3','[Suhu]','<sup style="margin-top:0.7em">o</sup>C');
                ?>
                 </td>
                <td>GDS</td>
                <td><?php
                 echo text_number_satuan('txtgds',@$GDS,'5','col-3','[GDS]','  mg/dl ');
                ?>
                  Mg/dl</td>
              </tr>
            </table></td>
        </tr>
      </table>
      <table class="table table-bordered table-hover" width="100%">
        <tr>
          <td width="20%">Jenis Kegawatan</td>
          <td><?php
          $array_item = [];
          foreach ( level_triase() as $_lvl ) {
            $array_item[ label_triase( $_lvl ) ] = $_lvl;
          }
          echo radio_keyval( 'seljenis_kegawatan', $JENIS_KEGAWATAN, $array_item, 'required simple' );
          ?></td>
        </tr>
      </table>
      <?php
      $_level_val = [ 'P1' => $P1, 'P2' => $P2, 'P3' => $P3, 'P4' => $P4, 'P5' => $P5, 'P0' => $P0 ];
      foreach ( $_level_val as $_lvl => $_val ) :
        $_kol = strtolower( kolom_triase( $_lvl ) );
        $_kat = kategori_triase( $_lvl );
        ?>
      <table id="<?=$_kol?>" class="table table-bordered">
        <tr>
          <td style="background-color:<?=$_kat['bgcolor']?>;color:<?=$_kat['fontcolor']?>"><strong><?=strtoupper(label_triase($_lvl))?> - <?=strtoupper($_kat['kategori'])?></strong></td>
        </tr>
        <tr>
          <td><strong><?=$_kat['uraian']?></strong><br><br>
            <?php
            echo checkbox_lain( 'sel' . $_kol, $_val, indikator_triase( $_lvl ), '50', '', '20' );
            ?></td>
        </tr>
      </table>
      <?php endforeach; ?>
      <table class="table table-bordered table-hover" width="100%">
        <tr>
          <td width="20%">Kriteria Kegawat daruratan sesuai <br>Permenkes No 47 Th 2018</td>
          <td><?php
          $array_item = ['Mengancam nyawa, membahayakan diri dan orang lain / lingkungan'=>1,
          'Adanya gangguan pada jalan nafas, pernafasan dan sirkulasi'=>2,
          'Adanya Penurunan kesadaran'=>3,
          'Adanya gangguan hemodinamik'=>4,
          'Memerlukan tindakan segera'=>5,
          'Tidak Memerlukan Kegawatan'=>6
        ];
          echo checkbox_1('selkegawatan',@$KEGAWAARUDARATAN,$array_item,'');
          ?></td>
        </tr>
        <tr>
          <td width="20%">Keterangan Lain</td>
          <td><?php
          echo text_( 'txtketerangan', $KETERANGAN, '255', '', $placeholder = '[Keterangan Lain]' );
          ?></td>
        </tr>
        <tr>
          <td width="20%">Keputusan</td>
          <td><?php
          echo '<div class="col-sm-4 radio-inline">Jam :' . text_datetime( 'txttgl_keputusan', $JAM_KEPUTUSAN, '20', 'required', '' ) . '</div>';
          $array_item = [ 'Ruang Resusitasi IGD' => '1', 'Ruang Non Resusitasi IGD' => '2', 'Klinik 24 Jam IGD' => '3' ];
          echo checkbox_lain( 'selkeputusan', $KEPUTUSAN, $array_item, $maxchar = '50', $addclass = '', $size = '20' );
          ?></td>
        </tr>
       
      </table>
<script>
<?php
 /* validate for checkbox with Lain-lain */
$_arrcek_lain = array("#txtselp1"=>"selp1","#txtselp2"=>"selp2","#txtselp3"=>"selp3","#txtselp4"=>"selp4","#txtselp5"=>"selp5","#txtselp0"=>"selp0","#txtselkeputusan"=>"selkeputusan","#txtselspesialis"=>"selspesialis");
foreach ($_arrcek_lain as $idtext => $kelasnya ) {
?>
$('input#<?=$kelasnya?>[value="Lain-lain"]').change(function() {
      if ($(this).is(':checked')) {
        $('<?=$idtext?>').addClass('required');
      } else {
        $('<?=$idtext?>').removeClass('required');
      }
    });
<?php  
} ?>

<?php
 /* validate for radio ya / tidak with text */
$_arrcek_ya = array("#txtalergi"=>"selalergi");
foreach ($_arrcek_ya as $idtext => $kelasnya ) {
?>
$('input#<?=$kelasnya?>').click(function(){
var val = $('input#<?=$kelasnya?>:checked');
if (val.val()=='1') {
    $('<?=$idtext?>').addClass('required');
    } else {
    $('<?=$idtext?>').removeClass('required');
    }
});
<?php  
} ?>		
/* e : radio with text */

<?php
 /* validate for radio ya / tidak with text */
$_arrcek_ya = array("#txttransportasi"=>"seltransportasi");
foreach ($_arrcek_ya as $idtext => $kelasnya ) {
?>
$('input#<?=$kelasnya?>').on('change click',function(){
var val = $('input#<?=$kelasnya?>:checked');
if (val.val()=='Lainnya') {
    $('<?=$idtext?>').addClass('required');
    } else {
    $('<?=$idtext?>').removeClass('required');
    }
});
<?php  
} ?>		
/* e : radio with text */
// s: Mandatory at least 1 checkbox
document.addEventListener("DOMContentLoaded", function () {
    const checkboxes = document.querySelectorAll('input[name="selkegawatan[]"]');

    checkboxes.forEach((cb, index) => {
        cb.addEventListener('change', function () {
            checkboxes[0].required = ![...checkboxes].some(i => i.checked);
        });
    });

    // set awal
    checkboxes[0].required = true;
});
// e: Mandatory at least 1 checkbox

/* s : jenis kegawatan */
<?php
$_map_triase = [];
foreach ( level_triase() as $_lvl ) {
  $_map_triase[ $_lvl ] = kolom_triase( $_lvl );
}
?>
var _lvl_triase = <?=json_encode($_map_triase)?>;

function toggle_level_triase(level) {
  var kolom = _lvl_triase[level] ? _lvl_triase[level].toLowerCase() : '';
  $.each(_lvl_triase, function (lvl, kol) {
    kol = kol.toLowerCase();
    if (kol === kolom) {
      $('#' + kol).show();
      $('input[name="sel' + kol + '[]"]').first().addClass('required');
    } else {
      $('#' + kol).hide();
      $('input[name="sel' + kol + '[]"]').removeClass('required');
      $('#txtsel' + kol).removeClass('required');
    }
  });
}

toggle_level_triase('<?=$JENIS_KEGAWATAN?>');

$('input#seljenis_kegawatan').on('change click', function () {
  toggle_level_triase($('input#seljenis_kegawatan:checked').val());
});

/* e : jenis kegawatan */


</script>