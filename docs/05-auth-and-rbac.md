# 05 — Auth, RBAC & ID Obfuscation

> Reconstructs the **ionCube-encrypted `SimrsController`** contract (its source is unreadable) from
> its call sites and the `Mapp` model method names. Re-implement this behavior natively in Laravel.
> This is foundation — built in Phase 1 (`03-migration-strategy.md`). Everything else depends on it.

---

## 1. Legacy auth model (as-is)

### Login flow (`Login` controller — methods: `index`, `process`, `logas`, `forgotpassword`, `logout`, `encpass`, `decpass`)

```
GET  /login              → Login::index()   → views/login_view
POST /login (process)    → Login::process() → Mapp::users_auth(user, pwd)
                                              → on success: set session, Mapp::end_login() + insert_userlog()
                                              → redirect /home
GET  /login/logout       → Login::logout()  → destroy session
GET  /login/logas/{id}   → Login::logas()   → ADMIN impersonation ("login as")
     forgotpassword / encpass / decpass     → password reset + base64 helpers
```

### How passwords are stored (⚠️ critical)

`employees.PWD` holds **`base64_encode($plaintext)`** — NOT a hash. `Mapp::users_auth()` compares
`base64_encode($input) === $row->PWD`. This is **not security**. `encpass`/`decpass` are just
base64 wrappers.

> **Do NOT copy this.** Migration rule (`03-migration-strategy.md` §4.3): lazy re-hash. On a
> successful login, if the stored value is still base64-plain, verify it, then overwrite `PWD` with
> `bcrypt`. Track upgraded rows with an additive nullable `password_algo` column. Optionally run a
> forced reset campaign instead.

### Session keys the legacy app sets

From the guard pattern in `01-architecture.md`:
```php
session()->get('logged_in')   // bool
session()->get('idp')         // employee id (the logged-in user)
session()->get('levelid')     // user_level id → drives menu access
// plus: name, photo, profesi, depo/unit context, etc.
```

### Permission gate (repeated at the top of every protected method)

```php
if (session()->get('logged_in') == FALSE && !session()->get('idp'))
    return redirect()->to('/login');
if (!$this->mapp->have_menu_access(session()->get('levelid'), $menuid))
    return redirect()->to(base_url('warning/alert/2'));
```

`$menuid` is a hardcoded integer per method. The full menu-id-per-controller map is in
[`reference/controllers.json`](./reference/controllers.json) (`menuids` array) and surfaced in each
module doc.

---

## 2. RBAC data model

Menu-based, **not** role-name based. A `user_level` is granted a set of menu IDs.

```
employees                 user_level              menu                     level_x_menu
─────────                 ──────────              ────                     ────────────
ID (PK)                   ID (PK)                 id_menu (PK)             id_level  ─┐ FK user_level
username                  level_name              menu (label)            id_menu   ─┘ FK menu
PWD (base64!)             …                       link / url               (+ CRUD flags?)
levelid → user_level                              parent_id (tree)
…                                                 icon, urutan (order)
```

- `menu` is a **tree** (parent/child, ordered by `urutan`) → renders the AdminLTE sidebar.
- `level_x_menu` is the join: which levels see/act on which menu nodes.
- `Mapp` methods that drive this (from `reference/models.json`):
  `users_auth`, `end_login`, `latest_login`, `qgroups`, `groups_insert/upd/del`,
  `menu_by_group`, `menu_by_group_panel`, `qAllMenu`, `selectMenuAll`, `selectMenu`, `sMenu`,
  `qGetMenu`, `smenu_nomain`, `insertAccess`, `insertAccessMenu`, `groups_access_insert`,
  `getAccess`, `cekAccess`, `selectAccess`, and `have_menu_access` (the gate).

The **Manage** controller is the admin UI for all of this (methods: `users`, `users_save`,
`users_del`, `users_aktif`, `groups`, `groups_save`, `groups_access`, `groups_access_save`,
`menu`, `menu_save`, `menu_del`, `frontendmenu_save`, `setting`, `appsetting_save`,
`bridgingapi`, `backupdb`, `link_asesmen`…). Split it into `UsersController`, `LevelsController`
(= groups), `MenuController`, `SettingController` in the rebuild.

---

## 3. Target Laravel design

### 3.1 User model & guard

```php
// app/Models/User.php  (maps to employees)
class User extends Authenticatable
{
    protected $connection = 'mysql';
    protected $table = 'employees';
    protected $primaryKey = 'ID';
    public $timestamps = false;

    protected $hidden = ['PWD'];
    public function getAuthPassword() { return $this->PWD; }   // Fortify reads this

    public function level()  { return $this->belongsTo(UserLevel::class, 'levelid', 'ID'); }
    public function username_field() { return 'username'; }
}
```

### 3.2 Fortify custom login with lazy bcrypt upgrade

```php
// AuthServiceProvider / FortifyServiceProvider
Fortify::authenticateUsing(function (Request $request) {
    $user = User::where('username', $request->username)->first();
    if (! $user) return null;

    // 1) already bcrypt? normal check
    if (Str::startsWith($user->PWD, ['$2y$', '$2a$', '$argon'])) {
        return Hash::check($request->password, $user->PWD) ? $user : null;
    }
    // 2) legacy base64 plaintext → verify then upgrade
    if (base64_encode($request->password) === $user->PWD) {
        $user->forceFill(['PWD' => Hash::make($request->password)])->save();
        return $user;
    }
    return null;
});
```

