# 06 — Standar Implementasi

## 1. Struktur file

Jaga modul tetap kecil dan eksplisit:

```text
Action/Service: satu aksi bisnis, boleh langsung di service selama satu implementasi.
FormRequest: satu aksi tulis, validasi domain.
Controller: hanya HTTP — query, panggil action, render/redirect/json.
Policy: satu entity.
Job: satu tujuan eksternal.
Test: satu perilaku inti.
```

Dilarang: fat controller, query acak di Blade, `if edition` tersebar, package baru tanpa kebutuhan nyata.

## 2. Contoh vertical slice

```php
// FormRequest
class StoreOutpatientRegistrationRequest extends FormRequest {
    public function authorize(): bool {
        return $this->user()->can('registration.outpatient.create');
    }
    public function rules(): array {
        return [
            'patient_uid' => 'required|uuid|exists:core.patients,uid',
            'poly_id' => 'required|integer|exists:master.polys,id',
            'visit_date' => 'required|date',
        ];
    }
}

// Action
final class RegisterOutpatient {
    public static function run(array $data, User $actor): Encounter {
        return DB::transaction(function () use ($data, $actor) {
            $encounter = Encounter::create([...]);
            Charge::postRegistration($encounter, $actor);
            Outbox::record('encounter.created', $encounter->uid);
            Audit::record('registration.created', $encounter);
            return $encounter;
        });
    }
}
```

Job after commit hanya via outbox/queue; jangan HTTP sync ke BPJS/SatuSehat dari request.

## 3. Data dan query

- Uang `numeric`, stok `numeric`, jangan float.
- Kunci bersaing: `lockForUpdate` pada stok/bed/nomor antrian.
- N+1 wajib dihindari; DataTables hanya pilih kolom tampil.
- Pagination server-side untuk list besar.
- Export besar via job + file unduhan; jangan render di request.
- Timezone simpan UTC, tampil Asia/Jakarta; cetak label zona waktu.

## 4. Keamanan

- Semua route auth default; public hanya login/password reset/health.
- Otorisasi: capability + permission + policy konteks data.
- Validasi di FormRequest; enkripsi transport TLS; cookie secure/http-only.
- Input trust boundary: NIK, MRN, ICD, tarif, file upload, payload API.
- Upload: whitelist mime/ext, batas ukuran, scan bila tersedia, simpan private.
- Password bcrypt; rate limit login; lockout sementara.
- Secret di `.env`, bukan DB plain dan bukan repo.
- CSRF aktif semua form. Endpoint internal untuk Blade memakai session auth; tambah Sanctum hanya bila ada API client eksternal.
- Log tanpa NIK/alamat/telepon lengkap; mask di audit diff bila perlu.

## 5. Frontend Blade + Vuexy

- Layout: satu `layouts/app.blade.php`, section per halaman, component untuk form/table/alert.
- Satu pola DataTables server-side untuk list: kolom, filter, action.
- JS vanilla; jQuery bawaan Vuexy hanya yang ada. Tak ada build di server.
- Bundle `public/build/app.js` hanya hasil build workstation/CI.
- Echo client bundle dikunci versi dan diserve lokal.

## 6. Queue, scheduler, Reverb

- Queue DB: satu worker per host, `queue:work database --sleep=3 --tries=3 --backoff=30 --timeout=120`.
- Job idempoten: kunci `uid+tujuan`, dedup via unique/outbox.
- Scheduler: satu crontab `schedule:run` tiap menit. Task: antrian release, rekonsiliasi BPJS/SatuSehat, audit hash verify, backup check, report.
- Reverb untuk antrean/display/notifikasi; status transaksi baca dari DB, bukan event socket.

## 7. Integrasi

Satu service class per vendor: `Bpjs\VClaimClient`, `SatuSehat\FhirClient`, `Orthanc\Client`. Semua call dari job, catat request/response hash di `interop.delivery_logs`. Timeout + retry + circuit flag manual saat vendor down. Credential rotation tanpa deploy kode bila mungkin.

## 8. Testing minimal

- Feature test tiap aksi tulis domain inti: registrasi, resep, bayar, admission, discharge, kirim SEP.
- Unit test perhitungan tarif/diskon/stok/audit hash.
- Architecture test: controller tak boleh query model lintas domain langsung; `audit.*` tak boleh update/delete.
- Satu runnable check per logika non-trivial; one-liner trivial tak perlu test.

## 9. Definition of Done

- Route named + capability + permission/policy.
- FormRequest validasi; transaksi tunggal; outbox bila ada efek eksternal.
- Audit event tercatat.
- Blade responsif Vuexy; cetak rapi; error message jelas.
- Migrasi additive; seeder/permission updated.
- Test hijau; `phpstan`/lint bila dikonfigurasi; review checklist lolos.
- Dokumen modul diupdate: endpoint, tabel, job, scheduler.

`ponytail:` mulai tanpa static analysis berat; tambah PHPStan level rendah saat modul > MVP.
