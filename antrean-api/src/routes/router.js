const express = require('express');
const { status_antrean, ambil_antrean, sisa_antrean, batal_antrean, checkin, pasien_baru, ambil_antrean_farmasi, status_antrean_farmasi, jadwal_operasi, jadwal_operasi_pasien } = require('../controllers/antreanController');
const auth = require('../middleware/auth');
const router = express.Router();

router.use(auth);
router.post('/status-antrean', status_antrean);
router.post('/ambil-antrean', ambil_antrean);
router.post('/sisa-antrean', sisa_antrean);
router.post('/batal-antrean', batal_antrean);
router.post('/checkin', checkin);
router.post('/pasien-baru', pasien_baru);
router.post('/jadwal-operasi', jadwal_operasi);
router.post('/jadwal-operasi-px', jadwal_operasi_pasien);
router.post('/ambil-antrean-farmasi', ambil_antrean_farmasi);
router.post('/status-antrean-farmasi', status_antrean_farmasi);

module.exports = router;
