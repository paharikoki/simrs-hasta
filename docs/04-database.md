# 04 — Database: 4 Connections, Schema Map & Cross-DB Strategy

> **Hard rule (`AGENTS.md` §1.3):** Do not invent schema. The 295 tables already exist. Map onto
> them. New/changed tables = a new migration documented in the module's `## Schema changes`.
> Machine-readable inventory: [`reference/db_tables.json`](./reference/db_tables.json).

---

## 1. The four databases

| Laravel connection | MySQL database | Tables | Purpose |
|--------------------|----------------|:------:|---------|
| `mysql` (default) | `esirs_rshasta` | 228 | Core: patients, registration, clinical/EMR, billing, master data, claims |
| `antrian` | `esirs_rshasta_antrian` | 13 | Queue/ticketing system (register, klinik, farmasi queues) |
| `farmasi` | `esirs_rshasta_farmasi` | 50 | Pharmacy & logistics: drugs, stock, sales, procurement |
| `genlogs` | `esirs_rshasta_genlogs` | 4 | Audit/general logs (user_log, billing_detail log, aplicare, skd) |

All four live on the **same MySQL server** in the legacy deployment, which is why cross-database
joins work (`esirs_rshasta.t_pendaftaran` referenced from the farmasi connection). Preserve this.

### `config/database.php`

```php
'connections' => [
    'mysql' => [  // default — esirs_rshasta
        'driver' => 'mysql',
        'host' => env('DB_HOST', '127.0.0.1'),
        'port' => env('DB_PORT', '3306'),
        'database' => env('DB_DATABASE', 'esirs_rshasta'),
        'username' => env('DB_USERNAME'),
        'password' => env('DB_PASSWORD'),
        'charset' => 'utf8mb4',
        'collation' => 'utf8mb4_unicode_ci',
        'strict' => false,            // legacy data violates STRICT mode in places
        'engine' => 'InnoDB',
    ],
    'antrian' => [ /* …same host… */ 'database' => env('DB_ANTRIAN', 'esirs_rshasta_antrian') ],
    'farmasi' => [ /* …same host… */ 'database' => env('DB_FARMASI', 'esirs_rshasta_farmasi') ],
    'genlogs' => [ /* …same host… */ 'database' => env('DB_GENLOGS', 'esirs_rshasta_genlogs') ],
],
```

```dotenv
# .env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=esirs_rshasta
DB_ANTRIAN=esirs_rshasta_antrian
DB_FARMASI=esirs_rshasta_farmasi
DB_GENLOGS=esirs_rshasta_genlogs
DB_USERNAME=...
DB_PASSWORD=...
```

> **Phase 0 (`03-migration-strategy.md`):** start with **read-only** credentials. Grant write per
> connection only when a module that writes to it is being cut over.
> **`strict => false`** is required — legacy rows have zero-dates, loose enums, and missing
> defaults that STRICT mode rejects.

---

## 2. Eloquent model conventions for legacy tables

Legacy tables don't follow Laravel defaults. Every model needs explicit configuration:

```php
namespace App\Models\Farmasi;

use Illuminate\Database\Eloquent\Model;

class Obat extends Model
{
    protected $connection = 'farmasi';   // REQUIRED — never rely on default
    protected $table = 'f_obat';         // legacy name, keep it
    protected $primaryKey = 'ID';        // legacy PK is uppercase 'ID' (see models.json)
    public $incrementing = true;
    protected $keyType = 'int';
    public $timestamps = false;          // most legacy tables have no created_at/updated_at

    protected $guarded = [];             // or explicit $fillable per the legacy allowedFields
    protected $casts = [
        'harga_jual' => 'decimal:2',     // money/stock = decimal, NEVER float (AGENTS.md §1.7)
        'stok'       => 'decimal:2',
    ];
}
```

**Checklist for each model:**
- [ ] `$connection` set to the owning group (`mysql`/`antrian`/`farmasi`/`genlogs`).
- [ ] `$table` = exact legacy name.
- [ ] `$primaryKey` — most are `ID` (uppercase). Confirm in `reference/models.json`.
- [ ] `$timestamps = false` unless the table truly has `created_at`/`updated_at`.
- [ ] `$casts` for money/stock = `decimal:N`, dates = `date`/`datetime`, flags = `bool`/`int`.
- [ ] Relations cross connections fine **as long as both connections share a MySQL server**
      (Eloquent will qualify the table). For explicit joins see §4.

### The legacy `Models/Table/*` map (closest to Eloquent)

These 36 models already map 1:1 to tables and have `$allowedFields`. Port them first. From
[`reference/models.json`](./reference/models.json):

