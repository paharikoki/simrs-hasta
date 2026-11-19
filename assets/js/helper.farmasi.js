function formatAngka(angka, max = 2) {
    let num = parseFloat(angka) || 0;
    return num.toLocaleString('id-ID', {
        minimumFractionDigits: 0,
        maximumFractionDigits: max
    });
}

function clearFormatAngka(angka) {
    if (!angka) return 0;
    return parseFloat(angka.toString().replace(/\./g, '').replace(',', '.')) || 0;
}

function roundUpToHundred(angka) {
    return Math.ceil(angka / 100) * 100;
}

function calculateFarmasiPricing({ hna = 0, diskon = 0, margin = 25, marginBpjs = 20, ppn = 0 } = {}) {
    hna = Number(hna) || 0;
    diskon = Number(diskon) || 0;
    margin = Number(margin) || 0;
    marginBpjs = Number(marginBpjs) || 0;
    ppn = Number(ppn) || 0;

    // 1. Hitung HPP
    const hpp = hna * (1 + ppn / 100) * (1 - diskon / 100);

    // 2. Hitung Harga Jual dari HPP (Cost-Plus)
    const hargaJualRaw = hpp * (1 + margin / 100);
    const hargaJualBpjsRaw = hpp * (1 + marginBpjs / 100);

    return {
        hpp,
        harga_jual: hargaJualRaw,
        harga_jual_bpjs: hargaJualBpjsRaw
    };
}

function fractionToDecimal(fraction) {
    if (!fraction) return 0;
    const str = String(fraction).trim().replace(',', '.');
    if (str.includes('/')) {
        const [numerator, denominator] = str.split('/');
        const num = parseFloat(numerator);
        const den = parseFloat(denominator);
        if (!isNaN(num) && !isNaN(den) && den !== 0) {
            return num / den;
        }
    }
    const val = parseFloat(str);
    return isNaN(val) ? 0 : val;
}

function hitungJumlahAktualRacik(bagian, volume, jmlRacikan, volRacikObat = 1) {
    const qtyRacik = parseFloat(jmlRacikan) || 0;
    const volBase = parseFloat(volRacikObat) || 1;
    let result = 0;

    if (bagian && String(bagian).trim() !== '') {
        const dec = fractionToDecimal(String(bagian).trim());
        result = Math.ceil(dec * qtyRacik);
    } else if (volume && String(volume).trim() !== '') {
        const vol = parseFloat(String(volume).replace(',', '.')) || 0;
        result = Math.ceil((vol * qtyRacik) / volBase);
    }

    return result > 0 ? result : 0;
}


function sumInputs(selector, formatrupiah = true) {
    let total = 0;
    $(selector).each(function () {
        const value = formatrupiah ? clearFormatAngka($(this).val()) : parseFloat($(this).val());
        total += value;
    });
    return total;
}

const autocompleteCache = {};
function debounce(fn, delay) {
    let timer = null;
    return function (...args) {
        clearTimeout(timer);
        timer = setTimeout(() => fn.apply(this, args), delay);
    };
}
function initObatAutocomplete(selector, url, depo = 0, supplier = 0, jkn = 0, type = 'obat') {
    const resolveUrl = typeof url === 'function' ? url : () => url;
    const resolveDepo = typeof depo === 'function' ? depo : () => depo;
    const resolveSupplier = typeof supplier === 'function' ? supplier : () => supplier;
    const resolveJkn = typeof jkn === 'function' ? jkn : () => jkn;

    $(document).on('focus', selector, function () {
        if ($(this).data('ui-autocomplete')) return;

        const autocomplete = $(this).autocomplete({
            minLength: 2,
            delay: 400,
            source: debounce(function (request, response) {
                const el = $(this.element);

                const _url = resolveUrl();
                const _depo = resolveDepo();
                const _supplier = resolveSupplier();
                const _jkn = resolveJkn();

                const key = request.term + _depo + _supplier + _jkn;
                if (autocompleteCache[key]) {
                    response(autocompleteCache[key]);
                    return;
                }

                const params = new URLSearchParams({
                    depo: _depo,
                    supplier: _supplier,
                    jkn: _jkn,
                    query: request.term
                });

                fetch(_url + '?' + params)
                    .then(async res => {
                        if (!res.ok) throw await res.json();
                        return res.json();
                    })
                    .then(result => {
                        autocompleteCache[key] = result;
                        response(result);
                    })
                    .catch(err => {
                        console.error(err);
                        toastr.error('Gagal mengambil data obat');
                        response([]);
                    });
            }, 500),
            select: function (event, ui) {
                const el = $(this);
                const id = el.data('id');
                setObatData(id, ui.item, type);
                return false;
            }
        });
        const instance = autocomplete.autocomplete('instance');
        instance._renderMenu = function (ul, items) {
            const $header = $(`
                <li class="ui-autocomplete-header ui-state-disabled">
                    <div class="autocomplete-row">
                        <div class="col-kode">Kode</div>
                        <div class="col-nama">Nama Obat</div>
                        <div class="col-satuan">Satuan</div>
                        <div class="col-stok">Stok</div>
                        <div class="col-harga">Harga</div>
                        <div class="col-golongan">Golongan</div>
                        <div class="col-komposisi">Komposisi</div>
                    </div>
                </li>
            `);
            $header
                .data('ui-autocomplete-item', { label: '', value: '' })
                .attr('aria-disabled', 'true');
            $header.appendTo(ul);

            const that = this;
            $.each(items, function (index, item) {
                that._renderItemData(ul, item);
            });
        };
        instance._renderItem = function (ul, item) {
            return $(`
                <li>
                    <div class="autocomplete-row">
                        <div class="col-kode">${item.kode}</div>
                        <div class="col-nama">${item.label}</div>
                        <div class="col-satuan">${item.satuan ?? '-'}</div>
                        <div class="col-stok">${formatAngka(item.stock, 3)}</div>
                        <div class="col-harga">${formatAngka(item.harga)}</div>
                        <div class="col-golongan">${item.golongan ?? '-'}</div>
                        <div class="col-komposisi">${item.komposisi ?? '-'}</div>
                    </div>
                </li>
            `).appendTo(ul);
        };
    });
}

