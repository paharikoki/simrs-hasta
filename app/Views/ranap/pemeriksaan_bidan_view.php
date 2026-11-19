<?php
use App\Models\Mapp;
use App\Libraries\Lsimrs;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->simrs = new Lsimrs();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">Pemeriksaan Bidan<small>Rawat Inap</small></h3>

      <?=card_element()?>
    </div>
    <div class="card-body">
    <form method="get" name="cari" id="cari">
     <table style="table-layout: fixed; width: 90%;" class="table table-bordered table-hover pull-right" cellspacing="0" cellpadding="0"> 
          <tr>
           <td width="15%">NO RM</td>
           <td width="35%"><input type="text" name="txtno_RM" id="txtno_RM" class="form-control form-control-sm" value=""></td>
            <td width="15%"><label class="checkbox-inline"> <input type="checkbox" value="1" name="cektgl" id="cektgl" class="text"> 
            Tanggal MRS </label></td>
           <td width="35%"> <div  class="controls">
      <div class="input-group">
                <input class="form-control form-control-sm required" type="text" name="txttgl1" id="txttgl1" placeholder="dd-mm-yy" value="">
                <label for="txttgl1" class="input-group-addon btn btn-xs"><span class="glyphicon glyphicon-calendar"></span>

                </label>
            </div>
     </div> s/d
     <div  class="controls">
      <div class="input-group">
                <input class="form-control form-control-sm required" type="text" name="txttgl2" id="txttgl2" placeholder="dd-mm-yy" value="">
                <label for="txttgl2" class="input-group-addon btn btn-xs"><span class="glyphicon glyphicon-calendar"></span>

                </label>
            </div>
     </div></td>
          </tr>
           <tr>
           <td>Nama Pasien</td>
           <td><input type="text" name="txtnama" id="txtnama" class="form-control form-control-sm" value=""></td>
           <td>Ruang</td>
           <td> <div class="col-sm-10"><?php echo $this->simrs->get_ruang(); ?></div></td>
          </tr>
           <tr>
           <td>Cara Bayar</td>
           <td><?php echo $this->simrs->penjamin(); ?></td>
           <td>Status Masuk  </td>
           <td><?=$this->simrs->get_statusmasukranap_multi()?></td>
          </tr>
          <tr>
           <td><span class="checkbox-inline">
             <input type="checkbox" value="1" name="cektgl2" id="cektgl2" class="text">
           </span>Tanggal KRS</td>
           <td><div  class="controls">
      <div class="input-group">
                <input class="form-control form-control-sm required" type="text" name="txttglkrs1" id="txttglkrs1" placeholder="dd-mm-yy" value="">
                <label for="txttglkrs1" class="input-group-addon btn btn-xs"><span class="glyphicon glyphicon-calendar"></span>

                </label>
            </div>
     </div> s/d
     <div  class="controls">
      <div class="input-group">
                <input class="form-control form-control-sm required" type="text" name="txttglkrs2" id="txttglkrs2" placeholder="dd-mm-yy" value="">
                <label for="txttglkrs2" class="input-group-addon btn btn-xs"><span class="glyphicon glyphicon-calendar"></span>

                </label>
            </div>
     </div></td>
           <td>Status Keluar</td>
           <td>
		  <label for="cekbelum"> <input type="checkbox" value="1" name="cekbelum" id="cekbelum" class="text"> Belum Keluar</label><br>
		   <?=$this->simrs->get_statuskeluarranap_multi()?></td>
          </tr>
          <tr>
           
           <td colspan="4">
            <?=btn_filter_small()?>
           </td>
           
          </tr>
      </table>
      </form>
      <p>&nbsp;</p>
    <table id="data" class="table table-bordered table-hover table-striped table-responsive" cellspacing="0" width="100%">
        <thead class="bg-gradient-cyan">
          <tr>
            <th width="3%">NO </th>
            <th width="6%">Periksa Perawat</th> 
            <th width="6%">NO RM</th>
            <th>Nama Pasien</th>
            <th>Alamat</th>
            <th>L/P</th>
            <th>Tgl Lahir</th>
            <th>Cara Bayar / Kelas</th>
            <th>Tgl MRS Awal</th>
            <th>Tgl Masuk Ruang</th>
            <th>Tgl Keluar</th>
            <th>Nama Ruang</th>
            <th>No Tempat Tidur</th> 
            <th>Petugas</th>            
          </tr>
        </thead> 
        <tbody>
        </tbody>
        <tfoot  class="bg-gradient-cyan">
          <tr>
            <th width="3%">NO </th>
            <th width="6%">Periksa Perawat</th> 
            <th width="6%">NO RM</th>
            <th>Nama Pasien</th>
            <th>Alamat</th>
            <th>L/P</th>
            <th>Tgl Lahir</th>
            <th>Cara Bayar / Kelas</th>
            <th>Tgl MRS Awal</th>
            <th>Tgl Masuk Ruang</th>
            <th>Tgl Keluar</th>
            <th>Nama Ruang</th>
            <th>No Tempat Tidur</th> 
            <th>Petugas</th>            
            </tr>
        </tfoot>           
    </table>                                               
      <p>&nbsp;</p>
    </div>
  </div>
</section>
<?= $this->endSection() ?>