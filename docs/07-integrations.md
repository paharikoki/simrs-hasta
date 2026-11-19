# 07 — External Integrations: BPJS, e-Klaim, SatuSehat, Sockets & Printing

> All external I/O goes through a **Service class** + the Laravel HTTP client, and side-effecting
> pushes go through **queued Jobs** with logging and retries. Never call an external API inline in a
> controller. Contracts (request/response shapes) must match the legacy libraries so the
> hospital's existing accounts/endpoints keep working.

---

## 1. Overview — legacy libraries → Laravel services

| Legacy library / controller | Laravel target | Phase |
|-----------------------------|----------------|:----:|
| `Lbpjs_vclaim` / `Lbridgevclaim` + `Bpjsvclaim` ctrl | `App\Services\Bpjs\VClaimService` | 9 |
| `Lbridgeantrean` + `Bpjsantrean` ctrl | `App\Services\Bpjs\AntreanService` | 9 |
| `Lbridgeeklaim` + `Casemixinacbgs` ctrl | `App\Services\Casemix\EklaimService` | 9 |
| `Lbridgesatusehat` / `Satusehat` + `Satusehat` ctrl | `App\Services\SatuSehat\SatuSehatService` | 10 |
| `Lsocket` (Node socket, queue display) | Laravel Reverb + Echo | 10 (optional) |
| `dompdf` (bundled) | `barryvdh/laravel-dompdf` | as needed |
| `ThermalPrinter`, `PrintLabel`, `BarcodeGenerator` | Services + `picqer/php-barcode-generator` | as needed |

Config lives in `config/integrations.php`, secrets in `.env`. Never hardcode credentials/keys
(the legacy code did — do not copy that).

---

## 2. Common HTTP service pattern

```php
abstract class BaseHttpService
{
    protected function client(): PendingRequest
    {
        return Http::baseUrl(config('integrations.bpjs.base_url'))
            ->timeout(30)
            ->retry(3, 200)                 // 3 tries, 200ms backoff
            ->withHeaders($this->signatureHeaders());
    }

    abstract protected function signatureHeaders(): array;

    protected function log(string $endpoint, array $req, $res): void
    {
        // queued write to genlogs (never block request path)
        dispatch(new LogIntegrationCall($endpoint, $req, $res));
    }
}
```

