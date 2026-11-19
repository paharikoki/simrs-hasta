<section class="panel registration-panel service-view" data-service-view="daftar" hidden>
    <style>
        [hidden] {
            display: none !important;
        }

        .wizard-steps {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 10px;
            margin: 18px 0 26px
        }

        .wizard-step {
            padding: 13px 8px;
            border-radius: 13px;
            background: #e8f0f2;
            color: #657985;
            text-align: center;
            font-weight: 700
        }

        .wizard-step.active {
            background: var(--primary);
            color: #fff
        }

        .wizard-step.done {
            background: #d8f1e7;
            color: #18734e
        }

        .wizard-page[hidden] {
            display: none
        }

        .patient-kind {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 16px;
            margin-bottom: 22px
        }

        .kind-button {
            min-height: 100px;
            border: 2px solid var(--primary-border);
            border-radius: 18px;
            background: var(--surface-alt);
            color: var(--navy);
            font-size: 22px;
            font-weight: 700;
            cursor: pointer
        }

        .kind-button i {
            display: block;
            margin-bottom: 8px;
            color: var(--primary);
            font-size: 30px
        }

        .kind-button.active {
            border-color: var(--primary);
            background: var(--primary-soft);
            box-shadow: 0 0 0 4px rgba(var(--primary-rgb), .12)
        }

        .patient-search {
            display: grid;
            grid-template-columns: 1fr 180px;
            gap: 12px;
            margin-bottom: 14px
        }

        .patient-search-box {
            padding: 20px;
            margin-bottom: 22px;
            border: 2px solid #d3e6ea;
            border-radius: 20px;
            background: var(--surface-alt);
        }

        .search-methods {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 10px;
            margin-bottom: 18px
        }

        .search-method {
            min-height: 62px;
            border: 2px solid var(--primary-border);
            border-radius: 13px;
            background: #fff;
            color: var(--navy);
            font-size: 17px;
            font-weight: 700;
            cursor: pointer
        }

        .search-method.active {
            border-color: var(--primary);
            background: var(--primary-soft);
            color: var(--primary-dark)
        }

        .search-input-wrap label {
            display: block;
            margin-bottom: 7px;
            font-size: 17px;
            font-weight: 700
        }

        .search-input-wrap input {
            width: 100%;
            min-height: 64px;
            padding: 10px 18px;
            border: 3px solid var(--primary-border);
            border-radius: 14px;
            font-size: 22px;
            outline: none
        }

        .search-input-wrap input:focus {
            border-color: var(--primary);
            box-shadow: 0 0 0 4px rgba(var(--primary-rgb), .12)
        }

        .search-button {
            border: 0;
            border-radius: 13px;
            background: var(--primary);
            color: #fff;
            font-size: 18px;
            font-weight: 700;
            cursor: pointer;
            box-shadow: 0 4px 0 var(--primary-dark)
        }

        .wizard-actions {
            display: flex;
            justify-content: space-between;
            gap: 14px;
            margin-top: 25px
        }

        .wizard-actions button {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            min-width: 180px;
            min-height: 64px;
            padding: 0 24px;
            border: 0;
            border-radius: 15px;
            font-size: 19px;
            font-weight: 700;
            line-height: 1.2;
            white-space: nowrap;
            cursor: pointer
        }

        .wizard-next {
            margin-left: auto;
            background: linear-gradient(135deg, var(--primary), var(--primary-dark));
            color: #fff
        }

        .wizard-back {
            background: #e7eef0;
            color: var(--navy)
        }

        .wizard-cancel {
            background: #dc5454;
            color: #fff
        }

        .review-list {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px 20px
        }

        .review-item {
            padding: 14px 16px;
            border-radius: 13px;
            background: #f2f8f9
        }

        .review-item small {
            display: block;
            margin-bottom: 4px;
            color: var(--muted)
        }

        .review-item strong {
            font-size: 18px
        }

        .review-group {
            grid-column: 1/-1;
            margin: 12px 0 0;
            color: var(--primary-dark);
            font-size: 21px
        }

        .field-hint {
            margin: 7px 0 0;
            color: var(--muted);
            font-size: 15px
        }

        .search-status {
            min-height: 52px;
            padding: 13px 16px;
            border-radius: 12px;
            background: #eaf5f7;
            color: var(--primary-dark);
            font-weight: 700
        }

        .search-status.success {
            background: #dff4e9;
            color: #18734e
        }

        .search-status.error {
            background: #fde7e7;
            color: #a93636
        }

        @media(max-width:850px) {
            .wizard-steps {
                grid-template-columns: 1fr 1fr
            }

            .patient-search {
                grid-template-columns: 1fr
            }

            .search-methods {
                grid-template-columns: 1fr
            }

            .search-button {
                min-height: 58px
            }

            .review-list {
                grid-template-columns: 1fr
            }

            .review-group {
                grid-column: auto
            }
        }
    </style>

    <h2>Reservasi Kunjungan</h2>
    <p class="helper">Ikuti langkah reservasi sampai pemeriksaan akhir.</p>
    <div class="wizard-steps">
        <div class="wizard-step active" data-step-indicator="1">1. Pasien</div>
        <div class="wizard-step" data-step-indicator="2">2. Kunjungan</div>
        <div class="wizard-step" data-step-indicator="3">3. Pembayaran</div>
        <div class="wizard-step" data-step-indicator="4">4. Review</div>
    </div>

    <form id="form-apm-daftar" autocomplete="off">
        <div class="wizard-page" data-step-page="1">
            <div class="patient-kind">
                <button type="button" class="kind-button active" data-patient-kind="lama"><i class="fas fa-user-check"></i>PASIEN LAMA</button>
                <button type="button" class="kind-button" data-patient-kind="baru"><i class="fas fa-user-plus"></i>PASIEN BARU</button>
            </div>
            <input type="hidden" id="daftar-jenis-pasien" name="jenis_pasien" value="lama">
            <input type="hidden" id="daftar-id-pasien" name="id_pasien">
            <div id="patient-search-area">
                <div class="patient-search-box">
                    <div class="search-methods">
                        <button type="button" class="search-method active" data-search-type="rm"><i class="fas fa-notes-medical"></i> NOMOR RM</button>
                        <button type="button" class="search-method" data-search-type="nik"><i class="fas fa-address-card"></i> NIK</button>
                        <button type="button" class="search-method" data-search-type="kartu"><i class="fas fa-id-card"></i> NOMOR KARTU</button>
                    </div>
                    <input type="hidden" id="patient-search-type" value="rm">
                    <div class="patient-search">
                        <div class="search-input-wrap">
                            <label for="patient-search-value" id="patient-search-label">Masukkan Nomor Rekam Medis</label>
                            <input type="text" id="patient-search-value" inputmode="numeric" placeholder="Contoh: 00123456">
                        </div>
                        <button type="button" class="search-button" id="patient-search-button"><i class="fas fa-search"></i> CARI PASIEN</button>
                    </div>
                    <div class="search-status" id="patient-search-status"><i class="fas fa-info-circle"></i> Pilih metode pencarian lalu masukkan data pasien.</div>
                </div>
            </div>
            <div class="registration-grid" id="patient-fields">
                <div class="registration-field"><label for="daftar-nomr">Nomor RM</label><input type="text" id="daftar-nomr" name="nomr" placeholder="Dibuat otomatis saat disimpan" readonly>
                    <p class="field-hint" id="daftar-nomr-hint">Nomor RM berasal dari data pasien yang ditemukan.</p>
                </div>
                <div class="registration-field"><label for="daftar-nama">Nama Pasien</label><input type="text" id="daftar-nama" name="nama" required readonly></div>
                <div class="registration-field"><label for="daftar-nik">NIK</label><input type="text" id="daftar-nik" name="nik" inputmode="numeric" maxlength="16" required></div>
                <div class="registration-field"><label for="daftar-tgl-lahir">Tanggal Lahir</label><input type="date" id="daftar-tgl-lahir" name="tanggal_lahir" required></div>
                <div class="registration-field"><label for="daftar-nohp">Nomor HP</label><input type="tel" id="daftar-nohp" name="nohp" inputmode="tel" required></div>
                <div class="registration-field"><label for="daftar-kartu">Nomor Kartu</label><input type="text" id="daftar-kartu" name="nomor_kartu" inputmode="numeric" maxlength="13" readonly></div>
            </div>
        </div>

        <div class="wizard-page" data-step-page="2" hidden>
            <div class="registration-grid">
                <div class="registration-field"><label for="daftar-tanggal">Tanggal Kunjungan</label><input type="date" id="daftar-tanggal" name="tanggal" value="<?= date('Y-m-d') ?>" min="<?= date('Y-m-d') ?>" required></div>
                <div class="registration-field"><label for="daftar-poli">Poliklinik</label><select id="daftar-poli" name="poli" required>
                        <option value="">Pilih poliklinik</option>
                    </select></div>
                <div class="registration-field full"><label for="daftar-dokter">DPJP dan Jam Praktik</label><select id="daftar-dokter" name="dokter" required disabled>
                        <option value="">Pilih DPJP</option>
                    </select>
                    <p class="field-hint">Hanya dokter dengan jadwal praktik pada hari kunjungan yang ditampilkan.</p>
                </div>
            </div>
        </div>

        <div class="wizard-page" data-step-page="3" hidden>
            <div class="patient-kind">
                <button type="button" class="kind-button active" data-payment="umum"><i class="fas fa-wallet"></i>UMUM</button>
                <button type="button" class="kind-button" data-payment="bpjs"><i class="fas fa-id-card"></i>BPJS</button>
            </div>
            <input type="hidden" id="daftar-pembayaran" name="pembayaran" value="umum" required>
            <div class="registration-grid" id="bpjs-fields" hidden>
                <div class="registration-field"><label for="daftar-jenis-kunjungan">Jenis Kunjungan BPJS</label><select id="daftar-jenis-kunjungan" name="jenis_kunjungan">
                        <option value="">Pilih jenis kunjungan</option>
                        <option value="1">Rujukan FKTP</option>
                        <option value="2">Rujukan Internal</option>
                        <option value="3">Kontrol</option>
                        <option value="4">Rujukan Antar-RS</option>
                    </select></div>
                <div class="registration-field"><label for="daftar-referensi">Nomor Referensi</label><input type="text" id="daftar-referensi" name="nomor_referensi" placeholder="Nomor rujukan atau surat kontrol"></div>
            </div>
        </div>

        <div class="wizard-page" data-step-page="4" hidden>
            <h3>Periksa Kembali Data Reservasi</h3>
            <p class="helper">Pastikan semua data benar sebelum melanjutkan.</p>
            <div class="review-list" id="registration-review"></div>
        </div>

        <div class="wizard-actions">
            <button type="button" class="wizard-cancel" id="wizard-cancel"><i class="fas fa-times"></i> BATAL RESERVASI</button>
            <button type="button" class="wizard-back" id="wizard-back" hidden><i class="fas fa-arrow-left"></i> KEMBALI</button>
            <button type="button" class="wizard-next" id="wizard-next">BERIKUTNYA <i class="fas fa-arrow-right"></i></button>
            <button type="submit" class="wizard-next" id="wizard-submit" hidden><i class="fas fa-check"></i> KONFIRMASI RESERVASI</button>
        </div>
    </form>
