<table class="table table-bordered table-hover" width="100%">
  <tbody>
		  <tr>
      <td colspan="4"><strong>Riwayat Reproduksi Wanita</strong></td>
    </tr>
    <tr>
      <td width="15%">Haid pertama usia</td>
      <td width="35%"><?php
        
          echo text_number_satuan('txthaid_diusia',@$OB_HAID_DIUSIA,'5','col-3','[Haid Pertama Usia]','tahun');
          ?>
      </td>
      <td width="15%">Siklus Haid</td>
      <td width="35%"><?php
          echo text_number_satuan('txtsiklus_haid',@$OB_SIKLUS_HAID,'5','col-3','[Siklus Haid]','hari');
				  $array_item = ['Teratur'=>'1','Tidak Teratur'=>'0'];
				  echo radio_keyval_simple('selhaid_teratur',$OB_HAID_TERATUR,$array_item,'');
          ?></td>
    </tr>
    <tr>
      <td>HPHT</td>
      <td><?php
         
				   echo text_date('txthpht', @$OB_HPHT, '20', 'col-4', '[Tgl HPHT]');
          ?></td>
      <td>Usia Kehamilan</td>
      <td><?php
       echo text_number_satuan('txtusia_kehamilan',@$OB_USIA_KEHAMILAN,'5','col-3','[Usia Kehamilan]','minggu');
         
          ?> </td>
    </tr>
    <tr>
      <td>Menikah usia</td>
      <td><?php
       echo text_number_satuan('txtmenikah_diusia',@$OB_MENIKAH_DIUSIA,'5','col-3','[Menikah Usia]','tahun');
         
          ?> </td>
      <td>Saat in menikah dengan suami ke</td>
      <td><?php
      echo text_('txtsuami_ke',@$OB_SUAMI_KE,'10','','[Saat in menikah dengan suami ke]');
          ?></td>
    </tr>
    <tr>
      <td>Kontrasepsi</td>
      <td><?php
       echo text_('txtkontrasepsi',@$OB_KONTRASEPSI,'100','','[Kontrasepsi]');
        
          ?></td>
      <td>Kontrasepsi lainnya</td>
      <td><?php
       echo text_('txtkontrasepsi_lain',@$OB_KONTRASEPSI_LAIN,'100','','[Kontrasepsi Lainnya]');
      
          ?></td>
    </tr>
    <tr>
      <td>Hamil Saat Ini</td>
      <td>
        <?php
            echo text_awalan_satuan('txthamil_g',@$OB_HAMIL_G,'100',$addclass='','[G.]','G.');
           echo text_awalan_satuan('txthamil_p',@$OB_HAMIL_P,'100',$addclass='','[P.]','P.');
           echo text_awalan_satuan('txthamil_ab',@$OB_HAMIL_AB,'100',$addclass='','[Ab.]','Ab.');
          ?>
</td>
      <td>&nbsp;</td>
      <td>&nbsp;</td>
    </tr>
  </tbody>
</table>