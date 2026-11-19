<table border="1" cellpadding="2" cellspacing="0" class="font11" width="100%">
    <tr valign="top">
        <td width="20%">Tindak Lanjut</td>
        <td width="45%">
                <?php
				$qey = $this->db->query("SELECT * FROM m_statuskeluar Where status <> 11 order by status asc");
				foreach ($qey->getResultArray() as $show) { 
                if ($TINDAK_LANJUT==$show['status']) {
                    echo $show['keterangan']; 
				}
				}
				?>
          
            <br>
            <div id="dspalasan">
                <?php
				$output = '';
				$falasan_tindak_lanjut =  $CATATAN_TINDAK_LANJUT;
				if ($TINDAK_LANJUT == "1") {
					
					$sel = (@$TGL_KONTROL != '') ? 'Ya' : 'Tidak';
					$output .= '<table cellpadding="2" cellspacing="0" class="font11" width="100%">
					<tr>
						<td width="20%">Perlu Kontrol : '.$sel.'</td>
						<td width="45%">';
						if (@$TGL_KONTROL != '') { $output.='Tanggal : ' .@$TGL_KONTROL; }
							
						
						$output .= '</td> <td>Klinik Kontrol :';  
						if (@$POLY_KONTROL != '') {
							$sql_poly = $this->mapp->qpoly(@$POLY_KONTROL);
							foreach ($sql_poly->getResultArray() as $dat_poly) {
								$output .= $dat_poly['NAMA'];
							}
						}
					
						$output.='</td>
					</tr></table>';
				} elseif ($TINDAK_LANJUT == '2') {
					$output .= '<table cellpadding="2" cellspacing="0" class="font11" width="100%">
					<tr>
					<td>Dokter yang merawat : '.$this->simrs->get_nama_karyawan($DPJP_RANAP).'</td></tr>';
						$output .= '<tr>
							<td>Kebutuhan jenis pelayanan  :';
							$_arrkebpel = array("Preventif"=>'1', "Kuratif"=>'2', "Paliatif"=>'3', "Rehabilitatif"=>'4');
							$output .= extract_checkbox_val($KEBUTUHAN_PELAYANAN,$_arrkebpel);
							$output .= '
								</td></tr>';
							$output .= '</table>';
				} elseif ($TINDAK_LANJUT == '4') {
					$output .= '<table cellpadding="2" cellspacing="0" class="font11" width="100%">
					<tr>
						<td>Alasan : Kondisi Stabil, tidak Memerlukan Perawatan lagi di RS</td>
						<td>Nama RS/Puskesmas : ' . $falasan_tindak_lanjut . '</td>
						</tr></table>';
						} elseif ($TINDAK_LANJUT == '10') {
								$output .= '<table cellpadding="2" cellspacing="0" class="font11" width="100%">
					<tr>
						<td>Alasan Menolak Ranap: </td>
						<td>' . $falasan_tindak_lanjut . '</td>
						</tr></table>';
			} elseif ($TINDAK_LANJUT == '5') {
				$sql_poly = $this->mapp->qpoly(@$KDPOLYRUJUK);
				$output .= '<table width="98%" >
				<tr>
				<td width="10%">Klinik</td>
				<td width="25%">';
					
						foreach ($sql_poly->getResultArray() as $dat_poly) {
							$output .= $dat_poly['NAMA'];
						}
						$output .= '</td>
				
				<td width="10%">Alasan Konsul
				<td>: ' . $falasan_tindak_lanjut . '</td>
				</tr>
				</table>';
			} elseif ($TINDAK_LANJUT == '6') {
					$output .= '<table cellpadding="2" cellspacing="0" class="font11" width="100%">
					<tr>
						<td width="10%">Alasan Rujuk</td>
						<td width="25%">';

								$sdasar	= $this->db->query('select * from m_dasarrujuk');
								foreach ($sdasar->getResultArray() as $dsr_rujuk) {

									$sel = ($ALASAN_TINDAK_LANJUT == $dsr_rujuk['kode']) ? $dsr_rujuk['nama'] : '';
									$output .= $sel;
								}
								$output .= '</td>
						<td width="10%">Nama Rumah Sakit</td>
						<td>: ' . $falasan_tindak_lanjut . '</td>
					</tr>
					</table>';
				}  elseif ($TINDAK_LANJUT >= '7' && $TINDAK_LANJUT <= '9') {
					$output .= '<table width="98%" >
					<tr>
						<td width="10%">Catatan 
						<td>: ' . $falasan_tindak_lanjut . '</td>
						</tr>
					</table>';
				} elseif ($TINDAK_LANJUT == "12") {
					$output.= $falasan_tindak_lanjut;
				} elseif  ($TINDAK_LANJUT == "13") {
					$sql_poly = $this->mapp->qpoly(@$KDPOLYRUJUK);
				$output .= '<table width="98%" >
				<tr>
				<td width="10%">Klinik</td>
				<td width="25%">';
					
						foreach ($sql_poly->getResultArray() as $dat_poly) {
							
							$output .= $dat_poly['NAMA'];
						}
						$output .= '</td>
				
				<td width="10%">Alasan Konsul
				<td>: ' . $falasan_tindak_lanjut . '</td>
				</tr>
				</table>';
				}	

				echo $output;
				?>

            </div>
        </td>
        <td width="35%">
					Tanggal : <?=$tanggal_diag?>
			Jam : <?=$jam_selesai?>
					<?php
            if ($CREATED_BY!='') :
				    echo '<p>'.$this->simrs->dsp_ttd_small($CREATED_BY).'</p>';			 
            echo '('.$this->simrs->get_nama_karyawan($CREATED_BY).')';
            endif; 
				?></td>  
	</tr>
</table>