<table class="table table-bordered table-hover" width="100%">
    <tr>
        <td width="20%">Tindak Lanjut</td>
        <td width="80%"> <div class="col-4"><select name="seltindaklanjut" id="seltindaklanjut"
                class="select2 required form-control form-control-sm">
                <option selected="selected" value="">[ Pilih Status ]</option>
                <?php
				$qey = $this->db->query("SELECT * FROM m_statuskeluar Where status <> 11 order by status asc");
				foreach ($qey->getResultArray() as $show) { ?>
                <option value="<?= $show['status'] ?>" <? if ($TINDAK_LANJUT==$show['status']) {
                    echo "selected='selected'" ; } ?>><?= $show['keterangan'] ?></option>
                <?php
				}
				?>
            </select> </div>
            <br>
            <div id="dspalasan">
                <?php
				$output = '';
				$falasan_tindak_lanjut = text_('txtcatatan_tindak_lanjut',$CATATAN_TINDAK_LANJUT,'200','required col-10','[Catatan/Keterangan]');
				if ($TINDAK_LANJUT == "1") {
					$sel1 = (@$TGL_KONTROL == '') ? 'checked' : '';
					$sel2 = (@$TGL_KONTROL != '') ? 'checked' : '';
					$output .= '<table width="98%" class="table table-hover">
					<tr>
						<td width="15%">Perlu Kontrol Lagi?</td>
						<td width="35%">
						
						<label  class="radio-inline font-weight-normal">
						<input type="radio" name="seltgl_kontrol" value="0" id="seltgl_kontrol" class="required simple" ' . $sel1 . '> Tidak &nbsp;
						</label>
						<label class="radio-inline font-weight-normal">   
						<input type="radio" name="seltgl_kontrol" value="1" id="seltgl_kontrol" class="simple required" ' . $sel2 . '> Ya &nbsp;
						</label>
						' . text_date('txttgl_kontrol', @$TGL_KONTROL, '20', '', '[Tgl Kontrol]') . '
					
						</td>
					<td  width="15%">Kontrol di Klinik
			  </td><td>
			 '.$this->simrs->poliklinik_2(@$POLY_KONTROL,'','selklinikkontrol',' AND JENISPOLY!=6').' 
			  </td></tr>
					</table>';
					if (!empty(@$TGL_KONTROL) && @$TGL_KONTROL!='' && @$carabayar=='JKN'):
						$output.='<button type="button" name="btn_insert_surkon" id="btn_insert_surkon" class="btn btn-md btn btn-primary" data-idxterapi="'.@$IDXTERAPI.'"
						data-idx="'.$idxdaftar.'" data-idp="'.$idxpasien.'" data-sep="'.@$no_sep.'" data-norujukan="'.@$no_rujukan.'" data-kddokter="'.@$dvd['CREATED_BY'].'" data-kdpoly="'.@$idkamar.'" data-tglkontrol="' . @$TGL_KONTROL . '" data-user="'.@session()->get('nama').'"> 
						<i class="fa fa-user-shield"></i> Insert Surkon </button><br>';
						if ($tl_nosurkon!='') {
						$output.='<a href="'.base_url('bpjsvclaim/print_surkon?no='.$tl_nosurkon.'&kartu='.$noka.'').'" target="_blank" class="btn btn-sm btn-success mt-2"><i class="fa fa-print"></i> Cetak Surkon : '.$tl_nosurkon.'</a>';
						}	
					endif;
			} elseif ($TINDAK_LANJUT == '2') {
				$output .= '<table width="98%" class="table table-hover">
				<tr>
				<td width="15%">Dokter yang merawat </td> 
				<td width="35%">'.$this->simrs->get_alldokter_1($DPJP_RANAP,1,'seldokter_ranap').' </td>';
					$output .= '
						<td width="15%">Kebutuhan jenis pelayanan</td><td>';
						$_arrkebpel = array("Preventif"=>'1', "Kuratif"=>'2', "Paliatif"=>'3', "Rehabilitatif"=>'4');
						$output .= checkbox_1('selkeb_pelayanan', $KEBUTUHAN_PELAYANAN, $_arrkebpel, 'required');
						$output .= '
							</td></tr>';
						$output .= '</table>';
			} elseif ($TINDAK_LANJUT == '4') {
				$output .= '<table width="98%" class="table table-hover">
				<tr>
					<td width="40%">Alasan : Kondisi Stabil, tidak Memerlukan Perawatan lagi di RS</td>
					<td>Nama RS/Puskesmas : ' . $falasan_tindak_lanjut . '</td>
					</tr></table>';
			} elseif ($TINDAK_LANJUT == '5') {
			
				$output.='<table width="98%" class="table table-hover">
						<tr>
							
							<td width="35%">Klinik '.$this->simrs->poliklinik_2(@$KDPOLYRUJUK,1,'selklinikrujuk',' AND JENISPOLY!=6').'</td>
							<td width="35%">
							Dokter
								'.$this->simrs->get_alldokter_1(@$KDDOKTER_RUJUK_KLINIK, 1, 'seldokterrujuk').'</td>
							 
							  <td> Alasan Rujuk'.$falasan_tindak_lanjut.'</td>
							</tr>
							
					  </table>';
			} else if ($TINDAK_LANJUT == '6') {
					$output .= '<table width="98%" class="table table-hover">
					<tr>
						<td width="15%">Alasan Rujuk</td>
						<td width="35%">
							<select name="alasan_rujuk" class="form-control form-control-sm required"><option value="" >[ Pilih ]</option>';

								$sdasar	= $this->db->query('select * from m_dasarrujuk');
								foreach ($sdasar->getResultArray() as $dsr_rujuk) {

									$sel = ($ALASAN_TINDAK_LANJUT == $dsr_rujuk['kode']) ? ' selected' : '';
									$output .= '<option value="' . $dsr_rujuk['kode'] . '"' . $sel . '>' . $dsr_rujuk['nama'] . '</option>';
								}
								$output .= '</select></td>
						<td width="15%">Nama Rumah Sakit</td>
						<td>' . $falasan_tindak_lanjut . '</td>
					</tr>
					</table>';
				} elseif ($TINDAK_LANJUT >= '7' && $TINDAK_LANJUT <= '9') {
					$output .= '<table width="98%" class="table table-hover">
					<tr>
						<td width="15%">Catatan 
						<td>' . $falasan_tindak_lanjut . '</td>
						</tr>
					</table>';
				}   elseif ($TINDAK_LANJUT == '10') {
									$output .= '<table width="98%" class="table table-hover">
						<tr>
							<td width="15%">Alasan Menolak Ranap: </td>
							<td>' . $falasan_tindak_lanjut . '</td>
							</tr></table>';
				}  elseif ($TINDAK_LANJUT == "12") {
					$output.= $falasan_tindak_lanjut;
				} elseif  ($TINDAK_LANJUT == "13") {
					$output.='<table width="98%" class="table table-hover">
					<tr>
						
						<td width="35%">Klinik '.$this->simrs->poliklinik_2(@$KDPOLYRUJUK,1,'selklinikrujuk',' AND JENISPOLY!=6').'</td>
						<td width="35%">
						Dokter
							'.$this->simrs->get_alldokter_1(@$KDDOKTER_RUJUK_KLINIK, 1, 'seldokterrujuk').'</td>
						 
						  <td> Alasan Rujuk'.$falasan_tindak_lanjut.'</td>
						</tr>
						
				  </table>';
				}	
				echo $output;
				?>

            </div>
        </td>
    </tr>
</table>