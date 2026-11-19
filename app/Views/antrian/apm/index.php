<?php
$apmQueueId = uniqid('apm_', true);
$apmRoute = $apm_route ?? 'antrian';
$apmLegacySocket = (bool) ($apm_legacy_socket ?? false);
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, maximum-scale=1, user-scalable=no">
    <title>APM - <?= esc(METATITLE) ?></title>
    <link rel="shortcut icon" type="image/x-icon" href="<?= UPLOAD_URL ?>images/ico/<?= LOGO_ICON ?>">
    <link rel="stylesheet" href="<?= CSS_URL ?>fonts.min.css">
    <link rel="stylesheet" href="<?= PLUGIN_URL ?>fontawesome-free/css/all.min.css">
    <?= $this->include('antrian/apm/theme') ?>
    <style>
        * {
            box-sizing: border-box;
            -webkit-tap-highlight-color: transparent;
        }

        html,
        body {
            min-height: 100%;
            margin: 0;
        }

        body {
            font-family: "Source Sans Pro", Arial, sans-serif;
            color: var(--navy);
            background: linear-gradient(145deg, var(--bg-start) 0%, var(--bg-middle) 55%, var(--bg-end) 100%);
        }

        button,
        input {
            font: inherit;
            touch-action: manipulation;
        }

        .apm-page {
            min-height: 100vh;
            display: flex;
            flex-direction: column;
            padding: clamp(16px, 2.5vw, 34px);
        }

        .apm-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            max-width: 1680px;
            width: 100%;
            margin: 0 auto 22px;
        }

        .brand {
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .brand img {
            width: clamp(62px, 7vw, 88px);
            max-height: 76px;
            object-fit: contain;
        }

        .brand h1 {
            margin: 0;
            font-size: clamp(25px, 3vw, 40px);
            line-height: 1.05;
        }

        .brand p {
            margin: 7px 0 0;
            color: var(--muted);
            font-size: clamp(15px, 1.5vw, 20px);
        }

        .exit-button {
            min-width: 58px;
            min-height: 58px;
            border: 1px solid #cae2e7;
            border-radius: 16px;
            background: var(--surface);
            color: var(--navy);
            font-size: 22px;
            cursor: pointer;
            box-shadow: 0 5px 16px rgba(var(--navy-rgb), .08);
        }

        .apm-shell {
            width: 100%;
            max-width: 1680px;
            margin: auto;
            display: grid;
            grid-template-columns: 1fr;
            gap: clamp(24px, 2vw, 36px);
            align-items: stretch;
        }

        .panel {
            background: rgba(255, 255, 255, .96);
            border: 1px solid #d8e9ed;
            border-radius: 28px;
            padding: clamp(22px, 3vw, 38px);
            box-shadow: 0 18px 45px rgba(var(--navy-rgb), .11);
        }

        .menu-panel {
            display: flex;
            flex-direction: column;
            max-width: 100%;
            width: 100%;
            min-height: 100%;
            margin: 0;
            text-align: center;
            position: relative;
        }

        .test-menu-button {
            position: absolute;
            top: 20px;
            right: 20px;
            min-height: 44px;
            padding: 8px 14px;
            border: 1px solid #c7dde2;
            border-radius: 12px;
            background: #f1f7f8;
            color: var(--navy);
            font-size: 15px;
            font-weight: 700;
            cursor: pointer;
        }

        .device-test-input {
            width: 100%;
            min-height: 60px;
            padding: 10px 16px;
            margin: 16px 0 0;
            border: 2px solid var(--primary-border);
            border-radius: 14px;
            text-align: center;
            font-size: 21px;
            outline: none;
        }

        .service-list {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: clamp(20px, 3vw, 38px);
            margin-top: 18px;
        }

        .service-list .service {
            min-height: 210px;
            flex-direction: column;
            justify-content: center;
            text-align: center;
        }

        .service-list .service-icon {
            width: 82px;
            height: 82px;
            flex-basis: 82px;
            font-size: 38px;
        }

        .service-list .service strong {
            font-size: 30px;
        }

        .service-back {
            min-height: 54px;
            padding: 10px 18px;
            margin-bottom: 18px;
            border: 0;
            border-radius: 13px;
            background: #e7eef0;
            color: var(--navy);
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
        }

        .menu-panel h2,
        .checkin-panel h2 {
            margin: 0 0 8px;
            font-size: clamp(23px, 2.4vw, 32px);
        }

        .helper {
            margin: 0 0 24px;
            color: var(--muted);
            font-size: 18px;
        }

        .service {
            width: 100%;
            min-height: 112px;
            border-radius: 22px;
            border: 2px solid #d7e7ea;
            background: var(--surface);
            color: var(--navy);
            display: flex;
            align-items: center;
            gap: 18px;
            padding: 22px;
            margin-top: 16px;
            text-align: left;
            cursor: pointer;
        }

        .service.active {
            border-color: var(--primary);
            background: var(--primary-soft);
            box-shadow: 0 8px 22px rgba(var(--primary-rgb), .16);
        }

        .service:disabled {
            opacity: .55;
        }

        .service-view[hidden] {
            display: none;
        }

        .registration-panel {
            overflow: auto;
        }

        .registration-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px 22px;
        }

        .registration-field label {
            display: block;
            margin-bottom: 7px;
            font-size: 17px;
            font-weight: 700;
        }

        .registration-field input,
        .registration-field select,
        .registration-field textarea {
            width: 100%;
            min-height: 58px;
            padding: 10px 15px;
            border: 2px solid var(--primary-border);
            border-radius: 13px;
            background: #fff;
            color: var(--navy);
            font-size: 18px;
            outline: none;
        }

        .registration-field textarea {
            min-height: 90px;
            resize: vertical;
        }

        .registration-field input:focus,
        .registration-field select:focus,
        .registration-field textarea:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(var(--primary-rgb), .12);
        }

        .registration-field input[readonly],
        .registration-field input:disabled {
            background: #edf2f3;
            color: #62747e;
            cursor: not-allowed;
        }

        .registration-field.full {
            grid-column: 1 / -1;
        }

        .registration-actions {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 14px;
            margin-top: 24px;
        }

        .secondary-button {
            min-height: 70px;
            border: 0;
            border-radius: 16px;
            background: #e7eef0;
            color: var(--navy);
            font-size: 20px;
            font-weight: 700;
            cursor: pointer;
        }

        .service-icon {
            width: 64px;
            height: 64px;
            flex: 0 0 64px;
            border-radius: 19px;
            display: grid;
            place-items: center;
            background: var(--primary);
            color: #fff;
            font-size: 28px;
        }

        .service:disabled .service-icon {
            background: #8797a5;
        }

        .service strong {
            display: block;
            font-size: 24px;
        }

        .service small {
            display: block;
            margin-top: 4px;
            font-size: 16px;
            color: var(--muted);
        }

        .booking-input {
            width: 100%;
            min-height: 78px;
            border: 3px solid var(--primary-border);
            border-radius: 18px;
            padding: 12px 20px;
            text-align: center;
            font-size: clamp(26px, 3.3vw, 42px);
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: var(--navy);
            outline: none;
            background: #fff;
        }

        .booking-input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 5px rgba(var(--primary-rgb), .14);
        }

        .keyboard {
            margin-top: 18px;
            user-select: none;
        }

        .key-row {
            display: flex;
            justify-content: center;
            gap: clamp(5px, .8vw, 10px);
            margin-bottom: 9px;
        }

        .key {
            min-width: 0;
            width: clamp(43px, 5vw, 78px);
            height: clamp(50px, 5.4vw, 70px);
            border: 1px solid #cbdde1;
            border-radius: 12px;
            background: #f7fafb;
            color: var(--navy);
            font-size: clamp(17px, 2vw, 23px);
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 3px 0 #b8cdd2;
        }

        .key:active {
            transform: translateY(2px);
            box-shadow: 0 1px 0 #b8cdd2;
            background: #e5f5f7;
        }

        .key-wide {
            width: clamp(170px, 19vw, 280px);
            color: #b33b3b;
        }

        .key-clear {
            width: clamp(210px, 24vw, 340px);
            color: #fff;
            border-color: #c94747;
            background: #dc5454;
            box-shadow: 0 3px 0 #a93636;
        }

        .key-clear:active {
            background: #c94747;
            box-shadow: 0 1px 0 #a93636;
        }

        .checkin-button {
            width: 100%;
            min-height: 76px;
            margin-top: 17px;
            border: 0;
            border-radius: 18px;
            color: #fff;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            font-size: clamp(22px, 2.5vw, 30px);
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 10px 24px rgba(var(--primary-rgb), .28);
        }

        .checkin-button:disabled {
            opacity: .65;
            cursor: wait;
        }

        .status-overlay {
            position: fixed;
            inset: 0;
            z-index: 20;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: rgba(16, 39, 57, .66);
            backdrop-filter: blur(5px);
        }

        .status-overlay.show {
            display: flex;
        }

        .status-card {
            width: min(520px, 100%);
            background: #fff;
            border-radius: 28px;
            padding: 38px;
            text-align: center;
            box-shadow: 0 24px 70px rgba(0, 0, 0, .3);
        }

        .status-icon {
            width: 92px;
            height: 92px;
            margin: 0 auto 22px;
            border-radius: 50%;
            display: grid;
            place-items: center;
            color: #fff;
            background: var(--primary);
            font-size: 42px;
        }

        .status-card.error .status-icon {
            background: #dc3545;
        }

        .status-card h3 {
            margin: 0 0 10px;
            font-size: 30px;
        }

        .status-card p {
            margin: 0;
            color: var(--muted);
            font-size: 20px;
            line-height: 1.45;
        }

        .status-queue-number {
            display: none;
            margin: 18px 0;
            padding: 18px 12px;
            border: 4px solid #dc3545;
            border-radius: 18px;
            color: #b4232f;
            background: #fff3f4;
            font-size: clamp(52px, 9vw, 82px);
            font-weight: 900;
            line-height: 1;
            letter-spacing: 4px;
            text-align: center;
            overflow-wrap: anywhere;
        }

        .status-queue-number.show {
            display: block;
        }

        .status-card:not(.error) .status-queue-number {
            border-color: var(--primary);
            color: var(--primary-dark);
            background: #eaf9fb;
        }

        .status-close {
            width: 100%;
            min-height: 62px;
            margin-top: 26px;
            border: 0;
            border-radius: 15px;
            color: #fff;
            background: var(--primary);
            font-size: 21px;
            font-weight: 700;
            cursor: pointer;
        }

        .loader {
            width: 54px;
            height: 54px;
            border: 6px solid #caeaef;
            border-top-color: var(--primary);
            border-radius: 50%;
            animation: spin .8s linear infinite;
        }

        .camera-overlay {
            position: fixed;
            inset: 0;
            z-index: 15;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 24px;
            background: rgba(16, 39, 57, .82);
        }

        .camera-overlay.show {
            display: flex;
        }

        .camera-card {
            width: min(720px, 100%);
            background: #fff;
            border-radius: 28px;
            padding: 26px;
            text-align: center;
            box-shadow: 0 24px 70px rgba(0, 0, 0, .3);
        }

        .camera-card h2 {
            margin: 0 0 7px;
            font-size: 30px;
        }

        .camera-card p {
            margin: 0 0 18px;
            color: var(--muted);
            font-size: 18px;
        }

        .checkin-confirm-card {
            width: min(860px, 100%);
            padding: clamp(28px, 4vw, 46px);
        }

        .checkin-confirm-card h2 {
            font-size: clamp(30px, 3vw, 42px);
            margin-bottom: 10px;
        }

        .checkin-confirm-lead {
            font-size: clamp(18px, 1.8vw, 23px) !important;
            margin-bottom: 24px !important;
        }

        .checkin-patient-summary {
            margin-bottom: 18px;
            padding: 20px 24px;
            border: 2px solid #cfe4e8;
            border-radius: 18px;
            background: linear-gradient(135deg, #f5fbfc, #edf6f8);
            text-align: left;
        }

        .checkin-patient-label {
            display: block;
            margin-bottom: 4px;
            color: var(--muted);
            font-size: 16px;
            font-weight: 700;
            letter-spacing: .06em;
            text-transform: uppercase;
        }

        .checkin-patient-name {
            display: block;
            color: var(--navy);
            font-size: clamp(27px, 3vw, 38px);
            font-weight: 800;
            line-height: 1.15;
        }

        .checkin-confirm-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 14px;
            margin: 0 0 24px;
            text-align: left;
        }

        .checkin-confirm-item {
            min-height: 104px;
            padding: 16px 18px;
            border: 1px solid #d8e7ea;
            border-radius: 16px;
            background: #fff;
            box-shadow: 0 5px 16px rgba(var(--navy-rgb), .06);
        }

        .checkin-confirm-item.clinic,
        .checkin-confirm-item.doctor {
            border-color: var(--primary-border);
            background: var(--primary-soft);
        }

        .checkin-confirm-label {
            display: block;
            margin-bottom: 7px;
            color: var(--muted);
            font-size: 15px;
            font-weight: 700;
            letter-spacing: .04em;
            text-transform: uppercase;
        }

        .checkin-confirm-value {
            display: block;
            color: var(--navy);
            font-size: clamp(21px, 2.2vw, 29px);
            font-weight: 800;
            line-height: 1.2;
            overflow-wrap: anywhere;
        }

        .checkin-confirm-question {
            margin-bottom: 0 !important;
            color: var(--navy) !important;
            font-size: clamp(20px, 2vw, 26px) !important;
            font-weight: 800;
        }

        @media (max-width: 640px) {
            .checkin-confirm-grid {
                grid-template-columns: 1fr;
            }

            .checkin-confirm-item {
                min-height: 88px;
            }
        }

        .video-frame {
            position: relative;
            width: min(100%, 560px);
            aspect-ratio: 4/3;
            margin: auto;
            overflow: hidden;
            border: 5px solid #c9e5ea;
            border-radius: 24px;
            background: #102739;
        }

        .video-frame video {
            width: 100%;
            height: 100%;
            object-fit: cover;
            transform: scaleX(-1);
        }

        .face-guide {
            position: absolute;
            width: 48%;
            height: 72%;
            left: 26%;
            top: 14%;
            border: 4px solid rgba(255, 255, 255, .9);
            border-radius: 50%;
            box-shadow: 0 0 0 999px rgba(0, 0, 0, .15);
            pointer-events: none;
        }

        .camera-actions {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 12px;
            margin-top: 20px;
        }

        .camera-button {
            min-height: 66px;
            border: 0;
            border-radius: 16px;
            font-size: 21px;
            font-weight: 700;
            cursor: pointer;
        }

        .camera-cancel {
            color: var(--navy);
            background: #e7eef0;
        }

        .camera-verify {
            color: #fff;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
        }

        .camera-button:disabled {
            opacity: .55;
            cursor: wait;
        }

        .biometric-options {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 18px;
            margin-top: 24px;
        }

        .biometric-option {
            min-height: 155px;
            border: 2px solid #c9e5ea;
            border-radius: 22px;
            background: #f3fafb;
            color: var(--navy);
            font-size: 22px;
            font-weight: 700;
            cursor: pointer;
        }

        .biometric-option i {
            display: block;
            margin-bottom: 12px;
            color: var(--primary);
            font-size: 48px;
        }

        .biometric-option .method-name,
        .biometric-option .method-provider {
            display: block;
        }

        .biometric-option .method-provider {
            margin-top: 7px;
            color: var(--muted);
            font-size: 15px;
            font-weight: 600;
        }

        .biometric-option.skip i {
            color: #637381;
        }

        .device-test-options {
            grid-template-columns: repeat(2, minmax(0, 1fr));
            margin-top: 14px;
        }

        @keyframes spin {
            to {
                transform: rotate(360deg);
            }
        }

        @media (max-width:850px) {
            .apm-shell {
                grid-template-columns: 1fr;
            }

            .menu-panel {
                padding-bottom: 20px;
            }

            .service {
                min-height: 86px;
            }

            .service-list {
                grid-template-columns: 1fr;
            }

            .registration-grid {
                grid-template-columns: 1fr;
            }

            .registration-field.full {
                grid-column: auto;
            }

            .biometric-options {
                grid-template-columns: 1fr;
            }
        }

        @media (max-width:560px) {
            .apm-page {
                padding: 12px;
            }

            .apm-header {
                margin-bottom: 12px;
            }

            .brand img {
                display: none;
            }

            .panel {
                border-radius: 20px;
                padding: 18px 12px;
            }

            .menu-panel {
                padding: 16px 12px;
            }

            .menu-panel .helper {
                margin-bottom: 8px;
            }

            .service {
                min-height: 76px;
                padding: 12px;
                margin-top: 9px;
            }

            .service-icon {
                width: 50px;
                height: 50px;
                flex-basis: 50px;
                font-size: 22px;
            }

            .service strong {
                font-size: 20px;
            }

            .service small {
                font-size: 14px;
            }

            .apm-shell {
                display: block;
            }

            .key-row {
                gap: 4px;
                margin-bottom: 7px;
            }

            .key {
                width: 9%;
                height: 48px;
                border-radius: 9px;
            }

            .key-wide {
                width: 17%;
            }
        }
    </style>
