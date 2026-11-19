<?php 
use App\Models\Mapp;
use App\Models\Mreg;
use App\Models\Mranap;
use App\Libraries\Lapp;
use App\Libraries\Lsimrs;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mreg = new Mreg();
$this->mranap = new Mranap();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
$this->db = db_connect();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<style>
#selkelas_rawat{
    pointer-events:none;
    background:#eee;
}

</style>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title"><i class="fa fa-bed"></i> Edit Pendaftaran Rawat Inap</h3>

      <?=card_element()?>
    </div>
    <div class="card-body">
    <?php
	$query = $this->db->query("select a.*,b.KELAS_JKN,b.UMUR,b.KDDOKTER,b.KDPOLY,b.TL_RANAP_KDDOKTER,c.NAMA,c.NOMR,c.TEMPAT,c.TGLLAHIR,c.ALAMAT,c.IDKELURAHAN,c.IDKECAMATAN,c.IDKOTA,c.FIlE_PHOTO,c.FILE_TTD,c.NAMA_TTD,
c.JENISKELAMIN,d.NAMA as KLINIK,
f.fullname as NAMADOKTER,g.NAMA CARABAYAR, i.POLYPENGIRIM,i.DRPENGIRIM,i.KDRUJUK,i.TGLORDER,j.NAMA namaruang,j.KELAS as kelaskamar,j.KODETARIF 
from t_admission a
left join t_pendaftaran b on b.IDXDAFTAR=a.IDXDAFTAR
left join  m_pasien c on c.ID=a.IDXPASIEN
left join m_poly d on d.ID=b.KDPOLY 
left join v_alldokter f on f.ID=b.DPJP 
left join m_carabayar g on g.ID=b.IDCARABAYAR
left join t_diagnosadanterapi h on h.IDXDAFTAR=a.IDXDAFTAR
left join t_orderadmission i on a.IDXORDER=i.IDXORDER
left join m_ruang j on a.IDRUANG=j.ID
WHERE a.ID_ADMISSION='".$this->request->getGet('ida')."' limit 1
");
	
    $baris = $query->getRowArray();
   
    $days = datediff_(@$baris['TGL_MASUKRS_AWAL'],datenow());
    $nomr = $baris['NOMR'];
    $namapasien = $baris['NAMA'];
    ?>
      <form role="form" name="form_admission" id="form_admission" method="post" action="<?=base_url('registrasi/editadmisi_save')?>">  
      <?php $qmaxhis = $this->db->query("select max(ID) maxid from t_history_ranap where ID_ADMISSION='".$baris['ID_ADMISSION']."' and STATUSID=1");
			$rhismax = $qmaxhis->getResultArray();
			$idhis = @$rhismax[0]['maxid'];
			echo hidden_('txtidhis',$idhis);
      echo hidden_('txtida',@$baris['ID_ADMISSION']);
      echo hidden_('txtnorawat', $baris['NORAWAT']);
      echo hidden_('txtidxdaftar', @$baris['IDXDAFTAR']);
      echo hidden_('txtidxpasien', @$baris['IDXPASIEN']);
      echo hidden_('txtidkelompok_pasien', @$baris['IDKELOMPOK_PASIEN']);
      
			?>
      <?=hidden_('txtidkamar',@$baris['IDRUANG'])?>
      <?=hidden_('txtkodetarif',@$baris['KODETARIF'])?>
      <?=hidden_('txtnott_awal',@$baris['NOTT'])?>
      <?=hidden_('txtidruang_awal',@$baris['IDRUANG'])?>
      <?=hidden_('txtkodetarif_awal',@$baris['KODETARIF'])?>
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
            <td width="15%">Tgl MRS Awal</td>
            <td width="35%"><?php if ($baris['TGL_MASUKRS_AWAL']=='') echo date("Y-m-d H:m"); else echo $baris['TGL_MASUKRS_AWAL']; ?></td>
        </tr>
        <tr>
            <td>Nama Pasien</td>
            <td><?=html_decode($baris['NAMA'])?></td>
            <td>Tgl Masuk Ruang</td>
            <td> <?php
            $tgl_masuk_rs = ($baris['TGL_MASUKRS']=='')?date("Y-m-d H:m"):$baris['TGL_MASUKRS']; 
            echo text_datetime('txttgl_masuk', $tgl_masuk_rs,'20','required','[Masuk RS]');
            ?> 
            </td>
        </tr>
        <tr>
            <td>Tempat, Tgl Lahir</td>
            <td><?php echo $baris['TEMPAT'];?>, <?php echo dateformatindo(@$baris['TGLLAHIR'],71);?></td>
            <td>Nama Kamar</td>
            <td><?=text_simple_size_readonly('txtnama_kamar',@$baris['namaruang'],'100','required','30','[Nama Kamar]')?>
           <?php if ($days[2] <= 1) { ?>
              <input type="button" id="pilihkamar" class="btn btn-info btn-sm" value="Pilih Kamar"/><br>
				 <?php } ?> &nbsp;
       
            </td>
        </tr>
        <tr>
            <td>Umur</td>
            <td><?php echo @$baris['UMUR']; ?></td>
            <td>No TT</td>
            <td><?=text_simple_size_readonly('txtnott',@$baris['NOTT'],'100','required col-4','10','[No TT]')?></td>
        </tr>
        <tr>
            <td>Jenis Kelamin</td>
            <td><?php echo get_jenis_kelamin($baris['JENISKELAMIN']); ?></td>
            <td>Kelas Kamar</td>
            <td><?php
            $qkelas = $this->mapp->qkelas(0);
            echo '<select name="selkelas_rawat" id="selkelas_rawat" class="form-control form-control-sm required" style="width: 100%;pointer-events:none;">';
            echo '<option value="">[Pilih Kelas]</option>';
            foreach ($qkelas->getResultArray() as $rkelas) {
                $sel = (@$baris['KELAS_RAWAT']==$rkelas['ID'])?' selected':'';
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
            <td><?=text_('txtdiagnosa_1',@$baris['ICD_MASUK_1'],'255','required','[Diagnosa Medis 1]')?> 
            <?=text_('txtdiagnosa_2',@$baris['ICD_MASUK_2'],'255','','[Diagnosa Medis 2]')?>
              <div class="row pt-2">
                  <div class="col-md-8">
                  <?=text_('txticd10_masuk',@$baris['ICD10_MASUK'],'255','required bg-yellow','[Diagnosa Medis ICD10]')?>
                  </div>
                  <div class="col-md-4">
                  
                  <?=text_readonly('txticd10_kode',trim(explode('-', @$baris['ICD10_MASUK'])[0]),'25','required ','[Kode ICD10]')?>
                  </div> 

              </div>
            </td>
        </tr>
        <tr>
            <td>Asal Pasien</td>
            <td> <?php
                    $array_item = jenis_rujukan();
                    echo radio_keyval_simple('selrujukan',@$baris['KDRUJUK'],$array_item,'');
                            //echo  radio_with_text('rujukan','1',$array_item,'');
                ?>
        </td>
            <td>Dokter Penanggung Jawab</td>
            <td><?=$this->simrs->get_alldokter_1(@$baris['DOKTERPJ'], 1, 'seldokter_pj')?></td>
        </tr>
        <tr>
            <td>Asal Klinik</td>
            <td><?php echo $baris['KLINIK'];?>
            <?=hidden_('klinik_asal',@$baris['KDPOLY'])?><br>
              Tgl Permintaan Ranap : <?php echo dateformatindo($baris['TGLORDER'],71);?></td>
            <td>Penjamin</td>
            <td><?=$this->simrs->penjamin(@$baris['KDCARABAYAR'])?>
                
              
            </td>
        </tr>
        <tr>
            <td>Dokter Pemeriksa Klinik</td>
            <td><?php echo $baris['NAMADOKTER']; ?>
            <?=hidden_('kddokter',@$baris['KDDOKTER'])?>
           </td>
            <td>No Kartu Penjamin</td>
            <td><?php echo text_number('txtnokartu',@$baris['NOKARTU'],'100','','[No Kartu Penjamin]');
                if ($baris['KDCARABAYAR']==2) {
                echo btn_custom_small('btn_cek_nobpjs','Cek No Kartu BPJS','btn btn-xs btn-info mt-2','<i class="fa fa-user-shield"></i>');
                }
                ?>
            </td>
        </tr>
        <tr>
            <td>Penanggung Jawab </td>
            <td><?=text_('txtnama_pj',html_decode(@$baris['PJ_1']),'255','required','[Penanggung Jawab]')?></td>
            <td>Kelas Hak Pasien</td>
            <td><?php
            $qkelas = $this->mapp->qkelas(0);
            echo '<select name="selkelas_asal" id="selkelas_asal" class="form-control form-control-sm required" style="width: 100%;">';
            echo '<option value="">[Pilih Kelas]</option>';
            foreach ($qkelas->getResultArray() as $rkelas) {
                $sel = ($baris['KELAS_ASAL']==$rkelas['ID'])?' selected':'';
                echo '<option value="' . $rkelas['ID'] . '" ' . $sel . '>' . $rkelas['KELAS'] . '</option>';
            }
            echo '</select>';
            ?></td>
        </tr>
        <tr> 
            <td>Hubungan </td>
            <td><?php echo $this->simrs->hubungan_dengan_pasien(@$baris['HUBPJ_1'],'','selhubungan_pj'); ?></td>
            <td>Pasien Titipan? </td>
            <td><?=radio_ya_tidak_1('selpasien_titipan',@$baris['IS_TITIPAN'],1)?></td>
        </tr>
        <tr>
            <td>Alamat </td>
            <td> <?php echo text_('txtalamat_pj',@$baris['ALAMATPJ_1'],'255','','[Alamat Penanggung Jawab]'); ?></td>
            <td>Keterangan Status Ranap</td>
            <td>
            <?php
            $array_item = keterangan_status_ranap();    
            echo radio_keyval('selketerangan',@$baris['KETERANGAN_STATUS_RANAP'],$array_item,'required');
            ?>
            </td>
        </tr>
        <tr>
            <td>No Telp / HP</td>
            <td><?php
                echo text_number('txthp_pj',@$baris['TELP_PJ1'],'100','','[No. HP]') 
                ?></td>
            <td>Status Masuk Ranap</td>
            <td><?=$this->simrs->get_statusmasukranap(@$baris['ALASAN_MASUK'],1)?></td>
        </tr>
    
      
      </table>
      <?php if (@$baris['KDCARABAYAR']==2) : ?>
      <table class="table table-bordered table-sm" width="100%">
        <tr>
            <td width="20%">Tgl SPRI <?=text_datetime('txttgl_spri',date_empty_1970(@$baris['TGLSPRI']),'20','','[Tgl SPRI]') ?></td>
            <td width="40%">NO SPRI <a href="<?=base_url() ?>bpjsvclaim/rencana_kontrol" class="btn btn-xs btn-info" id="btn_cek_spri" target="_blank">Buat SPRI</a>
            <?=text_('txtnospri',@$baris['NOSPRI'],'100','','[No SPRI]')?>
            </td>
            <td width="40%">NO SEP 
            <?php if (trim(@$baris['NOSEP'])=='') {
              echo '<a href="'.base_url().'registrasi/buat_sep_ranap?idp='.$baris['IDXPASIEN'].'&idx='.$baris['IDXDAFTAR'].'&print=ok" target="_blank" class="btn btn-xs btn-info">Buat SEP</a>';
            }  
             echo text_('txtnosep_ranap',@$baris['NOSEP'],'100','','[No SEP]'); ?></td>
            
        </tr>
      </table>
      <?php endif; ?>      
      <div class="p-2">
      <?=hidden_('start_daftar',curtime())?>
      <?php if ($baris['STATUSID']!='2') : ?>    
        <input type="submit" name="simpan" id="simpan" class="btn btn-primary btn-sm" value="Koreksi" />
       &nbsp;                   
      <input type="reset" name="reset" id="reset" class="btn btn-warning btn-sm" value="Reset" />
      <?php endif; ?>
      </div>          
      </form>      
    <p>&nbsp;</p>    
<!-- E: FORM ADMISI -->    
<div class="row match-height">
  <div class="col-6">
        <!-- S: FORM PASIEN KELUAR -->
      <form method="post" name="form_keluar" id="form_keluar" action="<?=base_url()?>registrasi/ranap_keluar_save">
        <?=hidden_('txtida', trim($this->request->getGet('ida')))?>  
        <?=hidden_('txtidxpasien', $baris['IDXPASIEN'])?>
        <?=hidden_('txtidxdaftar', $baris['IDXDAFTAR'])?>
        <?=hidden_('txtkdcarabayar_awal', $baris['KDCARABAYAR'])?>
        <?=hidden_('txtnokartu_awal', $baris['NOKARTU'])?>
        <?=hidden_('txtalasan_masuk', $baris['ALASAN_MASUK'])?>
        <?=hidden_('txtkddokter_pj', $baris['TL_RANAP_KDDOKTER'])?>
        <?=hidden_('klinik_asal', $baris['KDPOLY'])?>
        <?=hidden_('txtnmruang_awal', $baris['namaruang'])?>
        <?=hidden_('txtnott_awal', $baris['NOTT'])?>
        <?=hidden_('txtkelas_perawatan_awal', $baris['KELAS_RAWAT'])?>
        <?=hidden_('txtidruang_awal', $baris['IDRUANG'])?>
        <?=hidden_('txtkodetarif_awal',$baris['KODETARIF'])?>
        <?=hidden_('txttgl_masuk', $baris['TGL_MASUKRS'])?>
        <?=hidden_('txtidhis', $idhis)?>
        <?=hidden_('txtidkelompok_pasien', $baris['IDKELOMPOK_PASIEN'])?>
        <h5 class="borders-bottom">Form Keluar Ruang / Rumah Sakit (KRS)</h5>
        <?php
		  if ($baris['STATUSID']==2) :
		  ?>
      <div class="alert alert-danger">
        <strong> Catatan : Pasien ini Sudah diset Pulang <?=dateformatindo($baris['TGL_KELUARRS'])?>  dan diproses oleh 
        <?=$this->simrs->get_nama_karyawan($baris['NIP_KELUAR'])?> </strong>
      </div>
		  <?php endif; ?>
        <table width="100%" border="0" cellspacing="0" cellpadding="2" class="table">
          <tbody>
            <tr>
              <td width="20%" valign="top">Tgl Keluar</td>
              <td width="80%" valign="top">
                <?=text_date('txttgl_keluar',datenow(),20,'col-8 required','[Tgl Keluar RS]')?>  
              </td>
              </tr>
             <tr>
              <td width="20%" valign="top">Dokter yang mengeluarkan</td>
              <td width="80%" valign="top">
               <?=$this->simrs->get_alldokter_1(@$baris['DOKTERPJ'], '1','dokterpj2')?>  
              &nbsp;</td>
              </tr>
            <tr>
              <td width="20%" valign="top">Alasan Keluar</td>
              <td width="80%" valign="top"><?php echo $this->simrs->get_statuskeluarranap(@$baris['STATUS_KELUAR'],'1'); ?></td>
              </tr>
            
            <tr>
              <td width="20%" valign="top"></td>
              <td width="80%" valign="top"><div id="dspalasan">
                
                
              </div></td>
              </tr>
           
           
            <tr>
              <td width="20%" valign="top">&nbsp;</td>
              <td width="80%" valign="top"><input type="submit" name="simpan3" id="simpan3" class="btn btn-primary btn-sm" value="Proses Keluar" /> <input type="button" name="cancel" id="cancel" class="btn btn-warning btn-sm" value="Cancel" OnClick="window.location = '<?=current_url()?>?ida=<?=$this->request->getGet('ida')?>'"/></td>
              </tr>
          </tbody>
        </table>
      </form>
        <!-- E: FORM PASIEN KELUAR -->
    </div>
    <div class="col-6">
        <div class="card card-info card-tabs">
            <div class="card-header p-0 pt-1">
                <ul class="nav nav-tabs card-info" id="mytabPegawai" role="tablist">
                  <li class="nav-item"><a class="nav-link active" href="#tab_1" data-toggle="tab" role="tab">Perm. Mutasi Ruang</a></li>
                  <li class="nav-item"><a class="nav-link" href="#tab_2" data-toggle="tab" role="tab">Resume Pulang</a></li>
                  <li class="nav-item"><a class="nav-link" href="#tab_3" data-toggle="tab" role="tab">Ubah Carabayar Awal</a></li>
                </ul>
            </div>
            <div class="card-body">                   
            <div class="tab-content mt-2" id="mytabPegawaiContent">
                <div class="tab-pane active show" id="tab_1" role="tabpanel" aria-labelledby="tab_1">
                  <?php  
                  $qmut = $this->mranap->get_mutasi_ruang($addwhere=" AND a.IDXDAFTAR='".$baris['IDXDAFTAR']."' AND a.IDXPASIEN='".$baris['IDXPASIEN']."'"); 
                  if ($qmut->getNumRows() > 0 ) {
									?>
                      <table class="table table-bordered table-stripped table-hover" width="100%">
                      <thead>
                      <tr class="bg-gradient-lightblue">
                        <th width="10%">Tgl Transfer</th>
                        <th width="25%">Dari Ruang</th>
                        <th width="25%">Ke Ruang</th>
                        <th width="20%">DPJP</th>
                        <th width="20%">Post By</th>
                       </tr>
                      </thead>
                     
                        <?php foreach ($qmut->getResultArray() as $rmut) : ?>
                      <tr>
                      <td><a href="<?=base_url('rawatinap/print_transfer?idt='.$rmut['ID'].'&idp='.$rmut['IDXPASIEN'].'&idx='.$rmut['IDXDAFTAR'])?>" target="_blank" title="Lihat Detail"><?=$rmut['TGL_TRANSFER']?></a></td>
                      <td><?=$rmut['nmruang']?> / <?=$rmut['NOTT_ASAL']?></td>
                      <td><?=$rmut['nmruang_tujuan']?> / <?=$rmut['NOTT_TUJUAN']?></td>
                      <td><?php echo $this->simrs->get_nama_karyawan($rmut['KDDOKTER_PJ']);?></td>
                      <td><?php echo $this->simrs->get_nama_karyawan($rmut['CREATED_BY']);?></td>
                      
                      </tr>
                      <? endforeach;  ?>
                      </table>         
									<?php  } else {
										echo 'Belum Ada Data';
									} ?>  
                </div><!-- /.tab-pane -->
									
									
                <div class="tab-pane" id="tab_2" role="tabpanel" aria-labelledby="tab_2">
                  <?php  
                  $qres = $this->mranap->get_resume_pulang($addwhere="AND ID_ADMISSION='".$this->request->getGet('ida')."'"); 
                  if ($qres->getNumRows() > 0 ) {
                  ?>
                  <table class="table table-bordered table-stripped table-hover" width="100%">
                  <thead>
                      <tr class="bg-gradient-lightblue">
                      <th width="20%">Tgl KRS</th>
                      <th width="30%">Dari Ruang</th>
                      <th width="30%">Cara Keluar</th>
                      <th width="20%">Post By</th>
                      
                      </tr>
                      </thead> 
                      <?php foreach ($qres->getResultArray() as $rres) : ?>
                      <tr>
                      <td><a href="<?=base_url('cetak/print_ringkasan_pulang?ida='.$rres['ID_ADMISSION'].'')?>" target="_blank" title="Lihat Detail"><?=$rres['TGL_KRS']?></a></td>
                      <td><?=$rres['nmruang']?> / <?=$rres['NOTT']?></td>
                      <td><?=$rres['NAMASTATUS']?></td>
                      <td><?=$this->simrs->get_nama_karyawan($rres['CREATED_BY'])?></td>
                      </tr>
                        <? endforeach;  ?>
                    </table> 
									<?php  } else {
										echo 'Belum Ada Data';
									} ?>        
                </div><!-- /.tab-pane -->
                <div class="tab-pane" id="tab_3" role="tabpanel" aria-labelledby="tab_3">
                  Ubah Carabayar Dari Awal MRS
                  <!-- S: FORM UBAH CARA BAYAR DARI AWAL -->
                    <form method="post" name="form_ubah_carabayar" id="form_ubah_carabayar" action="<?=base_url()?>registrasi/save_ubah_carabayar_awal">
                    <input type="hidden" name="txtida" id="txtida" value="<?php echo $this->request->getGet('ida'); ?>" />

                    <input name="txtidxdaftar" id="txtidxdaftar" type="hidden" value="<?=$baris['IDXDAFTAR']?>" />
                    <table class="table table-bordered table-stripped table-hover" width="100%">
                    <tr>

                    <td width="20%">Ubah Ke</td>
                    <td><?php echo $this->simrs->penjamin('', 1) ?></td>
                    </tr>
                    <tr>
                    <td width="20%">No Kartu</td>
                    <td><input type="text" maxlength="50" name="txtnokartu_cb" id="txtnokartu_cb" class="form-control form-control-sm"></td>
                    </tr>
                    </table> <br>
                    <input type="submit" name="simpan_carabayar" id="simpan_carabayar" class="btn btn-primary btn-sm" value="Save" /> 
                    </form>
									     <!-- E: FORM UBAH CARA BAYAR DARI AWAL -->
                </div><!-- /.tab-pane -->
            </div><!-- /.tab-content -->
            </div>
        </div>
    </div>
</div>  
       
        
<!-- S: HISTORY RAWAT INAP -->
    <?php
	 
	 $qhis = $this->mranap->hisranap($this->request->getGet('ida'));
	 if  ($qhis->getNumRows() > 0 ) :
	 $i = 1;
	 ?>
	   <h5> History Rawat Inap</h5>
        <table width="100%" border="0" cellspacing="0" cellpadding="2" class="table table-bordered table-hover table-striped" id="data">
        <thead>
    <tr class="bg-gradient-lightblue">
   
      <th align="center" width="10%">Tgl Masuk</th>
      <th align="center" width="20%">Alasan Masuk </th>
      <th align="center" width="15%">Ruang</th>
      <th align="center" width="5%">Kelas</th>
      <th align="center" width="10%">Cara Bayar</th>
      <th align="center" width="10%">Tgl Keluar</th>
      <th  align="center" width="15%">Alasan Keluar </th>
      <th align="center" width="10%">Petugas</th>
    </tr>
    </thead> 
     <tbody>
     <?php foreach ($qhis->getResultArray()  as $rhis) : ?>
      <tr valign="top">
      <td><?=$rhis['TGL_MASUKRS']?></td>
      <td><?=$rhis['statusmasuk']?></td>
      <td><?=$rhis['nmruang']?> / <?=$rhis['NOTT']?></td>
      <td><?=$this->mapp->get_kelas($rhis['KELAS_RAWAT'])?></td>
      <td><?=$rhis['carabayar']?></td>
      <td><?=date_empty_1970($rhis['TGL_KELUARRS'])?></td>
      <td><?=$rhis['statuskeluar']?>
      
      <?php
	  if ($rhis['ALASAN_KELUAR']=='5' || $rhis['ALASAN_KELUAR']=='6') {
		echo '<br><button class="btn btn-sm btn-success" name="print" id="print" Onclick="popUp(\''.base_url().'registrasi/surat_mutasi?ida='.$this->request->getGet('ida').'&hid='.$rhis['ID'].'&print=ok\')"><i class="fa fa-print"></i> Print Surat Mutasi</button>';  
	  } 

	 
	 if ($rhis['ALASAN_KELUAR']!='0' && trim($rhis['ALASAN_KELUAR'])!='' && $rhis['ALASAN_KELUAR']!='5' && $rhis['ALASAN_KELUAR']!='6' ) {
		  echo '<br><button class="btn btn-sm btn-success" name="print" id="print" Onclick="popUp(\''.base_url().'registrasi/pilihpj_pulang?ida='.$this->request->getGet('ida').'&hid='.$rhis['ID'].'&nomr='.$nomr.'&nama='.$namapasien.'\')"><i class="fa fa-print"></i> Print Srt Pernyataan Pulang</button>'; 
	 }

	  ?>
      
      </td>
      <td><?=$this->simrs->get_nama_karyawan($rhis['NIP'])?><br>
      <?php 
	  if ($i<=2) {
	  if($rhis['TGL_KELUARRS']!='' OR $rhis['TGL_KELUARRS']!='0000-00-00 00:00:00') : ?>
      <a href="#" OnClick="popUp('<?=base_url()?>registrasi/edit_history_ranap?idh=<?=$rhis['ID']?>&ida=<?=$rhis['ID_ADMISSION']?>&nama=<?=$baris['NAMA']?>');" id="btnedit" class="btn btn-info btn-sm" title="Edit Data" ><i class="fa fa-edit"></i> </a>
	  <?php endif; } 
	  $days1 =datediff_getday($rhis['TGL_MASUKRS'],datenow());
		if ($i==1) :
		if ($days1 <= 1)  {
       echo '<a href="#" class="btn btn-sm btn-danger" id="btndel" kode="'.$rhis['ID'].'" khash="'.$this->request->getGet('ida').'" title="Batalkan"><i class="fa fa-times"></i></a>';
		} endif;
		
	  ?>
      </td>
     </tr>
    <? $i++; endforeach; ?>
  </tbody>
</table>
 <?php endif;  ?>
 		<!-- E: HISTORY RAWAT INAP -->
<br>
  <!-- S: HISTORY RAWAT LAINNYA / SEBELUMNYA -->
  <?php
	 
	 $qhis1= $this->mranap->hisranap_lainnya($baris['IDXPASIEN']);
	 if  ($qhis1->getNumRows() > 0 ) :
	 $i = 1;
	 ?>
	   <h5> History Rawat Inap Lengkap</h5>
        <table width="100%" border="0" cellspacing="0" cellpadding="2" class="table table-bordered table-hover">
        <thead>
    <tr class="bg-gradient-lightblue">
   
      <td  width="10%">Tgl Masuk</td>
      <td  width="20%">Alasan Masuk </td>
      <td  width="15%">Ruang</td>
      <td  width="5%">Kelas</td>
      <td  width="10%">Cara Bayar</td>
      <td  width="10%">Tgl Keluar</td>
      <td  width="15%">Alasan Keluar </td>
      <td  width="10%">Petugas</td>
     
     </tr>
     </thead> 
     <tbody>
     <? foreach ($qhis1->getResultArray()  as $rhis1) :
	 $bg = ($rhis1['ID_ADMISSION']==$this->request->getGet('ida'))?' class="bg-warning"':'';
	 ?>
      <tr <?=$bg?>>
      <td><?=$rhis1['TGL_MASUKRS']?></td>
      <td><?=$rhis1['statusmasuk']?></td>
      <td><?=$rhis1['nmruang']?> / <?=$rhis1['NOTT']?></td>
      <td><?=$this->mapp->get_kelas($rhis1['KELAS_RAWAT'])?></td>
      <td><?=$rhis1['carabayar']?></td>
      <td><?=date_empty_1970($rhis1['TGL_KELUARRS'])?></td>
      <td><?=$rhis1['statuskeluar']?>
      <?
	  if ($rhis1['ALASAN_KELUAR']=='5' || $rhis1['ALASAN_KELUAR']==6) {
		echo '<br><button class="btn btn-sm btn-success" name="print" id="print" Onclick="popUp(\''.base_url().'registrasi/surat_mutasi?ida='.$this->request->getGet('ida').'&hid='.$rhis1['ID'].'&print=ok\')"><i class="fa fa-print"></i> Print Surat Mutasi</button>';  
	  }
	  ?></td>
      <td><?=$this->simrs->get_nama_karyawan($rhis1['NIP'])?>
      </td>
     </tr>
    <? $i++; endforeach; ?>
  </tbody>
</table>
 <? endif;  ?>
 		<!-- E: HISTORY RAWAT LAINNYA / SEBELUMNYA -->
<br>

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
   <?=$this->lapp->js_dt_batal_2(base_url('registrasi/admisi_ranap_del'),base_url('registrasi/editpasien_ranap?ida='.$this->request->getGet('ida').''),'btndel')?>

   $.ajaxSetup({
  async: true,
	cache: true 
 });
  $( "#txttgl_spri,#txttgl_masuk,#txttgl_keluar" ).datetimepicker({
changeMonth: true,
changeYear: true,
yearRange: "-2:+1",
dateFormat: "yy-mm-dd",
timeFormat: "HH:mm"
});
 $('form#form_admission').validate();
 
  $('form#form_keluar').validate();
$(document).on('click', '#pilihkamar', function(event) {
	open_modal('Pilih Kamar Rawat Inap','<?=base_url()?>browse/pilih_kamar_ranap_daftar','loading..');	
});

$(document).on('click', '#btn_cek_nobpjs', function(event) {
    let nokartu = $('#txtnokartu').val();
    open_modal('Pencarian No Peserta BPJS','<?=base_url()?>registrasi/carino_bpjs?no='+nokartu,'<img src="<?=IMG_URL?>loading_1.gif">');
 
});
})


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

<?php
$message=session()->get('message');
if ($message!='') { ?>
  toastr.options.positionClass = 'toast-bottom-full-width'; 
  toastr.success('<?=$message?>');
<?php }
?>
</script>    
<?= $this->endSection() ?>