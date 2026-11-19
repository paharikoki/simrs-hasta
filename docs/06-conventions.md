# 06 — Conventions: Naming, DataTables, Views, Helpers & the Module Recipe

> The "how to write the code" doc. Every module follows these patterns so the codebase stays
> uniform and an AI agent can scaffold a new module from memory. Read with `AGENTS.md` §3–4.

---

## 1. Directory & naming conventions

```
app/
  Http/
    Controllers/<Domain>/<Module>Controller.php     # thin, PascalCase
    Requests/<Module>/<Action>Request.php            # one per write action
    Middleware/CheckMenuAccess.php
  Models/<Domain>/<Entity>.php                       # Eloquent, singular PascalCase
  Services/
    DataTableService.php
    <Domain>/<Thing>Service.php                      # business logic, transactions
  Policies/<Module>Policy.php
  Support/Helpers.php                                # global functions (composer files autoload)
  View/Composers/MenuComposer.php
resources/views/
  layouts/{app,popup}.blade.php
  components/                                         # <x-card>, <x-btn>, <x-hidden>…
  <domain>/<module>/{index,form,_table,show}.blade.php
routes/
  web.php  +  <domain>.php                            # split per domain, RequireOnce in web.php
database/migrations/                                  # NEW/changed tables only
tests/Feature/<Module>/...
```

| Thing | Convention | Example |
|-------|------------|---------|
| Controller | `<Module>Controller`, thin, resourceful/invokable | `FarmasiLogistikStokController` |
| Service | `<Thing>Service`, holds logic + DB transactions | `PenjualanService` |
| Model | singular, PascalCase, grouped by domain | `App\Models\Farmasi\Obat` |
| FormRequest | `<Action>Request` | `SimpanPenjualanRequest` |
| Route name | `dot.case`, `<module>.<action>` | `farmasi.stok.index` |
| Blade view | `snake_case` mirroring legacy `Views/` | `farmasi/logistik/stok_index` |
| Indonesian domain terms | **stay Indonesian** (tables, concepts) | `rajal`, `ranap`, `obat`, `resep` |
| New English class names | OK where it improves clarity | `DataTableService`, `StokService` |
| Money / stock | `decimal` casts, never float | `'harga' => 'decimal:2'` |

> Keep legacy DOM element IDs in views (`#btnsubmit`, `#listdata`, `#formdata`, `#modal-*`) so the
> existing jQuery patterns port with minimal edits (`AGENTS.md` §4.6).

---

## 2. Thin controller / fat service pattern

The legacy LOC lives in queries and business logic. In Laravel that moves out of the controller.

```php
// ❌ legacy: 4,901-line controller with SQL + business rules inline
// ✅ target:
class StokController extends Controller
{
    public function __construct(private StokService $stok) {}

    public function index()
    {
        $this->authorize('viewAny', Stok::class);
        return view('farmasi.logistik.stok_index');
    }

    public function data(Request $request, DataTableService $dt)   // DataTables JSON
    {
        return $dt->handle(Stok::query()->with('obat'), $request, [
            'columns' => ['obat.nama', 'batch', 'expired', 'stok'],
            'search'  => ['obat.nama', 'batch'],
        ]);
    }

    public function store(SimpanPenjualanRequest $request)
    {
        $result = $this->stok->jualObat($request->validated());   // transaction inside service
        return response()->json(['status' => 'ok', 'id' => $result->ID]);
    }
}
```

Services own DB transactions, stock math, and cross-table writes:

```php
class PenjualanService
{
    public function jualObat(array $data): BillingObat
    {
        return DB::connection('farmasi')->transaction(function () use ($data) {
            // 1) pick batch (FEFO), 2) decrement f_depo_stok, 3) write t_billing_obat(+detail),
            // 4) write t_kartu_stok ledger, 5) sync charge to core t_billing_detail
            // mirrors legacy Mfarmasi::savePenjualan / selectBatchPenjualan
        });
    }
}
```

