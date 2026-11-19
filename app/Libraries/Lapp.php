<?php
/* Library for web app by irfani@gmail.com */
namespace App\Libraries;
use App\Models\Mapp;
use App\Libraries\Tree;

class Lapp
{
    protected $db;
  
    public function __construct(){
       $this->db = db_connect();
	   $this->mapp = new Mapp();
	} 

	public function menu_navigation($active=0){
		$output=$addclass=$addclass1 = '';
		$output.='<ul class="nav nav-pills nav-child-indent nav-compact nav-legacy nav-sidebar flex-column text-sm" data-widget="treeview" role="menu" data-accordion="false">';
		$addclass=($active==0)?'active':'';	
		$output.='';		
		if (session()->get('logged_in')==TRUE) {
        	$listmainmenu=$this->mapp->menu_by_group();      	
			foreach($listmainmenu->getResultArray() as $row){
				$name = $row['NAME'];
				$qcekparent = $this->mapp->sMenu($row['MENUID']);
		
				if ($row['LINKPAGE']=='') {
	 				if  ($qcekparent->getResult())  {
	    				$qlink =  '#';
							$addclass = ($active==$row['MENUID'])?'menu-is-opening menu-open ':'';
							$addclass1 = ($active==$row['MENUID'])?'active ':'';
	  			} else {
	    				$qlink = base_url().cleanteks($row['NAME']);
	    				$addclass = ($active==$row['MENUID'])?'menu-is-opening menu-open ':'';
							$addclass1 = ($active==$row['MENUID'])?'active ':'';
					}	  
				} else { 
					$qlink=replace_base_url($row['LINKPAGE']);
					$addclass = ($active==$row['MENUID'])?'menu-is-opening menu-open ':'';
					$addclass1 = ($active==$row['MENUID'])?'active ':'';	
				}
	        $output.='<li class="nav-item '.$addclass.' ">
			<a class="nav-link '.$addclass1.'" href="'.$qlink.'" ><i class="nav-icon fa '.$row['ICON'].'"></i>
			<p>'.$name.'</p> <i class="right fas fa-angle-left"></i></a> '; 
			
			$listpanelmenu=$this->mapp->menu_by_group_panel($row['MENUID']);
			$menu_have_child = ($listpanelmenu->getResult())?'':'';
			if($listpanelmenu->getResult()){

				$output.=$menu_have_child.'<ul class="nav nav-treeview">';

				  foreach($listpanelmenu->getResult('array') as $row1){
					$name_sub = $row1['NAME'];
					$qlink_sub =($row1['LINKPAGE']=='')?base_url(cleanteks($row1['ParentName'])).'/'.cleanteks($row1['NAME']):replace_base_url($row1['LINKPAGE']); 
	           		
					//s: sub submenu
					$listpanelmenu1=$this->mapp->menu_by_group_panel($row1['MENUID']);
					
					$menu_have_child = ($listpanelmenu1->getResult())?'<li class="nav-item menu-is-opening menu-open">
					<a class="nav-link" href="'.$qlink_sub.'"> <i class="far fa-circle nav-icon"></i> <p>'.$name_sub.' <i class="right fas fa-angle-left"></i></p> 
                      </a>':'<li class="nav-item"> <a class="nav-link" href="'.$qlink_sub.'"  target="'.$row1['TARGET'].'"><i class="far fa-circle nav-icon"></i> '.$name_sub.'</a>';
                     $output.=$menu_have_child; 
					if($listpanelmenu1->getResult()){
				        $output.='<ul class="nav nav-treeview">';
						foreach($listpanelmenu1->getResult('array') as $row2){
							$name_sub1 = $row2['NAME'];
							$addclass = ($row2['MENUID']==$row1['MENUID'])?'menu-is-opening menu-open':'';
							$qlink_sub1 =($row2['LINKPAGE']=='')?$qlink_sub.'/'.cleanteks($row2['NAME']):replace_base_url($row2['LINKPAGE']); 
							$output.='<li class="nav-item ml-3"><a class="nav-link '.$addclass.'" href="'.$qlink_sub1.'" target="'.$row2['TARGET'].'"> <i class="far fa-dot-circle nav-icon"></i> '.$name_sub1.'
					  				</a>
									</li>';
					     }	
						$output.='</ul>'; 
						
					}
					 //e: sub sub menu 	
					$output.='</li>';
	              
				}
				$output.='</ul>';
			}
			$output.='</li>';
		}
	
		}
		$output.='</ul>';
		return $output;
	}
	
