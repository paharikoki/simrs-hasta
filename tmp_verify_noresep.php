<?php
// Simulasi query yang dibangun _dt_query_penjualan_rajal untuk tabel v_resep_new & v_resep,
// memastikan semua kolom yang dipakai controller (NORESEP, NAMARUANG, WARNA, ALASAN_TIDAKLAYANI,
// ISDIKERJAKAN, KHASH, IDXDAFTAR, IDXPASIEN, KODE_RM, NOMR, PASIEN, JENISKELAMIN, CARABAYAR,
// NAMAPOLY, TGL_RESEP, NAMADEPO, JKN, NO_SEP) tersedia.
$dbh = new PDO('mysql:host=localhost;dbname=esirs_rshasta_farmasi', 'root', '');
$dbh->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

function buildRajal($dbfarmasi, $tbl) {
    $isResep = str_starts_with(trim($tbl), 'v_resep_new');
    $cols = "a.*, b.NOMR, c.NAMA as PASIEN, c.JENISKELAMIN, d.NAMA as CARABAYAR, e.NAMA as NAMAPOLY, f.NAMA as NAMADEPO, b.NO_SEP, d.JKN";
    $joins = "";
    if ($isResep) {
        $cols .= ", COALESCE(tr.NORESEP, trc.NORESEP) AS NORESEP, gr.NAMA as NAMARUANG";
    }
    $sql = "SELECT $cols FROM $tbl "
        . "LEFT JOIN esirs_rshasta.t_pendaftaran b ON b.IDXDAFTAR = a.IDXDAFTAR "
        . "LEFT JOIN esirs_rshasta.m_pasien c ON c.ID = a.IDXPASIEN "
        . "LEFT JOIN esirs_rshasta.m_carabayar d ON b.IDCARABAYAR = d.ID "
        . "LEFT JOIN esirs_rshasta.m_poly e ON e.ID = b.KDPOLY "
        . "LEFT JOIN esirs_rshasta_farmasi.f_depo f ON f.ID = a.IDDEPO "
        . "LEFT JOIN (SELECT IDXDAFTAR, IDXPASIEN, KHASH, MAX(NORESEP) AS NORESEP FROM t_terapi_obat GROUP BY IDXDAFTAR, IDXPASIEN, KHASH) tr ON tr.IDXDAFTAR = a.IDXDAFTAR AND tr.IDXPASIEN = a.IDXPASIEN AND tr.KHASH = a.KHASH "
        . "LEFT JOIN (SELECT IDXDAFTAR, IDXPASIEN, KHASH, MAX(NORESEP) AS NORESEP FROM t_terapi_obat_racikan GROUP BY IDXDAFTAR, IDXPASIEN, KHASH) trc ON trc.IDXDAFTAR = a.IDXDAFTAR AND trc.IDXPASIEN = a.IDXPASIEN AND trc.KHASH = a.KHASH "
        . "LEFT JOIN esirs_rshasta.m_ruang gr ON gr.ID = a.IDRUANG "
        . "WHERE (a.JENIS_RAWAT = '2' OR a.JENIS_RAWAT = '3') "
        . "ORDER BY a.TGL_RESEP DESC LIMIT 20";
    return $sql;
}

function buildRanap($tbl) {
    $isResep = str_starts_with(trim($tbl), 'v_resep_new');
    $cols = "a.*, b.NOMR, c.NAMA as PASIEN, c.JENISKELAMIN, d.NAMA as CARABAYAR, f.NAMA as NAMARUANG, f.RUANG_UNIT, e.NOTT as NOTTRUANG, g.NAMA as NAMADEPO, b.NO_SEP, d.JKN";
    if ($isResep) { $cols .= ", COALESCE(tr.NORESEP, trc.NORESEP) AS NORESEP"; }
    return "SELECT $cols FROM $tbl "
        . "LEFT JOIN esirs_rshasta.t_pendaftaran b ON b.IDXDAFTAR = a.IDXDAFTAR "
        . "LEFT JOIN esirs_rshasta.m_pasien c ON c.ID = a.IDXPASIEN "
        . "LEFT JOIN esirs_rshasta.t_admission e ON e.IDXDAFTAR = b.IDXDAFTAR "
        . "LEFT JOIN esirs_rshasta.m_carabayar d ON e.KDCARABAYAR = d.ID "
        . "LEFT JOIN esirs_rshasta.m_ruang f ON e.IDRUANG = f.ID "
        . "LEFT JOIN esirs_rshasta_farmasi.f_depo g ON g.ID = a.IDDEPO "
        . "LEFT JOIN (SELECT IDXDAFTAR, IDXPASIEN, KHASH, MAX(NORESEP) AS NORESEP FROM t_terapi_obat GROUP BY IDXDAFTAR, IDXPASIEN, KHASH) tr ON tr.IDXDAFTAR = a.IDXDAFTAR AND tr.IDXPASIEN = a.IDXPASIEN AND tr.KHASH = a.KHASH "
        . "LEFT JOIN (SELECT IDXDAFTAR, IDXPASIEN, KHASH, MAX(NORESEP) AS NORESEP FROM t_terapi_obat_racikan GROUP BY IDXDAFTAR, IDXPASIEN, KHASH) trc ON trc.IDXDAFTAR = a.IDXDAFTAR AND trc.IDXPASIEN = a.IDXPASIEN AND trc.KHASH = a.KHASH "
        . "WHERE a.JENIS_RAWAT = 4 "
        . "ORDER BY a.TGL_RESEP DESC LIMIT 20";
}

// field yang diakses controller pada setiap baris
$accessed = ['KODE_RM','NORESEP','NOMR','PASIEN','JENISKELAMIN','CARABAYAR','NAMAPOLY','NAMARUANG','TGL_RESEP','NAMADEPO','ALASAN_TIDAKLAYANI','ISDIKERJAKAN','KHASH','IDXDAFTAR','IDXPASIEN','WARNA','NOTT'];

foreach ([['RAJAL','v_resep_new a', buildRajal(null,'v_resep_new a')], ['RANAP','v_resep_new a', buildRanap('v_resep_new a')]] as [$label,$t,$sql]) {
    $stmt = $dbh->query($sql);
    $rows = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $present = array_keys($rows[0]);
    $missing = array_diff($accessed, $present);
    echo "$label: rows=" . count($rows) . " -> " . (empty($missing) ? "SEMUA KOLOM OK" : "KOLOM HILANG: " . implode(',', $missing)) . "\n";
    if (!empty($rows)) {
        $r = $rows[0];
        echo "   contoh: KODE_RM={$r['KODE_RM']} NORESEP=" . var_export($r['NORESEP'], true) . " NAMARUANG=" . var_export($r['NAMARUANG'] ?? null, true) . " → baris[1]='" . $r['KODE_RM'] . " (" . $r['NORESEP'] . ")'\n";
    }
}