| Legacy model | Table | Conn (likely) | PK |
|--------------|-------|---------------|----|
| `Table/ObatModel` | `f_obat` | farmasi | ID |
| `Table/ObatDetail` | `f_obat_detail` | farmasi | ID |
| `Table/Depo` | `f_depo` | farmasi | ID |
| `Table/DepoStok` | `f_depo_stok` | farmasi | — |
| `Table/KartuStokModel` | `t_kartu_stok` | farmasi | ID |
| `Table/MutasiStok` (+Detail) | `t_mutasi_stok(_detail)` | farmasi | ID |
| `Table/Opname` (+Detail) | `t_opname(_detail)` | farmasi | ID |
| `Table/Pembelian` (+Detail) | `t_pembelian_obat(_detail)` | farmasi | ID |
| `Table/PermintaanUnit` (+Detail) | `t_permintaan_unit(_detail)` | farmasi | ID |
| `Table/PengajuanBarang` (+Detail) | `t_pengajuan_barang(_detail)` | farmasi | ID |
| `Table/ReturObat` (+Detail) | `t_retur_obat(_detail)` | farmasi | ID |
| `Table/BillingObat` (+Detail) | `t_billing_obat(_detail)` | farmasi | ID |
| `Table/TerapiObat(Farmasi)` | `t_terapi_obat` | farmasi | ID |
| `Table/TerapiObatRacikan(Farmasi)` | `t_terapi_obat_racikan` | farmasi | ID |
| `Table/Supplier` | `f_supplier` | farmasi | ID |
| `Table/BarangModel` | `f_barang` | farmasi | ID |
| `Table/PendaftaranModel` | `t_pendaftaran` | mysql | ID |
| `Table/PolyModel` | `m_poly` | mysql | ID |
| `Table/RuangModel` | `m_ruang` | mysql | ID |
| `Table/DokterModel` | `v_alldokter` (view) | mysql | ID |
| `Table/EmployeeModel` | `employees` | mysql | ID |
| `Table/DiagnosaModel` | `icd10` | mysql | ID |
| `Table/ProsedurModel` | `icd9` | mysql | ID |
| `Table/KartuStokBarang` | `t_kartu_stok_barang` | farmasi | ID |
| `Table/OpnameNonFarmasi` (+Detail) | `t_opname_nonfarmasi(_detail)` | farmasi | ID |

> The "fat" query models — `Mapp` (254 methods), `Mfarmasi` (116), `Mrajal` (99), `Mpenunjang`
> (90), `Mdt_*` (DataTables SQL) — are **not** Eloquent models. Their methods become
> `App\Services\*` methods + Eloquent queries. See `06-conventions.md`.

---

## 3. Schema map by database

### `mysql` — `esirs_rshasta` (228 tables)

Naming prefixes:
- **`m_*` (58)** — master/reference data. Built in Phase 2. Key: `m_pasien`, `m_poly`, `m_ruang`,
  `m_ruang_tempat_tidur`, `m_tarif`(+`_detail`), `m_dokter`, `m_carabayar`, `m_kelas`,
  `m_inacbg`, `m_idrg`, region cascade (`m_provinsi`→`m_kota`→`m_kecamatan`→`m_kelurahan`),
  `m_jadwal_dokter`, `m_komponen_tarif`, `m_kelas_x_komponen_tarif`, `m_lab_*`.
- **`t_*` (91)** — transactional. `t_pendaftaran` (the spine of every encounter), `t_admission`
  (inpatient), `t_billing`(+`_detail`), `t_cppt_ranap`, `t_pemeriksaan_ttv`, `t_triase_igd`,
  `t_orderlab`/`t_orderpa`/`t_radiologi`, `t_terapi_obat`, `t_koding`, `t_klaim`(+`_upload`),
  `t_deposit_ranap`, `t_konsul_ranap`, `t_diagnosakep` (nursing), `t_resumemedis_ranap`.
- **`icd9` / `icd10`** — procedure/diagnosis code masters.
- **`employees`, `user_level`, `menu`, `level_x_menu`** — auth/RBAC (see `05-auth-and-rbac.md`).
- **`v_*` (17)** — DB views (e.g. `v_alldokter`, `v_resep`). Map as read-only models.
- **other (61)** — `tmp_*` carts/scratch tables, `res_cbg`, `app_setting`, `apps`, snapshots.

**Biggest tables (plan for pagination/indexes):** `t_terapi_obat` (95k), `m_pasien*` (~88k),
`m_kelurahan` (80k), `t_billing_detail` (65k), `t_klaim_upload` (60k), `m_idrg` (46k),
`icd10` (42k), `t_hasillab_detail` (30k), `m_inacbg` (23k).

> ⚠️ Several tables have `_copy1` / `_new` / `_latest` / `_iso` siblings
> (`m_pasien_new`, `m_pasien_latest`, `t_billing_detail_copy1`, `m_ruang_copy1`). These are legacy
> backups/snapshots. **Do not** treat them as live tables — confirm the canonical one per module
> (`m_pasien`, not `m_pasien_new`) and mark the rest `// legacy snapshot, do not write`.

### `antrian` — `esirs_rshasta_antrian` (13 tables)

Live queue system. Tables (with row counts at extract time):
`antrian_register` (14k), `antrian_klinik` (14k), `antrian_farmasi` (13.5k), `update_antrian_klinik`
(1.2k), `update_antrian_farmasi`, `reservasi` (4.6k), `loket_register`, `kode_antrian`,
`channel_display`, `setting_register`, `log_task` (60k), `task_id`, `types`.
No `m_/t_` prefixes here — use exact names. Owned by the Antrian/Antrean modules (Phase 3).