function text_date(name, id, val = '', maxchar = '10', addclass = '', placeholder = '', extend = '') {
    return `
        <div class="input-group">
            <input 
                type        = "text"
                name        = "${name}"
                id          = "${id}"
                class       = "form-control form-control-sm ${addclass}"
                value       = "${val}"
                maxlength   = "${maxchar}"
                placeholder = "${placeholder}"
                data-toggle = "tooltip"
                data-placement = "top"
                title       = "${placeholder}"
                ${extend}
            />
            <label class="input-group-append btn btn-sm btn-light" for="${name}" style="margin-bottom:0px;">
                <span class="fa fa-calendar" style="padding-top:2px;"></span>
            </label>
        </div>
    `;
}

function text_(name, id, val = '', maxchar = '255', addclass = '', placeholder = '', extend = '') {
    return `
        <input
            type        = "text"
            name        = "${name}"
            id          = "${id}"
            class       = "form-control form-control-sm ${addclass}"
            value       = "${val}"
            maxlength   = "${maxchar}"
            placeholder = "${placeholder}"
            data-toggle = "tooltip"
            data-placement = "top"
            title       = "${placeholder}"
            ${extend}
        >
    `;
}

function getDatePlus(dayplus = 0, date = null) {
    let now = new Date();
    if (date) {
        const regex = /^(\d{2})-(\d{2})-(\d{4})$/;
        if (regex.test(date)) {
            const [, d, m, y] = date.match(regex);
            const parsedDate = new Date(y, m - 1, d);
            if (
                parsedDate.getFullYear() == y &&
                parsedDate.getMonth() == (m - 1) &&
                parsedDate.getDate() == d
            ) {
                now = parsedDate;
            }
        }
    }
    now.setDate(now.getDate() + dayplus);
    const year = now.getFullYear();
    const month = String(now.getMonth() + 1).padStart(2, "0");
    const day = String(now.getDate()).padStart(2, "0");

    return `${day}-${month}-${year}`;
}

function initDatepicker(options = {}) {
    const {
        selector = '.tgl-format',
        fromSel = null,
        toSel = null,
        dateFormat = 'dd-mm-yy',
        yearRange = '-1:+5',
        minDate = null,
        maxDate = null,
        numberOfMonths = 1,
        onSelect = null,
        reinit = false,
    } = options;

    const baseOpts = (extra = {}) => ({
        changeMonth: true,
        changeYear: true,
        dateFormat,
        yearRange,
        minDate,
        maxDate,
        numberOfMonths,
        ...extra
    });

    const prepare = ($el) => {
        if ($el.hasClass('hasDatepicker')) {
            if (reinit) {
                $el.datepicker('destroy');
            } else {
                return false;
            }
        }
        return true;
    };

    if (!fromSel && !toSel) {
        $(selector).each(function () {
            const $el = $(this);
            if (!prepare($el)) return;
            $el.datepicker(baseOpts({
                minDate: $el.data('min-date') || minDate,
                maxDate: $el.data('max-date') || maxDate,
                yearRange: $el.data('year-range') || yearRange,
                defaultDate: $el.data('default') || null,
                onSelect: function (dateText, inst) {
                    if (typeof onSelect === 'function') onSelect(dateText, inst, 'single');
                    $el.trigger('change');
                }
            }));
        });
        return;
    }

    const $from = $(fromSel);
    const $to = $(toSel);

    const getDateValue = ($el) => {
        if (!$el.length) return null;
        if ($el.hasClass('hasDatepicker')) {
            const pickerDate = $el.datepicker('getDate');
            if (pickerDate) return pickerDate;
        }
        const rawValue = $el.val();
        if (!rawValue) return null;
        try {
            return $.datepicker.parseDate(dateFormat, rawValue);
        } catch (e) {
            return null;
        }
    };

    const setFromLimit = () => {
        if ($to.length && $to.hasClass('hasDatepicker')) {
            const fromDate = getDateValue($from);
            $to.datepicker('option', 'minDate', fromDate || $to.data('min-date') || minDate);
        }
    };

    const setToLimit = () => {
        if ($from.length && $from.hasClass('hasDatepicker')) {
            const toDate = getDateValue($to);
            $from.datepicker('option', 'maxDate', toDate || $from.data('max-date') || maxDate);
        }
    };

    if ($from.length && prepare($from)) {
        $from.datepicker(baseOpts({
            minDate: $from.data('min-date') || minDate,
            maxDate: $from.data('max-date') || maxDate,
            yearRange: $from.data('year-range') || yearRange,
            defaultDate: $from.data('default') || null,
            onSelect: function (dateText, inst) {
                if (typeof onSelect === 'function') onSelect(dateText, inst, 'from');
                $from.trigger('change');
            },
            onClose: function () {
                setFromLimit();
            }
        }));
    }

    if ($to.length && prepare($to)) {
        $to.datepicker(baseOpts({
            minDate: $to.data('min-date') || minDate,
            maxDate: $to.data('max-date') || maxDate,
            yearRange: $to.data('year-range') || yearRange,
            defaultDate: $to.data('default') || null,
            onSelect: function (dateText, inst) {
                if (typeof onSelect === 'function') onSelect(dateText, inst, 'to');
                $to.trigger('change');
            },
            onClose: function () {
                setToLimit();
            }
        }));
    }

    $from.off('change.farmasiDateRange')
        .on('change.farmasiDateRange', setFromLimit);
    $to.off('change.farmasiDateRange')
        .on('change.farmasiDateRange', setToLimit);
}

function initDateRangeFilter(fromSel, toSel, options = {}) {
    return initDatepicker({
        fromSel,
        toSel,
        yearRange: '-1:+0',
        ...options
    });
}

function initTimepicker() {
    $(".waktu-format:not(.hasDatepicker)").each(function () {
        $(this).datetimepicker({
            changeMonth: true,
            changeYear: true,
            dateFormat: "dd-mm-yy",
            timeFormat: "HH:mm",
            minDate: $(this).data('min-date') || null,
            maxDate: $(this).data('max-date') || null,
            yearRange: $(this).data('year-range') || "-1:+5",
            defaultDate: $(this).data('default') || null,
        });
    });
}

function formToParams(formId) {
    return new URLSearchParams($(formId).serialize());
}

async function postFetch(url, body) {
    const options = { method: "POST" };
    if (body instanceof FormData) {
        options.body = body;
    } else if (body instanceof URLSearchParams) {
        options.body = body;
        options.headers = { "Content-Type": "application/x-www-form-urlencoded" };
    } else {
        options.body = JSON.stringify(body);
        options.headers = { "Content-Type": "application/json" };
    }
    const res = await fetch(url, options);
    const data = await res.json();
    if (!res.ok) throw data;
    return data;
}