---

## 3. DataTableService (the server-side list pattern)

**Every list screen** uses jQuery DataTables server-side. Keep the existing front-end JS and JSON
shape; only the backend changes. Contract: `{draw, recordsTotal, recordsFiltered, data}`.

```php
// app/Services/DataTableService.php
class DataTableService
{
    /**
     * @param  Builder  $query     base Eloquent/DB query (already scoped/joined)
     * @param  Request  $request   the DataTables request (draw, start, length, search, order)
     * @param  array    $config    ['columns'=>[...orderable...], 'search'=>[...searchable...],
     *                              'map'=>fn($row)=>[...], 'addWhere'=>fn($q)=>...]
     */
    public function handle(Builder $query, Request $request, array $config): JsonResponse
    {
        $columns  = $config['columns'] ?? [];
        $search   = $config['search']  ?? $columns;
        $total    = (clone $query)->count();

        if ($term = $request->input('search.value')) {
            $query->where(function ($q) use ($search, $term) {
                foreach ($search as $col) $q->orWhere($col, 'like', "%{$term}%");
            });
        }
        $filtered = (clone $query)->count();

        if ($request->filled('order.0.column')) {
            $col = $columns[$request->input('order.0.column')] ?? $columns[0];
            $query->orderBy($col, $request->input('order.0.dir', 'asc'));
        }

        $rows = $query->skip((int) $request->input('start', 0))
                      ->take((int) $request->input('length', 10))
                      ->get();

        $map  = $config['map'] ?? fn ($r) => $r->toArray();

        return response()->json([
            'draw'            => (int) $request->input('draw'),
            'recordsTotal'    => $total,
            'recordsFiltered' => $filtered,
            'data'            => $rows->map($map)->all(),
        ]);
    }
}
```

> **Rules:** never load full tables into Blade (`AGENTS.md` §1.8). Bind LIKE params (no string
> concatenation — the legacy `Mdt_*` SQL had SQLi risk, `01-architecture.md`). Order/search columns
> per screen come from the module doc (ported from the legacy `column_order`/`column_search`
> arrays). `yajra/laravel-datatables` is an acceptable drop-in — pick one approach and use it
> everywhere.

Front-end stays as-is:
```js
$('#listdata').DataTable({
  processing: true, serverSide: true,
  ajax: { url: '/farmasi/stok/data', type: 'GET' },
  columns: [ {data:'obat'}, {data:'batch'}, {data:'expired'}, {data:'stok'} ],
});
```

---

## 4. Views: Blade + AdminLTE 3

- `@extends('layouts.app')` (= legacy `tpl/main`) for full pages; `layouts.popup` (= `tpl/main_popup`)
  for modal/popup screens.
- `@section('content')`, `@push('scripts')`, `@push('styles')`.
- Reuse `/assets` (AdminLTE, jQuery, DataTables, select2, toastr) verbatim — do not re-theme.
- Convert legacy view helpers to **Blade components**:

| Legacy helper | Blade component |
|---------------|-----------------|
| `card_element(...)` | `<x-card title="...">...</x-card>` |
| `btn_custom_small(...)` | `<x-btn size="sm" :variant="...">` |
| `hidden_('id', $v)` | `<x-hidden name="id" :value="$v" />` |
| `formatRupiah($n)` | `@money($n)` / `{{ rupiah($n) }}` |
| `dateformatindo($d, 92)` | `{{ tanggal($d, 'long') }}` |

- **UI decision (locked):** Blade + jQuery DataTables for the port (reuses existing JS). Adopt
  **Livewire 3** only for genuinely complex new interactive forms (e.g. the resep/racikan builder).
  Do **not** rewrite all 1,461 views into Livewire.
- Convert `?mod=edit&id=<enc>` query-string routing to REST: `/<resource>/{id}/edit`.

---

