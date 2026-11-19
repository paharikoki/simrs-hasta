<?php

use App\Helpers\BpjsHelper;
$this->bpjshelper = new BpjsHelper();
$this->request = \Config\Services::request();
?>
<form id="formCariRujukan">
  <div class="row">
      <div class="col-sm-4">
          <?php echo text_('txtno_cari_kontrol',@$this->request->getGet('no'),'50','','[Masukkan No Surat Kontrol]') ?>
      </div>
      <div class="col-sm-3">
          <button class="btn btn-primary btn-sm" id="btn-cari-kontrol"><i class="fa fa-search"></i> Cari</button>
      </div>
  </div>
  <div class="row">
      <div class="col-md-6">
          <div class="card card-lightblue">
              <div class="card-header bg-lightblue">
                  <h3 class="card-title"><i class="fa fa-user"></i> Peserta</h3>
              </div>
              <div class="card-body input-rajal input-igd input-inap">
                  <div class="row">
                      <label class="col-sm-2 col-form-label font-weight-normal">No. Pseserta</label>
                      <div class="col-sm-5">
                          <?php echo text_readonly('txtno_peserta','','100','','[No Peserta]'); ?>
                      </div>
                      <div class="col-sm-5 prb" style="text-align: right; display: none;">
                        <span class="p-2 bg-red">Potensi PRB</span>
                    </div>
                    <?= hidden_('txtprb', '') ?>
                  </div>
                  <div class="row">
                      <label class="col-sm-2 col-form-label font-weight-normal">NIK</label>
                      <div class="col-sm-5">
                          <?php echo text_readonly('txtnik','','100','','[NIK]'); ?>
                      </div>
                      <label class="col-sm-1 col-form-label font-weight-normal">No. MR</label>
                      <div class="col-sm-4">
                          <?php echo text_('txtmr','','t0','','[Nomor MR]') ?>
                      </div>
                  </div>
                  <div class="row">
                      <label class="col-sm-2 col-form-label font-weight-normal">Nama</label>
                      <div class="col-sm-10">
                          <?php echo text_readonly('txtnama_peserta','','100','','[Nama]'); ?>
                      </div>
                  </div>
                  <div class="row">
                      <label class="col-sm-2 col-form-label font-weight-normal">Tgl. Lahir</label>
                      <div class="col-sm-3">
                          <?php echo text_readonly('txttgl_lahir','','20','','[Tgl Lahir]'); ?>
                      </div>
                      <label class="col-sm-2 col-form-label font-weight-normal">Jenis Kelamin</label>
                      <div class="col-sm-3">
                          <?php echo text_readonly('txtjenis_kelamin','','100','','[Jenis Kelamin]'); ?>
                      </div>
                  </div>
                  <div class="row">
                      <label class="col-sm-2 col-form-label font-weight-normal">Tgl. Aktif</label>
                      <div class="col-sm-3">
                          <?php echo text_readonly('txttgl_aktif','','20','','[Tgl Aktif]'); ?>
                      </div>
                      <label class="col-sm-2 col-form-label font-weight-normal">Sampai</label>
                      <div class="col-sm-3">
                          <?php echo text_readonly('txttgl_sampai','','20','','[Tgl Sampai]'); ?>
                      </div>
                  </div>
                  <div class="row">
                      <label class="col-sm-2 col-form-label font-weight-normal">Status</label>
                      <div class="col-sm-8">
                          <?php echo hidden_('txtkode_status','','100') ?>
                          <?php echo text_readonly('txtstatus','','100','','[Status]'); ?>
                      </div>
                  </div>
                  <div class="row">
                      <label class="col-sm-2 col-form-label font-weight-normal">Hak Kelas</label>
                      <div class="col-sm-3">
                          <?php echo hidden_('txtkode_hak_kls','','100') ?>
                          <?php echo text_readonly('txthak_kls','','100','','[Hak Kelas]'); ?>
                      </div>
                      <label class="col-sm-2 col-form-label font-weight-normal">No. Telp</label>
                      <div class="col-sm-5">
                          <?php echo text_('txttelp','','20','','[Nomor Telp]'); ?>
                      </div>
                  </div>
                  <div class="row">
                      <label class="col-sm-2 col-form-label font-weight-normal">Jenis Peserta</label>
                      <div class="col-sm-8">
                          <?php echo hidden_('txtkode_jenis_peserta','','100') ?>
                          <?php echo text_readonly('txtnama_jenis_peserta','','100','','[Jenis Peserta]'); ?>
                      </div>
                  </div>
              </div>
          </div>
      </div>
      <div class="col-md-6">
        <div class="card card-lightblue">
            <div class="card-header bg-lightblue">
                <h3 class="card-title"><i class="fa fa-book-medical"></i> Rujukan</h3>
            </div>
            <div class="card-body">
                <div class="row ">
                    <label class="col-sm-2 col-form-label font-weight-normal">Asal Rujukan</label>
                    <div class="col-sm-5">
                        <?php echo select_keyval('selasal_rujukan','1', $this->bpjshelper->asal_rujukan(),'','Asal Rujukan'); ?>
                    </div>
                </div>
                <div class="row">
                    <label class="col-sm-2 col-form-label font-weight-normal">Tgl. Rujukan</label>
                    <div class="col-sm-3">
                        <?php echo text_date('txttgl_rujukan',date('Y-m-d'),'20','','[yyyy-mm-dd]'); ?>
                    </div>
                </div>
                <div class="row">
                    <label class="col-sm-2 col-form-label font-weight-normal">No. Rujukan</label>
                    <div class="col-sm-5">
                        <?php echo text_('txtno_rujukan','','20','','[No Rujukan]'); ?>
                    </div>
                </div>
                <div class="row">
                    <label class="col-sm-2 col-form-label font-weight-normal">PPK Rujukan</label>
                    <div class="col-sm-3">
                        <?php echo text_readonly('txtkode_ppk_rujukan','','20','','[Kode PPK Rujukan]'); ?>
                    </div>
                    <div class="col-sm-7">
                        <?php echo text_readonly('txtnama_ppk_rujukan','','100','','[Nama PPK Rujukan]'); ?>
                    </div>
                </div>
                <div class="row input-rajal input-igd">
                      <label class="col-sm-2 col-form-label font-weight-normal">Poli Tujuan</label>
                      <div class="col-sm-3">
                          <?php echo text_readonly('txtkode_poli','','100','required','[Kode Poli]'); ?>
                      </div>
                      <div class="col-sm-7">
                          <?php echo text_readonly('txtnama_poli','','100','required','[Nama Poli]'); ?>
                      </div>
                  </div>
                  <div class="row input-rajal input-igd input-inap">
                      <label class="col-sm-2 col-form-label font-weight-normal">Diagnosa</label>
                      <div class="col-sm-3">
                          <?php echo text_readonly('txtkode_diagnosa','','100','required','[Kode Diagnosa]'); ?>
                      </div>
                      <div class="col-sm-7">
                          <?php echo text_readonly('txtnama_diagnosa','','100','required','[Nama Diagnosa]'); ?>
                      </div>
                  </div>
                    <div class="form-group row input-rajal input-igd input-inap">
                      <label class="col-sm-2 col-form-label font-weight-normal">Catatan</label>
                      <div class="col-sm-10">
                          <?php echo textarea_('txtcatatan','','100','required'); ?>
                      </div>
                  </div>
            </div>
        </div>
        <div class="card card-outline card-secondary">
            <div class="card-body">
                <div class="row">
                    <div class="col-sm-5 col-form-label font-weight-bold">
                        KONTROL / SPRI
                    </div>
                </div>
                <div class="row">
                    <label class="col-sm-2 col-form-label font-weight-normal">Jenis Kontrol</label>
                    <div class="col-sm-4">
                        <?php echo select_keyval('seljenis_kontrol','1', $this->bpjshelper->pelayanan(),'','Asal Rujukan'); ?>
                    </div>
                </div>
                <div class="row">
                    <label class="col-sm-2 col-form-label font-weight-normal">Tanggal</label>
                    <div class="col-sm-4">
                        <?php echo text_date('txttgl_kontrol','','20','','[yyyy-mm-dd]'); ?>
                    </div>
                </div>
                <div class="row">
                    <label class="col-sm-2 col-form-label font-weight-normal">Nomor</label>
                    <div class="col-sm-5">
                        <?php echo text_('txtno_kontrol','','20','','[Nomor]'); ?>
                    </div>
                </div>
                <div class="row">
                    <label class="col-sm-2 col-form-label font-weight-normal">DPJP</label>
                    <div class="col-sm-3">
                        <?php echo $this->bpjshelper->text_readonly('txtkode_dpjp_kontrol','','20','','[Kode DPJP]'); ?>
                    </div>
                    <div class="col-sm-7">
                        <?php echo $this->bpjshelper->text_readonly('txtnama_dpjp_kontrol','','100','','[Nama DPJP]', 'fa fa-search'); ?>
                    </div>
                </div>
            </div>
        </div>
      </div>
  </div>
  <?=btn_custom_small('btn_bpjs','Input','btn-primary','<i class="fas fa-save"></i>')?>
