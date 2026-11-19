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
<?php
$koderm = 'RM-4D';	
echo '<h5 class="pt-3 border-bottom">Pengkajian Keperawatan Rawat Inap Geriatri ('.$koderm.')</h5>';
$diag_qry = $this->mranap->asperawat($idxpasien,$idxdaftar,$koderm);		
foreach ($diag_qry->getResultArray() as $rdata);
$total_rows = $diag_qry->getNumRows();
$id_diagnosakep = (!empty($rdata['id_diagnosakep']) OR @$rdata['id_diagnosakep']!='')?@$rdata['id_diagnosakep']:'';
$id_kategori = (!empty($rdata['id_kategori']) OR @$rdata['id_kategori']!='')?@$rdata['id_kategori']:'';
$id_diagnosis = (!empty($rdata['id_diagnosis']) OR @$rdata['id_diagnosis']!='')?@$rdata['id_diagnosis']:'';
$id_penyebab =  (!empty($rdata['id_penyebab']) OR @$rdata['id_penyebab']!='')?@$rdata['id_penyebab']:'';
$id_gejala =  (!empty($rdata['id_gejala']) OR @$rdata['id_gejala']!='')?@$rdata['id_gejala']:'';
$id_kriteria_luaran =  (!empty($rdata['id_kriteria_luaran']) OR @$rdata['id_kriteria_luaran']!='')?@$rdata['id_kriteria_luaran']:'';
$id_kriteria_hasil =  (!empty($rdata['id_kriteria_hasil']) OR @$rdata['id_kriteria_hasil']!='')?@$rdata['id_kriteria_hasil']:'';
$id_int_observasi = (!empty($rdata['id_int_observasi']) OR @$rdata['id_int_observasi']!='')?@$rdata['id_int_observasi']:'';
$id_int_terapeutik =  (!empty($rdata['id_int_terapeutik']) OR @$rdata['id_int_terapeutik']!='')?@$rdata['id_int_terapeutik']:'';
$id_int_edukasi =   (!empty($rdata['id_int_edukasi']) OR @$rdata['id_int_edukasi']!='')?@$rdata['id_int_edukasi']:'';
$id_int_kolaborasi = (!empty($rdata['id_int_kolaborasi']) OR @$rdata['id_int_kolaborasi']!='')?@$rdata['id_int_kolaborasi']:'';
$TGL_ASESMEN = (!empty($rdata['TGL_ASESMEN']) OR @$rdata['TGL_ASESMEN']!='')?@$rdata['TGL_ASESMEN']:'';
$id_imp_observasi =  (!empty($rdata['id_imp_observasi']) OR @$rdata['id_imp_observasi']!='')?@$rdata['id_imp_observasi']:'';
$id_imp_terapeutik = (!empty($rdata['id_imp_terapeutik']) OR @$rdata['id_imp_terapeutik']!='')?@$rdata['id_imp_terapeutik']:'';
$id_imp_edukasi =   (!empty($rdata['id_imp_edukasi']) OR @$rdata['id_imp_edukasi']!='')?@$rdata['id_imp_edukasi']:'';
$id_imp_kolaborasi = (!empty($rdata['id_imp_kolaborasi']) OR @$rdata['id_imp_kolaborasi']!='')?@$rdata['id_imp_kolaborasi']:'';
$jam_mulai = (!empty($rdata['jam_mulai']) OR @$rdata['jam_mulai']!='')?@$rdata['jam_mulai']:date('d-m-Y H:i:s');
$jam_selesai = (!empty($rdata['jam_selesai']) OR @$rdata['jam_selesai']!='')?@$rdata['jam_selesai']:'';
$DPJP = (!empty($rdata['DPJP']) OR @$rdata['DPJP']!='')?@$rdata['DPJP']:'';
$IDKAMAR = (!empty($rdata['IDKAMAR']) OR @$rdata['IDKAMAR']!='')?@$rdata['IDKAMAR']:'';
$IDUNIT = (!empty($rdata['IDUNIT']) OR @$rdata['IDUNIT']!='')?@$rdata['IDUNIT']:'';
$CREATED_BY = (!empty($rdata['created_by']) OR @$rdata['created_by']!='')?@$rdata['created_by']:'';