### `farmasi` — `esirs_rshasta_farmasi` (50 tables)

- **`f_*` (21)** master: `f_obat` (3.8k), `f_obat_detail` (batch/expiry, 11.8k), `f_depo`,
  `f_depo_stok` (11.6k), `f_signa`, `f_satuan_obat`, `f_supplier`, `f_golongan_obat`,
  `f_kelompok_terapi_obat`, `f_produsen`, `f_jenis_barang`, `f_kategori_barang`.
- **`t_*` (25)** transactional: `t_terapi_obat` (103k — prescriptions), `t_billing_obat`(+`_detail`
  112k — dispensing charges), `t_mutasi_stok`(+`_detail` 153k — stock movements), `t_opname`(+detail),
  `t_pemesanan_barang`(+detail — PO), `t_penerimaan_barang`(+detail — GRN), `t_permintaan_unit`(+detail),
  `t_retur_obat`(+detail), `t_hutang_obat`(+detail), `t_buffer_stok`, `t_kartu_stok(_barang)`.
- **`v_*` (3)** views: `v_resep`, `v_resep_new`, `v_bill_nonpasien`.
- ⚠️ `_copy1` snapshots exist here too (`f_obat_copy1`, `f_depo_stok_copy1`,
  `t_billing_obat_detail_copy1`) — ignore for writes.

### `genlogs` — `esirs_rshasta_genlogs` (4 tables)

`user_log` (33k — login/activity audit), `log_billing_detail` (65k), `log_aplicare`, `log_skd`.
Write via Observers/Jobs, never block the request path. Keep this connection write-only-ish.

---

## 4. Cross-database joins (the tricky part)

The legacy farmasi code joins core tables, e.g. dispensing needs the patient/encounter:

```sql
-- legacy: from the farmasi connection
SELECT bo.*, p.no_rm, p.nama
FROM t_billing_obat bo
JOIN esirs_rshasta.t_pendaftaran p ON p.ID = bo.idpendaftaran
```

Three strategies, in order of preference:

1. **Fully-qualified join (same server).** Reference the other DB by name. Works in Eloquent via
   `DB::raw` / explicit `->join('esirs_rshasta.t_pendaftaran as p', ...)`. Keep the DB name in an
   env-driven config constant, not hardcoded, so non-prod servers can differ:
   ```php
   $core = config('database.connections.mysql.database'); // 'esirs_rshasta'
   BillingObat::query()
       ->join("{$core}.t_pendaftaran as p", 'p.ID', '=', 't_billing_obat.idpendaftaran');
   ```
2. **Read-only DB view** in the owning database that pre-joins the cross-DB table. Map an Eloquent
   model to the view. Use when the join repeats across many screens.
3. **App-level join** (two queries + merge in PHP). Use only when the databases might live on
   different servers, or the result set is small. Avoid on hot DataTable paths.

**Document every cross-DB join** in the relevant module doc's `## Cross-DB joins` section, listing
the source connection, target `db.table`, join keys, and chosen strategy.

Known cross-DB hotspots (from controller `tables` in `reference/controllers.json`):
- `Farmasilogistik` joins `t_pendaftaran p`, `t_admission a`, `employees e` (core) from farmasi.
- `Pembayaran` joins farmasi billing (`t_billing_obat`) into core billing.
- BPJS/claim modules read `t_pendaftaran`, `icd10`, `m_poly` (core) while writing `t_klaim`.

---

## 5. Migrations policy

- **Never** `migrate:fresh`/`migrate:refresh` against these databases. They hold production data.
- New Laravel-internal tables go in the **default** `mysql` connection (or a dedicated one):
  `sessions` (if DB-backed), `jobs`, `job_batches`, `failed_jobs`, `cache`, `cache_locks`,
  `password_reset_tokens`, and Spatie permission tables (`05-auth-and-rbac.md`).
- A migration that touches an existing table must be **additive** (add nullable column / index),
  reversible, and recorded in the module's `## Schema changes`. Example: a nullable
  `password_algo` flag on `employees` for the bcrypt upgrade.
- Set the connection explicitly on every migration:
  ```php
  Schema::connection('mysql')->create('jobs', function (Blueprint $t) { /* … */ });
  ```
- Pin the `migrations` table to the default connection in `config/database.php`
  (`'migrations' => 'migrations'`) so artisan tracks state in one place.

---

## 6. Indexing & performance notes

- DataTable endpoints on `t_terapi_obat` (95k), `t_billing_detail` (65k),
  `t_mutasi_stok_detail` (153k), `t_billing_obat_detail` (112k) **must** paginate server-side and
  filter on indexed columns. Verify indexes exist on the search/order columns the legacy `Mdt_*`
  models used; add covering indexes via additive migration if missing (record it).
- Patient lookups hit `m_pasien` (83k) — search by `no_rm`/`nik`/`nama`; ensure those are indexed.
- The region cascade (`m_kelurahan` 80k) is read via Ajaxload; cache the upper levels
  (provinsi/kota) — they rarely change.
- Prefer `select()` of needed columns over `SELECT *` on the wide transactional tables.
