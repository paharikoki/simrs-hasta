<?php

namespace App\Libraries;

use App\Helpers\BpjsHelper;
use App\Models\Table\DiagnosaModel;

class Lbpjs_vclaim
{
	protected $bridge, $db, $helper;
	public function __construct()
	{
		$this->bridge = new Lbridgevclaim();
		$this->db = db_connect();
		$this->helper = new BpjsHelper();
	}

	// SEP
	public function save_sep($noKartu, $tglSep, $jnsPelayanan, $klsRawatHak, $naikKelas, $klsRawatNaik, $pembiayaan, $penanggungJawab, $noMR, $asalRujukan, $tglRujukan, $noRujukan, $ppkRujukan, $catatan, $diagAwal, $poliTujuan, $poliEksekutif, $cob, $katarak, $lakaLantas, $noLP, $tglKejadian, $keterangan, $suplesi, $noSepSuplesi, $kdPropinsi, $kdKabupaten, $kdKecamatan, $tujuanKunj, $flagProcedure, $kdPenunjang, $assesmentPel, $noSurat, $kodeDPJP, $dpjpLayan, $noTelp, $umur)
	{
		try {
			$now = date('Y-m-d');
			if ($umur > 17 && $jnsPelayanan == '2' && $poliTujuan != 'IGD') {
				$response = $this->bridge->cekFingerPrint($noKartu, $now);
				$cekFinger = json_decode($response['response'], true);
				if ($response['code'] != '200') {
					throw new \Exception($response['response']);
				}
				if ($cekFinger['kode'] == '0') {
					throw new \Exception($cekFinger['status']);
				}
			}
			$norujukigd = $this->helper->generateRujukanIgd();
			$data = [
				'noKartu' => $noKartu,
				'tglSep' => $tglSep,
				'ppkPelayanan' => KODE_BPJS,
				'jnsPelayanan' => $jnsPelayanan,
				'klsRawat' => [
					'klsRawatHak' => $klsRawatHak,
					'klsRawatNaik' => $jnsPelayanan == '1' ? ($naikKelas == '1' ? $klsRawatNaik : '') : '',
					'pembiayaan' => $jnsPelayanan == '1' ? ($naikKelas == '1' ? $pembiayaan : '') : '',
					'penanggungJawab' => $jnsPelayanan == '1' ? ($naikKelas == 1 ? $penanggungJawab : '') : ''
				],
				'noMR' => $noMR,
				'rujukan' => [
					'asalRujukan' => $poliTujuan == 'IGD' ? '2' : $asalRujukan,
					'tglRujukan' => $poliTujuan == 'IGD' ? $tglSep : $tglRujukan,
					'noRujukan' => $poliTujuan == 'IGD' ? ($jnsPelayanan == '1' ? $norujukigd : '') : $noRujukan,
					'ppkRujukan' => $poliTujuan == 'IGD' ? KODE_BPJS : $ppkRujukan,
				],
				'catatan' => $catatan,
				'diagAwal' => $diagAwal,
				'poli' => [
					'tujuan' => $jnsPelayanan == '1' ? '' : $poliTujuan,
					'eksekutif' => $poliEksekutif // 0
				],
				'cob' => [
					'cob' => $cob // 0
				],
				'katarak' => [
					'katarak' => $katarak // 0
				],
				'jaminan' => [
					'lakaLantas' => $lakaLantas, // 0
					'noLP' => $noLP,
					'penjamin' => [
						'tglKejadian' => $tglKejadian,
						'keterangan' => $keterangan,
						'suplesi' => [
							'suplesi' => $suplesi, // 0
							'noSepSuplesi' => $noSepSuplesi,
							'lokasiLaka' => [
								'kdPropinsi' => $kdPropinsi,
								'kdKabupaten' => $kdKabupaten,
								'kdKecamatan' => $kdKecamatan
							]
						]
					]
				],
				'tujuanKunj' => $jnsPelayanan == '1' ? '0' : ($noSurat != '' ? '2' : $tujuanKunj), // 0
				// 'tujuanKunj' => $jnsPelayanan == '1' ? '' : $tujuanKunj, // 0
				'flagProcedure' => $flagProcedure == '0' ? '0' : $flagProcedure,
				'kdPenunjang' => $tujuanKunj == '0' ? '' : $kdPenunjang,
				'assesmentPel' => $jnsPelayanan == '1' ? '' : ($tujuanKunj == '0' || $tujuanKunj == '2' ? ($noSurat != '' ? '2' : $assesmentPel) : ''),
				// $assesmentPel,
				'skdp' => [
					'noSurat' => $noSurat,
					'kodeDPJP' => $noSurat != '' ? $kodeDPJP : ''
				],
				'dpjpLayan' => $jnsPelayanan == '1' ? '' : $dpjpLayan,
				'noTelp' => $noTelp,
				'user' => session()->get('nama')
			];
			// 	print_r(json_encode($data, JSON_PRETTY_PRINT));
			// exit();
			$bridge = new Lbridgevclaim();
			$response = $bridge->createSep($data);
			$save = json_decode($response['response'], true);
			$this->writeVclaimLog('SEP/2.0/insert', 'SAVE', ['request' => ['t_sep' => $data]], $response, [
				'NO_SEP' => $save['sep']['noSep'] ?? $save['noSep'] ?? null,
				'NO_KARTU' => $noKartu,
				'NO_RUJUKAN' => $poliTujuan == 'IGD' ? null : $noRujukan,
				'NO_SURAT_KONTROL' => $noSurat ?: null,
			]);

			if ($response['code'] != '200') {
				throw new \Exception($response['response']);
			}
			return [
				'status' => true,
				'message' => 'SEP berhasil disimpan',
				'data' => $save
			];
		} catch (\Exception $e) {
			return [
				'status' => false,
				'message' => $e->getMessage()
			];
		}
	}