//detail
$ID_DETAIL = (!empty($rdata['ID_DETAIL']) OR @$rdata['ID_DETAIL']!='')?@$rdata['ID_DETAIL']:'';
$ANAMNESIS = (!empty($rdata['ANAMNESIS']) OR @$rdata['ANAMNESIS']!='')?@$rdata['ANAMNESIS']:'';
$AUTO_ANAMNESIS = (!empty($rdata['AUTO_ANAMNESIS']) OR @$rdata['AUTO_ANAMNESIS']!='')?@$rdata['AUTO_ANAMNESIS']:'';
$HETERO_ANAMNESIS = (!empty($rdata['HETERO_ANAMNESIS']) OR @$rdata['HETERO_ANAMNESIS']!='')?@$rdata['HETERO_ANAMNESIS']:'';
$HETERO_ANAMNESIS_DARI = (!empty($rdata['HETERO_ANAMNESIS_DARI']) OR @$rdata['HETERO_ANAMNESIS_DARI']!='')?@$rdata['HETERO_ANAMNESIS_DARI']:'';
$HETERO_ANAMNESIS_HUBUNGAN = (!empty($rdata['HETERO_ANAMNESIS_HUBUNGAN']) OR @$rdata['HETERO_ANAMNESIS_HUBUNGAN']!='')?@$rdata['HETERO_ANAMNESIS_HUBUNGAN']:'';
$CARA_MASUK = (!empty($rdata['CARA_MASUK']) OR @$rdata['CARA_MASUK']!='')?@$rdata['CARA_MASUK']:'1';
$RIWAYAT_PENYAKIT = (!empty($rdata['RIWAYAT_PENYAKIT']) OR @$rdata['RIWAYAT_PENYAKIT']!='')?@$rdata['RIWAYAT_PENYAKIT']:'';
$RIWAYAT_PENGOBATAN = (!empty($rdata['RIWAYAT_PENGOBATAN']) OR @$rdata['RIWAYAT_PENGOBATAN']!='')?@$rdata['RIWAYAT_PENGOBATAN']:'';
$RIWAYAT_ALERGI = (!empty($rdata['RIWAYAT_ALERGI']) OR @$rdata['RIWAYAT_ALERGI']!='')?@$rdata['RIWAYAT_ALERGI']:'';
$NIP_PERAWAT = (!empty($rdata['NIP_PERAWAT']) OR @$rdata['NIP_PERAWAT']!='')?@$rdata['NIP_PERAWAT']:'';
$GCS = (!empty($rdata['GCS']) OR @$rdata['GCS']!='')?@$rdata['GCS']:'';
$TEKANAN_DARAH = (!empty($rdata['TEKANAN_DARAH']) OR @$rdata['TEKANAN_DARAH']!='')?@$rdata['TEKANAN_DARAH']:'';
$TEKANAN_DARAH_DIASTOLE= (!empty($rdata['TEKANAN_DARAH_DIASTOLE']) OR @$rdata['TEKANAN_DARAH_DIASTOLE']!='')?@$rdata['TEKANAN_DARAH_DIASTOLE']:'';
$SPO2 = (!empty($rdata['SPO2']) OR @$rdata['SPO2']!='')?@$rdata['SPO2']:'';
$TINGGI_BADAN = (!empty($rdata['TINGGI_BADAN']) OR @$rdata['TINGGI_BADAN']!='')?@$rdata['TINGGI_BADAN']:'';
$BERAT_BADAN = (!empty($rdata['BERAT_BADAN']) OR @$rdata['BERAT_BADAN']!='')?@$rdata['BERAT_BADAN']:'';
$IMT =  (!empty($rdata['IMT']) OR @$rdata['IMT']!='')?@$rdata['IMT']:'';
$NADI =   (!empty($rdata['NADI']) OR @$rdata['NADI']!='')?@$rdata['NADI']:'';
$SUHU =   (!empty($rdata['SUHU']) OR @$rdata['SUHU']!='')?@$rdata['SUHU']:'';
$PERNAFASAN = (!empty($rdata['PERNAFASAN']) OR @$rdata['PERNAFASAN']!='')?@$rdata['PERNAFASAN']:'';
$GDS = (!empty($rdata['GDS']) OR @$rdata['GDS']!='')?@$rdata['GDS']:'';
$NYERI =   (!empty($rdata['NYERI']) OR @$rdata['NYERI']!='')?@$rdata['NYERI']:'';
$SKALA_NYERI =   (!empty($rdata['SKALA_NYERI']) OR @$rdata['SKALA_NYERI']!='')?@$rdata['SKALA_NYERI']:'';
$SKOR_NYERI =   (!empty($rdata['SKOR_NYERI']) OR @$rdata['SKOR_NYERI']!='')?@$rdata['SKOR_NYERI']:'';
$PEMICU_NYERI =   (!empty($rdata['PEMICU_NYERI']) OR @$rdata['PEMICU_NYERI']!='')?@$rdata['PEMICU_NYERI']:'';
$MENJALAR_NYERI =   (!empty($rdata['MENJALAR_NYERI']) OR @$rdata['MENJALAR_NYERI']!='')?@$rdata['MENJALAR_NYERI']:'';
$KUALITAS_NYERI =   (!empty($rdata['KUALITAS_NYERI']) OR @$rdata['KUALITAS_NYERI']!='')?@$rdata['KUALITAS_NYERI']:'';
$FAKTOR_NYERI =   (!empty($rdata['FAKTOR_NYERI']) OR @$rdata['FAKTOR_NYERI']!='')?@$rdata['FAKTOR_NYERI']:'';
$FREKUENSI_NYERI =   (!empty($rdata['FREKUENSI_NYERI']) OR @$rdata['FREKUENSI_NYERI']!='')?@$rdata['FREKUENSI_NYERI']:'';
$LAMA_NYERI =   (!empty($rdata['LAMA_NYERI']) OR @$rdata['LAMA_NYERI']!='')?@$rdata['LAMA_NYERI']:'';
$LOKASI_NYERI =   (!empty($rdata['LOKASI_NYERI']) OR @$rdata['LOKASI_NYERI']!='')?@$rdata['LOKASI_NYERI']:'';
$SKOR_CPOT =   (!empty($rdata['SKOR_CPOT']) OR @$rdata['SKOR_CPOT']!='')?@$rdata['SKOR_CPOT']:'';
$RESIKO_MALNUTRISI_1 =   (!empty($rdata['RESIKO_MALNUTRISI_1']) OR @$rdata['RESIKO_MALNUTRISI_1']!='')?@$rdata['RESIKO_MALNUTRISI_1']:'';
$RESIKO_MALNUTRISI_2 =   (!empty($rdata['RESIKO_MALNUTRISI_2']) OR @$rdata['RESIKO_MALNUTRISI_2']!='')?@$rdata['RESIKO_MALNUTRISI_2']:'';
$RESIKO_MALNUTRISI_3 =   (!empty($rdata['RESIKO_MALNUTRISI_3']) OR @$rdata['RESIKO_MALNUTRISI_3']!='')?@$rdata['RESIKO_MALNUTRISI_3']:'';
$RESIKO_MALNUTRISI_4 =   (!empty($rdata['RESIKO_MALNUTRISI_4']) OR @$rdata['RESIKO_MALNUTRISI_4']!='')?@$rdata['RESIKO_MALNUTRISI_4']:'';
$RESIKO_MALNUTRISI_PENYAKIT =   (!empty($rdata['RESIKO_MALNUTRISI_PENYAKIT']) OR @$rdata['RESIKO_MALNUTRISI_PENYAKIT']!='')?@$rdata['RESIKO_MALNUTRISI_PENYAKIT']:'';
$RESIKO_MALNUTRISI_SKOR =   (!empty($rdata['RESIKO_MALNUTRISI_SKOR']) OR @$rdata['RESIKO_MALNUTRISI_SKOR']!='')?@$rdata['RESIKO_MALNUTRISI_SKOR']:'';
$LAIN_LAIN =   (!empty($rdata['LAIN_LAIN']) OR @$rdata['LAIN_LAIN']!='')?@$rdata['LAIN_LAIN']:'';
$PEMERIKSAAN_PENUNJANG =   (!empty($rdata['PEMERIKSAAN_PENUNJANG']) OR @$rdata['PEMERIKSAAN_PENUNJANG']!='')?@$rdata['PEMERIKSAAN_PENUNJANG']:'';
$RIWAYAT_OPERASI =   (!empty($rdata['RIWAYAT_OPERASI']) OR @$rdata['RIWAYAT_OPERASI']!='')?@$rdata['RIWAYAT_OPERASI']:'';
$RIWAYAT_RADIOTERAPI =   (!empty($rdata['RIWAYAT_RADIOTERAPI']) OR @$rdata['RIWAYAT_RADIOTERAPI']!='')?@$rdata['RIWAYAT_RADIOTERAPI']:'';
$RIWAYAT_KEMOTERAPI =   (!empty($rdata['RIWAYAT_KEMOTERAPI']) OR @$rdata['RIWAYAT_KEMOTERAPI']!='')?@$rdata['RIWAYAT_KEMOTERAPI']:'';
$NADI_NOTE =   (!empty($rdata['NADI_NOTE']) OR @$rdata['NADI_NOTE']!='')?@$rdata['NADI_NOTE']:'1';
$RESIKO_DEKUBITUS_1 =   (!empty($rdata['RESIKO_DEKUBITUS_1']) OR @$rdata['RESIKO_DEKUBITUS_1']!='')?@$rdata['RESIKO_DEKUBITUS_1']:'';
$RESIKO_DEKUBITUS_2 =   (!empty($rdata['RESIKO_DEKUBITUS_2']) OR @$rdata['RESIKO_DEKUBITUS_2']!='')?@$rdata['RESIKO_DEKUBITUS_2']:'';
$RESIKO_DEKUBITUS_3 =   (!empty($rdata['RESIKO_DEKUBITUS_3']) OR @$rdata['RESIKO_DEKUBITUS_3']!='')?@$rdata['RESIKO_DEKUBITUS_3']:'';
$RESIKO_DEKUBITUS_4 =   (!empty($rdata['RESIKO_DEKUBITUS_4']) OR @$rdata['RESIKO_DEKUBITUS_4']!='')?@$rdata['RESIKO_DEKUBITUS_4']:'';
$RESIKO_DEKUBITUS_5 =   (!empty($rdata['RESIKO_DEKUBITUS_5']) OR @$rdata['RESIKO_DEKUBITUS_5']!='')?@$rdata['RESIKO_DEKUBITUS_5']:'';
$RESIKO_DEKUBITUS_6 =   (!empty($rdata['RESIKO_DEKUBITUS_6']) OR @$rdata['RESIKO_DEKUBITUS_6']!='')?@$rdata['RESIKO_DEKUBITUS_6']:'';
$RESIKO_DEKUBITUS_SKOR =   (!empty($rdata['RESIKO_DEKUBITUS_SKOR']) OR @$rdata['RESIKO_DEKUBITUS_SKOR']!='')?@$rdata['RESIKO_DEKUBITUS_SKOR']:'';
$KORBAN_KEKERASAN =   (!empty($rdata['KORBAN_KEKERASAN']) OR @$rdata['KORBAN_KEKERASAN']!='')?@$rdata['KORBAN_KEKERASAN']:'0';
$PERNAH_RANAP =   (!empty($rdata['PERNAH_RANAP']) OR @$rdata['PERNAH_RANAP']!='')?@$rdata['PERNAH_RANAP']:'0';
$MASALAH_PSIKOLOGIS_1 =   (!empty($rdata['MASALAH_PSIKOLOGIS_1']) OR @$rdata['MASALAH_PSIKOLOGIS_1']!='')?@$rdata['MASALAH_PSIKOLOGIS_1']:'';
$MASALAH_PSIKOLOGIS_2 =   (!empty($rdata['MASALAH_PSIKOLOGIS_2']) OR @$rdata['MASALAH_PSIKOLOGIS_2']!='')?@$rdata['MASALAH_PSIKOLOGIS_2']:'';
$MASALAH_PSIKOLOGIS_3 =   (!empty($rdata['MASALAH_PSIKOLOGIS_3']) OR @$rdata['MASALAH_PSIKOLOGIS_3']!='')?@$rdata['MASALAH_PSIKOLOGIS_3']:'';
$MASALAH_PSIKOLOGIS_4 =   (!empty($rdata['MASALAH_PSIKOLOGIS_4']) OR @$rdata['MASALAH_PSIKOLOGIS_4']!='')?@$rdata['MASALAH_PSIKOLOGIS_4']:'';
$MASALAH_PSIKOLOGIS_5 =   (!empty($rdata['MASALAH_PSIKOLOGIS_5']) OR @$rdata['MASALAH_PSIKOLOGIS_5']!='')?@$rdata['MASALAH_PSIKOLOGIS_5']:'';
$MASALAH_PSIKOLOGIS_6 =   (!empty($rdata['MASALAH_PSIKOLOGIS_6']) OR @$rdata['MASALAH_PSIKOLOGIS_6']!='')?@$rdata['MASALAH_PSIKOLOGIS_6']:'';
$MASALAH_PSIKOLOGIS_7 =   (!empty($rdata['MASALAH_PSIKOLOGIS_7']) OR @$rdata['MASALAH_PSIKOLOGIS_7']!='')?@$rdata['MASALAH_PSIKOLOGIS_7']:'';
$MASALAH_PSIKOLOGIS_8 =   (!empty($rdata['MASALAH_PSIKOLOGIS_8']) OR @$rdata['MASALAH_PSIKOLOGIS_8']!='')?@$rdata['MASALAH_PSIKOLOGIS_8']:'';

