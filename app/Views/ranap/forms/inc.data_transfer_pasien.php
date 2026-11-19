<h5 class="pt-2">Data Riwayat Transfer Pasien Rawat Inap</h5>
<?php
$qt = $this->db->query("select * from t_transfer_internal where \"JENIS_LAYANAN\" = '4' and \"IDXDAFTAR\" = '" . $idx . "' and \"STATUSID\"='1' order by \"TGL_TRANSFER\" ASC");
if ($qt->getNumRows() > 0) {
?>
<table class="table table-bordered table-hover" width="100%" id="datalist">
    <thead>
        <tr class="bg-teal">
            <th>Tg Transfer</th>
            <th>Dari Kamar</th>
            <th> Kamar Tujuan</th>
            <th>DPJP</th>
            <th>Alasan Transfer</th>
            <th>Perawat yang memindahkan</th>
            <th>Perawat yang menerima</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach ($qt->getResultArray() as $rt) { ?>
        <tr>
            <td><?php echo dateformatindo($rt['TGL_TRANSFER'],9);
            if ($rt['CREATED_BY'] == session()->get('idp')) { ?>
                <a href="<?=base_url()?><?=strtolower($this->router->fetch_class())?>/transfer_pasien?idx=<?=$rt['IDXDAFTAR']?>&idp=<?=$rt['IDXPASIEN']?>&mod=edit_transfer&idt=<?=$rt['ID']?>" title="Edit Data" class="btn btn-sm btn-info"><i class="fa fa-edit"></i></a> 
                <a href="#" title="Hapus Data" class="btn btn-sm btn-danger" id="hapus_data" kode="<?=$rt['ID']?>"><i class="fa fa-times" ></i></a> 
            <?php }   
            ?>
            
             <br><a href="<?=base_url()?>rawatinap/print_transfer?idx=<?=$idxdaftar?>&idp=<?=$idxpasien?>&idt=<?=$rt['ID']?>&print=ok" target="_blank">
            <?=btn_print_small('btncetak','Cetak')?>
            </a> </td>
            <td><?php $IDRUANG_ASAL= !empty($rt['IDRUANG_ASAL']) ? $rt['IDRUANG_ASAL'] : '';
if ($IDRUANG_ASAL!='') {
	$qkamar = $this->mrajal->get_kamar($IDRUANG_ASAL);
	$rkamar = $qkamar->getResultArray();
	$namakamar_asal = $rkamar[0]['nama_kamar'];
}	else {					
	$namakamar_asal ='';
    
}  echo $namakamar_asal; ?></td>
            <td> 
<?php $IDRUANG_TUJUAN= !empty($rt['IDRUANG_TUJUAN']) ? $rt['IDRUANG_TUJUAN'] : '';
if ($IDRUANG_TUJUAN!='') {
	$qkamar = $this->mrajal->get_kamar($IDRUANG_TUJUAN);
	$rkamar = $qkamar->getResultArray();
	$namakamar_tujuan = $rkamar[0]['nama_kamar'];
}	else {					
	$namakamar_tujuan ='';
    
}  echo $namakamar_tujuan; ?></td>
            <td><?=$this->simrs->get_nama_karyawan($rt['KDDOKTER_PJ'])?></td>
            <td><?php 
            $array_item = ['Indikasi Medis'=>'1','Permintaan Pasien/keluarga'=>'2','Penyesuaian Kelas'=>'3'];
            echo extract_checkbox_val($rt['ALASAN_TRANSFER'],$array_item);
            ?></td>
            <td><?=$this->simrs->get_nama_karyawan($rt['PETUGAS_PEMINDAH'])?></td>
            <td><?php 
            if ($rt['PETUGAS_PENERIMA'] != '') {
                 echo $this->simrs->get_nama_karyawan($rt['PETUGAS_PENERIMA']);
            }
          
            ?> 
              <button type="button" data-idt="<?=$rt['ID']?>" name="btnterima_transfer" id="btnterima_transfer" class="btn btn-sm btn-primary"> <i class="fa fa-handshake"></i> Form Terima Transfer </button>
            </td>
        </tr>
        <?php } ?>
    </tbody>
</table>                
<?php 
} else {
    echo '<span class="text-red ">Belum Ada Data</span>';
}
?>