function validateForm(formSelector, options = {}) {
    const {
        errorMessage = "Masih ada data yang belum lengkap",
        autocompleteClass = "autocomplete-obat",
        autocompleteHiddenId = "#obat_value{id}",
    } = options;
    let isValid = true;
    let firstError = null;
    const form = document.querySelector(formSelector);
    if (!form) {
        console.warn(`validateForm: form "${formSelector}" tidak ditemukan`);
        return false;
    }
    form.querySelectorAll('.is-invalid')
        .forEach(el => el.classList.remove('is-invalid'));
    form.querySelectorAll('.required').forEach(input => {
        if (input.disabled || input.readOnly || input.offsetParent === null) return;
        const value = input.value.trim();
        if (!value) {
            isValid = false;
            input.classList.add('is-invalid');
            if (!firstError) firstError = input;
            return;
        }
        if (autocompleteClass && input.classList.contains(autocompleteClass)) {
            const id = input.dataset.id;
            const hiddenSelector = autocompleteHiddenId.replace('{id}', id);
            const hiddenInput = form.querySelector(hiddenSelector);
            if (!hiddenInput || !hiddenInput.value) {
                isValid = false;
                input.classList.add('is-invalid');
                if (!firstError) firstError = input;
            }
        }
    });
    if (firstError) {
        firstError.focus();
        toastr.error(errorMessage);
    }
    return isValid;
}

function _doRedirect(action, url = null, stripParams = []) {
    switch (action) {
        case 'reload':
            if (stripParams.length) {
                const cleanUrl = _stripQueryParams(stripParams);
                window.location.replace(cleanUrl);
            } else {
                window.location.reload();
            }
            break;
        case 'back':
            window.history.back();
            break;
        case 'replace':
            if (url) window.location.replace(url);
            break;
        case 'href':
            if (url) window.location.href = url;
            break;
        case 'popup':
            if (window.opener) window.opener.location.reload(true);
            window.close();
            break;
        case 'none':
        default:
            break;
    }
}

function _stripQueryParams(keys = []) {
    const params = new URLSearchParams(window.location.search);
    keys.forEach(k => params.delete(k));
    const qs = params.toString();
    return window.location.pathname + (qs ? '?' + qs : '');
}

async function encrypt(value) {
    const keyBytes = new TextEncoder().encode("abcdef0123456789");
    const ivBytes = new TextEncoder().encode("1234567891011121");
    const cryptoKey = await crypto.subtle.importKey(
        "raw", keyBytes, { name: "AES-CTR" }, false, ["encrypt"]
    );
    const encrypted = await crypto.subtle.encrypt(
        { name: "AES-CTR", counter: ivBytes, length: 64 },
        cryptoKey,
        new TextEncoder().encode(value)
    );
    return btoa(String.fromCharCode(...new Uint8Array(encrypted)));
}

function collectNestedDetailItems(formSelector, parentFields, childKey, childFields) {
    const parentItems = collectDetailItems(formSelector, parentFields);
    const groups = {};
    childFields.forEach(f => {
        $(formSelector).find(`[name^="${f}["]`).each(function () {
            const m = $(this).attr('name').match(/^.+\[(\d+)\]\[\]$/);
            if (!m) return;
            const idx = m[1];
            if (!groups[idx]) groups[idx] = {};
            if (!groups[idx][f]) groups[idx][f] = [];
            groups[idx][f].push($(this).val());
        });
    });
    return parentItems.map((item, i) => {
        const group = groups[i + 1] || {};
        let rowCount = 0;
        childFields.forEach(f => rowCount = Math.max(rowCount, (group[f] || []).length));
        const children = [];
        for (let j = 0; j < rowCount; j++) {
            const child = {};
            childFields.forEach(f => child[f] = (group[f] && group[f][j] !== undefined) ? group[f][j] : '');
            children.push(child);
        }
        item[childKey] = children;
        return item;
    });
}

function collectDetailItems(formSelector, fields) {
    const arrays = {};
    let rowCount = 0;
    fields.forEach(f => {
        arrays[f] = $(formSelector).find(`[name^="${f}["][name$="]"]`).map(function () {
            return $(this).val();
        }).get();
        rowCount = Math.max(rowCount, arrays[f].length);
    });
    const items = [];
    for (let i = 0; i < rowCount; i++) {
        const item = {};
        fields.forEach(f => {
            item[f] = arrays[f][i] !== undefined ? arrays[f][i] : '';
        });
        items.push(item);
    }
    return items;
}

function buildFormDataWithJsonDetail(form, arrayFields, jsonFieldName = 'detail_items', extraData = {}) {
    const items = collectDetailItems(form, arrayFields);
    const fd = new FormData();
    $(form).serializeArray().forEach(({ name, value }) => {
        if (!name.endsWith('[]')) {
            fd.append(name, value);
        }
    });
    fd.append(jsonFieldName, JSON.stringify(items));
    const resolvedExtra = (typeof extraData === 'function') ? extraData() : extraData;
    Object.entries(resolvedExtra).forEach(([key, value]) => fd.set(key, value));
    return fd;
}

function buildFormDataWithJsonDetails(formSelector, detailGroups, extraData = {}) {
    const fd = new FormData();
    $(formSelector).serializeArray().forEach(({ name, value }) => {
        if (!name.endsWith('[]')) {
            fd.append(name, value);
        }
    });
    detailGroups.forEach(({ jsonFieldName, fields, nested }) => {
        const items = nested
            ? collectNestedDetailItems(formSelector, fields, nested.key, nested.fields)
            : collectDetailItems(formSelector, fields);
        fd.append(jsonFieldName, JSON.stringify(items));
    });
    Object.entries(extraData).forEach(([key, value]) => fd.set(key, value));
    return fd;
}

