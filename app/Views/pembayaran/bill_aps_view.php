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
      <h3 class="card-title">Tagihan Pasien APS Hari Ini</h3>

      <?=card_element()?>
    </div>
    <div class="card-body">
    <form method="get" name="cari" id="cari">
     <table style="table-layout: fixed; width: 90%;" class="table table-bordered table-hover pull-right" cellspacing="0" cellpadding="0">        
          <tr>
           <td width="15%">NO Reg</td>
           <td><input type="text" name="txtno_RM" id="txtno_RM" class="form-control form-control-sm" value=""></td>
            <td width="15%">Tanggal Daftar</td>
           <td> <div  class="controls">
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
           <td>Klinik</td>
           <td><?php echo $this->simrs->poliklinik(); ?></td>
          </tr>
           <tr>
           <td>Cara Bayar</td>
           <td><?php echo $this->simrs->penjamin(); ?></td>
           <td></td>
           <td></td>
          </tr>
          <tr>
           
           <td colspan="4">
              <?=btn_filter_small()?>
          </td>
           
          </tr>
      </table>
      </form>
      <table id="data" class="table table-bordered table-striped table-responsive table-hover" cellspacing="0" width="100%" align="center">
        <thead class="bg-gradient-cyan">
          <tr>
            <th width="3%">NO </th>
            <th width="7%">Tgl Daftar</th>
            <th width="7%">NO Reg</th>
            <th width="19%">Nama Pasien</th>
            <th width="5%">B/L</th>
            <th width="10%">Klinik</th>
            <th width="15%">Cara Bayar</th>
            <th width="15%">Status Bayar</th>
            <th width="6%">Proses</th>            
          </tr>
        </thead> 
        <tbody>
        </tbody>
        <tfoot class="bg-gradient-cyan">
          <tr>
            <th width="3%">NO </th>
            <th width="7%">Tgl Daftar</th>
            <th width="7%">NO RM</th>
            <th width="19%">Nama Pasien</th>
            <th width="5%">B/L</th>
            <th width="10%">Klinik</th>
            <th width="15%">Cara Bayar</th>
            <th width="15%">Status Bayar</th>
            <th width="6%">Proses</th>                  
          </tr>
        </tfoot>           
        </table>                                               
        <p>&nbsp;</p>
    </div>
  </div>
</section>
<?= $this->endSection() ?>