$MASALAH_SOSIAL_1 =   (!empty($rdata['MASALAH_SOSIAL_1']) OR @$rdata['MASALAH_SOSIAL_1']!='')?@$rdata['MASALAH_SOSIAL_1']:'';
$MASALAH_SOSIAL_2 =   (!empty($rdata['MASALAH_SOSIAL_2']) OR @$rdata['MASALAH_SOSIAL_2']!='')?@$rdata['MASALAH_SOSIAL_2']:'';
$MASALAH_SOSIAL_3 =   (!empty($rdata['MASALAH_SOSIAL_3']) OR @$rdata['MASALAH_SOSIAL_3']!='')?@$rdata['MASALAH_SOSIAL_3']:'';
$MASALAH_SOSIAL_4 =   (!empty($rdata['MASALAH_SOSIAL_4']) OR @$rdata['MASALAH_SOSIAL_4']!='')?@$rdata['MASALAH_SOSIAL_4']:'';
$MASALAH_SPIRITUAL_1 =   (!empty($rdata['MASALAH_SPIRITUAL_1']) OR @$rdata['MASALAH_SPIRITUAL_1']!='')?@$rdata['MASALAH_SPIRITUAL_1']:'';
$MASALAH_SPIRITUAL_2 =   (!empty($rdata['MASALAH_SPIRITUAL_2']) OR @$rdata['MASALAH_SPIRITUAL_2']!='')?@$rdata['MASALAH_SPIRITUAL_2']:'';
$MASALAH_SPIRITUAL_3 =   (!empty($rdata['MASALAH_SPIRITUAL_3']) OR @$rdata['MASALAH_SPIRITUAL_3']!='')?@$rdata['MASALAH_SPIRITUAL_3']:'';
$MASALAH_SPIRITUAL_4 =   (!empty($rdata['MASALAH_SPIRITUAL_4']) OR @$rdata['MASALAH_SPIRITUAL_4']!='')?@$rdata['MASALAH_SPIRITUAL_4']:'';
$MASALAH_SPIRITUAL_5 =   (!empty($rdata['MASALAH_SPIRITUAL_5']) OR @$rdata['MASALAH_SPIRITUAL_5']!='')?@$rdata['MASALAH_SPIRITUAL_5']:'';
$MASALAH_EKONOMI_1 =   (!empty($rdata['MASALAH_EKONOMI_1']) OR @$rdata['MASALAH_EKONOMI_1']!='')?@$rdata['MASALAH_EKONOMI_1']:'';
$MASALAH_EKONOMI_2 =   (!empty($rdata['MASALAH_EKONOMI_2']) OR @$rdata['MASALAH_EKONOMI_2']!='')?@$rdata['MASALAH_EKONOMI_2']:'';
$MASALAH_BUDAYA_1 =   (!empty($rdata['MASALAH_BUDAYA_1']) OR @$rdata['MASALAH_BUDAYA_1']!='')?@$rdata['MASALAH_BUDAYA_1']:'';
$MASALAH_BUDAYA_2 =   (!empty($rdata['MASALAH_BUDAYA_2']) OR @$rdata['MASALAH_BUDAYA_2']!='')?@$rdata['MASALAH_BUDAYA_2']:''; 

