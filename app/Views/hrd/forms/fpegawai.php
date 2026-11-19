<?php
if ($this->request->getGet('mod') === 'edit' && $this->request->getGet('id')) {
  $judul = '<i class="fa fa-edit"></i> Edit';
  $collapse = ''; $card_element =  card_element();
  $idemp = enc_dec(2, $this->request->getGet('id'));
  $add_slash ='/';
} else {
  $judul = '<i class="fa fa-plus"></i> Add'; $card_element =  card_element_1();
  $collapse = 'collapsed-card';
  $idemp = '';
  $add_slash ='';
}
?>

<section id="adddata" class="content">
    <div class="card card-outline <?=$collapse?> card-secondary">
    <div class="card-header">
      <h3 class="card-title font-weight-bold"><a data-card-widget="collapse" style="cursor:pointer;"><?=$judul?></a></h3>
      <?=$card_element?>
    </div>
    <div class="card-body">
   

<div class="card card-info card-tabs">
<div class="card-header p-0 pt-1">
<ul class="nav nav-tabs card-info" id="mytabPegawai" role="tablist">
  <li class="nav-item">
  <a class="nav-link" id="personal-tab" data-toggle="tab" href="#personal" role="tab">Personal</a>
  </li>
  <?php if ($this->request->getGet('mod') == 'edit' && $this->request->getGet('id') != '') { ?>
  <li class="nav-item">
  <a class="nav-link" id="kontrak-tab" data-toggle="tab" href="#kontrak" role="tab">Kontrak Pegawai</a>
  </li>
  <li class="nav-item">
  <a class="nav-link" id="jabatan-tab" data-toggle="tab" href="#jabatan" role="tab">Jabatan</a>
  </li>
  <li class="nav-item">
  <a class="nav-link" id="profesi-tab" data-toggle="tab" href="#profesi" role="tab">Izin Profesi</a>
  </li>

  <li class="nav-item">
  <a class="nav-link" id="pendidikan-tab" data-toggle="tab" href="#pendidikan" role="tab">Riwayat Pendidikan</a>
  </li>
  <li class="nav-item">
  <a class="nav-link" id="pekerjaan-tab" data-toggle="tab" href="#pekerjaan" role="tab">Riwayat Pekerjaan</a>
  </li>
  <li class="nav-item">
  <a class="nav-link" id="diklat-tab" data-toggle="tab" href="#diklat" role="tab">Diklat / Seminar</a>
  </li>
  <?php } ?>
</ul>
</div>
<div class="card-body">
<div class="tab-content mt-3" id="mytabPegawaiContent">
<div class="tab-pane fade" id="personal" role="tabpanel" aria-labelledby="personal">
Loading...
</div>
<?php if ($this->request->getGet('mod') == 'edit' && $this->request->getGet('id') != '') { ?>
<div class="tab-pane fade" id="kontrak" role="tabpanel" aria-labelledby="kontrak">
Loading...

</div>

<div class="tab-pane fade" id="jabatan" role="tabpanel" aria-labelledby="jabatan">
Loading...

</div>

<div class="tab-pane fade" id="profesi" role="tabpanel" aria-labelledby="profesi">
Loading...

</div>

<div class="tab-pane fade" id="pendidikan" role="tabpanel" aria-labelledby="pendidikan">
Loading...

</div>

<div class="tab-pane fade" id="pekerjaan" role="tabpanel" aria-labelledby="pekerjaan">
Loading...
</div>
<div class="tab-pane fade" id="diklat" role="tabpanel" aria-labelledby="diklat">
Loading...
</div>
<?php } ?>

</div>
</div>         
       
          
    </div>
  </div>
</section>

<script>
   function loadTabContent(tabId, url) {
            $.ajax({
                url: url,
                method: 'GET',
                success: function (data) {
                    $(tabId).html(data);
                    if ($(tabId).find('table').length) {
                     var oTable =  $(tabId).find('table').dataTable({
                            select: {
                                style: 'single'  
                            },
                            "order": [[ 0, "asc" ]]
                        });
                    }
                },
                error: function () {
                    $(tabId).html("Gagal mengambil data");
                }
            });
    }
$(document).ready( function () {
  // var defaultTab = '#personal';

var url = window.location.href;
var urlObject = new URL(url);
var params = new URLSearchParams(urlObject.search);

var mod = params.get('mod'); // 'edit'
var id = params.get('id');   //  'hQ=='

// console.log('mod:', mod);
// console.log('id:', id);
  $('ul#mytabPegawai li a[data-toggle="tab"]').on('shown.bs.tab', function () {
         
        var target = $(this).attr("href");
        console.log(target);
        if ($(target).html().includes("Loading...")) { 
            if (target === "#personal") {
                loadTabContent(target, "<?=base_url()?>hrdkepegawaian/personal<?=$add_slash?><?=@$idemp?>");
            } else if (target === "#kontrak") {
                loadTabContent(target, "<?=base_url()?>hrdkepegawaian/kontrak_pegawai<?=$add_slash?><?=@$idemp?>");
            } else if (target === "#jabatan") {
                loadTabContent(target, "<?=base_url()?>hrdkepegawaian/riwayat_jabatan<?=$add_slash?><?=@$idemp?>");
            } else if (target === "#profesi") {
                loadTabContent(target, "<?=base_url()?>hrdkepegawaian/izin_profesi<?=$add_slash?><?=$idemp?>");
            } else if (target === "#pendidikan") {
                loadTabContent(target, "<?=base_url()?>hrdkepegawaian/riwayat_pendidikan<?=$add_slash?><?=$idemp?>");
            } else if (target === "#pekerjaan") {
              loadTabContent(target, "<?=base_url()?>hrdkepegawaian/riwayat_pekerjaan<?=$add_slash?><?=$idemp?>");
            }  else if (target === "#diklat") {
              loadTabContent(target, "<?=base_url()?>hrdkepegawaian/diklat<?=$add_slash?><?=$idemp?>");
            }  
        }

        localStorage.setItem('activeTab', target);
  });

            var activeTab = localStorage.getItem('activeTab');
            if ( params.get('mod')=='edit' && params.get('id')!='' && activeTab && activeTab !== '') {
               
                $('a[href="' + activeTab + '"]').tab('show');
            } else {
                loadTabContent('#personal', '<?=base_url()?>hrdkepegawaian/personal<?=$add_slash?><?=@$idemp?>');
                $('#personal-tab').tab('show');
            }
            // localStorage.setItem('activeTab', defaultTab);
            // console.log(activeTab);

});    
     
</script>