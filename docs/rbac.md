# PRD + Sprint Plan: RBAC CMS — Laravel 12 + Sneat Bootstrap

---

## 🚀 Cara Menjalankan Project (untuk Developer Baru)

### Requirement
- [Laragon Full](https://laragon.org/download/) (sudah include PHP 8.3, MySQL 8, Composer)
- PHP 8.2+
- Composer

### Langkah 1 — Clone / Copy Project
Pastikan folder project ada di komputer Anda. Contoh path:
```
C:\Users\<nama>\Downloads\sneat\sneat-laravel
```

### Langkah 2 — Install Dependencies
Buka terminal di folder project, jalankan:
```bash
composer install
```

### Langkah 3 — Setup Environment
```bash
cp .env.example .env
php artisan key:generate
```

Edit file `.env`, sesuaikan konfigurasi database:
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=sneat_laravel
DB_USERNAME=root
DB_PASSWORD=
```

### Langkah 4 — Import Database
Ada 2 pilihan:

**Pilihan A — Pakai file SQL (Recommended, data sudah ada)**
1. Buka phpMyAdmin di Laragon → `http://localhost/phpmyadmin`
2. Buat database baru: `sneat_laravel`
3. Pilih database `sneat_laravel` → tab **Import**
4. Upload file `docs/sneat_laravel.sql` → klik **Go**

> ✅ Tidak perlu migrate atau seed — struktur tabel + data admin sudah ada.

**Pilihan B — Migrate dari awal (data kosong)**
```bash
php artisan migrate:fresh --seed
```

### Langkah 5 — Jalankan Server
```bash
php artisan serve
```

Buka browser: **http://localhost:8000**

### Langkah 6 — Login
| Field | Value |
|-------|-------|
| Email | `admin@sneat.test` |
| Password | `password` |

---

### Struktur Menu & Akses Default

Setelah login sebagai Administrator, menu yang tersedia:

| Menu | Path | Permission |
|------|------|-----------|
| Dashboard | `/` | — (semua user) |
| User List | `/users` | `userpage` |
| Roles | `/roles` | `rolespage` |
| Permissions | `/permissions` | `permissionspage` |
| Account | `/account` | — (semua user) |
| List Menu | `/account/list-menu` | `menupage` |

---

### Cara Menggunakan Migration

Migration adalah file PHP yang mendefinisikan struktur tabel database. Gunakan migration jika ingin setup database dari **awal tanpa file SQL**.

#### Lokasi File Migration
Semua file migration ada di folder:
```
database/migrations/
```

| File Migration | Isi |
|----------------|-----|
| `0001_01_01_000000_create_users_table.php` | Tabel `users` + `password_reset_tokens` |
| `2024_01_01_000000_create_menus_table.php` | Tabel `menus` (nama, icon, path, status) |
| `2026_06_10_121847_create_permission_tables.php` | 5 tabel Spatie: `roles`, `permissions`, `model_has_roles`, `model_has_permissions`, `role_has_permissions` |
| `2026_06_10_130000_add_profile_fields_to_users_table.php` | Tambah kolom profil ke `users`: first_name, last_name, phone_number, dll. |
| `2026_06_11_000001_add_permission_group_to_menus_table.php` | Tambah kolom `permission`, `group`, `order` ke tabel `menus` |

#### Perintah Migration

```bash
# Jalankan semua migration yang belum dijalankan
php artisan migrate

# Hapus semua tabel lalu migrate ulang dari awal (DATA HILANG)
php artisan migrate:fresh

# Migrate + jalankan seeder (buat data awal: admin user + core permissions + menus)
php artisan migrate:fresh --seed

# Lihat status migration (mana yang sudah/belum dijalankan)
php artisan migrate:status

# Rollback migration terakhir
php artisan migrate:rollback
```

#### Perintah Seeder

```bash
# Jalankan semua seeder
php artisan db:seed

# Jalankan seeder tertentu saja
php artisan db:seed --class=RolesAndPermissionsSeeder
php artisan db:seed --class=MenuSeeder
```

#### Lokasi File Seeder
```
database/seeders/
├── DatabaseSeeder.php              ← Master seeder (memanggil seeder lain)
├── RolesAndPermissionsSeeder.php   ← Buat role Administrator + admin user + core permissions
└── MenuSeeder.php                  ← Buat 6 menu default dengan permission
```

#### Data yang Di-seed Otomatis
Setelah `php artisan migrate:fresh --seed`:

| Data | Value |
|------|-------|
| Admin email | `admin@sneat.test` |
| Admin password | `password` |
| Role | `Administrator` |
| Core permissions | `userpage`, `rolespage`, `permissionspage`, `menupage` |
| Menu | Dashboard, User List, Roles, Permissions, Account, List Menu |

> ⚠️ **Catatan:** `migrate:fresh` akan **menghapus semua data** yang sudah ada. Gunakan hanya saat setup awal atau reset development.

---

### Cara Tambah Role & Permission Baru
1. Login sebagai Administrator
2. Buka **Permissions** → **Add Permission** → isi nama (contoh: `laporanpage`)
3. Buka **List Menu** → **Add Menu** → isi nama, path, pilih permission `laporanpage`
4. Buka **Roles** → **Add New Role** → centang permission yang diinginkan → Submit
5. Buka **Users** → Edit user → assign role baru

---

## Product Requirements Document (PRD)

### 1. Overview
**Nama Produk:** Sneat CMS — Role-Based Access Control System  
**Versi:** 1.0.0  
**Tech Stack:** Laravel 12, SQLite/MySQL, Spatie Laravel Permission, Sneat Bootstrap 5  
**Tujuan:** Membangun sistem CMS yang memungkinkan Super Admin mengelola users, roles, dan permissions secara dinamis melalui UI — tanpa perlu menyentuh kode.

---

### 2. Problem Statement
Saat ini semua data roles dan permissions di-hardcode sebagai PHP array statis di controller. Tidak ada proteksi route berbasis role, semua user yang login bisa mengakses semua halaman, dan tidak ada cara untuk menambah/mengubah role atau permission tanpa mengubah kode.

---

### 3. Goals & Non-Goals

**Goals:**
- Admin bisa membuat, mengedit, menghapus Role dari UI
- Admin bisa membuat, mengedit, menghapus Permission dari UI
- Admin bisa assign Role ke User dari UI
- Setiap Role bisa di-assign kombinasi Permission bebas
- Halaman/fitur tertentu hanya bisa diakses oleh Role yang sesuai
- Sidebar menu muncul/sembunyi otomatis sesuai role user yang login

**Non-Goals (v1.0):**
- Multi-guard (hanya guard `web`)
- Team-scoped permissions
- Audit log perubahan role/permission
- 2FA / OAuth login
- API endpoint (hanya web UI)

---

### 4. User Stories

| ID | Role | Story | Priority |
|----|------|-------|----------|
| US-01 | Administrator | Saya bisa membuat permission baru dari halaman `/permissions` | P0 |
| US-02 | Administrator | Saya bisa membuat role baru dan memilih permissions dari halaman `/roles` | P0 |
| US-03 | Administrator | Saya bisa assign role ke user saat tambah/edit user | P0 |
| US-04 | Administrator | Saya bisa melihat daftar user beserta role mereka | P0 |
| US-05 | Administrator | Saya bisa menghapus role (kecuali Administrator) | P0 |
| US-06 | Administrator | Saya bisa menghapus permission | P0 |
| US-07 | Semua User | Saya hanya melihat menu sidebar sesuai role saya | P0 |
| US-08 | Non-Admin | Jika akses halaman yang tidak diizinkan, saya dapat pesan 403 | P0 |
| US-09 | Administrator | Saya bisa update profile saya (nama, telepon, organisasi, dll.) | P1 |
| US-10 | Administrator | Saya bisa melihat statistik users di dashboard | P1 |

---

### 5. Keputusan Desain: Model Permission

**Menggunakan Opsi A — Permission nama bebas (user-defined)**

Permission adalah **nama kunci** yang admin buat sendiri dari UI untuk melindungi satu halaman atau fitur. Tidak ada permission yang hardcode di kode.

```
Contoh permission yang dibuat admin:
┌─────────────────┬─────────────────────────────────┐
│ Nama Permission │ Digunakan untuk protect          │
├─────────────────┼─────────────────────────────────┤
│ userpage        │ Route /users                    │
│ rolespage       │ Route /roles                    │
│ permissionspage │ Route /permissions              │
│ dashboardpage   │ Route /                         │
│ menupage        │ Route /account/list-menu        │
└─────────────────┴─────────────────────────────────┘
```

Admin bebas menentukan nama — bisa `userpage`, `kelola-user`, `manage_users`, dll.
Nama itulah yang dipakai di route middleware dan sidebar `@can`.

**Alur lengkap:**
1. Admin buat Permission `userpage` di `/permissions`
2. Admin buat Role `Manager` di `/roles` → centang `userpage`
3. Admin assign Role `Manager` ke User Budi di `/users`
4. Budi login → sidebar hanya tampil menu yang `@can('userpage')`
5. Budi akses `/roles` langsung → 403 (tidak punya `rolespage`)

---

### 6. Functional Requirements

#### 6.1 Authentication
- Login/logout dengan email & password (sudah ada)
- Redirect ke dashboard setelah login
- Hanya 1 akun Administrator di-seed sebagai titik masuk awal

#### 6.2 Permission Management (`/permissions`)
- Tampilkan daftar permission dalam tabel (Name, Assigned To, Created Date, Actions)
- Tambah permission baru via modal (nama bebas, contoh: "Kelola User", "Lihat Laporan")
- Edit nama permission
- Hapus permission (otomatis detach dari semua role)
- Badge "Assigned To" menampilkan role mana saja yang punya permission ini

#### 6.3 Role Management (`/roles`)
- Tampilkan role dalam card grid (nama role, jumlah user, avatar users)
- Tambah role baru via modal + centang permissions yang tersedia
- Edit role: ubah nama + update permissions (syncPermissions)
- Hapus role (kecuali "Administrator")
- Tabel users di bawah card menampilkan user beserta role-nya

#### 6.4 User Management (`/users`)
- Daftar users dengan kolom: User (avatar+nama+email), Role, Plan, Billing, Status, Actions
- Filter by role, status; search by nama/email
- Tambah user baru (nama, email, password, pilih role)
- Edit user (nama, email, ganti role)
- Hapus user (tidak bisa hapus akun sendiri)
- Stat cards: Total, Active, Pending, New Today

#### 6.5 Access Control
- Route protection via Spatie middleware:
  - `role:Administrator` → CRUD users/roles/permissions, menu management
  - `role:Administrator|Manager` → view users/roles/permissions (read)
  - `auth` only → Dashboard, Account Settings
- View-level: `@role` directive untuk show/hide tombol dan menu
- 403 page untuk akses tidak diizinkan

#### 6.6 Account Settings (`/account`)
- Update profile: first_name, last_name, email, phone, organization, address, dll.
- Semua field persist ke database

---

### 7. Non-Functional Requirements
- Semua halaman responsif (Bootstrap 5 grid)
- Flash message (success/error) setelah setiap operasi CRUD
- Konfirmasi dialog sebelum delete
- Cache Spatie permission di-reset setelah operasi role/permission

---

### 8. Database Schema (Final)

```
users                 — id, name, first_name, last_name, email, password, phone_number,
                        organization, address, state, zip_code, country, language,
                        timezone, currency, email_verified_at, timestamps
menus                 — id, name, icon, path, status, timestamps
roles                 — id, name, guard_name, timestamps                [Spatie]
permissions           — id, name, guard_name, timestamps                [Spatie]
model_has_roles       — role_id, model_type, model_id                   [Spatie pivot]
model_has_permissions — permission_id, model_type, model_id             [Spatie pivot]
role_has_permissions  — permission_id, role_id                          [Spatie pivot]
```

---

## Sprint Plan

### Sprint 1 — Foundation (Database + Package) ✅ DONE
**Goal:** Spatie terinstall, semua tabel siap, akun admin bisa login.

- [x] `composer require spatie/laravel-permission`
- [x] `php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider"`
- [x] Buat migration `add_profile_fields_to_users_table`
- [x] `php artisan migrate`
- [x] Buat `RolesAndPermissionsSeeder` (seed Administrator role + 1 admin user)
- [x] Update `DatabaseSeeder` → panggil `RolesAndPermissionsSeeder`
- [x] `php artisan db:seed`
- [x] Update `app/Models/User.php` → `HasRoles` trait + expand `$fillable` + accessor `role_name`
- [x] Register Spatie middleware aliases di `bootstrap/app.php`
- [x] **Verify:** `php artisan tinker` → `User::first()->hasRole('Administrator')` = true

---

### Sprint 2 — Route Protection & Controller Rewrite ✅ DONE
**Goal:** Semua route terlindungi role, controller pakai data dari DB.

- [x] Reorganisasi `routes/web.php` ke 3 middleware group (auth-only, admin+manager, admin-only)
- [x] Tambah route `POST /users/{user}/assign-role`
- [x] Rewrite `RoleController` → CRUD via `Spatie\Permission\Models\Role`
- [x] Rewrite `PermissionController` → CRUD via `Spatie\Permission\Models\Permission`
- [x] Update `UserController::index()` → eager load roles, Spatie scope `->role()`, pass `$roles` ke view
- [x] Update `UserController::store()` → `assignRole` setelah create
- [x] Update `UserController::update()` → `syncRoles`
- [x] Tambah `UserController::assignRole()`
- [x] Update `DashboardController::index()` → real stats dari DB
- [x] Update `AccountController::update()` → persist semua profile fields
- [x] **Verify:** Akses `/roles` sebagai non-admin → 403

---

### Sprint 3 — View Wiring (Users & Roles) ✅ DONE
**Goal:** Halaman `/users` dan `/roles` fully functional dengan data DB.

- [x] `users/list.blade.php` — role filter dropdown dari DB (bukan hardcode)
- [x] `users/list.blade.php` — kolom Role tampilkan `$user->role_name`
- [x] `users/list.blade.php` — Add offcanvas: tambah `<select name="role">`
- [x] `users/list.blade.php` — Edit offcanvas: tambah role select + `data-role` attribute
- [x] `users/list.blade.php` — Wrap tombol Delete/Edit dengan `@role('Administrator')`
- [x] `roles/index.blade.php` — Ubah semua `$role['name']` → `$role->name`
- [x] `roles/index.blade.php` — Card: pakai `$role->users->count()` dan `$role->users->take(3)`
- [x] `roles/index.blade.php` — Modal: tambah `<form method="POST">`, `name="permissions[]"` di checkbox
- [x] `roles/index.blade.php` — Edit role JS: pre-check permissions via `data-permissions` JSON
- [x] `roles/index.blade.php` — Tombol delete role: `<form>` nyata dengan `@method('DELETE')`
- [x] `roles/index.blade.php` — Tabel users: pakai `$user->role_name` bukan modulo array
- [x] **Verify:** Tambah role baru dari UI → muncul di cards, hapus → hilang

---

### Sprint 4 — View Wiring (Permissions & Layout) ✅ DONE
**Goal:** Halaman `/permissions` functional, sidebar dinamis berdasarkan role.

- [x] `permissions/index.blade.php` — Ubah `$perm['name']` → `$perm->name`
- [x] `permissions/index.blade.php` — Assigned To: dari `$perm->roles->pluck('name')`
- [x] `permissions/index.blade.php` — Created Date: dari `$perm->created_at`
- [x] `permissions/index.blade.php` — Modal Add: tambah `<form method="POST">` nyata
- [x] `permissions/index.blade.php` — Edit: swap form action ke update route + pre-fill nama
- [x] `permissions/index.blade.php` — Tombol delete: `<form>` dengan `@method('DELETE')`
- [x] `layouts/app.blade.php` — Wrap menu User dengan `@role('Administrator|Manager')`
- [x] `layouts/app.blade.php` — Wrap menu Roles & Permissions dengan `@role('Administrator|Manager')`
- [x] `layouts/app.blade.php` — Wrap submenu Permission dengan `@role('Administrator')`
- [x] `layouts/app.blade.php` — Navbar role label: `{{ auth()->user()->role_name }}`
- [x] `account/index.blade.php` — Value fields baca dari kolom DB baru
- [x] **Verify:** Login sebagai user tanpa role → sidebar hanya Dashboard + Account

---

### Sprint 5 — QA & Polish ✅ DONE (18/18 Test PASS)
**Goal:** Semua user story terpenuhi, tidak ada dead link atau broken UI.

- [x] Test US-01 s/d US-10 satu per satu (lihat tabel User Stories)
- [x] Test akses 403 untuk setiap role boundary
- [x] Test CRUD Permissions dari UI (tambah, edit, hapus)
- [x] Test CRUD Roles dari UI (tambah dengan permissions, edit, hapus)
- [x] Test assign role ke user dari halaman `/users`
- [x] Test profile update tersimpan ke DB
- [x] `php artisan permission:cache-reset` setelah semua operasi
- [x] Pastikan flash message (success/error) muncul di semua operasi
- [x] Pastikan konfirmasi dialog muncul sebelum delete
- [x] Tidak ada hardcoded role/permission tersisa di controller

---

## Definisi Done ✅ TERCAPAI — 2026-06-11

- [x] Semua checklist sprint ter-centang (5 sprint, 45 item)
- [x] Tidak ada PHP error di log
- [x] Login `admin@sneat.test` / `password` → akses penuh
- [x] User baru tanpa role → akses terbatas (sidebar hanya Dashboard + Account)
- [x] Role/Permission bisa ditambah/diedit/dihapus dari UI tanpa menyentuh kode
- [x] QA test 18/18 PASS (US-01 s/d US-10 + bonus)

---

## Catatan Implementasi

| Komponen | Keterangan |
|----------|-----------|
| Package | `spatie/laravel-permission` v8.0.0 |
| Database | MySQL Laragon (`sneat_laravel`) |
| Middleware | `role`, `permission`, `role_or_permission` terdaftar di `bootstrap/app.php` |
| Accessor | `$user->role_name` → nama role pertama atau "No Role" |
| View Composer | `MenuComposer` → inject `$sidebarMenus` ke `layouts.app` otomatis |
| Sidebar | Dynamic dari tabel `menus` — filter berdasarkan `hasPermissionTo()` |

---

## 🔑 Default Login Admin

| Field | Value |
|-------|-------|
| **URL** | http://localhost:8000 |
| **Email** | `admin@sneat.test` |
| **Password** | `password` |
| **Role** | Administrator |
| **Permissions** | `userpage`, `rolespage`, `permissionspage`, `menupage` |

> Jalankan server: `php artisan serve` dari folder project
> Reset data: `php artisan migrate:fresh --seed`

---

## Gap v1.0 → v1.1: Menu-Permission Linking

### Problem Statement
Permission saat ini hanya berupa nama string yang tidak terhubung ke menu atau halaman manapun. Sidebar masih hardcoded di `app.blade.php` dan route masih dilindungi oleh `role:xxx`, bukan `permission:xxx`. Akibatnya admin tidak bisa menentukan halaman mana yang boleh diakses oleh permission tertentu.

### Alur yang Diinginkan
```
1. Admin buat Permission → "userpage"
2. Admin buka List Menu → edit menu "User List" → pilih permission "userpage"
3. Admin buat Role "Manager" → centang permission "userpage"
4. User dengan role Manager login → sidebar hanya tampil menu yang permissionnya dimiliki
5. User coba akses /roles langsung → 403 (tidak punya "rolespage")
```

### Perubahan Database
```
menus (tambah 1 kolom):
┌──────────────────┬──────────┬──────────────────┐
│ name             │ path     │ permission        │
├──────────────────┼──────────┼──────────────────┤
│ Dashboard        │ /        │ dashboardpage     │
│ User List        │ /users   │ userpage          │
│ Roles            │ /roles   │ rolespage         │
│ Permissions      │ /perms   │ permissionspage   │
│ Account Settings │ /account │ (null = semua)    │
└──────────────────┴──────────┴──────────────────┘
```

---

### Sprint 6 — Menu-Permission Linking ✅ DONE
**Goal:** Setiap menu di DB punya permission, sidebar driven dari DB, route pakai permission middleware.

#### Perubahan 1 — Database
- [x] Buat migration `add_permission_group_to_menus_table` → tambah kolom `permission`, `group`, `order`
- [x] Update `MenuSeeder` → isi kolom `permission` + `group` untuk semua menu (Dashboard, User List, Roles, Permissions, Account, List Menu)
- [x] Update `RolesAndPermissionsSeeder` → seed core permissions (`userpage`, `rolespage`, `permissionspage`, `menupage`) + assign semua ke Administrator
- [x] Jalankan `php artisan migrate:fresh --seed`

#### Perubahan 2 — Sidebar Dynamic dari DB
- [x] Buat `App\Http\View\Composers\MenuComposer` → filter menu berdasarkan `hasPermissionTo()`
- [x] Register `MenuComposer` di `AppServiceProvider` → inject `$sidebarMenus` ke `layouts.app`
- [x] Update `layouts/app.blade.php` → hapus menu hardcoded, ganti loop dari DB dengan `groupBy('group')`
- [x] Fix bug: `->toBase()->groupBy()` + `filter(fn($v,$k) => $k !== '')` untuk handle null group key
- [x] Fix bug: ganti `$user->can()` → `$user->hasPermissionTo()` di Composer (Spatie v8 Gate conflict)
- [x] Menu dengan `permission = null` → tampil untuk semua user login (Dashboard, Account)
- [x] Update `Menu` model → tambah `permission`, `group`, `order` ke `$fillable`

#### Perubahan 3 — Route Protection via Permission
- [x] Update `routes/web.php` → ganti role-based ke permission-based:
  - `/users*` → `middleware('permission:userpage')`
  - `/roles*` → `middleware('permission:rolespage')`
  - `/permissions*` → `middleware('permission:permissionspage')`
  - `/account/list-menu*` → `middleware('permission:menupage')`

#### Perubahan 4 — UI List Menu (tambah kolom Permission)
- [x] Update `account/list-menu.blade.php` → tambah kolom **Group** + **Permission** di tabel
- [x] Update form Add/Edit menu → tambah field `group` (text) + `permission` (select dari DB)
- [x] Badge: permission ada → warna warning, null → "Semua user" secondary
- [x] Update `MenuController::store()` + `update()` → simpan `permission`, `group`, `order`
- [x] Update `MenuController::index()` → pass `$permissions` ke view untuk dropdown

#### Perubahan 5 — Permission Page: tampilkan linked menu
- [x] Update `PermissionController::index()` → query `menuMap` (permission → nama menu)
- [x] Update `permissions/index.blade.php` → tambah kolom **Linked Menu** dengan badge

#### Verify
- [x] Sidebar tidak ada hardcode — semua dari DB ✓
- [x] Route `/users` protected by `permission:userpage` ✓
- [x] `menuMap` di halaman permissions menampilkan menu yang linked ✓

---

### Sprint 7 — QA Menu-Permission ✅ DONE (29/30 PASS)
**Goal:** Seluruh alur menu-permission berjalan end-to-end tanpa hardcode.

- [x] Test: buat permission baru (`reportpage`) → link ke menu "Laporan" → assign ke role Manager → sidebar Budi tampil "Laporan", tidak tampil "Roles" ✓
- [x] Test: cabut permission `reportpage` dari role Manager → menu "Laporan" hilang dari sidebar ✓
- [x] Test: menu `permission = null` (Dashboard, Account) → tampil untuk user tanpa role sekalipun ✓
- [x] Test: route protection permission-based — `/users` butuh `userpage`, `/roles` butuh `rolespage`, dll. ✓
- [x] Test: `MenuController` CRUD — simpan + update + delete `permission` & `group` ✓
- [x] Tidak ada menu hardcoded di `<ul class="menu-inner">` — semua dari DB ✓
  > Note: `route('dashboard')` di logo brand atas sidebar adalah intentional (bukan menu item)
- [x] `php artisan permission:cache-reset` + `php artisan view:clear` dijalankan ✓
