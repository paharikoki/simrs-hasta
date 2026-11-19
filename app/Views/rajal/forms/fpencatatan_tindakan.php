<table width="100%" class="table table-bordered table-hover">
  <tbody>
    <tr>
      <td width="15%">Tgl & Jam </td>
      <td width="85%"><?=text_date('txttgl_tindakan',$tgl,'20','col-4 required','')?></td>
    </tr>
    <tr>
      <td>Diagnosa</td>
      <td><?=text_('txtdiag',$diagnosa,'255','required col-6','[Diagnosa]')?></td>
    </tr>
		 <tr>
      <td>Nama Tindakan</td>
      <td><?=text_('txtnama',$nama_tindakan,'200','required col-6','[Nama Tindakan]')?></td>
    </tr>
		<tr>
      <td>Jenis Anastesi</td>
      <?php 
$array_item = ['Lokal'=>'1'];
      ?>
      <td><?=checkbox_lain('seljenis_anastesi',$jenis_anastesi,$array_item,'100','required','40')?></td>
    </tr>
    </tr>
		<tr>
      <td>Laporan Tindakan</td>
      <td><?=textarea_('txtlaporan',$laporan_tindakan,'300','required','[Laporan Tindakan]')?></td>
    </tr>
    <tr>
      <td>Dokter Operator</td>
      <td> <div class="col-4"><?php 
				echo $this->simrs->get_alldokter($dokter_op,'1');
				?></div></td>
    </tr>
    <tr>
      <td>Asisten Operator</td>
      <td><div class="col-4"><?php 
				echo $this->simrs->get_karyawan_medis($asisten_op);
				?></div></td>
    </tr>
		 </tbody>
</table>