## 5. Helpers (`App\Support\Helpers`, composer `files` autoload)

Port these legacy globals; keep names so views map cleanly:

| Helper | Purpose | Laravel impl |
|--------|---------|--------------|
| `enc_dec($mode,$v)` | legacy ID crypt shim (boundary only) | AES-128-CTR, legacy key/IV |
| `rupiah($n)` / `formatRupiah` | money format | `Number::currency` or `number_format` |
| `formatStok($n)` / `formatAngka` | qty/number format | `number_format` |
| `tanggal($d,$fmt)` / `dateformatindo` | Indonesian dates | Carbon + locale `id` |
| `terbilang($n)` | number → words (invoices) | port legacy fn |
| `umur($tgl_lahir)` | age from DOB | Carbon diff |

```php
// composer.json
"autoload": { "files": ["app/Support/Helpers.php"] }
```

---

## 6. Validation (FormRequest per write action)

```php
class SimpanPenjualanRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()->can('jual', \App\Models\Farmasi\BillingObat::class);
    }
    public function rules(): array
    {
        return [
            'idpendaftaran' => ['required', 'exists:mysql.t_pendaftaran,ID'],
            'items'         => ['required', 'array', 'min:1'],
            'items.*.idobat'=> ['required', 'integer'],
            'items.*.qty'   => ['required', 'numeric', 'min:0.01'],
        ];
    }
}
```

Mirror the legacy server-side checks. Money/qty = numeric with min bounds. Cross-DB existence rules
qualify the connection (`exists:mysql.t_pendaftaran,ID`).

---

## 7. Routes (explicit, named, per-domain)

```php
// routes/web.php
Route::middleware(['web', 'auth'])->group(function () {
    require __DIR__.'/foundation.php';
    require __DIR__.'/farmasi.php';
    require __DIR__.'/rajal.php';
    // …one file per domain
});

// routes/farmasi.php
Route::prefix('farmasi/stok')->name('farmasi.stok.')->middleware('menu:300')->group(function () {
    Route::get('/',        [StokController::class, 'index'])->name('index');
    Route::get('/data',    [StokController::class, 'data'])->name('data');     // DataTables
    Route::post('/jual',   [StokController::class, 'store'])->name('store');
});
```

Route names = `<module>.<action>`. Gate with `menu:<id>` (menu id from the module doc /
`reference/controllers.json`).

---

## 8. The module recipe (repeat for every module)

From `AGENTS.md` §4, made concrete:

1. **Open** `docs/modules/<module>.md`. Read its routes, actions→methods map, tables, views, rules.
2. **Models** — create Eloquent models on the right connection (`04-database.md`). Casts, relations,
   `$timestamps=false`.
3. **Policy + middleware** — add the menu IDs; gate every route with `menu:<id>` + a Policy verb.
4. **Service(s)** — move business logic/transactions out of the controller; mirror the legacy
   `M*`/`Mfarmasi` methods named in the doc.
5. **Controller(s)** — thin; split heavy legacy controllers per the doc's proposed split.
6. **DataTables endpoints** — `data()` methods via `DataTableService`; columns from the doc.
7. **FormRequests** — one per write action; mirror legacy validation.
8. **Blade views** — port AdminLTE markup under `layouts/app`/`popup`; keep element IDs.
9. **Tests** — happy path + permission-denied (403) + one validation failure.
10. **Update** the module doc's `## Status` + note deviations and `// TODO(verify)` items.

**Definition of Done:** `AGENTS.md` §6. **Parity gate before cutover:** `03-migration-strategy.md` §5.

---

## 9. Quality gates (CI)

- `./vendor/bin/pint` — formatting.
- `./vendor/bin/phpstan analyse` (level 5+) — static analysis.
- `./vendor/bin/pest` — feature tests green.
- No raw string-concatenated SQL. No floats in money/stock. No `SELECT *` on the wide
  transactional tables (`04-database.md` §6).