$BREATHING_1 =   (!empty($rdata['BREATHING_1']) OR @$rdata['BREATHING_1']!='')?@$rdata['BREATHING_1']:'';
$BREATHING_2 =   (!empty($rdata['BREATHING_2']) OR @$rdata['BREATHING_2']!='')?@$rdata['BREATHING_2']:'';
$BREATHING_3 =   (!empty($rdata['BREATHING_3']) OR @$rdata['BREATHING_3']!='')?@$rdata['BREATHING_3']:'';
$BREATHING_4 =   (!empty($rdata['BREATHING_4']) OR @$rdata['BREATHING_4']!='')?@$rdata['BREATHING_4']:'';
$BREATHING_5 =   (!empty($rdata['BREATHING_5']) OR @$rdata['BREATHING_5']!='')?@$rdata['BREATHING_5']:'';
$BREATHING_6 =   (!empty($rdata['BREATHING_6']) OR @$rdata['BREATHING_6']!='')?@$rdata['BREATHING_6']:'';
$BREATHING_7 =   (!empty($rdata['BREATHING_7']) OR @$rdata['BREATHING_7']!='')?@$rdata['BREATHING_7']:'';
$BREATHING_8 =   (!empty($rdata['BREATHING_8']) OR @$rdata['BREATHING_8']!='')?@$rdata['BREATHING_8']:'';
$BLOOD_1 =   (!empty($rdata['BLOOD_1']) OR @$rdata['BLOOD_1']!='')?@$rdata['BLOOD_1']:'';
$BLOOD_2 =   (!empty($rdata['BLOOD_2']) OR @$rdata['BLOOD_2']!='')?@$rdata['BLOOD_2']:'';
$BLOOD_3 =   (!empty($rdata['BLOOD_3']) OR @$rdata['BLOOD_3']!='')?@$rdata['BLOOD_3']:'';
$BLOOD_4 =   (!empty($rdata['BLOOD_4']) OR @$rdata['BLOOD_4']!='')?@$rdata['BLOOD_4']:'';
$BLOOD_5 =   (!empty($rdata['BLOOD_5']) OR @$rdata['BLOOD_5']!='')?@$rdata['BLOOD_5']:'';
$BLOOD_6 =   (!empty($rdata['BLOOD_6']) OR @$rdata['BLOOD_6']!='')?@$rdata['BLOOD_6']:'';
$BLOOD_7 =   (!empty($rdata['BLOOD_7']) OR @$rdata['BLOOD_7']!='')?@$rdata['BLOOD_7']:'';
$BLOOD_8 =   (!empty($rdata['BLOOD_8']) OR @$rdata['BLOOD_8']!='')?@$rdata['BLOOD_8']:'';
$BLOOD_9 =   (!empty($rdata['BLOOD_9']) OR @$rdata['BLOOD_9']!='')?@$rdata['BLOOD_9']:'';
$BLOOD_10 =   (!empty($rdata['BLOOD_10']) OR @$rdata['BLOOD_10']!='')?@$rdata['BLOOD_10']:'';
$BLOOD_11 =   (!empty($rdata['BLOOD_11']) OR @$rdata['BLOOD_11']!='')?@$rdata['BLOOD_11']:'';
$BLOOD_12 =   (!empty($rdata['BLOOD_12']) OR @$rdata['BLOOD_12']!='')?@$rdata['BLOOD_12']:'';
$BRAIN_1 =   (!empty($rdata['BRAIN_1']) OR @$rdata['BRAIN_1']!='')?@$rdata['BRAIN_1']:'';
$BRAIN_2 =   (!empty($rdata['BRAIN_2']) OR @$rdata['BRAIN_2']!='')?@$rdata['BRAIN_2']:'';
$BRAIN_3 =   (!empty($rdata['BRAIN_3']) OR @$rdata['BRAIN_3']!='')?@$rdata['BRAIN_3']:'';
$BRAIN_4 =   (!empty($rdata['BRAIN_4']) OR @$rdata['BRAIN_4']!='')?@$rdata['BRAIN_4']:'';
$BRAIN_5 =   (!empty($rdata['BRAIN_5']) OR @$rdata['BRAIN_5']!='')?@$rdata['BRAIN_5']:'';
$BRAIN_6 =   (!empty($rdata['BRAIN_6']) OR @$rdata['BRAIN_6']!='')?@$rdata['BRAIN_6']:'';
$BRAIN_7 =   (!empty($rdata['BRAIN_7']) OR @$rdata['BRAIN_7']!='')?@$rdata['BRAIN_7']:'';
$BRAIN_8 =   (!empty($rdata['BRAIN_8']) OR @$rdata['BRAIN_8']!='')?@$rdata['BRAIN_8']:'';
$BRAIN_9 =   (!empty($rdata['BRAIN_9']) OR @$rdata['BRAIN_9']!='')?@$rdata['BRAIN_9']:'';
$BRAIN_10 =   (!empty($rdata['BRAIN_10']) OR @$rdata['BRAIN_10']!='')?@$rdata['BRAIN_10']:'';
$BRAIN_11 =   (!empty($rdata['BRAIN_11']) OR @$rdata['BRAIN_11']!='')?@$rdata['BRAIN_11']:'';
$BRAIN_12 =   (!empty($rdata['BRAIN_12']) OR @$rdata['BRAIN_12']!='')?@$rdata['BRAIN_12']:'';
$BRAIN_13 =   (!empty($rdata['BRAIN_13']) OR @$rdata['BRAIN_13']!='')?@$rdata['BRAIN_13']:'';
$BRAIN_14 =   (!empty($rdata['BRAIN_14']) OR @$rdata['BRAIN_14']!='')?@$rdata['BRAIN_14']:'';
$BRAIN_15 =   (!empty($rdata['BRAIN_15']) OR @$rdata['BRAIN_15']!='')?@$rdata['BRAIN_15']:'';
$BRAIN_16 =   (!empty($rdata['BRAIN_16']) OR @$rdata['BRAIN_16']!='')?@$rdata['BRAIN_16']:'';
$BRAIN_17 =   (!empty($rdata['BRAIN_17']) OR @$rdata['BRAIN_17']!='')?@$rdata['BRAIN_17']:'';
$BRAIN_18 =   (!empty($rdata['BRAIN_18']) OR @$rdata['BRAIN_18']!='')?@$rdata['BRAIN_18']:'';
$BLADDER_1 =   (!empty($rdata['BLADDER_1']) OR @$rdata['BLADDER_1']!='')?@$rdata['BLADDER_1']:'';
$BLADDER_2 =   (!empty($rdata['BLADDER_2']) OR @$rdata['BLADDER_2']!='')?@$rdata['BLADDER_2']:'';
$BLADDER_3 =   (!empty($rdata['BLADDER_3']) OR @$rdata['BLADDER_3']!='')?@$rdata['BLADDER_3']:'';
$BLADDER_4 =   (!empty($rdata['BLADDER_4']) OR @$rdata['BLADDER_4']!='')?@$rdata['BLADDER_4']:'';
$BLADDER_5 =   (!empty($rdata['BLADDER_5']) OR @$rdata['BLADDER_5']!='')?@$rdata['BLADDER_5']:'';
$BOWEL_1 =   (!empty($rdata['BOWEL_1']) OR @$rdata['BOWEL_1']!='')?@$rdata['BOWEL_1']:'';
$BOWEL_2 =   (!empty($rdata['BOWEL_2']) OR @$rdata['BOWEL_2']!='')?@$rdata['BOWEL_2']:'';
$BOWEL_3 =   (!empty($rdata['BOWEL_3']) OR @$rdata['BOWEL_3']!='')?@$rdata['BOWEL_3']:'';
$BOWEL_4 =   (!empty($rdata['BOWEL_4']) OR @$rdata['BOWEL_4']!='')?@$rdata['BOWEL_4']:'';
$BOWEL_5 =   (!empty($rdata['BOWEL_5']) OR @$rdata['BOWEL_5']!='')?@$rdata['BOWEL_5']:'';
$BOWEL_6 =   (!empty($rdata['BOWEL_6']) OR @$rdata['BOWEL_6']!='')?@$rdata['BOWEL_6']:'';
$BOWEL_7 =   (!empty($rdata['BOWEL_7']) OR @$rdata['BOWEL_7']!='')?@$rdata['BOWEL_7']:'';
$BOWEL_8 =   (!empty($rdata['BOWEL_8']) OR @$rdata['BOWEL_8']!='')?@$rdata['BOWEL_8']:'';
$BOWEL_9 =   (!empty($rdata['BOWEL_9']) OR @$rdata['BOWEL_9']!='')?@$rdata['BOWEL_9']:'';
$BOWEL_10 =   (!empty($rdata['BOWEL_10']) OR @$rdata['BOWEL_10']!='')?@$rdata['BOWEL_10']:'';
$BOWEL_11 =   (!empty($rdata['BOWEL_11']) OR @$rdata['BOWEL_11']!='')?@$rdata['BOWEL_11']:'';
$BOWEL_12 =   (!empty($rdata['BOWEL_12']) OR @$rdata['BOWEL_12']!='')?@$rdata['BOWEL_12']:'';
$BOWEL_13 =   (!empty($rdata['BOWEL_13']) OR @$rdata['BOWEL_13']!='')?@$rdata['BOWEL_13']:'';
$BOWEL_14 =   (!empty($rdata['BOWEL_14']) OR @$rdata['BOWEL_14']!='')?@$rdata['BOWEL_14']:'';
$BOWEL_15 =   (!empty($rdata['BOWEL_15']) OR @$rdata['BOWEL_15']!='')?@$rdata['BOWEL_15']:'';

$BONE_1 =   (!empty($rdata['BONE_1']) OR @$rdata['BONE_1']!='')?@$rdata['BONE_1']:'';
$BONE_2 =   (!empty($rdata['BONE_2']) OR @$rdata['BONE_2']!='')?@$rdata['BONE_2']:'';
$BONE_3 =   (!empty($rdata['BONE_3']) OR @$rdata['BONE_3']!='')?@$rdata['BONE_3']:'';
$BONE_3_1 =   (!empty($rdata['BONE_3_1']) OR @$rdata['BONE_3_1']!='')?@$rdata['BONE_3_1']:'';
$BONE_3_2 =   (!empty($rdata['BONE_3_2']) OR @$rdata['BONE_3_2']!='')?@$rdata['BONE_3_2']:'';
$BONE_3_3 =   (!empty($rdata['BONE_3_3']) OR @$rdata['BONE_3_3']!='')?@$rdata['BONE_3_3']:'';
$BONE_4 =   (!empty($rdata['BONE_4']) OR @$rdata['BONE_4']!='')?@$rdata['BONE_4']:'';
$BONE_5 =   (!empty($rdata['BONE_5']) OR @$rdata['BONE_5']!='')?@$rdata['BONE_5']:'';    
$BONE_6 =   (!empty($rdata['BONE_6']) OR @$rdata['BONE_6']!='')?@$rdata['BONE_6']:'';
$BONE_7 =   (!empty($rdata['BONE_7']) OR @$rdata['BONE_7']!='')?@$rdata['BONE_7']:'';
$BONE_8 =   (!empty($rdata['BONE_8']) OR @$rdata['BONE_8']!='')?@$rdata['BONE_8']:'';
$BONE_9 =   (!empty($rdata['BONE_9']) OR @$rdata['BONE_9']!='')?@$rdata['BONE_9']:'';
$BONE_10 =   (!empty($rdata['BONE_10']) OR @$rdata['BONE_10']!='')?@$rdata['BONE_10']:'';