	public function update_sep($noSep, $jnsPelayanan, $klsRawatHak, $naikKelas, $klsRawatNaik, $pembiayaan, $penanggungJawab, $noMR, $catatan, $diagAwal, $poliTujuan, $poliEksekutif, $cob, $katarak, $lakaLantas, $tglKejadian, $keterangan, $suplesi, $noSepSuplesi, $kdPropinsi, $kdKabupaten, $kdKecamatan, $dpjpLayan, $noTelp)
	{
		try {
			$data = [
				'noSep' => $noSep,
				'klsRawat' => [
					'klsRawatHak' => $klsRawatHak,
					'klsRawatNaik' => $jnsPelayanan == '1' ? ($naikKelas == '1' ? $klsRawatNaik : '') : '',
					'pembiayaan' => $jnsPelayanan == '1' ? ($naikKelas == '1' ? $pembiayaan : '') : '',
					'penanggungJawab' => $jnsPelayanan == '1' ? ($naikKelas == 1 ? $penanggungJawab : '') : ''
				],
				'noMR' => $noMR,
				'catatan' => $catatan,
				'diagAwal' => $diagAwal,
				'poli' => [
					'tujuan' => $jnsPelayanan == '1' ? '' : $poliTujuan,
					'eksekutif' => $poliEksekutif // 0
				],
				'cob' => [
					'cob' => $cob // 0
				],
				'katarak' => [
					'katarak' => $katarak // 0
				],
				'jaminan' => [
					'lakaLantas' => $lakaLantas, // 0
					'penjamin' => [
						'tglKejadian' => $tglKejadian,
						'keterangan' => $keterangan,
						'suplesi' => [
							'suplesi' => $suplesi, // 0
							'noSepSuplesi' => $noSepSuplesi,
							'lokasiLaka' => [
								'kdPropinsi' => $kdPropinsi,
								'kdKabupaten' => $kdKabupaten,
								'kdKecamatan' => $kdKecamatan
							]
						]
					]
				],
				'dpjpLayan' => $jnsPelayanan == '1' ? '' : $dpjpLayan,
				'noTelp' => $noTelp,
				'user' => session()->get('nama')
			];
			$response = $this->bridge->updateSep($data);
			$update = json_decode($response['response'], true);
			$this->writeVclaimLog('SEP/2.0/update', 'UPDATE', ['request' => ['t_sep' => $data]], $response, [
				'NO_SEP' => $noSep,
			]);
			if ($response['code'] != '200') {
				throw new \Exception($response['response']);
			}
			return [
				'status' => true,
				'message' => 'SEP berhasil diubah',
				'data' => $update
			];
		} catch (\Exception $e) {
			return [
				'status' => false,
				'message' => $e->getMessage()
			];
		}
	}