</section>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const form = document.getElementById('form-apm-daftar');
        const pages = [...document.querySelectorAll('[data-step-page]')];
        const indicators = [...document.querySelectorAll('[data-step-indicator]')];
        const back = document.getElementById('wizard-back');
        const cancel = document.getElementById('wizard-cancel');
        const next = document.getElementById('wizard-next');
        const submit = document.getElementById('wizard-submit');
        const patientType = document.getElementById('daftar-jenis-pasien');
        const searchArea = document.getElementById('patient-search-area');
        const searchStatus = document.getElementById('patient-search-status');
        const tanggal = document.getElementById('daftar-tanggal');
        const poli = document.getElementById('daftar-poli');
        const dokter = document.getElementById('daftar-dokter');
        const payment = document.getElementById('daftar-pembayaran');
        const bpjsFields = document.getElementById('bpjs-fields');
        let step = 1;

        function showStep(value) {
            step = value;
            pages.forEach(page => page.hidden = Number(page.dataset.stepPage) !== step);
            indicators.forEach(item => {
                const number = Number(item.dataset.stepIndicator);
                item.classList.toggle('active', number === step);
                item.classList.toggle('done', number < step);
            });
            back.hidden = step === 1;
            next.hidden = step === 4;
            submit.hidden = step !== 4;
            if (step === 4) renderReview();
        }

        function validateStep() {
            if (step === 1 && patientType.value === 'lama' && !document.getElementById('daftar-id-pasien').value) {
                showStatus('error', 'Pasien Belum Dipilih', 'Cari dan pilih data pasien lama terlebih dahulu.');
                return false;
            }
            if (step === 3 && !payment.value) {
                showStatus('error', 'Pembayaran Belum Dipilih', 'Pilih Umum, BPJS, atau Asuransi.');
                return false;
            }
            const invalid = pages[step - 1].querySelector(':invalid');
            if (invalid) {
                invalid.reportValidity();
                invalid.focus();
                return false;
            }
            return true;
        }
        next.addEventListener('click', () => {
            if (validateStep()) showStep(step + 1);
        });
        back.addEventListener('click', () => showStep(step - 1));
        cancel.addEventListener('click', () => {
            form.reset();
            document.getElementById('daftar-id-pasien').value = '';
            patientType.value = 'lama';
            document.getElementById('daftar-nomr').disabled = false;
            document.getElementById('daftar-nomr-hint').textContent = 'Nomor RM berasal dari data pasien yang ditemukan.';
            ['daftar-nama', 'daftar-kartu'].forEach(id => document.getElementById(id).readOnly = true);
            payment.value = 'umum';
            searchArea.hidden = false;
            bpjsFields.hidden = true;
            document.querySelectorAll('[data-patient-kind]').forEach(item => item.classList.toggle('active', item.dataset.patientKind === 'lama'));
            document.querySelectorAll('[data-payment]').forEach(item => item.classList.toggle('active', item.dataset.payment === 'umum'));
            document.querySelectorAll('[data-search-type]').forEach(item => item.classList.toggle('active', item.dataset.searchType === 'rm'));
            document.getElementById('patient-search-type').value = 'rm';
            document.getElementById('patient-search-label').textContent = 'Masukkan Nomor Rekam Medis';
            searchInput.placeholder = 'Contoh: 00123456';
            searchStatus.className = 'search-status';
            searchStatus.innerHTML = '<i class="fas fa-info-circle"></i> Pilih metode pencarian lalu masukkan data pasien.';
            showStep(1);
            showApmServiceMenu();
        });

        document.querySelectorAll('[data-patient-kind]').forEach(button => button.addEventListener('click', () => {
            document.querySelectorAll('[data-patient-kind]').forEach(item => item.classList.toggle('active', item === button));
            patientType.value = button.dataset.patientKind;
            searchArea.hidden = patientType.value === 'baru';
            document.getElementById('daftar-id-pasien').value = '';
            ['daftar-nomr', 'daftar-nama', 'daftar-nik', 'daftar-tgl-lahir', 'daftar-nohp', 'daftar-kartu'].forEach(id => document.getElementById(id).value = '');
            const nomorRm = document.getElementById('daftar-nomr');
            nomorRm.disabled = patientType.value === 'baru';
            nomorRm.readOnly = true;
            ['daftar-nama', 'daftar-kartu'].forEach(id => {
                document.getElementById(id).readOnly = patientType.value === 'lama';
            });
            document.getElementById('daftar-nomr-hint').textContent = patientType.value === 'baru' ?
                'Nomor RM akan dibuat otomatis saat reservasi disimpan.' :
                'Nomor RM berasal dari data pasien yang ditemukan.';
        }));

        const searchInput = document.getElementById('patient-search-value');
        const searchButton = document.getElementById('patient-search-button');
        const searchLabels = {
            rm: ['Masukkan Nomor Rekam Medis', 'Contoh: 00123456'],
            nik: ['Masukkan NIK', 'Masukkan 16 digit NIK'],
            kartu: ['Masukkan Nomor Kartu', 'Masukkan 13 digit nomor kartu']
        };
        document.querySelectorAll('[data-search-type]').forEach(button => button.addEventListener('click', () => {
            document.querySelectorAll('[data-search-type]').forEach(item => item.classList.toggle('active', item === button));
            document.getElementById('patient-search-type').value = button.dataset.searchType;
            document.getElementById('patient-search-label').textContent = searchLabels[button.dataset.searchType][0];
            searchInput.placeholder = searchLabels[button.dataset.searchType][1];
            searchInput.value = '';
            searchInput.focus();
        }));
        searchInput.addEventListener('keydown', event => {
            if (event.key === 'Enter') {
                event.preventDefault();
                searchButton.click();
            }
        });

        searchButton.addEventListener('click', async () => {
            const type = document.getElementById('patient-search-type').value,
                value = document.getElementById('patient-search-value').value.trim();
            if (!value) {
                showStatus('error', 'Pencarian Kosong', 'Masukkan RM, NIK, atau nomor kartu pasien.');
                return;
            }
            searchStatus.className = 'search-status';
            searchStatus.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mencari data pasien...';
            try {
                const response = await fetch("<?= base_url('antrian/apm_patient_search') ?>?" + new URLSearchParams({
                    type,
                    value
                }), {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                });
                const result = await response.json();
                if (!response.ok || result.success !== true) throw new Error(result.error || 'Pasien tidak ditemukan');
                const p = result.data;
                document.getElementById('daftar-id-pasien').value = p.ID || '';
                document.getElementById('daftar-nomr').value = p.NOMR || '';
                document.getElementById('daftar-nama').value = p.NAMA || '';
                document.getElementById('daftar-nik').value = p.NOKTP || '';
                document.getElementById('daftar-tgl-lahir').value = (p.TGLLAHIR || '').substring(0, 10);
                document.getElementById('daftar-nohp').value = p.NOHP || '';
                document.getElementById('daftar-kartu').value = p.NO_KARTU || '';
                searchStatus.className = 'search-status success';
                searchStatus.innerHTML = '<i class="fas fa-check-circle"></i> Data ditemukan. Silakan koreksi jika ada perubahan.';
            } catch (error) {
                searchStatus.className = 'search-status error';
                searchStatus.innerHTML = '<i class="fas fa-exclamation-circle"></i> ' + error.message;
                document.getElementById('daftar-id-pasien').value = '';
            }
        });

        const days = ['Minggu', 'Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'];
        const day = () => days[new Date(tanggal.value + 'T00:00:00').getDay()];
        const options = (el, rows, label, formatter = row => row.NAMA) => el.innerHTML = '<option value="">' + label + '</option>' + rows.map(row => '<option value="' + row.ID + '" data-name="' + formatter(row).replace(/"/g, '&quot;') + '">' + formatter(row) + '</option>').join('');
        async function loadPoli() {
            poli.disabled = true;
            dokter.disabled = true;
            options(dokter, [], 'Pilih DPJP');
            try {
                const r = await fetch("<?= base_url('antrian/getPoli') ?>/" + encodeURIComponent(day()));
                const rows = await r.json();
                options(poli, Array.isArray(rows) ? rows : [], 'Pilih poliklinik');
            } finally {
                poli.disabled = false;
            }
        }
        async function loadDokter() {
            dokter.disabled = true;
            options(dokter, [], 'Memuat DPJP...');
            if (!poli.value) {
                options(dokter, [], 'Pilih DPJP');
                return;
            }
            try {
                const r = await fetch("<?= base_url('antrian/getDpjp') ?>/" + encodeURIComponent(day()) + '/' + encodeURIComponent(poli.value));
                const rows = await r.json();
                options(dokter, Array.isArray(rows) ? rows : [], 'Pilih DPJP', row => row.NAMA + ' (' + (row.JAM_MULAI || '').substring(0, 5) + ' - ' + (row.JAM_SELESAI || '').substring(0, 5) + ')');
                (Array.isArray(rows) ? rows : []).forEach((row, index) => {
                    const option = dokter.options[index + 1];
                    if (!option) return;
                    option.dataset.idjadwal = row.ID_JADWAL || '';
                    option.dataset.jampraktek = (row.JAM_MULAI || '') + '-' + (row.JAM_SELESAI || '');
                });
            } finally {
                dokter.disabled = false;
            }
        }
        tanggal.addEventListener('change', loadPoli);
        poli.addEventListener('change', loadDokter);
        loadPoli();

        document.querySelectorAll('[data-payment]').forEach(button => button.addEventListener('click', () => {
            document.querySelectorAll('[data-payment]').forEach(item => item.classList.toggle('active', item === button));
            payment.value = button.dataset.payment;
            bpjsFields.hidden = payment.value !== 'bpjs';
            document.getElementById('daftar-jenis-kunjungan').required = payment.value === 'bpjs';
            document.getElementById('daftar-referensi').required = payment.value === 'bpjs';
            document.getElementById('daftar-kartu').required = payment.value === 'bpjs';
        }));

        function renderReview() {
            const review = document.getElementById('registration-review');
            review.innerHTML = '';
            const add = (label, value, group = false) => {
                const item = document.createElement(group ? 'h4' : 'div');
                item.className = group ? 'review-group' : 'review-item';
                if (group) item.textContent = label;
                else {
                    const small = document.createElement('small'),
                        strong = document.createElement('strong');
                    small.textContent = label;
                    strong.textContent = value || '-';
                    item.append(small, strong);
                }
                review.appendChild(item);
            };
            const selectedText = id => {
                const el = document.getElementById(id);
                return el.options && el.selectedIndex >= 0 ? el.options[el.selectedIndex].text : el.value;
            };
            add('Data Pasien', '', true);
            add('Jenis Pasien', patientType.value === 'lama' ? 'Pasien Lama' : 'Pasien Baru');
            add('Nomor RM', document.getElementById('daftar-nomr').value);
            add('Nama', document.getElementById('daftar-nama').value);
            add('NIK', document.getElementById('daftar-nik').value);
            add('Tanggal Lahir', document.getElementById('daftar-tgl-lahir').value);
            add('Nomor HP', document.getElementById('daftar-nohp').value);
            add('Nomor Kartu', document.getElementById('daftar-kartu').value);
            add('Kunjungan', '', true);
            add('Tanggal', tanggal.value);
            add('Poliklinik', selectedText('daftar-poli'));
            add('DPJP / Jam', selectedText('daftar-dokter'));
            add('Pembayaran', '', true);
            add('Cara Bayar', payment.value.toUpperCase());
            if (payment.value === 'bpjs') {
                add('Jenis Kunjungan', selectedText('daftar-jenis-kunjungan'));
                add('Nomor Referensi', document.getElementById('daftar-referensi').value);
            }
        }
        form.addEventListener('submit', async event => {
            event.preventDefault();
            if (!validateStep()) return;
            const doctorOption = dokter.options[dokter.selectedIndex];
            const isBpjs = payment.value === 'bpjs';
            const payload = {
                booking: '',
                rm: document.getElementById('daftar-nomr').value,
                nama: document.getElementById('daftar-nama').value,
                nik: document.getElementById('daftar-nik').value,
                tgllahir: document.getElementById('daftar-tgl-lahir').value,
                hp: document.getElementById('daftar-nohp').value,
                kartu: isBpjs ? document.getElementById('daftar-kartu').value : '',
                poli: poli.value,
                dpjp: dokter.value,
                tanggal: tanggal.value,
                jenis: isBpjs ? document.getElementById('daftar-jenis-kunjungan').value : '0',
                referensi: isBpjs ? document.getElementById('daftar-referensi').value : '',
                status: 'take',
                createddate: '<?= datenow() ?>',
                antrean: '',
                carabayar: isBpjs ? '2' : '1',
                statusantrol: isBpjs ? '0' : '1',
                idjadwal: doctorOption ? (doctorOption.dataset.idjadwal || '') : '',
                idpasien: document.getElementById('daftar-id-pasien').value,
                jenispasien: isBpjs ? 'JKN' : 'NON JKN',
                jampraktek: doctorOption ? (doctorOption.dataset.jampraktek || '') : '',
                pasienbaru: patientType.value === 'baru' ? '1' : '0'
            };
            submit.disabled = true;
            showStatus('loading', 'Menyimpan Reservasi', 'Mohon tunggu, reservasi dan nomor antrean sedang dibuat.');
            try {
                const response = await fetch("<?= base_url('bpjsantrean/checkin') ?>", {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/x-www-form-urlencoded',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: new URLSearchParams(payload)
                });
                const result = await response.json();
                if (!response.ok || result.status !== true) throw new Error(result.error || 'Reservasi gagal disimpan');
                const booking = result.data && result.data.booking ? result.data.booking : '-';
                const queue = result.data && result.data.antrean ? result.data.antrean : '-';
                showStatus('success', 'Reservasi Berhasil', 'Kode booking Anda tertera di atas. Nomor antrean: ' + queue + '.');
                statusQueueNumber.textContent = booking;
                statusQueueNumber.setAttribute('aria-label', 'Kode booking');
                statusQueueNumber.classList.add('show');
                cancel.click();
                setTimeout(() => {
                    if (overlay.classList.contains('show') && statusTitle.textContent === 'Reservasi Berhasil') {
                        overlay.classList.remove('show');
                        showApmServiceMenu();
                    }
                }, 10000);
            } catch (error) {
                showStatus('error', 'Reservasi Belum Berhasil', error.message || 'Silakan meminta bantuan petugas.');
            } finally {
                submit.disabled = false;
            }
        });
    });
</script>