Login view = port of `login_view`; forgot-password = `forgot_password_view`.

### 3.3 `CheckMenuAccess` middleware (replaces the inline `if` gate)

```php
// app/Http/Middleware/CheckMenuAccess.php
class CheckMenuAccess
{
    public function handle(Request $request, Closure $next, string $menuId)
    {
        if (! auth()->check()) return redirect()->route('login');

        $levelId = auth()->user()->levelid;
        if (! app(MenuAccess::class)->has($levelId, (int) $menuId)) {
            abort(403);   // = legacy warning/alert/2
        }
        return $next($request);
    }
}
```

Register the alias `'menu' => CheckMenuAccess::class` and gate routes:

```php
Route::middleware(['auth', 'menu:654'])
    ->get('/farmasiklinis', [FarmasiKlinisController::class, 'index'])
    ->name('farmasiklinis.index');
```

`MenuAccess::has($levelId, $menuId)` queries `level_x_menu` (cache per level for the request /
session). This is the native `have_menu_access`.

### 3.4 Menu rendering (replaces `Lapp::menu_navigation()`)

A **View Composer** (or `HandlesMenu` trait) injects into every layout:
- `$menunav` — the permitted menu tree for the current level (sidebar).
- `$breadcrumb` — derived from the active route/menu node.
- `$content_title` — page title.

```php
// app/Providers/ViewServiceProvider.php
View::composer(['layouts.app'], function ($view) {
    $level = auth()->user()->levelid;
    $view->with('menunav', app(MenuService::class)->treeFor($level));
});
```

### 3.5 spatie/laravel-permission bridge (optional but recommended)

Per `AGENTS.md` §2: bridge the menu model to Spatie. One **permission per menu node**
(`menu.<id>`), one **role per `user_level`**. Sync `level_x_menu` → role-permission assignments
with a seeder/command. Then `CheckMenuAccess` can defer to `auth()->user()->can("menu.$id")`, and
Policies become natural. Keep `level_x_menu` as the source of truth; Spatie is the cache/runtime
layer. If you skip Spatie, implement `MenuAccess` directly against `level_x_menu`.

### 3.6 Policies

One Policy per module gates the verbs (`view`, `create`, `update`, `delete`, plus domain verbs like
`validasi`, `cetak`). Map each to its menu permission. Controllers call `$this->authorize(...)` /
FormRequests `authorize()`; middleware is the coarse gate, Policy is the fine one.

### 3.7 Impersonation ("login as")

Legacy `Login::logas($id)`. Use `lab404/laravel-impersonate` or a small custom guard swap, gated to
admin levels only. Audit every impersonation to `genlogs.user_log`.

---

## 4. ID obfuscation (`enc_dec`)

Legacy URLs encrypt primary keys: `?id=<enc>` where `enc = enc_dec(1, $id)` and `$id =
enc_dec(2, $enc)`. It's **AES-128-CTR with a hardcoded key/IV** in `myapp_helper.php` —
obfuscation, not security.

**Target:**
- Internally use **route-model binding** + **signed URLs** for sensitive links
  (`/pasien/{pasien}`, `URL::signedRoute(...)`). No more crypto-in-URL.
- Keep a **compat shim** `enc_dec()` in `App\Support\Helpers` (same key/IV) **only** so existing
  bookmarks / external deep links / printed QR codes keep resolving. Route those through a
  `LegacyLinkController` that decrypts and 301-redirects to the new canonical route.
- Never rely on `enc_dec` for authorization — always re-check ownership/permission server-side.

```php
// App\Support\Helpers (compat shim — boundary use only)
function enc_dec(int $mode, string $val): string { /* AES-128-CTR, legacy key/IV */ }
```

---

## 5. Audit logging

Legacy writes to `genlogs.user_log` (33k rows) via `Mapp::insert_userlog`/`update_userlog` and
`log_billing_detail`. In Laravel:
- Login/logout/impersonation → listeners on `Login`/`Logout` events → queued Job → `genlogs.user_log`.
- Sensitive writes → model Observers dispatching a logging Job (never block the request).
- Keep the `genlogs` connection isolated so log failures can't break the transaction.

---

## 6. Phase-1 Definition of Done (auth/RBAC)

- [ ] `User` on `employees`; Fortify login works against real data.
- [ ] base64 → bcrypt lazy upgrade verified (login twice; second uses bcrypt path).
- [ ] `CheckMenuAccess` gates routes by menu id; denied → 403 view (= `warning/alert/2`).
- [ ] Sidebar/breadcrumb render per level via view composer.
- [ ] Manage split into Users / Levels / Menu / Setting controllers, all gated.
- [ ] `level_x_menu` is authoritative; (optional) Spatie sync command runs idempotently.
- [ ] `enc_dec` shim + `LegacyLinkController` redirect proven on one legacy URL.
- [ ] Impersonation gated to admin + audited.
- [ ] Feature tests: login success/fail, password upgrade, denied-menu 403, impersonation guard.