	public function delete_sep($sep)
	{
		try {
			$data = [
				'noSep' => $sep,
				'user' => session()->get('nama'),
			];
			$response = $this->bridge->deleteSep($data);
			$delete = json_decode($response['response'], true);
			$this->writeVclaimLog('SEP/2.0/delete', 'DELETE', ['request' => ['t_sep' => $data]], $response, [
				'NO_SEP' => $sep,
			]);
			if ($response['code'] != '200') {
				throw new \Exception($response['response']);
			}
			return [
				'status' => true,
				'message' => 'SEP berhasil dihapus',
				'data' => $delete
			];
		} catch (\Exception $e) {
			return [
				'status' => false,
				'message' => $e->getMessage()
			];
		}
	}

	public function sep_peserta($sep)
	{
		$response = $this->bridge->sepBySep($sep);
		if ($response['code'] == 200) {
			$response['response'] = json_decode($response['response'], true);
			$bridge = new Lbridgevclaim();
			$peserta = $bridge->pesertaByNoKartu($response['response']['peserta']['noKartu'], $response['response']['tglSep']);
			if ($peserta['code'] == 200) {
				$peserta = json_decode($peserta['response'], true);
				$response['response']['tambahan']['peserta'] = array(
					'nik' => $peserta['peserta']['nik'],
					'tglTMT' => $peserta['peserta']['tglTMT'],
					'tglTAT' => $peserta['peserta']['tglTAT'],
					'status' => $peserta['peserta']['statusPeserta']['keterangan'],
					'noTelepon' => $peserta['peserta']['mr']['noTelepon'],
					'kdProvider' => $peserta['peserta']['provUmum']['kdProvider'],
					'nmProvider' => $peserta['peserta']['provUmum']['nmProvider']
				);
			}
		}
		return $response;
	}
	// End SEP

	// Rujukan
	public function save_rujukan($noSep, $tglRujukan, $tglRencanaKunjungan, $ppkDirujuk, $jnsPelayanan, $catatan, $diagRujukan, $tipeRujukan, $poliRujukan)
	{
		$data = array(
			"noSep" => $noSep,
			"tglRujukan" => $tglRujukan,
			"tglRencanaKunjungan" => $tglRencanaKunjungan,
			"ppkDirujuk" => $ppkDirujuk,
			"jnsPelayanan" => $jnsPelayanan,
			"catatan" => $catatan,
			"diagRujukan" => $diagRujukan,
			"tipeRujukan" => $tipeRujukan,
			"poliRujukan" => $poliRujukan,
			"user" => session()->get('nama') ?? ''
		);
		$response = $this->bridge->createRujukan($data);
		$this->writeVclaimLog('Rujukan/2.0/insert', 'SAVE', ['request' => ['t_rujukan' => $data]], $response, [
			'NO_SEP' => $noSep,
		]);
		return $response;
	}

	public function update_rujukan($noRujukan, $tglRujukan, $tglRencanaKunjungan, $ppkDirujuk, $jnsPelayanan, $catatan, $diagRujukan, $tipeRujukan, $poliRujukan)
	{
		$data = array(
			"noRujukan" => $noRujukan,
			"tglRujukan" => $tglRujukan,
			"tglRencanaKunjungan" => $tglRencanaKunjungan,
			"ppkDirujuk" => $ppkDirujuk,
			"jnsPelayanan" => $jnsPelayanan,
			"catatan" => $catatan,
			"diagRujukan" => $diagRujukan,
			"tipeRujukan" => $tipeRujukan,
			"poliRujukan" => $poliRujukan,
			"user" => session()->get('nama') ?? ''
		);
		$response = $this->bridge->updateRujukan($data);
		$this->writeVclaimLog('Rujukan/2.0/Update', 'UPDATE', ['request' => ['t_rujukan' => $data]], $response, [
			'NO_RUJUKAN' => $noRujukan,
		]);
		return $response;
	}

