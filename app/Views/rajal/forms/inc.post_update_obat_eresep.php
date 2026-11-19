<?php
//s : update data obat
                $this->db->query("delete from t_terapi_obat where \"IDXDAFTAR\"='".trim($this->input->post('txtidxdaftar'))."' 
                and \"IDXPASIEN\"='".trim($this->input->post('txtidxpasien'))."' and \"KHASH\"='".@$khash."'");
                    
                
                for ($i=1;$i<=$jumlah_item_3;$i++) {
                    if (trim($this->input->post('txtobat_nama_'.$i.'')) !='') :
                        ${"waktu$i"} = $this->input->post('txtobat_waktu_'.$i.'',true) ? $this->input->post('txtobat_waktu_'.$i.'') : ''; 
                        ${"kode_obat$i"} = $this->input->post('txtobat_kode_'.$i.'',true) ? $this->input->post('txtobat_kode_'.$i.'') : ''; 
                        ${"nama_obat$i"} = $this->input->post('txtobat_nama_'.$i.'',true) ? $this->input->post('txtobat_nama_'.$i.'') : ''; 
                        ${"jumlah_hari$i"} = $this->input->post('txtobat_jumlahhari_'.$i.'',true) ? $this->input->post('txtobat_jumlahhari_'.$i.'') : ''; 
                        ${"jumlah_dosis$i"} = $this->input->post('txtobat_jumlahdosis_'.$i.'',true) ? $this->input->post('txtobat_jumlahdosis_'.$i.'') : ''; 
                        ${"jumlah$i"} = $this->input->post('txtobat_jumlah_'.$i.'',true) ? $this->input->post('txtobat_jumlah_'.$i.'') : ''; 
                        ${"signa$i"} = $this->input->post('txtobat_signa_'.$i.'',true) ? $this->input->post('txtobat_signa_'.$i.'') : ''; 
                        ${"rute$i"} = $this->input->post('txtobat_rute_'.$i.'',true) ? $this->input->post('txtobat_rute_'.$i.'') : ''; 
                        
                        
                        ${"data_obat$i"}=array ('IDXDAFTAR'=>trim($this->input->post('txtidxdaftar')),
                        'IDXPASIEN'=>trim($this->input->post('txtidxpasien')),
                        'WAKTU'=>${"waktu$i"},
                        'KODE_OBAT'=>${"kode_obat$i"},
                        'NAMA_OBAT'=>${"nama_obat$i"},
                        'JUMLAH_HARI'=>${"jumlah_hari$i"},
                        'JUMLAH_DOSIS'=>${"jumlah_dosis$i"},
                        'JUMLAH'=>${"jumlah$i"},
                        'SIGNA'=> ${"signa$i"} ,
                        'RUTE'=>${"rute$i"},'KODE_RM'=>@$this->input->post('txtkode_rm'));
                    
                        $this->db->set('KHASH', ''.$khash.'');
                        $this->db->set('NORESEP', ''.$noresep.'');
                        $this->db->set('CREATED_BY', @$this->input->post('seldokter'));
                        $this->db->set('USER_INPUT', session()->get('idp'));
                        $this->db->set('CREATED_DATE',  date('Y-m-d H:i:s'));
                        $this->db->set('MOD_BY', session()->get('idp'));
                        $this->db->set('MODDATE', date('Y-m-d H:i:s'));
                        $this->db->insert('t_terapi_obat', ${"data_obat$i"});
                    endif;
                }
                //e : update obat 
                
                
                //s : update data obat racikan
                //
                $this->db->query("delete from t_terapi_obat_racikan where \"IDXDAFTAR\"='".trim($this->input->post('txtidxdaftar'))."' 
                and \"IDXPASIEN\"='".trim($this->input->post('txtidxpasien'))."' and  \"KHASH\"='".@$khash."'");
                    
                
                for ($j=1;$j<=$jumlah_item_4;$j++) {
                    if (trim($this->input->post('txtobat1_nama_'.$j.'')) !='') :
                    ${"nama_obat1$j"} = $this->input->post('txtobat1_nama_'.$j.'',true) ? $this->input->post('txtobat1_nama_'.$j.'') : ''; 
                    ${"bentuk_racikan1$j"} = $this->input->post('txtobat1_bentukracikan_'.$j.'',true) ? $this->input->post('txtobat1_bentukracikan_'.$j.'') : ''; 
                    ${"jumlah_hari1$j"} = $this->input->post('txtobat1_jumlahhari_'.$j.'',true) ? $this->input->post('txtobat1_jumlahhari_'.$j.'') : ''; 
                    ${"jumlah_dosis1$j"} = $this->input->post('txtobat1_jumlahdosis_'.$j.'',true) ? $this->input->post('txtobat1_jumlahdosis_'.$j.'') : ''; 
                    ${"jumlah1$j"} = $this->input->post('txtobat1_jumlah_'.$j.'',true) ? $this->input->post('txtobat1_jumlah_'.$j.'') : ''; 
                    ${"signa1$j"} = $this->input->post('txtobat1_signa_'.$j.'',true) ? $this->input->post('txtobat1_signa_'.$j.'') : ''; 
                    
                    
                    ${"data_obat1$j"}=array ('IDXDAFTAR'=>trim($this->input->post('txtidxdaftar')),
                    'IDXPASIEN'=>trim($this->input->post('txtidxpasien')),
                    'WAKTU'=>'',
                    'KODE_OBAT'=>'',
                    'NAMA_OBAT'=>${"nama_obat1$j"},
                    'BENTUK_RACIKAN'=>${"bentuk_racikan1$j"},
                    'JUMLAH_HARI'=>${"jumlah_hari1$j"},
                    'JUMLAH_DOSIS'=>${"jumlah_dosis1$j"},
                    'JUMLAH'=>${"jumlah1$j"},
                    'SIGNA'=> ${"signa1$j"} ,
                    'RUTE'=>'','KODE_RM'=>@$this->input->post('txtkode_rm'));
                    
                    $this->db->set('KHASH', ''.$khash.'');
                    $this->db->set('NORESEP', ''.$noresep.'');
                    $this->db->set('CREATED_BY', @$this->input->post('seldokter'));
                    $this->db->set('USER_INPUT', session()->get('idp'));
                    $this->db->set('CREATED_DATE',  date('Y-m-d H:i:s'));
                    $this->db->set('MOD_BY', session()->get('idp'));
                    $this->db->set('MODDATE', date('Y-m-d H:i:s'));
                    $this->db->insert('t_terapi_obat_racikan', ${"data_obat1$j"});
                    endif;
                }   
                //e : update obat racikan
?>                