$ENDOKRIN_1 =   (!empty($rdata['ENDOKRIN_1']) OR @$rdata['ENDOKRIN_1']!='')?@$rdata['ENDOKRIN_1']:'';
$ENDOKRIN_2 =   (!empty($rdata['ENDOKRIN_2']) OR @$rdata['ENDOKRIN_2']!='')?@$rdata['ENDOKRIN_2']:'';
$ENDOKRIN_3 =   (!empty($rdata['ENDOKRIN_3']) OR @$rdata['ENDOKRIN_3']!='')?@$rdata['ENDOKRIN_3']:'';
$ENDOKRIN_4 =   (!empty($rdata['ENDOKRIN_4']) OR @$rdata['ENDOKRIN_4']!='')?@$rdata['ENDOKRIN_4']:'';
$HYGIENE_1 =   (!empty($rdata['HYGIENE_1']) OR @$rdata['HYGIENE_1']!='')?@$rdata['HYGIENE_1']:'';
$HYGIENE_2 =   (!empty($rdata['HYGIENE_2']) OR @$rdata['HYGIENE_2']!='')?@$rdata['HYGIENE_2']:'';
$HYGIENE_3 =   (!empty($rdata['HYGIENE_3']) OR @$rdata['HYGIENE_3']!='')?@$rdata['HYGIENE_3']:'';
$HYGIENE_4 =   (!empty($rdata['HYGIENE_4']) OR @$rdata['HYGIENE_4']!='')?@$rdata['HYGIENE_4']:'';
$HYGIENE_5 =   (!empty($rdata['HYGIENE_5']) OR @$rdata['HYGIENE_5']!='')?@$rdata['HYGIENE_5']:'';
$HYGIENE_6 =   (!empty($rdata['HYGIENE_6']) OR @$rdata['HYGIENE_6']!='')?@$rdata['HYGIENE_6']:'';
$BARTHEL_1 =   (!empty($rdata['BARTHEL_1']) OR @$rdata['BARTHEL_1']!='')?@$rdata['BARTHEL_1']:'Kontinen teratur#10';
$BARTHEL_2 =   (!empty($rdata['BARTHEL_2']) OR @$rdata['BARTHEL_2']!='')?@$rdata['BARTHEL_2']:'Mandiri#10';
$BARTHEL_3 =   (!empty($rdata['BARTHEL_3']) OR @$rdata['BARTHEL_3']!='')?@$rdata['BARTHEL_3']:'Mandiri#5';
$BARTHEL_4 =   (!empty($rdata['BARTHEL_4']) OR @$rdata['BARTHEL_4']!='')?@$rdata['BARTHEL_4']:'Dapat pergi ke toilet#10';
$BARTHEL_5 =   (!empty($rdata['BARTHEL_5']) OR @$rdata['BARTHEL_5']!='')?@$rdata['BARTHEL_5']:'Mandiri#10';
$BARTHEL_6 =   (!empty($rdata['BARTHEL_6']) OR @$rdata['BARTHEL_6']!='')?@$rdata['BARTHEL_6']:'Mandiri#15';
$BARTHEL_7 =   (!empty($rdata['BARTHEL_7']) OR @$rdata['BARTHEL_7']!='')?@$rdata['BARTHEL_7']:'Mandiri#15';
$BARTHEL_8 =   (!empty($rdata['BARTHEL_8']) OR @$rdata['BARTHEL_8']!='')?@$rdata['BARTHEL_8']:'Mandiri#10';
$BARTHEL_9 =   (!empty($rdata['BARTHEL_9']) OR @$rdata['BARTHEL_9']!='')?@$rdata['BARTHEL_9']:'Mandiri#10';
$BARTHEL_10 =   (!empty($rdata['BARTHEL_10']) OR @$rdata['BARTHEL_10']!='')?@$rdata['BARTHEL_10']:'Mandiri#5';
$BARTHEL_SKOR =   (!empty($rdata['BARTHEL_SKOR']) OR @$rdata['BARTHEL_SKOR']!='')?@$rdata['BARTHEL_SKOR']:'100';
$ONTARIOFALL_1 =   (!empty($rdata['ONTARIOFALL_1']) OR @$rdata['ONTARIOFALL_1']!='')?@$rdata['ONTARIOFALL_1']:'';
$ONTARIOFALL_2 =   (!empty($rdata['ONTARIOFALL_2']) OR @$rdata['ONTARIOFALL_2']!='')?@$rdata['ONTARIOFALL_2']:'';
$ONTARIOFALL_3 =   (!empty($rdata['ONTARIOFALL_3']) OR @$rdata['ONTARIOFALL_3']!='')?@$rdata['ONTARIOFALL_3']:'';
$ONTARIOFALL_4 =   (!empty($rdata['ONTARIOFALL_4']) OR @$rdata['ONTARIOFALL_4']!='')?@$rdata['ONTARIOFALL_4']:'';
$ONTARIOFALL_5 =   (!empty($rdata['ONTARIOFALL_5']) OR @$rdata['ONTARIOFALL_5']!='')?@$rdata['ONTARIOFALL_5']:'';
$ONTARIOFALL_6 =   (!empty($rdata['ONTARIOFALL_6']) OR @$rdata['ONTARIOFALL_6']!='')?@$rdata['ONTARIOFALL_6']:'';
$ONTARIOFALL_7 =   (!empty($rdata['ONTARIOFALL_7']) OR @$rdata['ONTARIOFALL_7']!='')?@$rdata['ONTARIOFALL_7']:'';
$ONTARIOFALL_8 =   (!empty($rdata['ONTARIOFALL_8']) OR @$rdata['ONTARIOFALL_8']!='')?@$rdata['ONTARIOFALL_8']:'';
$ONTARIOFALL_9 =   (!empty($rdata['ONTARIOFALL_9']) OR @$rdata['ONTARIOFALL_9']!='')?@$rdata['ONTARIOFALL_9']:'';
$ONTARIOFALL_10 =   (!empty($rdata['ONTARIOFALL_10']) OR @$rdata['ONTARIOFALL_10']!='')?@$rdata['ONTARIOFALL_10']:'';
$ONTARIOFALL_11 =   (!empty($rdata['ONTARIOFALL_11']) OR @$rdata['ONTARIOFALL_11']!='')?@$rdata['ONTARIOFALL_11']:'';
$ONTARIOFALL_MOB_SKOR =   (!empty($rdata['ONTARIOFALL_MOB_SKOR']) OR @$rdata['ONTARIOFALL_MOB_SKOR']!='')?@$rdata['ONTARIOFALL_MOB_SKOR']:'';
$ONTARIOFALL_JATUH_SKOR =   (!empty($rdata['ONTARIOFALL_JATUH_SKOR']) OR @$rdata['ONTARIOFALL_JATUH_SKOR']!='')?@$rdata['ONTARIOFALL_JATUH_SKOR']:'';
$ONTARIOFALL_MENTAL_SKOR =   (!empty($rdata['ONTARIOFALL_MENTAL_SKOR']) OR @$rdata['ONTARIOFALL_MENTAL_SKOR']!='')?@$rdata['ONTARIOFALL_MENTAL_SKOR']:'';
$ONTARIOFALL_SKOR =   (!empty($rdata['ONTARIOFALL_SKOR']) OR @$rdata['ONTARIOFALL_SKOR']!='')?@$rdata['ONTARIOFALL_SKOR']:'';
$KOGNITIF_1 =   (!empty($rdata['KOGNITIF_1']) OR @$rdata['KOGNITIF_1']!='')?@$rdata['KOGNITIF_1']:'';
$KOGNITIF_2 =   (!empty($rdata['KOGNITIF_2']) OR @$rdata['KOGNITIF_2']!='')?@$rdata['KOGNITIF_2']:'';
$KOGNITIF_3 =   (!empty($rdata['KOGNITIF_3']) OR @$rdata['KOGNITIF_3']!='')?@$rdata['KOGNITIF_3']:'';
$KOGNITIF_4 =   (!empty($rdata['KOGNITIF_4']) OR @$rdata['KOGNITIF_4']!='')?@$rdata['KOGNITIF_4']:'';
$KOGNITIF_5 =   (!empty($rdata['KOGNITIF_5']) OR @$rdata['KOGNITIF_5']!='')?@$rdata['KOGNITIF_5']:'';
$KOGNITIF_6 =   (!empty($rdata['KOGNITIF_6']) OR @$rdata['KOGNITIF_6']!='')?@$rdata['KOGNITIF_6']:'';
$KOGNITIF_7 =   (!empty($rdata['KOGNITIF_7']) OR @$rdata['KOGNITIF_7']!='')?@$rdata['KOGNITIF_7']:'';
$KOGNITIF_8 =   (!empty($rdata['KOGNITIF_8']) OR @$rdata['KOGNITIF_8']!='')?@$rdata['KOGNITIF_8']:'';
$KOGNITIF_9 =   (!empty($rdata['KOGNITIF_9']) OR @$rdata['KOGNITIF_9']!='')?@$rdata['KOGNITIF_9']:'';
$KOGNITIF_10 =   (!empty($rdata['KOGNITIF_10']) OR @$rdata['KOGNITIF_10']!='')?@$rdata['KOGNITIF_10']:'';
$KOGNITIF_SKOR =   (!empty($rdata['KOGNITIF_SKOR']) OR @$rdata['KOGNITIF_SKOR']!='')?@$rdata['KOGNITIF_SKOR']:'';
$DEPRESI_1 =   (!empty($rdata['DEPRESI_1']) OR @$rdata['DEPRESI_1']!='')?@$rdata['DEPRESI_1']:'';
$DEPRESI_2 =   (!empty($rdata['DEPRESI_2']) OR @$rdata['DEPRESI_2']!='')?@$rdata['DEPRESI_2']:'';
$DEPRESI_3 =   (!empty($rdata['DEPRESI_3']) OR @$rdata['DEPRESI_3']!='')?@$rdata['DEPRESI_3']:'';
$DEPRESI_4 =   (!empty($rdata['DEPRESI_4']) OR @$rdata['DEPRESI_4']!='')?@$rdata['DEPRESI_4']:'';
$DEPRESI_5 =   (!empty($rdata['DEPRESI_5']) OR @$rdata['DEPRESI_5']!='')?@$rdata['DEPRESI_5']:'';
$DEPRESI_6 =   (!empty($rdata['DEPRESI_6']) OR @$rdata['DEPRESI_6']!='')?@$rdata['DEPRESI_6']:'';
$DEPRESI_7 =   (!empty($rdata['DEPRESI_7']) OR @$rdata['DEPRESI_7']!='')?@$rdata['DEPRESI_7']:'';
$DEPRESI_8 =   (!empty($rdata['DEPRESI_8']) OR @$rdata['DEPRESI_8']!='')?@$rdata['DEPRESI_8']:'';
$DEPRESI_9 =   (!empty($rdata['DEPRESI_9']) OR @$rdata['DEPRESI_9']!='')?@$rdata['DEPRESI_9']:'';
$DEPRESI_10 =   (!empty($rdata['DEPRESI_10']) OR @$rdata['DEPRESI_10']!='')?@$rdata['DEPRESI_10']:'';
$DEPRESI_11 =   (!empty($rdata['DEPRESI_11']) OR @$rdata['DEPRESI_11']!='')?@$rdata['DEPRESI_11']:'';
$DEPRESI_12 =   (!empty($rdata['DEPRESI_12']) OR @$rdata['DEPRESI_12']!='')?@$rdata['DEPRESI_12']:'';
$DEPRESI_13 =   (!empty($rdata['DEPRESI_13']) OR @$rdata['DEPRESI_13']!='')?@$rdata['DEPRESI_13']:'';
$DEPRESI_14 =   (!empty($rdata['DEPRESI_14']) OR @$rdata['DEPRESI_14']!='')?@$rdata['DEPRESI_14']:'';
$DEPRESI_15 =   (!empty($rdata['DEPRESI_15']) OR @$rdata['DEPRESI_15']!='')?@$rdata['DEPRESI_15']:'';
$DEPRESI_SKOR =   (!empty($rdata['DEPRESI_SKOR']) OR @$rdata['DEPRESI_SKOR']!='')?@$rdata['DEPRESI_SKOR']:'';