	public function delete_rujukan($rujukan)
	{
		$data = array(
			"noRujukan" => $rujukan,
			"user" => session()->get('nama') ?? ''
		);
		$response = $this->bridge->deleteRujukan($data);
		$this->writeVclaimLog('Rujukan/delete', 'DELETE', ['request' => ['t_rujukan' => $data]], $response, [
			'NO_RUJUKAN' => $rujukan,
		]);
		return $response;
	}

	public function save_rk($noRujukan, $diagnosaP, $diagnosaS, $procedure)
	{
		$data = array(
			"noRujukan" => $noRujukan,
			"diagnosa" => array(
				array(
					"kode" => "P;" . $diagnosaP,
					"kode" => "S;" . $diagnosaS
				)
			),
			"procedure" =>  array(
				array("kode" => $procedure)
			),
			"user" => session()->get('nama') ?? ''
		);
		$response = $this->bridge->createRujukanKhusus($data);
		$this->writeVclaimLog('Rujukan/Khusus/insert', 'SAVE', $data, $response, [
			'NO_RUJUKAN' => $noRujukan,
		]);
		return $response;
	}

	public function delete_rk($idRujukan, $noRujukan)
	{
		$data = array(
			"idRujukan" => $idRujukan,
			"noRujukan" => $noRujukan,
			"user" => session()->get('nama') ?? ''
		);
		$response = $this->bridge->deleteRujukanKhusus($data);
		$this->writeVclaimLog('Rujukan/Khusus/delete', 'DELETE', ['request' => ['t_rujukan' => $data]], $response, [
			'NO_RUJUKAN' => $noRujukan,
		]);
		return $response;
	}

	public function save_srb($noSep, $noKartu, $alamat, $email, $programPrb, $kodeDPJP, $keterangan, $saran, $listObat)
	{
		$obat = array();
		foreach ($listObat as $value) {
			$obat[] = array(
				"kdObat" => $value['kode'],
				"signa1" => $value['signa1'],
				"signa2" => $value['signa2'],
				"jmlObat" => $value['jumlah']
			);
		}
		parse_str($_REQUEST['params'], $params);
		$data = array(
			"noSep" => $noSep,
			"noKartu" => $noKartu,
			"alamat" => $alamat,
			"email" => $email,
			"programPRB" => $programPrb,
			"kodeDPJP" => $kodeDPJP,
			"keterangan" => $keterangan,
			"saran" => $saran,
			"user" => session()->get('nama') ?? '',
			"obat" => $obat
		);
		$response = $this->bridge->createPrb($data);
		$this->writeVclaimLog('PRB/insert', 'SAVE', ['request' => ['t_prb' => $data]], $response, [
			'NO_SEP' => $noSep,
			'NO_KARTU' => $noKartu,
		]);
		return $response;
	}

	public function update_srb($noSrb, $noSep, $alamat, $email, $kodeDPJP, $keterangan, $saran, $listObat)
	{
		$obat = array();
		foreach ($listObat as $value) {
			$obat[] = array(
				"kdObat" => $value['kode'],
				"signa1" => $value['signa1'],
				"signa2" => $value['signa2'],
				"jmlObat" => $value['jumlah']
			);
		}
		parse_str($_REQUEST['params'], $params);
		$data = array(
			"noSrb" => $noSrb,
			"noSep" => $noSep,
			"alamat" => $alamat,
			"email" => $email,
			"kodeDPJP" => $kodeDPJP,
			"keterangan" => $keterangan,
			"saran" => $saran,
			"user" => session()->get('nama') ?? '',
			"obat" => $obat
		);
		$response = $this->bridge->updatePrb($data);
		$this->writeVclaimLog('PRB/Update', 'UPDATE', ['request' => ['t_prb' => $data]], $response, [
			'NO_SEP' => $noSep,
		]);
		return $response;
	}

	public function delete_srb($srb, $sep)
	{
		$data = array(
			"noSrb" => $srb,
			"noSep" => $sep,
			"user" => session()->get('nama') ?? ''
		);
		$response = $this->bridge->deletePrb($data);
		$this->writeVclaimLog('PRB/Delete', 'DELETE', ['request' => ['t_prb' => $data]], $response, [
			'NO_SEP' => $sep,
		]);
		return $response;
	}

