<?php
/* controller for Keuangan by irfani@gmail.com on 10 Agustus 2021*/
namespace App\Controllers;
use App\Models\Mrekammedis;

class Rekammedis extends SimrsController
{
    protected $db;
    public function __construct()
    {
        $this->db = db_connect();
        $this->vfolder = "rm/";
    }

    public function index()
    {
        return redirect()->to("/rekammedis/laporaninternal");
    }

    public function laporaninternal()
    {
        $menuid = 357;
        if (session()->get("logged_in") == false && !session()->get("idp")) {
            return redirect()->to("/login");
        }

        if (
            !$this->mapp->have_menu_access(session()->get("levelid"), $menuid)
        ) {
            return redirect()->to(base_url("warning/alert/2"));
        }

        $data["content_title"] = "Laporan Internal";
        $data["menunav"] = $this->lapp->menu_navigation(208);
        $data["breadcrumb"] = $this->lapp->breadcrumb($menuid);
        $data["main_content"] = "";
        $data["add_js"] = "";

        return view($this->vfolder . "lapinternal_view", $data);
    }
    public function lap_pengunjung()
    {
        $menuid = 687;
        if (session()->get("logged_in") == false && !session()->get("idp")) {
            return redirect()->to("/login");
        }

        if (
            !$this->mapp->have_menu_access(session()->get("levelid"), $menuid)
        ) {
            return redirect()->to(base_url("warning/alert/2"));
        }

        $data["content_title"] = "Pengunjung RS";
        $data["menunav"] = $this->lapp->menu_navigation(208);
        $data["breadcrumb"] = $this->lapp->breadcrumb($menuid);
        $data["main_content"] = "";
        $data["add_js"] = "";

        return view($this->vfolder . "pengunjung_view", $data);
    }
    public function pengunjungrs_getdata()
    {
        $this->mdt = new Mrekammedis();
        $tbl = "t_pendaftaran a";
        $column_order = [
            null,
            "a.JAMREG",
            "b.NAMA",
            "b.NOMR",
            "c.NAMA",
            "a.PASIENBARU",
            "d.NAMA",
            "a.KDRUJUK",
            "b.JENISKELAMIN",
            "b.AGAMA",
            "b.STATUS_KAWIN",
            "b.PENDIDIKAN",
            "b.PEKERJAAN",
        ];
        $column_search = [
            "a.JAMREG",
            "b.NAMA",
            "b.NOMR",
            "c.NAMA",
            "a.PASIENBARU",
            "d.NAMA",
            "a.KDRUJUK",
            "b.JENISKELAMIN",
            "b.AGAMA",
            "b.STATUS_KAWIN",
            "b.PENDIDIKAN",
            "b.PEKERJAAN",
        ];
        $order = ["a.JAMREG" => "DESC"];
        $addwhere = ["a.STATUS_KELUAR!=" => "11"];
        if ($this->request->getPost()) {
            $lists = $this->mdt->get_dt_pengunjung(
                $tbl,
                $column_search,
                $column_order,
                $order,
                $addwhere,
            );
            $data = [];
            $no = $this->request->getPost("start");

            foreach ($lists as $arow) {
                $no++;
                $row = [];

                $baru = $arow->PASIENBARU == 1 ? "BARU" : "LAMA";
                $umur = "";
                if (!empty($arow->TGLLAHIR)) {
                    $lahir = new \DateTime($arow->TGLLAHIR);
                    $sekarang = new \DateTime();
                    $umur = $lahir->diff($sekarang)->y . " th";
                }
                $row[0] = $no;
                $row[1] = dateformatindo($arow->JAMREG, 92);
                $row[2] = $arow->NOMR;
                $row[3] = html_decode($arow->namapx);
                $row[4] = $arow->JENISKELAMIN;
                $row[5] = $umur;
                $row[6] = $arow->carabayar;
                $row[7] = $arow->nama_klinik;
                // $row[8] = get_jenis_rujukan($arow->KDRUJUK);
                $row[8] = $baru;
                $data[] = $row;
            }
            $output = [
                "draw" => $this->request->getPost("draw"),
                "recordsTotal" => $this->mdt->count_all_pengunjung(
                    $tbl,
                    $addwhere,
                ),
                "recordsFiltered" => $this->mdt->count_filtered_pengunjung(
                    $tbl,
                    $column_search,
                    $column_order,
                    $order,
                    $addwhere,
                ),
                "data" => $data,
            ];
            echo json_encode($output);
        }
    }
    public function lap_kunjungan()
    {
        $menuid = 688;
        if (session()->get("logged_in") == false && !session()->get("idp")) {
            return redirect()->to("/login");
        }

        if (
            !$this->mapp->have_menu_access(session()->get("levelid"), $menuid)
        ) {
            return redirect()->to(base_url("warning/alert/2"));
        }

        $data["content_title"] = "Kunjungan Rawat Jalan";
        $data["menunav"] = $this->lapp->menu_navigation(208);
        $data["breadcrumb"] = $this->lapp->breadcrumb($menuid);
        $data["main_content"] = "";
        $data["add_js"] = "";

        return view($this->vfolder . "kunjunganrajal_view", $data);
    }
    public function kunjunganrajal_getdata()
    {
        $this->mdt = new Mrekammedis();
        $tbl = "t_diagnosadanterapi a";
        $column_order = [
            null,
            "b.JAMREG",
            "c.NAMA",
            "c.NOMR",
            "c.TGLLAHIR",
            "b.UMUR",
            "c.ALAMAT",
            "d.NAMA",
            "c.JENISKELAMIN",
        ];
        $column_search = [
            "b.JAMREG",
            "c.NAMA",
            "c.NOMR",
            "c.TGLLAHIR",
            "b.UMUR",
            "c.ALAMAT",
            "d.NAMA",
            "c.JENISKELAMIN",
        ];
        $order = ["b.JAMREG" => "DESC"];
        $addwhere = "b.STATUS_KELUAR != '11' AND b.KDPOLY != '14'";
        // if ($this->request->getPost()) {
        $lists = $this->mdt->get_dt_kunjungan(
            $tbl,
            $column_search,
            $column_order,
            $order,
            $addwhere,
        );
        $data = [];
        $no = $this->request->getPost("start");

        foreach ($lists as $arow) {
            $no++;
            $row = [];
            if (@$arow->id_diagnosis != "") {
                $id_diagnosis =
                    "'" . str_replace("#", "','", @$arow->id_diagnosis) . "'";

                $sql_askep = $this->db->query(
                    "select GROUP_CONCAT(NAMA_DIAGNOSIS SEPARATOR ', ') as nama_diagnosis from askep_diagnosis where KODE IN (" .
                        $id_diagnosis .
                        ")",
                );
                $raskep = $sql_askep->getResultArray();
                $askep_diagnosis = @$raskep[0]["nama_diagnosis"];
            } else {
                $askep_diagnosis = "";
            }

            $diagnosa_medis = "";
            if ($arow->DIAGNOSA_MEDIS2 != "") {
                $diagnosa_medis =
                    $arow->DIAGNOSA_MEDIS . ",<br>" . $arow->DIAGNOSA_MEDIS2;
            } else {
                $diagnosa_medis = $arow->DIAGNOSA_MEDIS;
            }
            $umur = "";
            if (!empty($arow->TGLLAHIR)) {
                $lahir = new \DateTime($arow->TGLLAHIR);
                $sekarang = new \DateTime();
                $umur = $lahir->diff($sekarang)->y . " th";
            }
            $kasusbaru = $arow->PASIENBARU == 1 ? "Baru" : "Lama";
            $baru = $arow->PASIENBARU == 1 ? "Baru" : "Lama";
            $row[0] = $no;
            $row[1] = dateformatindo($arow->JAMREG, 92);
            $row[2] = $arow->NOMR;
            $row[3] = html_decode($arow->namapx);
            $row[4] = $arow->JENISKELAMIN;
            $row[5] = $umur;
            $row[6] = $arow->carabayar;
            $row[7] = $arow->nama_klinik;
            $row[8] = $baru;
            $row[9] = $kasusbaru;
            $row[10] = $arow->NAMADOKTER;
            $row[11] = $arow->statuskeluar;
            $data[] = $row;
        }
        $output = [
            "draw" => $this->request->getPost("draw"),
            "recordsTotal" => $this->mdt->count_all_kunjungan($tbl, $addwhere),
            "recordsFiltered" => $this->mdt->count_filtered_kunjungan(
                $tbl,
                $column_search,
                $column_order,
                $order,
                $addwhere,
            ),
            "data" => $data,
        ];
        echo json_encode($output);
        // }
    }

    public function lap_kunjungan_gd()
    {
        $menuid = 688;
        if (session()->get("logged_in") == false && !session()->get("idp")) {
            return redirect()->to("/login");
        }

        if (
            !$this->mapp->have_menu_access(session()->get("levelid"), $menuid)
        ) {
            return redirect()->to(base_url("warning/alert/2"));
        }

        $data["content_title"] = "Kunjungan Instalasi Gawat Darurat";
        $data["menunav"] = $this->lapp->menu_navigation(208);
        $data["breadcrumb"] = $this->lapp->breadcrumb($menuid);
        $data["main_content"] = "";
        $data["add_js"] = "";

        return view($this->vfolder . "kunjungangd_view", $data);
    }

    public function kunjungangd_getdata()
    {
        $this->mdt = new Mrekammedis();
        $tbl = "t_diagnosadanterapi a";
        $column_order = [
            null,
            "b.JAMREG",
            "c.NAMA",
            "c.NOMR",
            "c.TGLLAHIR",
            "b.UMUR",
            "c.ALAMAT",
            "d.NAMA",
            "c.JENISKELAMIN",
        ];
        $column_search = [
            "b.JAMREG",
            "c.NAMA",
            "c.NOMR",
            "c.TGLLAHIR",
            "b.UMUR",
            "c.ALAMAT",
            "d.NAMA",
            "c.JENISKELAMIN",
        ];
        $order = ["b.JAMREG" => "DESC"];
        $addwhere = "b.STATUS_KELUAR != '11' AND b.KDPOLY = '14'";
        // if ($this->request->getPost()) {
        $lists = $this->mdt->get_dt_kunjungan(
            $tbl,
            $column_search,
            $column_order,
            $order,
            $addwhere,
        );
        $data = [];
        $no = $this->request->getPost("start");

        foreach ($lists as $arow) {
            $no++;
            $row = [];
            if (@$arow->id_diagnosis != "") {
                $id_diagnosis =
                    "'" . str_replace("#", "','", @$arow->id_diagnosis) . "'";

                $sql_askep = $this->db->query(
                    "select GROUP_CONCAT(NAMA_DIAGNOSIS SEPARATOR ', ') as nama_diagnosis from askep_diagnosis where KODE IN (" .
                        $id_diagnosis .
                        ")",
                );
                $raskep = $sql_askep->getResultArray();
                $askep_diagnosis = @$raskep[0]["nama_diagnosis"];
            } else {
                $askep_diagnosis = "";
            }

            $diagnosa_medis = "";
            if ($arow->DIAGNOSA_MEDIS2 != "") {
                $diagnosa_medis =
                    $arow->DIAGNOSA_MEDIS . ",<br>" . $arow->DIAGNOSA_MEDIS2;
            } else {
                $diagnosa_medis = $arow->DIAGNOSA_MEDIS;
            }
            $kll = $arow->KLL == 1 ? "Ya" : "Tidak";
            $baru = $arow->PASIENBARU == 1 ? "Baru" : "Lama";
            $row[0] = $no;
            $row[1] = dateformatindo($arow->JAMREG, 92);
            $row[2] = $arow->NOMR;
            $row[3] = html_decode($arow->namapx);
            $row[4] = $arow->JENISKELAMIN;
            $row[5] = $arow->UMUR;
            $row[6] = $arow->carabayar;
            $row[7] = $arow->nama_klinik;
            $row[8] = $baru;
            $row[9] = $diagnosa_medis;
            $row[10] = $arow->NAMADOKTER;
            $row[11] = "";
            $row[12] = $kll;
            $row[13] = "";
            $row[14] = $arow->NAMA_PPK_RUJUK ?? "-";
            $row[15] = "";
            $row[16] = $arow->statuskeluar;
            $data[] = $row;
        }
        $output = [
            "draw" => $this->request->getPost("draw"),
            "recordsTotal" => $this->mdt->count_all_kunjungan($tbl, $addwhere),
            "recordsFiltered" => $this->mdt->count_filtered_kunjungan(
                $tbl,
                $column_search,
                $column_order,
                $order,
                $addwhere,
            ),
            "data" => $data,
        ];
        echo json_encode($output);
        // }
    }

    public function lap_masuk_ranap()
    {
        $menuid = 688;
        if (session()->get("logged_in") == false && !session()->get("idp")) {
            return redirect()->to("/login");
        }

        if (
            !$this->mapp->have_menu_access(session()->get("levelid"), $menuid)
        ) {
            return redirect()->to(base_url("warning/alert/2"));
        }

        $data["content_title"] = "Pasien Masuk Ranap";
        $data["menunav"] = $this->lapp->menu_navigation(208);
        $data["breadcrumb"] = $this->lapp->breadcrumb($menuid);
        $data["main_content"] = "";
        $data["add_js"] = "";

        return view($this->vfolder . "lap_masuk_ranap_view", $data);
    }