	public function SubMenu($parentmenu='',$parentid,$id='') {
	    $output ='';
	    $q = $this->sMenu($parentid);
	    if ($q->num_rows() > 0 ) {
		  $output .='<ul>';
		foreach ($q->getResultArray() as $row) {
		 if ($row['LINKPAGE']=='') {	
		 $qlink = base_url().$parentmenu.'/'.cleanteks($row['NAME']);	
		 } else {
			 $qlink =replace_base_url($row['LINKPAGE']); 
		 }
		 if ($row['ID']==$id) { $color ='class="pilih"'; } else { $color=''; }
	     $output .='<li><a href="'.$qlink.'"'.$color.' target="'.$row['TARGET'].'">'.strtoupper($row['NAME']).'</a> </li>';
		}
		$output .='</ul>';
	    } else {
		$output .= $this->submenunavigation();
	    }
	    return $output;	
	}
	
	public function submenunavigation(){
		$output ='';
		$output .='<ul><li class="font14 pl_10 c_red fbold mr_5" style="padding-top:7px;">New Features : </li>
		 <li><a href="'.base_url().'" target="_blank">'.APPNAME.'</a></li>
		 <li class="fbold"><a href="'.base_url().'" style="color:#ff3c00">Dashboard</a></li>
		
		 </ul>';
		return $output;
	  }

	  public function breadcrumb($sectionid) {
		$output ='';
		
		$output.=' <ol class="breadcrumb float-sm-right">';
		$qnode = $this->mapp->qNode($sectionid);
		if (count($qnode->getResult()) > 0 )
		{
		  $rnode = $qnode->getResult('array');
		  $node_link ='';
		  $menu = ''; $secid='0';
		  if ($rnode[0]['up2_name']=='' && $rnode[0]['up1_name']!='') {
			 	$menu = cleanteks($rnode[0]['up1_name']); 
				 if ( trim($rnode[0]['LINKPAGE'])!='') {
				  	$submenu = replace_base_url($rnode[0]['LINKPAGE']);
				 } else {
					$submenu = base_url().$menu.'/'.cleanteks($rnode[0]['node_name']);
				 } 
			$node_link  = '<li class="breadcrumb-item"> <a href="'.base_url().''.$menu.'">'.$rnode[0]['up1_name'].'</a> </li> '.'<li class="breadcrumb-item"><a href="'.$submenu.'">'.$rnode[0]['node_name'].'</a></li>';
			$secid = $rnode[0]['up1_id'];
		  }
		  
		  else if ($rnode[0]['up2_name']=='' && $rnode[0]['up1_name']==''){
			    $menu = cleanteks($rnode[0]['node_name']);
			  $node_link  = ' <li class="breadcrumb-item"> <a href="'.base_url().''.$menu.'">'.$rnode[0]['node_name'].'</a></li>';
			
			  $secid = $rnode[0]['node_id'];
		  }
		  else if ($rnode[0]['up2_name']!='' && $rnode[0]['up2_name']!=''){
			$menu = cleanteks($rnode[0]['up2_name']);	
			    if ( trim($rnode[0]['LINKPAGE'])!='') {
					$submenu = $submenu_1 = replace_base_url($rnode[0]['LINKPAGE']);
					 
				} else {
					$submenu = base_url().$menu.'/'.cleanteks($rnode[0]['up2_name']);	
					$submenu_1 = base_url().$menu.'/'.cleanteks($rnode[0]['up1_name']).'/'.cleanteks($rnode[0]['node_name']);
				}
				
			   
			   $node_link  =  ' <li class="breadcrumb-item"> <a href="'.base_url().''.$menu.'">'.$rnode[0]['up2_name'].'</a> </li> 
			   <li class="breadcrumb-item"><a href="'.$submenu.'">'.$rnode[0]['up1_name'].'</a> </li> 
			   <li class="breadcrumb-item"><a href="'.$submenu_1.'">'.$rnode[0]['node_name'].'</a></li>';
			   $secid = $rnode[0]['up2_id'];
		  }
		  
		  $output .= '<li class="breadcrumb-item"> <a href="'.base_url().'"> <i class="fa fa-home"></i> </a> '.$node_link.'</li>';	  
		}
	  $output.='</ol>';		
	  return $output;	
	}