	public function data_print_srb($srb, $sep)
	{
		$bridge = new Lbridgevclaim();
		$data = $bridge->srbBySrb($srb, $sep);
		if ($data['code'] == '200') {
			$data['response'] = json_decode($data['response'], true);
			$dataSep = $this->sep_peserta($sep);
			if ($dataSep['code'] == '200') {
				$data['diagnosa']['nama'] = $dataSep['response']['diagnosa'];
				$diagnosaModel = new DiagnosaModel();
				$diagnosa = $diagnosaModel->where('JENIS_PENYAKIT', $dataSep['response']['diagnosa'])->first();
				$data['diagnosa']['kode'] = '';
				if ($diagnosa) {
					$data['diagnosa']['kode'] = $diagnosa['KODE'];
				}
			}
		}
		return $data;
	}

	public function data_print_rujukan($rujukan)
	{
		$response = $this->bridge->rujukanKeluarByRujukan($rujukan);
		if ($response['code'] == 200) {
			$response['response'] = json_decode($response['response'], true);
			$bridge = new Lbridgevclaim();
			$peserta = $bridge->pesertaByNoKartu($response['response']['rujukan']['noKartu'], $response['response']['rujukan']['tglSep']);
			if ($peserta['code'] == 200) {
				$peserta = json_decode($peserta['response'], true);
				$response['response']['tambahan']['peserta'] = array(
					'nik' => $peserta['peserta']['nik'],
					'tglTMT' => $peserta['peserta']['tglTMT'],
					'tglTAT' => $peserta['peserta']['tglTAT'],
					'status' => $peserta['peserta']['statusPeserta']['keterangan'],
					'noTelepon' => $peserta['peserta']['mr']['noTelepon'],
					'kdProvider' => $peserta['peserta']['provUmum']['kdProvider'],
					'nmProvider' => $peserta['peserta']['provUmum']['nmProvider'],
				);
			}
		}
		return $response;
	}
	// End Rujukan