function initValidateForm({
    formSelector,
    submitUrl,
    redirectUrl = null,
    redirectAction = 'href', // 'href' | 'reload' | 'back' | 'popup'
    stripParams = [],
    btnSelector = 'button[type="submit"]',
    confirmType = null,        // null | 'native' | 'swal'
    confirmMessage = 'Apakah anda yakin?',
    confirmTitle = null,       // khusus swal
    arrayFields = null,        // string[] | null
    jsonFieldName = 'detail_items',
    detailGroups = null,
    extraData = {},
    onSuccess = null,
    onError = null
}) {
    $(formSelector).validate({
        onkeyup: false,
        submitHandler: function (form, event) {
            if (event) event.preventDefault();
            const _doSubmit = () => {
                var $btn = $(btnSelector);
                if ($btn.prop('disabled')) return;
                $btn.prop('disabled', true);
                loading_start();
                let body;
                if (detailGroups) {
                    body = buildFormDataWithJsonDetails(form, detailGroups, extraData);
                } else if (arrayFields) {
                    body = buildFormDataWithJsonDetail(form, arrayFields, jsonFieldName, extraData);
                } else {
                    body = new FormData(form);
                    Object.entries(extraData).forEach(([k, v]) => body.set(k, v));
                }
                postFetch(submitUrl, body)
                    .then(response => {
                        toastr.success(response.message);
                        if (typeof onSuccess === 'function') onSuccess(response);
                        _doRedirect(redirectAction, redirectUrl, stripParams);
                    })
                    .catch(error => {
                        let msg = error?.error || error?.message || 'Gagal Simpan Data';
                        toastr.error(msg);
                        loading_stop();
                        $btn.prop('disabled', false);
                        if (typeof onError === 'function') onError(error);
                    });
            };
            if (confirmType === 'native') {
                if (confirm(confirmMessage)) _doSubmit();
            } else if (confirmType === 'swal') {
                Swal.fire({
                    title: confirmTitle || confirmMessage,
                    showCancelButton: true,
                    confirmButtonText: 'Ya',
                    cancelButtonText: 'Batal',
                }).then(function (result) {
                    if (result.isConfirmed) _doSubmit();
                });
            } else {
                _doSubmit();
            }
            return false;
        },
        errorElement: 'span',
        errorPlacement: function (error, element) {
            error.addClass('invalid-feedback');
            element.closest('.form-group').append(error);
        },
        highlight: function (element) {
            $(element).addClass('is-invalid');
        },
        unhighlight: function (element) {
            $(element).removeClass('is-invalid');
        }
    });
}

function initConfirmAction({
    btnSelector,
    validate = null,            // () => boolean, dijalankan SEBELUM dialog confirm
    submitUrl = null,
    confirmMessage = 'Apakah anda yakin?',
    confirmType = 'native',      // 'native' | 'swal' | null
    confirmTitle = null,
    confirmOptions = {},         // opsi tambahan Swal, misalnya input textarea
    formSelector = null,
    arrayFields = [],
    jsonFieldName = 'detail_items',
    detailGroups = null,
    data = null,
    extraData = {},
    action = null,               // async () => response  -- override custom (multi-step dll)
    redirectAction = 'none',
    redirectUrl = null,
    stripParams = [],
    onSuccess = null,
    onError = null
}) {
    $(document).on('click', btnSelector, async function () {
        if (typeof validate === 'function' && !validate()) return;
        let confirmationValue = null;
        if (confirmType === 'swal') {
            const result = await Swal.fire({
                title: confirmTitle || confirmMessage,
                showCancelButton: true,
                confirmButtonText: 'Ya',
                cancelButtonText: 'Batal',
                ...confirmOptions,
            });
            if (!result.isConfirmed) return;
            confirmationValue = result.value;
        } else if (confirmType === 'native') {
            if (confirmMessage && !confirm(confirmMessage)) return;
        }
        const $btn = $(this);
        if ($btn.prop('disabled')) return;
        $btn.prop('disabled', true);
        loading_start();
        try {
            let response;
            if (typeof action === 'function') {
                response = await action.call(this, confirmationValue);
            } else {
                let body;
                if (typeof data === 'function') {
                    body = data.call(this, confirmationValue);
                } else if (data) {
                    body = data;
                } else if (formSelector && detailGroups) {
                    body = buildFormDataWithJsonDetails(form, detailGroups, extraData);
                } else if (formSelector && arrayFields.length) {
                    body = buildFormDataWithJsonDetail(formSelector, arrayFields, jsonFieldName, extraData);
                } else if (formSelector) {
                    body = new FormData($(formSelector)[0]);
                    Object.entries(extraData).forEach(([k, v]) => body.set(k, v));
                } else {
                    body = extraData;
                }
                response = await postFetch(submitUrl, body);
            }
            toastr.success(response.message);
            if (typeof onSuccess === 'function') onSuccess(response);
            _doRedirect(redirectAction, redirectUrl, stripParams);
        } catch (err) {
            const msg = err?.error || err?.message || 'Gagal memproses data';
            toastr.error(msg);
            if (typeof onError === 'function') onError(err);
        } finally {
            loading_stop();
            $btn.prop('disabled', false);
        }
    });
}

