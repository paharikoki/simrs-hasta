# 03 — Struktur Folder

## 1. Prinsip

Pisahkan berdasarkan domain. Jangan membuat empat salinan aplikasi di folder `klinik/`, `puskesmas/`, `klinik-ranap/`, `rs/`. Perbedaan kelas tinggal di `config/editions/` dan menu/capability seed.

## 2. Target

```text
app/
  Domain/
    Foundation/
      Actions/
      Models/
      Policies/
      Services/
    MasterData/
    Patient/
    AppointmentQueue/
    Registration/
    Clinical/
      Outpatient/
      Emergency/
      MedicalRecord/
      Nutrition/
      PPI/
      CaseManagement/
    Inpatient/
      Admission/
      BedManagement/
      OperatingTheatre/
    Diagnostics/
      Laboratory/
      Radiology/
    Pharmacy/
      Clinical/
      Inventory/
      Procurement/
    Billing/
    Claims/
      Bpjs/
      Casemix/
    Interoperability/
      Fhir/
      SatuSehat/
    CommunityHealth/
    Workforce/
    Reporting/
    Audit/
  Http/
    Controllers/
      Foundation/
      Patient/
      Registration/
      Clinical/
      Diagnostics/
      Pharmacy/
      Billing/
      Claims/
    Middleware/
    Requests/
  Jobs/
  Events/
  Listeners/
  Support/
config/
  edition.php
  editions/
    klinik_mandiri.php
    puskesmas.php
    klinik_ranap.php
    rumah_sakit.php
  integrations.php
routes/
  web.php
  api.php
  console.php
  domains/
    foundation.php
    master_data.php
    patient.php
    appointment_queue.php
    registration.php
    clinical.php
    inpatient.php
    diagnostics.php
    pharmacy.php
    billing.php
    claims.php
    interoperability.php
    community_health.php
    workforce.php
    reporting.php
    audit.php
resources/views/
  layouts/
  components/
  foundation/
  patient/
  registration/
  clinical/
  inpatient/
  diagnostics/
  pharmacy/
  billing/
  claims/
  reporting/
public/
  vuexy/
  build/
storage/app/
  private/
    patients/
    claims/
    laboratory/
  public/
    branding/
database/
  migrations/
  seeders/
  factories/
tests/
  Feature/
  Unit/
  Architecture/
```

## 3. Penempatan kelas

- Eloquent model dan business rule: `app/Domain/<Domain>/`.
- Controller tipis: `app/Http/Controllers/<Domain>/`.
- FormRequest boundary: `app/Http/Requests/<Domain>/`.
- Job integrasi: `app/Jobs/<Integration>/` atau di domain bila hanya satu domain.
- View: `resources/views/<domain>/`.
- Route: satu file per domain, bukan per edisi.
- Manifest edisi: hanya `config/editions/`.

## 4. Contoh satu vertical slice

```text
app/Domain/Registration/
  Actions/RegisterOutpatient.php
  Models/Encounter.php
  Models/Registration.php
  Policies/RegistrationPolicy.php
  Services/RegistrationNumber.php
app/Http/Controllers/Registration/
  OutpatientRegistrationController.php
app/Http/Requests/Registration/
  StoreOutpatientRegistrationRequest.php
resources/views/registration/outpatient/
  index.blade.php
  create.blade.php
  show.blade.php
routes/domains/registration.php
tests/Feature/Registration/
  RegisterOutpatientTest.php
```

Tidak perlu interface untuk `RegisterOutpatient` selama hanya ada satu implementasi.

## 5. Route dan capability

```php
Route::middleware(['auth', 'capability:registration.outpatient'])
    ->prefix('registrasi/rajal')
    ->name('registration.outpatient.')
    ->group(function () {
        Route::get('/', [OutpatientRegistrationController::class, 'index'])->name('index');
        Route::post('/', [OutpatientRegistrationController::class, 'store'])->name('store');
    });
```

Permission Spatie tetap diperiksa oleh middleware/policy, misalnya `registration.outpatient.create`.

## 6. Namespace data

Gunakan istilah domain Indonesia yang sudah baku pada nilai bisnis dan schema (`pasien`, `rajal`, `ranap`, `obat`). Nama class boleh English bila lebih jelas. Hindari translasi berganti-ganti dalam domain yang sama.

## 7. Vuexy

```text
public/vuexy/
  css/
  fonts/
  img/
  js/
  vendor/
public/build/
  app.css
  app.js
  echo.js
```

`public/vuexy/` hanya vendor. Kustomisasi masuk `public/build/`; jangan mengedit file vendor agar upgrade Vuexy dapat dilakukan dengan replace folder.

## 8. Storage

Semua berkas klinis privat disimpan di disk non-public dan diunduh lewat controller yang memeriksa policy. `public/` hanya branding dan aset yang memang publik. DICOM tidak disimpan di Laravel; simpan `orthanc_instance_id`, accession number, study UID, dan metadata referensi.
