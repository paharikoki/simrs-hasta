<?php
/* created by irfani@gmail.com 16 juli 2021 */

   function text_($name,$val='',$maxchar='255',$addclass='',$placeholder='') {
	$var ='';	
	$var .= '<input type="text" placeholder="'.$placeholder.'" class="form-control form-control-sm '.$addclass.'"  name="'.$name.'" id="'.$name.'" maxlength="'.$maxchar.'" value="'.$val.'" data-toggle="tooltip" data-placement="top" title="'.$placeholder.'">';
	return $var;
	}
	
	function hidden_($name,$val){
	$var ='';	
	$var .= '<input type="hidden" name="'.$name.'" id="'.$name.'" value="'.$val.'">';
	return $var;
	}
	
	
	function text_simple_size($name,$val='',$maxchar='255',$addclass='',$size='') {
	$var ='';	
	$var .= '<input type="text" class="'.$addclass.'" name="'.$name.'" id="'.$name.'" maxlength="'.$maxchar.'" value="'.$val.'" size="'.$size.'">';
	return $var;
	}

  function text_simple_size_readonly($name,$val='',$maxchar='255',$addclass='',$size='',$placeholder='') {
	$var ='';	
	$var .= '<input type="text" placeholder="'.$placeholder.'" class="form-control form-control-sm '.$addclass.'" name="'.$name.'" id="'.$name.'" maxlength="'.$maxchar.'" value="'.$val.'" size="'.$size.'"  data-toggle="tooltip" data-placement="top" title="'.$placeholder.'" readonly="readonly">';
	return $var;
	}

	function text_readonly($name,$val='',$maxchar='255',$addclass='',$placeholder='') {
	$var ='';	
	$var .= '<input type="text" placeholder="'.$placeholder.'" class="form-control form-control-sm '.$addclass.'" name="'.$name.'" id="'.$name.'" maxlength="'.$maxchar.'" value="'.$val.'" data-toggle="tooltip" data-placement="top" title="'.$placeholder.'" readonly="readonly">';
	return $var;
	}

   function text_number($name,$val='',$maxchar='255',$addclass='',$placeholder='') {
	$var ='';	
	$var .= '<input type="number" class="form-control form-control-sm '.$addclass.'" name="'.$name.'" id="'.$name.'" maxlength="'.$maxchar.'" value="'.$val.'"  data-toggle="tooltip"  data-toggle="tooltip" data-placement="top" title="'.$placeholder.'" placeholder="'.$placeholder.'">';
	return $var;
	}

	function text_icon($name,$val='',$maxchar='100',$addclass='',$placeholder='',$icon='') {
		$var ='';
		$var .='<div class="input-group ">
						 <input type="text" name="'.$name.'" id="'.$name.'"  class="form-control form-control-sm '.$addclass.'" value="'.$val.'" maxlength="'.$maxchar.'" placeholder="'.$placeholder.'" data-toggle="tooltip" data-placement="top" title="'.$placeholder.'"/>
					   <label class="input-group-append btn btn-sm btn-light" for="'.$name.'" style="margin-bottom:0px;">
						  <span class="'.$icon.'" style="padding-top:2px;"></span>
					   </label>
					   </div>';
		return $var;	
	}

	function text_icon_readonly($name,$val='',$maxchar='100',$addclass='',$placeholder='',$icon='') {
		$var ='';
		$var .='<div class="input-group ">
						 <input type="text" name="'.$name.'" id="'.$name.'"  class="form-control form-control-sm '.$addclass.'" value="'.$val.'" maxlength="'.$maxchar.'" placeholder="'.$placeholder.'" data-toggle="tooltip" data-placement="top" title="'.$placeholder.'" readonly="readonly"/>
					   <label class="input-group-append btn btn-sm btn-light" for="'.$name.'" style="margin-bottom:0px;">
						  <span class="'.$icon.'" style="padding-top:2px;"></span>
					   </label>
					   </div>';
		return $var;	
	}

	function text_satuan($name,$val='',$maxchar='100',$addclass='',$placeholder='',$icon='') {
		$var ='';
		$var .='<div class="input-group ">
						 <input type="text" name="'.$name.'" id="'.$name.'"  class="form-control form-control-sm '.$addclass.'" value="'.$val.'" maxlength="'.$maxchar.'" placeholder="'.$placeholder.'" data-toggle="tooltip" data-placement="top" title="'.$placeholder.'"/>
					   <label class="input-group-append btn btn-sm btn-light font-weight-normal" for="'.$name.'" style="margin-bottom:0px;">
						  '.$icon.'
					   </label>
					   </div>';
		return $var;	
	}

	function text_number_satuan($name,$val='',$maxchar='100',$addclass='',$placeholder='',$icon='') {
		$var ='';
		$var .='<div class="input-group">
						 <input type="number" name="'.$name.'" id="'.$name.'"  class="form-control form-control-sm '.$addclass.'" value="'.$val.'" maxlength="'.$maxchar.'" placeholder="'.$placeholder.'" data-toggle="tooltip" data-placement="top" title="'.$placeholder.'"/>
					   <label class="input-group-append btn btn-sm btn-light font-weight-normal" for="'.$name.'" style="margin-bottom:0px;">
						  '.$icon.'
					   </label>
					   </div>';
		return $var;	
	}

	function text_awalan_satuan($name,$val='',$maxchar='100',$addclass='',$placeholder='',$icon1='',$icon2='') {
		$var ='';
		$var .='<div class="input-group mb-2">
		 				 <label class="input-group-prepend btn btn-sm btn-light font-weight-normal" for="'.$name.'" style="margin-bottom:0px;">
						  '.$icon1.'
					   </label>
						 <input type="text" name="'.$name.'" id="'.$name.'"  class="form-control form-control-sm '.$addclass.'" value="'.$val.'" maxlength="'.$maxchar.'" placeholder="'.$placeholder.'" data-toggle="tooltip" data-placement="top" title="'.$placeholder.'"/>
					   <label class="input-group-append btn btn-sm btn-light font-weight-normal" for="'.$name.'" style="margin-bottom:0px;">
						  '.$icon2.'
					   </label>
						 
					   </div>';
		return $var;	
	}
	
	
	
	function text_date($name,$val='',$maxchar='10',$addclass='',$placeholder='') {
	$var ='';
	// <input type="date" name="tanggal" id="tanggal" pattern="[0-9]{2}-[a-zA-Z]{3}-[0-9]{2}" placeholder="dd-mm-yyyyy">
	$var .='<div class="input-group ">
						<input type="text" name="'.$name.'"  id="'.$name.'"  class="form-control form-control-sm '.$addclass.'" value="'.$val.'" maxlength="'.$maxchar.'" placeholder="'.$placeholder.'" data-toggle="tooltip" data-placement="top" title="'.$placeholder.'"/>
						<label class="input-group-append btn btn-sm btn-light" for="'.$name.'"   style="margin-bottom:0px;">
							<span class="fa fa-calendar" style="padding-top:2px;"></span>
						</label>
						 
          </div>';
	return $var;	
	}

	function text_time($name,$val='',$maxchar='20',$addclass='',$placeholder='') {
		$var ='';
		$var .='<input type="time" name="'.$name.'" id="'.$name.'"  class="form-control form-control-sm '.$addclass.'" value="'.$val.'" maxlength="'.$maxchar.'" placeholder="HH:mm" data-toggle="tooltip" data-placement="top" title="'.$placeholder.'"/>';
		return $var;	
		}

	function text_datetime($name,$val='',$maxchar='20',$addclass='',$placeholder='') {
		$var ='';
		$var .='<div class="input-group ">
						 <input type="text" name="'.$name.'" id="'.$name.'"  class="form-control form-control-sm '.$addclass.'" value="'.$val.'" maxlength="'.$maxchar.'" placeholder="dd-mm-yyyy HH:ii" data-toggle="tooltip" data-placement="top" title="'.$placeholder.'"/>
					   <label class="input-group-append btn btn-sm btn-light" for="'.$name.'" style="margin-bottom:0px;">
						  <span class="fa fa-calendar" style="padding-top:2px;"></span>
					   </label>
					   </div>';
		return $var;	
	}

	function text_button($name,$val='',$maxchar='20',$addclass='',$placeholder='',$namabutton='',$icon='') {
		$var ='';
		$var .='<div class="input-group">
						<input type="text" name="'.$name.'" id="'.$name.'" class="form-control form-control-sm '.$addclass.'"   value="'.$val.'" maxlength="'.$maxchar.'" placeholder="'.$placeholder.'">
						<span class="input-group-append">
							<button id="'.$namabutton.'" type="button" class="btn btn-default btn-sm">'.$icon.'</button>
						</span>
					</div>';
		return $var;
	}	

	function text_button_readonly($name,$val='',$maxchar='20',$addclass='',$placeholder='',$namabutton='',$icon='') {
		$var ='';
		$var .='<div class="input-group">
						<input type="text" name="'.$name.'" id="'.$name.'" class="form-control form-control-sm '.$addclass.'"   value="'.$val.'" maxlength="'.$maxchar.'" placeholder="'.$placeholder.'" readonly="readonly">
						<span class="input-group-append">
							<button id="'.$namabutton.'" type="button" class="btn btn-default btn-sm">'.$icon.'</button>
						</span>
					</div>';
		return $var;
	}	

	function password_($name,$val='',$maxchar='20',$addclass='',$placeholder='') {
		$var ='';	
		$var .= '<input type="password" placeholder="'.$placeholder.'" class="form-control form-control-sm '.$addclass.'"  name="'.$name.'" id="'.$name.'" minlength="6" maxlength="'.$maxchar.'" value="'.$val.'" data-toggle="tooltip" data-placement="top" title="'.$placeholder.'">';
		return $var; 
	}
	
	function textarea_($name,$val='',$maxchar='255',$addclass='',$placeholder='') {
	$var = '';	

	$var .='<textarea class="form-control form-control-sm '.$addclass.'" placeholder="'.$placeholder.'" name="'.$name.'" id="'.$name.'" maxlength="'.$maxchar.'" rows="4" data-toggle="tooltip" data-placement="top" title="'.$placeholder.'">'.trim($val).'</textarea>';
	return $var;
	}
	
	
	function radio_($name,$val='',$array_item,$addclass='') {
		$var ='';
		$var.='<div class="form-group">';
			foreach ($array_item as $val_) :
			$sel = ($val==$val_)?' checked':'';
			$var .='<label class="radio-inline font-weight-normal"><input type="radio" name="'.$name.'"  id="'.$name.'" value="'.$val_.'"'.$sel.' class="'.$addclass.'"> '.$val_.' &nbsp; </label>';
			
			endforeach;	
		$var.='</div>';
		return $var;	
	}

	function radio_simple($name,$val='',$array_item,$addclass='') {
		$var ='';
		$var.='<div class="form-group">';
			foreach ($array_item as $val_) :
			$sel = ($val==$val_)?' checked':'';
			$var .='<label class="radio-inline font-weight-normal"><input type="radio" name="'.$name.'"  id="'.$name.'" value="'.$val_.'"'.$sel.' class="simple '.$addclass.'"> '.$val_.' &nbsp; </label>';
			
			endforeach;	
		$var.='</div>';
		return $var;	
	}

    function radio_keyval($name,$val='',$array_item,$addclass='') {
			$var ='';
			$var .='<div class="form-group">';
			foreach ($array_item as $key => $val_) :
			$sel = ($val==$val_)?' checked':'';
			$var .='<label class="radio-inline font-weight-normal"><input type="radio" name="'.$name.'"  id="'.$name.'" value="'.$val_.'"'.$sel.' class="'.$addclass.'"> '.$key.' &nbsp; </label>';
			
			endforeach;	
			$var .='</div>';	
		return $var;	
	}
    
    function radio_keyval_simple($name,$val='',$array_item,$addclass='') {
		$var ='';
		$var.='<div class="form-group">';
			foreach ($array_item as $key => $val_) :
			$sel = ($val==$val_)?' checked':'';
			$var .='<label class="radio-inline font-weight-normal"><input type="radio" name="'.$name.'"  id="'.$name.'" value="'.$val_.'"'.$sel.' class="simple '.$addclass.'"> '.$key.' &nbsp; </label>';
			
			endforeach;	
		$var.='</div>';
		return $var;	
	}

  function radio_keyval_simple_skoring($name,$val='',$array_item,$addclass='') {
		$var ='';
		$var.='<div class="form-group">';
			foreach ($array_item as $key => $val_) :
			$sel = ($val==$val_)?' checked':'';
			$var .='<label class="radio-inline font-weight-normal"><input type="radio" name="'.$name.'"  id="'.$name.'" value="'.$val_.'"'.$sel.' class="simple '.$addclass.'" data-skor="'.$val_.'"> '.$key.' ('.$val_.') &nbsp; </label>';
			
			endforeach;	
		$var.='</div>';
	return $var;	
	}
 
  function radio_keyval_simple_skoring_1($name,$val='',$array_item,$addclass='') {
	$var ='';
	$var.='<div class="form-group">';
		$_arr_ = explode('#', @$val);
			foreach ($array_item as $key => $val_) :
			$sel = ($_arr_[0]==$key)?' checked':'';
			$var .='<label class="radio-inline font-weight-normal"><input type="radio" name="'.$name.'"  id="'.$name.'" value="'.$key.'#'.$val_.'"'.$sel.' class="simple '.$addclass.'" data-skor="'.$val_.'"> '.$key.' ('.$val_.') &nbsp; </label>';
			
			endforeach;	
	$var.='</div>';
	return $var;	
	}


   	function radio_with_text($name,$val='',$array_item,$addclass='') {
		$var='';
		$var.='<div class="form-group">';
		$_arr_ = explode('|', @$val);
		if (count($_arr_) > 1 ) {
   			$val_ = $_arr_[0];
   			$teks_ = $_arr_[1];
		} else {
    		$val_ = @$val;
    		$teks_ = '';
		}
            
			  foreach ($array_item as $key => $val1) :
			  $sel = ($val_!='' AND $val_==$key)?' checked':'';
			 
			  echo '<label class="radio-inline font-weight-normal">
			  <input type="radio" name="sel'.$name.'" id="sel'.$name.'" value="'.$key.'"'.$sel.' class="'.$addclass.'"> '.$val1.' &nbsp;
			  </label>';
			  endforeach;
			  
			  $var .='&nbsp; <input type="text" class="text col-sm-4 col-md-4" name="txt'.$name.'" id="txt'.$name.'" size="50" maxlength="150" value="'.$teks_.'">&nbsp;';
		$var.='</div>';
		return $var;
	}

	function radio_with_text_1($name,$val='',$array_item,$addclass='') {
		$var='';
		$var .='<div class="form-group">';
		$_arr_ = explode('|', @$val);
		if (count($_arr_) > 1 ) {
   			$val_ = $_arr_[0];
   			$teks_ = $_arr_[1];
		} else {
    		$val_ = @$val;
    		$teks_ = '';
		}
            
			  foreach ($array_item as $key => $val1) :
			  $sel = ($val_!='' AND $val_==$val1)?' checked':'';
			 
			  $var.= '<label class="radio-inline font-weight-normal">
			  <input type="radio" name="sel'.$name.'" id="sel'.$name.'" value="'.$val1.'"'.$sel.' class="'.$addclass.'"> '.$key.' &nbsp;
			  </label>';
			  endforeach;
			  
			  $var .='&nbsp; <input type="text" class="text col-sm-4 col-md-4" name="txt'.$name.'" id="txt'.$name.'" size="50" maxlength="150" value="'.$teks_.'">&nbsp; </div>';
		
		return $var;
	}

	function radio_ya_tidak($varname,$vardb,$is_required=1) {
		$output=''; 
		$output.='<div class="form-group">';
		$req = ($is_required==1)?' required':'';
	   $_arr = array('Ya'=>'1','Tidak'=>'0');
			 foreach ($_arr as $key => $val ) :
			 $sel = ($vardb==$key)?' checked':'';
			 $output.= '<label class="radio-inline font-weight-normal"><input type="radio" name="'.$varname.'" id="'.$varname.'" value="'.$key.'" class="simple'.$req.'" '.$sel.'> '.$key.'  &nbsp;</label>';
			 endforeach;  
		$output.='</div>';	 
		 return $output;	  
   }

   function radio_ya_tidak_1($varname,$vardb,$is_required=1) {
	$output=''; 
	$output.='<div class="form-group">';
	$req = ($is_required==1)?' required':'';
   $_arr = array('Ya'=>'1','Tidak'=>'0');
		 foreach ($_arr as $key => $val ) :
		 $sel = ($vardb==$val)?' checked':'';
		 $output.= '<label class="radio-inline font-weight-normal"><input type="radio" name="'.$varname.'" id="'.$varname.'" value="'.$val.'" class="'.$req.'" '.$sel.'> '.$key.'  &nbsp;</label>';
		 endforeach;  
	$output.='</div>'; 
	 return $output;	  
}
	
	function checkbox_($name,$val='',$array_item,$addclass='') {
		$var ='';	
		$var.='<div class="form-group">';
			 $_arr = explode('#',$val);
				 foreach ($array_item as $key => $val_) :
				   $sel = (in_array($val_,$_arr,true))?' checked':'';
				 $var .= '
				 <label class="checkbox-inline font-weight-normal">
				  <input type="checkbox" class="'.$addclass.'" name="'.$name.'" id="'.$name.'" value="'.$val_.'" '.$sel.' >
				  &nbsp;'.$key.'</label>   &nbsp;  &nbsp;  ';
				 
				  endforeach;
		$var .='</div>';		
		return $var;	
		}

   function checkbox_1($name,$val='',$array_item,$addclass='') { 
	$var ='';	
		 $_arr = explode('#',$val);
			 foreach ($array_item as $key => $val_) :
			   $sel = (in_array($val_,$_arr,true))?' checked':'';
			   $var .= '<label class="checkbox-inline font-weight-normal">
			  <input type="checkbox" class="'.$addclass.'" name="'.$name.'[]" id="'.$name.'" value="'.$val_.'"'.$sel.'> '.$key.' 
			  </label><br>';
			  endforeach;
			 
			
	return $var;	
	}
	
   function checkbox_lain($name,$val='',$array_item,$maxchar='255',$addclass='',$size='') {
	       $var ='';
	   		$var.='<div class="form-group">';
	       $_arr = explode('#',$val);
		   $_arr_end = end($_arr);
			
			 foreach ($array_item as $key => $val_) :
			   $sel = (in_array($val_,$_arr,true))?' checked':'';
			$var .='<label class="checkbox-inline font-weight-normal">
			  <input type="checkbox" name="'.$name.'[]" id="'.$name.'" class="'.$addclass.'" value="'.$val_.'"'.$sel.'> '.$key.' </label>  &nbsp;  &nbsp; ';
			  endforeach;
			   $_arr_perilaku_lain = explode('|',$_arr_end);
			
              $var .='<label class="checkbox-inline font-weight-normal">
                <input type="checkbox" name="'.$name.'[]" id="'.$name.'" class="'.$addclass.'" value="Lain-lain"';  if ($_arr_perilaku_lain[0]=='Lain-lain') $var.='Checked'; 
	            $var .='> Lain-lain </label> ';
              if ($_arr_perilaku_lain[0]=='Lain-lain') {
      $var.='<input name="txt'.$name.'" type="text" id="txt'.$name.'" size="'.$size.'" maxlength="'.$maxchar.'" value="'.$_arr_perilaku_lain[1].'">';
	  } else {
	  $var.= '<input name="txt'.$name.'" type="text" id="txt'.$name.'" size="'.$size.'" maxlength="'.$maxchar.'">';
	  }
	   $var.='</div>';
	   return $var;
   }

   function checkbox_lain_br($name,$val='',$array_item,$maxchar='255',$addclass='',$size='') {
	       $var ='';
	   
	       $_arr = explode('#',$val);
		   $_arr_end = end($_arr);
			
			 foreach ($array_item as $key => $val_) :
			   $sel = (in_array($val_,$_arr,true))?' checked':'';
			$var .='<label class="checkbox-inline font-weight-normal">
			  <input type="checkbox" name="'.$name.'[]" id="'.$name.'" class="'.$addclass.'" value="'.$val_.'"'.$sel.'> '.$key.' </label><br>';
			  endforeach;
			   $_arr_perilaku_lain = explode('|',$_arr_end);
			
              $var .='<label class="checkbox-inline font-weight-normal">
                <input type="checkbox" name="'.$name.'[]" id="'.$name.'" class="'.$addclass.'" value="Lain-lain"';  if ($_arr_perilaku_lain[0]=='Lain-lain') $var.='Checked'; 
	            $var .='> Lain-lain </label> ';
              if ($_arr_perilaku_lain[0]=='Lain-lain') {
      $var.='<input name="txt'.$name.'" type="text" id="txt'.$name.'" size="'.$size.'" maxlength="'.$maxchar.'" value="'.$_arr_perilaku_lain[1].'">';
	  } else {
	  $var.= '<input name="txt'.$name.'" type="text" id="txt'.$name.'" size="'.$size.'" maxlength="'.$maxchar.'">';
	  }
	   return $var;
   }

   function checkbox_lain_only($name,$val='',$maxchar='255',$addclass='',$size='') {
	       $var ='';
              $var .='<label class="checkbox-inline font-weight-normal">
                <input type="checkbox" name="'.$name.'[]" id="'.$name.'" class="'.$addclass.'" value="Lain-lain"';  if ($val!='') $var.='Checked'; 
	            $var .='> Lain-lain </label> ';
             
      $var.='<input name="txt'.$name.'" type="text" id="txt'.$name.'" size="'.$size.'" maxlength="'.$maxchar.'" value="'.$val.'">';
	   return $var;
   }

   function checkbox_text_sebutkan($name,$val='',$val_sebutkan='',$text_sebutkan='',$array_item,$maxchar='255',$addclass='',$size='') {
	       $var ='';
	   
	       $_arr = explode('#',$val);
		   $_arr_end = end($_arr);
			
			 foreach ($array_item as $key => $val_) :
			   $sel = (in_array($val_,$_arr,true))?' checked':'';
			$var .='<label class="checkbox-inline font-weight-normal">
			  <input type="checkbox" name="'.$name.'[]" id="'.$name.'" class="'.$addclass.'" value="'.$val_.'"'.$sel.'> '.$key.' </label>  &nbsp;  &nbsp; ';
			  endforeach;
			   $_arr_perilaku_lain = explode('|',$_arr_end);
	     $var .='<label class="checkbox-inline">
                <input type="checkbox" name="'.$name.'[]" id="'.$name.'" class="'.$addclass.'" value="sebutkan"';  if ($_arr_perilaku_lain[0]=='sebutkan') $var.='Checked'; 
	            $var .='> '.$text_sebutkan.' </label> ';
			$var .=', Sebutkan : ';
             
              if ($_arr_perilaku_lain[0]=='sebutkan') {
      $var.='<input name="txt'.$name.'" type="text" id="txt'.$name.'" size="'.$size.'" maxlength="'.$maxchar.'" value="'.$_arr_perilaku_lain[1].'">';
	  } else {
	  $var.= '<input name="txt'.$name.'" type="text" id="txt'.$name.'" size="'.$size.'" maxlength="'.$maxchar.'">';
	  }
	   return $var;
   }

 function checkbox_sebutkan_only($name,$val='',$text_val='',$maxchar='255',$addclass='',$size='') {
	       $var ='';
              $var .='<label class="checkbox-inline font-weight-normal">
                <input type="checkbox" name="'.$name.'[]" id="'.$name.'" class="'.$addclass.'" value="'.$text_val.'"';  if ($val!='') $var.='Checked'; 
	            $var .='> '.$text_val.' </label>  ';
             
      $var.='<input name="txt'.$name.'" type="text" id="txt'.$name.'" size="'.$size.'" maxlength="'.$maxchar.'" value="'.$val.'">';
	   return $var;
   }
	
	
	function select_($name,$val='',$array_item,$addclass='',$placeholder='') {
	$var ='';
	$var.='<select name="'.$name.'" id="'.$name.'" class="form-control form-control-sm '.$addclass.'" data-toggle="tooltip" data-placement="top" title="'.$placeholder.'">';
	$var.='<option value="">[Pilih '.$placeholder.']</option>';	
	foreach ($array_item as $key => $val_) :
	$sel = ($val == $val_)?' selected':'';	
	$var .='<option value="'.$val_.'"'.$sel.'>'.$val_.'</option>';	
	endforeach;	
	$var.='</select>';	
	return $var;	
	}

   function select_keyval($name,$val='',$array_item,$addclass='',$placeholder='') {
	$var ='';
	$var.='<select name="'.$name.'" id="'.$name.'" class="form-control form-control-sm '.$addclass.'" data-toggle="tooltip" data-placement="top" title="'.$placeholder.'">';
	$var.='<option value="">[Pilih '.$placeholder.']</option>';	
	foreach ($array_item as $key => $val_) :
	$sel = ($val == $val_)?' selected':'';	
	$var .='<option value="'.$val_.'"'.$sel.'>'.$key.'</option>';	
	endforeach;	
	$var.='</select>';	
	return $var;	
	}

   function select_range($name,$val='',$start,$end,$addclass='',$placeholder='') {
	$var ='';
	$var.='<select name="'.$name.'" id="'.$name.'" class="form-control form-control-sm '.$addclass.'"  data-toggle="tooltip" data-placement="top" title="'.$placeholder.'">';
	$var.='<option value="">[Pilih '.$placeholder.']</option>';	
    foreach (range($start, $end) as $val_) :
   
	$sel = ($val == $val_)?' selected':'';	
	$var .='<option value="'.$val_.'"'.$sel.'>'.$val_.'</option>';	
	endforeach;	
	$var.='</select>';	
	return $var;	
	}
	
	function select_multiple($name,$val='',$start,$end,$addclass='') {
		$var ='';
	$var.='<select name="'.$name.'" id="'.$name.'" class="form-control form-control-sm '.$addclass.'" multiple>';
	$var.='<option value="">--Pilih--</option>';	
    foreach (range($start, $end) as $val_) :
   
	$sel = ($val == $val_)?' selected':'';	
	$var .='<option value="'.$val_.'"'.$sel.'>'.$val_.'</option>';	
	endforeach;	
	$var.='</select>';	
	return $var;	
	}

	function btn_submit() {
		$var = '';
		$var .= '<button id="save" type="submit" class="btn btn-md btn-primary" name="save" value="save"><i class="fa fa-save"></i>  Simpan </button> &nbsp;
		<input type="reset" class="btn btn-md btn-warning" name="reset" value="Reset">';
		return $var;
	}

	function btn_submit_small() {
		$var = '';
		$var .= '<button id="save" type="submit" class="btn btn-sm btn-primary" name="save" value="save"><i class="fa fa-save"></i> Simpan </button> &nbsp;
		<input type="reset" class="btn btn-sm btn-warning" name="reset" value="Reset">';
		return $var;
	}

	function btn_filter_small() {
		$var = '';
		$var .= '<button type="button" name="filter" id="btn-filter" class="btn btn-primary btn-sm"><i class="fa fa-filter"></i> Filter </button> 
	<button type="reset" name="reset" id="reset" class="btn btn-warning btn-sm" 
	OnClick="window.location = window.location.pathname;">Reset</button>';
	return $var;
	}

	function btn_print_small($name,$teks) {
		$var = '';
		$var .= '<button type="button" name="'.$name.'" id="'.$name.'" class="btn btn-default btn-sm"><i class="fa fa-print"></i> '.$teks.' </button> &nbsp;
';
	return $var;
	}

	function btn_custom_small($name,$teks,$class,$icon) {
		$var = '';
		$var .= '<button type="button" name="'.$name.'" id="'.$name.'" class="btn btn-sm '.$class.'"> '.$icon.' '.$teks.' </button> &nbsp;';
	return $var;
	}


	function add_error_css() {
		$output='<style type="text/css">    
		label.valid {
		width: 24px;
		height: 24px;
		background: url('.IMG_URL.'valid.png) center center no-repeat;
		display: inline-block;
		text-indent: -9999px;
		}
		label.error {
		font-weight: bold;
		color: red;
		padding: 2px 8px;
		margin-top: 2px;
		}
	
		div.checkbox label.error, div.radio label.error {
		font-weight: bold;
		color: red;
		padding: 2px 8px;
		margin-top: 14px;
		display:block;
		width:100px;
		}
	   
		 </style>';
		return $output;
	}

	function add_error_css_group() {
		return '<span class="invalid-feedback" style="display:none;margin:-2px;"></span>';
	}

	function get_skor($var) {
		$_arr = explode('#',$var);
		$nilai = end($_arr);
		return $nilai;  
	}
	  
  function get_checked($var,$var1) {
		$sel = ($var==$var1)?' checked="checked"':'';
		return $sel;
	}
	  
	function yesno($var) {
		$sel = ($var==1)?' Ya':' Tidak';
		return $sel;
	}

	function yesno_1($var) {
		if ($var!=='') { 
			$sel = ($var==1)?' Ya':' Tidak';
		} else {
			$sel='';
		}
		return $sel;
	}

	function yesno_check($var) {
		$sel = ($var==1)?' <i class="fa fa-check text-success"></i>':' <i class="fa fa-times text-danger"></i>';
		return $sel;
	}

	function status_aktif($var) {
		if ($var!=='') { 
			$sel = ($var==1)?' Aktif':' Tidak Aktif';
		} else {
			$sel='';
		}
		return $sel;
	}
	  
	function hand_checkbox($post_var) {
		$var1='';
		if (!is_null($post_var)) {
			$post_var1 = is_array($post_var) ? $post_var : array($post_var);
			foreach($post_var1 as $var){
				$var1= $var1.$var.'#';
			}
			$var1 = substr_replace($var1 ,"",-1);
		} else {
			$var1='';
		}
		return 	$var1;
	}

	function hand_checkbox_with_text($post_var,$post_text) {
		$var1='';
		if (!is_null($post_var)) {
			$post_var1 = is_array($post_var) ? $post_var : array($post_var);
			foreach($post_var1 as $var){
			if ($var =='Lain-lain') {
				$var1 = $var1.$var.'|'.trim($post_text).'#';
			} else {
				$var1 = $var1.$var.'#';
			}	
			
			}
			$var1 = substr_replace($var1 ,"",-1);
		}
		return $var1;
	}

	function hand_radio_with_text($post_var,$post_var_text,$vartext) {
		$var1='';
		if ($post_var==$vartext) {
			$var1 = $post_var.'|'.trim($post_var_text); 
		} else {
			$var1  = $post_var;
		}
		return $var1;
	}


	// function extract_checkbox_val($var,$array_item) {
	// 	$var1= '';
	// 	$_arr = explode('#',trim($var));
	// 	if (count($_arr) >= 1 ) {
	// 		for ($i=0;$i<count($_arr);$i++) {
	// 		$key = array_search($_arr[$i], $array_item);
	// 		$var1 =  $var1.$key.', ';
	// 		}
	// 		if (!strpos($var, 'Lain-lain')) {
	// 		$var1 = substr_replace($var1,"",-2);
	// 		} else {
	// 		$var1 = substr_replace($var1,"",-3).' '.str_replace('|',' : ',end($_arr));
	// 		} 
		
	// 	} else {
	// 		$var1 = str_replace('|',' : ',$var);
	// 	}
	// 	return $var1;
	// }

	function extract_checkbox_val($var,$array_item) {

		if (strpos($var, '|') !== false) {
				[$rawValues, $tekslainnya] = explode('|', $var);
		} else {
				$rawValues = $var;
				$tekslainnya = null;
		}

			$selected = explode('#', $rawValues);
			$result = [];

			// Tambahkan yang ada di array_item
			foreach ($array_item as $label => $value) {
					if (in_array($value, $selected)) {
							$result[] = $label;
					}
			}

			foreach ($selected as $val) {
					if (!in_array($val, $array_item)) {
							if ($tekslainnya) {
									$result[] = 'Lain-lain : ' . $tekslainnya;
							}
							break;
					}
			}

			return implode(', ', $result);

	}

	function extract_radio_val($var,$addteks='') {
		$var1 = '';
		//if (!strpos($var,'1|')) {
		if (strpos($var, '1|')!== false){
			$var1 = str_replace('1|','Ya '.$addteks.' : ',$var);
			
		 } else if ($var==0) {
			$var1 = 'Tidak';
		 } else {
			$var1 = '';
		 }
		 return $var1;
	}
  function extract_radio_single($var, $array_item) {
		if ($var!='') {
		$key = array_search($var,$array_item);
		 return $key.' ('.$var.')';
		} else {
			return '';
		}
		
	}

	function extract_radio_single_1($var, $array_item) {
		if ($var!='') {
		$key = array_search($var,$array_item);
		 return $key;
		} else {
			return '';
		}

		
	}

	function extract_radio_text($var, $array_item) {
		$parts = explode('|', $var);
		$kode = $parts[0];
		$keterangan = isset($parts[1]) ? ' : '.$parts[1] : '';
		$hasil = isset($array_item[$kode]) ? $array_item[$kode].$keterangan : $var;
		return $hasil;
	}

	function extract_radio_with_text($var, $array_item) {
		if (empty($var)) {
			return '';
		}
    
    $parts = explode('|', @$var);
    if (count($parts) < 2) {
			$key = array_search($var,$array_item);
      return $key;
    } else {
			$key = array_search($parts[0],$array_item);
			return $key.' : '.$parts[1];
		}

	}

	// function date_empty_1970($var) {
	// 	if ($var=='' OR $var=='0000-00-00 00:00:00' OR date('Y-m-d H:i:s',strtotime($var))=='1970-01-01 07:00:00' OR date('Y-m-d',strtotime($var))=='1970-01-01' OR date('Y-m-d H:i',strtotime($var))=='1970-01-01 07:00') {
	// 		$var = '';
	// 	} else {
	// 		$var = $var;
	// 	}
	// 	return $var;
	// }
	function date_empty_1970($var) {
    // jika kosong langsung return ''
    if (empty($var)) {
        return '';
    }

    $timestamp = strtotime($var);

    // jika gagal parse atau menghasilkan epoch (1970)
    if ($timestamp === false || $timestamp <= 0) {
        return '';
    }

    // cek apakah tanggalnya 1970
    if (date('Y-m-d', $timestamp) === '1970-01-01') {
        return '';
    }

    return $var;
	}

	function null_if_empty($val) {
    return ($val === '' || $val === null) ? NULL : $val;
	}

 ?>  