	// Rencana Kontrol
	public function save_surkon($noSep, $kodeDokter, $poliKontrol, $tglRencanaKontrol)
	{
		try {
			$data = [
				"noSEP" => $noSep,
				"kodeDokter" => $kodeDokter,
				"poliKontrol" => $poliKontrol,
				"tglRencanaKontrol" => date_saveto_db($tglRencanaKontrol, 1),
				"user" => session()->get('nama') ?? ''
			];
			$response = $this->bridge->createRencanaKontrol($data);
			$save = json_decode($response['response'], true);
			$this->writeVclaimLog('RencanaKontrol/insert', 'SAVE', ['request' => $data], $response, [
				'NO_SEP' => $noSep,
				'NO_SURAT_KONTROL' => $save['noSuratKontrol'] ?? null,
			]);
			if ($response['code'] != '200') {
				throw new \Exception($response['response']);
			}
			return [
				'status' => true,
				'message' => 'Surkon berhasil disimpan',
				'data' => $save
			];
		} catch (\Exception $e) {
			return [
				'status' => false,
				'message' => $e->getMessage()
			];
		}
	}
	public function update_surkon($noSurkon, $noSep, $kodeDokter, $poliKontrol, $tglRencanaKontrol)
	{
		try {
			$data = [
				"noSuratKontrol" => $noSurkon,
				"noSEP" => $noSep,
				"kodeDokter" => $kodeDokter,
				"poliKontrol" => $poliKontrol,
				"tglRencanaKontrol" => $tglRencanaKontrol,
				"user" => session()->get('nama') ?? ''
			];
			$response = $this->bridge->updateRencanaKontrol($data);
			$update = json_decode($response['response'], true);
			$this->writeVclaimLog('RencanaKontrol/Update', 'UPDATE', ['request' => $data], $response, [
				'NO_SEP' => $noSep,
				'NO_SURAT_KONTROL' => $noSurkon,
			]);
			if ($response['code'] != '200') {
				throw new \Exception($response['response']);
			}
			return [
				'status' => true,
				'message' => 'Surkon berhasil diubah',
				'data' => $update
			];
		} catch (\Exception $e) {
			return [
				'status' => false,
				'message' => $e->getMessage()
			];
		}
	}
	public function delete_surkon($surkon)
	{
		try {
			$data = [
				't_suratkontrol' => [
					"noSuratKontrol" => $surkon,
					"user" => session()->get('nama') ?? ''
				]
			];
			$response = $this->bridge->deleteRencanaKontrol($data);
			$delete = json_decode($response['response'], true);
			$this->writeVclaimLog('RencanaKontrol/Delete', 'DELETE', ['request' => $data], $response, [
				'NO_SURAT_KONTROL' => $surkon,
			]);
			if ($response['code'] != '200') {
				throw new \Exception($response['response']);
			}
			return [
				'status' => true,
				'message' => 'Surkon berhasil dihapus',
				'data' => $delete
			];
		} catch (\Exception $e) {
			return [
				'status' => false,
				'message' => $e->getMessage()
			];
		}
	}
	public function save_spri($noKartu, $kodeDokter, $poliKontrol, $tglRencanaKontrol)
	{
		try {
			$data = [
				"noKartu" => $noKartu,
				"kodeDokter" => $kodeDokter,
				"poliKontrol" => $poliKontrol,
				"tglRencanaKontrol" => $tglRencanaKontrol,
				"user" => session()->get('nama') ?? ''
			];
			$response = $this->bridge->createSpri($data);
			$save = json_decode($response['response'], true);
			$this->writeVclaimLog('RencanaKontrol/InsertSPRI', 'SAVE', ['request' => $data], $response, [
				'NO_KARTU' => $noKartu,
				'NO_SPRI' => $save['noSPRI'] ?? null,
			]);
			if ($response['code'] != '200') {
				throw new \Exception($response['response']);
			}
			return [
				'status' => true,
				'message' => 'SPRI berhasil disimpan',
				'data' => $save
			];
		} catch (\Exception $e) {
			return [
				'status' => false,
				'message' => $e->getMessage()
			];
		}
	}
	public function update_spri($noSpri, $kodeDokter, $poliKontrol, $tglRencanaKontrol)
	{
		try {
			$data = [
				"noSPRI" => $noSpri,
				"kodeDokter" => $kodeDokter,
				"poliKontrol" => $poliKontrol,
				"tglRencanaKontrol" => $tglRencanaKontrol,
				"user" => session()->get('nama') ?? ''
			];
			$response = $this->bridge->updateSpri($data);
			$update = json_decode($response['response'], true);
			$this->writeVclaimLog('RencanaKontrol/UpdateSPRI', 'UPDATE', ['request' => $data], $response, [
				'NO_SPRI' => $noSpri,
			]);
			if ($response['code'] != '200') {
				throw new \Exception($response['response']);
			}
			return [
				'status' => true,
				'message' => 'SPRI berhasil diubah',
				'data' => $update
			];
		} catch (\Exception $e) {
			return [
				'status' => false,
				'message' => $e->getMessage()
			];
		}
	}
	// End Rencana Kontrol

	// Update Pulang
	public function update_pulang($noSep, $statusPulang, $noSuratMeninggal, $tglMeninggal, $tglPulang, $noLPManual)
	{
		$data = array(
			"noSep" => $noSep,
			"statusPulang" => $statusPulang,
			"noSuratMeninggal" => $statusPulang == '4' ? $noSuratMeninggal : '',
			"tglMeninggal" => $statusPulang == '4' ? $tglMeninggal : '',
			"tglPulang" => $tglPulang,
			"noLPManual" => $noLPManual,
			"user" => session()->get('nama') ?? ''
		);
		$response = $this->bridge->updateTglPulang($data);
		$this->writeVclaimLog('SEP/2.0/updtglplg', 'UPDATE', ['request' => ['t_sep' => $data]], $response, [
			'NO_SEP' => $noSep,
		]);
		return $response;
	}
	// End Update Pulang

	// Penjamin
	public function save_penjamin($noKartu, $tglSep, $jnsPelayanan, $jnsPengajuan, $keterangan)
	{
		$data = array(
			'noKartu' => $noKartu,
			'tglSep' => $tglSep,
			'jnsPelayanan' => $jnsPelayanan,
			'jnsPengajuan' => $jnsPengajuan,
			'keterangan' => $keterangan,
			'user' => session()->get('nama') ?? '',
		);
		$response = $this->bridge->createPengajuanPenjaminan($data);
		$this->writeVclaimLog('Sep/pengajuanSEP', 'SAVE', ['request' => ['t_sep' => $data]], $response, [
			'NO_KARTU' => $noKartu,
		]);
		return $response;
	}
	// End Penjamin

