<?php
/* model for web app by irfani@gmail.com */

namespace App\Models;

use CodeIgniter\Model;
use CodeIgniter\I18n\Time;


class Mapp extends Model
{

 protected $db, $dblogs, $dbantrian, $request;

	public function __construct()
	{
		$this->db = db_connect();
		$this->dblogs = db_connect('dblogs');
		$this->request = \Config\Services::request();
		$this->dbantrian = db_connect('dbantrian');
	}

	//s : query general 
	public function record_check($tbl, $field, $val)
	{
		$q = $this->db->query("select " . $field . " from " . $tbl . " where " . $field . "='" . trim($val) . "' LIMIT 1");
		return $q;
		$q->freeResult(); 
	}

	public function record_count($tbl, $addwhere='')
	{
		$q = $this->db->query("select count(*) as jumlah from " . $tbl . " where ".$addwhere." LIMIT 1")->getResult();
		return $q[0]->jumlah;
		$q->freeResult(); 
	}
	//e: query general

	//s : login handler
	public function users_auth($username, $password)
	{
		$q = $this->db->query("select * from employees where (NIK='" . $username . "' and PWD='" . $password . "') and STATUSID='1'");
		return $q;
	}

	public  function update_login($id)
	{
		$q = $this->db->query("update employees set STARTLOGIN='" . datenow() . "',IPLOG='" . get_ip() . "' where ID='" . $id . "'");
		return $q;
	}

	public function end_login($id)
	{
		$q = $this->db->query("update employees set ENDLOGIN='" . datenow() . "' where ID='" . $id . "'");
		return $q;
	}

	public function latest_login($tgl, $start, $limit)
	{
		$q = $this->db->query("SELECT a.USERID,b.FIRSTNAME,b.LASTNAME,a.STARTLOGIN,count(a.ID) JUMLAH FROM ".$this->dblogs->database.".user_log a left join employees b on a.USERID=b.ID where a.STARTLOGIN LIKE '%" . $tgl . "%' group by a.USERID order by JUMLAH DESC limit " . $start . "," . $limit . "");
		return $q;
	}

	public function insert_userlog()
	{
		$q = $this->dblogs->query("insert into user_log(ACCESSDATE,USERID,STARTLOGIN,IPLOG,APPID) values (CURDATE(),'" . session()->get('idp') . "',NOW(),'" . get_ip() . "',1)");
		return $q;
		$q->freeResult(); 
	}


	public function update_userlog()
	{
		$qmax = $this->dblogs->query("select max(ID) as ID from user_log where USERID='" . session()->get('idp') . "' AND ACCESSDATE=CURDATE()");
		$rmax = $qmax->getResult('array');
		$q = $this->dblogs->query("update user_log set ENDLOGIN=NOW() where ID='" . $rmax[0]['ID'] . "'");
		return $q;
		$q->freeResult(); 
	}
	//e: login handler

	//s: users handler
	public function users_select($id = 0)
	{
		if ($id == 0) {
			return $this->db->query("select * from employees where STATUSID=1 order by FIRSTNAME ASC");
		} else {
			return $this->db->query("select * from employees Where ID=" . $id);
		}
	}

	public function users_insert()
	{
		if (trim($this->request->getPost('txtphoto')) !== '') {
			$_exphoto = explode('/', trim($this->request->getPost('txtphoto')));
			$photo = end($_exphoto);
		} else {
			$photo = '';
		}

		if (trim($this->request->getPost('txtttd')) !== '') {
			$_exphoto = explode('/', trim($this->request->getPost('txtttd')));
			$ttd = end($_exphoto);
		} else {
			$ttd = '';
		}

		if (trim($this->request->getPost('txtparaf')) !== '') {
			$_exphoto = explode('/', trim($this->request->getPost('txtparaf')));
			$paraf = end($_exphoto);
		} else {
			$paraf = '';
		}

		$tgl_lahir = (trim($this->request->getPost('txttgl_lahir'))=='')?NULL:date_saveto_db(trim($this->request->getPost('txttgl_lahir')));

		$data = array(
			'NIK' => trim($this->request->getPost('txtnik')),
			'PWD' => base64_encode(trim($this->request->getPost('txtpassword'))),
			'LEVELID' => trim($this->request->getPost('selgroup')),
			'NIK_ASLI' => trim($this->request->getPost('txtnip')),
			'FIRSTNAME' => trim($this->request->getPost('txtfirstname')),
			'LASTNAME' => trim($this->request->getPost('txtlastname')),
			'GELAR_DEPAN' => trim($this->request->getPost('txtgelar_depan')),
			'GELAR_BELAKANG' => trim($this->request->getPost('txtgelar_belakang')),
			'NAMA_PANGGILAN' => trim($this->request->getPost('txtnama_panggilan')),
			'GENDER' => $this->request->getPost('selgender'),
			'PHONEHOME' => trim($this->request->getPost('txtphone_home')),
			'PHONEMOBILE' => trim($this->request->getPost('txtmobile')),
			'PHONEOFFICE' => trim($this->request->getPost('txtphone_office')),
			'JOBID' => trim($this->request->getPost('seljob')),
			'PROFESI_ID' => trim($this->request->getPost('selprofesi')),
			'DEPTID' => trim($this->request->getPost('selparent')),
			'EMAIL' => trim($this->request->getPost('txtemail')),
			'BRANCHID' => 1,
			'BIRTH_DATE' => $tgl_lahir,
			'BIRTH_PLACE' => trim($this->request->getPost('txttempatlahir')),
			'BLOOD_TYPE' => trim($this->request->getPost('selgoldarah')),
			'ADDRESSHOME' => trim($this->request->getPost('txtalamat')),
			'RTHOME' => trim($this->request->getPost('txtrt')),
			'RWHOME' => trim($this->request->getPost('txtrw')),
			'KODEPOSHOME' => trim($this->request->getPost('txtkodepos')),
			'PROVHOME' => trim($this->request->getPost('selprovinsi')),
			'CITYHOME' => trim($this->request->getPost('selkota')),
			'KECAMATANHOME' => trim($this->request->getPost('selkecamatan')),
			'KELURAHANHOME' => trim($this->request->getPost('selkelurahan')),
			'ADDRESSDOMISILI' => trim($this->request->getPost('txtalamat1')),
			'RTDOMISILI' => trim($this->request->getPost('txtrt1')),
			'RWDOMISILI' => trim($this->request->getPost('txtrw1')),
			'KODEPOSDOMISILI' => trim($this->request->getPost('txtkodepos1')),
			'PROVDOMISILI' => trim($this->request->getPost('selprovinsi1')),
			'CITYDOMISILI' => trim($this->request->getPost('selkota1')),
			'KECAMATANDOMISILI' => trim($this->request->getPost('selkecamatan1')),
			'KELURAHANDOMISILI' => trim($this->request->getPost('selkelurahan1')),
			'PHOTO' => $photo,
			'TTD' => $ttd,
			'PARAF' => $paraf,
			'RELIGION' => trim($this->request->getPost('selagama')),
			'JENIS_IDENTITAS' => trim($this->request->getPost('selidentitas')),
			'NO_IDENTITAS' => trim($this->request->getPost('txtno_identitas')),
			'JENIS_USER' => trim($this->request->getPost('seljenis_user')),
			'CREATEDDATE' => datenow(),
			'CREATEDBY' => session()->get('idp'),
			'STATUSID' => 1
		);
		//print_r($data); exit();
		$builder = $this->db->table('employees');
		$builder->insert($data);
		$last_id =$builder->insertID();
	}

	public function users_upd($id)
	{
		if (trim($this->request->getPost('txtphoto')) !== '') {
			$_exphoto = explode('/', trim($this->request->getPost('txtphoto')));
			$photo = end($_exphoto);
		} else {
			$photo = '';
		}

		if (trim($this->request->getPost('txtttd')) !== '') {
			$_exphoto = explode('/', trim($this->request->getPost('txtttd')));
			$ttd = end($_exphoto);
		} else {
			$ttd = '';
		}

		if (trim($this->request->getPost('txtparaf')) !== '') {
			$_exphoto = explode('/', trim($this->request->getPost('txtparaf')));
			$paraf = end($_exphoto);
		} else {
			$paraf = '';
		}
		$tgl_lahir = (trim($this->request->getPost('txttgl_lahir'))=='')?NULL:date_saveto_db(trim($this->request->getPost('txttgl_lahir')));

		$data = array(
			'NIK' => trim($this->request->getPost('txtnik')),
			'PWD' => base64_encode(trim($this->request->getPost('txtpassword'))),
			'LEVELID' => trim($this->request->getPost('selgroup')),
			'NIK_ASLI' => trim($this->request->getPost('txtnip')),
			'FIRSTNAME' => trim($this->request->getPost('txtfirstname')),
			'LASTNAME' => trim($this->request->getPost('txtlastname')),
			'GELAR_DEPAN' => trim($this->request->getPost('txtgelar_depan')),
			'GELAR_BELAKANG' => trim($this->request->getPost('txtgelar_belakang')),
			'NAMA_PANGGILAN' => trim($this->request->getPost('txtnama_panggilan')),
			'GENDER' => $this->request->getPost('selgender'),
			'PHONEHOME' => trim($this->request->getPost('txtphone_home')),
			'PHONEMOBILE' => trim($this->request->getPost('txtmobile')),
			'PHONEOFFICE' => trim($this->request->getPost('txtphone_office')),
			'JOBID' => trim($this->request->getPost('seljob')),
			'PROFESI_ID' => trim($this->request->getPost('selprofesi')),
			'DEPTID' => trim($this->request->getPost('selparent')),
			'EMAIL' => trim($this->request->getPost('txtemail')),
			'BRANCHID' => 1,
			'BIRTH_DATE' => $tgl_lahir,
			'BIRTH_PLACE' => trim($this->request->getPost('txttempatlahir')),
			'BLOOD_TYPE' => trim($this->request->getPost('selgoldarah')),
			'ADDRESSHOME' => trim($this->request->getPost('txtalamat')),
			'RTHOME' => trim($this->request->getPost('txtrt')),
			'RWHOME' => trim($this->request->getPost('txtrw')),
			'KODEPOSHOME' => trim($this->request->getPost('txtkodepos')),
			'PROVHOME' => trim($this->request->getPost('selprovinsi')),
			'CITYHOME' => trim($this->request->getPost('selkota')),
			'KECAMATANHOME' => trim($this->request->getPost('selkecamatan')),
			'KELURAHANHOME' => trim($this->request->getPost('selkelurahan')),
			'ADDRESSDOMISILI' => trim($this->request->getPost('txtalamat1')),
			'RTDOMISILI' => trim($this->request->getPost('txtrt1')),
			'RWDOMISILI' => trim($this->request->getPost('txtrw1')),
			'KODEPOSDOMISILI' => trim($this->request->getPost('txtkodepos1')),
			'PROVDOMISILI' => trim($this->request->getPost('selprovinsi1')),
			'CITYDOMISILI' => trim($this->request->getPost('selkota1')),
			'KECAMATANDOMISILI' => trim($this->request->getPost('selkecamatan1')),
			'KELURAHANDOMISILI' => trim($this->request->getPost('selkelurahan1')),
			'PHOTO' => $photo,
			'TTD' => $ttd,
			'PARAF' => $paraf,
			'RELIGION' => trim($this->request->getPost('selagama')),
			'JENIS_IDENTITAS' => trim($this->request->getPost('selidentitas')),
			'NO_IDENTITAS' => trim($this->request->getPost('txtno_identitas')),
			'JENIS_USER' => trim($this->request->getPost('seljenis_user')),
			'MODDATE' => datenow(),
			'MODBY' => session()->get('idp'),
			'STATUSID' => 1
		);

		$builder = $this->db->table('employees');
		$builder->where('ID', $id);
		$builder->update($data);
	}

	public function username_insert(){
		
		$data = array(
			'NIK' => trim($this->request->getPost('txtnik')),
			'PWD' => base64_encode(trim($this->request->getPost('txtpassword'))),
			'LEVELID' => trim($this->request->getPost('selgroup')),
			'JENIS_USER' => trim($this->request->getPost('seljenis_user')),
			'CREATEDDATE' => datenow(),
			'CREATEDBY' => session()->get('idp'),
			'STATUSID' => 1
		);
		//print_r($data); exit();
		$builder = $this->db->table('employees');
		$builder->insert($data);
	}

	public function username_upd($id) {
		
		$data = array(
			'NIK' => trim($this->request->getPost('txtnik')),
			'PWD' => base64_encode(trim($this->request->getPost('txtpassword'))),
			'LEVELID' => trim($this->request->getPost('selgroup')),
			'JENIS_USER' => trim($this->request->getPost('seljenis_user')),
			'MODDATE' => datenow(),
			'MODBY' => session()->get('idp'),
			'STATUSID' => 1
		);


		$builder = $this->db->table('employees');
		$builder->where('ID', $id);
		$builder->update($data);

	}	
	public function users_del($id)
	{
		$data = ['STATUSID' => 0];

		$builder = $this->db->table('employees');
		$builder->where('ID', $id);
		$builder->update($data);
	}

	public function users_aktif($id)
	{
		$data = ['STATUSID' => 1];

		$builder = $this->db->table('employees');
		$builder->where('ID', $id);
		$builder->update($data);
	}

	public function count_userlog($date)
	{
		$q = $this->dblogs->query("select count(ID) as val from user_log where ACCESSDATE LIKE '%" . $date . "%'");
		return $q;
		$q->freeResult(); 
	}

	public function users_profesi($id) {
		$q = $this->db->query("select * from employees where PROFESI_ID IN (".$id.") and STATUSID='1' order by FIRSTNAME ASC");
		return $q;
		$q->freeResult(); 
	}

	public function users_by_group($idgroup) {
		$q = $this->db->query("select * from employees where LEVELID IN (".$idgroup.") and STATUSID='1' order by FIRSTNAME ASC");
		return $q;
		$q->freeResult(); 
	}

	public function users_profesi_medis($id) {
		$q = $this->db->query("select * from employees where PROFESI_ID NOT IN (".$id.") and STATUSID='1' order by FIRSTNAME ASC");
		return $q;
		$q->freeResult(); 
	}
	//s: profile
	public function profile_upd($id)
	{
		$data = array(
			'FIRSTNAME' => trim(@$this->request->getPost('txtfirstname')),
			'LASTNAME' => trim(@$this->request->getPost('txtlastname')),
			'PHONEMOBILE' => trim(@$this->request->getPost('txtmobile_phone')),
			'MODDATE' => datenow(),
			'MODBY' => session()->get('idp')
		);

		$this->db->table('employees')->where('ID', $id)->update($data);
	
	}

	public function password_upd($id)
	{
		$data = ['PWD' => base64_encode(trim($this->request->getPost('txtnew_password'))),
			'MODDATE' => datenow(),
			'MODBY' => session()->get('idp')
		];
		$this->db->table('employees')->where('ID', $id)->update($data);
		
	}
	//e:profile

	//e: users handler

	//s: groups
	public function qgroups($id = 0)
	{
		if ($id == 0) {
			return $this->db->query("SELECT * FROM user_level WHERE STATUSID=1");
		} else {
			return $this->db->query("select * from user_level Where ID=" . $id);
		}
	}

	public function groups_insert()
	{
		$data = array(
			'NAME' => trim($this->request->getPost('txtname')),
			'CREATEDDATE' => datenow(),
			'STATUSID' => 1
		);
		$builder = $this->db->table('user_level');
		$builder->insert($data);
	}

	public function groups_upd($id)
	{
		$data = array(
			'NAME' => trim($this->request->getPost('txtname')),
			'MODDATE' => datenow()
		);
		$builder = $this->db->table('user_level');
		$builder->where('ID', $id);
		$builder->update($data);
	}