**Rules:** timeouts always set; idempotent reads may be sync, **writes go through Jobs**; every
call logged (endpoint, masked request, status, response, duration) to `genlogs`; failures retried
then surfaced (don't silently swallow).

---

## 3. BPJS VClaim (`VClaimService`)

The national insurance eligibility/claim API. Used by `Bpjsvclaim` (menu IDs 387–395; reads
`t_pendaftaran`, `m_poly`, `icd10`).

- **Auth/signature:** HMAC-SHA256 timestamp signature + `X-cons-id`, `X-timestamp`, `X-signature`,
  `user_key`. Responses are **LZ-string/AES decrypted** with a key derived from consid+secret+
  timestamp. Reproduce exactly — wrong decryption = garbage. Put this in
  `VClaimSignature` + `VClaimCrypto` helpers.
- **Core operations** (mirror legacy methods): cek **peserta** (by no kartu / NIK), **referensi**
  (poli, dokter, diagnosa, faskes), **SEP** (create/update/delete — Surat Eligibilitas Peserta),
  **rujukan** (referral lookup/create), **LPK**, **prb**, monitoring/klaim.
- **Where it writes:** SEP numbers attach to `t_pendaftaran`; document each in the module doc.
- **Sandbox first** (`config('integrations.bpjs.env') = sandbox|prod`). Parity-check request/response
  shapes against captured legacy traffic before prod.

```php
class VClaimService extends BaseHttpService
{
    public function cekPeserta(string $noKartu, string $tglSep): array { /* GET + decrypt */ }
    public function createSep(array $payload): array { /* POST via Job */ }
    public function refDiagnosa(string $q): array { /* cached reference lookup */ }
    protected function signatureHeaders(): array { /* consid/timestamp/signature/user_key */ }
}
```

---

## 4. BPJS Antrean (`AntreanService`)

Queue/appointment bridge to Mobile JKN. Used by `Bpjsantrean` (menu IDs 493–499; touches
`antrian` DB `antrian_register`, `reservasi`, `log_task`).

- Push/maintain antrean data (add antrean, update waktu/status per task, batalkan), jadwal dokter
  sync (HFIS), reservasi. Tasks are stage timestamps (`log_task` / `task_id`).
- All pushes = **queued Jobs** (the patient queue must not block on BPJS latency).
- Mirror the `antrian` DB writes; reconcile failures via the `log_task` audit.

---

## 5. e-Klaim / INA-CBG (`Casemix\EklaimService`)

INA-CBG/INA-DRG grouping for inpatient/outpatient claims. Used by `Casemixinacbgs` (2,611 LOC,
menu IDs 113/170/172/173; tables `m_inacbg`, `m_idrg`, `t_koding`, `t_klaim`, `res_cbg`,
`t_klaim_upload`).

- e-Klaim uses **AES-256 encrypted JSON envelopes**. Reproduce the legacy `Lbridgeeklaim`
  encrypt/decrypt + the `data`/`metadata`/`response` envelope shape exactly.
- **Operations:** new_claim, set_claim_data (demographics, diagnosa ICD-10, prosedur ICD-9, tarif),
  grouper (stage 1/2), final_claim, get_claim_data, delete_claim, reedit_claim, send_claim.
- **Coding** (`t_koding`) drives grouping — koder picks ICD-9/10 → group → INA-CBG code + tarif
  (`m_inacbg`). Heavy module; split into `KodingController`, `GrouperController`, `KlaimController`.
- Uploads (supporting docs) → `t_klaim_upload` (60k rows) — store on disk/object storage, keep
  paths in DB.

---

## 6. SatuSehat (`SatuSehat\SatuSehatService`)

National FHIR-based health data interoperability. Thin controller (`Satusehat`, 59 LOC, menu IDs
501/502), **fat service**.

- **Auth:** OAuth2 client-credentials → bearer token (cache until expiry). `config('integrations.satusehat')`.
- **FHIR resources:** Patient, Encounter, Condition, Observation (vitals/labs), Procedure,
  Medication(Request/Dispense), Composition (resume). Build resources from core EMR tables.
- **IHS numbers:** resolve/store patient & practitioner IHS IDs; map to `m_pasien`/`employees`.
- All sends = **queued Jobs**, idempotent (use FHIR resource `identifier` for dedupe), retried,
  logged. SatuSehat outages must not block clinical workflow.

---

## 7. Realtime queue display (sockets)

Legacy `Lsocket` is a **Node.js socket server** pushing live queue numbers to waiting-room screens.

- **Target (phase 2, optional):** Laravel **Reverb** (WebSocket server) + **Echo** (client).
  Broadcast a `QueueCalled`/`QueueUpdated` event when `antrian_klinik`/`antrian_farmasi` changes.
- Display screens subscribe to a public channel per loket/poli.
- Until Reverb is in, the legacy Node socket can keep running against the shared `antrian` DB.

```php
class QueueCalled implements ShouldBroadcast {
    public function broadcastOn() { return new Channel("antrian.{$this->poliId}"); }
}
```

---

## 8. Printing & PDFs

| Concern | Legacy | Laravel |
|---------|--------|---------|
| Documents (SEP, resume, billing, labels) | bundled `dompdf` + `Prints`/`Cetak` ctrls | `barryvdh/laravel-dompdf` Blade→PDF |
| Thermal receipts / queue tickets | `ThermalPrinter` (ESC/POS) | keep as `ThermalPrinterService` (ESC/POS) |
| Barcodes / patient labels | `BarcodeGenerator`, `PrintLabel` | `picqer/php-barcode-generator` |
| QR (e.g. SEP / e-resep) | custom | `endroid/qr-code` or picqer |

- `Prints` (61 methods, 59 views) and `Cetak` (23 methods) are **print catalogs** — one Blade-PDF
  template per document. Port templates 1:1; reuse the existing layout/letterhead assets.
- PDFs render from Blade views under `resources/views/prints/*`; generation can be queued for
  heavy/batch documents.
- Thermal printing stays server-side (ESC/POS over network/USB); expose via a Service the controller
  calls — keep the legacy command sequences.

---

## 9. Configuration skeleton

```php
// config/integrations.php
return [
  'bpjs' => [
    'env'       => env('BPJS_ENV', 'sandbox'),
    'base_url'  => env('BPJS_VCLAIM_URL'),
    'cons_id'   => env('BPJS_CONS_ID'),
    'secret'    => env('BPJS_SECRET'),
    'user_key'  => env('BPJS_USER_KEY'),
    'antrean'   => ['base_url' => env('BPJS_ANTREAN_URL'), 'username' => env('BPJS_ANTREAN_USER'), 'password' => env('BPJS_ANTREAN_PASS')],
  ],
  'eklaim'   => ['base_url' => env('EKLAIM_URL'), 'key' => env('EKLAIM_KEY'), 'signature_key' => env('EKLAIM_SIGN_KEY')],
  'satusehat'=> ['base_url' => env('SATUSEHAT_URL'), 'auth_url' => env('SATUSEHAT_AUTH_URL'), 'client_id' => env('SATUSEHAT_CLIENT_ID'), 'client_secret' => env('SATUSEHAT_CLIENT_SECRET'), 'org_id' => env('SATUSEHAT_ORG_ID')],
];
```

---

## 10. Integration Definition of Done

- [ ] Credentials/keys in `.env` + `config/integrations.php` — none hardcoded.
- [ ] Signature/crypto reproduced and verified against a known-good legacy request/response.
- [ ] Reads cached where safe (references); writes go through queued Jobs.
- [ ] Retries + timeout on every call; failures logged to `genlogs`, surfaced to the user/queue.
- [ ] Sandbox proven before prod; request/response shapes match `07` contracts.
- [ ] PDF/label/thermal output visually matches legacy (parity spot-check).