$RISIKO_INFEKSIUS =   (!empty($rdata['RISIKO_INFEKSIUS']) OR @$rdata['RISIKO_INFEKSIUS']!='')?@$rdata['RISIKO_INFEKSIUS']:'';
$RESTRAIN_1 =   (!empty($rdata['RESTRAIN_1']) OR @$rdata['RESTRAIN_1']!='')?@$rdata['RESTRAIN_1']:'';
$RESTRAIN_2 =   (!empty($rdata['RESTRAIN_2']) OR @$rdata['RESTRAIN_2']!='')?@$rdata['RESTRAIN_2']:'';
$RESTRAIN_3 =   (!empty($rdata['RESTRAIN_3']) OR @$rdata['RESTRAIN_3']!='')?@$rdata['RESTRAIN_3']:'';
$RESTRAIN_3_YA =   (!empty($rdata['RESTRAIN_3_YA']) OR @$rdata['RESTRAIN_3_YA']!='')?@$rdata['RESTRAIN_3_YA']:'';
$RESTRAIN_4 =   (!empty($rdata['RESTRAIN_4']) OR @$rdata['RESTRAIN_4']!='')?@$rdata['RESTRAIN_4']:'';
$RESTRAIN_5 =   (!empty($rdata['RESTRAIN_5']) OR @$rdata['RESTRAIN_5']!='')?@$rdata['RESTRAIN_5']:'';
$EWS_1 =   (!empty($rdata['EWS_1']) OR @$rdata['EWS_1']!='')?@$rdata['EWS_1']:'';
$EWS_2 =   (!empty($rdata['EWS_2']) OR @$rdata['EWS_2']!='')?@$rdata['EWS_2']:'';
$EWS_3 =   (!empty($rdata['EWS_3']) OR @$rdata['EWS_3']!='')?@$rdata['EWS_3']:'';
$EWS_4 =   (!empty($rdata['EWS_4']) OR @$rdata['EWS_4']!='')?@$rdata['EWS_4']:'';
$EWS_5 =   (!empty($rdata['EWS_5']) OR @$rdata['EWS_5']!='')?@$rdata['EWS_5']:'';
$EWS_6 =   (!empty($rdata['EWS_6']) OR @$rdata['EWS_6']!='')?@$rdata['EWS_6']:'';
$EWS_7 =   (!empty($rdata['EWS_7']) OR @$rdata['EWS_7']!='')?@$rdata['EWS_7']:'';
$EWS_SKOR =   (!empty($rdata['EWS_SKOR']) OR @$rdata['EWS_SKOR']!='')?@$rdata['EWS_SKOR']:'';
$DISCPLAN_1 =   (!empty($rdata['DISCPLAN_1']) OR @$rdata['DISCPLAN_1']!='')?@$rdata['DISCPLAN_1']:'';
$DISCPLAN_2 =   (!empty($rdata['DISCPLAN_2']) OR @$rdata['DISCPLAN_2']!='')?@$rdata['DISCPLAN_2']:'';
$DISCPLAN_3 =   (!empty($rdata['DISCPLAN_3']) OR @$rdata['DISCPLAN_3']!='')?@$rdata['DISCPLAN_3']:'';
$DISCPLAN_4 =   (!empty($rdata['DISCPLAN_4']) OR @$rdata['DISCPLAN_4']!='')?@$rdata['DISCPLAN_4']:'';
$DISCPLAN_5 =   (!empty($rdata['DISCPLAN_5']) OR @$rdata['DISCPLAN_5']!='')?@$rdata['DISCPLAN_5']:'';
$EDUKASI_1 =   (!empty($rdata['EDUKASI_1']) OR @$rdata['EDUKASI_1']!='')?@$rdata['EDUKASI_1']:'0';
$EDUKASI_2 =   (!empty($rdata['EDUKASI_2']) OR @$rdata['EDUKASI_2']!='')?@$rdata['EDUKASI_2']:'';
$EDUKASI_3 =   (!empty($rdata['EDUKASI_3']) OR @$rdata['EDUKASI_3']!='')?@$rdata['EDUKASI_3']:'1';
$EDUKASI_4 =   (!empty($rdata['EDUKASI_4']) OR @$rdata['EDUKASI_4']!='')?@$rdata['EDUKASI_4']:'0';
$EDUKASI_5 =   (!empty($rdata['EDUKASI_5']) OR @$rdata['EDUKASI_5']!='')?@$rdata['EDUKASI_5']:'0';
$EDUKASI_6 =   (!empty($rdata['EDUKASI_6']) OR @$rdata['EDUKASI_6']!='')?@$rdata['EDUKASI_6']:'';
$EDUKASI_7 =   (!empty($rdata['EDUKASI_7']) OR @$rdata['EDUKASI_7']!='')?@$rdata['EDUKASI_7']:'';
$EDUKASI_8 =   (!empty($rdata['EDUKASI_8']) OR @$rdata['EDUKASI_8']!='')?@$rdata['EDUKASI_8']:'';
$EDUKASI_9 =   (!empty($rdata['EDUKASI_9']) OR @$rdata['EDUKASI_9']!='')?@$rdata['EDUKASI_9']:'';
$EDUKASI_10 =   (!empty($rdata['EDUKASI_10']) OR @$rdata['EDUKASI_10']!='')?@$rdata['EDUKASI_10']:'';
$BAHASA_DAERAH =   (!empty($rdata['BAHASA_DAERAH']) OR @$rdata['BAHASA_DAERAH']!='')?@$rdata['BAHASA_DAERAH']:'';
$BAHASA_LAIN =   (!empty($rdata['BAHASA_LAIN']) OR @$rdata['BAHASA_LAIN']!='')?@$rdata['BAHASA_LAIN']:'';
$NAMA_PENERIMA_EDUKASI =   (!empty($rdata['NAMA_PENERIMA_EDUKASI']) OR @$rdata['NAMA_PENERIMA_EDUKASI']!='')?@$rdata['NAMA_PENERIMA_EDUKASI']:'';
$TTD_PASIEN_KELUARGA =   (!empty($rdata['TTD_PASIEN_KELUARGA']) OR @$rdata['TTD_PASIEN_KELUARGA']!='')?@$rdata['TTD_PASIEN_KELUARGA']:'';
$TGL_DPJP =   (!empty($rdata['TGL_DPJP']) OR @$rdata['TGL_DPJP']!='')?@$rdata['TGL_DPJP']:date('d-m-Y H:i:s');
$ASAL_MASUK =   (!empty($rdata['ASAL_MASUK']) OR @$rdata['ASAL_MASUK']!='')?@$rdata['ASAL_MASUK']:'2';
$IDRESEP =   (!empty($rdata['IDRESEP']) OR @$rdata['IDRESEP']!='')?@$rdata['IDRESEP']:'';
$IDRESEP_RACIKAN =   (!empty($rdata['IDRESEP_RACIKAN']) OR @$rdata['IDRESEP_RACIKAN']!='')?@$rdata['IDRESEP_RACIKAN']:'';
$PENUNJANG_RADIOLOGI = (!empty($rdata['PENUNJANG_RADIOLOGI']) OR @$rdata['PENUNJANG_RADIOLOGI']!='')?@$rdata['PENUNJANG_RADIOLOGI']:'';
$PENUNJANG_ECG = (!empty($rdata['PENUNJANG_ECG']) OR @$rdata['PENUNJANG_ECG']!='')?@$rdata['PENUNJANG_ECG']:'';
?>		
<div class="text-right pb-1">
<?php
if ($total_rows  > 0 ) { $url_print = 'print_asperawat_geriatri'; ?>
<a href="<?=base_url()?>rawatinap/<?=$url_print?>?idp=<?php echo $idxpasien; ?>&idx=<?=$idxdaftar?>&print=ok" target="_blank">
	<?=btn_print_small('btncetak','Cetak Asesmen Ini')?> </a>

<?php } ?>
</div>   
	
     <form method="post" name="myform" id="myform" action="<?=base_url()?>rawatinap/save_asperawat_geriatri">
     <?=hidden_('txtidxdaftar',$idxdaftar)?>
		<?=hidden_('txtidxpasien',$idxpasien)?>
     <?=hidden_('txtID', $id_diagnosakep)?>
		<?=hidden_('txtid_detail',$ID_DETAIL)?>
		<?=hidden_('txtkode_rm',$koderm)?> 
		<?=hidden_('txtidkamar',$idkamar)?> 
    <?=hidden_('txtnott',$nott)?> 
    <?=hidden_('txtida',$ida)?>
    
    
  <?php
    include (APPPATH."Views/ranap/forms/fasperawat_ranap_geriatri.php");
    include (APPPATH."Views/ranap/forms/inc.button_save_asperawat.php");
  ?>
 
 </form>


            
    </div>
  </div>