    public function lap_masuk_ranap_getdata()
    {
        $this->mdt = new Mrekammedis();
        $tbl = "t_admission a";
        $column_order = [
            null,
            "f.TGL_MASUKRS",
            "b.NOMR",
            "b.NAMA",
            "e.nama",
            "c.NAMA",
            "a.DOKTERPJ",
            "f.ALASAN_MASUK",
        ];
        $column_search = [
            "f.TGL_MASUKRS",
            "b.NOMR",
            "b.NAMA",
            "e.nama",
            "c.NAMA",
            "a.DOKTERPJ",
            "f.ALASAN_MASUK",
        ];
        $order = ["f.TGL_MASUKRS" => "DESC"];
        $addwhere =
            "f.STATUSID = 1 AND f.ALASAN_MASUK IN (SELECT ID FROM m_status_masukranap WHERE LOWER(NAMASTATUS) IN ('baru', 'pindahan dari rs lain', 'rawat ulang') AND STATUSID = 1)";
        $lists = $this->mdt->get_dt_ranap(
            $tbl,
            $column_search,
            $column_order,
            $order,
            $addwhere,
        );
        $data = [];
        $no = $this->request->getPost("start");
        foreach ($lists as $arow) {
            $no++;
            $row = [];
            $status_masuk = $this->mdt
                ->qstatusmasukranap($arow->ALASAN_MASUK)
                ->getRowArray();

            $umur = "";
            if (!empty($arow->TGLLAHIR)) {
                $lahir = new \DateTime($arow->TGLLAHIR);
                $sekarang = new \DateTime();
                $umur = $lahir->diff($sekarang)->y . " th";
            }
            $masuk_dari = $this->db
                ->query(
                    "SELECT NAMASTATUS FROM m_status_masukranap WHERE ID='{$arow->ALASAN_MASUK}' LIMIT 1",
                )
                ->getRow();

            // Get JENIS SPESIALISASI dari KDPOLY
            $spesialisasi = "";
            if (!empty($arow->KDPOLY)) {
                $qpoly = $this->db->query(
                    "SELECT NAMA FROM m_poly WHERE ID='" .
                        $arow->KDPOLY .
                        "' LIMIT 1",
                );
                $rpoly = $qpoly->getRow();
                $spesialisasi = $rpoly->NAMA ?? "";
            }
            $row[0] = $no;
            $row[1] = dateformatindo($arow->TGL_MASUKRS, 92);
            $row[2] = $arow->NOMR;
            $row[3] = html_decode($arow->namapasien);
            $row[4] = $arow->JENISKELAMIN;
            $row[5] = $umur;
            $row[6] = $arow->carabayar;
            $row[7] = $arow->namakamar;
            $row[8] = $status_masuk["NAMASTATUS"] ?? "-";
            $row[9] = $spesialisasi;
            $row[10] = $this->simrs->get_nama_karyawan($arow->DOKTERPJ);
            $row[11] = $arow->NAMA_PPK_RUJUK ?? "-";
            $row[12] = $masuk_dari ? $masuk_dari->NAMASTATUS : "-";
            $data[] = $row;
        }
        $output = [
            "draw" => $this->request->getPost("draw"),
            "recordsTotal" => $this->mdt->count_all_ranap($tbl, $addwhere),
            "recordsFiltered" => $this->mdt->count_filtered_ranap(
                $tbl,
                $column_search,
                $column_order,
                $order,
                $addwhere,
            ),
            "data" => $data,
        ];
        echo json_encode($output);
    }

    public function lap_keluar_ranap()
    {
        $menuid = 688;
        if (session()->get("logged_in") == false && !session()->get("idp")) {
            return redirect()->to("/login");
        }

        if (
            !$this->mapp->have_menu_access(session()->get("levelid"), $menuid)
        ) {
            return redirect()->to(base_url("warning/alert/2"));
        }

        $data["content_title"] = "Pasien Keluar Ranap";
        $data["menunav"] = $this->lapp->menu_navigation(208);
        $data["breadcrumb"] = $this->lapp->breadcrumb($menuid);
        $data["main_content"] = "";
        $data["add_js"] = "";

        return view($this->vfolder . "lap_keluar_ranap_view", $data);
    }

    public function lap_keluar_ranap_getdata()
    {
        $this->mdt = new Mrekammedis();
        $tbl = "t_admission a";
        $column_order = [
            null,
            "b.NOMR",
            "b.NAMA",
            "b.JENISKELAMIN",
            "b.TGLLAHIR",
            "c.NAMA",
            "f.TGL_MASUKRS",
            "f.TGL_KELUARRS",
            "e.nama",
            "a.DOKTERPJ",
            "f.ALASAN_KELUAR",
        ];
        $column_search = [
            "b.NOMR",
            "b.NAMA",
            "b.JENISKELAMIN",
            "b.TGLLAHIR",
            "c.NAMA",
            "f.TGL_MASUKRS",
            "f.TGL_KELUARRS",
            "e.nama",
            "a.DOKTERPJ",
            "f.ALASAN_KELUAR",
        ];
        $order = ["f.TGL_KELUARRS" => "DESC"];
        $addwhere =
            "f.STATUSID = 1 AND f.TGL_KELUARRS IS NOT NULL AND f.TGL_KELUARRS <> '0000-00-00 00:00:00' AND f.ALASAN_KELUAR IN (SELECT ID FROM m_status_keluarranap WHERE LOWER(NAMASTATUS) IN ('Diijinkan Pulang', 'Dirujuk / Pindah RS Lain', 'Meninggal Dunia < 48 jam', 'Meninggal Dunia >= 48 Jam','Pulang Atas Permintaan Sendiri') AND STATUSID = 1)";
        $lists = $this->mdt->get_dt_ranap(
            $tbl,
            $column_search,
            $column_order,
            $order,
            $addwhere,
        );
        $data = [];
        $no = $this->request->getPost("start");
        foreach ($lists as $arow) {
            $no++;
            $row = [];
            $status_keluar = $this->mdt
                ->qstatuskeluarranap($arow->ALASAN_KELUAR)
                ->getRowArray();

            // Hitung UMUR
            $umur = "";
            if (!empty($arow->TGLLAHIR)) {
                $lahir = new \DateTime($arow->TGLLAHIR);
                $sekarang = new \DateTime();
                $umur = $lahir->diff($sekarang)->y;
            }

            // Hitung LOS (Length of Stay)
            $los = 0;
            if (!empty($arow->TGL_MASUKRS) && !empty($arow->TGL_KELUARRS)) {
                $tgl_masuk = new \DateTime($arow->TGL_MASUKRS);
                $tgl_keluar = new \DateTime($arow->TGL_KELUARRS);
                $los = $tgl_keluar->diff($tgl_masuk)->days;
            }

            // Get JENIS SPESIALISASI dari KDPOLY
            $spesialisasi = "";
            if (!empty($arow->KDPOLY)) {
                $qpoly = $this->db->query(
                    "SELECT NAMA FROM m_poly WHERE ID='" .
                        $arow->KDPOLY .
                        "' LIMIT 1",
                );
                $rpoly = $qpoly->getRow();
                $spesialisasi = $rpoly->NAMA ?? "";
            }
            // Kunjungan baru atau lama
            $Kunjungan = $arow->PASIENBARU == 1 ? "Baru" : "Lama";

            $row[0] = $no;
            $row[1] = $arow->NOMR;
            $row[2] = html_decode($arow->namapasien);
            $row[3] = $arow->JENISKELAMIN;
            $row[4] = $umur;
            $row[5] = $arow->carabayar;
            $row[6] = dateformatindo($arow->TGL_MASUKRS, 92);
            $row[7] = dateformatindo($arow->TGL_KELUARRS, 92);
            $row[8] = $los;
            $row[9] = $Kunjungan;
            $row[10] = $spesialisasi;
            $row[11] = $arow->namakamar;
            $row[12] = $this->simrs->get_nama_karyawan($arow->DOKTERPJ);
            $row[13] = !empty($arow->NAMA_PPK_RUJUK)
                ? $arow->NAMA_PPK_RUJUK
                : "-";
            $row[14] =
                !empty($status_keluar) && isset($status_keluar["NAMASTATUS"])
                    ? $status_keluar["NAMASTATUS"]
                    : "";
            $data[] = $row;
        }
        $output = [
            "draw" => $this->request->getPost("draw"),
            "recordsTotal" => $this->mdt->count_all_ranap($tbl, $addwhere),
            "recordsFiltered" => $this->mdt->count_filtered_ranap(
                $tbl,
                $column_search,
                $column_order,
                $order,
                $addwhere,
            ),
            "data" => $data,
        ];
        echo json_encode($output);
    }
    #region  Sensus Harian
    public function sensus_harian()
    {
        $menuid = 724;
        if (session()->get("logged_in") == false && !session()->get("idp")) {
            return redirect()->to("/login");
        }

        if (
            !$this->mapp->have_menu_access(session()->get("levelid"), $menuid)
        ) {
            return redirect()->to(base_url("warning/alert/2"));
        }

        $data["content_title"] = "Sensus Harian";
        $data["menunav"] = $this->lapp->menu_navigation(208);
        $data["breadcrumb"] = $this->lapp->breadcrumb($menuid);
        $data["main_content"] = "";
        $data["add_js"] = "";

        return view($this->vfolder . "sensus_harian_view", $data);
    }
    #endregion