	public function groups_del($id)
	{
		$data = array('StatusID' => 0);

		$builder = $this->db->table('user_level');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	//e: group

	//s:menu
	public function menu_by_group()
	{
		if (session()->get('levelid') != 1) {
			return $this->db->query("
			select * from menu Where PARENTID=0 and STATUSID=1 and ISMAINMENU=1 and MENUID in
			(
			  select MENUID from level_x_menu Where TYPEID=1 and LEVELID=" . session()->get('levelid') . "
			) ORDER BY length(SEQ),SEQ
			");
		} else {
			return $this->db->query("select * from menu Where STATUSID=1 and ISMAINMENU=1 And PARENTID=0 ORDER BY length(SEQ),SEQ");
		}
	}

	public function menu_by_group_panel($ParentID)
	{
		if (session()->get('levelid') != 1) {
			return $this->db->query("
			select a.*,b.NAME ParentName from menu a left join menu b on a.PARENTID=b.MENUID
			Where a.PARENTID=" . $ParentID . " and a.ISMAINMENU=1 and a.STATUSID=1 and a.MENUID in
			(
				select MENUID from level_x_menu Where TYPEID=1 and LEVELID=" . session()->get('levelid') . "
			)
			order by length(a.SEQ),a.SEQ");
		} else {
			return $this->db->query("select a.*,b.NAME ParentName from menu a left join menu b on a.PARENTID=b.MENUID
			Where a.STATUSID=1 and a.ISMAINMENU=1 And a.PARENTID=".$ParentID." ORDER BY length(a.SEQ),a.SEQ");
		}
	}

	public function qAllMenu()
	{
		$q = $this->db->query("SELECT * FROM menu WHERE STATUSID=1 AND PARENTID=0 ORDER BY length(SEQ),SEQ");
		return $q;
	}

	public function selectMenuAll()
	{
		return $this->db->query('select * from  menu Where STATUSID=1 ORDER BY length(SEQ),SEQ');
	}

	public function selectMenu($start = 0, $limit = 10, $id = 0)
	{
		if ($id == 0) {
			return $this->db->query('select MENUID,NAME from  menu Where STATUSID=1 limit ' . $start . ',' . $limit);
		} else {
			return $this->db->query("select a.MENUID,a.LINEAGE,a.NAME,a.PARENTID,b.NAME ParentName 
			from menu a left join menu b on a.PARENTID=b.MENUID
			Where a.MENUID=" . $id);
		}
	}

	public function sMenu($parentid = 0)
	{
		$q = $this->db->query('SELECT * FROM menu WHERE STATUSID=1 AND ISMAINMENU=1 AND PARENTID=' . $parentid . ' ORDER BY length(SEQ),SEQ');
		return $q;
	}

	public function qGetMenu($id)
	{
		$q = $this->db->query("select * from menu where MENUID='" . $id . "' AND STATUSID='1'");
		return $q;
	}

	public function smenu_nomain($parentid = 0)
	{
		$q = $this->db->query("SELECT * FROM menu WHERE STATUSID=1  AND PARENTID=".$parentid." and ISMAINMENU=0 ORDER BY NAME ASC,length(SEQ),SEQ");
		return $q;
	}

	public function qNode($id)
	{
		$q = $this->db->query("select node.MENUID as node_id,node.NAME as node_name,node.LINKPAGE 
     	,up1.MENUID as up1_id,up1.NAME as up1_name 
     	,up2.MENUID as up2_id,up2.NAME as up2_name 
      	from menu as node
      	left outer join menu as up1 on up1.MENUID = node.PARENTID  
      	left outer join menu as up2 on up2.MENUID = up1.PARENTID  
      	where node.MENUID='" . $id . "' order  by node_name");
		return $q;
	}

	public function insertAccess($idgroup, $idaccess, $idtype)
	{
		$qcek = $this->getAccess($idgroup, $idaccess, $idtype);
		if (count($qcek->getResult()) > 0) {
			$this->db->query("delete from level_x_menu Where LEVELID=" . $idgroup . " 
			and MENUID in  (select MENUID from menu Where concat(',',LINEAGE,',')  like '%," . $idaccess . ",%')
			and TYPEID=" . $idtype);
		} else {
			$qData = $this->selectAccess($idaccess);
			$rData = $qData->getResultArray();
			if ($rData[0]['PARENTID'] != 0) {
				$varLineAge = explode(",", $rData[0]['LINEAGE']);
				foreach ($varLineAge as $row) {
					$qcek1 = $this->getAccess($idgroup, $row, $idtype);
					if (count($qcek1->getResult()) == 0 && $row != 0) {
						$this->db->query("insert into level_x_menu(LEVELID,MENUID,TYPEID) values(" . $idgroup . "," . $row . "," . $idtype . ")");
					}
				}
			} else {
				$this->db->query("insert into level_x_menu(LEVELID,MENUID,TYPEID) values(" . $idgroup . "," . $idaccess . "," . $idtype . ")");
			}
		}
	}
	public function insertAccessMenu($idgroup, $idaccess, $idtype)
	{
		$qcek = $this->getAccess($idgroup, $idaccess, $idtype);
		if (count($qcek->getResult()) > 0) {
			$this->db->query("delete from level_x_menu Where LEVELID=" . $idgroup . " 
			and MenuID in  (select MENUID from menu Where concat(',',LINEAGE,',') like '%," . $idaccess . ",%')
			and TypeID=" . $idtype);
		} else {
			$qData = $this->selectMenu(0, 0, $idaccess);
			$rData = $qData->getResult('array');
			if ($rData[0]['PARENTID'] != 0) {
				$varLineAge = explode(",", $rData[0]['LINEAGE']);
				foreach ($varLineAge as $row) {
					$qcek1 = $this->getAccess($idgroup, $row, $idtype);
					if (count($qcek1->getResult())== 0 && $row != 0) {
						$this->db->query("insert into level_x_menu(LEVELID,MENUID,TYPEID) values(" . $idgroup . "," . $row . "," . $idtype . ")");
					}
				}
			} else {
				$this->db->query("insert into level_x_menu(LEVELID,MENUID,TYPEID) values(" . $idgroup . "," . $idaccess . "," . $idtype . ")");
			}
		}
	}

	public function groups_access_insert($id)
	{
		$this->db->query("delete from level_x_menu where LEVELID=" . $id . "");

		$jumlah = count($this->request->getPost('selcek'));
		$i = 1;

		foreach ($this->request->getPost('selcek') as $idaccess) {
			$this->db->query("insert into level_x_menu(LEVELID,MENUID,TYPEID) values(" . $id . "," . $idaccess . ",1)");
		}
	}

	public function getAccess($idgroup, $idaccess, $idtype = 0)
	{
		return $this->db->query("select MENUID from level_x_menu Where LEVELID=" . $idgroup . " and MENUID=" . $idaccess . " and TypeID=" . $idtype);
	}
	public function cekAccess($idgroup, $idtype = 0)
	{
		return $this->db->query("select MENUID from level_x_menu Where LEVELID=" . $idgroup . " and TYPEID=" . $idtype . "");
	}
	public function selectAccess($id)
	{
		return $this->db->query("select a.MENUID,a.LINEAGE,a.NAME,a.PARENTID,b.NAME ParentName 
		from menu a left join menu b on a.PARENTID=b.MENUID
		Where a.MENUID=" . $id);
	}

	public function menu_insert()
	{
		$rawParentid = $this->request->getPost('txtParentID');
		if ($rawParentid === null || $rawParentid === '') {
			$parentid = 0;
		} else {
			$parentid = trim($rawParentid);
		}
		$mainmenu1 = 0;
		if ($this->request->getPost('selmainmenu')) : 
			foreach($this->request->getPost('selmainmenu') as $mainmenu){
				$mainmenu1 = $mainmenu1.$mainmenu;
			}
			
		endif;


		$data = array(
			'NAME' => trim($this->request->getPost('txtname')),
			'SEQ' => trim($this->request->getPost('txtseq')),
			'PARENTID' => $parentid,
			'CREATEDDATE' => datenow(),
			'CREATEDBY' => session()->get('idp'),
			'LINKPAGE' => trim($this->request->getPost('txtlink')),
			'TARGET' => trim($this->request->getPost('txttarget')),
			'ICON' => trim($this->request->getPost('txticon') ?: 'fa-folder'),
			'ISMAINMENU' => $mainmenu1,
			'KODE_RM' => trim($this->request->getPost('txtkode_rm')),
			'STATUSID' => 1
		);
		$builder = $this->db->table('menu');
		$builder->insert($data);

		$qmaxid = $this->db->query("select max(MENUID) MAXID from menu");
		$rmaxid = $qmaxid->getResult('array');

		if ($parentid != 0) {
			$qparentlineage = $this->db->query("select LINEAGE from menu Where MENUID=" . $parentid);
			$rparentlineage = $qparentlineage->getResult('array');
			$vparentlineage = $rparentlineage[0]['LINEAGE'] . ',' . $rmaxid[0]['MAXID'];
		} else {
			$vparentlineage = $parentid . ',' . $rmaxid[0]['MAXID'];
		}
		return $this->db->query("update menu set LINEAGE='" . $vparentlineage . "' Where MENUID=" . $rmaxid[0]['MAXID']);
	}

	public function menu_upd($id)
	{
		$rawParentid = $this->request->getPost('txtParentID');
		$parentid = ($rawParentid === null || $rawParentid === '') ? 0 : trim($rawParentid);
		$mainmenu1 = 0;
		if ($this->request->getPost('selmainmenu')) : 
			foreach($this->request->getPost('selmainmenu') as $mainmenu){
				$mainmenu1 = $mainmenu1.$mainmenu;
			}
			
		endif;
		$data = array(
			'NAME' => trim($this->request->getPost('txtname')),
			'SEQ' => trim($this->request->getPost('txtseq')),
			'PARENTID' => $parentid,
			'MODDATE' => datenow(),
			'MODBY' => session()->get('idp'),
			'LINKPAGE' => trim($this->request->getPost('txtlink')),
			'TARGET' => trim($this->request->getPost('txttarget')),
			'ICON' => trim($this->request->getPost('txticon') ?: 'fa-folder'),
			'ISMAINMENU' => $mainmenu1,
			'KODE_RM' => trim($this->request->getPost('txtkode_rm')),
			'STATUSID' => 1
		);
		$builder = $this->db->table('menu');
		$builder->where('MENUID', $id);
		$builder->update($data);

		if ($parentid != 0) {
			$qparentlineage = $this->db->query("select LINEAGE from menu Where MENUID=" . $parentid);
			$rparentlineage = $qparentlineage->getResult('array');
			$vparentlineage = $rparentlineage[0]['LINEAGE'] . ',' . $id;
		} else {
			$vparentlineage = $parentid . ',' . $id;
		}
		return $this->db->query("update menu set LINEAGE='" . $vparentlineage . "' Where MENUID=" . $id);
	}

	public function menu_del($id)
	{
		$data = array('STATUSID' => 0);
		$builder = $this->db->table('menu');
		$builder->where('MENUID', $id);
		$builder->update($data);
	}

	//s:menu front
	public function qfrontmenu($id=0) {
		$tbl ='menu'; $orderby = 'length(SEQ),SEQ';
			if ($id == 0) {
				$q = $this->db->query("select * from " . $tbl . " where STATUSID=1 order by ".$orderby."");
			} else {
				$q = $this->db->query("select * from " . $tbl . " where ID='" . $id . "'  LIMIT 1");
			}
			return $q;
			$q->freeResult(); 
		}	
		public function getfrontmenu($id)
		{
			$q = $this->db->query("select * from menu where ID='" . $id . "' AND STATUSID='1'");
			return $q;
		}
	
		public function frontmenu_insert()
		{	

			$mainmenu1 = 0;
			if ($this->request->getPost('selmainmenu')) : 
				foreach($this->request->getPost('selmainmenu') as $mainmenu){
					$mainmenu1 = $mainmenu1.$mainmenu;
				}
			endif;


			$data = array(
				'NAME' => trim($this->request->getPost('txtname')),
				'PARENTID' => 0,
				'LINKPAGE' => $this->request->getPost('txtlink'),
				'TARGET'=>$this->request->getPost('txttarget'),
				'ICON'=>$this->request->getPost('txticon'),
				'KODE_RM'=>trim($this->request->getPost('txtkode_rm')),
				'ISMAINMENU' => $mainmenu1,
				'CREATEDDATE' => datenow(),
				'CREATEDBY' => session()->get('idp'),
				'STATUSID' => 1
			);
			
			$builder = $this->db->table('menu');
			$builder->insert($data);
		}
	
		public function frontmenu_upd($id)
		{
			$mainmenu1 = 0;
			if ($this->request->getPost('selmainmenu')) : 
				foreach($this->request->getPost('selmainmenu') as $mainmenu){
					$mainmenu1 = $mainmenu1.$mainmenu;
				}
			endif;
			
			$data = array(
				'NAME' => trim($this->request->getPost('txtname')),
				'LINKPAGE' => $this->request->getPost('txtlink'),
				'TARGET'=>$this->request->getPost('txttarget'),
				'ICON'=>$this->request->getPost('txticon'),
				'KODE_RM'=>trim($this->request->getPost('txtkode_rm')),
				'ISMAINMENU' => $mainmenu1,
				'MODDATE' => datenow(),
				'MODBY' => session()->get('idp'),
			);
			$builder = $this->db->table('menu');
			$builder->where('MENUID', $id);
			$builder->update($data);
		}
	
		public function frontmenu_del($id)
		{
			$data = array('STATUSID' => 0);
			$builder = $this->db->table('menu');
			$builder->where('MENUID', $id);
			$builder->update($data);
		}
	//e: menu front

	//s:cek akses
	public function have_menu_access($idgroup, $idmenu)
	{
		if ($idgroup > 1) {
			$seekAccess = $this->db->query("select MENUID from level_x_menu Where TYPEID=1 and LEVELID=" . $idgroup . " and MENUID=" . $idmenu);
			if ($seekAccess->getResult()) {
				return true;
			} else {
				return false;
			}
		} else {
			return true;
		}
	}

	//e:cek akses
	//s: bridging
	public function qbridging($id = 0, $where = '')
	{
		if ($id == 0) {
			$q = $this->db->query("select * from setting_bridging where STATUSID=1 " . $where . " order by NAMA ASC");
		} else {
			$q = $this->db->query("select * from setting_bridging where ID='" . $id . "'  LIMIT 1");
		}
		return $q;
	}

	public function bridging_insert()
	{
		$data = array(
			'NAMA' => trim($this->request->getPost('txtname')),
			'INSTANSI' => trim($this->request->getPost('txtinstansi')),
			'URL_REST' => trim($this->request->getPost('txturl')),
			'USERNAME' => trim($this->request->getPost('txtuser')),
			'PASSWD' => trim($this->request->getPost('txtpwd')),
			'TOKEN_KEY' => trim($this->request->getPost('txttoken')),
			'CREATEDDATE' => datenow(),
			'CREATEDBY' => session()->get('idp'),
			'STATUSID' => 1
		);
		$builder = $this->db->table('setting_bridging');
		$builder->insert($data);
	}

	public function bridging_upd($id)
	{
		$data = array(
			'NAMA' => trim($this->request->getPost('txtname')),
			'INSTANSI' => trim($this->request->getPost('txtinstansi')),
			'URL_REST' => trim($this->request->getPost('txturl')),
			'USERNAME' => trim($this->request->getPost('txtuser')),
			'PASSWD' => trim($this->request->getPost('txtpwd')),
			'TOKEN_KEY' => trim($this->request->getPost('txttoken'))
			
		);
		$builder = $this->db->table('setting_bridging');
		$builder->where('ID', $id);
		$builder->update($data);
	}

	public function bridging_del($id)
	{
		$data = array('STATUSID' => 0);
		$builder = $this->db->table('setting_bridging');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	//e: bridging

	//s: divisi
	public function qdivision($id = 0)
	{
		if ($id == 0) {
			$q = $this->db->query("select * from division where STATUSID=1 order by NAME ASC");
		} else {
			$q = $this->db->query("select * from division where ID='" . $id . "'  LIMIT 1");
		}
		return $q;
	}

	public function division_insert()
	{
		if ($this->request->getPost('selparent_div') != "") {
			$parentid = trim($this->request->getPost('selparent_div'));
		} else {
			$parentid = 0;
		}

		$data = array(
			'NAME' => trim($this->request->getPost('txtname')),
			'PARENTID' => trim($this->request->getPost('selparent_div')),
			'LINEAGE' => '0',
			'CREATEDDATE' => datenow(),
			'CREATEDBY' => session()->get('idp'),
			'STATUSID' => 1
		);
		$builder = $this->db->table('division');
		$builder->insert($data);


		$qmaxid = $this->db->query("select max(ID) MAXID from division");
		$rmaxid = $qmaxid->getResult('array');

		if ($parentid != 0) {
			$qparentlineage = $this->db->query("select LINEAGE from division Where ID=" . $parentid);
			$rparentlineage = $qparentlineage->getResult('array');
			$vparentlineage = $rparentlineage[0]['LINEAGE'] . ',' . $rmaxid[0]['MAXID'];
		} else {
			$vparentlineage = $parentid . ',' . $rmaxid[0]['MAXID'];
		}
		return $this->db->query("update division set LINEAGE='" . $vparentlineage . "' Where ID=" . $rmaxid[0]['MAXID']);
	}

	public function division_upd($id)
	{
		$parentid = trim($this->request->getPost('selparent_div'));
		$data = array(
			'NAME' => trim($this->request->getPost('txtname')),
			'PARENTID' => $parentid,
			'MODDATE' => datenow(),
			'MODBY' => session()->get('idp')
		);

		$builder = $this->db->table('division');
		$builder->where('ID', $id);
		$builder->update($data);

		if ($parentid != 0) {
			$qparentlineage = $this->db->query("select LINEAGE from division Where ID=" . $parentid);
			$rparentlineage = $qparentlineage->getResult('array');
			$vparentlineage = $rparentlineage[0]['LINEAGE'] . ',' . $id;
		} else {
			$vparentlineage = $parentid . ',' . $id;
		}
		return $this->db->query("update division set LINEAGE='" . $vparentlineage . "' Where ID=" . $id);
	}

	public function division_del($id)
	{
		$data = array(
			'STATUSID' => 0,
		);
		$builder = $this->db->table('division');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	//e: divisi

	//s: departments
	public function qdep($id = 0)
	{
		if ($id == 0) {
			$q = $this->db->query("select * from departments where STATUSID=1 order by SEQ ASC");
		} else {
			$q = $this->db->query("select * from departments where ID='" . $id . "'  LIMIT 1");
		}
		return $q;
	}

	public function qgetdep($id)
	{
		$q = $this->db->query("select * from departments where ID='" . $id . "'");
		return $q;
	}

	public function dep_insert()
	{
	
		if ($this->request->getPost('txtParentID') != "") {
			$parentid = trim($this->request->getPost('txtParentID'));
		} else {
			$parentid = 0;
		}

		$data = array(
			'NAME' => trim($this->request->getPost('txtname')),
			'PARENTID' => trim($this->request->getPost('txtParentID')),
			'LINEAGE' => '0',
			'KODE' => trim($this->request->getPost('txtkode')),
			'SEQ' => trim($this->request->getPost('txtseq')),
			'CREATEDDATE' => datenow(),
			'CREATEDBY' => session()->get('idp'),
			'STATUSID' => 1
		);
		$builder = $this->db->table('departments');
		$builder->insert($data);


		$qmaxid = $this->db->query("select max(ID) MAXID from departments");
		$rmaxid = $qmaxid->getResult('array');

		if ($parentid != 0) {
			$qparentlineage = $this->db->query("select LINEAGE from departments Where ID=" . $parentid);
			$rparentlineage = $qparentlineage->getResult('array');
			$vparentlineage = $rparentlineage[0]['LINEAGE'] . ',' . $rmaxid[0]['MAXID'];
		} else {
			$vparentlineage = $parentid . ',' . $rmaxid[0]['MAXID'];
		}
		return $this->db->query("update departments set LINEAGE='" . $vparentlineage . "' Where ID=" . $rmaxid[0]['MAXID']);
	}

	public function dep_upd($id)
	{
		$parentid = trim($this->request->getPost('txtParentID'));
		$data = array(
			'NAME' => trim($this->request->getPost('txtname')),
			'PARENTID' => $parentid,
			'KODE' => trim($this->request->getPost('txtkode')),
			'SEQ' => trim($this->request->getPost('txtseq')),
			'MODDATE' => datenow(),
			'MODBY' => session()->get('idp')
		);

		$builder = $this->db->table('departments');
		$builder->where('ID', $id);
		$builder->update($data);

		if ($parentid != 0) {
			$qparentlineage = $this->db->query("select LINEAGE from departments Where ID=" . $parentid);
			$rparentlineage = $qparentlineage->getResult('array');
			$vparentlineage = $rparentlineage[0]['LINEAGE'] . ',' . $id;
		} else {
			$vparentlineage = $parentid . ',' . $id;
		}
		return $this->db->query("update departments set LINEAGE='" . $vparentlineage . "' Where ID=" . $id);
	}

	public function dep_del($id)
	{
		$data = array(
			'STATUSID' => 0,
		);
		$builder = $this->db->table('departments');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	//e: departments

	//s: fakultas
	public function qfakultas($id = 0)
	{
		if ($id == 0) {
			$q = $this->db->query("select * from m_fakultas where STATUSID=1 order by NAMA ASC");
		} else {
			$q = $this->db->query("select * from m_fakultas where ID='" . $id . "'  LIMIT 1");
		}
		return $q;
	}

	public function fakultas_insert()
	{
		$data = array(
			'NAMA' => trim($this->request->getPost('txtname')),
			'STATUSID' => 1
		);
		$builder = $this->db->table('m_fakultas');
		$builder->insert($data);
	}

	public function fakultas_upd($id)
	{
		$data = array(
			'NAME' => trim($this->request->getPost('txtname'))
			
		);

		$builder = $this->db->table('m_fakultas');
		$builder->where('ID', $id);
		$builder->update($data);
	}

	public function fakultas_del($id)
	{
		$data = array(
			'STATUSID' => 0,
		);
		$builder = $this->db->table('m_fakultas');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	//e: fakultas

	//s: jurusan
	public function qjurusan($id = 0)
	{
		if ($id == 0) {
			$q = $this->db->query("select * from m_jurusan where STATUSID=1 order by NAMA ASC");
		} else {
			$q = $this->db->query("select * from m_jurusan where ID='" . $id . "'  LIMIT 1");
		}
		return $q;
	}

	public function jurusan_x_fakultas($idfakultas)
	{
		$q = $this->db->query("select * from m_jurusan where IDFAKULTAS='".$idfakultas."' order by NAMA ASC");
		return $q;
	}

	public function jurusan_insert()
	{
		$data = array(
			'NAMA' => trim($this->request->getPost('txtname')),
			'IDFAKULTAS' => trim($this->request->getPost('selfakultas')),
			'STATUSID' => 1
		);
		$builder = $this->db->table('m_jurusan');
		$builder->insert($data);
	}

	public function jurusan_upd($id)
	{
		$data = array(
			'NAME' => trim($this->request->getPost('txtname')),
			'IDFAKULTAS' => trim($this->request->getPost('selfakultas')),
			
		);

		$builder = $this->db->table('m_jurusan');
		$builder->where('ID', $id);
		$builder->update($data);
	}

	public function jurusan_del($id)
	{
		$data = array(
			'STATUSID' => 0,
		);
		$builder = $this->db->table('m_jurusan');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	//e: jurusan

	//s: jobs
	public function qjobs($id = 0)
	{
		if ($id == 0) {
			$q = $this->db->query("select * from jobs where STATUSID=1 order by JOBTITLE ASC");
		} else {
			$q = $this->db->query("select * from jobs where ID='" . $id . "'  LIMIT 1");
		}
		return $q;
	}

	public function jobs_insert()
	{
		$data = array(
			'NAME' => trim($this->request->getPost('txtname')),
			'JOBTITLE' => trim($this->request->getPost('txtjob')),
			'STATUSID' => 1
		);
		$builder = $this->db->table('jobs');
		$builder->insert($data);
	}

	public function jobs_upd($id)
	{
		$data = array(
			'NAME' => trim($this->request->getPost('txtname')),
			'JOBTITLE' => trim($this->request->getPost('txtjob'))
		);

		$builder = $this->db->table('jobs');
		$builder->where('ID', $id);
		$builder->update($data);
	}

	public function jobs_del($id)
	{
		$data = array(
			'STATUSID' => 0,
		);
		$builder = $this->db->table('jobs');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	//e: jobs

	//s: profesi
	public function qprofesi($id = 0)
	{
		if ($id == 0) {
			$q = $this->db->query("select * from profesi where STATUSID=1 order by NAME ASC");
		} else {
			$q = $this->db->query("select * from profesi where ID='" . $id . "'  LIMIT 1");
		}
		return $q;
	}

	public function getprofesi($id)
	{
		$q = $this->db->query("select * from profesi where ID='" . $id . "'  LIMIT 1");
		if ($q->getNumRows() > 0) {
			$row = $q->getResultArray();
			$nama = $row[0]['NAME'];
		} else {
			$nama = '';
		} 
		return $nama;
	}

	public function profesi_insert()
	{
		$data = array(
			'NAME' => trim($this->request->getPost('txtname')),
			'CREATEDDATE' => datenow(),
			'CREATEDBY' => session()->get('idp'),
			'STATUSID' => 1
		);
		$builder = $this->db->table('profesi');
		$builder->insert($data);
	}

	public function profesi_upd($id)
	{
		$data = array('NAME' => trim($this->request->getPost('txtname')));
		$builder = $this->db->table('profesi');
		$builder->where('ID', $id);
		$builder->update($data);
	}

	public function profesi_del($id)
	{
		$data = array('STATUSID' => 0);
		$builder = $this->db->table('profesi');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	//e: profesi

	//s: dokter
	public function qdokter($id = 0)
	{
		if ($id == 0) {
			$q = $this->db->query("select * from v_alldokter where STATUSID=1 order by FIRSTNAME ASC");
		} else {
			$q = $this->db->query("select * from v_alldokter where ID='" . $id . "'  LIMIT 1");
		}
		return $q;
	}

	public function get_dokter_spesifik($addwhere='')
	{
		
		$q = $this->db->query("select * from v_alldokter where STATUSID=1 ".$addwhere." order by FIRSTNAME ASC");
		return $q;
	}

	public function qdokter_perday_poly($hari='',$poly=''){
		$q = $this->db->query("select a.*,b.fullname from m_jadwal_dokter  a left join v_alldokter b on a.IDDOKTER=b.ID where a.HARI='".$hari."' and a.KDPOLY='".$poly."' and a.STATUSID='1'  order by b.fullname asc");
		
		return $q;

	}

	public function qdokter_perday_poly_1($hari='',$poly='',$kddokter=''){
		$q = $this->db->query("select a.*,b.fullname from m_jadwal_dokter  a left join v_alldokter b on a.IDDOKTER=b.ID where a.HARI='".$hari."' and a.KDPOLY='".$poly."' and IDDOKTER='".$kddokter."' and a.STATUSID='1'  order by b.fullname asc limit 1");
		
		return $q;

	}

	public function dokter_setklinik($idemp, $kdpoly) {
		$data = array(
			'KDPOLY' => $kdpoly
		);
		$builder = $this->db->table('employees');
		$builder->where('ID', $idemp);
		$builder->update($data);
	}
	//e: dokter

	//s: jadwal dokter
	public function qjadwaldokter($id=0)
	 { 
	   if ($id==0) {
	     $q = $this->db->query("select * from m_jadwal_dokter where STATUSID=1 order by IDDOKTER ASC");
	   } else {
		 $q = $this->db->query("select * from m_jadwal_dokter where ID='".$id."' limit 1");
		
	   }
	   return $q;
	   $q->freeResult(); 
	 }
	 
	public function jadwaldokter_insert() {
	$fpost = $this->request->getPost();	

	$data = array(
	'IDDOKTER' => trim(@$fpost['seldokter']),
	'KDPOLY' => @$fpost['selklinik'],
	'HARI' => @$fpost['selnama_hari'],
	'JAM_MULAI' => trim(@$fpost['txtjam_mulai']),
  	'JAM_SELESAI' =>  trim(@$fpost['txtjam_selesai']),
	'KUOTA_PENGUNJUNG'=>  trim(@$fpost['txtkuota']),
	'KUOTA_JKN'=>  trim(@$fpost['txtkuota_jkn']),
	'KUOTA_NONJKN'=>  trim(@$fpost['txtkuota_nonjkn']),
	'STATUS_PRAKTIK'=> @$fpost['selstatus_praktik'],
	'CATATAN'=> trim(@$fpost['txtcatatan']),
	'CREATED_DATE'=>datenow(),
	'CREATED_BY'=> session()->get('idp'),
   	'STATUSID' => 1
      );

	  $builder = $this->db->table('m_jadwal_dokter');
	  $builder->insert($data);
	}

	public function jadwaldokter_upd($id) {	
		$fpost = $this->request->getPost();	

		$data = array(
		'IDDOKTER' => trim(@$fpost['seldokter']),
		'KDPOLY' => @$fpost['selklinik'],
		'HARI' => @$fpost['selnama_hari'],
		'JAM_MULAI' => trim(@$fpost['txtjam_mulai']),
		'JAM_SELESAI' =>  trim(@$fpost['txtjam_selesai']),
		'KUOTA_PENGUNJUNG'=>  trim(@$fpost['txtkuota']),
		'KUOTA_JKN'=>  trim(@$fpost['txtkuota_jkn']),
		'KUOTA_NONJKN'=>  trim(@$fpost['txtkuota_nonjkn']),
		'STATUS_PRAKTIK'=> @$fpost['selstatus_praktik'],
		'CATATAN'=> trim(@$fpost['txtcatatan']),
		'MOD_DATE'=>datenow(),
		'MOD_BY'=> session()->get('idp'),
		
		);
	  $builder = $this->db->table('m_jadwal_dokter');
	  $builder->where('ID', $id);
	  $builder->update($data);
	 }

	  public function jadwaldokter_del($id) {
	$data = array(
   'STATUSID' => 0,
    );
	$builder = $this->db->table('m_jadwal_dokter');
	$builder->where('ID', $id);
	$builder->update($data);
	}

	//e: jadwal dokter

	//s: perawat
	public function qperawat($id = 0)
	{
		if ($id == 0) {
			$q = $this->db->query("select * from v_allperawat where STATUSID=1 order by FIRSTNAME  ASC");
		} else {
			$q = $this->db->query("select * from v_allperawat  where ID='" . $id . "'  LIMIT 1");
		}
		return $q;
	}

	//e: perawat
   
	//s: poly / klinik
	public function qpoly($id=0)
	 { 
	   if ($id==0) {
	     $q = $this->db->query("select * from m_poly where STATUSID=1 order by NAMA ASC");
	   } else {
		 $q = $this->db->query("select * from m_poly where ID='".$id."' limit 1");
		
	   }
	   return $q;
	   $q->freeResult(); 
	 }

	 public function qpoly_1($addwhere) {
		$q = $this->db->query("select * from m_poly where STATUSID=1 ".$addwhere." order by NAMA ASC");
		return $q;
		$q->freeResult(); 
	 }
	 
	public function poly_insert() {
	$fingerprint =hand_checkbox(@$this->request->getPost('selfinger'));
	$eksekutif =hand_checkbox(@$this->request->getPost('seleksekutif'));
	$data = array(
	'NAMA' => trim($this->request->getPost('txtname')),
	'JENISPOLY' => $this->request->getPost('seljenis'),
	'DEPTID' => $this->request->getPost('selparent'),
	'KODE_BPJS' => trim($this->request->getPost('txtkode_bpjs')),
  	'FINGERPRINT' => @$fingerprint,
	'EKSEKUTIF'=> @$eksekutif, 
	'WAKTU_LAYANAN'=> trim($this->request->getPost('txtwaktu')),
	'PROPORSI_JKN'=> trim($this->request->getPost('txtproporsi_jkn')),
	'CREATEDDATE'=>datenow(),
	'CREATEDBY'=> session()->get('idp'),
   	'STATUSID' => 1
      );

	  $builder = $this->db->table('m_poly');
	  $builder->insert($data);
	}

	public function poly_upd($id) {	
	$fingerprint =hand_checkbox(@$this->request->getPost('selfinger'));
	$eksekutif =hand_checkbox(@$this->request->getPost('seleksekutif'));
	$data = array(
		'NAMA' => trim($this->request->getPost('txtname')),
		'JENISPOLY' => $this->request->getPost('seljenis'),
   		'DEPTID' => $this->request->getPost('selparent'),
		'KODE_BPJS' => trim($this->request->getPost('txtkode_bpjs')),
		'FINGERPRINT' => @$fingerprint,
		'EKSEKUTIF'=> @$eksekutif, 
		'WAKTU_LAYANAN'=> trim($this->request->getPost('txtwaktu')),
		'PROPORSI_JKN'=> trim($this->request->getPost('txtproporsi_jkn')),
		'MOD_DATE'=>datenow(),
		'MOD_BY'=> session()->get('idp'),
	
      );
	  $builder = $this->db->table('m_poly');
	  $builder->where('ID', $id);
	  $builder->update($data);
	 }

	  public function poly_del($id) {
	$data = array(
   'STATUSID' => 0,
    );
	$builder = $this->db->table('m_poly');
	$builder->where('ID', $id);
	$builder->update($data);
	}

	//e: poly / klinik
	//s: kamarkelas
	public function qkamarkelas($id=0)
	 { 
		if ($id==0) {
			$q = $this->db->query("select * from m_ruang where STATUSID=1 order by NAMA ASC");
		  } else {
			$q = $this->db->query("select * from m_ruang where ID='".$id."' limit 1");
		   
		  }
		  return $q;
		  $q->freeResult(); 
	 }

	public function kamarkelas_insert() {
	$data = array(
   'NAMA' => trim($this->request->getPost('txtname')),
   'KELAS' => $this->request->getPost('selkelas'),
   'JUMLAH_TT' => 0,
   'EXTRA_BED' => 0,
   'DEPTID' => trim($this->request->getPost('selparent')),
   'FASILITAS' => trim($this->request->getPost('txtfasilitas')),
   'KETERANGAN' => trim($this->request->getPost('txtketerangan')),
   'NO_RUANG' => trim($this->request->getPost('txtno_ruang')),
   'KELOMPOKTARIF' => trim($this->request->getPost('selkelompok_tarif')),
   'KODETARIF' => trim($this->request->getPost('seltarif')),
   'CREATED_DATE'=>datenow(),
   'CREATED_BY'=> session()->get('idp'),
   'STATUSID' => 1
    );
      
      //print_r($data); exit;
	  $builder = $this->db->table('m_ruang');
	  $builder->insert($data);
	}

	public function kamarkelas_upd($id) {
		$data = array(
			'NAMA' => trim($this->request->getPost('txtname')),
			'KELAS' => $this->request->getPost('selkelas'),
			'DEPTID' => trim($this->request->getPost('selparent')),
			'FASILITAS' => trim($this->request->getPost('txtfasilitas')),
			'KETERANGAN' => trim($this->request->getPost('txtketerangan')),
			'NO_RUANG' => trim($this->request->getPost('txtno_ruang')),
			'KELOMPOKTARIF' => trim($this->request->getPost('selkelompok_tarif')),
			'KODETARIF' => trim($this->request->getPost('seltarif'))
      );
      $builder = $this->db->table('m_ruang');
	  $builder->where('ID', $id);
	  $builder->update($data);

	 }

	public function kamarkelas_del($id) {
		 $data = array('STATUSID' => 0);
		 $builder = $this->db->table('m_ruang');
		 $builder->where('ID', $id);
		 $builder->update($data);
	}
	//e: kamarkelas

	//s: unit
	public function qunit($id = 0)
	{
		if ($id == 0) {
			$q = $this->db->query("select * from unit where STATUSID=1 order by NAME ASC");
		} else {
			$q = $this->db->query("select * from unit where ID='" . $id . "'  LIMIT 1");
		}
		return $q;
	}

	public function unit_insert()
	{
		$data = array(
			'CODE' => trim($this->request->getPost('txtkode')),
			'NAME' => trim($this->request->getPost('txtname')),
			'CREATEDDATE' => datenow(),
			'CREATEDBY' => session()->get('idp'),
			'STATUSID' => 1
		);
		$builder = $this->db->table('unit');
		$builder->insert($data);
	}

	public function unit_upd($id)
	{
		$data = array('CODE' => trim($this->request->getPost('txtkode')),'NAME' => trim($this->request->getPost('txtname')));
		$builder = $this->db->table('unit');
		$builder->where('ID', $id);
		$builder->update($data);
	}

	public function unit_del($id)
	{
		$data = array('STATUSID' => 0);
		$builder = $this->db->table('unit');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	//e: unit

	//s: kelas
	public function qkelas($id = 0)
	{
		if ($id == 0) {
			$q = $this->db->query("select * from m_kelas where STATUSID=1 order by ID ASC");
		} else {
			$q = $this->db->query("select * from m_kelas where ID='" . $id . "'  LIMIT 1");
		}
		return $q;
	}

	public function get_kelas($id){
		$q = $this->qkelas($id);
		if ($q->getNumRows() > 0 ) {
			$rk = $q->getResultArray();
			$namakelas = @$rk[0]['KELAS'];
		} else {
			$namakelas = '';
		}
		
		
		return  $namakelas;
	}

	public function kelas_insert()
	{
		$data = array(
			'KELAS' => trim($this->request->getPost('txtname')),
			'STATUSID' => 1
		);
		$builder = $this->db->table('m_kelas');
		$builder->insert($data);
	}

	public function kelas_upd($id)
	{
		$data = array('KELAS' => trim($this->request->getPost('txtname')));
		$builder = $this->db->table('m_kelas');
		$builder->where('ID', $id);
		$builder->update($data);
	}

	public function kelas_del($id)
	{
		$data = array('STATUSID' => 0);
		$builder = $this->db->table('m_kelas');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	//e: kelas

	//s: penjamin 
	public function qpenjamin($id = 0)
	{
		if ($id == 0) {
			$q = $this->db->query("select * from m_carabayar where STATUSID=1 order by NAMA ASC");
		} else {
			$q = $this->db->query("select * from m_carabayar where ID='" . $id . "'  LIMIT 1");
		}
		return $q;
		$q->freeResult();
	}

	public function qpenjamin_1($addwhere='')
	{
	
		$q = $this->db->query("select * from m_carabayar where STATUSID=1 ".$addwhere." order by NAMA ASC");
		return $q;
		$q->freeResult();
	}


	public function qpenjamin_all($id)
	{
		if ($id == 0) {
			$q = $this->db->query("select * from m_carabayar order by NAMA ASC");
		} else {
			$q = $this->db->query("select * from m_carabayar where ID='" . $id . "'  LIMIT 1");
		}
		return $q;
		$q->freeResult();
	}

	public function penjamin_insert()
	{
		$data = array(
			'NAMA' => trim($this->request->getPost('txtname')),
			'ORDERS' => trim($this->request->getPost('txtorders')),
			'JKN' => trim($this->request->getPost('seljkn')),
			'ASURANSI' => trim($this->request->getPost('selasuransi')),
			'STATUSID' => 1
		);
		$builder = $this->db->table('m_carabayar');
		$builder->insert($data);
	}

	public function penjamin_upd($id)
	{
		$data = array(
			'NAMA' => trim($this->request->getPost('txtname')),
			'ORDERS' => trim($this->request->getPost('txtorders')),
			'JKN' => trim($this->request->getPost('seljkn')),
			'ASURANSI' => trim($this->request->getPost('selasuransi'))
		);
		$builder = $this->db->table('m_carabayar');
		$builder->where('ID', $id);
		$builder->update($data);
	}

	public function penjamin_del($id)
	{
		$data = array('STATUSID' => 0);
		$builder = $this->db->table('m_carabayar');
		$builder->where('ID', $id);
		$builder->update($data);
	}

	public function qpenjamin_cob($id=0){	
		if ($id==0){
			$q=$this->db->query("select * from m_cob where STATUSID=1 order by NAMA ASC");
		} else {
			$q=$this->db->query("select * from m_cob where ID='".$id."' LIMIT 1");
		}
		return $q;
		$q->freeResult();
	
	}
	//e: penjamin 

	//s: icd 9
	public function qicd9($id = 0)
	{
		if ($id == 0) {
			$q = $this->db->query("select * from icd9 where STATUSID=1 order by KODE ASC");
		} else {
			$q = $this->db->query("select * from icd9 where KODE='" . $id . "'  LIMIT 1");
		}
		return $q;
	}

	public function icd9_insert()
	{
		$data = array(
			'KODE' => trim($this->request->getPost('txtkode')),
			'DESKRIPSI_PANJANG' => trim($this->request->getPost('txtpanjang')),
			'DESKRIPSI_PENDEK' => trim($this->request->getPost('txtpendek')),
			'STATUSID' => 1
		);
		$builder = $this->db->table('icd9');
		$builder->insert($data);
	}

	public function icd9_upd($id)
	{
		$data = array(
			'KODE' => trim($this->request->getPost('txtkode')),
			'DESKRIPSI_PANJANG' => trim($this->request->getPost('txtpanjang')),
			'DESKRIPSI_PENDEK' => trim($this->request->getPost('txtpendek')),
		);
		$builder = $this->db->table('icd9');
		$builder->where('ID', $id);
		$builder->update($data);
	}

	public function icd9_del($id)
	{
		$data = array('STATUSID' => 0);
		$builder = $this->db->table('icd9');
		$builder->where('KODE', $id);
		$builder->update($data);
	}

	public function get_icd9( $id ) {
		$sql = $this->db->query( "select KODE,DESKRIPSI_PANJANG from icd9 where KODE ='" . trim( $id ) . "' limit 1" );
		if ( $sql->getNumRows() > 0 ) {
		  $data = $sql->getResultArray();
		  $val = $data[ 0 ][ 'KODE' ] . ' - ' . $data[ 0 ][ 'DESKRIPSI_PANJANG' ];
		} else {
		  $val = '';
		}
		return $val;
	  }
	
	  public function get_icd9_1( $id ) {
		$q = $this->db->query( "select * from icd9 where KODE ='" . trim( $id ) . "' limit 1" );
		return $q;
		$q->freeResult();
	  }
	//e: icd 9

	//s: icd 10
	public function qicd10($id = 0)
	{
		if ($id == 0) {
			$q = $this->db->query("select * from icd10 where STATUSID=1 order by KODE ASC");
		} else {
			$q = $this->db->query("select * from icd10 where ID='" . $id . "'  LIMIT 1");
		}
		return $q;
	}

	public function icd10_insert()
	{
		$data = array(
			'KODE' => trim($this->request->getPost('txtkode')),
			'JENIS_PENYAKIT' => trim($this->request->getPost('txtjenis_penyakit')),
			'JENIS_PENYAKIT_LOKAL' => trim($this->request->getPost('txtjenis_penyakit_lokal')),
			'DTD' => trim($this->request->getPost('txtdtd')),
			'SEBAB_PENYAKIT' => trim($this->request->getPost('txtsebab_penyakit')),
			'STATUSID' => 1
		);
		$builder = $this->db->table('icd10');
		$builder->insert($data);
	}

	public function icd10_upd($id)
	{
		$data = array(
			'KODE' => trim($this->request->getPost('txtkode')),
			'JENIS_PENYAKIT' => trim($this->request->getPost('txtjenis_penyakit')),
			'JENIS_PENYAKIT_LOKAL' => trim($this->request->getPost('txtjenis_penyakit_lokal')),
			'DTD' => trim($this->request->getPost('txtdtd')),
			'SEBAB_PENYAKIT' => trim($this->request->getPost('txtsebab_penyakit')),
		);
		$builder = $this->db->table('icd10');
		$builder->where('ID', $id);
		$builder->update($data);
	}

	public function icd10_del($id)
	{
		$data = array('STATUSID' => 0);
		$builder = $this->db->table('icd10');
		$builder->where('ID', $id);
		$builder->update($data);
	}

	public function get_icd10( $id ) {
		$sql = $this->db->query( "select KODE,JENIS_PENYAKIT from icd10 where KODE ='" . trim( $id ) . "' limit 1" );
		if ( $sql->getNumRows() > 0 ) {
		  $data = $sql->getResultArray();
		  $val = $data[ 0 ][ 'KODE' ] . ' - ' . $data[ 0 ][ 'JENIS_PENYAKIT' ];
		} else {
		  $val = '';
		}
		return $val;
	  }
	
	  public function get_icd10_1( $id ) {
		$q = $this->db->query( "select * from icd10 where KODE='" . trim( $id ) . "' limit 1" );
		return $q;
		$q->freeResult();
	  }
	
	//e: icd 10

	//s: tarif & tindakan
	public function qtarif($id = 0)
	{
		if ($id == 0) {
			$q = $this->db->query("select * from m_tarif where STATUSID=1 order by KODE_TARIF ASC");
		} else {
			$q = $this->db->query("select * from m_tarif where ID='" . $id . "'  LIMIT 1");
		}
		return $q;
	}

	public function qtarif_1($addwhere)
	{
		$q = $this->db->query("select * from m_tarif where STATUSID!=2 ".$addwhere." order by NAMA_TARIF ASC");
		return $q;
		$q->freeResult();
	}

	public function qtarif_aktif($addwhere)
	{
		$q = $this->db->query("select * from v_tarif_aktif where STATUSID!=2 ".$addwhere." order by NAMA_TARIF ASC");
		return $q;
		$q->freeResult();
	}

	
	public function tarif_insert()
	{
		
		$fpost = $this->request->getPost();
		$data_ins = array(
			'NAMA_TARIF'=>trim(@$fpost['txtnama']),
			'ID_UNIT'=>trim(@$fpost['selparent']),
			'ID_KELOMPOK'=>trim(@$fpost['selkelompok_tarif']),
			'ID_KELOMPOK_PASIEN'=>trim(@$fpost['selkelompok_pasien']),
			'ID_KELOMPOK_EKLAIM'=>trim(@$fpost['selkelompok_eklaim']),
			'SATUAN'=>trim(@$fpost['selsatuan']),
			'ID_KELAS'=>trim(@$fpost['selkelas']),
			'TARIF'=>trim(@$fpost['txtnominal']),
  		'CATATAN'=>trim(@$fpost['txtcatatan']),
			'CREATED_DATE'=>datenow(),
			'CREATED_BY'=> session()->get('idp'),
			'STATUSID' => 1
		);
		//print_r($data_ins); exit;
		
		$builder = $this->db->table('m_tarif');
		$builder->insert($data_ins);

		$idtarif_new = $this->db->insertID();

		//update KODE TARIF
		$kode_tarif = trim($fpost['selkelompok_tarif']).'.'.$this->db->insertID();
		$data_upd = array(
			'KODE_TARIF' => $kode_tarif
		);
		$builder = $this->db->table('m_tarif');
		$builder->where('ID', $idtarif_new);
		$builder->update($data_upd);

		//insert detail tarif
		// $qdt = $this->db->query("select ID,KELAS from m_kelas where STATUSID='1'");
		// foreach ($qdt->getResultArray() as $rdt) {
			$data_ins1 = array(
				'ID_TARIF'=>$idtarif_new,
				'ID_SKTARIF'=>@$fpost['selsktarif'],
				'MASA_BERLAKU'=>date_saveto_db(@$fpost['txttgl'],1),
				'ID_KELAS'=>@$fpost['selkelas'],
				'TOTAL_TARIF'=>trim(@$fpost['txtnominal']),
				'CREATED_DATE'=>datenow(),
				'CREATED_BY'=> session()->get('idp'),
				'STATUSID' => 1
			);
			$builder = $this->db->table('m_tarif_detail');
			$builder->insert($data_ins1);
		// }

	}

	public function tarif_upd($id)
	{
		$fpost = $this->request->getPost();
		$kode_tarif = trim($fpost['selkelompok_tarif']).'.'.$id;
		$data_upd = array(
			'NAMA_TARIF'=>trim($fpost['txtnama']),
			'KODE_TARIF' => $kode_tarif,
			'ID_UNIT'=>trim(@$fpost['selparent']),
			'ID_KELOMPOK'=>trim(@$fpost['selkelompok_tarif']),
			'ID_KELOMPOK_PASIEN'=>trim(@$fpost['selkelompok_pasien']),
			'ID_KELOMPOK_EKLAIM'=>trim(@$fpost['selkelompok_eklaim']),
			'SATUAN'=>trim($fpost['selsatuan']),
			'CATATAN'=>trim($fpost['txtcatatan']),
			'STATUSID'=>$fpost['selstatus'],
  		'MOD_DATE'=>datenow(),
			'MOD_BY'=> session()->get('idp')
		);
		$builder = $this->db->table('m_tarif');
		$builder->where('ID', $id);
		$builder->update($data_upd);

		//update detail tarif
		// $this->db->query("delete from m_tarif_detail where ID_TARIF='".$id."'");
		// $qdt = $this->db->query("select ID,KELAS from m_kelas where STATUSID='1'");
		// foreach ($qdt->getResultArray() as $rdt) {
		// 	$data_ins1 = array(
		// 		'ID_TARIF'=>$id,
		// 		'ID_SKTARIF'=>0,
		// 		'ID_KELAS'=>$rdt['ID'],
		// 		'JASA_ADMINISTRASI'=>0,
		// 		'JASA_MEDIS'=>0,
		// 		'JASA_PARAMEDIS'=>0,
		// 		'JASA_SEWA_ALAT'=>0,
		// 		'TOTAL_TARIF'=>trim($fpost['txttarif']),
		// 		'CREATED_DATE'=>datenow(),
		// 		'CREATED_BY'=> session()->get('idp'),
		// 		'STATUSID' => 1
		// 	);
		// 	$builder = $this->db->table('m_tarif_detail');
		// 	$builder->insert($data_ins1);
		// }

	}

	public function tarif_del($id)
	{
		$data = array('STATUSID' => 0);
		$builder = $this->db->table('m_tarif');
		$builder->where('ID', $id);
		$builder->update($data);
	}

	public function qdetail_tarif($id = 0)
	{
		if ($id == 0) {
			$q = $this->db->query("select * from m_tarif_detail where STATUSID=1 order by  ID_KELAS ASC");
		} else {
			$q = $this->db->query("select * from  m_tarif_detail where STATUSID=1 AND ID='" . $id . "'  LIMIT 1");
		}
		return $q;
	}

	public function qdetail_tarif_kelompokpasien($idtarif,$idkelompok_pasien='') {
		if ($idkelompok_pasien!='') {
			$q = $this->db->query("select * from m_tarif_detail where STATUSID=1 AND ID_TARIF='".$idtarif."' and IDKELOMPOK_PASIEN='".$idkelompok_pasien."' order by ID DESC limit 1");
		} else {
			$q = $this->db->query("select * from m_tarif_detail where STATUSID=1 AND ID_TARIF='".$idtarif."' order by ID DESC limit 1");
		}
		return $q;
		$q->freeResult();
	} 

	public function qdetail_tarif_kelompokpasien_kelas($idtarif,$idkelompok_pasien='',$kelas='') {
		if ($idkelompok_pasien!='') {
			$q = $this->db->query("select * from m_tarif_detail where STATUSID=1 AND ID_TARIF='".$idtarif."' and IDKELOMPOK_PASIEN='".$idkelompok_pasien."' and ID_KELAS='".$kelas."' order by ID DESC limit 1");
		} else {
			$q = $this->db->query("select * from m_tarif_detail where STATUSID=1 AND ID_TARIF='".$idtarif."' order by ID DESC limit 1");
		}
		return $q;
		$q->freeResult();
	} 

	public function detail_tarif_insert()
	{
		
		$fpost = $this->request->getPost();
		$data_ins = array('ID_TARIF'=>@$fpost['txtidtarif'],
			'ID_SKTARIF'=>@$fpost['selsktarif'],
			'IDKELOMPOK_PASIEN'=>@$fpost['selkelompok_pasien'],
			'MASA_BERLAKU'=>date_saveto_db($fpost['txttgl'],1),
			'ID_KELAS'=>@$fpost['selkelas'],
			'TOTAL_TARIF'=>trim(@$fpost['txtnominal']),
			'CREATED_DATE'=>datenow(),
			'CREATED_BY'=> session()->get('idp'),
			'STATUSID' => 1);
		$builder = $this->db->table('m_tarif_detail');
		$builder->insert($data_ins);

	}	

	public function detail_tarif_upd($id)
	{
		$fpost = $this->request->getPost();
		$data_ins = array('ID_TARIF'=>@$fpost['txtidtarif'],
			'ID_SKTARIF'=>@$fpost['selsktarif'],
			'IDKELOMPOK_PASIEN'=>@$fpost['selkelompok_pasien'],
			'MASA_BERLAKU'=>date_saveto_db(@$fpost['txttgl'],1),
			'ID_KELAS'=>@$fpost['selkelas'],
			'TOTAL_TARIF'=>trim($fpost['txtnominal']),
			'MOD_DATE'=>datenow(),
			'MOD_BY'=> session()->get('idp'));
		$builder = $this->db->table('m_tarif_detail');
		$builder->where('ID', $id);
		$builder->update($data_ins);
	}

	public function detail_tarif_del($id)
	{
		$data = array('STATUSID' => 0, 'MOD_DATE'=>datenow(), 'MOD_BY'=> session()->get('idp'));
		$builder = $this->db->table('m_tarif_detail');
		$builder->where('ID', $id);
		$builder->update($data);
	}

	public function detail_tarif_jasa_insert()
	{
		
		$fpost = $this->request->getPost();
		$prosentase = prosen(trim(@$fpost['txtnominal1']), trim(@$fpost['txttotal_tarif']));
		$data_ins = array('IDTARIF'=>@$fpost['txtidtarif'],
			'IDDETAIL'=>@$fpost['txtiddetail'],
			'IDKOMPONEN'=>trim(@$fpost['seljasa']),
			'PROSENTASE'=>@$prosentase,
			'NOMINAL'=>trim(@$fpost['txtnominal1']),
			'CREATED_DATE'=>datenow(),
			'CREATED_BY'=> session()->get('idp'),
			'STATUSID' => 1);
			// print_r($data_ins);
			// exit();
		$builder = $this->db->table('m_kelas_x_komponen_tarif');
		$builder->insert($data_ins);

	}	

	public function detail_tarif_jasa_upd($id)
	{
		$fpost = $this->request->getPost();
		$prosentase = prosen(trim(@$fpost['txtnominal1']), trim(@$fpost['txttotal_tarif']));
		$data_ins = array('IDTARIF'=>@$fpost['txtidtarif'],
			'IDDETAIL'=>@$fpost['txtiddetail'],
			'IDKOMPONEN'=>trim(@$fpost['seljasa']),
			'PROSENTASE'=>@$prosentase,
			'NOMINAL'=>trim(@$fpost['txtnominal1']),
			'MOD_DATE'=>datenow(),
			'MOD_BY'=> session()->get('idp')
			);
		
		$builder = $this->db->table('m_kelas_x_komponen_tarif');
		$builder->where('ID',$id);
		$builder->update($data_ins);
	}

	public function detail_tarif_jasa_del($id) {
		$data = array('STATUSID' => 0, 'MOD_DATE'=>datenow(), 'MOD_BY'=> session()->get('idp'));
		$builder = $this->db->table('m_kelas_x_komponen_tarif');
		$builder->where('ID', $id);
		$builder->update($data);
	}

	public function gettarif($id) {
		$q = $this->db->query("select * from m_tarif where ID IN (".$id.")");    
		return $q; 
		$q->freeResult();
		 
	  }
	//e: tarif & tindakan

	//s: kelompok tarif
	public function qkelompoktarif($id = 0)
	{
		if ($id == 0) {
			$q = $this->db->query("select * from m_kelompok_tarif where STATUSID=1 order by KODE ASC");
		} else {
			$q = $this->db->query("select * from m_kelompok_tarif where ID='" . $id . "'  LIMIT 1");
		}
		return $q;
	}

	public function qkelompoktarif_1($addwhere)
	{
		$q = $this->db->query("select * from m_kelompok_tarif where STATUSID=1 ".$addwhere." order by KODE ASC");
		return $q;
	}

	public function kelompoktarif_insert()
	{
		$nominal = str_replace(array('.'),array(''),trim($this->request->getPost('txtnominal')));
		$data = array(
			'DEFINISI' => trim($this->request->getPost('txtdefinisi')),
			'KODE' => trim($this->request->getPost('txtkode')),
			'NAMA' => trim($this->request->getPost('txtname')),
			'NOMINAL' => $nominal,
			'ISPAKET' => trim($this->request->getPost('selpaket')),
			'STATUSID' => 1
		);
		$builder = $this->db->table('m_kelompok_tarif');
		$builder->insert($data);
	}

	public function kelompoktarif_upd($id)
	{
		$nominal = str_replace(array('.'),array(''),trim($this->request->getPost('txtnominal')));

		$data = array('DEFINISI' => trim($this->request->getPost('txtdefinisi')),
		'KODE' => trim($this->request->getPost('txtkode')),
		'NAMA' => trim($this->request->getPost('txtname')),
		'NOMINAL' => $nominal,
		'ISPAKET' => trim($this->request->getPost('selpaket'))
		);
		$builder = $this->db->table('m_kelompok_tarif');
		$builder->where('ID', $id);
		$builder->update($data);
	}

	public function kelompoktarif_del($id)
	{
		$data = array('STATUSID' => 0);
		$builder = $this->db->table('m_kelompok_tarif');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	//e: kelompok tarif 

	//s: komponen tarif
	public function qkomponentarif($id = 0)
	{
		if ($id == 0) {
			$q = $this->db->query("select * from m_komponen_tarif where STATUSID=1 order by NAMA_JASA ASC");
		} else {
			$q = $this->db->query("select * from m_komponen_tarif where ID='" . $id . "'  LIMIT 1");
		}
		return $q;
	}

	public function qkomponentarif_1($addwhere)
	{
		$q = $this->db->query("select * from m_komponen_tarif where STATUSID=1 ".$addwhere." order by NAMA_JASA  ASC");
		return $q;
	}

	public function komponentarif_insert()
	{
		$nominal = str_replace(array('.'),array(''),trim($this->request->getPost('txtnominal')));
		$data = array(
			'NAMA_JASA ' => trim($this->request->getPost('txtname')),
			'SINGKATAN' => trim($this->request->getPost('txtsingkatan')),
			'GROUP' => trim($this->request->getPost('selgroup')),
			'STATUSID' => 1,
			'CREATED_DATE'=>datenow(),
			'CREATED_BY'=>session()->get('idp')
		);
		$builder = $this->db->table('m_komponen_tarif');
		$builder->insert($data);
	}

	public function komponentarif_upd($id)
	{
		$data = array(
			'NAMA_JASA ' => trim($this->request->getPost('txtname')),
			'SINGKATAN' => trim($this->request->getPost('txtsingkatan')),
			'GROUP' => trim($this->request->getPost('selgroup')),
			'MOD_DATE'=>datenow(),
			'MOD_BY'=>session()->get('idp')
		);
		$builder = $this->db->table('m_komponen_tarif');
		$builder->where('ID', $id);
		$builder->update($data);
	}

	public function komponentarif_del($id)
	{
		$data = array('STATUSID' => 0);
		$builder = $this->db->table('m_komponen_tarif');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	//e: komponen tarif 

	//s: kelompok tarif eklaim
	public function qkelompoktarifeklaim($id = 0)
	{
		if ($id == 0) {
			$q = $this->db->query("select * from m_kelompok_tarif_eklaim where STATUSID=1 order by NAMA ASC");
		} else {
			$q = $this->db->query("select * from m_kelompok_tarif_eklaim where ID='" . $id . "'  LIMIT 1");
		}
		return $q;
	}

	public function kelompoktarifeklaim_insert()
	{
		$data = array(
			'DEFINISI' => trim($this->request->getPost('txtdefinisi')),
			'NAMA' => trim($this->request->getPost('txtname')),
			'STATUSID' => 1
		);
		$builder = $this->db->table('m_kelompok_tarif_eklaim');
		$builder->insert($data);
	}

	public function kelompoktarifeklaim_upd($id)
	{
		$data = array('DEFINISI' => trim($this->request->getPost('txtdefinisi')),'NAMA' => trim($this->request->getPost('txtname')));
		$builder = $this->db->table('m_kelompok_tarif_eklaim');
		$builder->where('ID', $id);
		$builder->update($data);
	}

	public function kelompoktarifeklaim_del($id)
	{
		$data = array('STATUSID' => 0);
		$builder = $this->db->table('m_kelompok_tarif_eklaim');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	//e: kelompok tarif eklaim

	//s: SK tarif
	public function qsktarif($id = 0)
	{
		if ($id == 0) {
			$q = $this->db->query("select * from m_sk_tarif where STATUSID=1 order by NO ASC");
		} else {
			$q = $this->db->query("select * from m_sk_tarif where ID='" . $id . "'  LIMIT 1");
		}
		return $q;
	}

	public function sktarif_insert()
	{
		$data = array(
			'NO' => trim($this->request->getPost('txtno')),
			'JUDUL' => trim($this->request->getPost('txtjudul')),
			'INSTANSI' => trim($this->request->getPost('txtinstansi')),
			'CATATAN' => trim($this->request->getPost('txtcatatan')),
			'STATUSID' => 1
		);
		$builder = $this->db->table('m_sk_tarif');
		$builder->insert($data);
	}

	public function sktarif_upd($id)
	{
		$data = array(
			'NO' => trim($this->request->getPost('txtno')),
			'JUDUL' => trim($this->request->getPost('txtjudul')),
			'INSTANSI' => trim($this->request->getPost('txtinstansi')),
			'CATATAN' => trim($this->request->getPost('txtcatatan'))
		);
		$builder = $this->db->table('m_sk_tarif');
		$builder->where('ID', $id);
		$builder->update($data);
	}

	public function sktarif_del($id)
	{
		$data = array('STATUSID' => 0);
		$builder = $this->db->table('m_sk_tarif');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	//e: SK tarif 
	//s: Set Default tarif
	public function qdefault_tarif($id = 0)
	{
		if ($id == 0) {
			$q = $this->db->query("select * from m_default_tarif where STATUSID=1 order by ID ASC");
		} else {
			$q = $this->db->query("select * from m_default_tarif where ID='" . $id . "'  LIMIT 1");
		}
		return $q;
	}

	public function get_default_tarif($idklinik,$id_kelompok_pasien)
	{
		$q = $this->db->query("select a.*,b.NAMA_TARIF,b.TARIF,b.ID_UNIT,b.ID_KELOMPOK from m_default_tarif a 
		left join m_tarif b on a.ID_TARIF=b.ID
		where a.STATUSID=1 and a.ID_KLINIK='" . $idklinik . "' and a.ID_KELOMPOK_PASIEN='" . $id_kelompok_pasien . "'  
		order by a.ID_TARIF ASC");
		return $q;
	}

	public function default_tarif_insert()
	{
		$kodetarif = @implode(',',$this->request->getPost('selkodetarif'));
		$data_ins = array(
			'ID_KLINIK' => trim($this->request->getPost('selklinik')),
			'ID_TARIF' => @$kodetarif,
			'ID_KELOMPOK_PASIEN' => trim($this->request->getPost('selkelompok_pasien')),
			'CREATED_DATE' => datenow(),
			'CREATED_BY' => session()->get('idp'),
			'STATUSID' => 1
		);
		//print_r($data_ins);
		//exit();
		$builder = $this->db->table('m_default_tarif');
		$builder->insert($data_ins);
	}

	public function default_tarif_upd($id)
	{
		$kodetarif = @implode(',',$this->request->getPost('selkodetarif'));
		$data = array(
			'ID_KLINIK' => trim($this->request->getPost('selklinik')),
			'ID_TARIF' => @$kodetarif,
			'ID_KELOMPOK_PASIEN' => trim($this->request->getPost('selkelompok_pasien')),
			'MOD_DATE' => datenow(),
			'MOD_BY' => session()->get('idp'),
		);
		$builder = $this->db->table('m_default_tarif');
		$builder->where('ID', $id);
		$builder->update($data);
	}

	public function default_tarif_del($id)
	{
		$data = array('STATUSID' => 0);
		$builder = $this->db->table('m_default_tarif');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	//e: Set Default tarif

	//s: referensi pekerjaan
	public function qpekerjaan($id = 0)
	{
		if ($id == 0) {
			$q = $this->db->query("select * from m_pekerjaan where STATUSID=1 order by PEKERJAAN ASC");
		} else {
			$q = $this->db->query("select * from m_pekerjaan where ID='" . $id . "'  LIMIT 1");
		}
		return $q;
	}

	public function pekerjaan_insert()
	{
		$data = array(
			'PEKERJAAN' => trim($this->request->getPost('txtname')),
			'STATUSID' => 1
		);
		$builder = $this->db->table('m_pekerjaan');
		$builder->insert($data);
	}

	public function pekerjaan_upd($id)
	{
		$data = array('PEKERJAAN' => trim($this->request->getPost('txtname')));
		$builder = $this->db->table('m_pekerjaan');
		$builder->where('ID', $id);
		$builder->update($data);
	}

	public function pekerjaan_del($id)
	{
		$data = array('STATUSID' => 0);
		$builder = $this->db->table('m_pekerjaan');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	//e: referensi pekerjaan

	//s: referensi pendidikan
	public function qpendidikan($id = 0)
	{
		if ($id == 0) {
			$q = $this->db->query("select * from m_pendidikan where STATUSID=1 order by PENDIDIKAN ASC");
		} else {
			$q = $this->db->query("select * from m_pendidikan where ID='" . $id . "'  LIMIT 1");
		}
		return $q;
	}

	public function pendidikan_insert()
	{
		$data = array(
			'PENDIDIKAN' => trim($this->request->getPost('txtname')),
			'STATUSID' => 1
		);
		$builder = $this->db->table('m_pendidikan');
		$builder->insert($data);
	}

	public function pendidikan_upd($id)
	{
		$data = array('PENDIDIKAN' => trim($this->request->getPost('txtname')));
		$builder = $this->db->table('m_pendidikan');
		$builder->where('ID', $id);
		$builder->update($data);
	}

	public function pendidikan_del($id)
	{
		$data = array('STATUSID' => 0);
		$builder = $this->db->table('m_pendidikan');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	//e: referensi pendidikan

	//s: referensi hubungan keluarga
	public function qhubungankeluarga($id = 0)
	{
		if ($id == 0) {
			$q = $this->db->query("select * from m_hubungan_keluarga where STATUSID=1 order by HUBUNGAN ASC");
		} else {
			$q = $this->db->query("select * from m_hubungan_keluarga where ID='" . $id . "' LIMIT 1");
		}
		return $q;
	}

	public function hubungankeluarga_insert()
	{
		$data = array(
			'HUBUNGAN' => trim($this->request->getPost('txtname')),
			'STATUSID' => 1
		);
		$builder = $this->db->table('m_hubungan_keluarga');
		$builder->insert($data);
	}

	public function hubungankeluarga_upd($id)
	{
		$data = array('HUBUNGAN' => trim($this->request->getPost('txtname')));
		$builder = $this->db->table('m_hubungan_keluarga');
		$builder->where('ID', $id);
		$builder->update($data);
	}

	public function hubungankeluarga_del($id)
	{
		$data = array('STATUSID' => 0);
		$builder = $this->db->table('m_hubungan_keluarga');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	//e: referensi hubungan keluarga
	
	//s: provinsi
	public function qprovinsi($id=0)
	{ 
	  if ($id==0) {
	   	$q = $this->db->query("select * from m_provinsi where STATUSID=1 order by NAMAPROVINSI ASC");
	  } else {
		$q = $this->db->query("select * from m_provinsi where IDPROVINSI='" . $id . "' LIMIT 1");  
	  }
	  return $q;
	  $q->freeResult(); 
	}

	public function provinsi_insert()
	{
		$data = array(
			'NAMAPROVINSI' => trim($this->request->getPost('txtname')),
			'STATUSID' => 1
		);
		$builder = $this->db->table('m_provinsi');
		$builder->insert($data);
	}

	public function provinsi_upd($id)
	{
		$data = array('NAMAPROVINSI' => trim($this->request->getPost('txtname')));
		$builder = $this->db->table('m_provinsi');
		$builder->where('IDPROVINSI', $id);
		$builder->update($data);
	}

	public function provinsi_del($id)
	{
		$data = array('STATUSID' => 0);
		$builder = $this->db->table('m_provinsi');
		$builder->where('IDPROVINSI', $id);
		$builder->update($data);
	}
	//e : provinsi
	//
	//s: kota
	public function qkota($id=0)
	{ 
	  if ($id==0) {
		$q = $this->db->query("select * from m_kota where STATUSID=1 order by NAMAKOTA ASC");
	 
	  } else {
		$q = $this->db->query("select * from m_kota where IDKOTA='" . $id . "' LIMIT 1");  
	  }
	  return $q;
	  $q->freeResult(); 
	}

	public function qkota_x_propinsi($id)
	{ 
	   	$q = $this->db->query("select * from m_kota where IDPROVINSI='" . $id . "' and STATUSID=1 order by NAMAKOTA ASC");  
		return $q;
		$q->freeResult(); 
	}

	public function kota_insert()
	{
		$data = array(
			'NAMAKOTA' => trim($this->request->getPost('txtname')),
			'IDPROVINSI' => trim($this->request->getPost('selprovinsi')),
			'STATUSID' => 1
		);
		$builder = $this->db->table('m_kota');
		$builder->insert($data);
	}

	public function kota_upd($id)
	{
		$data = array('NAMAKOTA' => trim($this->request->getPost('txtname')),
		'IDPROVINSI' => trim($this->request->getPost('selprovinsi')),
		);
		$builder = $this->db->table('m_kota');
		$builder->where('IDKOTA', $id);
		$builder->update($data);
	}

	public function kota_del($id)
	{
		$data = array('STATUSID' => 0);
		$builder = $this->db->table('m_kota');
		$builder->where('IDKOTA', $id);
		$builder->update($data);
	}
	//e :kota
	//
   //s: kecamatan
	public function qkecamatan($id=0)
	{ 
	  if ($id==0) {
		$q = $this->db->query("select * from m_kecamatan where STATUSID=1 order by NAMAKECAMATAN ASC");
	  } else {
		$q = $this->db->query("select * from m_kecamatan where IDKECAMATAN='".$id."' LIMIT 1");
	  }
	  return $q;
	  $q->freeResult(); 
	}

	 public function qkecamatan_x_kota($id)
	{	 
		$q = $this->db->query("select * from m_kecamatan where IDKOTA='".$id."' and STATUSID=1 order by NAMAKECAMATAN ASC");
		return $q;
	  	$q->freeResult(); 
	}

	public function kecamatan_insert()
	{
		$data = array(
			'NAMAKECAMATAN' => trim($this->request->getPost('txtname')),
			'IDKOTA' => trim($this->request->getPost('selkota')),
			'STATUSID' => 1
		);
		$builder = $this->db->table('m_kecamatan');
		$builder->insert($data);
	}

	public function kecamatan_upd($id)
	{
		$data = array('NAMAKECAMATAN' => trim($this->request->getPost('txtname')),
		'IDKOTA' => trim($this->request->getPost('selkota'))
	    );
		$builder = $this->db->table('m_kecamatan');
		$builder->where('IDKECAMATAN', $id);
		$builder->update($data);
	}

	public function kecamatan_del($id)
	{
		$data = array('STATUSID' => 0);
		$builder = $this->db->table('m_kecamatan');
		$builder->where('IDKECAMATAN', $id);
		$builder->update($data);
	}
	//e :kecamatan
	//
	//s: kelurahan
	public function qkelurahan($id=0)
	{ 
	  if ($id==0) {
		$q = $this->db->query("select * from m_kelurahan where STATUSID=1 order by NAMAKELURAHAN ASC");
	  } else {
		$q = $this->db->query("select * from m_kelurahan where IDKELURAHAN='".$id."' LIMIT 1");
	  }
	  return $q;
	  $q->freeResult(); 
	}

	 public function qkelurahan_x_kecamatan($id)
	{	 
		$q = $this->db->query("select * from m_kelurahan where IDKECAMATAN='".$id."' and STATUSID=1 order by NAMAKELURAHAN ASC");
	  	return $q;
	  	$q->freeResult(); 
	}

	public function kelurahan_insert()
	{
		$data = array(
			'NAMAKELURAHAN' => trim($this->request->getPost('txtname')),
			'IDKECAMATAN' => trim($this->request->getPost('selkecamatan')),
			'STATUSID' => 1
		);
		$builder = $this->db->table('m_kelurahan');
		$builder->insert($data);
	}

	public function kelurahan_upd($id)
	{
		$data = array('NAMAKELURAHAN' => trim($this->request->getPost('txtname')),
		'IDKECAMATAN' => trim($this->request->getPost('selkecamatan')));
		$builder = $this->db->table('m_kelurahan');
		$builder->where('IDKELURAHAN', $id);
		$builder->update($data);
	}

	public function kelurahan_del($id)
	{
		$data = array('STATUSID' => 0);
		$builder = $this->db->table('m_kelurahan');
		$builder->where('IDKELURAHAN', $id);
		$builder->update($data);
	}
	//e : kelurahan

	//s: kelompok pasien
	public function qkelompok_pasien($id = 0)
	{
		if ($id == 0) {
			$q = $this->db->query("select * from m_kelompok_pasien where STATUSID=1 order by NAMA ASC");
		} else {
			$q = $this->db->query("select * from m_kelompok_pasien where ID='" . $id . "'  LIMIT 1");
		}
		return $q;
	}
	//e: kelompok pasien
	
	//s : jenis layanan
	public function qjenis_layanan($id = 0)
	{
		if ($id == 0) {
			$q = $this->db->query("select * from jenis_layanan where STATUSID=1 order by LAYANAN ASC");
		} else {
			$q = $this->db->query("select * from jenis_layanan where ID='" . $id . "'  LIMIT 1");
		}
		return $q;
	}
	//e: jenis layanan
	
	//s;link asesmen
	
	public function qlinkasesmen($id = 0)
	{
		if ($id == 0) {
			return $this->db->query("SELECT * FROM m_link_asesmen WHERE STATUSID='1' order by NAMA_KAMAR asc");
		} else {
			return $this->db->query("SELECT * from m_link_asesmen Where ID=" . $id);
		}
	}

	public function linkasesmen_klinik($idklinik,$type='')
	{
		$link = '';
		$q = $this->db->query("SELECT * from m_link_asesmen Where IDKAMAR=" . $idklinik);

		if (count($q->getResult()) > 0 ) :
			$row = $q->getResultArray();
			if ($type=='1') {
			   	$link = $row[0]['LINK_AS_DOKTER'];
			} else if ($type=='2') {
			 	$link = $row[0]['LINK_AS_PERAWAT'];	
			} else if ($type=='1.0') {
				$link = $row[0]['PRINT_AS_MEDIS_BARU'];
			} else if ($type=='1.1') {	
				$link = $row[0]['PRINT_AS_MEDIS_LAMA'];
			} else if ($type=='2.0') {
				$link = $row[0]['PRINT_AS_PERAWAT_BARU'];
			} else if ($type=='2.1') {
				$link = $row[0]['PRINT_AS_PERAWAT_LAMA'];
			} else {
				$link = 'rawatjalan/';
			} 
			return $link;	
		endif;
		
	}

	public function linkasesmen_insert()
	{
		$fpost = $this->request->getPost(); 
		$data = array(
			'IDKAMAR'=>@$fpost['selkamar'],
			'JENIS_LAYANAN'=>@$fpost['seljenis_layanan'],
			'LINK_AS_DOKTER'=>@$fpost['txtasdokter'],
			'LINK_AS_PERAWAT'=>@$fpost['txtasperawat'],
			'PRINT_AS_MEDIS_BARU'=>@$fpost['txtprint_asdokter_baru'],
			'PRINT_AS_MEDIS_LAMA'=>@$fpost['txtprint_asdokter_lama'],
			'PRINT_AS_PERAWAT_BARU'=>@$fpost['txtprint_asperawat_baru'],
			'PRINT_AS_PERAWAT_LAMA'=>@$fpost['txtprint_asperawat_lama'],
			'MODDATE' => datenow(),
			'STATUSID'=>1
		);
		$builder = $this->db->table('m_link_asesmen');
		$builder->insert($data);
	}

	public function linkasesmen_upd($id)
	{
		$fpost = $this->request->getPost(); 
		$data = array(
			'IDKAMAR'=>@$fpost['selkamar'],
			'JENIS_LAYANAN'=>@$fpost['seljenis_layanan'],
			'LINK_AS_DOKTER'=>@$fpost['txtasdokter'],
			'LINK_AS_PERAWAT'=>@$fpost['txtasperawat'],
			'PRINT_AS_MEDIS_BARU'=>@$fpost['txtprint_asdokter_baru'],
			'PRINT_AS_MEDIS_LAMA'=>@$fpost['txtprint_asdokter_lama'],
			'PRINT_AS_PERAWAT_BARU'=>@$fpost['txtprint_asperawat_baru'],
			'PRINT_AS_PERAWAT_LAMA'=>@$fpost['txtprint_asperawat_lama'],
			'MODDATE' =>  datenow(),
			'STATUSID'=>1
		);
		$builder = $this->db->table('m_link_asesmen');
		$builder->where('ID', $id);
		$builder->update($data);

	}

	public function linkasesmen_del($id)
	{
		$data = array('STATUSID' => 0,'MODDATE' => datenow());
		$builder = $this->db->table('m_link_asesmen');
		$builder->where('ID', $id);
		$builder->update($data);
	
	}
	//e: link_asesmen

	//s: kelompok tarif lab
	public function qkeltariflab($id=0) {
		if ($id==0) {
	  		$q = $this->db->query("select * from m_lab_kelompok where STATUSID=1 order by NAMA");
		} else {
			$q = $this->db->query("select * from m_lab_kelompok where ID='" . $id . "' limit 1");
		}
	  return $q;
	  $q->freeResult();
   }

   public function qkeltariflab_1($id=0) {

		  $q = $this->db->query("select * from m_lab_kelompok where STATUSID=1 and KODETARIF!='' order by NAMA");
	
  return $q;
  $q->freeResult();
}
   
   public function getkeltarif_lab($kelas) {
	  $q = $this->db->query("select * from m_lab_kelompok where STATUSID=1 and KELAS='".$kelas."' OR KELAS=''");    
	  return $q;
	  $q->freeResult();
	   
   }
   
   public function keltariflab_insert() {
		$kodetarif = @implode(',',$this->request->getPost('selkodetarif'));
		$data = array(
		'NAMA' => trim($this->request->getPost('txtname')),
		'KODETARIF' => $kodetarif,
		'CREATED_DATE'=>datenow(),
		'CREATED_BY'=>session()->get('idp'),
		'STATUSID' => 1
			);
	 $builder = $this->db->table('m_lab_kelompok');
	 $builder->insert($data);
 
   }

   public function keltariflab_upd($id) {
	   $kodetarif = @implode(',',$this->request->getPost('selkodetarif'));
		$data = array(
		'NAMA' => trim($this->request->getPost('txtname')),
		'KODETARIF' => $kodetarif,
		'MOD_DATE' => datenow(),
		'MOD_BY' => session()->get('idp')
		);

		$builder = $this->db->table('m_lab_kelompok');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	
	public function keltariflab_del($id) {
   	$data = array('STATUSID' => 0,'MOD_DATE' => datenow(),'MOD_BY' => session()->get('idp'));
		$builder = $this->db->table('m_lab_kelompok');
		$builder->where('ID', $id);
		$builder->update($data);
    }
	//e: kelompok tarif lab

	//s: nilai rujukan lab
	public function qnilairujukanlab($id=0) {
		if ($id==0) {
	  		$q = $this->db->query("select * from m_lab_nilairujukan where STATUSID=1 order by NAMA");
		} else {
			$q = $this->db->query("select * from m_lab_nilairujukan where ID='" . $id . "' limit 1");
		}
	  return $q;
	  $q->freeResult();
   }

   public function nilairujukanlab_insert() {
		$fpost = $this->request->getPost();		
		$data = array(
			'IDKELOMPOK' => trim(@$fpost['seljenis']),
			'KODETARIF' => trim(@$fpost['selkodetarif']),
			'NAMA_PEMERIKSAAN' => trim(@$fpost['txtnama_pemeriksaan']),
			'IS_HAVE_PARAM' => trim(@$fpost['cekparam']),
			'SATUAN' => trim(@$fpost['txtsatuan']),
			'KETERANGAN' => trim(@$fpost['txtketerangan']),
			'CREATED_BY' => session()->get('idp'),
			'CREATED_DATE' => datenow(),
			'STATUSID' => 1
		);

	  	$this->db->table('m_lab_nilairujukan')->insert($data);

	}

	public function nilairujukanlab_upd($id) {
		$fpost = $this->request->getPost();	
		$data = array(
			'IDKELOMPOK' => trim(@$fpost['seljenis']),
			'KODETARIF' => trim(@$fpost['selkodetarif']),
			'NAMA_PEMERIKSAAN' => trim(@$fpost['txtnama_pemeriksaan']),
			'IS_HAVE_PARAM' => trim(@$fpost['cekparam']),
			'SATUAN' => trim(@$fpost['txtsatuan']),
			'KETERANGAN' => trim(@$fpost['txtketerangan']),
			'MOD_BY' => session()->get('idp'),
			'MOD_DATE' => datenow(),
			'STATUSID' => 1
		);
     
	 	 $this->db->table('m_lab_nilairujukan')->where('ID', $id)->update($data); 
	}
     
	public function nilairujukanlab_del($id) {
		$data = array('STATUSID' => 0,'MOD_DATE'=>datenow(),'MOD_BY'=>session()->get('idp'));
		$this->db->table('m_lab_nilairujukan')->where('ID', $id)->update($data); 
	}

	public function detail_nilairujukanlab_insert() {
		$fpost = $this->request->getPost();		
		$data = array(
			'IDNILAI_RUJUKAN' => trim(@$fpost['txtidnilai_rujukan']),
			'JENIS_KELAMIN' => trim(@$fpost['seljenis_kelamin']),
			'UMUR_BAWAH' => trim(@$fpost['txtumur_bawah']),
			'UMUR_ATAS' => trim(@$fpost['txtumur_atas']),
			'UMUR_SATUAN' => trim(@$fpost['selumur_satuan']),
			'NILAI_BAWAH' => trim(@$fpost['txtnilai_bawah']),
			'NILAI_ATAS' => trim(@$fpost['txtnilai_atas']),
			'NILAI_KRITIS_BAWAH' => trim(@$fpost['txtnilai_kritis_bawah']),
			'NILAI_KRITIS_ATAS' => trim(@$fpost['txtnilai_kritis_atas']),
			'CREATED_BY' => session()->get('idp'),
			'CREATED_DATE' => datenow(),
			'STATUSID' => 1
		);

	  $this->db->table('m_lab_nilairujukan_detail')->insert($data);
	}	

	public function detail_nilairujukanlab_upd($id) {
		$fpost = $this->request->getPost();	
		$data = array(
			'IDNILAI_RUJUKAN' => trim(@$fpost['txtidnilai_rujukan']),
			'JENIS_KELAMIN' => trim(@$fpost['seljenis_kelamin']),
			'UMUR_BAWAH' => trim(@$fpost['txtumur_bawah']),
			'UMUR_ATAS' => trim(@$fpost['txtumur_atas']),
			'UMUR_SATUAN' => trim(@$fpost['selumur_satuan']),
			'NILAI_BAWAH' => trim(@$fpost['txtnilai_bawah']),
			'NILAI_ATAS' => trim(@$fpost['txtnilai_atas']),
			'NILAI_KRITIS_BAWAH' => trim(@$fpost['txtnilai_kritis_bawah']),
			'NILAI_KRITIS_ATAS' => trim(@$fpost['txtnilai_kritis_atas']),
			'MOD_BY' => session()->get('idp'),
			'MOD_DATE' => datenow(),
			'STATUSID' => 1
		);
     
	 	 $this->db->table('m_lab_nilairujukan_detail')->where('ID', $id)->update($data); 
	}
     
	public function detail_nilairujukanlab_del($id) {
		$data = array('STATUSID' => 0,'MOD_DATE'=>datenow(),'MOD_BY'=>session()->get('idp'));
		$this->db->table('m_lab_nilairujukan_detail')->where('ID', $id)->update($data); 
	}

	//e: nilai rujukan lab	

	//s: kode form RM
	public function qkodefom_rm($id = 0)
	{
		if ($id == 0) {
			return $this->db->query("SELECT * FROM m_kodeform WHERE STATUSID='1' order by KODE asc");
		} else {
			return $this->db->query("SELECT * from m_kodeform Where ID=" . $id);
		}
	}
	//e : kode form RM

	//s: loket
	public function loket($table, $id = 0)
	{
		if ($id == 0) {
			$q = $this->dbantiran->query("select * from " . $table . " where STATUSID=1 order by NAME ASC");
		} else {
			$q = $this->dbantiran->query("select * from " . $table . " where ID='" . $id . "'  LIMIT 1");
		}
		return $q;
	}
		//e : kode form loket

	//s: ketenagaan
	public function qketenagaan($id = 0)
	{
		if ($id == 0) {
			$q = $this->db->query("select * from m_ketenagaan where STATUSID=1 order by KETERANGAN ASC");
		} else {
			$q = $this->db->query("select * from m_ketenagaan where ID='" . $id . "'  LIMIT 1");
		}
		return $q;
	}

	public function ketenagaan_insert()
	{
		$data = array(
			'KETERANGAN' => trim($this->request->getPost('txtname')),
			'JENIS' => trim($this->request->getPost('seljenis')),
			'STATUSID' => 1
		);
		$builder = $this->db->table('m_ketenagaan');
		$builder->insert($data);
	}

	public function ketenagaan_upd($id)
	{
		$data = array(
			'KETERANGAN' => trim($this->request->getPost('txtname')),
			'JENIS' => trim($this->request->getPost('seljenis'))
		);

		$builder = $this->db->table('m_ketenagaan');
		$builder->where('ID', $id);
		$builder->update($data);
	}

	public function ketenagaan_del($id)
	{
		$data = array(
			'STATUSID' => 0,
		);
		$builder = $this->db->table('m_ketenagaan');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	//e: ketenagaan

	//s: kualifikasi pendidikan
	public function qkualifikasi_pendidikan($id = 0)
	{
		if ($id == 0) {
			$q = $this->db->query("select * from m_kualifikasi_pendidikan where STATUSID=1 order by NAME ASC");
		} else {
			$q = $this->db->query("select * from m_kualifikasi_pendidikan where ID='" . $id . "'  LIMIT 1");
		}
		return $q;
	}

	public function kualifikasi_pendidikan_insert()
	{
		$data = array(
			'NAME' => trim($this->request->getPost('txtname')),
			'IDKETENAGAAN' => trim($this->request->getPost('selketenagaan')),
			'KUALIFIKASI_RL' => trim($this->request->getPost('txtkualifikasi')),
			'DR_SPESIALIS' => trim($this->request->getPost('seldrsp')),
			'STATUSID' => 1
		);
		$builder = $this->db->table('m_kualifikasi_pendidikan');
		$builder->insert($data);
	}

	public function kualifikasi_pendidikan_upd($id)
	{
		$data = array(
			'NAME' => trim($this->request->getPost('txtname')),
			'IDKETENAGAAN' => trim($this->request->getPost('selketenagaan')),
			'KUALIFIKASI_RL' => trim($this->request->getPost('txtkualifikasi')),
			'DR_SPESIALIS' => trim($this->request->getPost('seldrsp')),
			'STATUSID' => 1
		);

		$builder = $this->db->table('m_kualifikasi_pendidikan');
		$builder->where('ID', $id);
		$builder->update($data);
	}

	public function kualifikasi_pendidikan_del($id)
	{
		$data = array(
			'STATUSID' => 0,
		);
		$builder = $this->db->table('m_kualifikasi_pendidikan');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	//e: kualifikasi pendidikan

	//s: kontrak pegawai
	public function qkontrak_pegawai($idemp,$id=0)
	{
		if ($id == 0) {
			$q = $this->db->query("select a.*,b.JOBTITLE as jabatanmasuk,c.NAME as unitmasuk,d.JOBTITLE as jabatankeluar,e.NAME as unitkeluar  from h_kontrak_pegawai a 
			left join jobs b on a.JABATAN_MASUK=b.ID 
			left join departments c on a.UNIT_MASUK=c.ID
			left join jobs d on a.JABATAN_TERAKHIR=d.ID 
			left join departments e on a.UNIT_TERAKHIR=e.ID
			where a.IDEMP='".$idemp."' and a.STATUSID=1 order by a.TGL_SK ASC");
		} else {
			$q = $this->db->query("select a.*,b.JOBTITLE as jabatanmasuk,c.NAME as unitmasuk,d.JOBTITLE as jabatankeluar,e.NAME as unitkeluar from h_kontrak_pegawai a 	
			left join jobs b on a.JABATAN_MASUK=b.ID 
			left join departments c on a.UNIT_MASUK=c.ID
			left join jobs d on a.JABATAN_TERAKHIR=d.ID 
			left join departments e on a.UNIT_TERAKHIR=e.ID
			where a.ID='" . $id . "' and a.IDEMP='".$idemp."' and a.STATUSID=1  LIMIT 1");
		}
		return $q;
	}

	public function kontrakpegawai_insert() {
 
		$fpost = $this->request->getPost();
		$foldernya=UPLOAD_PATH."files/";
		$upload_path1 = "hrd/";
		$upload_path = $foldernya.$upload_path1;

		$files = $_FILES;
		// $jmlfile = count(@$files['upload_files']['name']);
		//$jmlfile = isset($files['upload_files']) ? count($files['upload_files']['name']) : 0;
		//if (@$files['upload_files']['name']!=='') {
			if (!empty($files['upload_files']['name'])) {
			
			$date = date('ymd'); 
			$nama_file = @$files['upload_files']['name'];
			$path_tmp = @$files['upload_files']['tmp_name'];
			$newfile = $date.'_'.cutstr(cleanteks($nama_file),100);
			$ext = pathinfo($nama_file, PATHINFO_EXTENSION);
			
			
			@move_uploaded_file($path_tmp, $upload_path.$newfile);

			
			$filesize = filesize($upload_path.$newfile); // bytes
			$filesize = round($filesize / 1024, 2); //kb
		} else {
			$newfile = '';
			$ext ='';
			$filesize = '';
		}	
		   
			//echo $upload_path1;
			$data = array(
				'IDEMP' => trim(@$fpost['txtIDEMP']),
				'JENIS' => trim(@$fpost['seljenis']),
				'NO_SK' => trim(@$fpost['txtno_sk']),
				'TGL_SK' => date_saveto_db(trim(@$fpost['txttgl_sk']),1),
				'UNIT_MASUK' => trim(@$fpost['selunit_masuk']),
				'JABATAN_MASUK' => trim(@$fpost['seljabatan_masuk']),
				'KETERANGAN' => @$fpost['txtketerangan'],
				'TGL_SELESAI_KONTRAK' => date_saveto_db(trim(@$fpost['txttgl_selesai']),1),
				'UNIT_TERAKHIR' => trim(@$fpost['selunit_terakhir']),
				'JABATAN_TERAKHIR' => trim(@$fpost['seljabatan_terakhir']),
				'ALASAN_KELUAR' => trim(@$fpost['txtalasan_keluar']),
				'REKOMENDASI' => trim(@$fpost['txtrekomendasi']),
				'NAMA_FILE' => $newfile,
				'FILETYPE' => $ext,
				'FILESIZE' => $filesize,
				'CREATED_DATE' => datenow(), 
				'CREATED_BY' => session()->get('idp'),
				'STATUSID' => 1
			);
			//print_r ($data);
			$builder = $this->db->table('h_kontrak_pegawai');
			$builder->insert($data);
			
	}
	  
	  public function kontrakpegawai_upd($id) {
		//$filepath = $filename = $filesize ='';
		// $file = new \CodeIgniter\Files\File($path);
		$fpost = $this->request->getPost();
		
		$data = array(
			'IDEMP' => trim(@$fpost['txtIDEMP']),
			'JENIS' => trim(@$fpost['seljenis']),
			'NO_SK' => trim(@$fpost['txtno_sk']),
			'TGL_SK' => date_saveto_db(trim(@$fpost['txttgl_sk']),1),
			'UNIT_MASUK' => trim(@$fpost['selunit_masuk']),
			'JABATAN_MASUK' => trim(@$fpost['seljabatan_masuk']),
			'KETERANGAN' => @$fpost['txtketerangan'],
			'TGL_SELESAI_KONTRAK' => date_saveto_db(trim(@$fpost['txttgl_selesai']),1),
			'UNIT_TERAKHIR' => trim(@$fpost['selunit_terakhir']),
			'JABATAN_TERAKHIR' => trim(@$fpost['seljabatan_terakhir']),
			'ALASAN_KELUAR' => trim(@$fpost['txtalasan_keluar']),
			'REKOMENDASI' => trim(@$fpost['txtrekomendasi']),
			'MOD_DATE' => datenow(), 
			'MOD_BY' => session()->get('idp'),
			'STATUSID' => 1
		);
		
		if ($fpost['txtstatus_edit'] == 'Change') {
			$foldernya = UPLOAD_PATH . "files/";
			$upload_path1 = "hrd/";
			$upload_path = $foldernya . $upload_path1;
		
			// Ensure the upload directory exists
			if (!is_dir($upload_path)) {
				mkdir($upload_path, 0777, true); // Create the directory with correct permissions
			}
		
			$files = $_FILES;
			$date = date('ymd'); 
			
			$nama_file = @$files['upload_files']['name'];
			$path_tmp = @$files['upload_files']['tmp_name'];
			$newfile = $date.'_'.cutstr(cleanteks($nama_file),100);
			$ext = pathinfo($nama_file, PATHINFO_EXTENSION);
			
			
			@move_uploaded_file($path_tmp, $upload_path.$newfile);

			
			$filesize = filesize($upload_path.$newfile); // bytes
			$filesize = round($filesize / 1024, 2); //kb

			$data+=[
				'NAMA_FILE' => $newfile,
				'FILETYPE' => $ext,
				'FILESIZE' => $filesize
			];
		}
		 //print_r ($data);
		$builder = $this->db->table('h_kontrak_pegawai');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	  

	public function kontrakpegawai_del($id)
	{
		$data = array(
			'STATUSID' => 0,
			'MOD_DATE' => datenow(), 
			'MOD_BY' => session()->get('idp')
		);
		$builder = $this->db->table('h_kontrak_pegawai');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	//s: kontrak pegawai



	//s: qjabatan pegawai
	public function qjabatan_pegawai($idemp,$id=0)
	{
		if ($id == 0) {
			$q = $this->db->query("select a.*,b.JOBTITLE,c.NAME as namadept from h_jabatan_pegawai a 
			left join jobs b on a.IDJABATAN=b.ID 
			left join departments c on a.UNIT_KERJA=c.ID
			where a.IDEMP='".$idemp."' and a.STATUSID=1 order by a.TGL_SK ASC");
		} else {
			$q = $this->db->query("select a.*,b.JOBTITLE,c.NAME as namadept from h_jabatan_pegawai a 	
			left join jobs b on a.IDJABATAN=b.ID 
			left join departments c on a.UNIT_KERJA=c.ID
			where a.ID='" . $id . "' and a.IDEMP='".$idemp."' and a.STATUSID=1  LIMIT 1");
		}
		return $q;
	}

	public function jabatanpegawai_insert($id='')
	{
		$fpost = $this->request->getPost();
		$data = array(
			'IDEMP' => trim(@$fpost['txtIDEMP']),
			'IDJABATAN' => trim(@$fpost['seljabatan']),
			'IDJENIS' => trim(@$fpost['seljenis']),
			'UNIT_KERJA' => trim(@$fpost['seldept']),
			'NO_SK' => trim(@$fpost['txtno_sk']),
			'TGL_SK' => date_saveto_db(trim(@$fpost['txttgl_sk']),1),
			'PJ_UNIT' => @$fpost['selpj_unit'],
			'UTAMA' => @$fpost['selutama'],
			'STATUS_JABATAN' => trim(@$fpost['selstatus']),
			'STATUSID' => 1
		);
		$builder = $this->db->table('h_jabatan_pegawai');
		if ($id == '') {
			$data += array('CREATED_DATE' => datenow(), 'CREATED_BY' => session()->get('idp'));
			$builder->insert($data);
		} else {
			$data += array('MOD_DATE' => datenow(), 'MOD_BY' => session()->get('idp'));
			$builder->where('ID', $id);
			$builder->update($data);
		}
		
	}

	public function jabatanpegawai_del($id)
	{
		$data = array(
			'STATUSID' => 0,
			'MOD_DATE' => datenow(), 
			'MOD_BY' => session()->get('idp')
		);
		$builder = $this->db->table('h_jabatan_pegawai');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	//s: jabatan pegawai

	//s: izin profesi pegawai
	public function qizinprofesi_pegawai($idemp,$id=0)
	{
		if ($id == 0) {
			$q = $this->db->query("select a.* from h_izinprofesi_pegawai a 
			where a.IDEMP='".$idemp."' and a.STATUSID=1 order by a.TGL_BERLAKU_AWAL ASC");
		} else {
			$q = $this->db->query("select a.* from h_izinprofesi_pegawai a 	
			where a.ID='" . $id . "' and a.IDEMP='".$idemp."' and a.STATUSID=1  LIMIT 1");
		}
		return $q;
	}

	public function get_sip_dokter($idemp) {
		$q = $this->db->query("select * from h_izinprofesi_pegawai where JENIS=2 and IDEMP='".$idemp."' order by ID DESC limit 1");
		if ($q->getNumRows() > 0 ) {
			$row = $q->getResultArray();
			$nosip = @$row[0]['NOMOR'];
		} else {
			$nosip = '-';
		}
		return $nosip;
	}

	public function izinprofesipegawai_insert() {
 
		$fpost = $this->request->getPost();
		$khash = enc_dec(1,date('ymdhis').session()->get('idp'));
		$khash = str_replace('+','',$khash);
		$foldernya=UPLOAD_PATH."files/";
		$upload_path1 = "hrd/";
		$upload_path = $foldernya.$upload_path1;

		$files = $_FILES; //$this->request->getFile('upload_files');
		// $jmlfile = count(@$files['upload_files']['name']);
		//$jmlfile = isset($files['upload_files']) ? count($files['upload_files']['name']) : 0;
		//if (@$files['upload_files']['name']!=='') {
		if (!empty($files['upload_files']['name'])) {
			
			$date = date('ymd'); 
			$nama_file = @$files['upload_files']['name'];
			$path_tmp = @$files['upload_files']['tmp_name'];
			$newfile = $date.'_'.cutstr(cleanteks($nama_file),100);
			$ext = pathinfo($nama_file, PATHINFO_EXTENSION);
			
			
			@move_uploaded_file($path_tmp, $upload_path.$newfile);

			
			$filesize = filesize($upload_path.$newfile); // bytes
			$filesize = round($filesize / 1024, 2); //kb
		} else {
			$newfile = '';
			$ext ='';
			$filesize = '';
		}	
		   
			//echo $upload_path1;
			$data = array(
				'IDEMP' => trim(@$fpost['txtIDEMP']),
				'JENIS' => trim(@$fpost['seljenis']),
				'NOMOR' => trim(@$fpost['txtno_sk']),
				'TGL_BERLAKU_AWAL' => date_saveto_db(trim(@$fpost['txttgl_1']),1),
				'TGL_BERLAKU_AKHIR' => date_saveto_db(trim(@$fpost['txttgl_2']),1),
				'KETERANGAN' => trim(@$fpost['txtketerangan']),
				'STATUS_BERLAKU' => @$fpost['selstatus'],
				'NAMA_FILE' => $newfile,
				'FILETYPE' => $ext,
				'FILESIZE' => $filesize,
				'CREATED_DATE' => datenow(), 
				'CREATED_BY' => session()->get('idp'),
				'STATUSID' => 1
			);
			//print_r ($data);
			$builder = $this->db->table('h_izinprofesi_pegawai');
			$builder->insert($data);
			
	}
	  
	public function izinprofesipegawai_upd($id) {
		//$filepath = $filename = $filesize ='';
		// $file = new \CodeIgniter\Files\File($path);
		$fpost = $this->request->getPost();
		
		$data = array(
			'IDEMP' => trim(@$fpost['txtIDEMP']),
			'JENIS' => trim(@$fpost['seljenis']),
			'NOMOR' => trim(@$fpost['txtno_sk']),
			'TGL_BERLAKU_AWAL' => date_saveto_db(trim(@$fpost['txttgl_1']),1),
			'TGL_BERLAKU_AKHIR' => date_saveto_db(trim(@$fpost['txttgl_2']),1),
			'KETERANGAN' => trim(@$fpost['txtketerangan']),
			'STATUS_BERLAKU' => @$fpost['selstatus'],
			'MOD_DATE' => datenow(), 
			'MOD_BY' => session()->get('idp'),
			'STATUSID' => 1
		);
		
		if ($fpost['txtstatus_edit'] == 'Change') {
			$foldernya = UPLOAD_PATH . "files/";
			$upload_path1 = "hrd/";
			$upload_path = $foldernya . $upload_path1;
		
			// Ensure the upload directory exists
			if (!is_dir($upload_path)) {
				mkdir($upload_path, 0777, true); // Create the directory with correct permissions
			}
		
			$files = $_FILES;
			$date = date('ymd'); 
			
			$nama_file = @$files['upload_files']['name'];
			$path_tmp = @$files['upload_files']['tmp_name'];
			$newfile = $date.'_'.cutstr(cleanteks($nama_file),100);
			$ext = pathinfo($nama_file, PATHINFO_EXTENSION);
			
			@move_uploaded_file($path_tmp, $upload_path.$newfile);

			
			$filesize = filesize($upload_path.$newfile); // bytes
			$filesize = round($filesize / 1024, 2); //kb

			$data+=[
				'NAMA_FILE' => $newfile,
				'FILETYPE' => $ext,
				'FILESIZE' => $filesize
			];
		}
		 //print_r ($data);
		$builder = $this->db->table('h_izinprofesi_pegawai');
		$builder->where('ID', $id);
		$builder->update($data);
	}

	public function izinprofesipegawai_del($id)
	{
		$data = array(
			'STATUSID' => 0,
			'MOD_DATE' => datenow(), 
			'MOD_BY' => session()->get('idp')
		);
		$builder = $this->db->table('h_izinprofesi_pegawai');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	//s: izin profesi pegawai

	//s: pendidikan pegawai
	public function qpendidikan_pegawai($idemp,$id=0)
	{
		if ($id == 0) {
			$q = $this->db->query("select a.* from h_pendidikan_pegawai a 
			where a.IDEMP='".$idemp."' and a.STATUSID=1 order by a.TH_IJAZAH ASC");
		} else {
			$q = $this->db->query("select a.* from h_pendidikan_pegawai a 	
			where a.ID='" . $id . "' and a.IDEMP='".$idemp."' and a.STATUSID=1  LIMIT 1");
		}
		return $q;
	}

	public function pendidikanpegawai_insert($id='')
	{
		$fpost = $this->request->getPost();
		$khash = enc_dec(1,date('ymdhis').session()->get('idp'));
		$khash = str_replace('+','',$khash);
		$foldernya=UPLOAD_PATH."files/";
		$upload_path1 = "hrd/";
		$upload_path = $foldernya.$upload_path1;

		$files = $_FILES;
		if (!empty($files['upload_files']['name'])) {
			
			$date = date('ymd'); 
			$nama_file = @$files['upload_files']['name'];
			$path_tmp = @$files['upload_files']['tmp_name'];
			$newfile = $date.'_'.cutstr(cleanteks($nama_file),100);
			$ext = pathinfo($nama_file, PATHINFO_EXTENSION);
			
			
			@move_uploaded_file($path_tmp, $upload_path.$newfile);

			
			$filesize = filesize($upload_path.$newfile); // bytes
			$filesize = round($filesize / 1024, 2); //kb
		} else {
			$newfile = '';
			$ext ='';
			$filesize = '';
		}	
		   
			//echo $upload_path1;
			$data = array(
				'IDEMP' => trim(@$fpost['txtIDEMP']),
				'IDPENDIDIKAN' => trim(@$fpost['selpendidikan']),
				'NAMA' => trim(@$fpost['txtnama']),
				'TEMPAT' =>  trim(@$fpost['txttempat']),
				'JURUSAN' =>  trim(@$fpost['txtjurusan']),
				'NO_IJAZAH' => trim(@$fpost['txtno_ijazah']),
				'TH_IJAZAH' => trim(@$fpost['txtth_ijazah']),
				'TGL_VERIFIKASI' => date_saveto_db(trim(@$fpost['txttgl_verifikasi']),1),
				'NAMA_FILE' => $newfile,
				'FILETYPE' => $ext,
				'FILESIZE' => $filesize,
				'CREATED_DATE' => datenow(), 
				'CREATED_BY' => session()->get('idp'),
				'STATUSID' => 1
			);
			//print_r ($data);
			$builder = $this->db->table('h_pendidikan_pegawai');
			$builder->insert($data);
		
	}

	public function pendidikanpegawai_upd($id) {
		$fpost = $this->request->getPost();
		
		$data = array(
			'IDEMP' => trim(@$fpost['txtIDEMP']),
			'IDPENDIDIKAN' => trim(@$fpost['selpendidikan']),
			'NAMA' => trim(@$fpost['txtnama']),
			'TEMPAT' =>  trim(@$fpost['txttempat']),
			'JURUSAN' =>  trim(@$fpost['txtjurusan']),
			'NO_IJAZAH' => trim(@$fpost['txtno_ijazah']),
			'TH_IJAZAH' => trim(@$fpost['txtth_ijazah']),
			'TGL_VERIFIKASI' => date_saveto_db(trim(@$fpost['txttgl_verifikasi']),1),
			'MOD_DATE' => datenow(), 
			'MOD_BY' => session()->get('idp'),
			'STATUSID' => 1
		);
		
		if ($fpost['txtstatus_edit'] == 'Change') {
			$foldernya = UPLOAD_PATH . "files/";
			$upload_path1 = "hrd/";
			$upload_path = $foldernya . $upload_path1;
		
			// Ensure the upload directory exists
			if (!is_dir($upload_path)) {
				mkdir($upload_path, 0777, true); // Create the directory with correct permissions
			}
		
			$files = $_FILES;
			$date = date('ymd'); 
			
			$nama_file = @$files['upload_files']['name'];
			$path_tmp = @$files['upload_files']['tmp_name'];
			$newfile = $date.'_'.cutstr(cleanteks($nama_file),100);
			$ext = pathinfo($nama_file, PATHINFO_EXTENSION);
			
			@move_uploaded_file($path_tmp, $upload_path.$newfile);

			
			$filesize = filesize($upload_path.$newfile); // bytes
			$filesize = round($filesize / 1024, 2); //kb

			$data+=[
				'NAMA_FILE' => $newfile,
				'FILETYPE' => $ext,
				'FILESIZE' => $filesize
			];
		}
		 //print_r ($data);
		$builder = $this->db->table('h_pendidikan_pegawai');
		$builder->where('ID', $id);
		$builder->update($data);
	}

	public function pendidikanpegawai_del($id)
	{
		$data = array(
			'STATUSID' => 0,
			'MOD_DATE' => datenow(), 
			'MOD_BY' => session()->get('idp')
		);
		$builder = $this->db->table('h_pendidikan_pegawai');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	//s: pendidikan pegawai


	//s: pekerjaan pegawai
	public function qpekerjaan_pegawai($idemp,$id=0)
	{
		if ($id == 0) {
			$q = $this->db->query("select a.* from h_pekerjaan_pegawai a 
			where a.IDEMP='".$idemp."' and a.STATUSID=1 order by a.TGL_KELUAR ASC");
		} else {
			$q = $this->db->query("select a.* from h_pekerjaan_pegawai a 	
			where a.ID='" . $id . "' and a.IDEMP='".$idemp."' and a.STATUSID=1  LIMIT 1");
		}
		return $q;
	}

	public function pekerjaanpegawai_insert($id='')
	{
		$fpost = $this->request->getPost();
		$data = array(
			'IDEMP' => trim(@$fpost['txtIDEMP']),
			'JABATAN' => trim(@$fpost['txtjabatan']),
			'NAMA_PERUSAHAAN' => trim(@$fpost['txtnama_perusahaan']),
			'ALAMAT' => trim(@$fpost['txtalamat']),
			'TGL_MASUK' => date_saveto_db(trim(@$fpost['txttgl_masuk']),1),
			'TGL_KELUAR' => date_saveto_db(trim(@$fpost['txttgl_keluar']),1),
			'ALASAN_KELUAR' => trim(@$fpost['txtalasan_keluar']),
			'KETERANGAN' => trim(@$fpost['txtketerangan']),
			'STATUSID' => 1
		);
		$builder = $this->db->table('h_pekerjaan_pegawai');
		if ($id == '') {
			$data += array('CREATED_DATE' => datenow(), 'CREATED_BY' => session()->get('idp'));
			$builder->insert($data);
		} else {
			$data += array('MOD_DATE' => datenow(), 'MOD_BY' => session()->get('idp'));
			$builder->where('ID', $id);
			$builder->update($data);
		}
		
	}

	public function pekerjaanpegawai_del($id)
	{
		$data = array(
			'STATUSID' => 0,
			'MOD_DATE' => datenow(), 
			'MOD_BY' => session()->get('idp')
		);
		$builder = $this->db->table('h_pekerjaan_pegawai');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	//s: pekerjaan pegawai


	//s: diklat pegawai

	public function qdiklat_pegawai($idemp,$id=0)
	{
		if ($id == 0) {
			$q = $this->db->query("select a.* from h_diklat_pegawai a 
			where a.IDEMP='".$idemp."' and a.STATUSID=1 order by a.TGL_MULAI ASC");
		} else {
			$q = $this->db->query("select a.* from h_diklat_pegawai a 	
			where a.ID='" . $id . "' and a.IDEMP='".$idemp."' and a.STATUSID=1  LIMIT 1");
		}
		return $q;
	}
	public function diklatpegawai_insert($id='')
	{
		$fpost = $this->request->getPost();
		$foldernya=UPLOAD_PATH."files/";
		$upload_path1 = "hrd/";
		$upload_path = $foldernya.$upload_path1;

		$files = $_FILES;
		if (!empty($files['upload_file']['name'])) {
			
			$date = date('ymd'); 
			$nama_file = @$files['upload_files']['name'];
			$path_tmp = @$files['upload_files']['tmp_name'];
			$newfile = $date.'_'.cutstr(cleanteks($nama_file),100);
			$ext = pathinfo($nama_file, PATHINFO_EXTENSION);
			
			@move_uploaded_file($path_tmp, $upload_path.$newfile);
			
			$filesize = filesize($upload_path.$newfile); // bytes
			$filesize = round($filesize / 1024, 2); //kb
		} else {
			$newfile = '';
			$ext ='';
			$filesize = '';
		}	
		   
			//echo $upload_path1;
			$data = array(
				'IDEMP' => trim(@$fpost['txtIDEMP']),
				'TYPE' => trim(@$fpost['seltipe']),
				'JENIS_DIKLAT' => trim(@$fpost['seljenis']),
				'NAMA_DIKLAT' => trim(@$fpost['txtnama_diklat']),
				'PENYELENGGARA' => trim(@$fpost['txtpenyelenggara']),
				'TEMPAT' => trim(@$fpost['txttempat']),
				'TGL_MULAI' => date_saveto_db(trim(@$fpost['txttgl_mulai']),1),
				'TGL_SELESAI' => date_saveto_db(trim(@$fpost['txttgl_selesai']),1),
				'LAMA_DIKLAT' => trim(@$fpost['txtlama']),
				'NO_SERTIFIKAT' => trim(@$fpost['txtno_sertifikat']),
				'TGL_SERTIFIKAT' => date_saveto_db(trim(@$fpost['txttgl_sertifikat']),1),	
				'CATATAN' => trim(@$fpost['txtcatatan']),
				'SKP' => trim(@$fpost['txtskp']),
				'NAMA_FILE' => $newfile,
				'FILETYPE' => $ext,
				'FILESIZE' => $filesize,
				'CREATED_DATE' => datenow(), 
				'CREATED_BY' => session()->get('idp'),
				'STATUSID' => 1
			);
			//print_r ($data);
			$builder = $this->db->table('h_diklat_pegawai');
			$builder->insert($data);
		
	}

	public function diklatpegawai_upd($id) {
		$fpost = $this->request->getPost();
		
		$data = array(
			'IDEMP' => trim(@$fpost['txtIDEMP']),
			'TYPE' => trim(@$fpost['seltipe']),
			'JENIS_DIKLAT' => trim(@$fpost['seljenis']),
			'NAMA_DIKLAT' => trim(@$fpost['txtnama_diklat']),
			'PENYELENGGARA' => trim(@$fpost['txtpenyelenggara']),
			'TEMPAT' => trim(@$fpost['txttempat']),
			'TGL_MULAI' => date_saveto_db(trim(@$fpost['txttgl_mulai']),1),
			'TGL_SELESAI' => date_saveto_db(trim(@$fpost['txttgl_selesai']),1),
			'LAMA_DIKLAT' => trim(@$fpost['txtlama']),
			'NO_SERTIFIKAT' => trim(@$fpost['txtno_sertifikat']),
			'TGL_SERTIFIKAT' => date_saveto_db(trim(@$fpost['txttgl_sertifikat']),1),	
			'CATATAN' => trim(@$fpost['txtcatatan']),
			'SKP' => trim(@$fpost['txtskp']),
			'MOD_DATE' => datenow(), 
			'MOD_BY' => session()->get('idp'),
			'STATUSID' => 1
		);
		
		if ($fpost['txtstatus_edit'] == 'Change') {
			$foldernya = UPLOAD_PATH . "files/";
			$upload_path1 = "hrd/";
			$upload_path = $foldernya . $upload_path1;
		
			// Ensure the upload directory exists
			if (!is_dir($upload_path)) {
				mkdir($upload_path, 0777, true); // Create the directory with correct permissions
			}
		
			$files = $_FILES;
			$date = date('ymd'); 
			
			$nama_file = @$files['upload_files']['name'];
			$path_tmp = @$files['upload_files']['tmp_name'];
			$newfile = $date.'_'.cutstr(cleanteks($nama_file),100);
			$ext = pathinfo($nama_file, PATHINFO_EXTENSION);
			
			@move_uploaded_file($path_tmp, $upload_path.$newfile);

			
			$filesize = filesize($upload_path.$newfile); // bytes
			$filesize = round($filesize / 1024, 2); //kb

			$data+=[
				'NAMA_FILE' => $newfile,
				'FILETYPE' => $ext,
				'FILESIZE' => $filesize
			];
		}
		 //print_r ($data);
		$builder = $this->db->table('h_diklat_pegawai');
		$builder->where('ID', $id);
		$builder->update($data);
	}


	public function diklatpegawai_del($id)
	{
		$data = array(
			'STATUSID' => 0,
			'MOD_DATE' => datenow(), 
			'MOD_BY' => session()->get('idp')
		);
		$builder = $this->db->table('h_diklat_pegawai');
		$builder->where('ID', $id);
		$builder->update($data);
	}
	//e; diklat pegawai

	//s: ppk / faskes
	public function qppk_rujukan($id=0)
	{ 
	  if ($id==0) {
		$q = $this->db->query("select * from m_faskes where is_del='f' order by nama_instansi ASC");
	  } else {
		$q = $this->db->query("select * from m_faskes where ID='".$id."' LIMIT 1");
	  }
	  return $q;
	  $q->freeResult(); 
	}

	public function ppk_rujukan_insert()
	{
		$data = array(
			'kd_instansi' => trim($this->request->getPost('txtkode')),
			'nama_instansi' => trim($this->request->getPost('txtnama')),
			'alamat' => trim($this->request->getPost('txtalamat')),
			'kota' => trim($this->request->getPost('txtkota')),
			'propinsi' => trim($this->request->getPost('txtpropinsi')),
			'no_telp' => trim($this->request->getPost('txttelp')),
			'no_fax' => trim($this->request->getPost('txtfax')),
			'kd_jns_ins' => trim($this->request->getPost('seljenis')),
			'kd_tipe_ins' => trim($this->request->getPost('seltipe')),
			'asal_data' => trim($this->request->getPost('selasal_data')),
			'created_by' => session()->get('idp'),
			'created_date' => datenow(),
			'is_aktif' => 't',
			'is_del' => 'f'
		);
		$builder = $this->db->table('m_faskes');
		$builder->insert($data);
	}

	public function ppk_rujukan_upd($id)
	{
		$data = array(
			'kd_instansi' => trim($this->request->getPost('txtkode')),
			'nama_instansi' => trim($this->request->getPost('txtnama')),
			'alamat' => trim($this->request->getPost('txtalamat')),
			'kota' => trim($this->request->getPost('txtkota')),
			'propinsi' => trim($this->request->getPost('txtpropinsi')),
			'no_telp' => trim($this->request->getPost('txttelp')),
			'no_fax' => trim($this->request->getPost('txtfax')),
			'kd_jns_ins' => trim($this->request->getPost('seljenis')),
			'kd_tipe_ins' => trim($this->request->getPost('seltipe')),
			'asal_data' => trim($this->request->getPost('selasal_data'))
		);
		$builder = $this->db->table('m_faskes');
		$builder->where('ID', $id);
		$builder->update($data);
	}

	public function ppk_rujukan_del($id)
	{
		$data = array('is_del' => 't','is_aktif' => 'f','user_del' => session()->get('idp'),'date_del' => datenow());
		$builder = $this->db->table('m_faskes');
		$builder->where('ID', $id);
		$builder->update($data);
	}

	public function jenis_faskes()
	{
		$q = $this->db->query("select * from m_jenis_faskes order by nama_jns_ins ASC");
		return $q;
	}

	public function tipe_faskes()
	{
		$q = $this->db->query("select * from m_tipe_faskes order by nama_tipe_ins ASC");
		return $q;
	}
	//e : faskes


}
