<?php
/**
 * Tambahkan potongan ini ke app/Config/Filters.php yang SUDAH ADA.
 * Jangan timpa seluruh file — cukup gabungkan ke array $aliases dan $filters.
 */

// 1. Daftarkan alias filter baru
public array $aliases = [
    // ... alias yang sudah ada, jangan dihapus ...
    'audittrail' => \App\Filters\AuditTrailFilter::class,
];

// 2. Pasang filter ke rute yang relevan
public array $filters = [
    // ... filter yang sudah ada, jangan dihapus (mis. filter login/auth) ...

    'audittrail' => [
        'before' => [],
        'after' => [
            'rawatjalan/*',
            'rawatinap/*',
            'radiologi/*',
            'laboratorium/*',
        ],
    ],
];

/**
 * Kenapa pasang ke SELURUH rawatjalan/* dan rawatinap/*, bukan cuma
 * assessment/tindakan?
 *
 * Karena penyaringan sebenarnya (hanya method save_*/*_save yang dicatat)
 * sudah dilakukan DI DALAM AuditTrailFilter.php, bukan di sini. Jadi:
 * - Route lain (index, cetak, lihat data) otomatis DIABAIKAN filter
 * - Kalau nanti ada fungsi save_ baru ditambahkan programmer,
 *   OTOMATIS ikut ter-log tanpa perlu edit config ini lagi
 *
 * Kalau mau lebih ketat / scope-nya cuma assessment+tindakan saja
 * (tidak termasuk save_eresep, save_order_lab, dst), ganti jadi
 * daftar rute spesifik, contoh:
 *
 * 'after' => [
 *     'rawatjalan/save_asmedis*',
 *     'rawatjalan/save_asperawat*',
 *     'rawatjalan/save_pencatatan_tindakan',
 *     'rawatinap/save_asmedis*',
 *     'rawatinap/save_asperawat*',
 *     'rawatinap/save_cppt',
 *     'rawatinap/save_catatan_cppt',
 *     'rawatinap/*tindakan*',
 *     'rawatinap/save_implementasi_kep',
 *     'rawatinap/save_implementasi_keb',
 * ],
 *
 * (Catatan: dukungan wildcard '*' di tengah string pada Filters CI4
 * tergantung versi framework — kalau tidak ter-trigger, lebih aman
 * pakai pendekatan "filter semua lalu saring di dalam Filter class"
 * seperti contoh utama di atas.)
 */
