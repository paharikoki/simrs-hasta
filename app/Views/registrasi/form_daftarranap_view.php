<?php 
use App\Models\Mapp;
use App\Models\Mreg;
use App\Libraries\Lsimrs;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mreg = new Mreg();
$this->simrs = new Lsimrs();
$this->db = db_connect();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title"><i class="fa fa-bed"></i> Form Pendaftaran Rawat Inap</h3>

      <?=card_element()?>
    </div>
    <div class="card-body">
    <?php
	$query = $this->db->query("select a.*,b.NORAWAT,b.KELAS_RAWAT,b.NOKARTU,b.KELAS_JKN,b.IDKELOMPOK_PASIEN,b.UMUR,b.KDDOKTER,b.KDPOLY,b.IDCARABAYAR,b.PJ_NAMA,b.PJ_ALAMAT,b.PJ_HUBUNGAN,
b.PJ_PHONE,b.TL_RANAP_KDDOKTER,b.NOKARTU,b.KELAS_RAWAT,c.NAMA,c.NOMR,c.TEMPAT,c.TGLLAHIR,c.ALAMAT,c.IDKELURAHAN,c.IDKECAMATAN,c.IDKOTA,
c.JENISKELAMIN,d.nama KLINIK,
f.fullname as NAMADOKTER,g.NAMA CARABAYAR, h.DIAGNOSA_MEDIS, h.DIAGNOSA_MEDIS2,h.ICD_10DOK
from t_orderadmission a
left join t_pendaftaran b on b.IDXDAFTAR=a.IDXDAFTAR
left join  m_pasien c on c.ID=a.IDXPASIEN
left join m_poly d on d.ID=b.KDPOLY 
left join v_alldokter f on f.ID=b.DPJP 
left join m_carabayar g on g.ID=b.IDCARABAYAR
left join t_diagnosadanterapi h on h.IDXDAFTAR=a.IDXDAFTAR
WHERE a.IDXORDER='".$this->request->getGet('no')."'
");
	

     foreach ($query->getResultArray() as $baris);
	 
	   $qcek_transfer = $this->db->query("select a.ID,a.IDRUANG_TUJUAN,a.NOTT_TUJUAN,a.CREATED_BY,b.NAMA nmruang
	   from t_transfer_internal a 
	   left join m_ruang b on b.ID=a.IDRUANG_TUJUAN
	   where a.IDXDAFTAR='".$baris['IDXDAFTAR']."' and a.IDXPASIEN='".$baris['IDXPASIEN']."' and (a.JENIS_LAYANAN=2 OR a.JENIS_LAYANAN=3) ORDER BY a.ID DESC LIMIT 1");
	   if ($qcek_transfer->getNumRows() > 0 ) {
	   foreach ($qcek_transfer->getResultArray() as $rcek);
       $idtransfer = @$rcek['ID'];
	     $req = 'Permintaan dari saudara '.$this->simrs->get_nama_karyawan(@$rcek['CREATED_BY']).' : <br><strong>RUANG '.@$rcek['nmruang'].' / NOTT : '.@$rcek['NOTT_TUJUAN'].'</strong>';
	   } else {
		  $req = ''; 
          $idtransfer = '';
	   }
	   
	   $nomr = $baris['NOMR'];
	   $namapasien = $baris['NAMA'];

       $icd10 =''; $icd10_name ='';
       if (!empty($baris['ICD_10DOK'])) {
          $icd10 = $baris['ICD_10DOK'];
          $icd10_name = $this->mapp->get_icd10($icd10);

       }
     ?>
      <form role="form" name="form_admission" id="form_admission" method="post" action="<?=base_url('registrasi/save_daftarranap')?>">  
        <?=hidden_('txtidxpasien', $baris['IDXPASIEN'])?>
        <?=hidden_('txtidxdaftar', $baris['IDXDAFTAR'])?>
        <?=hidden_('txtnorawat', $baris['NORAWAT'])?>
       <?=hidden_('txtidxorder', $baris['IDXORDER'])?>
       <?=hidden_('txtidkelompok_pasien', $baris['IDKELOMPOK_PASIEN'])?>
      <table class="table table-striped table-bordered table-hover" width="100%">
        <thead>
            <tr class="bg-gradient-lightblue">
                <th colspan="2">Data Pasien</th>
              
                <th colspan="2">Daftar MRS</th>
            </tr>
        </thead>
        <tr>
            <td width="15%"> No MR</td>
            <td width="35%"><?=$baris['NOMR'];?> </td>
            <td width="15%">Masuk RS</td>
            <td width="35%"><?=text_datetime('txttgl_masuk',datenow(),'20','required','[Masuk RS]')?></td>
        </tr>
        <tr>
            <td>Nama Pasien</td>
            <td><?=html_decode($baris['NAMA'])?></td>
            <td>Ruang Rawat</td>
            <td> <input type="button" id="pilihkamar" class="btn btn-info btn-sm" value="Pilih Kamar"/><br>
            <?=@$req?>
            <?=hidden_('txtid_transfer',$idtransfer)?>
            </td>
        </tr>
        <tr>
            <td>Tempat, Tgl Lahir</td>
            <td><?php echo $baris['TEMPAT'];?>, <? echo dateformatindo($baris['TGLLAHIR'],71);?></td>
            <td>Nama Kamar</td>
            <td><?=text_simple_size_readonly('txtnama_kamar',@$baris['NAMA_KAMAR'],'100','required','30','[Nama Kamar]')?>
           
            <?=hidden_('txtidkamar','')?>
            <?=hidden_('txtkodetarif','')?>
            </td>
        </tr>
        <tr>
            <td>Umur</td>
            <td><?php echo @$baris['UMUR']; ?></td>
            <td>No TT</td>
            <td><?=text_simple_size_readonly('txtnott',@$baris['NOTT_TUJUAN'],'100','required col-4','10','[No TT]')?></td>
        </tr>
        <tr>
            <td>Jenis Kelamin</td>
            <td><?php echo get_jenis_kelamin($baris['JENISKELAMIN']); ?></td>
            <td>Kelas Kamar</td>
            <td><?php
            $qkelas = $this->mapp->qkelas(0);
            echo '<select name="selkelas_rawat" id="selkelas_rawat" class="form-control form-control-sm required" style="width: 100%;">';
            echo '<option value="">[Pilih Kelas]</option>';
            foreach ($qkelas->getResultArray() as $rkelas) {
                $sel = '';
                echo '<option value="' . $rkelas['ID'] . '" ' . $sel . '>' . $rkelas['KELAS'] . '</option>';
            }
            echo '</select>';
           
            ?></td>
        </tr>
        <tr>
            <td>Alamat</td>
            <td><?php echo $baris['ALAMAT'];?>
         <?php
              if ($baris['IDKECAMATAN']!='0' || $baris['IDKECAMATAN']!='' ):
              $qkec = $this->mapp->qkecamatan($baris['IDKECAMATAN']);
              if ($qkec->getNumRows() > 0) {
              $rkec = $qkec->getRow();
              echo  str_replace('Kecamatan', 'Kec. ',$rkec->NAMAKECAMATAN).'&nbsp; ';
              } 
              endif;

              if ($baris['IDKOTA']!='0' || $baris['IDKOTA']!='' ):
              $qkota = $this->mapp->qkota($baris['IDKOTA']);
              if ($qkota->getNumRows() > 0) {
              $rkota = $qkota->getRow();
              echo str_replace('Kabupaten', 'Kab. ', $rkota->NAMAKOTA);
              } 
              endif;

            ?>
            </td>
            <td>Diagnosa Masuk</td>
            <td><?=text_('txtdiagnosa_1',@$baris['DIAGNOSA_MEDIS'],'255','required','[Diagnosa Medis 1]')?> 
            <?=text_('txtdiagnosa_2',@$baris['DIAGNOSA_MEDIS2'],'255','','[Diagnosa Medis 2]')?>
              <div class="row pt-2">
                  <div class="col-md-8">
                  <?=text_('txticd10_masuk',@$icd10_name,'255','required bg-yellow','[Diagnosa Medis ICD10]')?>
                  </div>
                  <div class="col-md-4">
                  
                  <?=text_readonly('txticd10_kode',@$icd10,'25','required ','[Kode ICD10]')?>
                  </div> 

              </div>
            </td>
        </tr>
        <tr>
            <td>Asal Pasien</td>
            <td> <?php
                    $array_item = jenis_rujukan();
                    echo radio_keyval_simple('selrujukan','1',$array_item,'');
                    //echo  radio_with_text('rujukan','1',$array_item,'');
                ?>
        </td>
            <td>Dokter Penanggung Jawab</td>
            <td><?=$this->simrs->get_alldokter_1(@$baris['TL_RANAP_KDDOKTER'], 1, 'seldokter_pj')?></td>
        </tr>
        <tr>
            <td>Asal Klinik</td>
            <td><?php echo $baris['KLINIK'];?>
            <?=hidden_('klinik_asal',@$baris['KDPOLY'])?><br>
            Tgl Rujuk : <?php echo dateformatindo($baris['TGLORDER'],71);?></td>
            <td>Penjamin</td>
            <td><?=$this->simrs->penjamin(@$baris['IDCARABAYAR'])?>

            </td>
        </tr>
        <tr>
            <td>Dokter Pemeriksa</td>
            <td><?php echo $baris['NAMADOKTER']; ?>
            <?=hidden_('kddokter',@$baris['KDDOKTER'])?>
           </td>
            <td>No Kartu Penjamin</td>
            <td><?php echo text_number('txtnokartu',@$baris['NOKARTU'],'100','','[No Kartu Penjamin]');
                if ($baris['IDCARABAYAR']==2) {
                echo btn_custom_small('btn_cek_nobpjs','Cek No Kartu BPJS','btn btn-sm btn-info mt-2','<i class="fa fa-user-shield"></i>');
                }
                ?>
            </td>
        </tr>
        <tr>
            <td>Penanggung Jawab </td>
            <td><?=text_('txtnama_pj',html_decode(@$baris['PJ_NAMA']),'255','required','[Penanggung Jawab]')?></td>
            <td>Kelas Hak Pasien</td>
            <td><?php
            $qkelas = $this->mapp->qkelas(@$baris['KELAS_ASAL']);
            echo '<select name="selkelas_asal" id="selkelas_asal" class="form-control form-control-sm required" style="width: 100%;">';
            echo '<option value="">[Pilih Kelas]</option>';
            foreach ($qkelas->getResultArray() as $rkelas) {
                $sel = ($baris['KELAS_JKN']==$rkelas['ID'])?' selected':'';
                echo '<option value="' . $rkelas['ID'] . '" ' . $sel . '>' . $rkelas['KELAS'] . '</option>';
            }
            echo '</select>';
           
            ?></td>
        </tr>
        <tr> 
            <td>Hubungan </td>
            <td><?php echo $this->simrs->hubungan_dengan_pasien(@$baris['PJ_HUBUNGAN'],'','selhubungan_pj'); ?></td>
            <td>Pasien Titipan?</td>
            <td><?=radio_ya_tidak_1('selpasien_titipan',0,1)?></td>
        </tr>
        <tr>
            <td>Alamat </td>
            <td> <?php echo text_('txtalamat_pj',@$baris['PJ_ALAMAT'],'255','','[Alamat Penanggung Jawab]'); ?></td>
            <td>Keterangan Status Ranap</td>
            <td>
            <?php
            $array_item = keterangan_status_ranap();    
            echo radio_keyval('selketerangan','1',$array_item,'required');
            ?>
            </td>
        </tr>
        <tr>
            <td>No Telp / HP</td>
            <td><?php
                echo text_number('txthp_pj',@$baris['PJ_PHONE'],'100','','[No. HP]') 
                ?></td>
            <td>Status Masuk Ranap</td>
            <td><?=$this->simrs->get_statusmasukranap('',1)?></td>
        </tr>
    
      
      </table>
     <?php if (@$baris['KDCARABAYAR']==2) : ?>
      <br>
        <table class="table table-bordered table-striped table-hover" width="100%">
        <tr>
            <td width="30%">Tgl SPRI <?=text_datetime('txttgl_spri',datenow(),'20','col-10 ','[Tgl SPRI]') ?></td>
            <td width="35%">NO SPRI <a href="<?=base_url() ?>bpjsvclaim/rencana_kontrol" class="btn btn-xs btn-info" id="btn_cek_spri" target="_blank">Buat SPRI</a>
            <?=text_('txtnospri',@$baris['NOSPRI'],'100','','[No SPRI]')?>
            </td>
            <td width="35%">
            <?php if (trim(@$baris['NOSPRI'])!=='') {
             echo 'NO SEP'; 
            if (trim(@$baris['NOSEP'])=='') {
              echo '<a href="'.base_url().'registrasi/buat_sep_ranap?idp='.$baris['IDXPASIEN'].'&idx='.$baris['IDXDAFTAR'].'&print=ok" target="_blank" class="btn btn-xs btn-info">Buat SEP</a>';
            }  
             echo text_('txtnosep_ranap',@$baris['NOSEP'],'100','','[No SEP]');  } ?></td>
          
        </tr>
      </table>
      <?php endif; ?>      
      <div class="p-2">
      <?=hidden_('start_daftar',curtime())?>
     
        <input type="submit" name="simpan" id="simpan" class="btn btn-primary btn-sm" value="Simpan & Cetak Surat" />
       &nbsp;                   
       <input type="submit" name="simpan1" id="simpan1" class="btn btn-info btn-sm" value="Simpan & Proses Daftar" />
         &nbsp;          <input type="reset" name="reset" id="reset" class="btn btn-warning btn-sm" value="Reset" />
      </div>          
      </form>      
    <p>&nbsp;</p>    
    </div>
  </div>
</div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script> 
<script>
$(document).ready( function () {
   <?=$add_js?>
   $.ajaxSetup({
  async: true,
	cache: true 
 });
 $( "#txttgl_spri,#txttgl_masuk" ).datetimepicker({
changeMonth: true,
changeYear: true,
yearRange: "-2:+1",
dateFormat: "yy-mm-dd",
timeFormat: "HH:mm"
});

 $('form#form_admission').validate();
$(document).on('click', '#pilihkamar', function(event) {
	open_modal('Pilih Kamar Rawat Inap','<?=base_url()?>browse/pilih_kamar_ranap_daftar','loading..');	
});

$(document).on('click', '#btn_cek_nobpjs', function(event) {
    const nokartu = $('#txtnokartu').val();
    open_modal('Pencarian No Peserta BPJS','<?=base_url()?>registrasi/carino_bpjs?no='+nokartu,'<img src="<?=IMG_URL?>loading_1.gif">');
 
});

$('#txticd10_masuk').autocomplete({
        source: function(request, response) {
            $.ajax({
                url: '<?= base_url('ajaxload/autocomplete_icd10_full') ?>', // sesuaikan path controllernya
                dataType: 'json',
                data: {
                    term: request.term
                },
                success: function(data) {
                    response($.map(data, function(item) {
                        return {
                            label: item.value,   // "A00-Kolera"
                            value: item.value,   // ditampilkan di input setelah dipilih
                            id: item.id,         // kode ICD10 murni
                        };
                    }));
                },
                error: function() {
                    response([]);
                }
            });
        },
        minLength: 3,
        delay: 300,
        select: function(event, ui) {
            event.preventDefault();

            // set input utama
            $(this).val(ui.item.value);

            // set kolom readonly kode ICD10
            $('#txticd10_kode').val(ui.item.id);

            return false;
        },
        focus: function(event, ui) {
            event.preventDefault();
            $(this).val(ui.item.value);
        }
    }).autocomplete("instance")._renderItem = function(ul, item) {
        // render sebagai list biasa, bisa dikustom jadi tabel seperti tablecomplete kalau perlu
        return $('<li>')
            .append('<div>' + item.label + '</div>')
            .appendTo(ul);
    };

})
</script>    
<?= $this->endSection() ?>