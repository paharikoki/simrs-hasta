<div id="printhead"><table width="100%" border="0" class="font12" cellpadding="2" cellspacing="0">
 <thead valign="top">
          <tr>
            <td width="10%" align="center" valign="middle"><img src="<?=UPLOAD_URL?>images/logo/<?=LOGO_BESAR?>" height="60"></td>
            <td width="30%" align="center" valign="middle">
             <span class="font14"><strong><?=METATITLE?></strong><br>
              <span class="font11"><?=CONTACT_ADDRESS?><br>
Telp. <?=CONTACT_PHONE?> <?php if (CONTACT_FAX!=''): echo ', Fax. '.CONTACT_FAX; endif; ?><br>
            Website : <?=WEBSITE?></span></td>
            <td width="2%" align="center" valign="top">&nbsp;</td>
            <td width="57%" align="center" valign="middle">
            <div class="rcorners2">
            <table width="100%" border="0" cellpadding="2" cellspacing="0" class="font11">
            <tr>
                <td>No. RM</td>
                <td>: <?=$norm?></td>
              </tr>
              <tr>
                <td width="25%">Nama Pasien</td>
                <td width="75%">: <?=$title?> <?=$namapasien?> (<?=$sex?>)</td>
              </tr>
               <tr>
                <td>Tgl. Lahir (Umur)</td>
                <td>: <?=$tgllahir?> (<?=$umur?>)</td>
              </tr>
              <tr>
                <td>Alamat</td>
                <td>: <?=$alamat?></td>
              </tr>
              <tr>
                <td>NIK</td>
                <td>: <?=$nik?></td>
              </tr>
             
            </table>
            </div>
            </td>
            
          </tr>
          </thead>
        </table>
       <hr noshade color="#666666"></div>
       
