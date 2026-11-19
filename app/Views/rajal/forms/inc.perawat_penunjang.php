    <table class="table table-bordered table-hover" width="100%">
    <tr valign="top">
        <td class="bg-teal" width="50%">Lain-lain</td>
			<td class="bg-teal"  width="50%">Pemeriksaan Penunjang</td>
    </tr>
    <tr>
        <td>
					
					<?=$this->simrs->button_hasil_penunjang_lain($idxpasien,$idxdaftar,'0')?><br>
				 <?php
					
        echo textarea_('txtlainlain',$LAIN_LAIN,'500','','[Lain-lain]');
        ?></td>
			 <td>
		<?=$this->simrs->button_hasil_lab($idxpasien,$idxdaftar,'0')?> &nbsp; &nbsp;
		
				 <?php
        echo textarea_('txtpenunjang',$PEMERIKSAAN_PENUNJANG,'500','','[Pemeriksaan Penunjang]');
        ?></td>
    </tr>
    </table>