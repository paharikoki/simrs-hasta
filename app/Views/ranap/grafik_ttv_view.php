<?php
use App\Models\Mapp;
use App\Models\Mrajal;
use App\Models\Mranap;
use App\Libraries\Lsimrs;
use App\Libraries\Lapp;
$this->request = \Config\Services::request();
$this->mapp = new Mapp();
$this->mrajal = new Mrajal();
$this->mranap = new Mranap();
$this->simrs = new Lsimrs();
$this->lapp = new Lapp();
$this->db = db_connect();
?>
<?= $this->extend('tpl/main') ?>
<?= $this->section('content') ?>
<?php include(APPPATH.'Views/ranap/inc.pasien_bar.php'); ?>
<section class="content">
  <div class="card card-outline card-info">
    <div class="card-header">
      <h3 class="card-title">E-MEDICAL RECORD RAWAT INAP</h3>
      <?=card_element()?>
    </div>
    <div class="card-body">
    <?php echo $this->lapp->menu_emr($menuid,$current); ?> 
    <h5 class="pt-3 border-bottom">Grafik Suhu,Laju Jantung,Pernafasan,Tensi</h5>
<?php
//echo $ida;
$data_tgl = array();
$data_suhu = $data_tensi = $data_lajujantung = $data_pernafasan =  array();

$qg = $this->db->query("select * from t_pemeriksaan_ttv where IDXDAFTAR='".$idxdaftar."' and STATUSID='1'");

foreach ($qg->getResultArray() as $rowg) {
//while($rowg = $this->db->unbuffered_row('array')) {
$data_tgl[] = date('Y-m-d H:i',strtotime($rowg['TANGGAL']));
$data_suhu[] = $rowg['TEMPERATUR'];
$data_tensi[] = $rowg['BLOOD_PRESSURE'];
$data_lajujantung[] = $rowg['HEART_RATE'];
$data_pernafasan[] = $rowg['RESP_RATE'];
//echo $rowg['TEMPERATUR'];
}

?>

<div id="container_suhu" style="min-width: 310px; height: 400px; margin: 0 auto"></div>
<div id="container_lajujantung" style="min-width: 310px; height: 400px; margin: 0 auto"></div>
<div id="container_pernafasan" style="min-width: 310px; height: 400px; margin: 0 auto"></div>

<div id="container_tensi" style="min-width: 310px; height: 400px; margin: 0 auto"></div>
            
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">
<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script> 
<script type="text/javascript" src="<?=PLUGIN_URL?>moment/moment-timezone-with-data.min.js"></script>
<script src="<?=PLUGIN_URL?>highchart/highcharts.js"></script>
<script src="<?=PLUGIN_URL?>highchart/exporting.js"></script>
<script>
    function toTimeZone(time, zone) {
    var format = 'HH:mm:ss';
    return moment(time, format).tz(zone).format(format);
}