	private function writeVclaimLog(string $endpoint, string $action, array $payload, array $response, array $identifiers = []): void
	{
		try {
			if (!$this->db->tableExists('bpjs_vclaim_log')) {
				return;
			}

			$this->db->table('bpjs_vclaim_log')->insert([
				'TRACE_ID' => $this->makeTraceId(),
				'SERVICE' => 'vclaim',
				'ENDPOINT' => $endpoint,
				'METHOD' => $action,
				'CONTENT_TYPE' => 'Application/x-www-form-urlencoded',
				'REQUEST_PAYLOAD' => $this->jsonEncode($payload),
				'RESPONSE_PAYLOAD' => $this->jsonEncode($response['response'] ?? null),
				'META_CODE' => isset($response['code']) ? (string) $response['code'] : null,
				'HTTP_CODE' => $response['httpCode'] ?? null,
				'DURATION' => $response['duration'] ?? null,
				'IS_SUCCESS' => (string) ($response['code'] ?? '') === '200' ? 1 : 0,
				'ERROR_MESSAGE' => (string) ($response['code'] ?? '') === '200' ? null : $this->responseMessage($response),
				'NO_SEP' => $identifiers['NO_SEP'] ?? null,
				'NO_KARTU' => $identifiers['NO_KARTU'] ?? null,
				'NO_RUJUKAN' => $identifiers['NO_RUJUKAN'] ?? null,
				'NO_SURAT_KONTROL' => $identifiers['NO_SURAT_KONTROL'] ?? null,
				'NO_SPRI' => $identifiers['NO_SPRI'] ?? null,
				'NO_KUNJUNGAN' => $identifiers['NO_KUNJUNGAN'] ?? null,
				'ROUTE' => $this->currentRoute(),
				'IP_ADDRESS' => service('request')->getIPAddress(),
				'USER_ID' => session()->get('idp') ?? null,
				'USER_NAME' => session()->get('nama') ?? null,
				'CREATED_AT' => date('Y-m-d H:i:s'),
			]);
		} catch (\Throwable $e) {
			log_message('error', 'Gagal menyimpan log VClaim: ' . $e->getMessage());
		}
	}

	private function currentRoute(): ?string
	{
		$router = service('router');
		$controller = method_exists($router, 'controllerName') ? $router->controllerName() : null;
		$method = method_exists($router, 'methodName') ? $router->methodName() : null;

		if (!$controller) {
			return null;
		}

		return $method ? $controller . '::' . $method : $controller;
	}

	private function responseMessage(array $response): ?string
	{
		$payload = $response['response'] ?? null;
		if (is_string($payload)) {
			return $payload;
		}

		return $this->jsonEncode($payload);
	}

	private function jsonEncode($value): ?string
	{
		if ($value === null || $value === '') {
			return null;
		}
		if (is_string($value)) {
			return $value;
		}

		return json_encode($value, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
	}

	private function makeTraceId(): string
	{
		return date('YmdHis') . '-' . bin2hex(random_bytes(8));
	}

	// js
	public function js_hitung_umur()
	{
		$output = 'function hitungUmur(tanggalLahir) {
			const today = new Date();
			const birthDate = new Date(tanggalLahir);
			let tahun = today.getFullYear() - birthDate.getFullYear();
			let bulan = today.getMonth() - birthDate.getMonth();
			let hari = today.getDate() - birthDate.getDate();
			if (hari < 0) {
				bulan--;
				const lastMonth = new Date(today.getFullYear(), today.getMonth(), 0);
				hari += lastMonth.getDate();
			}
			if (bulan < 0) {
				tahun--;
				bulan += 12;
			}
			return { tahun, bulan, hari };
		}';
		return $output;
	}
	public function js_debounce_auto()
	{
		$output = `const autocompleteCache = {};
			function debounce(func, wait) {
				let timeout;
				return function (...args) {
					clearTimeout(timeout);
					timeout = setTimeout(() => func.apply(this, args), wait);
				};
			}`;
		return $output;
	}
	// End js
}