function initObatSamaAutocomplete(selector, url, depo = 0, supplier = 0, jkn = 0, type = 'obat') {
    const resolveUrl = typeof url === 'function' ? url : () => url;
    const resolveDepo = typeof depo === 'function' ? depo : () => depo;
    const resolveSupplier = typeof supplier === 'function' ? supplier : () => supplier;
    const resolveJkn = typeof jkn === 'function' ? jkn : () => jkn;

    $(document).on('focus', selector, function () {
        const el = $(this);
        if (el.data('ui-autocomplete')) {
            el.autocomplete('search', el.val());
            return;
        }

        const autocomplete = el.autocomplete({
            minLength: 0,
            delay: 400,
            source: debounce(function (request, response) {
                const _url = resolveUrl();
                const _depo = resolveDepo();
                const _supplier = resolveSupplier();
                const _jkn = resolveJkn();
                const namaObat = el.attr('data-nama-obat') || el.data('nama-obat') || '';

                const key = request.term + _depo + _supplier + _jkn + namaObat;
                if (autocompleteCache[key]) {
                    response(autocompleteCache[key]);
                    return;
                }

                const params = new URLSearchParams({
                    depo: _depo,
                    supplier: _supplier,
                    jkn: _jkn,
                    query: request.term,
                    nama_obat: namaObat
                });

                fetch(_url + '?' + params)
                    .then(async res => {
                        if (!res.ok) throw await res.json();
                        return res.json();
                    })
                    .then(result => {
                        autocompleteCache[key] = result;
                        response(result);
                    })
                    .catch(err => {
                        console.error(err);
                        toastr.error('Gagal mengambil data obat');
                        response([]);
                    });
            }, 500),
            select: function (event, ui) {
                const id = el.data('id');
                setObatHutangData(id, ui.item, type);
                return false;
            }
        });

        const instance = autocomplete.autocomplete('instance');
        instance._renderMenu = function (ul, items) {
            const $header = $(`
                <li class="ui-autocomplete-header ui-state-disabled">
                    <div class="autocomplete-row">
                        <div class="col-kode">Kode</div>
                        <div class="col-nama">Nama Obat</div>
                        <div class="col-satuan">Satuan</div>
                        <div class="col-stok">Stok</div>
                        <div class="col-harga">Harga</div>
                        <div class="col-golongan">Golongan</div>
                        <div class="col-komposisi">Komposisi</div>
                    </div>
                </li>
            `);

            $header
                .data('ui-autocomplete-item', { label: '', value: '' })
                .attr('aria-disabled', 'true');
            $header.appendTo(ul);

            const that = this;
            $.each(items, function (index, item) {
                that._renderItemData(ul, item);
            });
        };
        instance._renderItem = function (ul, item) {
            return $(`
                <li>
                    <div class="autocomplete-row">
                        <div class="col-kode">${item.kode}</div>
                        <div class="col-nama">${item.label}</div>
                        <div class="col-satuan">${item.satuan ?? '-'}</div>
                        <div class="col-stok">${formatAngka(item.stock, 3)}</div>
                        <div class="col-harga">${formatAngka(item.harga)}</div>
                        <div class="col-golongan">${item.golongan ?? '-'}</div>
                        <div class="col-komposisi">${item.komposisi ?? '-'}</div>
                    </div>
                </li>
            `).appendTo(ul);
        };

        el.autocomplete('search', el.val());
    });
}

function openTemplateResepModal(param1, param2) {
    var targetUrl = '';
    var options = null;

    if (typeof param1 === 'string' && (param1.includes('/') || param1.startsWith('http'))) {
        targetUrl = param1;
        options = param2;
    } else {
        options = param1;
    }

    var opts = {};
    if (typeof options === 'object' && options !== null) {
        opts = options;
    } else if (typeof options === 'number') {
        opts.depo = options;
    } else if (typeof options === 'string' && options.trim() !== '') {
        var str = options.trim();
        if (typeof $ !== 'undefined') {
            str = $('<div/>').html(str).text();
        }
        if (str.startsWith('{') || str.startsWith('[')) {
            try {
                opts = JSON.parse(str);
            } catch (e) {
                opts = { callback: options.trim() };
            }
        } else if (/^\d+$/.test(str)) {
            opts.depo = parseInt(str, 10);
        } else {
            opts.callback = str;
        }
    }

    if (!targetUrl) {
        if (typeof base_url === 'function') {
            targetUrl = base_url('farmasilogistik/browse_template_resep');
        } else if (typeof window.BASE_URL !== 'undefined' && window.BASE_URL) {
            targetUrl = window.BASE_URL + 'farmasilogistik/browse_template_resep';
        } else {
            var pathParts = window.location.pathname.split('/');
            var subfolder = (pathParts.length > 2 && pathParts[1] !== 'farmasilogistik') ? '/' + pathParts[1] : '';
            targetUrl = window.location.origin + subfolder + '/farmasilogistik/browse_template_resep';
        }
    }

    var depoVal = opts.depo || ($('#txtDepo').length
        ? $('#txtDepo').val()
        : ($('#seldepo').length ? $('#seldepo').val() : 0));
    var typeVal = opts.type || 0;
    var dokterVal = opts.iddokter || opts.dokter || ($('#iddokter').length ? $('#iddokter').val() : ($('#txtDokterID').length ? $('#txtDokterID').val() : 0));
    var klinikVal = opts.idklinik || opts.klinik || ($('#idklinik').length ? $('#idklinik').val() : ($('#txtKlinikID').length ? $('#txtKlinikID').val() : 0));
    var tindakanVal = opts.idtindakan || opts.tindakan || ($('#idtindakan').length ? $('#idtindakan').val() : 0);

    var params = [];
    params.push('modul=' + encodeURIComponent(opts.modul || 'resep'));
    if (depoVal) params.push('depo=' + encodeURIComponent(depoVal));
    if (typeVal) params.push('type=' + encodeURIComponent(typeVal));
    if (dokterVal) params.push('iddokter=' + encodeURIComponent(dokterVal));
    if (klinikVal) params.push('idklinik=' + encodeURIComponent(klinikVal));
    if (tindakanVal) params.push('idtindakan=' + encodeURIComponent(tindakanVal));

    var sep = targetUrl.includes('?') ? '&' : '?';
    var finalUrl = targetUrl + (params.length ? sep + params.join('&') : '');
    var loadingHtml = '<div class="text-center p-4"><i class="fa fa-spinner fa-spin fa-3x text-info"></i><br><span class="mt-2 text-muted font-weight-bold d-block">Memuat Template Resep...</span></div>';

    window._templateResepOptions = opts;

    if (typeof open_modal === 'function') {
        open_modal('Pilih Template Resep / Obat', finalUrl, loadingHtml);
    } else {
        console.error('Fungsi open_modal tidak ditemukan.');
    }
}