</section>
<?= $this->endSection() ?>
<?= $this->section('add_script') ?>
<script src="<?=PLUGIN_URL?>ckeditor/ckeditor.js"></script>
<link rel="stylesheet" href="<?=PLUGIN_URL?>bs-multiselect/css/bootstrap-multiselect.css" type="text/css">
<script type="text/javascript" src="<?=PLUGIN_URL?>bs-multiselect/js/bootstrap-multiselect.js"></script>
<link href="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.css" rel="stylesheet" type="text/css">

<script src="<?=PLUGIN_URL?>jquery-ui/jquery-ui-timepicker-addon.min.js"></script> 
<script type="text/javascript" src="<?=PLUGIN_URL?>moment/moment-timezone-with-data.min.js"></script>
<script type="text/javascript">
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

  $('#txtgcs, #txtbrain1').on('input change', function () {
    let gcsVal = $('#txtgcs').val();
    let brainVal = $('#txtbrain1').val();

    if ($(this).attr('id') === 'txtgcs') {
        if (brainVal !== gcsVal) {
            $('#txtbrain1').val(gcsVal);
        }
    } else {
        if (gcsVal !== brainVal) {
            $('#txtgcs').val(brainVal);
        }
    }
});

  $( "#txttgl_asesmen,#txttgl_lapor_dpjp" ).datetimepicker({
changeMonth: true,
changeYear: true,
yearRange: "-2:+1",
dateFormat: "yy-mm-dd",
timeFormat: "HH:mm"
});

	
$("#txtbb, #txttb").on('input',function() {
    
    var weight = parseInt($('#txtbb').val(), 10);
    var height = parseInt($('#txttb').val(), 10);
    var bmi = weight / (height / 100 * height / 100);
	
    $('#txtimt').val(isNaN(bmi) ? '' : (bmi).toFixed(2));
});
/* s: nyeri */
<?php if ($NYERI==1) { ?>
$('div#adanyeri').show();	
<?php }  else {
?>
$('div#adanyeri').hide();
<?php } ?>
$('input:radio[name=selnyeri]').change(function(event){
 	event.preventDefault();
 	var val = $('input:radio[name=selnyeri]:checked'); 
     if (val.val()==1) {
     	$('div#adanyeri').show();
     	$('#selskor_nyeri,#selskala_nyeri').addClass('required');
	   } else {
     	$('div#adanyeri').hide();
     	$('#selskor_nyeri').removeClass('required').val('');
		  $('#selskala_nyeri').removeClass('required').removeAttr('checked');
     }

 }); 
/* e: nyeri */	
$('#selobat').multiselect({
            includeSelectAllOption: true,
            enableCaseInsensitiveFiltering: true,
			 enableClickableOptGroups: true,
			filterPlaceholder: 'Cari...'
        });
	<?php if ($id_diagnosakep!='') { ?>

	var data = '<?=$IDRESEP?>';
        var valArr = data.split(",");
        var i = 0, size = valArr.length;
        for (i; i < size; i++) {
            $('#selobat').multiselect('select', valArr[i]);
       }
	<?php } ?>   
			
 $('#selobat1').multiselect({
            includeSelectAllOption: true,
            enableCaseInsensitiveFiltering: true,
			 enableClickableOptGroups: true,
			filterPlaceholder: 'Cari...'
        });
	<?php if ($id_diagnosakep!='') { ?>

	var data = '<?=$IDRESEP_RACIKAN?>';
        var valArr = data.split(",");
        var i = 0, size = valArr.length;
        for (i; i < size; i++) {
            $('#selobat1').multiselect('select', valArr[i]);
       }
	<?php } ?>   
