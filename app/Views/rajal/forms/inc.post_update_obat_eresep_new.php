<?php
//s : update data obat
$iddepo = (@$this->request->getPost('seldepo')!== null)?@$this->request->getPost('seldepo'):2;
$builder = $this->db->table('t_terapi_obat');
$builder->where('IDXDAFTAR', @trim($this->request->getPost('txtidxdaftar')));
$builder->where('IDXPASIEN', @trim($this->request->getPost('txtidxpasien')));
$builder->where('KHASH', @$khash);
$builder->delete();   
$idruang = (trim(@$this->request->getPost('txtidkamar'))!='') ? @$this->request->getPost('txtidkamar') : NULL;

for ($i=1;$i<=$jumlah_item_3;$i++) {
    if (trim($this->request->getPost('txtobat_nama_'.$i.'')) !='') :
        ${"waktu$i"} = $this->request->getPost('txtobat_waktu_'.$i.'') ? $this->request->getPost('txtobat_waktu_'.$i.'') : ''; 
        ${"kode_obat$i"} = $this->request->getPost('txtobat_kode_'.$i.'') ? $this->request->getPost('txtobat_kode_'.$i.'') : ''; 
        ${"nama_obat$i"} = $this->request->getPost('txtobat_nama_'.$i.'') ? $this->request->getPost('txtobat_nama_'.$i.'') : ''; 
        ${"jumlah$i"} = $this->request->getPost('txtobat_jumlah_'.$i.'') ? $this->request->getPost('txtobat_jumlah_'.$i.'') : ''; 
        ${"signa$i"} = $this->request->getPost('txtobat_signa_'.$i.'') ? $this->request->getPost('txtobat_signa_'.$i.'') : ''; 
        ${"rute$i"} = $this->request->getPost('txtobat_rute_'.$i.'') ? $this->request->getPost('txtobat_rute_'.$i.'') : ''; 
        ${"harga$i"} = $this->request->getPost('txtharga_'.$i.'') ? $this->request->getPost('txtharga_'.$i.'') : ''; 
        ${"produsen$i"} = $this->request->getPost('txtprodusen_'.$i.'') ? $this->request->getPost('txtprodusen_'.$i.'') : '';
        ${"stok$i"} = $this->request->getPost('txtstok_'.$i.'') ? $this->request->getPost('txtstok_'.$i.'') : '';
        ${"subtotal$i"} = $this->request->getPost('txtsubtotal_'.$i.'') ? $this->request->getPost('txtsubtotal_'.$i.'') : ''; 
        
        
        ${"data_obat$i"}=array ('IDXDAFTAR'=>trim($this->request->getPost('txtidxdaftar')),
        'IDXPASIEN'=>trim($this->request->getPost('txtidxpasien')),
        'WAKTU'=>${"waktu$i"},
        'KODE_OBAT'=>${"kode_obat$i"},
        'NAMA_OBAT'=>${"nama_obat$i"},
        'JUMLAH'=>${"jumlah$i"},
        'SIGNA'=> ${"signa$i"} ,
        'RUTE'=>${"rute$i"},
        'HARGA'=>${"harga$i"},
        'PRODUSEN'=>${"produsen$i"},
        'STOK'=>${"stok$i"},
        'SUBTOTAL'=>${"subtotal$i"},
        'KODE_RM'=>@$this->request->getPost('txtkode_rm'));

        $builder = $this->db->table('t_terapi_obat');
        ${"data_obat$i"}+= array(
        'IDDEPO'=>$iddepo,
        'IDRUANG'=>''.$idruang.'',
        'JENIS_RAWAT'=>@$this->request->getPost('txtjenis_layanan'),
        'TGL_RESEP'=>date_saveto_db($this->request->getPost('txttgl_resep')),
        'KHASH'=> ''.$khash.'',
        'NORESEP'=> ''.$noresep.'',
        'NORAWAT'=>trim($this->request->getPost('txtnorawat')),
        'ITERASI'=>@$this->request->getPost('seliterasi'),
        'KETERANGAN'=>trim(@$this->request->getPost('txtketerangan')),
        'CREATED_BY'=>@$this->request->getPost('seldokter_resep'),
        'USER_INPUT'=> session()->get('idp'),
        'MODDATE'=>datenow(),
        'MOD_BY'=> session()->get('idp'));
        $builder->insert(${"data_obat$i"});
    endif;
}
//e : update obat 