    #region  GetData Sensus_Harian
    public function sensusharian_getdata()
    {
        $this->mdt = new Mrekammedis();

        // Get filter parameters
        $txttgl = $this->request->getPost("txttgl") ?: date("d-m-Y");
        $selcarabayar = $this->request->getPost("selcarabayar") ?: "";
        $selruangranap = $this->request->getPost("selruangranap") ?: "";

        // Convert date format from dd-mm-yyyy to yyyy-mm-dd
        $tgl_filter = date_saveto_db($txttgl, 1);

        // Query for patients admitted on this date - excluding room transfers
        $sql_masuk =
            "SELECT
			a.ID_ADMISSION,
			b.NOMR,
			b.NAMA as namapasien,
			b.JENISKELAMIN,
			b.TGLLAHIR,
			c.id as idcarabayar,
			c.NAMA as carabayar,
			e.NAMA as namakamar,
			f.TGL_MASUKRS,
			f.KELAS_RAWAT,
			a.DOKTERPJ,
			x.KDPOLY,
			x.PASIENBARU,
			x.NAMA_PPK_RUJUK,
			x.KDRUJUK
		FROM t_admission a
		LEFT JOIN m_pasien b ON a.IDXPASIEN=b.ID
		LEFT JOIN t_history_ranap f ON a.ID_ADMISSION = f.ID_ADMISSION AND f.STATUSID = 1
		LEFT JOIN m_carabayar c ON f.KDCARABAYAR = c.ID
		LEFT JOIN m_ruang e ON f.IDRUANG = e.ID
		LEFT JOIN t_pendaftaran x ON a.IDXDAFTAR = x.IDXDAFTAR
		WHERE DATE(f.TGL_MASUKRS) = '" .
            $tgl_filter .
            "'";

        if (!empty($selcarabayar)) {
            $sql_masuk .= " AND c.ID = '" . $selcarabayar . "'";
        }

        if (!empty($selruangranap)) {
            $sql_masuk .= " AND e.ID = '" . $selruangranap . "'";
        }

        $sql_masuk .= " GROUP BY a.ID_ADMISSION ORDER BY f.TGL_MASUKRS ASC";

        $result_masuk = $this->db->query($sql_masuk)->getResultArray();

        // Process masuk data
        $masuk_data = [];
        foreach ($result_masuk as $row) {
            $masuk_data[] = [
                "MRS" => $row["TGL_MASUKRS"] ?? "",
                "NOMR" => $row["NOMR"] ?? "",
                "namapasien" => html_decode($row["namapasien"] ?? ""),
                "JENISKELAMIN" => $row["JENISKELAMIN"] ?? "",
                "TGLLAHIR" => $row["TGLLAHIR"] ?? "",
                "namakamar" => $row["namakamar"] ?? "",
                "idcarabayar" => $row["idcarabayar"] ?? "",
                "carabayar" => $row["carabayar"] ?? "",
                "TGL_MASUKRS" => $row["TGL_MASUKRS"] ?? "",
                "KELAS_RAWAT" => $row["KELAS_RAWAT"] ?? "",
                "nama_dokter" => $this->simrs->get_nama_karyawan(
                    $row["DOKTERPJ"] ?? "",
                ),
                "KDPOLY" => $row["KDPOLY"] ?? "",
                "PASIENBARU" => $row["PASIENBARU"] ?? "",
                "NAMA_PPK_RUJUK" => $row["NAMA_PPK_RUJUK"] ?? "-",
                "KDRUJUK" => $row["KDRUJUK"] ?? "",
            ];
        }

        // Query for patients discharged on this date
        $sql_keluar =
            "SELECT
			a.ID_ADMISSION,
			b.NOMR,
			b.NAMA as namapasien,
			b.JENISKELAMIN,
			b.TGLLAHIR,
			c.NAMA as carabayar,
			e.NAMA as namakamar,
			f.TGL_MASUKRS,
			f.TGL_KELUARRS,
			f.ALASAN_KELUAR,
			g.NAMASTATUS,
			a.DOKTERPJ,
			x.KDPOLY
		FROM t_admission a
		LEFT JOIN m_pasien b ON a.IDXPASIEN = b.ID
		LEFT JOIN t_history_ranap f ON a.ID_ADMISSION = f.ID_ADMISSION AND f.STATUSID = 1
		LEFT JOIN m_carabayar c ON f.KDCARABAYAR = c.ID
		LEFT JOIN m_ruang e ON f.IDRUANG = e.ID
		LEFT JOIN m_status_keluarranap g ON f.ALASAN_KELUAR = g.ID
		LEFT JOIN t_pendaftaran x ON a.IDXDAFTAR = x.IDXDAFTAR
		WHERE DATE(f.TGL_KELUARRS) = '" .
            $tgl_filter .
            "'
		AND f.TGL_MASUKRS < '" .
            $tgl_filter .
            " 00:00:00'
		AND (g.NAMASTATUS IS NULL OR g.NAMASTATUS NOT LIKE '%Mutasi%')";

        if (!empty($selcarabayar)) {
            $sql_keluar .= " AND c.ID = '" . $selcarabayar . "'";
        }

        if (!empty($selruangranap)) {
            $sql_keluar .= " AND e.ID = '" . $selruangranap . "'";
        }

        $sql_keluar .= " GROUP BY a.ID_ADMISSION ORDER BY f.TGL_KELUARRS ASC";

        $result_keluar = $this->db->query($sql_keluar)->getResultArray();

        // Process keluar data
        $keluar_data = [];
        foreach ($result_keluar as $row) {
            $los = 0;
            if (!empty($row["TGL_MASUKRS"]) && !empty($row["TGL_KELUARRS"])) {
                try {
                    $tgl_masuk = new \DateTime($row["TGL_MASUKRS"]);
                    $tgl_keluar = new \DateTime($row["TGL_KELUARRS"]);
                    $los = $tgl_keluar->diff($tgl_masuk)->days + 1;
                } catch (\Exception $e) {
                    $los = 0;
                }
            }

            $keluar_data[] = [
                "NOMR" => $row["NOMR"] ?? "",
                "namapasien" => html_decode($row["namapasien"] ?? ""),
                "JENISKELAMIN" => $row["JENISKELAMIN"] ?? "",
                "namakamar" => $row["namakamar"] ?? "",
                "tgl_masuk" => dateformatindo($row["TGL_MASUKRS"] ?? "", 92),
                "tgl_keluar" => dateformatindo($row["TGL_KELUARRS"] ?? "", 92),
                "los" => $los,
                "carabayar" => $row["carabayar"] ?? "",
                "NAMASTATUS" => $row["NAMASTATUS"] ?? "-",
            ];
        }

        // Return JSON response
        echo json_encode([
            "pasien_masuk" => $masuk_data,
            "pasien_keluar" => $keluar_data,
            "total_masuk" => count($masuk_data),
            "total_keluar" => count($keluar_data),
        ]);
    }
    #endregion
    #region  Print Sensus Harian
    public function print_sensus_harian()
    {
        $this->mdt = new Mrekammedis();

        // Get filter parameters
        $txttgl1 = $this->request->getGet("txttgl1") ?: date("d-m-Y");
        $selcarabayar = $this->request->getGet("selcarabayar") ?: "";
        $selruangranap = $this->request->getGet("selruangranap") ?: "";

        // Convert date format from dd-mm-yyyy to yyyy-mm-dd
        $tgl_filter = date_saveto_db($txttgl1, 1);

        // Get verifikator data from session
        $id_verifikator = session()->get("idp");
        $nama_verifikator = "..........................";

        if (!empty($id_verifikator)) {
            try {
                // Cari di tabel employees
                $verifikator = $this->db
                    ->table("employees")
                    ->where("ID", $id_verifikator)
                    ->get()
                    ->getRowArray();
                if (!empty($verifikator)) {
                    $firstname = isset($verifikator["FIRSTNAME"])
                        ? $verifikator["FIRSTNAME"]
                        : "";
                    $lastname = isset($verifikator["LASTNAME"])
                        ? $verifikator["LASTNAME"]
                        : "";

                    $nama_verifikator = trim($firstname . " " . $lastname);
                    if (empty($nama_verifikator)) {
                        $nama_verifikator = "..........................";
                    }
                }
            } catch (\Exception $e) {
                // Jika tabel tidak ditemukan, gunakan nama default
                $nama_verifikator = "..........................";
            }
        }

        // Query for patients admitted on this date - excluding room transfers (mutasi)
        $sql_masuk =
            "
		SELECT
			a.ID_ADMISSION,
			b.NOMR,
			b.NAMA as namapasien,
			b.JENISKELAMIN,
			b.TGLLAHIR,
			c.id as idcarabayar,
			c.NAMA as carabayar,
			e.NAMA as namakamar,
			f.TGL_MASUKRS,
			f.KELAS_RAWAT,
			a.DOKTERPJ,
			x.KDPOLY,
			x.PASIENBARU,
			x.NAMA_PPK_RUJUK,
			x.KDRUJUK
		FROM t_admission a
		LEFT JOIN m_pasien b ON a.IDXPASIEN=b.ID
		LEFT JOIN t_history_ranap f ON a.ID_ADMISSION=f.ID_ADMISSION AND f.STATUSID=1
		LEFT JOIN m_carabayar c ON f.KDCARABAYAR=c.ID
		LEFT JOIN m_ruang e ON f.IDRUANG=e.ID
		LEFT JOIN t_pendaftaran x ON a.IDXDAFTAR=x.IDXDAFTAR
		WHERE f.TGL_MASUKRS < DATE_ADD('" .
            $tgl_filter .
            "', INTERVAL 1 DAY)
		AND (
			f.TGL_KELUARRS IS NULL
			OR f.TGL_KELUARRS = '0000-00-00 00:00:00'
			OR f.TGL_KELUARRS >= '" .
            $tgl_filter .
            " 00:00:00'
		)";

        if (!empty($selcarabayar)) {
            $sql_masuk .= " AND c.ID = '" . $selcarabayar . "'";
        }

        if (!empty($selruangranap)) {
            $sql_masuk .= " AND e.ID = '" . $selruangranap . "'";
        }

        $sql_masuk .= " GROUP BY a.ID_ADMISSION ORDER BY f.TGL_MASUKRS ASC";

        $result_masuk = $this->db->query($sql_masuk)->getResultArray();

        // Query for patients discharged on this date - excluding room transfers (mutasi)
        $sql_keluar =
            "SELECT
			a.ID_ADMISSION,
			b.NOMR,
			b.NAMA as namapasien,
			b.JENISKELAMIN,
			b.TGLLAHIR,
			c.id as idcarabayar,
			c.NAMA as carabayar,
			e.NAMA as namakamar,
			f.TGL_MASUKRS,
			f.TGL_KELUARRS,
			f.ALASAN_KELUAR,
			f.KELAS_RAWAT,
			g.NAMASTATUS,
			a.DOKTERPJ,
			x.KDPOLY
		FROM t_admission a
		LEFT JOIN m_pasien b ON a.IDXPASIEN=b.ID
		LEFT JOIN t_history_ranap f ON a.ID_ADMISSION = f.ID_ADMISSION AND f.STATUSID = 1
		LEFT JOIN m_carabayar c ON f.KDCARABAYAR = c.ID
		LEFT JOIN m_ruang e ON f.IDRUANG = e.ID
		LEFT JOIN m_status_keluarranap g ON f.ALASAN_KELUAR = g.ID
		LEFT JOIN t_pendaftaran x ON a.IDXDAFTAR = x.IDXDAFTAR
		WHERE DATE(f.TGL_KELUARRS) = '" .
            $tgl_filter .
            "'
		AND DATE(f.TGL_MASUKRS) < '" .
            $tgl_filter .
            "'
		AND (g.NAMASTATUS NOT LIKE '%Mutasi%' OR g.NAMASTATUS IS NULL)";

        if (!empty($selcarabayar)) {
            $sql_keluar .= " AND c.ID = '" . $selcarabayar . "'";
        }

        if (!empty($selruangranap)) {
            $sql_keluar .= " AND e.ID = '" . $selruangranap . "'";
        }

        $sql_keluar .= " GROUP BY a.ID_ADMISSION ORDER BY f.TGL_KELUARRS ASC";

        $result_keluar = $this->db->query($sql_keluar)->getResultArray();

        // Calculate statistics
        $data["tgl_filter"] = $txttgl1;
        $data["tgl_filter_db"] = $tgl_filter;
        $data["pasien_masuk"] = $result_masuk;
        $data["pasien_keluar"] = $result_keluar;
        $data["total_masuk"] = count($result_masuk);
        $data["total_keluar"] = count($result_keluar);
        $data["carabayar"] = $selcarabayar;
        $data["nama_verifikator"] = $nama_verifikator;

        // Get room name if selected
        if (!empty($selruangranap)) {
            $ruang_data = $this->db
                ->query(
                    "SELECT NAMA, JUMLAH_TT FROM m_ruang WHERE ID = '" .
                        $selruangranap .
                        "'",
                )
                ->getRow();
            $data["ruang"] = $ruang_data ? $ruang_data->NAMA : "";
            $data["jumlah_tt"] = $ruang_data ? $ruang_data->JUMLAH_TT : "";
        } else {
            $data["ruang"] = "";
        }

        return view($this->vfolder . "print/print_sensus_harian", $data);
    }
    #endregion
    //
    //	#region Lap_Eksternal Getdata
    //	public function carabayar_getdata() {
    //		$this->mdt = new Mrekammedis();
    //		$tbl = "t_diagnosadanterapi a";
    //		$column_order = [null,'b.JAMREG','c.NAMA','c.NOMR','c.TGLLAHIR','b.UMUR','c.ALAMAT','d.NAMA','c.JENISKELAMIN'];
    //		$column_search = ['b.JAMREG','c.NAMA','c.NOMR','c.TGLLAHIR','b.UMUR','c.ALAMAT','d.NAMA','c.JENISKELAMIN'];
    //		$order = ['b.JAMREG' => 'DESC'];
    //		$addwhere = "b.STATUS_KELUAR != '11' AND b.KDPOLY != '14'";
    //		// if ($this->request->getPost()) {
    //			$lists = $this->mdt->get_dt_kunjungan($tbl, $column_search, $column_order, $order, $addwhere);
    //			$data = [];
    //			$no = $this->request->getPost("start");
    //
    //			foreach ($lists as $arow) {
    //				$no++;
    //				$row = [];
    //				if (@$arow->id_diagnosis!='') {
    //					$id_diagnosis = "'".str_replace("#","','",@$arow->id_diagnosis)."'";
    //
    //					$sql_askep	= $this->db->query("select GROUP_CONCAT(NAMA_DIAGNOSIS SEPARATOR ', ') as nama_diagnosis from askep_diagnosis where KODE IN (".$id_diagnosis.")");
    //					$raskep = 	$sql_askep->getResultArray();
    //					$askep_diagnosis = @$raskep[0]['nama_diagnosis'];
    //				} else {
    //					$askep_diagnosis = '';
    //				}
    //
    //				$diagnosa_medis = '';
    //				if ($arow->DIAGNOSA_MEDIS2!='') {
    //					$diagnosa_medis = $arow->DIAGNOSA_MEDIS.',<br>'.$arow->DIAGNOSA_MEDIS2;
    //				} else {
    //					$diagnosa_medis = $arow->DIAGNOSA_MEDIS;
    //				}
    //				$umur = '';
    //				if (!empty($arow->TGLLAHIR)) {
    //					$lahir = new \DateTime($arow->TGLLAHIR);
    //					$sekarang = new \DateTime();
    //					$umur = $lahir->diff($sekarang)->y . ' th';
    //				}
    //				$kasusbaru = ($arow->PASIENBARU==1)?'Baru':'Lama';
    //				$baru = ($arow->PASIENBARU==1)?'Baru':'Lama';
    //				$row[0] = $no;
    //				$row[1] = dateformatindo($arow->JAMREG,92);
    //				$row[2] = $arow->NOMR;
    //				$row[3] = html_decode($arow->namapx);
    //				$row[4] = $arow->JENISKELAMIN;
    //				$row[5] = $umur;
    //				$row[6] =  $arow->carabayar;
    //				$row[7] =  $arow->nama_klinik;
    //				$row[8] =  $baru;
    //				$row[9] =  $kasusbaru;
    //				$row[10] =  $arow->NAMADOKTER;
    //				$row[11] =  $arow->statuskeluar;
    //				$data[] = $row;
    //			}
    //			$output = [
    //				"draw" => $this->request->getPost('draw'),
    //				"recordsTotal" => $this->mdt->count_all_kunjungan($tbl, $addwhere),
    //				"recordsFiltered" => $this->mdt->count_filtered_kunjungan($tbl, $column_search, $column_order, $order, $addwhere),
    //				"data" => $data
    //			];
    //			echo json_encode($output);
    //		// }
    //	}
    #endregion
    public function laporaneksternal()
    {
        $menuid = 358;
        if (session()->get("logged_in") == false && !session()->get("idp")) {
            return redirect()->to("/login");
        }

        if (
            !$this->mapp->have_menu_access(session()->get("levelid"), $menuid)
        ) {
            return redirect()->to(base_url("warning/alert/2"));
        }

        $data["content_title"] = "Laporan Eksternal";
        $data["menunav"] = $this->lapp->menu_navigation(208);
        $data["breadcrumb"] = $this->lapp->breadcrumb($menuid);
        $data["main_content"] = "";
        $data["add_js"] = "";

        return view($this->vfolder . "lapeksternal_view", $data);
    }

    #region KODING 04-05-2026

    public function koding_rajal()
    {
        $menuid = 692;
        if (session()->get("logged_in") == false && !session()->get("idp")) {
            return redirect()->to("/login");
        }

        if (
            !$this->mapp->have_menu_access(session()->get("levelid"), $menuid)
        ) {
            return redirect()->to(base_url("warning/alert/2"));
        }

        $data["content_title"] = "Koding Rekam Medis Rawat Jalan";
        $data["menunav"] = $this->lapp->menu_navigation(208);
        $data["breadcrumb"] = $this->lapp->breadcrumb($menuid);
        $data["main_content"] = "";
        $data["add_js"] = "";
        $data["rawat"] = 2;
        $data["periode"] = 1;

        return view($this->vfolder . "koding_view", $data);
    }

    public function koding_ranap()
    {
        $menuid = 693;
        if (session()->get("logged_in") == false && !session()->get("idp")) {
            return redirect()->to("/login");
        }

        if (
            !$this->mapp->have_menu_access(session()->get("levelid"), $menuid)
        ) {
            return redirect()->to(base_url("warning/alert/2"));
        }

        $data["content_title"] = "Koding Rekam Medis Rawat Inap";
        $data["menunav"] = $this->lapp->menu_navigation(208);
        $data["breadcrumb"] = $this->lapp->breadcrumb($menuid);
        $data["main_content"] = "";
        $data["add_js"] = "";
        $data["rawat"] = 1;
        $data["periode"] = 0;

        return view($this->vfolder . "koding_view", $data);
    }

    public function getKoding()
    {
        $idxdaftar = $this->request->getPost("idx");
        $rawat = $this->request->getPost("rawat");

        if ($rawat == 1) {
            // RANAP
            $sqlDiag =
                "res.ICD_CODE1 AS ICD_10DOK1, res.ICD_91 AS ICD_9DOK1, res.DIAGNOSA_MEDIS AS DIAGNOSA_MEDIS1, res.NAMA_ICD9 AS NAMA_ICD91, ";
            for ($i = 2; $i <= 10; $i++) {
                $sqlDiag .=
                    "res.ICD_CODE" .
                    $i .
                    " AS ICD_10DOK" .
                    $i .
                    ", res.ICD_9" .
                    $i .
                    " AS ICD_9DOK" .
                    $i .
                    ", res.DIAGNOSA_MEDIS" .
                    $i .
                    ", res.NAMA_ICD9" .
                    $i .
                    ", ";
            }
            $q = $this->db->query(
                "SELECT ad.IDXDAFTAR, ad.ID_ADMISSION, ad.NORAWAT, ad.IDXPASIEN,
				pd.UMUR, pd.KDRUJUK, cb.ID AS id_carabayar, cb.NAMA AS nama_carabayar,
				pa.NOMR, pa.NAMA, pa.TGLLAHIR, pa.JENISKELAMIN,
				dok.ID AS id_dokter, dok.fullname AS nama_dokter,
				ru.NAMA AS nama_lokasi, ad.IDRUANG AS id_lokasi, '' AS JENISPOLY, " .
                    $sqlDiag .
                    " dd.KASUS_BL, sk.NAMASTATUS AS status_keluar,
				ad.TGL_MASUKRS_AWAL AS tgl_masuk, ad.TGL_KELUARRS AS tgl_keluar, pd.KELAS_RAWAT, kl.KELAS,
				ko.ID, ko.DIAGNOSIS, ko.PROSEDUR
				FROM t_admission ad
				LEFT JOIN t_resumemedis_ranap res ON ad.IDXDAFTAR = res.IDXDAFTAR
				LEFT JOIN t_pendaftaran pd ON ad.IDXDAFTAR = pd.IDXDAFTAR
				LEFT JOIN m_pasien pa ON ad.IDXPASIEN = pa.ID
				LEFT JOIN m_status_keluarranap sk ON ad.ALASAN_KELUAR = sk.ID
				LEFT JOIN v_alldokter dok ON ad.DOKTERPJ = dok.ID
				LEFT JOIN m_carabayar cb ON ad.KDCARABAYAR = cb.ID
				LEFT JOIN m_ruang ru ON ad.IDRUANG = ru.ID
				LEFT JOIN m_kelas kl ON ad.KELAS_RAWAT = kl.ID
				LEFT JOIN t_koding ko ON ad.IDXDAFTAR = ko.IDXDAFTAR AND ko.JENIS_RAWAT = 1
				LEFT JOIN t_diagnosaterapi_ranap dt ON ad.IDXDAFTAR = dt.IDXDAFTAR
				LEFT JOIN t_detail_diagnosaterapi_ranap dd ON dt.IDXTERAPI = dd.IDXTERAPI
				WHERE ad.STATUSID!=0 AND ad.IDXDAFTAR = ?",
                [$idxdaftar],
            );
            // LEFT JOIN v_alldokter dok ON res.KDDOKTER_PJ = dok.ID
        } else {
            $sqlDiag =
                "dt.ICD_10DOK AS ICD_10DOK1, dt.ICD_9DOK AS ICD_9DOK1, dt.DIAGNOSA_MEDIS AS DIAGNOSA_MEDIS1, dt.NAMA_ICD9 AS NAMA_ICD91, ";
            for ($i = 2; $i <= 10; $i++) {
                $sqlDiag .=
                    "dt.ICD_10DOK" .
                    $i .
                    ", dt.ICD_9DOK" .
                    $i .
                    " AS ICD_9DOK" .
                    $i .
                    ", dt.DIAGNOSA_MEDIS" .
                    $i .
                    ", dt.NAMA_ICD9" .
                    $i .
                    ", ";
            }
            $q = $this->db->query(
                "SELECT a.IDXDAFTAR, '' AS ID_ADMISSION, a.NORAWAT, a.IDXPASIEN,
				a.UMUR, a.KDRUJUK, cb.ID AS id_carabayar, cb.NAMA AS nama_carabayar,
				pa.NOMR, pa.NAMA, pa.TGLLAHIR, pa.JENISKELAMIN,
				dok.ID AS id_dokter, dok.fullname AS nama_dokter,
				po.NAMA AS nama_lokasi, po.ID AS id_lokasi, po.JENISPOLY,
				dt.TINDAK_LANJUT, " .
                    $sqlDiag .
                    " dd.KASUS_BL, sk.keterangan AS status_keluar,
				a.JAMREG AS tgl_masuk, dt.JAM_SELESAI AS tgl_keluar, a.KELAS_RAWAT, kl.KELAS,
				ko.ID, ko.DIAGNOSIS, ko.PROSEDUR
			FROM t_pendaftaran a
			LEFT JOIN t_diagnosadanterapi dt ON dt.IDXDAFTAR = a.IDXDAFTAR
			LEFT JOIN t_detail_diagnosadanterapi dd ON dt.IDXTERAPI = dd.IDXTERAPI
			LEFT JOIN m_statuskeluar sk ON dt.TINDAK_LANJUT = sk.`status`
			LEFT JOIN m_pasien pa ON pa.ID = a.IDXPASIEN
			LEFT JOIN v_alldokter dok ON dok.ID = dt.DPJP
			LEFT JOIN m_poly po ON po.ID = dt.KDPOLY
      		LEFT JOIN m_carabayar cb ON a.IDCARABAYAR = cb.ID
			LEFT JOIN m_kelas kl ON a.KELAS_RAWAT = kl.ID
			LEFT JOIN t_koding ko ON a.IDXDAFTAR = ko.IDXDAFTAR AND ko.JENIS_RAWAT = 2
			WHERE a.IDXDAFTAR = ?",
                [$idxdaftar],
            );
        }
        $row = $q->getRow();

        $arrUmur = $this->umur($row->TGLLAHIR, $row->tgl_masuk);

        $tmp_icd10 = $tmp_icd9 = $tmp_diag = $tmp_pros = "";
        for ($i = 1; $i <= 10; $i++) {
            $tmp_icd10 .=
                $row->{"ICD_10DOK" . $i} != ""
                    ? $row->{"ICD_10DOK" . $i} . "#"
                    : "";
            $tmp_icd9 .=
                $row->{"ICD_9DOK" . $i} != ""
                    ? $row->{"ICD_9DOK" . $i} . "#"
                    : "";
            $tmp_diag .=
                $row->{"DIAGNOSA_MEDIS" . $i} != ""
                    ? $row->{"DIAGNOSA_MEDIS" . $i} . " ; "
                    : "";
            $tmp_pros .=
                $row->{"NAMA_ICD9" . $i} != ""
                    ? $row->{"NAMA_ICD9" . $i} . " ; "
                    : "";
        }

        $data = [
            "id" => $row->ID,
            "idxdaftar" => $row->IDXDAFTAR,
            "id_admission" => $row->ID_ADMISSION,
            "idxpasien" => $row->IDXPASIEN,
            "norawat" => $row->NORAWAT,

            //'pelayanan' => $pelayanan,
            "jenis_rawat" => $rawat,
            "nama_rawat" => $rawat == 2 ? "Rawat Jalan" : "Rawat Inap",
            "nomr" => $row->NOMR,
            "nama_pasien" => $row->NAMA,
            "tgl_lahir" => date("d-m-Y", strtotime($row->TGLLAHIR)),
            "jenis_kelamin" =>
                $row->JENISKELAMIN == "P" ? "Perempuan" : "Laki-laki",
            "umur" => $arrUmur[0],
            "umur_satuan" => $arrUmur[1],
            // 'kelas_rawat' => $row->KELAS,
            "tanggal" => $row->tgl_masuk,
            "tgl_masuk" => date("d-m-Y . H:i:s", strtotime($row->tgl_masuk)),

            "id_carabayar" => $row->id_carabayar,
            // 'carabayar' => $row->nama_carabayar,
            "carabayar_kelas" => $row->nama_carabayar . "  - " . $row->KELAS,
            "lokasi" => $row->nama_lokasi,
            "id_lokasi" => $row->id_lokasi,
            "nama_dokter" => $row->nama_dokter,
            "kasus_baru" => $row->KASUS_BL,
            "cara_masuk" => get_jenis_rujukan($row->KDRUJUK),
            "cara_pulang" => $row->status_keluar,

            "diagnosis" => $row->DIAGNOSIS,
            "diagnosis_data" => $this->getINACBG($row->DIAGNOSIS, "ICD10"),
            "prosedur" => $row->PROSEDUR,
            "prosedur_data" => $this->getINACBG($row->PROSEDUR, "ICD9"),
            "icd10_text" => rtrim($tmp_icd10, "#"),
            "icd9_text" => rtrim($tmp_icd9, "#"),
            "diagnosis_text" => rtrim($tmp_diag, " ; "),
            "prosedur_text" => rtrim($tmp_pros, " ; "),
        ];

        $tgl_keluar = $row->tgl_keluar;
        $tgl_keluar =
            empty($tgl_keluar) || $tgl_keluar == "0000-00-00 00:00:00"
                ? date("Y-m-d H:i:s")
                : $tgl_keluar;
        $data["tgl_keluar"] = date("d-m-Y . H:i:s", strtotime($tgl_keluar));
        if ($rawat == 1) {
            $los =
                (strtotime(date("Y-m-d", strtotime($data["tgl_keluar"]))) -
                    strtotime(date("Y-m-d", strtotime($row->tgl_masuk)))) /
                    (60 * 60 * 24) +
                1; // eKlaim H+1
            $data["tgl_keluar"] .= " &emsp; LOS : " . $los . " hari";
        }
        echo json_encode($data);

        // $menuid = 208;
        // if (session()->get('logged_in') == FALSE && !session()->get('idp')) {
        // 	return redirect()->to('/login');
        // }

        // if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid)) {
        // 	return redirect()->to(base_url('warning/alert/2'));
        // }
        // $data['content_title'] = 'Koding Rekam Medis';
        // $data['menunav'] =  $this->lapp->menu_navigation(208);
        // $data['breadcrumb'] = $this->lapp->breadcrumb($menuid);
        // $data['main_content'] = '';
        // $data['add_js'] = '';

        // return view($this->vfolder . 'koding_form_view', $data);
    }

    public function saveKoding()
    {
        $data = [
            "IDXDAFTAR" => $this->request->getPost("idxdaftar"),
            "IDXPASIEN" => $this->request->getPost("idxpasien"),
            "NORAWAT" => $this->request->getPost("norawat"),
            "NOMR" => $this->request->getPost("nomr"),
            "JENIS_RAWAT" => $this->request->getPost("jenis_rawat"),
            "TANGGAL" => date(
                "Y-m-d H:i",
                strtotime($this->request->getPost("tanggal")),
            ),
            "KDPOLY" => $this->request->getPost("id_lokasi"),
            "IDCARABAYAR" => $this->request->getPost("id_carabayar"),
            "DIAGNOSIS" => $this->request->getPost("diagnosis"),
            "PROSEDUR" => $this->request->getPost("prosedur"),
            "STATUSID" => 1,
        ];

        $table = $this->db->table("t_koding");
        if ($this->request->getPost("id") != "") {
            $data["MOD_BY"] = session()->get("idp");
            $table->where("ID", $this->request->getPost("id"));
            $bSave = $table->update($data);
            $tSave = "Update Data ";
        } else {
            $data["CREATED_BY"] = session()->get("idp");
            $bSave = $table->insert($data);
            $tSave = "Simpan Data ";
        }
        $msg = $tSave . ($bSave ? "Berhasil !" : "Gagal !");
        // echo $this->message($msg, $bSave);
        echo json_encode(["message" => $msg, "status" => $bSave]);
    }

    public function message($message, $status)
    {
        $session = session();
        $session->setFlashdata("toast_message", $message);
        $session->setFlashdata("toast_status", $status);
        return json_encode(["message" => $message, "status" => $status]);
    }

    function umur($lahir, $daftar)
    {
        $dtLahir = new DateTime($lahir);
        $dtDaftar = new DateTime($daftar);
        $selisih = $dtDaftar->diff($dtLahir);
        if ($selisih->y > 0) {
            return [$selisih->y, "tahun"];
        } elseif ($selisih->m > 0) {
            return [$selisih->m, "bulan"];
        } elseif ($selisih->d >= 0) {
            return [$selisih->d, "hari"];
        } else {
            return ["", ""];
        }
    }

    public function autocomplete_diagnosis()
    {
        $term = $this->request->getVar("query");
        $result = $this->mklaim->getINACBG($term, "ICD10", false);
        $data = [];
        foreach ($result as $item) {
            $data[] = [
                "label" => $item->CODE . " - " . $item->DESCRIPTION,
                "value" => $item->CODE,
                "desc" => $item->DESCRIPTION,
                "VALIDCODE" => $item->VALIDCODE,
            ];
        }
        return $this->response->setJSON($data);
    }

    public function autocomplete_prosedur()
    {
        $term = $this->request->getVar("query");
        $result = $this->mklaim->getINACBG($term, "ICD9", false);
        $data = [];
        foreach ($result as $item) {
            $data[] = [
                "label" => $item->CODE . " - " . $item->DESCRIPTION,
                "value" => $item->CODE,
                "desc" => $item->DESCRIPTION,
                "VALIDCODE" => $item->VALIDCODE,
            ];
        }
        return $this->response->setJSON($data);
    }

    function getINACBG($kode, $system)
    {
        $exp = explode("#", $kode);
        $result = [];
        if (!empty(array_filter($exp))) {
            foreach ($exp as $val) {
                $row = $this->mklaim->getINACBG($val, $system);
                if ($row) {
                    $result[] = [
                        "label" => $row->CODE . " - " . $row->DESCRIPTION,
                        "value" => $row->CODE,
                        "desc" => $row->DESCRIPTION,
                        "VALIDCODE" => $row->VALIDCODE,
                        "message" => "",
                    ];
                }
            }
        }
        return $result;
    }

    public function linkAsesmen()
    {
        $idxdaftar = $this->request->getGet("idx");
        $idxpasien = $this->request->getGet("idp");
        $baru = $this->request->getGet("baru");
        $idklinik = $this->request->getGet("idklinik");
        $print = $this->request->getGet("print");

        $q = $this->db->query(
            "SELECT * FROM m_link_asesmen WHERE IDKAMAR=" . $idklinik,
        );

        if (count($q->getResult()) > 0) {
            $row = $q->getRow();
            if ($print == 1) {
                if ($idklinik == 14) {
                    // IGD
                    $link =
                        $baru == 1
                            ? $row->PRINT_AS_PERAWAT_BARU
                            : $row->PRINT_AS_PERAWAT_LAMA;
                } else {
                    $link =
                        $baru == 1
                            ? $row->PRINT_AS_MEDIS_BARU
                            : $row->PRINT_AS_MEDIS_LAMA;
                }
                $link .= "?idx=" . $idxdaftar . "&idp=" . $idxpasien;
            } else {
                $link =
                    $row->LINK_AS_DOKTER .
                    "?idx=" .
                    $idxdaftar .
                    "&idp=" .
                    $idxpasien .
                    "&baru=" .
                    $baru;
            }
        } else {
            $link =
                "rawatjalan/asmedis_rajal?idx=" .
                $idxdaftar .
                "&idp=" .
                $idxpasien .
                "&baru=" .
                $baru;
        }

        echo base_url($link);
    }

    #endregion

    #region KODING LIST

    public function koding_data()
    {
        $rawat = $this->request->getPost("rawat");
        if ($rawat == 2) {
            $tbl = "t_pendaftaran a";
            $column_order = [
                "",
                "",
                "a.JAMREG",
                "a.NOMR",
                "pa.NAMA",
                "umur",
                "dd.KASUS_BL",
                "po.NAMA",
                "cb.NAMA",
                "sk.keterangan",
                "ko.DIAGNOSIS",
                "ko.DIAGNOSIS",
                "ko.DIAGNOSIS",
                "ko.DIAGNOSIS",
                "ko.DIAGNOSIS",
                "ko.PROSEDUR",
                "ko.PROSEDUR",
                "ko.PROSEDUR",
                "ko.PROSEDUR",
                "ko.PROSEDUR",
                "em.FIRSTNAME",
                "ko.CREATED_DATE",
            ];
            $column_search = [
                "a.JAMREG",
                "a.NOMR",
                "pa.NAMA",
                "umur",
                "dd.KASUS_BL",
                "po.NAMA",
                "cb.NAMA",
                "sk.keterangan",
                "ko.DIAGNOSIS",
                "ko.PROSEDUR",
                "em.FIRSTNAME",
                "ko.CREATED_DATE",
            ];
            $order = ["a.JAMREG" => "ASC"];
            $addwhere = ["a.BATAL" => 0, "STATUS_KELUAR!=" => 2];
        } else {
            $tbl = "t_admission a";
            $column_order = [
                "",
                "",
                "a.TGL_KELUARRS",
                "pd.NOMR",
                "pa.NAMA",
                "umur",
                "",
                "po.NAMA",
                "cb.NAMA",
                "sk.keterangan",
                "ko.DIAGNOSIS",
                "ko.DIAGNOSIS",
                "ko.DIAGNOSIS",
                "ko.DIAGNOSIS",
                "ko.DIAGNOSIS",
                "ko.PROSEDUR",
                "ko.PROSEDUR",
                "ko.PROSEDUR",
                "ko.PROSEDUR",
                "ko.PROSEDUR",
                "em.FIRSTNAME",
                "ko.CREATED_DATE",
            ];
            $column_search = [
                "a.TGL_KELUARRS",
                "pd.NOMR",
                "pa.NAMA",
                "umur",
                "po.NAMA",
                "cb.NAMA",
                "sk.keterangan",
                "ko.DIAGNOSIS",
                "ko.PROSEDUR",
                "em.FIRSTNAME",
                "ko.CREATED_DATE",
            ];
            $order = ["a.TGL_KELUARRS" => "ASC"];
            $addwhere = ["a.STATUSID !=" => 0];
        }

        if ($this->request->getPost()) {
            $lists = $this->get_dt_koding(
                $tbl,
                $column_search,
                $column_order,
                $order,
                $addwhere,
            );
            // echo json_encode($lists);
            // return false;
            $data = [];
            $no = $this->request->getPost("start");
            foreach ($lists as $arow) {
                // $url = base_url('rekammedis/koding?rawat=' . $rawat . '&idx=' . $arow->IDXDAFTAR);
                $aDiag = explode("#", $arow->DIAGNOSIS);
                $aProc = explode("#", $arow->PROSEDUR);
                if (!empty($arow->DIAGNOSIS)) {
                    $btnWarna = "success";
                    $btnText = "Koding";
                } else {
                    $btnWarna = "primary";
                    $btnText = "Proses";
                }
                $no++;
                $row = [];
                $row[0] = $no;
                $row[1] =
                    '<button id="btn-proses-' .
                    $arow->IDXDAFTAR .
                    '" class="btn btn-proses btn-' .
                    $btnWarna .
                    ' btn-sm" data-idx="' .
                    $arow->IDXDAFTAR .
                    '" data-rawat="' .
                    $rawat .
                    '">' .
                    $btnText .
                    "</button>";
                $row[2] = dateformatindo($arow->TANGGAL, 92);
                $row[3] = $arow->NOMR;
                $row[4] =
                    "<b>" .
                    $arow->NAMA .
                    '</b><br><span class="badge bg-' .
                    ($arow->JENISKELAMIN == "P" ? "success" : "primary") .
                    '">' .
                    $arow->JENISKELAMIN .
                    "</span>&nbsp; " .
                    date("d-m-Y", strtotime($arow->TGLLAHIR));
                $row[5] = $arow->umur;
                $row[6] =
                    $rawat == 2 ? ($arow->baru == 1 ? "Baru" : "Lama") : "";
                $row[7] =
                    "<b>" .
                    ($arow->lokasi ?? "") .
                    "</b>" .
                    ($arow->nama_dokter
                        ? "<br>" . substr($arow->nama_dokter, 0, 20)
                        : "");
                $row[8] = $arow->carabayar;
                $row[9] = $arow->keterangan;
                $row[10] = @$aDiag[0];
                $row[11] = @$aDiag[1];
                $row[12] = @$aDiag[2];
                $row[13] = @$aDiag[3];
                $row[14] =
                    @$aDiag[4] .
                    (isset($aDiag[5])
                        ? "#" .
                            @$aDiag[5] .
                            "#" .
                            @$aDiag[6] .
                            "#" .
                            @$aDiag[7] .
                            "#" .
                            @$aDiag[8] .
                            "#" .
                            @$aDiag[9]
                        : "");
                $row[15] = @$aProc[0];
                $row[16] = @$aProc[1];
                $row[17] = @$aProc[2];
                $row[18] = @$aProc[3];
                $row[19] =
                    @$aProc[4] .
                    (isset($aProc[5])
                        ? "#" .
                            @$aProc[5] .
                            "#" .
                            @$aProc[6] .
                            "#" .
                            @$aProc[7] .
                            "#" .
                            @$aProc[8] .
                            "#" .
                            @$aProc[9]
                        : "");
                $row[20] = $arow->FIRSTNAME;
                $row[21] = !empty($arow->CREATED_DATE)
                    ? dateformatindo($arow->CREATED_DATE, 92)
                    : "";
                $data[] = $row;
            }

            $output = [
                "draw" => $this->request->getPost("draw"),
                "recordsTotal" => $this->count_all_koding($tbl, $addwhere),
                "recordsFiltered" => $this->count_filtered_koding(
                    $tbl,
                    $column_search,
                    $column_order,
                    $order,
                    $addwhere,
                ),
                "data" => $data,
            ];
            echo json_encode($output);
        }
    }

    function _dt_query_koding($tbl, $column_search, $column_order, $order)
    {
        $fpost = $this->request->getPost();

        $this->dt = $this->db->table($tbl);

        if ($this->request->getPost("rawat") == 2) {
            // Rawat Jalan
            $this->dt
                ->select(
                    'a.IDXDAFTAR, a.NOMR, a.TGLREG, a.JAMREG AS TANGGAL, pa.NAMA, pa.TGLLAHIR, YEAR(a.TGLREG)-YEAR(TGLLAHIR) AS umur, pa.JENISKELAMIN, cb.NAMA as carabayar, cb.ASURANSI,
			po.NAMA as lokasi, dok.fullname AS nama_dokter, sk.keterangan, ko.DIAGNOSIS, ko.PROSEDUR, em.FIRSTNAME, ko.CREATED_DATE, dd.KASUS_BL AS baru',
                )
                ->join("m_pasien pa", "a.IDXPASIEN=pa.ID", "LEFT")
                ->join("m_carabayar cb", "a.IDCARABAYAR=cb.ID", "LEFT")
                ->join("m_poly po", "a.KDPOLY=po.ID", "LEFT")
                ->join(
                    "t_diagnosadanterapi dt",
                    "a.IDXDAFTAR = dt.IDXDAFTAR",
                    "left",
                )
                ->join(
                    "t_detail_diagnosadanterapi dd",
                    "dt.IDXTERAPI = dd.IDXTERAPI",
                    "left",
                )
                ->join("m_statuskeluar sk", "a.STATUS_KELUAR=sk.status", "LEFT")
                ->join("v_alldokter dok", "a.DPJP=dok.ID", "LEFT")
                ->join(
                    "t_koding ko",
                    "a.IDXDAFTAR=ko.IDXDAFTAR AND ko.JENIS_RAWAT=2",
                    "LEFT",
                )
                ->join("employees em", "ko.CREATED_BY=em.ID", "LEFT");
            if (
                $this->request->getPost("norm") &&
                trim($this->request->getPost("norm")) != ""
            ) {
                $this->dt->where(
                    'a.NOMR LIKE "%' .
                        trim($this->request->getPost("norm")) .
                        '%"',
                );
            }
            if (
                $this->request->getPost("tgl1") != "" &&
                $this->request->getPost("tgl2") != ""
            ) {
                $this->dt->where(
                    "a.TGLREG BETWEEN '" .
                        date_saveto_db($this->request->getPost("tgl1"), 1) .
                        "' AND '" .
                        date_saveto_db($this->request->getPost("tgl2"), 1) .
                        "'",
                );
            }
            if (
                $this->request->getPost("penjamin") &&
                $this->request->getPost("penjamin") != ""
            ) {
                $this->dt->where(
                    "a.IDCARABAYAR",
                    $this->request->getPost("penjamin"),
                );
            }
            if (
                $this->request->getPost("klinik") &&
                $this->request->getPost("klinik") != ""
            ) {
                $this->dt->where("a.KDPOLY", $this->request->getPost("klinik"));
            }
        } else {
            // Rawat Inap
            $this->dt
                ->select(
                    'a.IDXDAFTAR, pd.NOMR, a.TGL_KELUARRS AS TANGGAL, pa.NAMA, pa.TGLLAHIR, YEAR(pd.TGLREG)-YEAR(TGLLAHIR) AS umur, pa.JENISKELAMIN, cb.NAMA as carabayar, cb.ASURANSI,
			ru.NAMA as lokasi, dok.fullname AS nama_dokter, sk.NAMASTATUS AS keterangan, ko.DIAGNOSIS, ko.PROSEDUR, em.FIRSTNAME, ko.CREATED_DATE, pd.PASIENBARU AS baru',
                )
                ->join("t_pendaftaran pd", "a.IDXDAFTAR=pd.IDXDAFTAR", "LEFT")
                ->join("m_pasien pa", "a.IDXPASIEN=pa.ID", "LEFT")
                ->join("m_carabayar cb", "a.KDCARABAYAR=cb.ID", "LEFT")
                ->join("m_ruang ru", "a.IDRUANG=ru.ID", "LEFT")
                // ->join('t_diagnosaterapi_ranap dt', 'a.IDXDAFTAR = dt.IDXDAFTAR', 'left')
                // ->join('t_detail_diagnosaterapi_ranap dd', 'dt.IDXTERAPI = dd.IDXTERAPI', 'left')
                ->join(
                    "m_status_keluarranap sk",
                    "a.ALASAN_KELUAR=sk.ID",
                    "LEFT",
                )
                ->join("v_alldokter dok", "a.DOKTERPJ=dok.ID", "LEFT")
                ->join(
                    "t_koding ko",
                    "a.IDXDAFTAR=ko.IDXDAFTAR AND ko.JENIS_RAWAT=1",
                    "LEFT",
                )
                ->join("employees em", "ko.CREATED_BY=em.ID", "LEFT");
            if (
                $this->request->getPost("norm") &&
                trim($this->request->getPost("norm")) != ""
            ) {
                $this->dt->where(
                    'pd.NOMR LIKE "%' .
                        trim($this->request->getPost("norm")) .
                        '%"',
                );
            }
            if (
                $this->request->getPost("periode") &&
                $this->request->getPost("periode") == 1
            ) {
                if (
                    $this->request->getPost("tgl1") != "" &&
                    $this->request->getPost("tgl2") != ""
                ) {
                    $this->dt->where(
                        "a.TGL_KELUARRS BETWEEN '" .
                            date_saveto_db($this->request->getPost("tgl1"), 1) .
                            " 00:00:00' AND '" .
                            date_saveto_db($this->request->getPost("tgl2"), 1) .
                            " 23:59:59'",
                    );
                }
            } else {
                $this->dt->where("a.STATUSID=1");
            }
            if (
                $this->request->getPost("penjamin") &&
                $this->request->getPost("penjamin") != ""
            ) {
                $this->dt->where(
                    "a.KDCARABAYAR",
                    $this->request->getPost("penjamin"),
                );
            }
            if (
                $this->request->getPost("kamar") &&
                $this->request->getPost("kamar") != ""
            ) {
                $this->dt->where("a.IDRUANG", $this->request->getPost("kamar"));
            }
        }

        if (
            $this->request->getPost("nama") &&
            $this->request->getPost("nama") != ""
        ) {
            $this->dt->where(
                'pa.NAMA LIKE "%' .
                    trim($this->request->getPost("nama")) .
                    '%"',
            );
        }

        $i = 0;
        foreach ($column_search as $item) {
            if (!empty($fpost["search"]["value"])) {
                if ($i === 0) {
                    $this->dt->groupStart();
                    $this->dt->like($item, $fpost["search"]["value"]);
                } else {
                    $this->dt->orLike($item, $fpost["search"]["value"]);
                }
                if (count($column_search) - 1 == $i) {
                    $this->dt->groupEnd();
                }
            }
            $i++;
        }
        if ($this->request->getPost("order")) {
            $this->dt->orderBy(
                $column_order[$this->request->getPost("order")["0"]["column"]],
                $this->request->getPost("order")["0"]["dir"],
            );
        } elseif (isset($order)) {
            $this->dt->orderBy(key($order), $order[key($order)]);
        }
    }

    function get_dt_koding(
        $tbl,
        $column_search,
        $column_order,
        $order,
        $addwhere = "",
    ) {
        $this->_dt_query_koding($tbl, $column_search, $column_order, $order);
        if ($this->request->getPost("length") != -1) {
            $this->dt->limit(
                $this->request->getPost("length"),
                $this->request->getPost("start"),
            );
        }
        if ($addwhere != "") {
            $this->dt->where($addwhere);
        }
        $query = $this->dt->get();
        return $query->getResult();
    }

    function count_filtered_koding(
        $tbl,
        $column_search,
        $column_order,
        $order,
        $addwhere,
    ) {
        $this->_dt_query_koding($tbl, $column_search, $column_order, $order);
        if ($addwhere != "") {
            $this->dt->where($addwhere);
        }
        return $this->dt->countAllResults();
    }

    function count_all_koding($tbl, $addwhere)
    {
        $this->dt = $this->db->table($tbl)->select("a.IDXDAFTAR");
        if ($addwhere != "") {
            $this->dt->where($addwhere);
        }
        return $this->dt->countAllResults();
    }

    #endregion

    public function diagnosa_medis()
    {
        $menuid = 730;
        if (session()->get("logged_in") == false && !session()->get("idp")) {
            return redirect()->to("/login");
        }

        if (
            !$this->mapp->have_menu_access(session()->get("levelid"), $menuid)
        ) {
            return redirect()->to(base_url("warning/alert/2"));
        }

        $data["content_title"] = "Diagnosa Medis";
        $data["menunav"] = $this->lapp->menu_navigation(208);
        $data["breadcrumb"] = $this->lapp->breadcrumb($menuid);
        $data["main_content"] = "";
        $data["add_js"] = "";
        return view($this->vfolder . "diagnosa_medis_view", $data);
    }

    public function get_diagnosa_medis()
    {
        $output = "";
        if (
            $this->request->getPost("seljenis") &&
            $this->request->getPost("txttgl1") &&
            $this->request->getPost("txttgl2")
        ) {
            $tgl1 = date(
                "Y-m-d",
                strtotime($this->request->getPost("txttgl1")),
            );
            $tgl2 = date(
                "Y-m-d",
                strtotime($this->request->getPost("txttgl2")),
            );
            $jenis = $this->request->getPost("seljenis");
            if ($jenis == "3") {
                $q = $this->db->query(
                    "SELECT
    CONCAT(d.ICD_10DOK, ' - ', m.JENIS_PENYAKIT) AS ICD10,
    COUNT(*) AS JUMLAH,
		DIAGNOSA_MEDIS
FROM t_diagnosadanterapi d
JOIN icd10 m ON m.KODE = d.ICD_10DOK
WHERE d.STATUSID=1 and d.ICD_10DOK IS NOT NULL
AND d.TANGGAL BETWEEN '" .
                        $tgl1 .
                        "' AND '" .
                        $tgl2 .
                        "'
GROUP BY d.ICD_10DOK, m.JENIS_PENYAKIT
ORDER BY JUMLAH DESC LIMIT 20",
                );

                $q1 = $this->db->query(
                    "SELECT
    CONCAT(d.ICD_9DOK, ' - ', m.DESKRIPSI_PANJANG) AS ICD9,
    COUNT(*) AS JUMLAH,
		NAMA_ICD9
FROM t_diagnosadanterapi d
JOIN icd9 m ON m.KODE = d.ICD_9DOK
WHERE d.STATUSID=1 and d.ICD_9DOK IS NOT NULL
AND d.TANGGAL BETWEEN '" .
                        $tgl1 .
                        "' AND '" .
                        $tgl2 .
                        "'
GROUP BY d.ICD_9DOK, m.DESKRIPSI_PANJANG
ORDER BY JUMLAH DESC LIMIT 20",
                );
            } else {
                $q = $this->db->query(
                    "SELECT
    CONCAT(d.ICD_CODE1, ' - ', m.JENIS_PENYAKIT) AS ICD10,
    COUNT(*) AS JUMLAH,
		DIAGNOSA_MEDIS
FROM t_resumemedis_ranap d
JOIN icd10 m ON m.KODE = d.ICD_CODE1
WHERE d.STATUSID=1 and d.ICD_CODE1 IS NOT NULL
AND d.TGL_KRS BETWEEN '" .
                        $tgl1 .
                        "' AND '" .
                        $tgl2 .
                        "'
GROUP BY d.ICD_CODE1, m.JENIS_PENYAKIT
ORDER BY JUMLAH DESC LIMIT 20",
                );

                $q1 = $this->db->query(
                    "SELECT
    CONCAT(d.ICD_91, ' - ', m.DESKRIPSI_PANJANG) AS ICD9,
    COUNT(*) AS JUMLAH,
		NAMA_ICD9
FROM t_resumemedis_ranap d
JOIN icd9 m ON m.KODE = d.ICD_91
WHERE d.STATUSID=1 and d.ICD_91 IS NOT NULL
AND d.TGL_KRS BETWEEN '" .
                        $tgl1 .
                        "' AND '" .
                        $tgl2 .
                        "'
GROUP BY d.ICD_91, m.DESKRIPSI_PANJANG
ORDER BY JUMLAH DESC LIMIT 20",
                );
            }
            $output .=
                ' <p class="pt-2 text-bold text-md"> Periode : ' .
                $this->request->getPost("txttgl1") .
                " s/d " .
                $this->request->getPost("txttgl2") .
                '</p>

       <div class="row match-height">
          <div class="col-6">
             <table class="table table-bordered table-striped" width="100%">
              <thead>
                <tr class="bg-lightblue">
                  <th width="40%">ICD 10</th>
                  <th width="40%">Narasi</th>
                  <th width="20%">Jmlah</th>

                </tr>
              </thead>
              <tbody>';
            foreach ($q->getResult() as $r) {
                $output .=
                    '<tr>
									<td width="40%">' .
                    $r->ICD10 .
                    '</td>
									<td width="40%">' .
                    $r->DIAGNOSA_MEDIS .
                    '</td>
									<td width="20%">' .
                    $r->JUMLAH .
                    '</td>

								</tr>';
            }

            $output .= '</tbody>
            </table>
          </div>
           <div class="col-6">
               <table class="table table-bordered table-striped" width="100%">
              <thead>
                <tr class="bg-lightblue">
                  <th width="40%">ICD 9</th>
                  <th width="40%">Narasi</th>
                  <th width="20%">Jumlah</th>

                </tr>
              </thead>
              <tbody>';
            foreach ($q1->getResult() as $r1) {
                $output .=
                    '<tr>
									<td width="40%">' .
                    $r1->ICD9 .
                    '</td>
									<td width="40%">' .
                    $r1->NAMA_ICD9 .
                    '</td>
									<td width="20%">' .
                    $r1->JUMLAH .
                    '</td>

								</tr>';
            }
            $output .= '</tbody>
            </table>
          </div>
       </div>
      <p>&nbsp;</p>';
        }
        echo $output;
    }

    // s: Laporan Ringkas Per Cara Bayar
    public function lap_per_carabayar()
    {
        $menuid = 741;
        if (session()->get("logged_in") == false && !session()->get("idp")) {
            return redirect()->to("/login");
        }

        if (
            !$this->mapp->have_menu_access(session()->get("levelid"), $menuid)
        ) {
            return redirect()->to(base_url("warning/alert/2"));
        }

        $data["content_title"] = "Laporan Ringkas Per Cara Bayar";
        $data["menunav"] = $this->lapp->menu_navigation(357);
        $data["breadcrumb"] = $this->lapp->breadcrumb($menuid);
        $data["main_content"] = "";
        $data["add_js"] = "";

        return view($this->vfolder . "laporan_ringkas_carabayar", $data);
    }

    public function rekap_poli_carabayar_data()
    {
        $this->mdt = new Mrekammedis();
        $txt1 = $this->request->getPost("tgl1") ?: date("d-m-Y");
        $txt2 = $this->request->getPost("tgl2") ?: $txt1;
        $klinik = $this->request->getPost("klinik") ?: null;
        $penjamin = $this->request->getPost("penjamin") ?: null;
        $sumber = strtolower($this->request->getPost("sumber") ?: "rajal");

        $tgl1_db = date_saveto_db($txt1, 1);
        $tgl2_db = date_saveto_db($txt2, 1);

        if ($sumber === "ranap") {
            $result = $this->mdt->getRekapPoliCaraBayarRanap(
                $tgl1_db,
                $tgl2_db,
                $klinik,
                $penjamin,
            );
        } else {
            $result = $this->mdt->getRekapPoliCaraBayar(
                $tgl1_db,
                $tgl2_db,
                $klinik,
                $penjamin,
            );
        }

        echo json_encode([
            "status" => "success",
            "carabayar" => $result["carabayar"],
            "data" => $result["data"],
            "sumber" => $sumber,
        ]);
    }
    // e: Laporan Ringkas Per Cara Bayar

    // s: Print Rekapitulasi Per Cara Bayar
    public function print_cara_bayar()
    {
        $this->mdt = new Mrekammedis();
        $tgl1 =
            $this->request->getGet("tgl1") ?:
            date("d-m-Y", mktime(0, 0, 0, date("m"), 1, date("Y")));
        $tgl2 = $this->request->getGet("tgl2") ?: date("d-m-Y");
        $sumber = strtolower($this->request->getGet("sumber") ?: "rajal");

        $tgl1_db = date_saveto_db($tgl1, 1);
        $tgl2_db = date_saveto_db($tgl2, 1);

        $result =
            $sumber === "ranap"
                ? $this->mdt->getRekapPoliCaraBayarRanap($tgl1_db, $tgl2_db)
                : $this->mdt->getRekapPoliCaraBayar($tgl1_db, $tgl2_db);

        $carabayar = $result["carabayar"];
        $rows = $result["data"];

        // --- Klasifikasi tiap cara bayar ke salah satu dari 5 grup ---
        // Swasta = semua kecuali UMUM, JKN, BPJS KETENAGAKERJAAN, JASA RAHARJA
        $grp_umum = [];
        $grp_jkn = [];
        $grp_bpjs_nakes = [];
        $grp_jasa_raharja = [];
        $grp_swasta = [];

        foreach ($carabayar as $cb) {
            $nama = strtoupper($cb["NAMA"]);
            $key = "cb_" . $cb["ID"];

            if (strpos($nama, "UMUM") !== false) {
                $grp_umum[] = $key;
            } elseif (
                strpos($nama, "JKN") !== false ||
                strpos($nama, "BPJS KESEHATAN") !== false
            ) {
                $grp_jkn[] = $key;
            } elseif (
                strpos($nama, "KETENAGAKERJAAN") !== false ||
                strpos($nama, "BPJS NAKES") !== false
            ) {
                $grp_bpjs_nakes[] = $key;
            } elseif (strpos($nama, "JASA RAHARJA") !== false) {
                $grp_jasa_raharja[] = $key;
            } else {
                $grp_swasta[] = $key;
            }
        }

        // --- Bangun data per baris poli/kamar ---
        $data_print = [];
        foreach ($rows as $row) {
            $umum = 0;
            $jkn = 0;
            $bpjs_nakes = 0;
            $jasa_raharja = 0;
            $swasta = 0;

            foreach ($grp_umum as $k) {
                $umum += (int) ($row[$k] ?? 0);
            }
            foreach ($grp_jkn as $k) {
                $jkn += (int) ($row[$k] ?? 0);
            }
            foreach ($grp_bpjs_nakes as $k) {
                $bpjs_nakes += (int) ($row[$k] ?? 0);
            }
            foreach ($grp_jasa_raharja as $k) {
                $jasa_raharja += (int) ($row[$k] ?? 0);
            }
            foreach ($grp_swasta as $k) {
                $swasta += (int) ($row[$k] ?? 0);
            }

            $data_print[] = [
                "nama_poli" =>
                    $sumber === "ranap"
                        ? $row["nama_kamar"] ?? "-"
                        : $row["nama_poli"] ?? "-",
                "umum" => $umum,
                "jkn" => $jkn,
                "swasta" => $swasta,
                "bpjs_nakes" => $bpjs_nakes,
                "jasa_raharja" => $jasa_raharja,
                "total" => $umum + $jkn + $swasta + $bpjs_nakes + $jasa_raharja,
            ];
        }

        $data["data"] = $data_print;
        $data["periode"] = $tgl1 . " s/d " . $tgl2;
        $data["sumber"] = ucfirst($sumber);

        return view($this->vfolder . "print/print_cara_bayar", $data);
    }
    // e: Print Rekapitulasi Per Cara Bayar

    //s: laporan RL 3.1 Indikator Pelayanan
    public function rl3_indikator_pelayanan()
    {
        $menuid = 694;
        if (session()->get("logged_in") == false && !session()->get("idp")) {
            return redirect()->to("/login");
        }

        if (
            !$this->mapp->have_menu_access(session()->get("levelid"), $menuid)
        ) {
            return redirect()->to(base_url("warning/alert/2"));
        }

        $data["content_title"] = "RL 3.1 Indikator Pelayanan";
        $data["menunav"] = $this->lapp->menu_navigation(208);
        $data["breadcrumb"] = $this->lapp->breadcrumb($menuid);
        $data["main_content"] = "";
        $data["add_js"] = "";
        return view($this->vfolder . "RL3/rl3_indikator_pelayanan_view", $data);
    }
    // e: laporan RL 3.1 Indikator Pelayanan

    //s: laporan RL 3.2  Rawat Inap
    public function rl3_ranap()
    {
        $menuid = 694;
        if (session()->get("logged_in") == false && !session()->get("idp")) {
            return redirect()->to("/login");
        }

        if (
            !$this->mapp->have_menu_access(session()->get("levelid"), $menuid)
        ) {
            return redirect()->to(base_url("warning/alert/2"));
        }

        $data["content_title"] = "RL 3.2  Rawat Inap";
        $data["menunav"] = $this->lapp->menu_navigation(208);
        $data["breadcrumb"] = $this->lapp->breadcrumb($menuid);
        $data["main_content"] = "";
        $data["add_js"] = "";
        return view($this->vfolder . "RL3/rl32_ranap", $data);
    }

    //s: data RL 3.2 Rawat Inap (per poli dengan penyakit)
    public function rl32_ranap_getdata()
    {
        if (session()->get("logged_in") == false && !session()->get("idp")) {
            return redirect()->to("/login");
        }

        // periode: default bulan berjalan
        $bulan = (int) ($this->request->getPost("bulan") ?: date("n"));
        $tahun = (int) ($this->request->getPost("tahun") ?: date("Y"));
        if ($bulan < 1 || $bulan > 12) {
            $bulan = (int) date("n");
        }

        $start = sprintf("%04d-%02d-01 00:00:00", $tahun, $bulan);
        $endTs = strtotime("+1 month", strtotime($start));
        $end = date("Y-m-d H:i:s", $endTs);
        $jumlahHari = (int) date("t", strtotime($start));

        // pemetaan kelas -> kolom rincian hari perawatan
        // m_kelas: 1=VVIP, 2=VIP, 3=I, 4=II, 5=III, 6=Intensif, 7=Isolasi, 8=HCU
        $mapKelas = function ($kelas) {
            switch ((int) $kelas) {
                case 1:
                    return "hari_vvip";
                case 2:
                    return "hari_vip";
                case 3:
                    return "hari_kelas1";
                case 4:
                    return "hari_kelas2";
                case 5:
                    return "hari_kelas3";
                default:
                    return "hari_khusus"; // Intensif/Isolasi/HCU/Kamar Operasi/dll
            }
        };

        // ambil daftar poli aktif
        $qpoli = $this->db->query(
            "SELECT ID, NAMA FROM m_poly WHERE STATUSID = 1 ORDER BY NAMA ASC"
        );
        $polis = $qpoli->getResult();

        // template baris kosong per poli
        $rows = [];
        foreach ($polis as $p) {
            $rows[$p->ID] = [
                "nama" => $p->NAMA,
                "jumlah_tt" => 0, // akan diisi nanti
                "penyakit" => [], // array untuk menyimpan penyakit
                "pasien_awal_bulan" => 0,
                "pasien_masuk" => 0,
                "pasien_pindahan" => 0,
                "pasien_dipindahkan" => 0,
                "pasien_keluar_hidup" => 0,
                "pria_mati_48" => 0,
                "pria_mati_48_lebih" => 0,
                "wanita_mati_48" => 0,
                "wanita_mati_48_lebih" => 0,
                "jumlah_lama_dirawat" => 0,
                "pasien_akhir_bulan" => 0,
                "jumlah_hari_perawatan" => 0,
                "hari_vvip" => 0,
                "hari_vip" => 0,
                "hari_kelas1" => 0,
                "hari_kelas2" => 0,
                "hari_kelas3" => 0,
                "hari_khusus" => 0,
            ];
        }
        
        // tambahkan baris khusus untuk Isolasi (dari HCU dan Camar)
        $rows['ISOLASI'] = [
            "nama" => "Isolasi (HCU & Camar)",
            "jumlah_tt" => 0,
            "penyakit" => [],
            "pasien_awal_bulan" => 0,
            "pasien_masuk" => 0,
            "pasien_pindahan" => 0,
            "pasien_dipindahkan" => 0,
            "pasien_keluar_hidup" => 0,
            "pria_mati_48" => 0,
            "pria_mati_48_lebih" => 0,
            "wanita_mati_48" => 0,
            "wanita_mati_48_lebih" => 0,
            "jumlah_lama_dirawat" => 0,
            "pasien_akhir_bulan" => 0,
            "jumlah_hari_perawatan" => 0,
            "hari_vvip" => 0,
            "hari_vip" => 0,
            "hari_kelas1" => 0,
            "hari_kelas2" => 0,
            "hari_kelas3" => 0,
            "hari_khusus" => 0,
        ];

        // ambil semua segmen ranap dengan poli dan diagnosa yang beririsan dengan periode
        $sql = "SELECT h.IDRUANG, h.KELAS_RAWAT, h.ALASAN_MASUK, h.ALASAN_KELUAR,
                       h.TGL_MASUKRS, h.TGL_KELUARRS, h.IDXDAFTAR, 
                       p.JENISKELAMIN, d.KDPOLY, dt.DIAGNOSA_MEDIS,
                       r.NAMA as NAMA_RUANG, r.JUMLAH_TT
                FROM t_history_ranap h
                LEFT JOIN m_pasien p ON p.ID = h.IDXPASIEN
                LEFT JOIN t_pendaftaran d ON d.IDXDAFTAR = h.IDXDAFTAR
                LEFT JOIN t_diagnosadanterapi dt ON dt.IDXDAFTAR = h.IDXDAFTAR AND dt.STATUSID = 1
                LEFT JOIN m_ruang r ON r.ID = h.IDRUANG
                WHERE h.STATUSID = 1
                  AND h.IDRUANG IS NOT NULL
                  AND h.TGL_MASUKRS < ?
                  AND (h.TGL_KELUARRS IS NULL OR h.TGL_KELUARRS >= ?)";
        $lists = $this->db->query($sql, [$end, $start])->getResult();

        // array untuk tracking ruangan yang sudah dihitung per poli
        $ruanganPerPoli = [];
        
        $startTs = strtotime($start);
        foreach ($lists as $h) {
            // tentukan apakah ini masuk ke kategori isolasi (HCU atau Camar)
            $isIsolasi = false;
            if (!empty($h->NAMA_RUANG)) {
                $namaRuang = strtoupper($h->NAMA_RUANG);
                if (strpos($namaRuang, 'HCU') !== false || strpos($namaRuang, 'CAMAR') !== false) {
                    $isIsolasi = true;
                }
            }
            
            // tentukan key untuk rows
            $rowKey = null;
            if ($isIsolasi) {
                $rowKey = 'ISOLASI';
            } elseif (!empty($h->KDPOLY) && isset($rows[$h->KDPOLY])) {
                $rowKey = $h->KDPOLY;
            } else {
                continue; // skip jika tidak ada poli atau poli tidak aktif
            }
            
            $row = &$rows[$rowKey];
            
            // hitung TT dari ruangan yang digunakan (track unique ruangan per poli)
            if (!isset($ruanganPerPoli[$rowKey])) {
                $ruanganPerPoli[$rowKey] = [];
            }
            if (!empty($h->IDRUANG) && !in_array($h->IDRUANG, $ruanganPerPoli[$rowKey])) {
                $ruanganPerPoli[$rowKey][] = $h->IDRUANG;
                $row['jumlah_tt'] += (int)($h->JUMLAH_TT ?? 0);
            }
            
            // simpan penyakit jika ada
            if (!empty($h->DIAGNOSA_MEDIS) && !in_array($h->DIAGNOSA_MEDIS, $row['penyakit'])) {
                $row['penyakit'][] = $h->DIAGNOSA_MEDIS;
            }

            $masukTs = strtotime($h->TGL_MASUKRS);
            $keluarTs = !empty($h->TGL_KELUARRS)
                ? strtotime($h->TGL_KELUARRS)
                : null;
            $jk = strtoupper((string) $h->JENISKELAMIN);

            // Pasien awal bulan: sudah dirawat sebelum periode & masih ada di awal periode
            if (
                $masukTs < $startTs &&
                ($keluarTs === null || $keluarTs >= $startTs)
            ) {
                $row["pasien_awal_bulan"]++;
            }

            // Pasien akhir bulan: masih dirawat pada akhir periode
            if ($masukTs < $endTs && ($keluarTs === null || $keluarTs >= $endTs)) {
                $row["pasien_akhir_bulan"]++;
            }

            // Masuk dalam periode
            if ($masukTs >= $startTs && $masukTs < $endTs) {
                if (in_array((int) $h->ALASAN_MASUK, [1, 2, 5], true)) {
                    $row["pasien_masuk"]++;
                } elseif (in_array((int) $h->ALASAN_MASUK, [6, 7], true)) {
                    $row["pasien_pindahan"]++;
                }
            }

            // Keluar dalam periode
            if ($keluarTs !== null && $keluarTs >= $startTs && $keluarTs < $endTs) {
                $ak = (int) $h->ALASAN_KELUAR;
                if (in_array($ak, [5, 6], true)) {
                    $row["pasien_dipindahkan"]++;
                } elseif ($ak === 7) {
                    if ($jk === "L") {
                        $row["pria_mati_48"]++;
                    } else {
                        $row["wanita_mati_48"]++;
                    }
                } elseif ($ak === 9) {
                    if ($jk === "L") {
                        $row["pria_mati_48_lebih"]++;
                    } else {
                        $row["wanita_mati_48_lebih"]++;
                    }
                } elseif (in_array($ak, [1, 2, 3, 4, 8], true)) {
                    $row["pasien_keluar_hidup"]++;
                }

                // Jumlah lama dirawat: hanya pasien yang keluar RS (bukan mutasi antar ruang)
                if (in_array($ak, [1, 2, 3, 4, 7, 8, 9], true)) {
                    $lama = (int) floor(($keluarTs - $masukTs) / 86400);
                    if ($lama < 1) {
                        $lama = 1;
                    }
                    $row["jumlah_lama_dirawat"] += $lama;
                }
            }

            // Hari perawatan: sensus harian (irisan hari kalender dengan periode)
            $segStart = max($masukTs, $startTs);
            $segEnd = $keluarTs !== null ? min($keluarTs, $endTs) : $endTs;
            $hari = (int) floor(($segEnd - strtotime(date("Y-m-d", $segStart))) / 86400);
            // hitung jumlah tanggal kalender yang ditempati dalam periode
            $d1 = strtotime(date("Y-m-d 00:00:00", $segStart));
            $d2 = strtotime(date("Y-m-d 00:00:00", $segEnd));
            $hariPerawatan = (int) round(($d2 - $d1) / 86400);
            if ($hariPerawatan < 1) {
                $hariPerawatan = 1;
            }

            $row["jumlah_hari_perawatan"] += $hariPerawatan;
            $kolomKelas = $mapKelas($h->KELAS_RAWAT);
            $row[$kolomKelas] += $hariPerawatan;
        }
        unset($row);

        // susun output
        $data = [];
        $no = 0;
        foreach ($rows as $key => $r) {
            // skip jika tidak ada data pasien sama sekali
            if ($r["pasien_awal_bulan"] == 0 && $r["pasien_masuk"] == 0 && 
                $r["pasien_pindahan"] == 0 && $r["pasien_akhir_bulan"] == 0) {
                continue;
            }
            
            $no++;
            
            // format penyakit: ambil maksimal 5 penyakit teratas
            $penyakitStr = "";
            if (!empty($r["penyakit"])) {
                $penyakitList = array_slice($r["penyakit"], 0, 5);
                $penyakitStr = implode(", ", $penyakitList);
                if (count($r["penyakit"]) > 5) {
                    $penyakitStr .= ", dll (" . count($r["penyakit"]) . " penyakit)";
                }
            } else {
                $penyakitStr = "-";
            }
            
            $data[] = [
                "no" => $no,
                "jenis_pelayanan" => $r["nama"],
                "penyakit" => $penyakitStr,
                "pasien_awal_bulan" => $r["pasien_awal_bulan"],
                "pasien_masuk" => $r["pasien_masuk"],
                "pasien_pindahan" => $r["pasien_pindahan"],
                "pasien_dipindahkan" => $r["pasien_dipindahkan"],
                "pasien_keluar_hidup" => $r["pasien_keluar_hidup"],
                "pria_mati_48" => $r["pria_mati_48"],
                "pria_mati_48_lebih" => $r["pria_mati_48_lebih"],
                "wanita_mati_48" => $r["wanita_mati_48"],
                "wanita_mati_48_lebih" => $r["wanita_mati_48_lebih"],
                "jumlah_lama_dirawat" => $r["jumlah_lama_dirawat"],
                "pasien_akhir_bulan" => $r["pasien_akhir_bulan"],
                "jumlah_hari_perawatan" => $r["jumlah_hari_perawatan"],
                "hari_vvip" => $r["hari_vvip"],
                "hari_vip" => $r["hari_vip"],
                "hari_kelas1" => $r["hari_kelas1"],
                "hari_kelas2" => $r["hari_kelas2"],
                "hari_kelas3" => $r["hari_kelas3"],
                "hari_khusus" => $r["hari_khusus"],
                "jumlah_alokasi_tt" => $r["jumlah_tt"],
            ];
        }

        return $this->response->setJSON([
            "draw" => (int) ($this->request->getPost("draw") ?: 1),
            "recordsTotal" => count($data),
            "recordsFiltered" => count($data),
            "data" => $data,
        ]);
    }
    //e: laporan RL 3.2  Rawat Inap

    //s: laporan RL 3.3 Rawat Darurat
    public function rl3_gd()
    {
        $menuid = 694;
        if (session()->get("logged_in") == false && !session()->get("idp")) {
            return redirect()->to("/login");
        }

        if (
            !$this->mapp->have_menu_access(session()->get("levelid"), $menuid)
        ) {
            return redirect()->to(base_url("warning/alert/2"));
        }

        $data["content_title"] = "RL 3.3 Rawat Darurat";
        $data["menunav"] = $this->lapp->menu_navigation(208);
        $data["breadcrumb"] = $this->lapp->breadcrumb($menuid);
        $data["main_content"] = "";
        $data["add_js"] = "";
        return view($this->vfolder . "RL3/rl33_gd", $data);
    }
    //e: laporan RL 3.3 Rawat Darurat

    //s: laporan RL 3.4 Pengunjung
    public function rl34_pengunjung()
    {
        $menuid = 694;
        if (session()->get("logged_in") == false && !session()->get("idp")) {
            return redirect()->to("/login");
        }

        if (
            !$this->mapp->have_menu_access(session()->get("levelid"), $menuid)
        ) {
            return redirect()->to(base_url("warning/alert/2"));
        }

        $data["content_title"] = "RL 3.4 Pengunjung";
        $data["menunav"] = $this->lapp->menu_navigation(208);
        $data["breadcrumb"] = $this->lapp->breadcrumb($menuid);
        $data["main_content"] = "";
        $data["add_js"] = "";
        return view($this->vfolder . "RL3/rl34_pengunjung", $data);
    }
    //e: laporan RL 3.4 Pengunjung

    //s: laporan RL 3.5 Kunjungan
    public function rl35_kunjungan()
    {
        $menuid = 694;
        if (session()->get("logged_in") == false && !session()->get("idp")) {
            return redirect()->to("/login");
        }

        if (
            !$this->mapp->have_menu_access(session()->get("levelid"), $menuid)
        ) {
            return redirect()->to(base_url("warning/alert/2"));
        }

        $data["content_title"] = "RL 3.5 Kunjungan";
        $data["menunav"] = $this->lapp->menu_navigation(208);
        $data["breadcrumb"] = $this->lapp->breadcrumb($menuid);
        $data["main_content"] = "";
        $data["add_js"] = "";
        return view($this->vfolder . "RL3/rl35_kunjungan", $data);
    }
    //e: laporan RL 3.5 Kunjungan

    //s: laporan RL 3.6 Kebidanan
    public function rl36_kebidanan()
    {
        $menuid = 694;
        if (session()->get("logged_in") == false && !session()->get("idp")) {
            return redirect()->to("/login");
        }

        if (
            !$this->mapp->have_menu_access(session()->get("levelid"), $menuid)
        ) {
            return redirect()->to(base_url("warning/alert/2"));
        }

        $data["content_title"] = "RL 3.6 Kebidanan";
        $data["menunav"] = $this->lapp->menu_navigation(208);
        $data["breadcrumb"] = $this->lapp->breadcrumb($menuid);
        $data["main_content"] = "";
        $data["add_js"] = "";
        return view($this->vfolder . "RL3/rl36_kebidanan", $data);
    }
    //e: laporan RL 3.6 Kebidanan

    //s: laporan RL 3.7 Neonatal, Bayi dan Balita
    public function rl37_neonatal_bayi()
    {
        $menuid = 694;
        if (session()->get("logged_in") == false && !session()->get("idp")) {
            return redirect()->to("/login");
        }

        if (
            !$this->mapp->have_menu_access(session()->get("levelid"), $menuid)
        ) {
            return redirect()->to(base_url("warning/alert/2"));
        }

        $data["content_title"] = "RL 3.7 Neonatal, Bayi dan Balita";
        $data["menunav"] = $this->lapp->menu_navigation(208);
        $data["breadcrumb"] = $this->lapp->breadcrumb($menuid);
        $data["main_content"] = "";
        $data["add_js"] = "";
        return view($this->vfolder . "RL3/rl37_neonatal_bayi", $data);
    }

    //s: data RL 3.7 Neonatal, Bayi dan Balita
    public function rl37_neonatal_bayi_getdata()
    {
        if (session()->get("logged_in") == false && !session()->get("idp")) {
            return redirect()->to("/login");
        }

        // periode: default bulan berjalan
        $bulan = (int) ($this->request->getPost("bulan") ?: date("n"));
        $tahun = (int) ($this->request->getPost("tahun") ?: date("Y"));
        if ($bulan < 1 || $bulan > 12) {
            $bulan = (int) date("n");
        }

        $start = sprintf("%04d-%02d-01 00:00:00", $tahun, $bulan);
        $endTs = strtotime("+1 month", strtotime($start));
        $end = date("Y-m-d H:i:s", $endTs);

        // Ambil data rawat inap yang overlap dengan periode
        // Hitung umur pasien saat masuk rawat inap (dalam hari)
        $sql = "SELECT 
                    h.IDRUANG, 
                    r.NAMA as nama_ruang,
                    p.JENISKELAMIN,
                    p.TGLLAHIR,
                    h.TGL_MASUKRS,
                    h.TGL_KELUARRS,
                    h.ALASAN_KELUAR,
                    TIMESTAMPDIFF(DAY, p.TGLLAHIR, h.TGL_MASUKRS) as umur_hari_masuk
                FROM t_history_ranap h
                LEFT JOIN m_pasien p ON p.ID = h.IDXPASIEN
                LEFT JOIN m_ruang r ON r.ID = h.IDRUANG
                WHERE h.STATUSID = 1
                  AND h.IDRUANG IS NOT NULL
                  AND p.TGLLAHIR IS NOT NULL
                  AND h.TGL_MASUKRS < ?
                  AND (h.TGL_KELUARRS IS NULL OR h.TGL_KELUARRS >= ?)";
        
        $lists = $this->db->query($sql, [$end, $start])->getResult();

        // Kelompok umur:
        // Neonatal: 0-28 hari
        // Bayi: 29 hari - 1 tahun (365 hari)
        // Balita: 1-5 tahun (365-1825 hari)
        
        $kelompok = [
            'Neonatal (0-28 hari)' => ['min' => 0, 'max' => 28],
            'Bayi (29 hari - 1 tahun)' => ['min' => 29, 'max' => 365],
            'Balita (1-5 tahun)' => ['min' => 366, 'max' => 1825],
        ];

        $data = [];
        $no = 0;
        
        foreach ($kelompok as $nama => $range) {
            $no++;
            
            $laki = 0;
            $perempuan = 0;
            $mati_laki = 0;
            $mati_perempuan = 0;
            
            foreach ($lists as $row) {
                $umur = (int) $row->umur_hari_masuk;
                
                // Skip jika umur tidak dalam range
                if ($umur < $range['min'] || $umur > $range['max']) {
                    continue;
                }
                
                // Hitung berdasarkan jenis kelamin
                if (strtoupper($row->JENISKELAMIN) == 'L') {
                    $laki++;
                    
                    // Cek apakah meninggal dalam periode
                    if (!empty($row->TGL_KELUARRS)) {
                        $keluar = strtotime($row->TGL_KELUARRS);
                        if ($keluar >= strtotime($start) && $keluar < strtotime($end)) {
                            if (in_array((int)$row->ALASAN_KELUAR, [7, 9])) {
                                $mati_laki++;
                            }
                        }
                    }
                } else {
                    $perempuan++;
                    
                    // Cek apakah meninggal dalam periode
                    if (!empty($row->TGL_KELUARRS)) {
                        $keluar = strtotime($row->TGL_KELUARRS);
                        if ($keluar >= strtotime($start) && $keluar < strtotime($end)) {
                            if (in_array((int)$row->ALASAN_KELUAR, [7, 9])) {
                                $mati_perempuan++;
                            }
                        }
                    }
                }
            }
            
            $data[] = [
                'no' => $no,
                'kelompok_umur' => $nama,
                'laki_laki' => $laki,
                'perempuan' => $perempuan,
                'jumlah' => $laki + $perempuan,
                'mati_laki' => $mati_laki,
                'mati_perempuan' => $mati_perempuan,
                'jumlah_mati' => $mati_laki + $mati_perempuan
            ];
        }

        return $this->response->setJSON([
            "draw" => (int) ($this->request->getPost("draw") ?: 1),
            "recordsTotal" => count($data),
            "recordsFiltered" => count($data),
            "data" => $data,
        ]);
    }
    //e: laporan RL 3.7 Neonatal, Bayi dan Balita

    //s: laporan RL 3.8 Laboratorium
    public function rl38_laboratorium()
    {
        $menuid = 694;
        if (session()->get("logged_in") == false && !session()->get("idp")) {
            return redirect()->to("/login");
        }

        if (
            !$this->mapp->have_menu_access(session()->get("levelid"), $menuid)
        ) {
            return redirect()->to(base_url("warning/alert/2"));
        }

        $data["content_title"] = "RL 3.8 Laboratorium";
        $data["menunav"] = $this->lapp->menu_navigation(208);
        $data["breadcrumb"] = $this->lapp->breadcrumb($menuid);
        $data["main_content"] = "";
        $data["add_js"] = "";
        return view($this->vfolder . "RL3/rl38_laboratorium", $data);
    }
    //e: laporan RL 3.8 Laboratorium

    //s: laporan RL 3.9 Radiologi
    public function rl39_radiologi()
    {
        $menuid = 694;
        if (session()->get("logged_in") == false && !session()->get("idp")) {
            return redirect()->to("/login");
        }

        if (
            !$this->mapp->have_menu_access(session()->get("levelid"), $menuid)
        ) {
            return redirect()->to(base_url("warning/alert/2"));
        }

        $data["content_title"] = "RL 3.9 Radiologi";
        $data["menunav"] = $this->lapp->menu_navigation(208);
        $data["breadcrumb"] = $this->lapp->breadcrumb($menuid);
        $data["main_content"] = "";
        $data["add_js"] = "";
        return view($this->vfolder . "RL3/rl39_radiologi", $data);
    }
    //e: laporan RL 3.9 Radiologi

    //s: laporan RL 3.10 Rujukan
    public function rl310_rujukan()
    {
        $menuid = 694;
        if (session()->get("logged_in") == false && !session()->get("idp")) {
            return redirect()->to("/login");
        }

        if (
            !$this->mapp->have_menu_access(session()->get("levelid"), $menuid)
        ) {
            return redirect()->to(base_url("warning/alert/2"));
        }

        $data["content_title"] = "RL 3.10 Rujukan";
        $data["menunav"] = $this->lapp->menu_navigation(208);
        $data["breadcrumb"] = $this->lapp->breadcrumb($menuid);
        $data["main_content"] = "";
        $data["add_js"] = "";
        return view($this->vfolder . "RL3/rl310_rujukan", $data);
    }
    //e: laporan RL 3.10 Rujukan

    //s: laporan RL 3.11 Gigi dan Mulut
    public function rl311_gigi_mulut()
    {
        $menuid = 694;
        if (session()->get("logged_in") == false && !session()->get("idp")) {
            return redirect()->to("/login");
        }

        if (
            !$this->mapp->have_menu_access(session()->get("levelid"), $menuid)
        ) {
            return redirect()->to(base_url("warning/alert/2"));
        }

        $data["content_title"] = "RL 3.11 Gigi dan Mulut";
        $data["menunav"] = $this->lapp->menu_navigation(208);
        $data["breadcrumb"] = $this->lapp->breadcrumb($menuid);
        $data["main_content"] = "";
        $data["add_js"] = "";
        return view($this->vfolder . "RL3/rl311_gigi_mulut", $data);
    }
    //e: laporan RL 3.11 Gigi dan Mulut

    //s: laporan RL 3.12 Pembedahan
    public function rl312_pembedahan()
    {
        $menuid = 694;
        if (session()->get("logged_in") == false && !session()->get("idp")) {
            return redirect()->to("/login");
        }

        if (
            !$this->mapp->have_menu_access(session()->get("levelid"), $menuid)
        ) {
            return redirect()->to(base_url("warning/alert/2"));
        }

        $data["content_title"] = "RL 3.12 Pembedahan";
        $data["menunav"] = $this->lapp->menu_navigation(208);
        $data["breadcrumb"] = $this->lapp->breadcrumb($menuid);
        $data["main_content"] = "";
        $data["add_js"] = "";
        return view($this->vfolder . "RL3/rl312_pembedahan", $data);
    }
    //e: laporan RL 3.12 Pembedahan

    //s: laporan RL 3.13 Rehabilitasi Medik
    public function rl313_rehab_medik()
    {
        $menuid = 694;
        if (session()->get("logged_in") == false && !session()->get("idp")) {
            return redirect()->to("/login");
        }

        if (
            !$this->mapp->have_menu_access(session()->get("levelid"), $menuid)
        ) {
            return redirect()->to(base_url("warning/alert/2"));
        }

        $data["content_title"] = "RL 3.13 Rehabilitasi Medik";
        $data["menunav"] = $this->lapp->menu_navigation(208);
        $data["breadcrumb"] = $this->lapp->breadcrumb($menuid);
        $data["main_content"] = "";
        $data["add_js"] = "";
        return view($this->vfolder . "RL3/rl313_rehab_medik", $data);
    }
    //e: laporan RL 3.13 Rehabilitasi Medik

    //s: laporan RL 3.14 Pelayanan Khusus
    public function rl314_pelayanan_khusus()
    {
        $menuid = 694;
        if (session()->get("logged_in") == false && !session()->get("idp")) {
            return redirect()->to("/login");
        }

        if (
            !$this->mapp->have_menu_access(session()->get("levelid"), $menuid)
        ) {
            return redirect()->to(base_url("warning/alert/2"));
        }

        $data["content_title"] = "RL 3.14 Pelayanan Khusus";
        $data["menunav"] = $this->lapp->menu_navigation(208);
        $data["breadcrumb"] = $this->lapp->breadcrumb($menuid);
        $data["main_content"] = "";
        $data["add_js"] = "";
        return view($this->vfolder . "RL3/rl314_pelayanan_khusus", $data);
    }
    //e: laporan RL 3.14 Pelayanan Khusus

    //s: laporan RL 3.15 Kesehatan Jiwa
    public function rl315_kesehatan_jiwa()
    {
        $menuid = 694;
        if (session()->get("logged_in") == false && !session()->get("idp")) {
            return redirect()->to("/login");
        }

        if (
            !$this->mapp->have_menu_access(session()->get("levelid"), $menuid)
        ) {
            return redirect()->to(base_url("warning/alert/2"));
        }

        $data["content_title"] = "RL 3.15 Kesehatan Jiwa";
        $data["menunav"] = $this->lapp->menu_navigation(208);
        $data["breadcrumb"] = $this->lapp->breadcrumb($menuid);
        $data["main_content"] = "";
        $data["add_js"] = "";
        return view($this->vfolder . "RL3/rl315_kesehatan_jiwa", $data);
    }
    //e: laporan RL 3.15 Kesehatan Jiwa

    //s: laporan RL 3.16 Keluarga Berencana
    public function rl316_keluarga_berencana()
    {
        $menuid = 694;
        if (session()->get("logged_in") == false && !session()->get("idp")) {
            return redirect()->to("/login");
        }

        if (
            !$this->mapp->have_menu_access(session()->get("levelid"), $menuid)
        ) {
            return redirect()->to(base_url("warning/alert/2"));
        }

        $data["content_title"] = "RL 3.16 Keluarga Berencana";
        $data["menunav"] = $this->lapp->menu_navigation(208);
        $data["breadcrumb"] = $this->lapp->breadcrumb($menuid);
        $data["main_content"] = "";
        $data["add_js"] = "";
        return view($this->vfolder . "RL3/rl316_keluarga_berencana", $data);
    }
    //e: laporan RL 3.16 Keluarga Berencana

    //s: laporan RL 3.17 Farmasi Pengadaan Obat
    public function rl317_farmasi_pengadaan()
    {
        $menuid = 694;
        if (session()->get("logged_in") == false && !session()->get("idp")) {
            return redirect()->to("/login");
        }

        if (
            !$this->mapp->have_menu_access(session()->get("levelid"), $menuid)
        ) {
            return redirect()->to(base_url("warning/alert/2"));
        }

        $data["content_title"] = "RL 3.17 Farmasi Pengadaan Obat";
        $data["menunav"] = $this->lapp->menu_navigation(208);
        $data["breadcrumb"] = $this->lapp->breadcrumb($menuid);
        $data["main_content"] = "";
        $data["add_js"] = "";
        return view($this->vfolder . "RL3/rl317_farmasi_pengadaan", $data);
    }
    //e: laporan RL 3.17 Farmasi Pengadaan Obat

    //s: laporan RL 3.18 Farmasi Resep
    public function rl318_farmasi_resep()
    {
        $menuid = 694;
        if (session()->get("logged_in") == false && !session()->get("idp")) {
            return redirect()->to("/login");
        }

        if (
            !$this->mapp->have_menu_access(session()->get("levelid"), $menuid)
        ) {
            return redirect()->to(base_url("warning/alert/2"));
        }

        $data["content_title"] = "RL 3.18 Farmasi Resep";
        $data["menunav"] = $this->lapp->menu_navigation(208);
        $data["breadcrumb"] = $this->lapp->breadcrumb($menuid);
        $data["main_content"] = "";
        $data["add_js"] = "";
        return view($this->vfolder . "RL3/rl318_farmasi_resep", $data);
    }
    //e: laporan RL 3.18 Farmasi Resep

    //s: laporan RL 3.19 Cara Bayar
    public function rl319_cara_bayar()
    {
        $menuid = 694;
        if (session()->get("logged_in") == false && !session()->get("idp")) {
            return redirect()->to("/login");
        }

        if (
            !$this->mapp->have_menu_access(session()->get("levelid"), $menuid)
        ) {
            return redirect()->to(base_url("warning/alert/2"));
        }

        $data["content_title"] = "RL 3.19 Cara Bayar";
        $data["menunav"] = $this->lapp->menu_navigation(208);
        $data["breadcrumb"] = $this->lapp->breadcrumb($menuid);
        $data["main_content"] = "";
        $data["add_js"] = "";
        return view($this->vfolder . "RL3/rl319_cara_bayar", $data);
    }
    //e: laporan RL 3.19 Cara Bayar
}