</form>
<script type="text/javascript">
    $(document).ready(function() {
        $('#btn-cari-kontrol').on('click', function(e) {
            e.preventDefault();
            const $btn = $(this);
            const textAwal = $btn.text();
            $btn
            .prop('disabled', true)
            .text('Loading...');
            const no = $('#txtno_cari_kontrol').val();
            const url = "<?= base_url('bpjsvclaim/get_kontrolByKontrol') ?>";

            let request = $.ajax({
                url: url,
                type: "POST",
                data: { no },
                dataType: "json"
            });
            request.done(function(result) {
                toastr.success(result.message)
                setData(result.data);
            });
            request.fail(function(xhr) {
                let msg = xhr.responseJSON?.error;
                toastr.error(msg);
            });
            request.always(function () {
              $btn
              .prop('disabled', false)
              .text(textAwal);
            });
        });

    $('#btn_bpjs').on('click', function(e) {
        e.preventDefault();
         $('select#selpenjamin').val('2').trigger('change');
        $('input#txtno_peserta').val($("input[name='txtno_peserta']").val());
        $('input#txtnik').val($("input[name='txtnik']").val());
        $('input#txtnama').val($("input[name='txtnama_peserta']").val());
        var tgl = $("input[name='txttgl_lahir']").val(); // 1950-07-06

        if (tgl) {
          var hasil = tgl.split('-').reverse().join('-');
          $('input#txttgl_lahir').val(hasil).trigger('change');
        }

        var jenis_kelamin = $("input[name='txtjenis_kelamin']").val().trim();
        if (jenis_kelamin === 'Laki-laki') {
            
            $('input[name="selgender"][value="L"]')
                  .prop('checked', true)
                  .trigger('change');
        } else if (jenis_kelamin === 'Perempuan') {
          
              $('input[name="selgender"][value="P"]')
                  .prop('checked', true)
                  .trigger('change');
        }
    
        $('input#txtprb').val($("input[name='txtprb']").val());
        $('input#txttelp').val($("input[name='txttelp']").val());
        $('input#txtkelompok_peserta').val($("input[name='txtnama_jenis_peserta']").val());
        $('input#txtcatatan').val($("textarea[name='txtcatatan']").val());
        $('input#txtno_hp').val($("input[name='txttelp']").val());
        
       

          var tgl_rujukan = $("input[name='txttgl_rujukan']").val(); 

          if (tgl_rujukan) {
            var hasil = tgl_rujukan.split('-').reverse().join('-');
            $('input#txttgl_rujukan').val(hasil);
          }

          var tgl_kontrol = $("input[name='txttgl_kontrol']").val(); 

          if (tgl_kontrol) {
            var hasil = tgl_kontrol.split('-').reverse().join('-');
            $('input#txttgl_kontrol').val(hasil);
          }

          
          // $('input#txttgl_rujukan').val($("input[name='txttgl_rujukan']").val());
          $('input#txtno_rujukan').val($("input[name='txtno_rujukan']").val());
          $('input#txtkode_ppk').val($("input[name='txtkode_ppk_rujukan']").val());
          $('input#txtnama_ppk_perujuk').val($("input[name='txtnama_ppk_rujukan']").val());
          // $("input[name='txtkode_poli']").val();
          // $("input[name='txtnama_poli']").val();
           $('input#txtno_kontrol').val($("input[name='txtno_kontrol']").val());
          $('input#txttelp').val($("input[name='txtkode_diagnosa']").val());
          var kode_diagnosa = $("input[name='txtkode_diagnosa']").val()+' - '+$("input[name='txtnama_diagnosa']").val();
          $('input#txtdiag_awal').val(kode_diagnosa);

      

      $('#myModal').modal('hide');
      $('input#txtno_peserta').focus();
    });

    });
    function setData(response) {
        if(response.peserta.informasi.prolanisPRB != null) {
            $('.prb').show();
            $("input[name='txtprb']").val(1);
        } else {
            $('.prb').hide();
            $("input[name='txtprb']").val(0);
        }
        // Peserta
        $("input[name='txtno_peserta']").val(response.peserta.noKartu);
        $("input[name='txtnik']").val(response.peserta.nik);
        $("input[name='txtmr']").val(response.peserta.mr.noMR);
        $("input[name='txtnama_peserta']").val(response.peserta.nama);
        $("input[name='txttgl_lahir']").val(response.peserta.tglLahir);
        const jenisKelamin = response.peserta.sex == 'P' ? 'Perempuan' : 'Laki-laki';
        $("input[name='txtjenis_kelamin']").val(jenisKelamin);
        $("input[name='txttgl_aktif']").val(response.peserta.tglTMT);
        $("input[name='txttgl_sampai']").val(response.peserta.tglTAT);
        $("input[name='txtkode_status']").val(response.peserta.statusPeserta.kode);
        $("input[name='txtstatus']").val(response.peserta.statusPeserta.keterangan);
        $("input[name='txtkode_hak_kls']").val(response.peserta.hakKelas.kode);
        $("input[name='txthak_kls']").val(response.peserta.hakKelas.keterangan);
        $("input[name='txttelp']").val(response.peserta.mr.noTelepon);
        $("input[name='txtkode_jenis_peserta']").val(response.peserta.jenisPeserta.kode);
        $("input[name='txtnama_jenis_peserta']").val(response.peserta.jenisPeserta.keterangan);
        // Rujukan
        $("#selasal_rujukan").val(response.sep.provPerujuk.asalRujukan);
        $("input[name='txttgl_rujukan']").val(response.sep.provPerujuk.tglRujukan);
        $("input[name='txtno_rujukan']").val(response.sep.provPerujuk.noRujukan);
        $("input[name='txtkode_ppk_rujukan']").val(response.sep.provPerujuk.kdProviderPerujuk);
        $("input[name='txtnama_ppk_rujukan']").val(response.sep.provPerujuk.nmProviderPerujuk);
        $("input[name='txtkode_poli']").val(response.poliTujuan);
        $("input[name='txtnama_poli']").val(response.namaPoliTujuan);
        const diagnosa = response.sep.diagnosa.split(' - ');
        $("input[name='txtkode_diagnosa']").val(diagnosa[0] ?? '');
        $("input[name='txtnama_diagnosa']").val(diagnosa[1] ?? '');
        // Kontrol
        $("#seljenis_kontrol").val(response.jnsKontrol);
        $("input[name='txttgl_kontrol']").val(response.tglRencanaKontrol);
        $("input[name='txtno_kontrol']").val(response.noSuratKontrol);
        $("input[name='txtkode_dpjp_kontrol']").val(response.kodeDokter);
        $("input[name='txtnama_dpjp_kontrol']").val(response.namaDokter);
    }
</script>