//s : update data obat racikan
$builder = $this->db->table('t_terapi_obat_racikan');
$builder->where('IDXDAFTAR', @trim($this->request->getPost('txtidxdaftar')));
$builder->where('IDXPASIEN', @trim($this->request->getPost('txtidxpasien')));
$builder->where('KHASH', @$khash);
$builder->delete();      
$k=1;
for ($j=1;$j<=$jumlah_item_4;$j++) {
    if (trim($this->request->getPost('txtobat1_bentukracikan_'.$j.'')) !='' && trim($this->request->getPost('txtobat1_jumlah_'.$j.'')) !='')  :
    ${"nama_obat1$j"} = $this->request->getPost('txtobat1_nama_'.$j.'') ? $this->request->getPost('txtobat1_nama_'.$j.'') : ''; 
    ${"bentuk_racikan1$j"} = $this->request->getPost('txtobat1_bentukracikan_'.$j.'') ? $this->request->getPost('txtobat1_bentukracikan_'.$j.'') : ''; 
    ${"jumlah1$j"} = $this->request->getPost('txtobat1_jumlah_'.$j.'') ? $this->request->getPost('txtobat1_jumlah_'.$j.'') : ''; 
    ${"signa1$j"} = $this->request->getPost('txtobat1_signa_'.$j.'') ? $this->request->getPost('txtobat1_signa_'.$j.'') : ''; 
    ${"nama_item_obat$j"} = '';
    ${"kode_item_obat$j"} = '';
    ${"dosis$j"} = '';
    ${"catatan$j"} = '';
    ${"harga$j"} = '';
    ${"produsen$j"} = '';
    ${"stok$j"} = '';
    ${"jumlah_item_5_$j"} = $this->request->getPost('jumlah_item_5_'.$j.'');
    for ($k=1;$k<=${"jumlah_item_5_$j"};$k++) {  
        //echo $this->request->getPost('txtobat_item_'.$j.'_'.$k.'').'#';
        ${"nama_item_obat$j"} .= trim($this->request->getPost('txtobat_item_'.$j.'_'.$k.''))!='' ? trim($this->request->getPost('txtobat_item_'.$j.'_'.$k.'')).'#' : ''; 
        ${"kode_item_obat$j"} .= trim($this->request->getPost('txtobat_itemkode_'.$j.'_'.$k.'')).'#'; 
        ${"dosis$j"} .= trim($this->request->getPost('txtobat_item_dosis_'.$j.'_'.$k.'')).'#';
        ${"catatan$j"} .= trim($this->request->getPost('txtobat_item_catatan_'.$j.'_'.$k.'')).'#';
        
        ${"produsen$j"} .= trim($this->request->getPost('txtprodusen_item_'.$j.'_'.$k.'')).'#'; 
        ${"stok$j"} .= trim($this->request->getPost('txtstok_item_'.$j.'_'.$k.'')).'#'; 
        ${"harga$j"} .= trim($this->request->getPost('txtharga_item_'.$j.'_'.$k.'')).'#'; 
    }  
    ${"namax_item_obat$j"} = '';
    ${"kodex_item_obat$j"} = '';
    ${"dosisx$j"} = '';
    ${"catatanx$j"} = '';
    ${"hargax$j"} = '';
    ${"produsenx$j"} = '';
    ${"stokx$j"} = '';
    ${"namax_item_obat$j"} =  preg_replace('/#$/','',${"namax_item_obat$j"}.${"nama_item_obat$j"});
    ${"kodex_item_obat$j"} = preg_replace('/#$/','',${"kodex_item_obat$j"}.${"kode_item_obat$j"});
    ${"dosisx$j"} = preg_replace('/#$/','',${"dosisx$j"}.${"dosis$j"});
    ${"catatanx$j"} = preg_replace('/#$/','',${"catatanx$j"}.${"catatan$j"});
    ${"hargax$j"} = preg_replace('/#$/','',${"hargax$j"}.${"harga$j"}); 
    ${"produsenx$j"} = preg_replace('/#$/','',${"produsenx$j"}.${"produsen$j"}); 
    ${"stokx$j"} = preg_replace('/#$/','',${"stokx$j"}.${"stok$j"});
    ${"jumlah1$j"} = $this->request->getPost('txtobat1_jumlah_'.$j.'') ? $this->request->getPost('txtobat1_jumlah_'.$j.'') : ''; 
    ${"signa1$j"} = $this->request->getPost('txtobat1_signa_'.$j.'') ? $this->request->getPost('txtobat1_signa_'.$j.'') : ''; 


    ${"data_obat1$j"}=array ('IDXDAFTAR'=>trim($this->request->getPost('txtidxdaftar')),
    'IDXPASIEN'=>trim($this->request->getPost('txtidxpasien')),
    'WAKTU'=>'',
    'NAMA_RACIKAN'=>${"nama_obat1$j"},
    'KODE_OBAT'=>${"kodex_item_obat$j"},
    'NAMA_OBAT'=> ${"namax_item_obat$j"},
    'BENTUK_RACIKAN'=>${"bentuk_racikan1$j"},
    'JUMLAH'=>${"jumlah1$j"},
    'SIGNA'=> ${"signa1$j"},
    'JUMLAH_DOSIS'=>${"dosisx$j"},
    'CATATAN'=>${"catatanx$j"},
    'HARGA'=>${"hargax$j"},
    'PRODUSEN'=>${"produsenx$j"},
    'STOK'=>${"stokx$j"},
    'RUTE'=>'','KODE_RM'=>@$this->request->getPost('txtkode_rm'));

    $builder1 = $this->db->table('t_terapi_obat_racikan');
    ${"data_obat1$j"}+= array(
        'IDDEPO'=>$iddepo,
        'IDRUANG'=>''.$idruang.'',
        'JENIS_RAWAT'=>@$this->request->getPost('txtjenis_layanan'),
        'TGL_RESEP'=>date_saveto_db($this->request->getPost('txttgl_resep')),
        'KHASH'=> ''.$khash.'',
        'NORESEP'=> ''.$noresep.'',
        'NORAWAT'=>trim($this->request->getPost('txtnorawat')),
        'ITERASI'=>@$this->request->getPost('seliterasi'),
        'KETERANGAN'=>trim(@$this->request->getPost('txtketerangan')),
        'CREATED_BY'=>@$this->request->getPost('seldokter_resep'),
        'USER_INPUT'=> session()->get('idp'),
        'MODDATE'=>datenow(),
        'MOD_BY'=> session()->get('idp'));
        //  print_r(${"data_obat1$j"});
        //  exit();
    $builder1->insert(${"data_obat1$j"});
    endif;
}   
//e : update obat racikan
?>                