$(document).ready( function () {
   <?=$add_js?>
   $.ajaxSetup({
  async: true,
	cache: true 
 });
	
  $('a.dropdown-toggle').each(function() {
    if (!$(this).siblings('.dropdown-menu').length) {
      $(this).removeClass('dropdown-toggle');
      $(this).removeAttr('data-toggle');
    }
  });

  $('#container_suhu').highcharts({
        chart: {
            type: 'area'
        },
        title: {
            text: 'Grafik Suhu'
        },
     
        xAxis: {
			categories: [<?php echo "'" . implode("','", array_values((array) $data_tgl)) . "'"; ?>],
            tickmarkPlacement: 'on',
            title: {
                /*enabled: false*/
				text : 'Periode'
            },labels: {
                formatter: function () {
                    return this.value;
                }
            }
        },
        yAxis: {
            title: {
                text: 'Suhu (C)'
            },
            labels: {
                formatter: function () {
                    return this.value;
                }
            }
        },
        tooltip: {
           
			 formatter: function() {
				
				
        return  this.x+'<br>Suhu : <b>' + this.y + ' C</b>';
    }
           
        },
        plotOptions: {
            area: {
                stacking: 'normal',
                lineColor: '#666666',
                lineWidth: 1,
                marker: {
                    lineWidth: 1,
                    lineColor: '#666666'
                }
            }
        },
        series: [{
			 showInLegend: false,  
            data: [<?php echo implode(',',@$data_suhu) ?>],
			color: '#f7a35c'
        }]
    });
	
 $('#container_lajujantung').highcharts({
        chart: {
            type: 'area'
        },
        title: {
            text: 'Grafik Laju Jantung (/menit)'
        },
     
        xAxis: {
			categories: [<?php echo "'" . implode("','", array_values((array) $data_tgl)) . "'"; ?>],
            tickmarkPlacement: 'on',
            title: {
                /*enabled: false*/
				text : 'Periode'
            },labels: {
                formatter: function () {
                    return this.value;
                }
            }
        },
        yAxis: {
            title: {
                text: 'Laju Jantung (/menit)'
            },
            labels: {
                formatter: function () {
                    return this.value;
                }
            }
        },
        tooltip: {
           
			 formatter: function() {
				
				
        return  this.x+'<br>Laju Jantung : <b>' + this.y + '</b>';
    }
           
        },
        plotOptions: {
            area: {
                stacking: 'normal',
                lineColor: '#666666',
                lineWidth: 1,
                marker: {
                    lineWidth: 1,
                    lineColor: '#666666'
                }
            }
        },
        series: [{
			 showInLegend: false,  
            data: [<?php echo implode(',',@$data_lajujantung) ?>],
			color: '#90ed7d'
        }]
    });
	
 $('#container_pernafasan').highcharts({
        chart: {
            type: 'area'
        },
        title: {
            text: 'Grafik Laju Pernafasan'
        },
     
        xAxis: {
			categories:  [<?php echo "'" . implode("','", array_values((array) $data_tgl)) . "'"; ?>],
            tickmarkPlacement: 'on',
            title: {
                /*enabled: false*/
				text : 'Periode'
            },labels: {
                formatter: function () {
                    return this.value;
                }
            }
        },
        yAxis: {
            title: {
                text: 'Laju Pernafasan (/menit)'
            },
            labels: {
                formatter: function () {
                    return this.value;
                }
            }
        },
        tooltip: {
           
			 formatter: function() {
				
				
        return  this.x+'<br>Laju Pernafasan : <b>' + this.y + '</b>';
    }
           
        },
        plotOptions: {
            area: {
                stacking: 'normal',
                lineColor: '#666666',
                lineWidth: 1,
                marker: {
                    lineWidth: 1,
                    lineColor: '#666666'
                }
            }
        },
        series: [{
			 showInLegend: false,  
            data: [<?php echo implode(',',@$data_pernafasan) ?>],
			color: '#7cb5ec'
        }]
    });
	
 $('#container_tensi').highcharts({
        chart: {
            type: 'area'
        },
        title: {
            text: 'Grafik Tensi'
        },
     
        xAxis: {
			categories: [<?php echo "'" . implode("','", array_values((array) $data_tgl)) . "'"; ?>],
            tickmarkPlacement: 'on',
            title: {
                /*enabled: false*/
				text : 'Periode'
            },labels: {
                formatter: function () {
                    return this.value;
                }
            }
        },
        yAxis: {
            title: {
                text: 'Tensi (mmHg)'
            },
            labels: {
                formatter: function () {
                    return this.value;
                }
            }
        },
        tooltip: {
           
			 formatter: function() {
				
				
        return  this.x+'<br>Tensi : <b>' + this.y + '</b>';
    }
           
        },
        plotOptions: {
            area: {
                stacking: 'normal',
                lineColor: '#666666',
                lineWidth: 1,
                marker: {
                    lineWidth: 1,
                    lineColor: '#666666'
                }
            }
        },
        series: [{
			 showInLegend: false,  
            data: [<?php echo implode(',',@$data_tensi) ?>],
			color: '#f56954'
        }]
    });
	

   <?php
$message=session()->get('message');
if ($message!='') { ?>
  toastr.options.positionClass = 'toast-bottom-full-width'; 
  toastr.success('<?=$message?>');
<?php }
?> 
}); /* e: doc ready */
</script>
<?= $this->endSection() ?>