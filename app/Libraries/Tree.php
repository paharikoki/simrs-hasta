<?php

namespace App\Libraries;

class Tree
{

    var $table = '';

    var $ul_class = '';
    var $iteration_number = 0;
    protected $db;

    public function __construct($config = array())
    {
        // $this->table = $config['table'];
        $this->db = db_connect();
        // $this->ul_class = $config['ul_class'];
    }

    public function getTree($parent_id = 0)
    {
        $this->iteration_number++;
        $this->db->where('PARENTID', $parent_id);
        $first_level = $this->db->get($this->table)->result();
        if ($this->iteration_number == 1)
            $tree = '<ul id="red" class="' . $this->ul_class . '">';
        else
            $tree = '<ul>';
        foreach ($first_level as $fl) {
            $this->db->where('PARENTID', $fl->ID);
            $count = $this->db->count_all_results($this->table);
            if ($count != 0) {
                $tree .= '<li><span>' . $fl->nama_akun . '</span>';
                $tree .= $this->getTree($fl->ID);
            } else {
                $tree .= '<li><a href="' . base_url() . 'categories/sub/' . str_replace(' ', '-', $fl->nama_akun) . '" cat_id="' . $fl->ID . '" class="leaf">' . $fl->nama_akun . '</a>';
            }
            $tree .= '</li>';
        }
        $tree .= '</ul>';
        return $tree;
    }

    function dep_getTree(string $addwhere = '', $current_cat_id, $count, $lastname = '')
    {
        static $option_results;
        $count = 0;
        $indent_flag = '';
        // if there is no current category id set, start off at the top level (zero)
        if (!isset($current_cat_id)) {
            $current_cat_id = 0;
        }
        // increment the counter by 1
        $count = $count + 1;

        // query the database for the sub-categories of whatever the parent category is
        $sql =  "SELECT ID,`NAME` from departments where STATUSID=1 " . $addwhere . " AND PARENTID =  " . $current_cat_id . "  order by NAME asc";

        $get_options = $this->db->query($sql);
        $num_options = count($get_options->getResult());

        // our category is apparently valid, so go ahead €¦
        if ($num_options > 0) {
            $row = $get_options->getResult('array');

            foreach ($row as $r) {
                //echo $r[0]['ID'];



                if ($current_cat_id != 0) {
                    $indent_flag =  $lastname . ' ';
                    //         
                    $indent_flag .=  '>> ';
                    //         
                }
                $cat_id = $r['ID'];
                $cat_name = $indent_flag . $r['NAME'];
                $option_results[$cat_id] = $cat_name . '';
                // now call the function again, to recurse through the child categories
                $this->dep_getTree($addwhere, $r['ID'], $count, $cat_name);
            }
        }
        return $option_results;
    }

    /* public  function dep_treeview($coldb='') {
    
    $config['ul_class']='treeview';
    $config['table']='departments';
    
    $output=''; $options='';
    $output.= '<select name="selparent" id="selparent" class="form-control input-sm">';
    $output.= '<option value="0">-- Root -- </option>';

$get_options = $this->dep_getTree(0, 0);
if (count($get_options) > 0){
   
    foreach ($get_options as $key => $value) {
        $sel = ($key==$coldb)?' selected':'';
        $options .="<option value=\"$key\"".$sel.">$value</option>\n";
    }
}
$output.= $options;
$output.='</select>';
 return $output;
    } */

    function division_getTree(string $addwhere = '', $current_cat_id, $count, $lastname = '')
    {
        static $option_results;
        $count = 0;
        $indent_flag = '';
        // if there is no current category id set, start off at the top level (zero)
        if (!isset($current_cat_id)) {
            $current_cat_id = 0;
        }
        // increment the counter by 1
        $count = $count + 1;

        // query the database for the sub-categories of whatever the parent category is
        $sql =  "SELECT ID,`NAME` from division where STATUSID=1 " . $addwhere . " AND PARENTID =  " . $current_cat_id . "  order by NAME asc";

        $get_options = $this->db->query($sql);
        $num_options = count($get_options->getResult());

        // our category is apparently valid, so go ahead €¦
        if ($num_options > 0) {
            $row = $get_options->getResult('array');

            foreach ($row as $r) {
                //echo $r[0]['ID'];



                if ($current_cat_id != 0) {
                    $indent_flag =  $lastname . '--';
                    //         
                    $indent_flag .=  '>';
                    //         
                }
                $cat_id = $r['ID'];
                $cat_name = $indent_flag . $r['NAME'];
                $option_results[$cat_id] = $cat_name . '';
                // now call the function again, to recurse through the child categories
                $this->division_getTree($addwhere, $r['ID'], $count, $cat_name);
            }
        }
        return $option_results;
    }


    public function buildTreeTable($kategori, $subs)
{
    $html = '';

    foreach ($kategori as $k) {

        // ROOT
        $html .= '
       <li class="dd-item root-item" data-idkat="'.$k->ID.'"> 
       
            <div class="dd-handle dd-row root-row">
                <div class="col-nama">'.$k->NAMA.'</div>
                <div class="col-tarif"></div>
                <div class="col-satuan"></div>
                <div class="col-action">
                    
                </div>
            </div>
            <ol class="dd-list">
                '.$this->buildSubTree($subs, $k->ID, 0, 1).'
            </ol>
        </li>';
    }

    return $html;
}

public function buildSubTree($subs, $id_kategori, $parent_id)
{
    $html = '';

    foreach ($subs as $s) {

        if ($s->IDKELOMPOK == $id_kategori && $s->PARENTID == $parent_id) {

           if ($s->IS_HAVE_PARAM=='1') {
            $qjum = $this->db->query("select count(*) as jum from m_lab_nilairujukan_detail where IDNILAI_RUJUKAN='".$s->ID."' and STATUSID=1 limit 1");
            $row = $qjum->getRowArray();    
            $jum = $row['jum'];     
             $btn_add = '<button class="btn btn-xs btn-info btn-add"
                            data-id="'.$s->ID.'"><i class="fa fa-plus"></i> Param <span class="badge badge-warning">'.$jum.'</span>   </button>';          
           } else {
              $btn_add = '';
           } 
            $html .= '
            <li class="dd-item dd3-item" data-id="'.$s->ID.'" data-parentid="'.$parent_id.'" data-idkat="'.$id_kategori.'">
            	<div class="dd-handle dd3-handle">Drag</div>
                <div class="dd-content dd3-content">
                    <div class="dd-row">
                	<div class="col-nama text-bold">'.$s->NAMA_PEMERIKSAAN.'</div>
                    <div class="col-tarif small">'.$s->namatarif.'</div>
                    <div class="col-satuan">'.$s->SATUAN.'</div>
                    <div class="col-action">
                        '.$btn_add.'
                        <a href="?mod=edit&id='.enc_dec(1,$s->ID).'" class="btn btn-xs btn-primary btn-edit"
                            data-id="'.enc_dec(1,$s->ID).'"><i class="fa fa-edit"></i></a>
                        <a class="btn btn-xs btn-danger btn-del del-button"
                            data-id="'.$s->ID.'"><i class="fa fa-times"></i></a>
                    </div>
                   </div>
                </div>';

            $html .= '<ol class="dd-list">';
            $html .= $this->buildSubTree($subs, $id_kategori, $s->ID);
            $html .= '</ol>';

            $html .= '</li>';
        }
    }

    return $html;
}
    
}