function applyTemplateResepToForm(templateData, options) {
    if (!templateData || !templateData.details || !templateData.details.length) {
        if (typeof toastr !== 'undefined') toastr.warning('Template tidak memiliki detail obat.');
        else alert('Template tidak memiliki detail obat.');
        return;
    }

    const opts = options || window._templateResepOptions || {};

    // 1. If custom callback function is passed or defined
    if (typeof opts === 'function') {
        opts(templateData, templateData.details);
        if (typeof toastr !== 'undefined') toastr.success(`Template resep "${templateData.KETERANGAN || ''}" berhasil diterapkan!`);
        return;
    }

    const cbName = typeof opts === 'string' ? opts : opts.callback;
    if (cbName && typeof window[cbName] === 'function') {
        window[cbName](templateData, templateData.details);
        if (typeof toastr !== 'undefined') toastr.success(`Template resep "${templateData.KETERANGAN || ''}" berhasil diterapkan!`);
        return;
    }

    if (opts && typeof opts.onApply === 'function') {
        opts.onApply(templateData, templateData.details);
        if (typeof toastr !== 'undefined') toastr.success(`Template resep "${templateData.KETERANGAN || ''}" berhasil diterapkan!`);
        return;
    }

    if (typeof window.onApplyTemplateResep === 'function') {
        window.onApplyTemplateResep(templateData, templateData.details);
        if (typeof toastr !== 'undefined') toastr.success(`Template resep "${templateData.KETERANGAN || ''}" berhasil diterapkan!`);
        return;
    }

    // 2. Custom Field Mapping support & Smart Field Auto-Mapper
    const customFields = (opts && typeof opts.fields === 'object') ? opts.fields : {};
    const racikCustomFields = (opts && typeof opts.racikFields === 'object')
        ? opts.racikFields
        : ((opts && opts.fields && typeof opts.fields.racik === 'object') ? opts.fields.racik : {});

    const setField = ($row, key, fallbackSelectors, value) => {
        if (value === null || value === undefined) return;
        const customSel = customFields[key];
        if (customSel) {
            const $el = $row.find(`input[name="${customSel}"], select[name="${customSel}"], textarea[name="${customSel}"]`);
            if ($el.length) {
                $el.val(value).trigger('change');
                return;
            }
        }
        fallbackSelectors.forEach(sel => {
            const $el = $row.find(sel);
            if ($el.length) {
                $el.val(value).trigger('change');
            }
        });
    };

    const setRacikChildField = ($childRow, dataId, key, fallbackIdPrefix, value) => {
        if (value === null || value === undefined) return;
        const customSel = racikCustomFields[key];
        if (customSel) {
            const $el = $childRow.find(`input[name*="${customSel}"], select[name*="${customSel}"]`);
            if ($el.length) {
                $el.val(value).trigger('change');
                return;
            }
        }
        const $fallbackEl = $(`#${fallbackIdPrefix}${dataId}`);
        if ($fallbackEl.length) {
            $fallbackEl.val(value).trigger('change');
        } else {
            $childRow.find(`input[name*="${fallbackIdPrefix}"], input[id*="${fallbackIdPrefix}"]`).val(value).trigger('change');
        }
    };

    const details = templateData.details;
    const nonRacikDetails = details.filter(d => parseInt(d.JENIS_DETAIL) === 1);
    const racikDetails = details.filter(d => parseInt(d.JENIS_DETAIL) === 2);

    const setRowFields = ($row, rowId, dt) => {
        const idVal = dt.IDOBAT || dt.KODE_OBAT;
        $(`#obat_value${rowId}`).val(idVal);
        setField($row, 'id', ['input[name="obat_id[]"]', 'input[name="id_obat[]"]', 'input[name="txt_obat_id[]"]', 'input[name="kode_obat[]"]'], idVal);

        const labelVal = dt.BARANG_PROD || dt.NAMA_OBAT;
        $(`#obat_label${rowId}`).val(labelVal);
        setField($row, 'label', ['input[name="nama_obat[]"]', 'input[name="txt_nama_obat[]"]', 'input[name="nama_barang[]"]'], labelVal);

        $(`#obat_nama${rowId}`).val(dt.NAMA_OBAT);
        setField($row, 'nama', ['input[name="obat_nama[]"]'], dt.NAMA_OBAT);

        const stock = parseFloat(dt.STOK) || 0;
        const harga = parseFloat(dt.HARGA_JUAL) || 0;
        $(`#obat_stock${rowId}`).val(stock);
        $(`#obat_harga${rowId}`).val(harga);
        $(`#stock_obat${rowId}`).text(formatAngka(stock, 3));
        $(`#harga_obat${rowId}`).text(formatAngka(harga));
        $(`#komposisi_obat${rowId}`).text(dt.KOMPOSISI || '');

        const qty = parseFloat(dt.JUMLAH) || 1;
        $(`#jml${rowId}`).val(formatAngka(qty, 3));
        setField($row, 'qty', ['input[name="jml[]"]', 'input[name="jumlah[]"]', 'input[name="qty[]"]', 'input[name="jumlah_obat[]"]'], formatAngka(qty, 3));

        if (dt.SIGNA1) {
            $(`#signa1${rowId}`).val(dt.SIGNA1);
            setField($row, 'signa1', ['input[name="signa1[]"]', 'select[name="signa1[]"]', 'select[name="idsigna[]"]', 'input[name="signa[]"]'], dt.SIGNA1);
        }

        if (dt.SIGNA2) {
            $(`#signa2${rowId}`).val(dt.SIGNA2);
            setField($row, 'signa2', ['input[name="signa2[]"]', 'select[name="signa2[]"]'], dt.SIGNA2);
        }

        if (dt.RUTE) {
            $(`#rute${rowId}`).val(dt.RUTE);
            setField($row, 'rute', ['input[name="rute[]"]', 'select[name="rute[]"]'], dt.RUTE);
        }

        if (dt.ETIKET) {
            $(`#etiket${rowId}`).val(dt.ETIKET);
            setField($row, 'etiket', ['input[name="etiket[]"]', 'select[name="etiket[]"]'], dt.ETIKET);
        }

        if (typeof updateJumlahObat === 'function') {
            updateJumlahObat(rowId);
        }
    };

    const itemRowSelector = opts.container || '.items-obat, tr.items-obat, tr.row-obat, .row-obat';
    const racikRowSelector = opts.racikContainer || '.items-racik, tr.items-racik, .row-racik';
    const addBtnSel = opts.addBtn || '#addRow, button.add-row, #btn_add_obat';
    const addRacikBtnSel = opts.addRacikBtn || '#addRowRacik, #btn_add_racik, .add-racik';

    // Apply Non-Racik items
    if (nonRacikDetails.length > 0) {
        nonRacikDetails.forEach(dt => {
            let targetRowId = null;
            let $targetRow = null;

            $(itemRowSelector).each(function () {
                const $r = $(this);
                const id = $r.find('input[name="nama_obat[]"], input[name="obat_id[]"]').data('id') || $r.index() + 1;
                const val = $(`#obat_value${id}`).val() || $r.find('input[name="obat_id[]"]').val();
                const label = $(`#obat_label${id}`).val() || $r.find('input[name="nama_obat[]"]').val();
                if ((!val || val === '') && (!label || label === '')) {
                    targetRowId = id;
                    $targetRow = $r;
                    return false;
                }
            });

            if (!targetRowId) {
                const $addBtn = $(addBtnSel);
                if ($addBtn.length) $addBtn.click();

                const $lastRow = $(itemRowSelector).last();
                targetRowId = $lastRow.find('input[name="nama_obat[]"], input[name="obat_id[]"]').data('id') || $(itemRowSelector).length;
                $targetRow = $lastRow;
            }

            if ($targetRow && $targetRow.length) {
                setRowFields($targetRow, targetRowId, dt);
            }
        });
    }

    // Apply Racik items (if any)
    if (racikDetails.length > 0) {
        const racikGroups = {};
        racikDetails.forEach(dt => {
            const noRacik = dt.NO_RACIKAN || 1;
            if (!racikGroups[noRacik]) racikGroups[noRacik] = [];
            racikGroups[noRacik].push(dt);
        });

        Object.keys(racikGroups).forEach(noRacik => {
            const group = racikGroups[noRacik];
            let targetRacikId = null;

            $(racikRowSelector).each(function () {
                const racikId = $(this).find('input[name="jml_racik[]"]').data('id') || $(this).index() + 1;
                const firstObatVal = $(`#obat_racik_value${racikId}-1`).val();
                const firstObatLabel = $(`#obat_racik${racikId}-1`).val();
                if ((!firstObatVal || firstObatVal === '') && (!firstObatLabel || firstObatLabel === '')) {
                    targetRacikId = racikId;
                    return false;
                }
            });

            if (!targetRacikId) {
                const $addRacikBtn = $(addRacikBtnSel);
                if ($addRacikBtn.length) $addRacikBtn.click();
                const $lastRacikRow = $(racikRowSelector).last();
                targetRacikId = $lastRacikRow.find('input[name="jml_racik[]"]').data('id') || $(racikRowSelector).length;
            }

            if (targetRacikId) {
                const mainDt = group[0];
                const $racikRow = $('.items-racik').eq(targetRacikId - 1);

                const bentukSel = racikCustomFields.bentuk_racikan ? `input[name="${racikCustomFields.bentuk_racikan}"]` : `input[name="bentuk_racikan[]"]`;
                if ($racikRow.find(bentukSel).length) {
                    $racikRow.find(bentukSel).val(mainDt.BENTUK_RACIKAN || 'Puyer').trigger('change');
                } else {
                    $(`input[name="bentuk_racikan[]"]`).eq(targetRacikId - 1).val(mainDt.BENTUK_RACIKAN || 'Puyer').trigger('change');
                }

                setRacikChildField($racikRow, targetRacikId, 'jml_racik', 'jml_racik', formatAngka(parseFloat(mainDt.JUMLAH) || 1, 3));

                group.forEach((dt, childIdx) => {
                    const childNum = childIdx + 1;
                    const dataId = `${targetRacikId}-${childNum}`;

                    if (!$(`#obat_racik${dataId}`).length) {
                        $racikRow.find('.addRow').last().click();
                    }

                    const $childRow = $(`#obat_racik${dataId}`).closest('tr');
                    const itemRacik = {
                        value: dt.IDOBAT || dt.KODE_OBAT,
                        label: dt.BARANG_PROD || dt.NAMA_OBAT,
                        obat: dt.NAMA_OBAT,
                        stock: parseFloat(dt.STOK) || 0,
                        harga: parseFloat(dt.HARGA_JUAL) || 0,
                        volume: parseFloat(dt.VOLUME) || 0,
                        komposisi: dt.KOMPOSISI || ''
                    };

                    const valBagian = String(dt.BAGIAN_RACIK || '').trim();
                    const rawVolume = dt.VOLUME_RACIK;
                    const valFallback = String(dt.JUMLAH_BAGIAN_VOLUME || '').trim();
                    const hasVolume = rawVolume !== null && rawVolume !== undefined && String(rawVolume).trim() !== ''
                        && Number(rawVolume) > 0;
                    const valVolume = hasVolume ? formatAngka(rawVolume, 3) : '';
                    const valMerged = valBagian !== '' ? valBagian : (valVolume !== '' ? valVolume : valFallback);

                    setRacikChildField($childRow, dataId, 'id', 'obat_racik_value', itemRacik.value);
                    setRacikChildField($childRow, dataId, 'label', 'obat_racik', itemRacik.label);
                    setRacikChildField($childRow, dataId, 'nama', 'obat_racik_nama', itemRacik.obat);
                    setRacikChildField($childRow, dataId, 'stock_input', 'racik_stock', itemRacik.stock);
                    setRacikChildField($childRow, dataId, 'harga_input', 'racik_harga', itemRacik.harga);
                    $(`#jumlah_id${dataId}`).attr('data-template-actual', dt.JUMLAH_AKTUAL ?? '');

                    const hasSeparateVolumeInput = $childRow.find(`#volume_obat${dataId}, input[name*="volume_obat"]`).length > 0;
                    if (hasSeparateVolumeInput) {
                        setRacikChildField($childRow, dataId, 'bagian', 'bagian_obat', valBagian || valFallback);
                        setRacikChildField($childRow, dataId, 'volume', 'volume_obat', valVolume);
                    } else {
                        setRacikChildField($childRow, dataId, 'bagian', 'bagian_obat', valMerged);
                    }

                    $(`#stock_racik${dataId}`).text(formatAngka(itemRacik.stock, 3));
                    $(`#harga_racik${dataId}`).text(formatAngka(itemRacik.harga));
                    $(`#volume_racik_detail${dataId}`).text(itemRacik.volume);
                    $(`#komposisi_racik${dataId}`).text(itemRacik.komposisi);

                    if (typeof updateJumlah === 'function') {
                        updateJumlah(dataId);
                    }
                });

                if (typeof subTotalRacik === 'function') {
                    subTotalRacik(targetRacikId);
                }
            }
        });
    }

    if (typeof totalAll === 'function') {
        totalAll();
    }

    if (typeof toastr !== 'undefined') {
        toastr.success(`Template resep "${templateData.KETERANGAN || ''}" berhasil diterapkan!`);
    }
}