</head>

<body>
    <main class="apm-page">
        <header class="apm-header">
            <div class="brand">
                <img src="<?= UPLOAD_URL ?>images/logo/<?= LOGO_BESAR ?>" alt="Logo <?= esc(METATITLE) ?>">
                <div>
                    <h1>Anjungan Pendaftaran Mandiri</h1>
                    <p><?= esc(METATITLE) ?></p>
                </div>
            </div>
            <button type="button" class="exit-button" onclick="window.location.href='<?= base_url() ?>'" aria-label="Kembali ke home" title="Kembali ke home"><i class="fas fa-times"></i></button>
        </header>

        <div class="apm-shell">
            <aside class="panel menu-panel" id="apm-service-menu">
                <button type="button" class="test-menu-button" id="open-device-test"><i class="fas fa-tools"></i> TES PERANGKAT</button>
                <h2>Pilih Layanan</h2>
                <p class="helper">Sentuh layanan yang Anda butuhkan.</p>
                <div class="service-list">
                    <button type="button" class="service" id="service-ambil-antrean" data-service="ambil-antrean">
                        <span class="service-icon"><i class="fas fa-ticket-alt"></i></span>
                        <span><strong>Ambil Antrean</strong><small>Ambil tiket antrean layanan hari ini</small></span>
                    </button>
                    <button type="button" class="service" id="service-checkin" data-service="checkin">
                        <span class="service-icon"><i class="fas fa-sign-in-alt"></i></span>
                        <span><strong>Check-in</strong><small>Untuk pasien yang sudah memiliki kode booking</small></span>
                    </button>
                    <button type="button" class="service" id="service-daftar" data-service="daftar">
                        <span class="service-icon"><i class="fas fa-user-plus"></i></span>
                        <span><strong>Reservasi</strong><small>Buat reservasi kunjungan pasien</small></span>
                    </button>
                </div>
            </aside>

            <?= $this->include('antrian/apm/checkin') ?>
            <?= $this->include('antrian/apm/daftar') ?>
            <?= $this->include('antrian/apm/ambil_antrean') ?>
        </div>
    </main>

    <div class="camera-overlay" id="device-test-overlay" role="dialog" aria-modal="true">
        <div class="camera-card">
            <h2>Tes Perangkat Biometrik</h2>
            <p>Pilih perangkat dan jalur integrasi biometrik yang akan diuji.</p>
            <input type="text" class="device-test-input" id="device-test-card" inputmode="numeric" maxlength="16" placeholder="NIK (16 digit) atau No. Kartu BPJS (13 digit)">
            <textarea class="device-test-input" id="device-test-minutiae" placeholder="Data Minutiae Fingerprint (opsional untuk verifikasi AFTER)" style="min-height:65px;font-size:14px;margin-top:10px;resize:vertical;"></textarea>
            <div class="biometric-options device-test-options">
                <button type="button" class="biometric-option" id="test-fingerprint"><i class="fas fa-fingerprint"></i>AFTER<br>FINGERPRINT</button>
                <button type="button" class="biometric-option" id="test-autobiometrik-fingerprint"><i class="fas fa-fingerprint"></i>AUTOBIOMETRIK<br>FINGERPRINT</button>
                <button type="button" class="biometric-option" id="test-autobiometrik-face"><i class="fas fa-user-circle"></i>AUTOBIOMETRIK<br>FACE</button>
                <button type="button" class="biometric-option" id="test-face"><i class="fas fa-user-circle"></i>FRISTA<br>FACE</button>
            </div>
            <button type="button" class="camera-button camera-cancel" id="close-device-test" style="width:100%;margin-top:18px">TUTUP</button>
        </div>
    </div>

    <div class="camera-overlay" id="biometric-overlay" role="dialog" aria-modal="true">
        <div class="camera-card">
            <h2>Pilih Verifikasi Biometrik</h2>
            <p>Gunakan salah satu metode berikut untuk melanjutkan check-in.</p>
            <div class="biometric-options">
                <button type="button" class="biometric-option" id="choose-fingerprint"><i class="fas fa-fingerprint"></i><span class="method-name">FINGERPRINT</span><span class="method-provider" id="fingerprint-provider-label">AutoBiometrik</span></button>
                <button type="button" class="biometric-option" id="choose-face"><i class="fas fa-user-circle"></i><span class="method-name">FACE RECOGNITION</span><span class="method-provider" id="face-provider-label">FRISTA</span></button>
                <button type="button" class="biometric-option skip" id="choose-skip"><i class="fas fa-forward"></i><span class="method-name">TANPA VERIFIKASI</span><span class="method-provider">Lanjutkan check-in</span></button>
            </div>
            <button type="button" class="camera-button camera-cancel" id="biometric-cancel" style="width:100%;margin-top:18px">BATAL</button>
        </div>
    </div>

    <div class="camera-overlay" id="clinic-choice-overlay" role="dialog" aria-modal="true" style="z-index:25">
        <div class="camera-card">
            <h2>Langsung ke Layanan Klinik?</h2>
            <p>Pasien lama belum diproses oleh admisi. Apakah pasien akan langsung menuju layanan klinik?</p>
            <div class="camera-actions">
                <button type="button" class="camera-button camera-cancel" id="clinic-choice-no">TIDAK, TUNGGU ADMISI</button>
                <button type="button" class="camera-button camera-verify" id="clinic-choice-yes">YA, LANGSUNG KE KLINIK</button>
            </div>
        </div>
    </div>

    <div class="camera-overlay" id="checkin-confirm-overlay" role="dialog" aria-modal="true" style="z-index:28">
        <div class="camera-card checkin-confirm-card">
            <h2>Konfirmasi Tujuan Check-in</h2>
            <p class="checkin-confirm-lead">Periksa identitas pasien dan tujuan kunjungan sebelum melanjutkan.</p>
            <div class="checkin-patient-summary">
                <span class="checkin-patient-label">Nama Pasien</span>
                <span class="checkin-patient-name" id="checkin-confirm-patient">-</span>
            </div>
            <div class="checkin-confirm-grid">
                <div class="checkin-confirm-item">
                    <span class="checkin-confirm-label">No. Rekam Medis</span>
                    <span class="checkin-confirm-value" id="checkin-confirm-rm">-</span>
                </div>
                <div class="checkin-confirm-item">
                    <span class="checkin-confirm-label">Nomor Antrean</span>
                    <span class="checkin-confirm-value" id="checkin-confirm-queue">-</span>
                </div>
                <div class="checkin-confirm-item clinic">
                    <span class="checkin-confirm-label">Poli Tujuan</span>
                    <span class="checkin-confirm-value" id="checkin-confirm-poli">-</span>
                </div>
                <div class="checkin-confirm-item doctor">
                    <span class="checkin-confirm-label">Dokter Tujuan</span>
                    <span class="checkin-confirm-value" id="checkin-confirm-doctor">-</span>
                </div>
            </div>
            <p class="checkin-confirm-question">Apakah poli dan dokter tujuan sudah benar?</p>
            <div class="camera-actions">
                <button type="button" class="camera-button camera-cancel" id="checkin-confirm-cancel">TIDAK, BATALKAN</button>
                <button type="button" class="camera-button camera-verify" id="checkin-confirm-yes">YA, LANJUTKAN</button>
            </div>
        </div>
    </div>

    <div class="camera-overlay" id="verification-failure-overlay" role="dialog" aria-modal="true" style="z-index:30">
        <div class="camera-card">
            <h2>Verifikasi Belum Berhasil</h2>
            <p id="verification-failure-message"></p>
            <p>Apakah Anda ingin tetap melanjutkan check-in tanpa verifikasi biometrik?</p>
            <div class="camera-actions">
                <button type="button" class="camera-button camera-cancel" id="verification-failure-cancel">TIDAK, BATALKAN</button>
                <button type="button" class="camera-button camera-verify" id="verification-failure-continue">YA, LANJUT TANPA VERIFIKASI</button>
            </div>
        </div>
    </div>

    <div class="camera-overlay" id="camera-overlay" role="dialog" aria-modal="true">
        <div class="camera-card">
            <h2>Verifikasi Wajah</h2>
            <p id="camera-message">Posisikan wajah di dalam garis panduan.</p>
            <div class="video-frame">
                <video id="camera-video" autoplay muted playsinline></video>
                <div class="face-guide"></div>
            </div>
            <div class="camera-actions">
                <button type="button" class="camera-button camera-cancel" id="camera-cancel">BATAL</button>
                <button type="button" class="camera-button camera-verify" id="camera-verify" disabled><i class="fas fa-camera"></i>&nbsp; VERIFIKASI WAJAH</button>
            </div>
        </div>
    </div>

    <div class="status-overlay" id="status-overlay" role="dialog" aria-modal="true" aria-live="assertive">
        <div class="status-card" id="status-card">
            <div class="status-icon" id="status-icon"></div>
            <h3 id="status-title"></h3>
            <div class="status-queue-number" id="status-queue-number" aria-label="Nomor antrean"></div>
            <p id="status-message"></p>
            <button type="button" class="status-close" id="status-close">SELESAI</button>
        </div>
    </div>

    <?= $js_waiting_socket ?? '' ?>
    <?= $js_fingerprint ?? '' ?>
    <?= $js_wait_fingerprint ?? '' ?>
    <script src="https://cdn.jsdelivr.net/npm/face-api.js@0.22.2/dist/face-api.min.js"></script>
    <script>
        const form = document.getElementById('form-apm-checkin');
        const input = document.getElementById('kodebooking');
        const submitButton = document.getElementById('btn-checkin');
        const overlay = document.getElementById('status-overlay');
        const statusCard = document.getElementById('status-card');
        const statusIcon = document.getElementById('status-icon');
        const statusTitle = document.getElementById('status-title');
        const statusQueueNumber = document.getElementById('status-queue-number');
        const statusMessage = document.getElementById('status-message');
        const statusClose = document.getElementById('status-close');
        const cameraOverlay = document.getElementById('camera-overlay');
        const cameraVideo = document.getElementById('camera-video');
        const cameraMessage = document.getElementById('camera-message');
        const cameraVerify = document.getElementById('camera-verify');
        const cameraCancel = document.getElementById('camera-cancel');
        const biometricOverlay = document.getElementById('biometric-overlay');
        const chooseFingerprint = document.getElementById('choose-fingerprint');
        const chooseFace = document.getElementById('choose-face');
        const chooseSkip = document.getElementById('choose-skip');
        const biometricCancel = document.getElementById('biometric-cancel');
        const clinicChoiceOverlay = document.getElementById('clinic-choice-overlay');
        const clinicChoiceNo = document.getElementById('clinic-choice-no');
        const clinicChoiceYes = document.getElementById('clinic-choice-yes');
        const checkinConfirmOverlay = document.getElementById('checkin-confirm-overlay');
        const checkinConfirmPatient = document.getElementById('checkin-confirm-patient');
        const checkinConfirmRm = document.getElementById('checkin-confirm-rm');
        const checkinConfirmPoli = document.getElementById('checkin-confirm-poli');
        const checkinConfirmDoctor = document.getElementById('checkin-confirm-doctor');
        const checkinConfirmQueue = document.getElementById('checkin-confirm-queue');
        const checkinConfirmCancel = document.getElementById('checkin-confirm-cancel');
        const checkinConfirmYes = document.getElementById('checkin-confirm-yes');
        const verificationFailureOverlay = document.getElementById('verification-failure-overlay');
        const verificationFailureMessage = document.getElementById('verification-failure-message');
        const verificationFailureCancel = document.getElementById('verification-failure-cancel');
        const verificationFailureContinue = document.getElementById('verification-failure-continue');
        const deviceTestOverlay = document.getElementById('device-test-overlay');
        const deviceTestCard = document.getElementById('device-test-card');
        const openDeviceTest = document.getElementById('open-device-test');
        const closeDeviceTest = document.getElementById('close-device-test');
        const testFingerprint = document.getElementById('test-fingerprint');
        const testFace = document.getElementById('test-face');
        const apmScheduleModal = document.getElementById('apm-schedule-modal');
        const apmScheduleClose = document.getElementById('apm-schedule-close');
        const apmScheduleGrid = document.getElementById('apm-schedule-grid');
        const queuePrintChoiceOverlay = document.getElementById('queue-print-choice-overlay');
        const queuePrintChoiceNo = document.getElementById('queue-print-choice-no');
        const queuePrintChoiceYes = document.getElementById('queue-print-choice-yes');
        const keyboardRows = ['1234567890', 'QWERTYUIOP', 'ASDFGHJKL', 'ZXCVBNM'];
        const modelUrl = 'https://cdn.jsdelivr.net/gh/justadudewhohacks/face-api.js@0.22.2/weights';
        let cameraStream = null;
        let modelsReady = false;
        let activeBooking = '';
        let activeReprint = false;
        let activeIsAdmitted = false;
        let activeIsNewPatient = false;
        let activeQueueNumber = '';
        let activeScheduleChannel = null;
        let scheduleRequestSequence = 0;
        let scheduleModalIdleTimer = null;
        let cameraMode = 'checkin';
        let checkinConfirmationResolver = null;

        async function getApmLegacyDeviceId() {
            <?php if (!$apmLegacySocket): ?>
                return '';
            <?php else: ?>
                const savedDeviceId = localStorage.getItem('deviceId');
                if (savedDeviceId) return savedDeviceId;

                const devicePromise = waitSocketEvent('deviceId', '<?= $apmQueueId ?>', null, 10000);
                const response = await fetch("<?= base_url($apmRoute . '/getDeviceId') ?>", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: new URLSearchParams({
                        id: '<?= $apmQueueId ?>'
                    })
                });
                const result = await response.json();
                if (!response.ok || result.status !== true) {
                    throw new Error(result.error || result.message || 'Perangkat printer APM tidak ditemukan');
                }
                const socketData = await devicePromise;
                if (!socketData.deviceId) throw new Error('Socket printer tidak mengirim identitas perangkat');
                localStorage.setItem('deviceId', socketData.deviceId);
                return socketData.deviceId;
            <?php endif; ?>
        }

        const serviceMenu = document.getElementById('apm-service-menu');
        const serviceButtons = document.querySelectorAll('[data-service]');
        const serviceViews = document.querySelectorAll('.service-view');
        serviceButtons.forEach(button => button.addEventListener('click', () => {
            const selected = button.dataset.service;
            serviceMenu.hidden = true;
            serviceViews.forEach(view => view.hidden = view.dataset.serviceView !== selected);
            if (selected === 'checkin') input.focus({
                preventScroll: true
            });
        }));
        window.showApmServiceMenu = () => {
            serviceViews.forEach(view => view.hidden = true);
            serviceMenu.hidden = false;
        };

        document.querySelectorAll('[data-apm-channel]').forEach(button => {
            button.addEventListener('click', () => {
                document.querySelectorAll('[data-apm-channel]').forEach(item => {
                    item.classList.remove('active');
                    item.setAttribute('aria-pressed', 'false');
                });
                button.classList.add('active');
                button.setAttribute('aria-pressed', 'true');
                activeScheduleChannel = button.dataset.apmChannel;
                window.open_modal('Pilih Poli dan Dokter');
                loadApmSchedules(activeScheduleChannel);
            });
        });

        window.open_modal = function(title) {
            document.getElementById('apm-schedule-title').textContent = title;
            apmScheduleModal.classList.add('show');
            resetScheduleModalIdleTimer();
        };

        function closeApmScheduleModal() {
            apmScheduleModal.classList.remove('show');
            if (scheduleModalIdleTimer) {
                clearTimeout(scheduleModalIdleTimer);
                scheduleModalIdleTimer = null;
            }
        }

        function resetScheduleModalIdleTimer() {
            if (!apmScheduleModal.classList.contains('show')) return;
            if (scheduleModalIdleTimer) clearTimeout(scheduleModalIdleTimer);
            scheduleModalIdleTimer = setTimeout(closeApmScheduleModal, 60000);
        }

        apmScheduleClose.addEventListener('click', closeApmScheduleModal);
        apmScheduleModal.addEventListener('click', event => {
            if (event.target === apmScheduleModal) closeApmScheduleModal();
        });
        ['pointermove', 'pointerdown', 'touchstart', 'keydown'].forEach(eventName => {
            apmScheduleModal.addEventListener(eventName, resetScheduleModalIdleTimer, {
                passive: true
            });
        });

        async function fetchApmSchedules(channel) {
            const response = await fetch("<?= base_url($apmRoute . '/get_jadwal') ?>", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: new URLSearchParams({
                    jenis: channel
                })
            });
            const result = await response.json();
            if (!response.ok || result.status !== true) throw new Error(result.error || 'Jadwal gagal dimuat');
            return Array.isArray(result.data) ? result.data : [];
        }

        async function loadApmSchedules(channel, quiet = false) {
            const requestSequence = ++scheduleRequestSequence;
            if (!quiet) apmScheduleGrid.innerHTML = '<div class="apm-empty"><span class="loader"></span><br><br>Memuat jadwal...</div>';
            try {
                const schedules = await fetchApmSchedules(channel);
                if (channel !== activeScheduleChannel || requestSequence !== scheduleRequestSequence) return;
                apmScheduleGrid.innerHTML = '';
                if (schedules.length === 0) {
                    apmScheduleGrid.innerHTML = '<div class="apm-empty">Mohon maaf, jadwal layanan tidak tersedia saat ini.</div>';
                    return;
                }
                schedules.forEach(row => {
                    const schedule = document.createElement('button');
                    schedule.type = 'button';
                    schedule.className = 'apm-schedule';
                    const poli = document.createElement('strong');
                    poli.textContent = row.NAMA || '-';
                    const doctor = document.createElement('span');
                    doctor.textContent = row.fullname || '';
                    const time = document.createElement('span');
                    time.textContent = (row.JAM_MULAI || '-') + ' - ' + (row.JAM_SELESAI || '-');
                    schedule.append(poli, doctor, time);
                    schedule.addEventListener('click', () => takeApmRegularQueue({
                        channel,
                        jadwal: row.ID,
                        poli: row.IDPOLY,
                        dpjp: row.DPJP
                    }));
                    apmScheduleGrid.appendChild(schedule);
                });
            } catch (error) {
                if (channel !== activeScheduleChannel || requestSequence !== scheduleRequestSequence) return;
                apmScheduleGrid.innerHTML = '';
                const message = document.createElement('div');
                message.className = 'apm-empty';
                message.textContent = error.message || 'Jadwal gagal dimuat.';
                apmScheduleGrid.appendChild(message);
            }
        }

        async function validateApmSchedule(selection) {
            const schedules = await fetchApmSchedules(selection.channel);
            return schedules.some(row => String(row.ID) === String(selection.jadwal) &&
                String(row.IDPOLY) === String(selection.poli) &&
                String(row.DPJP) === String(selection.dpjp));
        }

        function confirmContinueQueueWithoutPrint() {
            queuePrintChoiceOverlay.classList.add('show');
            return new Promise(resolve => {
                const finish = answer => {
                    queuePrintChoiceOverlay.classList.remove('show');
                    queuePrintChoiceNo.onclick = null;
                    queuePrintChoiceYes.onclick = null;
                    resolve(answer);
                };
                queuePrintChoiceNo.onclick = () => finish(false);
                queuePrintChoiceYes.onclick = () => finish(true);
            });
        }

        async function saveApmRegularQueue(selection) {
            const response = await fetch("<?= base_url($apmRoute . '/create_antrian_regular') ?>", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: new URLSearchParams(selection)
            });
            const result = await response.json();
            if (!response.ok || result.status !== true) throw new Error(result.error || 'Antrean gagal disimpan');
            return result;
        }

        function showUnprintedQueueNumber(queueNumber) {
            showStatus('error', 'Antrean Diproses Tanpa Tiket', 'Nomor antrean Anda tetap aktif. Silakan catat atau foto nomor antrean di atas dan tunjukkan kepada petugas.');
            statusQueueNumber.textContent = queueNumber || '-';
            statusQueueNumber.classList.add('show');
        }

        async function takeApmRegularQueue(selection) {
            showStatus('loading', 'Mencetak Antrean', 'Mohon tunggu, tiket antrean sedang disiapkan.');
            let printAttempted = false;
            let printConfirmed = false;
            try {
                const scheduleAvailable = await validateApmSchedule(selection);
                if (!scheduleAvailable) {
                    await loadApmSchedules(selection.channel, true);
                    throw new Error('Jadwal poli atau dokter ini sudah berakhir. Silakan pilih jadwal lain yang tersedia.');
                }
                printAttempted = true;
                const deviceId = await getApmLegacyDeviceId();
                const printPromise = waitSocketEvent('printantrean', '<?= $apmQueueId ?>');
                const sendResponse = await fetch("<?= base_url($apmRoute . '/send_antrean_register') ?>", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: new URLSearchParams({
                        ...selection,
                        queueId: '<?= $apmQueueId ?>',
                        deviceId
                    })
                });
                const sendResult = await sendResponse.json();
                if (!sendResponse.ok || sendResult.status !== true) throw new Error(sendResult.error || 'Antrean gagal dikirim ke printer');
                const queueNumber = sendResult.data?.antrean || '';
                const socketData = await printPromise;
                if (socketData.success !== true) throw new Error(socketData.error || 'Tiket antrean gagal dicetak');
                printConfirmed = true;

                const saveResult = await saveApmRegularQueue(selection);
                const savedQueue = saveResult.data?.antrean || queueNumber;
                closeApmScheduleModal();
                showStatus('success', 'Antrean Berhasil Dicetak', 'Silakan menunggu nomor antrean Anda dipanggil.');
                if (savedQueue) {
                    statusQueueNumber.textContent = savedQueue;
                    statusQueueNumber.classList.add('show');
                }
            } catch (error) {
                if (printAttempted && !printConfirmed) {
                    const continueQueue = await confirmContinueQueueWithoutPrint();
                    if (continueQueue) {
                        try {
                            const saveResult = await saveApmRegularQueue(selection);
                            closeApmScheduleModal();
                            showUnprintedQueueNumber(saveResult.data?.antrean || '');
                            return;
                        } catch (saveError) {
                            showStatus('error', 'Antrean Belum Berhasil', saveError.message || 'Antrean gagal disimpan. Silakan meminta bantuan petugas.');
                            return;
                        }
                    }
                    showStatus('error', 'Pengambilan Antrean Dibatalkan', 'Antrean tidak dibuat. Silakan mencoba kembali atau meminta bantuan petugas.');
                    return;
                }
                showStatus('error', 'Antrean Belum Berhasil', error.message === 'SOCKET_TIMEOUT' ?
                    'Printer tidak merespons. Silakan meminta bantuan petugas.' :
                    (error.message || 'Silakan meminta bantuan petugas.'));
            }
        }

        keyboardRows.forEach(characters => {
            const row = document.createElement('div');
            row.className = 'key-row';
            [...characters].forEach(character => row.appendChild(makeKey(character, '', () => {
                if (input.value.length < input.maxLength) input.value += character;
            })));
            document.getElementById('keyboard').appendChild(row);
        });

        const actionRow = document.createElement('div');
        actionRow.className = 'key-row';
        actionRow.appendChild(makeKey('HAPUS', 'key-wide', () => input.value = input.value.slice(0, -1)));
        actionRow.appendChild(makeKey('HAPUS SEMUA', 'key-clear', () => input.value = ''));
        document.getElementById('keyboard').appendChild(actionRow);

        function makeKey(label, className, action) {
            const key = document.createElement('button');
            key.type = 'button';
            key.className = 'key ' + className;
            key.textContent = label;
            key.addEventListener('click', () => {
                action();
                input.focus({
                    preventScroll: true
                });
            });
            return key;
        }

        function showStatus(type, title, message) {
            statusCard.className = 'status-card' + (type === 'error' ? ' error' : '');
            statusIcon.innerHTML = type === 'loading' ? '<span class="loader"></span>' : (type === 'success' ? '<i class="fas fa-check"></i>' : '<i class="fas fa-times"></i>');
            statusTitle.textContent = title;
            statusQueueNumber.textContent = '';
            statusQueueNumber.setAttribute('aria-label', 'Nomor antrean');
            statusQueueNumber.classList.remove('show');
            statusMessage.textContent = message;
            statusClose.style.display = type === 'loading' ? 'none' : 'block';
            overlay.classList.add('show');
        }

        statusClose.addEventListener('click', () => {
            overlay.classList.remove('show');
            if (statusTitle.textContent === 'Reservasi Berhasil') {
                showApmServiceMenu();
            } else {
                input.focus();
            }
        });

        input.addEventListener('input', () => input.value = input.value.toUpperCase().replace(/[^A-Z0-9]/g, ''));

        function showVerificationFailure(error, kodebooking = activeBooking) {
            const message = error && error.message ? error.message : 'Verifikasi biometrik gagal.';
            overlay.classList.remove('show');
            biometricOverlay.classList.remove('show');
            verificationFailureMessage.textContent = message;
            verificationFailureContinue.disabled = false;
            verificationFailureOverlay.classList.add('show');

            verificationFailureCancel.onclick = () => {
                verificationFailureOverlay.classList.remove('show');
                submitButton.disabled = false;
                input.focus();
            };
            verificationFailureContinue.onclick = async () => {
                verificationFailureContinue.disabled = true;
                verificationFailureOverlay.classList.remove('show');
                await directCheckin(kodebooking, true);
            };
        }

        async function loadFaceModels() {
            if (modelsReady) return;
            if (typeof faceapi === 'undefined') throw new Error('Komponen pengenal wajah gagal dimuat. Periksa koneksi internet APM.');
            await Promise.all([
                faceapi.nets.ssdMobilenetv1.loadFromUri(modelUrl),
                faceapi.nets.faceLandmark68Net.loadFromUri(modelUrl),
                faceapi.nets.faceRecognitionNet.loadFromUri(modelUrl)
            ]);
            modelsReady = true;
        }

        async function openCamera(mode = 'checkin') {
            cameraMode = mode;
            cameraOverlay.classList.add('show');
            cameraVerify.disabled = true;
            cameraMessage.textContent = 'Menyiapkan kamera dan pengenal wajah...';
            try {
                await loadFaceModels();
                if (!navigator.mediaDevices || !navigator.mediaDevices.getUserMedia) {
                    throw new Error('Kamera hanya dapat digunakan melalui HTTPS atau localhost.');
                }
                cameraStream = await navigator.mediaDevices.getUserMedia({
                    video: {
                        facingMode: 'user',
                        width: {
                            ideal: 640
                        },
                        height: {
                            ideal: 480
                        }
                    },
                    audio: false
                });
                cameraVideo.srcObject = cameraStream;
                await cameraVideo.play();
                cameraMessage.textContent = 'Posisikan wajah di dalam garis, lalu sentuh Verifikasi Wajah.';
                cameraVerify.disabled = false;
            } catch (error) {
                closeCamera();
                if (mode === 'checkin') showVerificationFailure(error);
                else {
                    showStatus('error', 'Kamera Tidak Tersedia', error.message || 'Kamera tidak dapat digunakan.');
                    submitButton.disabled = false;
                }
            }
        }

        function closeCamera() {
            if (cameraStream) cameraStream.getTracks().forEach(track => track.stop());
            cameraStream = null;
            cameraVideo.srcObject = null;
            cameraOverlay.classList.remove('show');
        }

        cameraCancel.addEventListener('click', () => {
            closeCamera();
            submitButton.disabled = false;
            input.focus();
        });

        function captureCameraJpeg(video) {
            const canvas = document.createElement('canvas');
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            if (!canvas.width || !canvas.height) throw new Error('Frame kamera belum siap. Silakan coba kembali.');
            const context = canvas.getContext('2d');
            context.drawImage(video, 0, 0, canvas.width, canvas.height);
            return canvas.toDataURL('image/jpeg', 0.9);
        }

        cameraVerify.addEventListener('click', async () => {
            cameraVerify.disabled = true;
            cameraMessage.textContent = 'Mendeteksi wajah...';
            try {
                const detection = await faceapi.detectSingleFace(cameraVideo).withFaceLandmarks().withFaceDescriptor();
                if (!detection) throw new Error('Wajah tidak terdeteksi. Pastikan wajah terlihat jelas dan pencahayaan cukup.');
                const encoding = Array.from(detection.descriptor);
                const image = captureCameraJpeg(cameraVideo);
                if (cameraMode === 'test') {
                    const identity = deviceTestCard ? deviceTestCard.value.replace(/\D/g, '').trim() : '';
                    closeCamera();
                    showStatus('loading', 'Menguji Face Recognition', 'Wajah terdeteksi dan sedang dicari pada database FRISTA...');
                    try {
                        const response = await fetch("<?= base_url($apmRoute . '/apm_face_recognition_test') ?>", {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/x-www-form-urlencoded',
                                'X-Requested-With': 'XMLHttpRequest'
                            },
                            body: new URLSearchParams({
                                identity: identity,
                                encoding: JSON.stringify(encoding),
                                image: image
                            })
                        });
                        const result = await response.json();
                        if (!response.ok || result.success !== true) throw new Error(result.error || 'Wajah tidak dikenali oleh FRISTA');
                        const statusTitle = result.verificationStatus === 'ENROLLED' ?
                            'Perekaman dan Verifikasi Berhasil' :
                            (result.verificationStatus === 'ALREADY_REGISTERED' ?
                                'Sudah Diverifikasi Hari Ini' :
                                'Verifikasi Wajah Berhasil');
                        showStatus('success', statusTitle, result.message);
                    } catch (error) {
                        showStatus('error', 'Recognition Belum Berhasil', error.message || 'FRISTA gagal mengenali wajah.');
                    }
                    return;
                }
                closeCamera();
                showStatus('loading', 'Memverifikasi Wajah', 'Mohon tunggu, wajah sedang dicocokkan dengan data FRISTA.');
                await processCheckin(activeBooking, encoding, image);
            } catch (error) {
                cameraMessage.textContent = error.message;
                cameraVerify.disabled = false;
            }
        });

        async function processCheckin(kodebooking, encoding, image) {
            try {
                const response = await fetch("<?= base_url($apmRoute . '/apm_checkin') ?>", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: new URLSearchParams({
                        kodebooking,
                        encoding: JSON.stringify(encoding),
                        image: image
                    })
                });
                const result = await response.json();
                if (!response.ok || result.success !== true) throw new Error(result.error || 'Check-in gagal');
                await finishQueuePrinting(kodebooking);
                input.value = '';
            } catch (error) {
                if (showQueuePrintError(error)) return;
                showVerificationFailure(error, kodebooking);
            } finally {
                submitButton.disabled = false;
            }
        }

        async function directCheckin(kodebooking = activeBooking, continueWithoutVerification = false) {
            biometricOverlay.classList.remove('show');
            showStatus('loading', 'Memproses Check-in', 'Mohon tunggu, check-in pasien sedang diproses.');
            let checkinCompleted = false;
            try {
                const response = await fetch("<?= base_url($apmRoute . '/apm_checkin_direct') ?>", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: new URLSearchParams({
                        kodebooking: kodebooking,
                        reprint: activeReprint ? '1' : '0'
                    })
                });
                const result = await response.json();
                if (!response.ok || result.success !== true) throw new Error(result.error || 'Check-in gagal');
                checkinCompleted = true;
                await finishQueuePrinting(kodebooking, activeIsAdmitted, continueWithoutVerification);
            } catch (error) {
                if (showQueuePrintError(error)) return;
                showStatus(
                    'error',
                    checkinCompleted ? 'Cetak Antrean Belum Berhasil' : 'Check-in Belum Berhasil',
                    checkinCompleted ?
                    'Check-in sudah berhasil, tetapi tiket belum tercetak. Silakan meminta bantuan petugas admisi.' :
                    (error.message || 'Silakan meminta bantuan petugas.')
                );
            } finally {
                submitButton.disabled = false;
            }
        }

        async function finishQueuePrinting(kodebooking, isReprint = activeIsAdmitted, continueWithoutVerification = false) {
            if (!continueWithoutVerification && !activeIsAdmitted && !activeIsNewPatient) {
                clinicChoiceOverlay.classList.add('show');
                return new Promise((resolve, reject) => {
                    clinicChoiceNo.onclick = async () => {
                        clinicChoiceOverlay.classList.remove('show');
                        try {
                            await printQueueWithMessage(kodebooking, false);
                            resolve();
                        } catch (error) {
                            reject(error);
                        }
                    };

                    clinicChoiceYes.onclick = async () => {
                        clinicChoiceOverlay.classList.remove('show');
                        showStatus('loading', 'Mendaftarkan ke Klinik', 'Mohon tunggu, pendaftaran mandiri ke poli sedang diproses...');
                        try {
                            const admResponse = await fetch("<?= base_url($apmRoute . '/apm_direct_admission') ?>", {
                                method: 'POST',
                                headers: {
                                    'Content-Type': 'application/x-www-form-urlencoded',
                                    'X-Requested-With': 'XMLHttpRequest'
                                },
                                body: new URLSearchParams({
                                    kodebooking: kodebooking
                                })
                            });
                            const admResult = await admResponse.json();
                            if (!admResponse.ok || admResult.success !== true) {
                                throw new Error(admResult.error || admResult.message || 'Pendaftaran ke klinik gagal');
                            }

                            const queueNumber = admResult.antrean || activeQueueNumber || '';
                            showStatus('loading', 'Mencetak Antrean Poli', 'Mohon tunggu tiket antrean poli sedang dicetak.');
                            await printAdmissionQueue(kodebooking);
                            input.value = '';
                            showStatus(
                                'success',
                                'Pendaftaran Poli Berhasil',
                                'Pendaftaran rawat jalan berhasil diproses. Silakan langsung menuju ruang tunggu poli untuk menunggu panggilan dokter.'
                            );
                            if (queueNumber) {
                                statusQueueNumber.textContent = queueNumber;
                                statusQueueNumber.classList.add('show');
                            }
                            resolve();
                        } catch (error) {
                            if (showQueuePrintError(error)) return;
                            const queueNumber = activeQueueNumber || '';
                            const failReason = error.message || 'Pendaftaran langsung ke klinik tidak dapat diproses.';

                            showStatus(
                                'loading',
                                'Mengalihkan ke Loket Admisi',
                                failReason + ' Sedang menyiapkan nomor antrean loket admisi...'
                            );
                            try {
                                await printAdmissionQueue(kodebooking);
                                input.value = '';
                                showStatus(
                                    'error',
                                    'Pendaftaran Mandiri Gagal',
                                    failReason + ' Silakan menunggu panggilan di loket admisi dengan nomor antrean berikut untuk diproses petugas.'
                                );
                                if (queueNumber) {
                                    statusQueueNumber.textContent = queueNumber;
                                    statusQueueNumber.classList.add('show');
                                }
                                resolve();
                            } catch (printErr) {
                                if (showQueuePrintError(printErr)) return;
                                input.value = '';
                                showStatus(
                                    'error',
                                    'Pendaftaran Mandiri Gagal',
                                    failReason + ' Silakan menuju ke loket admisi dengan nomor antrean berikut untuk dibantu petugas.'
                                );
                                if (queueNumber) {
                                    statusQueueNumber.textContent = queueNumber;
                                    statusQueueNumber.classList.add('show');
                                }
                                resolve();
                            }
                        }
                    };
                });
            }
            return printQueueWithMessage(kodebooking, isReprint);
        }

        async function printQueueWithMessage(kodebooking, isReprint) {
            showStatus('loading', isReprint ? 'Mencetak Ulang Antrean' : 'Mencetak Antrean', 'Mohon tunggu tiket antrean sedang dicetak.');
            await printAdmissionQueue(kodebooking);
            input.value = '';
            showStatus('success', isReprint ? 'Antrean Berhasil Dicetak Ulang' : 'Antrean Berhasil Dicetak', isReprint ?
                'Antrean berhasil dicetak ulang.' :
                'Silakan menunggu panggilan admisi untuk diproses pendaftaran.');
            if (activeQueueNumber) {
                statusQueueNumber.textContent = activeQueueNumber;
                statusQueueNumber.classList.add('show');
            }
        }

        async function printAdmissionQueue(kodebooking) {
            try {
                const deviceId = await getApmLegacyDeviceId();
                const printPromise = waitSocketEvent('printantrean', '<?= $apmQueueId ?>');
                const response = await fetch("<?= base_url($apmRoute . '/apm_print_antrean') ?>", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: new URLSearchParams({
                        kodebooking,
                        queueId: '<?= $apmQueueId ?>',
                        deviceId
                    })
                });
                const result = await response.json();
                if (!response.ok || result.success !== true) throw new Error(result.error || 'Antrean gagal dikirim ke printer');
                const socketData = await printPromise;
                if (socketData.success !== true) throw new Error(socketData.error || 'Tiket antrean gagal dicetak');
            } catch (error) {
                error.isQueuePrintError = true;
                error.queueNumber = activeQueueNumber;
                throw error;
            }
        }

        function showQueuePrintError(error) {
            if (!error || error.isQueuePrintError !== true) return false;
            const queue = error.queueNumber || activeQueueNumber || '-';
            showStatus('error', 'Antrean Gagal Dicetak', 'Silakan catat atau foto nomor antrean di atas dan tunjukkan kepada petugas.');
            statusQueueNumber.textContent = queue;
            statusQueueNumber.classList.add('show');
            return true;
        }

        async function prepareBiometricCheckin(kodebooking) {
            const response = await fetch("<?= base_url($apmRoute . '/apm_fingerprint_prepare') ?>", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: new URLSearchParams({
                    kodebooking: kodebooking
                })
            });
            const result = await response.json();
            if (!response.ok || result.success !== true) throw new Error(result.error || 'Data biometrik tidak dapat disiapkan');
            return result;
        }

        async function completeValidatedCheckin(kodebooking) {
            const response = await fetch("<?= base_url($apmRoute . '/apm_fingerprint_checkin') ?>", {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: new URLSearchParams({
                    kodebooking: kodebooking
                })
            });
            const result = await response.json();
            if (!response.ok || result.success !== true) throw new Error(result.error || 'Check-in gagal');
            await finishQueuePrinting(kodebooking);
        }

        async function autobiometrikCheckin(kodebooking, modality) {
            biometricOverlay.classList.remove('show');
            const isFace = modality === 'face';
            const startMethod = isFace ? 'startFace' : 'startFingerprint';
            const stopMethod = isFace ? 'stopFace' : 'stopFingerprint';
            const title = isFace ? 'Siapkan Wajah Anda' : 'Siapkan Jari Anda';
            const instruction = isFace ?
                'Aplikasi Face Recognition sedang dibuka. Ikuti proses pengambilan wajah.' :
                'Aplikasi fingerprint sedang dibuka. Tempelkan jari pada perangkat.';
            showStatus('loading', title, instruction);
            try {
                const prepareResult = await prepareBiometricCheckin(kodebooking);
                if (!window.apmFingerprint) throw new Error('Komponen AutoBiometrik belum dimuat');

                await window.apmFingerprint[startMethod](prepareResult.noKartu);
                await window.apmFingerprint.waitForValidation(
                    "<?= base_url($apmRoute . '/apm_fingerprint_status') ?>",
                    kodebooking,
                    message => statusMessage.textContent = message,
                    60000,
                    10000,
                    isFace ? 'wajah' : 'fingerprint'
                );
                await window.apmFingerprint[stopMethod]().catch(() => {});
                await completeValidatedCheckin(kodebooking);
            } catch (error) {
                if (window.apmFingerprint) await window.apmFingerprint[stopMethod]().catch(() => {});
                if (showQueuePrintError(error)) return;
                showVerificationFailure(error, kodebooking);
            } finally {
                submitButton.disabled = false;
            }
        }

        function autobiometrikFingerprintCheckin(kodebooking = activeBooking) {
            return autobiometrikCheckin(kodebooking, 'fingerprint');
        }

        function autobiometrikFaceCheckin(kodebooking = activeBooking) {
            return autobiometrikCheckin(kodebooking, 'face');
        }

        async function afterFingerprintCheckin(kodebooking = activeBooking) {
            biometricOverlay.classList.remove('show');
            showStatus('loading', 'Siapkan Jari Anda', 'Menunggu pembacaan sidik jari melalui AFTER.');
            try {
                const prepareResult = await prepareBiometricCheckin(kodebooking);
                if (typeof window.waitFingerprintSocket !== 'function') throw new Error('Komponen pembacaan AFTER belum dimuat');

                const deviceId = await getApmLegacyDeviceId();
                const capturePromise = window.waitFingerprintSocket(prepareResult.noKartu, 60000);
                const triggerResponse = await fetch("<?= base_url($apmRoute . '/apm_trigger_fingerprint') ?>", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: new URLSearchParams({
                        identity: prepareResult.noKartu,
                        deviceId
                    })
                });
                const triggerResult = await triggerResponse.json();
                if (!triggerResponse.ok || triggerResult.status !== true) throw new Error(triggerResult.message || 'Perintah AFTER gagal dikirim');

                const captured = await capturePromise;
                const verifyResponse = await fetch("<?= base_url($apmRoute . '/apm_fingerprint_after_test') ?>", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: new URLSearchParams({
                        identity: prepareResult.noKartu,
                        minutiae: captured.minutiae || ''
                    })
                });
                const verifyResult = await verifyResponse.json();
                if (!verifyResponse.ok || verifyResult.success !== true) throw new Error(verifyResult.error || 'Verifikasi AFTER gagal');
                await directCheckin(kodebooking);
            } catch (error) {
                showVerificationFailure(error, kodebooking);
            }
        }

        async function fristaFaceCheckin(kodebooking = activeBooking) {
            activeBooking = kodebooking;
            biometricOverlay.classList.remove('show');
            await openCamera('checkin');
        }

        // Ubah dua nilai ini untuk menentukan provider biometrik check-in.
        const verificationMethod = {
            fingerprint: 'autobiometrik',
            face: 'frista'
        };

        document.getElementById('fingerprint-provider-label').textContent =
            verificationMethod.fingerprint === 'after' ? 'AFTER' : 'AutoBiometrik';
        document.getElementById('face-provider-label').textContent =
            verificationMethod.face === 'autobiometrik' ? 'AutoBiometrik' : 'FRISTA';

        async function runVerification(method, kodebooking = activeBooking) {
            if (activeReprint) return directCheckin(kodebooking);
            if (method === 'fingerprint') {
                if (verificationMethod.fingerprint === 'autobiometrik') return autobiometrikFingerprintCheckin(kodebooking);
                if (verificationMethod.fingerprint === 'after') return afterFingerprintCheckin(kodebooking);
                throw new Error('Metode fingerprint tidak valid: ' + verificationMethod.fingerprint);
            }
            if (method === 'face') {
                if (verificationMethod.face === 'frista') return fristaFaceCheckin(kodebooking);
                if (verificationMethod.face === 'autobiometrik') return autobiometrikFaceCheckin(kodebooking);
                throw new Error('Metode face recognition tidak valid: ' + verificationMethod.face);
            }
            if (method === 'skip') return directCheckin(kodebooking);
            throw new Error('Pilihan verifikasi tidak dikenal: ' + method);
        }

        window.apmVerification = {
            run: runVerification,
            fingerprint(kodebooking = activeBooking) {
                return runVerification('fingerprint', kodebooking);
            },
            face(kodebooking = activeBooking) {
                return runVerification('face', kodebooking);
            },
            skip(kodebooking = activeBooking) {
                return runVerification('skip', kodebooking);
            },
            getMethod() {
                return {
                    ...verificationMethod
                };
            }
        };

        chooseFace.addEventListener('click', () => runVerification('face'));
        chooseFingerprint.addEventListener('click', () => runVerification('fingerprint'));
        chooseSkip.addEventListener('click', () => runVerification('skip'));
        biometricCancel.addEventListener('click', () => {
            biometricOverlay.classList.remove('show');
            submitButton.disabled = false;
            input.focus();
        });

        if (openDeviceTest) openDeviceTest.addEventListener('click', () => deviceTestOverlay.classList.add('show'));
        if (closeDeviceTest) closeDeviceTest.addEventListener('click', () => deviceTestOverlay.classList.remove('show'));
        async function testAutoBiometrik(method, stopMethod, title, deviceName, biometricLabel) {
            const noKartu = deviceTestCard.value.replace(/\D/g, '').trim();
            if (!/^\d{13}$/.test(noKartu)) {
                showStatus('error', 'Nomor Kartu Tidak Valid', 'Masukkan nomor kartu BPJS 13 digit untuk memanggil AutoBiometrik.');
                return;
            }
            deviceTestOverlay.classList.remove('show');
            showStatus('loading', title, 'Mohon tunggu, AutoBiometrik lokal sedang membuka ' + deviceName + '...');
            try {
                if (!window.apmFingerprint) throw new Error('Komponen apmFingerprint belum dimuat');
                await window.apmFingerprint[method](noKartu);
                if (biometricLabel) {
                    const isFace = biometricLabel === 'Wajah';
                    showStatus(
                        'loading',
                        'Menunggu Verifikasi ' + biometricLabel,
                        (isFace ? 'Ikuti proses pengambilan wajah pasien.' : 'Tempelkan jari pasien.') + ' Status BPJS diperiksa setiap 10 detik.'
                    );
                    const result = await window.apmFingerprint.waitForCardValidation(
                        "<?= base_url($apmRoute . '/apm_fingerprint_test_status') ?>",
                        noKartu,
                        message => statusMessage.textContent = message,
                        60000,
                        10000,
                        isFace ? 'wajah' : 'fingerprint'
                    );
                    await window.apmFingerprint[stopMethod]().catch(() => {});
                    showStatus('success', biometricLabel + ' Valid', result.status || biometricLabel + ' pasien berhasil divalidasi.');
                    return;
                }
                showStatus('success', title + ' Terpanggil', 'Perintah berhasil dikirim ke AutoBiometrik lokal untuk membuka ' + deviceName + '.');
            } catch (error) {
                if (biometricLabel && window.apmFingerprint) {
                    await window.apmFingerprint[stopMethod]().catch(() => {});
                }
                showStatus('error', title + ' Gagal', error.message || 'AutoBiometrik lokal tidak dapat dipanggil di port 5000.');
            }
        }

        const testAutobiometrikFingerprint = document.getElementById('test-autobiometrik-fingerprint');
        const testAutobiometrikFace = document.getElementById('test-autobiometrik-face');
        if (testAutobiometrikFingerprint) testAutobiometrikFingerprint.addEventListener('click', () => {
            testAutoBiometrik('startFingerprint', 'stopFingerprint', 'AutoBiometrik Fingerprint', 'Aplikasi Sidik Jari BPJS', 'Fingerprint');
        });
        if (testAutobiometrikFace) testAutobiometrikFace.addEventListener('click', () => {
            testAutoBiometrik('startFace', 'stopFace', 'AutoBiometrik Face', 'Aplikasi Face Recognition BPJS', 'Wajah');
        });

        testFace.addEventListener('click', async () => {
            deviceTestOverlay.classList.remove('show');
            await openCamera('test');
        });
        testFingerprint.addEventListener('click', async () => {
            const identity = deviceTestCard.value.replace(/\D/g, '').trim();
            const minutiaeElement = document.getElementById('device-test-minutiae');
            let minutiae = minutiaeElement ? minutiaeElement.value.trim() : '';

            if (!/^\d{13}$|^\d{16}$/.test(identity)) {
                showStatus('error', 'Identitas Tidak Valid', 'Masukkan NIK 16 digit atau Nomor Kartu BPJS 13 digit untuk menguji AFTER.');
                return;
            }

            deviceTestOverlay.classList.remove('show');

            try {
                if (!minutiae) {
                    showStatus('loading', 'Tempelkan Jari Anda', 'Mengirim perintah ke sensor USB. Silakan tempelkan sidik jari pada alat (maks 1 menit)...');

                    const deviceId = await getApmLegacyDeviceId();
                    const capturePromise = window.waitFingerprintSocket(identity, 60000);
                    // Kirim perintah scan ke socket melalui Lsocket (PHP Backend)
                    await fetch("<?= base_url($apmRoute . '/apm_trigger_fingerprint') ?>", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/x-www-form-urlencoded',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        body: new URLSearchParams({
                            identity: identity,
                            deviceId: deviceId
                        })
                    }).catch(() => {});

                    // Tunggu hasil pindaian dari socketuser (timer timeout 1 menit / 60000 ms)
                    const captured = await capturePromise;
                    minutiae = captured.minutiae;
                }

                showStatus('loading', 'Menguji Biometrik AFTER', 'Memverifikasi sidik jari ke BPJS AFTER...');

                const response = await fetch("<?= base_url($apmRoute . '/apm_fingerprint_after_test') ?>", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: new URLSearchParams({
                        identity: identity,
                        minutiae: minutiae
                    })
                });

                const result = await response.json();
                if (!response.ok || result.success !== true) {
                    throw new Error(result.error || 'Verifikasi sidik jari AFTER gagal');
                }

                showStatus('success', 'Verifikasi AFTER Berhasil', result.message || 'Sidik jari berhasil diverifikasi oleh BPJS AFTER');
            } catch (error) {
                showStatus('error', 'Pengujian AFTER Gagal', error.message || 'Gagal memverifikasi sidik jari melalui AFTER');
            }
        });

        function confirmCheckinDestination(reservation) {
            if (checkinConfirmationResolver) checkinConfirmationResolver(false);
            checkinConfirmPatient.textContent = reservation.patientName || '-';
            checkinConfirmRm.textContent = reservation.medicalRecord || '-';
            checkinConfirmPoli.textContent = reservation.clinicName || '-';
            checkinConfirmDoctor.textContent = reservation.doctorName || '-';
            checkinConfirmQueue.textContent = reservation.antrean || '-';
            checkinConfirmOverlay.classList.add('show');
            return new Promise(resolve => {
                checkinConfirmationResolver = resolve;
            });
        }

        function closeCheckinConfirmation(confirmed) {
            checkinConfirmOverlay.classList.remove('show');
            const resolve = checkinConfirmationResolver;
            checkinConfirmationResolver = null;
            if (resolve) resolve(confirmed);
        }

        checkinConfirmCancel.addEventListener('click', () => closeCheckinConfirmation(false));
        checkinConfirmYes.addEventListener('click', () => closeCheckinConfirmation(true));

        form.addEventListener('submit', async event => {
            event.preventDefault();
            const identifier = input.value.trim().toUpperCase();
            if (!identifier) {
                showStatus('error', 'Data Belum Diisi', 'Silakan masukkan kode booking, No. RM, NIK, No. Kartu, atau No. Referensi.');
                return;
            }
            submitButton.disabled = true;
            activeBooking = '';
            activeReprint = false;
            activeIsAdmitted = false;
            activeIsNewPatient = false;
            activeQueueNumber = '';
            try {
                const response = await fetch("<?= base_url($apmRoute . '/apm_checkin_prepare') ?>", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: new URLSearchParams({
                        kodebooking: identifier
                    })
                });
                const result = await response.json();
                if (!response.ok || result.success !== true) throw new Error(result.error || 'Data reservasi gagal diperiksa');
                activeBooking = result.booking || '';
                if (!activeBooking) throw new Error('Kode booking reservasi tidak tersedia');
                activeReprint = result.isCheckedIn === true && result.isFingerprintValid === true;
                activeIsAdmitted = result.isAdmitted === true;
                activeIsNewPatient = result.isNewPatient === true;
                activeQueueNumber = result.antrean || '';
                const confirmed = await confirmCheckinDestination(result.reservation || {});
                if (!confirmed) {
                    submitButton.disabled = false;
                    input.focus();
                    return;
                }
                if (result.isJkn === true) biometricOverlay.classList.add('show');
                else await runVerification('skip', activeBooking);
            } catch (error) {
                showStatus('error', 'Check-in Belum Berhasil', error.message || 'Silakan meminta bantuan petugas.');
                submitButton.disabled = false;
            }
        });
    </script>
</body>

</html>