	public function js_dt_set($url,$jml) {
		$output ='';
		$output.='var otable = $("#data").DataTable({ 
		
			dom: \'<"container-fluid"<"row"<"col"l><"col"B><"col"f>>>rt<"container-fluid"<"row"<"col"i><"col"p>>>\',
			"processing": true,
			"serverSide": true,
			"responsive": true,  
			"autoWidth": false,
			orderCellsTop: "true",
			fixedHeader: "true",
			select: "true",
			buttons: [
				{
					extend: \'collection\',
					text: \'Export\',
					className: \'btn-primary btn-xs\',
					buttons: [\'copyHtml5\', \'excelHtml5\', \'csvHtml5\', \'pdfHtml5\']
				},
				{
					text: \'Select all\',
					className: \'btn btn-xs\',
					action: function() {
						otable.rows().select();
					}
				},
				{
					text: \'Select none\',
					className: \'btn btn-xs btn-default\',
					action: function() {
					  otable.rows().deselect();
					}
				},
				{
				  extend: \'colvis\',
				  text : \'ColVis\',
				  className: \'btn btn-xs btn-primary\'
				}
			],
			"ajax": {
				"url": "'.base_url($url).'",
				"type": "POST",
				"dataType": "json"
			},
			"order": [[ 1, "asc" ]],
			"lengthMenu": [[15, 30, 50,-1], [15, 30, 50, "All"]],
			"columnDefs": [
			  { "targets": [0],"searchable": false, "orderable": false, "visible": true },';
			
			  for ($i=1;$i<=$jml;$i++){	
				$output.='{ "targets": ['.$i.'],"searchable": true, "orderable": true, "visible": true },';
			  }
				$i_end = $jml+1;
			    $output.='{ "targets": ['.$i_end.'],"searchable": false, "orderable": false, "visible": true }],});';
				/*$output.='otable.buttons().container()
				.appendTo( \'#data_wrapper .col-sm-6:eq(0)\' );';*/
	$output.='var searchWait = 0;
    var searchWaitInterval;
    $(\'.dataTables_filter input\')
    .unbind() 
    .bind(\'input\', function(e){ 
        var item = $(this);
        searchWait = 0;
        if(!searchWaitInterval) searchWaitInterval = setInterval(function(){
            if(searchWait >= 3){
                clearInterval(searchWaitInterval);
                searchWaitInterval = \'\';
                searchTerm = ($(item).val() || \'\').trim();
                otable.search(searchTerm).draw(); 
                searchWait = 0;
            }
            searchWait++;
        },200);

    });';
		return $output;
	} 

	public function js_dt_del($action) {
		$output='';
		$output.=' $(\'#data tbody\').on(\'click\', \'#btndel\', function () {
		 if(confirm(\'Apakah anda mau menghapus data ini?\')){
			var data = otable.rows($(this).closest(\'tr\')[0]);
			var kode 	= $(this).attr(\'kode\');
			$.post(\''.$action.'\',{kode:kode})
			.done(function(data){
				toastr.success("Berhasil Hapus Data");
				otable.ajax.reload();
			})
			.fail(function(xhr){
				let msg = xhr.responseJSON?.error || "Gagal Hapus Data";
				toastr.error(msg)
			});
		 } 
		});';
		return $output;
	}	

	public function js_dt_batal($action,$callback,$idcss) {
		$output='';
		$output.=' $(\'#data tbody\').on(\'click\', \'#'.$idcss.'\', function () {
		 if(confirm(\'Apakah Mau Membatalkan Transaksi ini?\')){
			var kode 	= $(this).attr(\'kode\');
			$.post(\''.$action.'\',{kode:kode},function(data){
				window.location="'.$callback.'";
			});
		 } 
		});';
		  
		return $output;
		}

	public function js_dt_batal_2($action,$callback,$idcss) {
		$output='';
		$output.=' $(\'#data tbody\').on(\'click\', \'#'.$idcss.'\', function () {
		 if(confirm(\'Apakah Mau Membatalkan Transaksi ini?\')){
			var kode 	= $(this).attr(\'kode\');
			var khash 	= $(this).attr(\'khash\');
			$.post(\''.$action.'\',{kode:kode,khash:khash},function(data){
				/*window.location="'.$callback.'";*/
			});
		 } 
		});';
		  
		return $output;
		}

	public function js_dt_batal_3($action,$callback,$idcss) {
		$output='';
		$output.=' $(\'#listdata tbody\').on(\'click\', \'#'.$idcss.'\', function () {
		 if(confirm(\'Apakah Mau Membatalkan Transaksi ini?\')){
			var kode 	= $(this).attr(\'kode\');
			var khash 	= $(this).attr(\'khash\');
			$.post(\''.$action.'\',{kode:kode,khash:khash},function(data){
				window.location="'.$callback.'";
			});
		 } 
		});';
		  
		return $output;
}


	public function js_post_validasi($action) {
		$output='';
		$output.='$(\'#myform1\').validate({';
			   $output.=' onkeyup:false,';
			$output.='submitHandler: function(form) { 
			var $this = $(\'button#save\');
			$this.button(\'loading\');
		   $.ajax({
				url: \''.$action.'\',
				type: \'POST\',
				data: $(\'form\').serialize(),
				success:function(response) {
				var res = response;
				
				/*$(\'#hasilsimpan\').html(res).fadeIn();
				$(\'#hasilsimpan\').html(res).fadeOut(4000);*/
				toastr.success(\'Simpan Data Sukses\');
				 $this.button(\'reset\');
				 if ($(\'#txtID\').val()==\'\' ) {
					$(\'input[type="text"],textarea\').val(\'\');
				 }
				
				 otable.ajax.reload();
		  },
				error: function(xhr) { //alert(\'Gagal Simpan Data\'); 
					let msg = xhr.responseJSON?.error || "Gagal Simpan Data";
					toastr.error(msg);
				},
				
		   })
		   return false;
		   },'; 
		   $output.='
		   errorElement: \'span\',
		   errorPlacement: function (error, element) {
			 error.addClass(\'invalid-feedback\');
			 element.closest(\'.form-group\').append(error);
			 
		   },
		   highlight: function (element, errorClass, validClass) {
			 $(element).addClass(\'is-invalid\');
			
		   },
		   unhighlight: function (element, errorClass, validClass) {
			 $(element).removeClass(\'is-invalid\');
			
		   }';
		  $output.='});';
		  return $output;
		}	   

	
	public function menu_emr($menuid,$current) {
		$output = ''; $text = ''; $btnclass =''; $path='';
		$output.='<div id="menu_emr_nav">';
		if ($menuid==351) {
			$path = 'igd/'; $btnclass='info'; 
		} else if ($menuid==79) {
			$path = 'rawatjalan/'; $btnclass='info'; 
		} else if ($menuid==80) {
			$path = 'rawatinap/'; $btnclass='primary';
		} else if ($menuid==5 || $menuid==310 || $menuid==311) {
			$path = 'kamarbersalin/'; $btnclass='success';
		} else if ($menuid==601 || $menuid==602) {
			$path = 'kamaroperasi/'; $btnclass='danger';
		} else if ($menuid==354 || $menuid==653) {
			$path = 'gizi/'; $btnclass='dark';
		} else if ($menuid==375) {
			$path = 'hemodialisa/'; $btnclass='secondary'; 
		}  else if ($menuid==420) {
			$path = 'perinatologi/'; $btnclass='warning'; 
		} else if ($menuid==654 || $menuid==655) {
			$path = 'farmasiklinis/'; $btnclass='success'; 
		}


		$q = $this->mapp->smenu_nomain($menuid);
		foreach ($q->getResultArray() as $rmenu) {
			$output .='<div class="btn-group">';
			if ($rmenu['LINKPAGE']=='') {
				$qlink = base_url().$path.cleanteks($rmenu['NAME']);
			} else {
				$qlink=replace_base_url($rmenu['LINKPAGE']);
			}
		    $active = ($current==$rmenu['MENUID'])?'active':'';
				$name = $rmenu['NAME'];
				$first = mb_substr($name, 0, 1);   // huruf pertama
				$rest  = mb_substr($name, 1);      // selain huruf pertama
			$output .= '<a  data-toggle="dropdown" class="btn btn-outline-'.$btnclass.' dropdown-toggle '.$active.'" data-display="static" href="'.$qlink.'" id="menu'.$rmenu['MENUID'].'">
					<span class="text-bold text-md">'.$first.'</span>'.$rest.'</a> &nbsp';
			$qsub = $this->mapp->smenu_nomain($rmenu['MENUID']);
			if (count($qsub->getResult()) > 0 ) {
			   
				$output .= '<div class="dropdown-menu" aria-labelledby="menu'.$rmenu['MENUID'].'">';
				foreach ($qsub->getResultArray() as $rsub) {
					if ($rsub['LINKPAGE']=='') {
						$qlink = base_url().$path.cleanteks($rsub['NAME']);
					} else {
						$qlink=replace_base_url($rsub['LINKPAGE']);
					}
					$target = (trim($rsub['TARGET'])!='')?' target="'.$rsub['TARGET'].'"':'';
					$output .=  '<a id="menu'.$rsub['MENUID'].'" class="dropdown-item"   href="'.$qlink.'" '.$target.'>'.$rsub['NAME'].'</a>';
				}
				// Surat ini khusus untuk EMR Rawat Inap. Data menu lama tetap dikelola dari database.
				if ($menuid == 80 && $rmenu['MENUID'] == 508) {
					$output .= '<a id="menu_surat_keterangan_rawat_inap" class="dropdown-item" href="'.base_url('rawatinap/surat_keterangan_rawat_inap').'">Surat Keterangan Rawat Inap</a>';
				}
				$output .= '</div>';        
			}
			$output .= '</div>';
		} 
		$output.=' &nbsp; <div class="btn-group"><a data-toggle="dropdown" class="btn-checklist dropdown-toggle btn btn-success" data-display="static" href="'.base_url().$path.'checklist_emr" id="menu_checklistemr">
					Checklist EMR </a></div></div>';
		return $output; 
	}

	function imgresize($img_source,$save_to,$new_width,$str='') {

		$info = getimagesize($img_source);
		$mime = $info['mime'];
		
		
		if ($mime==='image/jpeg') {
			$image_create_func = 'imagecreatefromjpeg';
			$image_save_func = 'imagejpeg';
			
		} else if ($mime==='image/png') {
			$image_create_func = 'imagecreatefrompng';
			$image_save_func = 'imagepng';
			
		} else if ($mime==='image/gif') {
			$image_create_func = 'imagecreatefromgif';
			$image_save_func = 'imagegif';
			
		} else if ($mime==='image/bmp') {
			$image_create_func = 'imagecreatefrombmp';
			$image_save_func = 'imagebmp';
			
		} else {
			$image_create_func = 'imagecreatefromjpeg';
			$image_save_func = 'imagejpeg';
			
		}	
				
				
		$size = getimagesize($img_source);
		$width = $size[0];
		$height = $size[1];
		$new_width = ($new_width > $width)?$width:$new_width;

		$img_in = @$image_create_func($img_source);
		$new_height = round(($new_width * $height) / $width); 
				
		$img_out = imagecreatetruecolor($new_width, $new_height);
		imagecopyresampled($img_out, $img_in, 0, 0, 0, 0, $new_width+1,$new_height+1, $width, $height);
		$X_var = ImageSX($img_out); 
		$X_var = $X_var - 130;
		$Y_var = ImageSY($img_out); 
		$Y_var = $Y_var - 15;
		$white = ImageColorAllocate($img_out, 0, 0, 0);

		ImageString($img_out,2,$X_var,$Y_var,$str,$white);
		@$image_save_func($img_out,$save_to);
		imagedestroy($img_in);
		imagedestroy($img_out);
		
	}

	public function dep_treeview($addwhere, $coldb = '')
	{
		$config['ul_class'] = 'treeview';
		$config['table'] = 'departments';
		$tree = new Tree($config);
		
		$output = '';
		$options = '';
		$output .= '<select name="selparent" id="selparent" class="required select2 form-control form-control-sm" style="width:100%;"  
		title="[Pilih Departemen]">';
		$output .= '<option value="">[Pilih Departemen]</option>';
		$output .= '<option value="0">-- Root -- </option>';
		$get_options = $tree->dep_getTree($addwhere, 0, 0);
		if (count((array)$get_options) > 0) {
			foreach ($get_options as $key => $value) {
				$sel = ($key == $coldb) ? ' selected' : '';
				$options .= "<option value=\"$key\"" . $sel . ">$value</option>\n";
			}
		}
		$output .= $options;
		$output .= '</select>';
		return $output;
	}

	
	public function get_menu($items,$class = 'dd-list') {

		$html = "<ol class=\"".$class."\" id=\"menu-id\">";
	
		foreach($items as $key=>$value) {
			$is_mainmenu = ($value['ismainmenu'] == 1) ? ' <i class="fa fa-check"></i>' : '';
			$html.= '<li class="dd-item dd3-item" data-id="'.$value['id'].'" >
						<div class="dd-handle dd3-handle">Drag</div>
						<div class="dd3-content"><span id="label_show'.$value['id'].'">'.$value['label'].'</span> 
							<span class="span-right"> <span id="link_show'.$value['id'].'">'.$value['link'].'</span> &nbsp;&nbsp; 
								<a href="?mod=edit&id='.$value['id'].'" class="edit-button" id="'.$value['id'].'" label="'.$value['label'].'" link="'.$value['link'].'" ><i class="fa fa-edit"></i></a>
								'.$is_mainmenu.'
								<a class="del-button" id="'.$value['id'].'"><i class="fa fa-trash"></i></a></span> 
						</div>';
			if(array_key_exists('child',$value)) {
				$html .= $this->get_menu($value['child'],'dd-list');
			}
				$html .= "</li>";
		}
		$html .= "</ol>";
	
		return $html;
	
	}

		public function get_rujukan_lab($items,$class = 'dd-list') {

		$html = "<ol class=\"".$class."\" id=\"menu-id\">";
	
		foreach($items as $key=>$value) {
			$is_mainmenu = ($value['IS_HAVE_PARAM'] == 1) ? ' <i class="fa fa-plus"> Add Param</i>' : '';
			$html.= '<li class="dd-item dd3-item" data-id="'.$value['id'].'" >
						<div class="dd-handle dd3-handle">Drag</div>
						<div class="dd3-content"><span id="label_show'.$value['id'].'">'.$value['label'].'</span> 
							<span class="span-right"> <span id="link_show'.$value['id'].'">'.$value['link'].'</span> &nbsp;&nbsp; 
								<a href="?mod=edit&id='.$value['id'].'" class="edit-button" id="'.$value['id'].'" label="'.$value['label'].'" link="'.$value['link'].'" ><i class="fa fa-edit"></i></a>
								'.$is_mainmenu.'
								<a class="del-button" id="'.$value['id'].'"><i class="fa fa-trash"></i></a></span> 
						</div>';
			if(array_key_exists('child',$value)) {
				$html .= $this->get_menu($value['child'],'dd-list');
			}
				$html .= "</li>";
		}
		$html .= "</ol>";
	
		return $html;
	
	}
	
	
}