function applyTemplateAlkesToForm(templateData, details) {
    const rows = Array.isArray(details) ? details : (templateData?.details || []);
    if (!rows.length) {
        if (typeof toastr !== 'undefined') toastr.warning('Template tindakan tidak memiliki detail BMHP / Alkes.');
        return;
    }

    const isJkn = Number($('#jkn').val()) !== 0;
    rows.forEach(dt => {
        let $row = $('.items-obat').filter(function () {
            return !String($(this).find('input[name="obat_id[]"]').val() || '').trim();
        }).first();

        if (!$row.length) {
            $('#addRow').trigger('click');
            $row = $('.items-obat').last();
        }
        if (!$row.length) return;

        const rowId = $row.find('input[name="nama_obat[]"]').data('id') || $('.items-obat').index($row) + 1;
        const harga = Number(isJkn ? dt.HARGA_JUAL_BPJS : dt.HARGA_JUAL) || 0;
        const jumlah = Number(dt.JENIS_DETAIL) === 2
            ? (Number(dt.JUMLAH_AKTUAL) || Number(dt.JUMLAH) || 1)
            : (Number(dt.JUMLAH) || 1);
        const item = {
            value: dt.KODE_OBAT || dt.IDOBAT,
            label: dt.BARANG_PROD || dt.NAMA_OBAT || '',
            obat: dt.BARANG_PROD || dt.NAMA_OBAT || '',
            stock: Number(dt.STOK) || 0,
            harga: harga,
            komposisi: dt.KOMPOSISI || ''
        };

        if (typeof setObatData === 'function') setObatData(rowId, item, 'obat');
        else {
            $(`#obat_value${rowId}`).val(item.value);
            $(`#obat_label${rowId}`).val(item.label);
            $(`#obat_nama${rowId}`).val(item.obat);
            $(`#obat_stock${rowId}`).val(item.stock);
            $(`#obat_harga${rowId}`).val(item.harga);
        }
        $(`#jml${rowId}`).val(formatAngka(jumlah, 3));
        $row.find('input[name="keterangan[]"]').val(dt.KETERANGAN || '');
        if (typeof updateJumlahObat === 'function') updateJumlahObat(rowId);
    });

    if (typeof refreshObatRows === 'function') refreshObatRows();
    if (typeof actionFinishButton === 'function') actionFinishButton();
    if (typeof totalAll === 'function') totalAll();
}

