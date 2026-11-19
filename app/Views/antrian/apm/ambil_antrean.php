<section class="panel service-view" data-service-view="ambil-antrean" hidden>
    <style>
        .apm-queue-welcome {
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 34px;
            margin: 22px 0 12px;
            padding: 34px 42px;
            overflow: hidden;
            border: 2px solid var(--theme-border);
            border-radius: 24px;
            background: linear-gradient(135deg, var(--surface) 0%, var(--primary-pale) 58%, var(--primary-soft) 100%);
            box-shadow: 0 12px 30px rgba(var(--primary-rgb), .12);
            text-align: left
        }

        .apm-queue-welcome::after {
            position: absolute;
            right: -45px;
            bottom: -70px;
            width: 190px;
            height: 190px;
            border-radius: 50%;
            background: rgba(var(--primary-rgb), .09);
            content: ''
        }

        .apm-queue-welcome-logo {
            position: relative;
            z-index: 1;
            width: 155px;
            max-height: 155px;
            flex: 0 0 155px;
            object-fit: contain;
            filter: drop-shadow(0 7px 10px rgba(var(--navy-rgb), .12))
        }

        .apm-queue-welcome-copy {
            position: relative;
            z-index: 1
        }

        .apm-queue-welcome-copy span {
            display: block;
            margin-bottom: 4px;
            color: var(--primary-dark);
            font-size: 32px;
            font-weight: 800;
            letter-spacing: 1.5px;
            text-transform: uppercase
        }

        .apm-queue-welcome-copy h2 {
            margin: 0;
            color: var(--navy);
            font-size: clamp(40px, 4vw, 58px);
            line-height: 1.08
        }

        .apm-queue-welcome-copy p {
            margin: 12px 0 0;
            color: var(--muted);
            font-size: 23px;
            line-height: 1.4
        }

        .apm-queue-channels,
        .apm-schedule-grid {
            display: grid;
            grid-template-columns: repeat(2, minmax(0, 1fr));
            gap: 18px;
            margin-top: 22px
        }

        .apm-queue-button {
            min-height: 140px;
            border: 2px solid var(--primary-border);
            border-radius: 22px;
            background: linear-gradient(145deg, var(--surface), var(--primary-pale));
            color: var(--navy);
            font-size: 26px;
            font-weight: 800;
            cursor: pointer;
            box-shadow: 0 10px 24px rgba(var(--primary-rgb), .12);
            transition: transform .18s ease, border-color .18s ease, background .18s ease, box-shadow .18s ease, color .18s ease
        }

        .apm-queue-button i {
            display: block;
            margin-bottom: 12px;
            color: var(--primary);
            font-size: 38px
        }

        .apm-modal-overlay {
            position: fixed;
            inset: 0;
            z-index: 18;
            display: none;
            align-items: center;
            justify-content: center;
            padding: 28px;
            background: rgba(16, 39, 57, .72);
            backdrop-filter: blur(5px)
        }

        .apm-modal-overlay.show {
            display: flex
        }

        .apm-modal-card {
            width: min(1500px, 98vw);
            max-height: 88vh;
            overflow: auto;
            padding: 26px;
            border: 2px solid var(--theme-border);
            border-radius: 26px;
            background: var(--surface-alt);
            box-shadow: 0 24px 70px rgba(0, 0, 0, .3)
        }

        .apm-modal-header {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px
        }

        .apm-modal-header h3 {
            margin: 0;
            font-size: 28px
        }

        .apm-modal-close {
            width: 54px;
            height: 54px;
            border: 0;
            border-radius: 14px;
            background: #e7eef0;
            color: var(--navy);
            font-size: 25px;
            cursor: pointer
        }

        .apm-schedule-grid {
            grid-template-columns: repeat(3, minmax(0, 1fr))
        }

        .apm-schedule {
            min-height: 130px;
            padding: 16px;
            border: 2px solid #b9dce3;
            border-radius: 18px;
            background: #fff;
            color: var(--navy);
            cursor: pointer
        }

        .apm-schedule strong,
        .apm-schedule span {
            display: block
        }

        .apm-schedule strong {
            font-size: 20px
        }

        .apm-schedule span {
            margin-top: 6px;
            font-size: 15px;
            color: var(--muted)
        }

        .apm-schedule:hover {
            border-color: var(--primary);
            background: var(--primary-soft);
            box-shadow: 0 8px 22px rgba(var(--primary-rgb), .18)
        }

        .apm-queue-button:hover {
            border-color: var(--primary);
            background: var(--primary-soft);
            box-shadow: 0 0 0 4px rgba(var(--primary-rgb), .12)
        }

        .apm-queue-button:hover i {
            color: var(--primary)
        }

        .apm-queue-button i {
            transition: transform .18s ease, color .18s ease
        }

        .apm-queue-button.active {
            border-color: var(--primary);
            background: var(--primary-soft);
            color: var(--navy);
            box-shadow: 0 0 0 4px rgba(var(--primary-rgb), .12)
        }

        .apm-queue-button.active i {
            color: var(--primary)
        }

        .apm-queue-button:focus-visible {
            outline: 4px solid rgba(var(--primary-rgb), .28);
            outline-offset: 4px
        }

        .apm-empty {
            grid-column: 1/-1;
            padding: 32px;
            text-align: center;
            color: var(--muted);
            font-size: 20px
        }

        @media(max-width:900px) {
            .apm-schedule-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr))
            }
        }

        @media(max-width:620px) {
            .apm-queue-welcome {
                gap: 18px;
                padding: 24px 18px;
                text-align: center
            }

            .apm-queue-welcome-logo {
                width: 100px;
                max-height: 100px;
                flex-basis: 100px
            }

            .apm-queue-welcome-copy span {
                font-size: 23px
            }

            .apm-queue-welcome-copy p {
                font-size: 17px
            }

            .apm-queue-channels,
            .apm-schedule-grid {
                grid-template-columns: 1fr
            }

            .apm-queue-button {
                min-height: 100px
            }
        }
    </style>
    <button type="button" class="service-back" onclick="showApmServiceMenu()"><i class="fas fa-arrow-left"></i> KEMBALI KE PILIHAN LAYANAN</button>
    <div class="apm-queue-welcome">
        <img src="<?= UPLOAD_URL ?>images/logo/<?= LOGO_KECIL ?>" class="apm-queue-welcome-logo" alt="Logo <?= esc(METATITLE) ?>">
        <div class="apm-queue-welcome-copy">
            <span>Selamat Datang</span>
            <h2>Silakan Pilih Layanan</h2>
            <p>Sentuh jenis antrean yang Anda butuhkan untuk melanjutkan.</p>
        </div>
    </div>
    <div class="apm-queue-channels">
        <?php foreach (($display ?? []) as $row): ?>
            <?php if (!in_array((string) $row['ID'], ['1', '2'], true)) continue; ?>
            <button type="button" class="apm-queue-button" data-apm-channel="<?= esc($row['ID']) ?>" aria-pressed="false">
                <i class="fas fa-hospital-user"></i><?= esc($row['NAME']) ?>
            </button>
        <?php endforeach ?>
    </div>
    <?= $this->include('antrian/apm/jadwal_list') ?>
</section>