# Module: Manage (Users / Levels / Menu / Settings)

> **Phase 1** · domain `foundation` · legacy controller `Manage.php`
> Source of truth for conventions: `../AGENTS.md`, `../06-conventions.md`. Build order: `../03-migration-strategy.md`.

## At a glance

| Metric | Value |
|--------|-------|
| Legacy LOC | 1113 |
| Legacy public methods | 43 |
| Legacy views | 8 |
| Menu IDs | 339, 349, 388, 5, 6, 7, 8 |
| Risk / split | **HIGH — split into multiple thin controllers** |

## Tables touched (extracted — verify & complete from source)

`app_setting`

> Confirm each table's connection in `../04-database.md` (`mysql` / `antrian` / `farmasi` / `genlogs`)
> and create Eloquent models with `$connection`, `$table`, `$primaryKey`, casts.

## Permissions

Gate every route with `menu:<id>` middleware + a `ManagePolicy` verb. Menu IDs: 339, 349, 388, 5, 6, 7, 8.
See `../05-auth-and-rbac.md`.

## Proposed controller split (HIGH risk — 43 methods)

This legacy controller is too large for one Laravel controller. Split by sub-feature, e.g.:

- `ManageController` — index/landing + shared list screens
- `Manage<SubFeature>Controller` — group the write actions below by domain concern
- Move all SQL/business logic into `App\Services\Foundation\*` (transactions).

> Fill in the concrete split after reading the legacy methods. Group writes that touch the same
> table-set into one controller + service.
## Actions → methods map (port each)

Every legacy public method needs a Laravel equivalent or an explicit "obsolete" note.

- `index()` → `// TODO map to action`
- `users()` → `// TODO map to action`
- `user_check()` → `// TODO map to action`
- `users_getdata()` → `// TODO map to action`
- `users_detail()` → `// TODO map to action`
- `dep_treeview()` → `// TODO map to action`
- `users_save()` → `// TODO map to action`
- `users_del()` → `// TODO map to action`
- `users_aktif()` → `// TODO map to action`
- `groups()` → `// TODO map to action`
- `groups_getdata()` → `// TODO map to action`
- `groups_save()` → `// TODO map to action`
- `groups_del()` → `// TODO map to action`
- `groups_access()` → `// TODO map to action`
- `groups_access_content()` → `// TODO map to action`
- `isExist()` → `// TODO map to action`
- `qmenuaccess()` → `// TODO map to action`
- `groups_access_save()` → `// TODO map to action`
- `menu()` → `// TODO map to action`
- `menu_content()` → `// TODO map to action`
- `menu_save()` → `// TODO map to action`
- `menu_del()` → `// TODO map to action`
- `parseJsonArray()` → `// TODO map to action`
- `frontendmenu_save()` → `// TODO map to action`
- `frontendmenu_save1()` → `// TODO map to action`
- `recursiveDelete()` → `// TODO map to action`
- `frontendmenu_del()` → `// TODO map to action`
- `setting()` → `// TODO map to action`
- `appsetting_save()` → `// TODO map to action`
- `bridgingapi()` → `// TODO map to action`
- `bridging_content()` → `// TODO map to action`
- `bridging_getdata()` → `// TODO map to action`
- `bridging_save()` → `// TODO map to action`
- `bridging_del()` → `// TODO map to action`
- `backupdb()` → `// TODO map to action`
- `dobackup()` → `// TODO map to action`
- `dobackup()` → `// TODO map to action`
- `list_file()` → `// TODO map to action`
- `link_asesmen()` → `// TODO map to action`
- `la_getdata()` → `// TODO map to action`
- `la_save()` → `// TODO map to action`
- `la_del()` → `// TODO map to action`

## DataTables endpoints (server-side)

These legacy methods return `{draw, recordsTotal, recordsFiltered, data}` — port via `DataTableService` (`../06-conventions.md` §3):

- `users_getdata()` → `GET .../data` 
- `groups_getdata()` → `GET .../data` 
- `bridging_getdata()` → `GET .../data` 
- `la_getdata()` → `GET .../data` 
## Write actions (need FormRequest + Policy + Service + transaction)

- `users_save()`
- `users_del()`
- `groups_save()`
- `groups_del()`
- `groups_access_save()`
- `menu_save()`
- `menu_del()`
- `frontendmenu_save()`
- `frontendmenu_save1()`
- `recursiveDelete()`
- `frontendmenu_del()`
- `appsetting_save()`
- `bridging_save()`
- `bridging_del()`
- `backupdb()`
- `la_save()`
- `la_del()`
## Views to port (AdminLTE → Blade)

- `manage/backupdb_view` → `resources/views/foundation/manage/manage_backupdb.blade.php`
- `manage/bridging_view` → `resources/views/foundation/manage/manage_bridging.blade.php`
- `manage/group_access_view` → `resources/views/foundation/manage/manage_group_access.blade.php`
- `manage/groups_view` → `resources/views/foundation/manage/manage_groups.blade.php`
- `manage/linkasesmen_view` → `resources/views/foundation/manage/manage_linkasesmen.blade.php`
- `manage/menu_view` → `resources/views/foundation/manage/manage_menu.blade.php`
- `manage/setting_view` → `resources/views/foundation/manage/manage_setting.blade.php`
- `manage/users_view` → `resources/views/foundation/manage/manage_users.blade.php`

## Routes (define explicit + named)

```php
// routes/foundation.php
Route::prefix('manage')->name('manage.')->middleware(['auth'/*, 'menu:<id>'*/])->group(function () {
    Route::get('/', [ManageController::class, 'index'])->name('index');
    // Route::get('/data', [ManageController::class, 'data'])->name('data'); // DataTables
    // …one route per action above
});
```

## Cross-DB joins

_(List any join into another database here — source conn, target `db.table`, keys, strategy.
See `../04-database.md` §4.)_

## Business rules / gotchas

- _(Capture documented rules here as you read the legacy method bodies. Leave `// TODO(verify)` for ambiguities.)_

## Schema changes

_(None unless a new/changed table is required. Record additive migrations here.)_

## Status

- [ ] Models on correct connection (casts/relations/fillable)
- [ ] Routes (explicit + named) gated by `menu:<id>` + Policy
- [ ] Controller(s) thin; logic in Services
- [ ] DataTables endpoints server-side
- [ ] FormRequest validation on writes
- [ ] Blade views under correct layout
- [ ] Feature tests: happy path + permission denied + validation failure
- [ ] Parity-checked vs legacy (`../03-migration-strategy.md` §5)
- [ ] Deviations documented above