function applyTemplateLegacyEresep(template, details) {
    const normal = details.filter(item => Number(item.JENIS_DETAIL) === 1);
    const racikan = details.filter(item => Number(item.JENIS_DETAIL) === 2);
    const setRute = (selector, value) => {
        const rute = String(value || '').trim();
        const $select = $(selector);
        if (!rute || !$select.length) return;
        let $option = $select.find('option').filter(function () {
            return String($(this).val()).trim().toLowerCase() === rute.toLowerCase();
        }).first();
        if (!$option.length) $option = $('<option>', { value: rute, text: rute }).appendTo($select);
        $select.val($option.val()).trigger('change');
    };

    normal.forEach(item => {
        let $row = $('#add_new_row tr').filter(function () {
            const id = ($(this).find("input[id^='txtobat_nama_']").attr('id') || '').split('_').pop();
            return !String($('#txtobat_nama_' + id).val() || '').trim();
        }).first();
        if (!$row.length) {
            $('#btnadd_row').trigger('click');
            $row = $('#add_new_row tr').last();
        }
        const no = ($row.find("input[id^='txtobat_nama_']").attr('id') || '').split('_').pop();
        const harga = Number(item.HARGA_JUAL) || 0;
        const jumlah = Number(item.JUMLAH) || 1;
        $('#txtobat_nama_' + no).val(item.BARANG_PROD || item.NAMA_OBAT || '');
        $('#txtobat_kode_' + no).val(item.KODE_OBAT || item.IDOBAT || '');
        $('#txtobat_jumlah_' + no).val(jumlah);
        $('#txtobat_signa_' + no).val(item.SIGNA1 || '');
        $('#txtobat_waktu_' + no).val(item.SIGNA2 || '');
        setRute('#txtobat_rute_' + no, item.RUTE);
        $('#txtprodusen_' + no).val(item.NAMA_PRODUSEN || '');
        $('#txtstok_' + no).val(Number(item.STOK) || 0);
        $('#txtharga_' + no).val(harga);
        $('#txtsubtotal_' + no).val(typeof formatRupiah === 'function' ? formatRupiah(harga * jumlah) : formatAngka(harga * jumlah));
    });

    const groups = {};
    racikan.forEach(item => {
        const key = String(item.NO_RACIKAN || 1);
        (groups[key] = groups[key] || []).push(item);
    });
    Object.keys(groups).forEach(key => {
        let no = Number($('#jumlah_item_4').val()) || 1;
        if (String($('#txtobat_item_' + no + '_1').val() || '').trim()) {
            add_obat_racikan(10);
            no = Number($('#jumlah_item_4').val());
        }
        const items = groups[key];
        const first = items[0];
        $('#txtobat1_nama_' + no).val(first.NAMA_RACIKAN || ('R' + no));
        $('#txtobat1_bentukracikan_' + no).val(first.BENTUK_RACIKAN || '');
        $('#txtobat1_jumlah_' + no).val(Number(first.JUMLAH) || 1);
        $('#txtobat1_signa_' + no).val(first.SIGNA1 || '');
        items.forEach((item, index) => {
            const urut = index + 1;
            if (urut > 1) add_item_obat(10, no);
            const bagian = String(item.BAGIAN_RACIK || '').trim();
            const volume = String(item.VOLUME_RACIK ?? item.JUMLAH_BAGIAN_VOLUME ?? '').trim();
            const dosis = bagian || (volume === '' ? '' : (volume.includes('/') ? volume : formatAngka(volume, 3)));
            $('#txtobat_item_' + no + '_' + urut).val(item.BARANG_PROD || item.NAMA_OBAT || '');
            $('#txtobat_itemkode_' + no + '_' + urut).val(item.KODE_OBAT || item.IDOBAT || '');
            $('#txtobat_item_dosis_' + no + '_' + urut).val(dosis);
            $('#txtprodusen_item_' + no + '_' + urut).val(item.NAMA_PRODUSEN || '');
            $('#txtstok_item_' + no + '_' + urut).val(Number(item.STOK) || 0);
            $('#txtharga_item_' + no + '_' + urut).val(Number(item.HARGA_JUAL) || 0);
        });
    });

    $('#jumlah_item_3').val($('#add_new_row tr').length);
    if (typeof hitungTotal === 'function') hitungTotal();
}