/* s: askep script */
 var oTable = $('#listdata_askep').DataTable({
    paging: false,
    scrollY: '300px', 
    scrollCollapse: true,
    responsive: true,
    autoWidth: false
});

 $checks = $("input#askep_diagnosis");
	 $("input#askep_diagnosis").on('change',function(){
	  var idstring2 = new Array();
        $("input#askep_diagnosis:checked").each(function() {
          idstring2.push($(this).val());
        });
		var idstring3 = idstring2.join("#");	
	   $.get('<?=base_url()?>ajaxload/askep2_1',{iddiagnosis:idstring3,load_penyebab:'true'},function(data){
		  $('#penyebabpilih').html(data);
      
		})
		$.get('<?=base_url()?>ajaxload/askep2_1',{iddiagnosis:idstring3,load_gejala:'true'},function(data){
		  $('#gejalapilih').html(data);
	  })
		
		$.get('<?=base_url()?>ajaxload/askep2_1',{iddiagnosis:idstring3,load_luaran:'true'},function(data){
		  $('#luaranpilih').html(data);
	  })
		 
		$.get('<?=base_url()?>ajaxload/askep2_1',{iddiagnosis:idstring3,load_kriteriahasil:'true'},function(data){
		  $('#kriteriahasilpilih').html(data);
	  }) 
		 
		$.get('<?=base_url()?>ajaxload/askep2_1',{iddiagnosis:idstring3,load_int_observasi:'true'},function(data){
		  $('#int_observasipilih').html(data);
	  }) 
		 
		$.get('<?=base_url()?>ajaxload/askep2_1',{iddiagnosis:idstring3,load_int_terapeutik:'true'},function(data){
		  $('#int_terapeutikpilih').html(data);
	  }) 
		 
		$.get('<?=base_url()?>ajaxload/askep2_1',{iddiagnosis:idstring3,load_int_edukasi:'true'},function(data){
		  $('#int_edukasipilih').html(data);
	  }) 
		 
		$.get('<?=base_url()?>ajaxload/askep2_1',{iddiagnosis:idstring3,load_int_kolaborasi:'true'},function(data){
		  $('#int_kolaborasipilih').html(data);
	  })  
		 
		$.get('<?=base_url()?>ajaxload/askep2_1',{iddiagnosis:idstring3,load_imp_observasi:'true'},function(data){
		  $('#imp_observasipilih').html(data);
	  }) 
		 
		$.get('<?=base_url()?>ajaxload/askep2_1',{iddiagnosis:idstring3,load_imp_terapeutik:'true'},function(data){
		  $('#imp_terapeutikpilih').html(data);
	  }) 
		 
		$.get('<?=base_url()?>ajaxload/askep2_1',{iddiagnosis:idstring3,load_imp_edukasi:'true'},function(data){
		  $('#imp_edukasipilih').html(data);
	  }) 
		 
		$.get('<?=base_url()?>ajaxload/askep2_1',{iddiagnosis:idstring3,load_imp_kolaborasi:'true'},function(data){
		  $('#imp_kolaborasipilih').html(data);
	  })   
		 
  });

	/* e: sdki script */  

<?php
 /* validate for radio ya / tidak with text */
$_arrcek_ya = array("#txtpernah_ranap"=>"selpernah_ranap","#txtriwayat_operasi"=>"selriwayat_operasi","#txtalergi"=>"selalergi","#txtpsi7"=>"selpsi7",
"#txtbreathing3"=>"selbreathing3","#txtbreathing4"=>"selbreathing4","#txtbreathing7"=>"selbreathing7","#txtblood12"=>"selblood12",
"#txtbrain5"=>"selbrain5","#txtbrain6"=>"selbrain6","#txtbrain7"=>"selbrain7","#txtbrain8"=>"selbrain8","#txtbrain17"=>"selbrain17","#txtbrain18"=>"selbrain18",
"#txtbladder1"=>"selbladder1","#txtbladder2"=>"selbladder2","#txtbowel6"=>"selbowel6","#txtbowel12"=>"selbowel12","#txtbowel14"=>"selbowel14",
"#txtbowel15"=>"selbowel15","#txtmenjalar_nyeri"=>"selmenjalar_nyeri","#txtrestrain4"=>"selrestrain4","#txtrestrain5"=>"selrestrain5","#txtedukasi1"=>"seledukasi1");
foreach ($_arrcek_ya as $idtext => $kelasnya ) {
?>
$('input#<?=$kelasnya?>').on('click',function(){
var val = $('input#<?=$kelasnya?>:checked');
if (val.val()=='1') {
    $('<?=$idtext?>').addClass('required');
    } else {
    $('<?=$idtext?>').removeClass('required');
    }
});
<?php  
} ?>		
/* e : radio with text */	
	
<?php
/* s: validate for radio  with text */
$_arrcek_ya = array("#txtmasalah_spiritual2"=>"selmasalah_spiritual2#2","#txtbreathing6"=>"selbreathing6#2","#txtblood2"=>"selblood2#3","#txtedukasi8"=>"seledukasi8#7");
foreach ($_arrcek_ya as $idtext => $kelasnya ) {
	$_kelasnya = explode('#',$kelasnya)
?>
$('input#<?=$_kelasnya[0]?>').on('click',function(){
var val = $('input#<?=$_kelasnya[0]?>:checked');
if (val.val()=='<?=$_kelasnya[1]?>') {
    $('<?=$idtext?>').addClass('required');
    } else {
    $('<?=$idtext?>').removeClass('required');
    }
});
<?php  
} ?>		
/* e : radio with text */		
	
<?php
/* s: validate for checkbox with Lain-lain */
$_arrcek_lain = array("#txtselmasalah_ekonomi1"=>"selmasalah_ekonomi1","#txtselbreathing1"=>"selbreathing1","#txtselbreathing2"=>"selbreathing2",
"#txtselbrain2"=>"selbrain2","#txtselbrain3"=>"selbrain3","#txtselbrain4"=>"selbrain4","#txtselbrain10"=>"selbrain10","#txtselbowel4"=>"selbowel4",
"#txtselbowel7"=>"selbowel7","#txtselbowel8"=>"selbowel8","#txtselbowel9"=>"selbowel9","#txtselbowel10"=>"selbowel10","#txtseldiagkhusus"=>"seldiagkhusus",
"#txtseldisc5"=>"seldisc5","#txtbahasa_lain"=>"selbahasa","#txtseledukasi6"=>"seledukasi6","#txtseledukasi7"=>"seledukasi7","#txtseledukasi9"=>"seledukasi9","#txtseledukasi10"=>"seledukasi10");

foreach ($_arrcek_lain as $idtext => $kelasnya ) {
?>
$('input#<?=$kelasnya?>[value="Lain-lain"]').change(function() {
      if ($(this).is(':checked')) {
        $('<?=$idtext?>').addClass('required');
      } else {
        $('<?=$idtext?>').removeClass('required');
      }
    });
<?php  
} ?>	
 /* e: validate for checkbox with Lain-lain */

 $('#myform').validate({
ignore: [],
debug : false,
rules: {
        txtkeluhan_utama: { 
          required: function(){CKEDITOR.instances.txtkeluhan_utama.updateElement();}
        },
	 			txtriwayat_penyakit: { 
          required: function(){CKEDITOR.instances.txtriwayat_penyakit.updateElement();}
        },
				txtriwayat_obat: { 
          required: function(){CKEDITOR.instances.txtriwayat_obat.updateElement();}
        }
				
},
messages : {
txtkeluhan_utama: { required: "Harus Diisi"},
txtriwayat_penyakit: { required: "Harus Diisi"},
txtriwayat_obat: { required: "Harus Diisi"}
},
errorPlacement: function(error, element) 
  {
    if (element.attr("name")=="txtkeluhan_utama" && element.attr("name")=="txtriwayat_penyakit" && element.attr("name")=="txtriwayat_obat") 
      {
        error.insertBefore("textarea.ckeditor");
      } else {
      error.insertAfter(element);
    }

    if ( element.prop( "type" ) == "checkbox" || element.prop( "type" ) == "radio") {
      error.insertAfter( element.closest( ".form-group" ) );
    } else {
        error.insertAfter( element );
    }
	}
})

<?php include (APPPATH."Views/ranap/forms/inc.script_btn_hasil.php"); ?>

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