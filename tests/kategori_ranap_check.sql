-- Verifikasi total per kategori kwitansi ranap vs sumber data.
-- Pakai: mysql -u root esirs_rshasta < tests/kategori_ranap_check.sql
SET @idp = 94292, @norawat = _latin1'2608270001';

SELECT 'grand_total_billing_ranap' k, SUM(b.TARIFRS*b.QTY) total, COUNT(*) n
FROM t_billing_detail b WHERE b.IDXPASIEN=@idp AND b.NORAWAT=@norawat
  AND b.STATUS!='BATAL' AND b.JENIS_LAYANAN='4'
UNION ALL
SELECT CONCAT('kelompok_', IFNULL(c.ID_KELOMPOK,'null'), '_', IFNULL(k.NAMA,'-')),
       SUM(b.TARIFRS*b.QTY), COUNT(*)
FROM t_billing_detail b
LEFT JOIN m_tarif c ON c.ID=b.IDTARIF
LEFT JOIN m_kelompok_tarif k ON k.ID=c.ID_KELOMPOK
WHERE b.IDXPASIEN=@idp AND b.NORAWAT=@norawat AND b.STATUS!='BATAL' AND b.JENIS_LAYANAN='4'
GROUP BY c.ID_KELOMPOK, k.NAMA
UNION ALL
SELECT CONCAT('eklaim_', IFNULL(c.ID_KELOMPOK_EKLAIM,'null'), '_', IFNULL(e.NAMA,'-')),
       SUM(b.TARIFRS*b.QTY), COUNT(*)
FROM t_billing_detail b
LEFT JOIN m_tarif c ON c.ID=b.IDTARIF
LEFT JOIN m_kelompok_tarif_eklaim e ON e.ID=c.ID_KELOMPOK_EKLAIM
WHERE b.IDXPASIEN=@idp AND b.NORAWAT=@norawat AND b.STATUS!='BATAL' AND b.JENIS_LAYANAN='4'
GROUP BY c.ID_KELOMPOK_EKLAIM, e.NAMA
UNION ALL
SELECT 'rawat_jalan', SUM(b.TARIFRS*b.QTY), COUNT(*)
FROM t_billing_detail b WHERE b.IDXPASIEN=@idp AND b.NORAWAT=@norawat
  AND b.STATUS!='BATAL' AND b.JENIS_LAYANAN!=4
UNION ALL
SELECT 'akomodasi_tanpa_kamar_operasi', SUM(b.TARIFRS*b.QTY), COUNT(*)
FROM t_billing_detail b LEFT JOIN m_tarif c ON c.ID=b.IDTARIF
WHERE b.IDXPASIEN=@idp AND b.NORAWAT=@norawat AND b.STATUS!='BATAL'
  AND b.JENIS_LAYANAN='4' AND c.ID_KELOMPOK='4' AND IFNULL(b.IDRUANG,0)!=10;
