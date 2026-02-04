# SIMKEG: Sistem Informasi Manajemen Kegiatan

[![Laravel Version](https://img.shields.io/badge/Laravel-12.x-red.svg)](https://laravel.com)
[![PHP Version](https://img.shields.io/badge/PHP-8.2-blue.svg)](https://php.net)
[![License](https://img.shields.io/badge/License-MIT-green.svg)](LICENSE)

SIMKEG adalah platform Enterprise Resource Planning (ERP) tingkat lanjut yang dikhususkan untuk **Manajemen Siklus Hidup Kegiatan** dalam organisasi modern.

---

## 📑 Daftar Isi

1.  [Visi & Misi Proyek](#visi--misi-proyek)
2.  [Spesifikasi Teknologi](#spesifikasi-teknologi)
3.  [Arsitektur Sistem](#arsitektur-sistem)
4.  [Skema Database](#skema-database)
5.  [Referensi API & Routing](#referensi-api--routing)
6.  [Dokumentasi Controller](#dokumentasi-controller)
7.  [Dokumentasi Model](#dokumentasi-model)
8.  [Dokumentasi View](#dokumentasi-view)
9.  [Matriks Peran & Hak Akses](#matriks-peran--hak-akses)
10. [Analisa Modul](#analisa-modul)
11. [Desain UI/UX](#desain-uiux)
12. [Keamanan](#keamanan)
13. [Instalasi](#instalasi)
14. [Troubleshooting](#troubleshooting)
15. [FAQ](#faq)
16. [Kontribusi](#kontribusi)
17. [Changelog](#changelog)

---

## 🌟 1. Visi & Misi Proyek

### 1.1 Latar Belakang

Dalam era digital saat ini, organisasi membutuhkan sistem yang dapat mengelola kegiatan secara efisien. SIMKEG hadir sebagai solusi komprehensif untuk mengatasi tantangan manajemen kegiatan yang kompleks.

### 1.2 Visi

Menjadi standar emas dalam manajemen kegiatan organisasi dengan biaya rendah dan performa tinggi.

### 1.3 Misi

1. Otomasi pelaporan kegiatan dari staf ke pimpinan
2. Sentralisasi data anggaran untuk mencegah kebocoran dana
3. Penyediaan bukti fisik kegiatan melalui modul dokumentasi terpadu
4. Memberikan transparansi penuh dalam proses approval
5. Menyediakan dashboard analitik untuk pengambilan keputusan

### 1.4 Target Pengguna

| Kategori              | Deskripsi                             |
| --------------------- | ------------------------------------- |
| Instansi Pemerintah   | Dinas, Badan, dan Kantor Pemerintahan |
| Lembaga Pendidikan    | Universitas, Sekolah, dan Yayasan     |
| Organisasi Non-Profit | NGO, Komunitas, dan Perkumpulan       |
| Perusahaan Swasta     | Startup hingga Enterprise             |

---

## 🛠️ 2. Spesifikasi Teknologi

### 2.1 Backend Framework

**Laravel 12** dipilih sebagai framework utama karena:

1. **Eloquent ORM**: Mempermudah manipulasi database
2. **Blade Templating**: Engine template yang powerful
3. **Artisan CLI**: Tool command line yang lengkap
4. **Middleware System**: Keamanan berlapis
5. **Migration System**: Versioning database yang terstruktur

### 2.2 Frontend Stack

| Teknologi    | Versi | Fungsi                      |
| ------------ | ----- | --------------------------- |
| Tailwind CSS | 3.x   | Utility-first CSS Framework |
| Font Awesome | 6.x   | Icon Library                |
| SweetAlert2  | 11.x  | Alert Dialog Premium        |
| Google Fonts | Inter | Typography                  |

### 2.3 Database

**MySQL 8.0+** digunakan dengan fitur:

1. InnoDB Engine untuk transaction support
2. Foreign Key Constraints untuk integritas data
3. Index Optimization untuk performa query

### 2.4 Development Tools

| Tool     | Fungsi                 |
| -------- | ---------------------- |
| Composer | PHP Dependency Manager |
| NPM      | Node Package Manager   |
| Vite     | Asset Bundler          |
| Git      | Version Control        |

---

## 🏗️ 3. Arsitektur Sistem

### 3.1 Pola Desain MVC

SIMKEG mengimplementasikan pola Model-View-Controller dengan struktur:

```
app/
├── Http/
│   ├── Controllers/
│   │   ├── Admin/
│   │   │   ├── DashboardController.php
│   │   │   ├── KegiatanController.php
│   │   │   ├── AnggaranController.php
│   │   │   ├── DokumentasiController.php
│   │   │   ├── LaporanController.php
│   │   │   ├── UserController.php
│   │   │   └── ProfileController.php
│   │   ├── Staff/
│   │   │   ├── DashboardController.php
│   │   │   ├── KegiatanController.php
│   │   │   ├── AnggaranController.php
│   │   │   ├── DokumentasiController.php
│   │   │   ├── LaporanController.php
│   │   │   └── ProfileController.php
│   │   └── Pimpinan/
│   │       ├── DashboardController.php
│   │       ├── KegiatanController.php
│   │       ├── AnggaranController.php
│   │       ├── LaporanController.php
│   │       └── ProfileController.php
│   └── Middleware/
│       └── RoleMiddleware.php
├── Models/
│   ├── User.php
│   ├── Kegiatan.php
│   ├── Anggaran.php
│   ├── Dokumentasi.php
│   └── Laporan.php
└── Providers/
    └── AppServiceProvider.php
```

### 3.2 Struktur Views

```
resources/views/
├── layouts/
│   └── app.blade.php
├── partials/
│   ├── header.blade.php
│   ├── sidebar.blade.php
│   └── nav-links.blade.php
├── auth/
│   └── login.blade.php
└── page/
    ├── admin/
    │   ├── dashboard.blade.php
    │   ├── data kegiatan/
    │   ├── anggaran/
    │   ├── dokumentasi/
    │   ├── laporan/
    │   ├── pengguna/
    │   └── profile/
    ├── staff/
    │   ├── dashboard.blade.php
    │   ├── kegiatan/
    │   ├── anggaran/
    │   ├── dokumentasi/
    │   ├── laporan/
    │   └── profile/
    └── pimpinan/
        ├── dashboard.blade.php
        ├── kegiatan/
        ├── anggaran/
        ├── laporan/
        └── profile/
```

### 3.3 Alur Request-Response

```
Browser Request
      │
      ▼
   Route (web.php)
      │
      ▼
   Middleware (auth, role)
      │
      ▼
   Controller
      │
      ▼
   Model (Eloquent)
      │
      ▼
   Database
      │
      ▼
   View (Blade)
      │
      ▼
Browser Response
```

---

## 🗄️ 4. Skema Database

### 4.1 Tabel Users

```sql
CREATE TABLE users (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    email VARCHAR(255) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('admin', 'staff', 'pimpinan') DEFAULT 'staff',
    phone VARCHAR(20) NULL,
    bio TEXT NULL,
    is_active BOOLEAN DEFAULT TRUE,
    email_verified_at TIMESTAMP NULL,
    remember_token VARCHAR(100) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL
);
```

**Penjelasan Kolom:**

| Kolom     | Tipe         | Deskripsi                       |
| --------- | ------------ | ------------------------------- |
| id        | BIGINT       | Primary Key auto increment      |
| name      | VARCHAR(255) | Nama lengkap pengguna           |
| email     | VARCHAR(255) | Email unik untuk login          |
| password  | VARCHAR(255) | Password ter-hash dengan Bcrypt |
| role      | ENUM         | Peran pengguna dalam sistem     |
| phone     | VARCHAR(20)  | Nomor telepon opsional          |
| bio       | TEXT         | Biografi singkat opsional       |
| is_active | BOOLEAN      | Status aktif akun               |

### 4.2 Tabel Kegiatan

```sql
CREATE TABLE kegiatan (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    user_id BIGINT UNSIGNED NOT NULL,
    judul VARCHAR(255) NOT NULL,
    deskripsi TEXT NOT NULL,
    tanggal DATE NOT NULL,
    waktu_mulai TIME NULL,
    lokasi VARCHAR(255) NOT NULL,
    prioritas ENUM('rendah', 'sedang', 'tinggi') DEFAULT 'sedang',
    status VARCHAR(50) DEFAULT 'pending',
    image VARCHAR(255) NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE
);
```

**Penjelasan Kolom:**

| Kolom       | Tipe         | Deskripsi            |
| ----------- | ------------ | -------------------- |
| id          | BIGINT       | Primary Key          |
| user_id     | BIGINT       | Foreign Key ke users |
| judul       | VARCHAR(255) | Judul kegiatan       |
| deskripsi   | TEXT         | Deskripsi lengkap    |
| tanggal     | DATE         | Tanggal pelaksanaan  |
| waktu_mulai | TIME         | Waktu mulai kegiatan |
| lokasi      | VARCHAR(255) | Lokasi pelaksanaan   |
| prioritas   | ENUM         | Level prioritas      |
| status      | VARCHAR(50)  | Status kegiatan      |
| image       | VARCHAR(255) | Path gambar kegiatan |

### 4.3 Tabel Anggaran

```sql
CREATE TABLE anggaran (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kegiatan_id BIGINT UNSIGNED NOT NULL,
    item VARCHAR(255) NOT NULL,
    jumlah DECIMAL(15,2) NOT NULL,
    keterangan TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (kegiatan_id) REFERENCES kegiatan(id) ON DELETE CASCADE
);
```

### 4.4 Tabel Dokumentasi

```sql
CREATE TABLE dokumentasi (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kegiatan_id BIGINT UNSIGNED NOT NULL,
    file VARCHAR(255) NOT NULL,
    keterangan TEXT NULL,
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (kegiatan_id) REFERENCES kegiatan(id) ON DELETE CASCADE
);
```

### 4.5 Tabel Laporan

```sql
CREATE TABLE laporan (
    id BIGINT UNSIGNED AUTO_INCREMENT PRIMARY KEY,
    kegiatan_id BIGINT UNSIGNED NOT NULL,
    ringkasan TEXT NOT NULL,
    hasil TEXT NULL,
    kendala TEXT NULL,
    rekomendasi TEXT NULL,
    status_approval VARCHAR(50) DEFAULT 'pending',
    created_at TIMESTAMP NULL,
    updated_at TIMESTAMP NULL,
    FOREIGN KEY (kegiatan_id) REFERENCES kegiatan(id) ON DELETE CASCADE
);
```

### 4.6 Entity Relationship Diagram

```
┌─────────────┐       ┌─────────────┐
│    USERS    │───────│  KEGIATAN   │
└─────────────┘   1:N └─────────────┘
                            │
          ┌─────────────────┼─────────────────┐
          │                 │                 │
          ▼                 ▼                 ▼
    ┌───────────┐    ┌─────────────┐    ┌─────────┐
    │ ANGGARAN  │    │ DOKUMENTASI │    │ LAPORAN │
    └───────────┘    └─────────────┘    └─────────┘
         1:N              1:N              1:N
```

---

## 🔗 5. Referensi API & Routing

### 5.1 Authentication Routes

| Method   | URI     | Controller               | Nama Route |
| -------- | ------- | ------------------------ | ---------- |
| GET      | /login  | AuthController@showLogin | login      |
| POST     | /login  | AuthController@login     | -          |
| GET/POST | /logout | AuthController@logout    | logout     |

### 5.2 Admin Routes

| Method | URI                         | Controller                             | Nama Route                    |
| ------ | --------------------------- | -------------------------------------- | ----------------------------- |
| GET    | /admin/dashboard            | Admin\DashboardController@index        | admin.dashboard               |
| GET    | /admin/kegiatan             | Admin\KegiatanController@index         | admin.kegiatan.index          |
| GET    | /admin/kegiatan/create      | Admin\KegiatanController@create        | admin.kegiatan.create         |
| POST   | /admin/kegiatan             | Admin\KegiatanController@store         | admin.kegiatan.store          |
| GET    | /admin/kegiatan/{id}        | Admin\KegiatanController@show          | admin.kegiatan.show           |
| GET    | /admin/kegiatan/{id}/edit   | Admin\KegiatanController@edit          | admin.kegiatan.edit           |
| PUT    | /admin/kegiatan/{id}        | Admin\KegiatanController@update        | admin.kegiatan.update         |
| DELETE | /admin/kegiatan/{id}        | Admin\KegiatanController@destroy       | admin.kegiatan.destroy        |
| GET    | /admin/kegiatan/{id}/export | Admin\KegiatanController@export        | admin.kegiatan.export         |
| GET    | /admin/anggaran             | Admin\AnggaranController@index         | admin.anggaran.index          |
| GET    | /admin/anggaran/create      | Admin\AnggaranController@create        | admin.anggaran.create         |
| POST   | /admin/anggaran             | Admin\AnggaranController@store         | admin.anggaran.store          |
| GET    | /admin/anggaran/{id}        | Admin\AnggaranController@show          | admin.anggaran.show           |
| GET    | /admin/anggaran/{id}/edit   | Admin\AnggaranController@edit          | admin.anggaran.edit           |
| PUT    | /admin/anggaran/{id}        | Admin\AnggaranController@update        | admin.anggaran.update         |
| DELETE | /admin/anggaran/{id}        | Admin\AnggaranController@destroy       | admin.anggaran.destroy        |
| GET    | /admin/dokumentasi          | Admin\DokumentasiController@index      | admin.dokumentasi.index       |
| POST   | /admin/dokumentasi          | Admin\DokumentasiController@store      | admin.dokumentasi.store       |
| DELETE | /admin/dokumentasi/{id}     | Admin\DokumentasiController@destroy    | admin.dokumentasi.destroy     |
| GET    | /admin/laporan              | Admin\LaporanController@index          | admin.laporan.index           |
| POST   | /admin/laporan              | Admin\LaporanController@store          | admin.laporan.store           |
| GET    | /admin/laporan/{id}         | Admin\LaporanController@show           | admin.laporan.show            |
| GET    | /admin/pengguna             | Admin\UserController@index             | admin.pengguna.index          |
| GET    | /admin/pengguna/create      | Admin\UserController@create            | admin.pengguna.create         |
| POST   | /admin/pengguna             | Admin\UserController@store             | admin.pengguna.store          |
| GET    | /admin/pengguna/{id}/edit   | Admin\UserController@edit              | admin.pengguna.edit           |
| PUT    | /admin/pengguna/{id}        | Admin\UserController@update            | admin.pengguna.update         |
| DELETE | /admin/pengguna/{id}        | Admin\UserController@destroy           | admin.pengguna.destroy        |
| GET    | /admin/profile              | Admin\ProfileController@index          | admin.profile.index           |
| PUT    | /admin/profile              | Admin\ProfileController@update         | admin.profile.update          |
| PUT    | /admin/profile/password     | Admin\ProfileController@updatePassword | admin.profile.update.password |

### 5.3 Staff Routes

| Method | URI                        | Controller                             | Nama Route                    |
| ------ | -------------------------- | -------------------------------------- | ----------------------------- |
| GET    | /staff/dashboard           | Staff\DashboardController@index        | staff.dashboard               |
| GET    | /staff/kegiatan            | Staff\KegiatanController@index         | staff.kegiatan.index          |
| GET    | /staff/kegiatan/create     | Staff\KegiatanController@create        | staff.kegiatan.create         |
| POST   | /staff/kegiatan            | Staff\KegiatanController@store         | staff.kegiatan.store          |
| GET    | /staff/kegiatan/{id}       | Staff\KegiatanController@show          | staff.kegiatan.show           |
| GET    | /staff/kegiatan/{id}/edit  | Staff\KegiatanController@edit          | staff.kegiatan.edit           |
| PUT    | /staff/kegiatan/{id}       | Staff\KegiatanController@update        | staff.kegiatan.update         |
| DELETE | /staff/kegiatan/{id}       | Staff\KegiatanController@destroy       | staff.kegiatan.destroy        |
| GET    | /staff/kegiatan/export-pdf | Staff\KegiatanController@exportPdf     | staff.kegiatan.export-pdf     |
| GET    | /staff/anggaran            | Staff\AnggaranController@index         | staff.anggaran.index          |
| POST   | /staff/anggaran            | Staff\AnggaranController@store         | staff.anggaran.store          |
| GET    | /staff/dokumentasi         | Staff\DokumentasiController@index      | staff.dokumentasi.index       |
| POST   | /staff/dokumentasi         | Staff\DokumentasiController@store      | staff.dokumentasi.store       |
| GET    | /staff/laporan             | Staff\LaporanController@index          | staff.laporan.index           |
| POST   | /staff/laporan             | Staff\LaporanController@store          | staff.laporan.store           |
| GET    | /staff/profile             | Staff\ProfileController@index          | staff.profile.index           |
| PUT    | /staff/profile             | Staff\ProfileController@update         | staff.profile.update          |
| PUT    | /staff/profile/password    | Staff\ProfileController@updatePassword | staff.profile.update.password |

### 5.4 Pimpinan Routes

| Method | URI                            | Controller                            | Nama Route                   |
| ------ | ------------------------------ | ------------------------------------- | ---------------------------- |
| GET    | /pimpinan/dashboard            | Pimpinan\DashboardController@index    | pimpinan.dashboard           |
| GET    | /pimpinan/kegiatan             | Pimpinan\KegiatanController@index     | pimpinan.kegiatan.index      |
| GET    | /pimpinan/kegiatan/{id}        | Pimpinan\KegiatanController@show      | pimpinan.kegiatan.show       |
| GET    | /pimpinan/kegiatan/export-pdf  | Pimpinan\KegiatanController@exportPdf | pimpinan.kegiatan.export-pdf |
| GET    | /pimpinan/anggaran             | Pimpinan\AnggaranController@index     | pimpinan.anggaran.index      |
| GET    | /pimpinan/laporan              | Pimpinan\LaporanController@index      | pimpinan.laporan.index       |
| GET    | /pimpinan/laporan/{id}         | Pimpinan\LaporanController@show       | pimpinan.laporan.show        |
| PATCH  | /pimpinan/laporan/{id}/approve | Pimpinan\LaporanController@approve    | pimpinan.laporan.approve     |
| GET    | /pimpinan/profile              | Pimpinan\ProfileController@index      | pimpinan.profile.index       |
| PUT    | /pimpinan/profile              | Pimpinan\ProfileController@update     | pimpinan.profile.update      |

---

## 📦 6. Dokumentasi Controller

### 6.1 AuthController

**Lokasi:** `app/Http/Controllers/AuthController.php`

#### Method: showLogin()

```php
public function showLogin()
{
    return view('auth.login');
}
```

**Deskripsi:** Menampilkan halaman login.

**Return:** View `auth.login`

#### Method: login(Request $request)

```php
public function login(Request $request)
{
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();

        $user = Auth::user();
        return match($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'staff' => redirect()->route('staff.dashboard'),
            'pimpinan' => redirect()->route('pimpinan.dashboard'),
        };
    }

    return back()->withErrors([
        'email' => 'Kredensial tidak valid.',
    ]);
}
```

**Deskripsi:** Memproses autentikasi pengguna dan redirect berdasarkan role.

**Parameters:**

- `$request` - HTTP Request dengan email dan password

**Return:** Redirect ke dashboard sesuai role

#### Method: logout(Request $request)

```php
public function logout(Request $request)
{
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
}
```

**Deskripsi:** Logout pengguna dan menghapus session.

### 6.2 Admin\KegiatanController

**Lokasi:** `app/Http/Controllers/Admin/KegiatanController.php`

#### Method: index()

**Deskripsi:** Menampilkan daftar semua kegiatan dengan statistik.

**Query:**

```php
$kegiatans = Kegiatan::with('user')->latest()->paginate(10);
$totalKegiatan = Kegiatan::count();
$pendingKegiatan = Kegiatan::where('status', 'pending')->count();
$disetujuiKegiatan = Kegiatan::where('status', 'disetujui')->count();
$ditolakKegiatan = Kegiatan::where('status', 'ditolak')->count();
```

**Return:** View dengan data kegiatan dan statistik

#### Method: create()

**Deskripsi:** Menampilkan form pembuatan kegiatan baru.

**Data yang dikirim:**

- `$users` - Daftar semua user untuk dropdown penanggung jawab

#### Method: store(Request $request)

**Deskripsi:** Menyimpan kegiatan baru ke database.

**Validasi:**

```php
$validated = $request->validate([
    'judul' => 'required|string|max:255',
    'deskripsi' => 'required|string',
    'tanggal' => 'required|date',
    'waktu_mulai' => 'nullable',
    'lokasi' => 'required|string',
    'prioritas' => 'required|in:rendah,sedang,tinggi',
    'status' => 'required|string',
    'user_id' => 'required|exists:users,id',
    'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
]);
```

#### Method: show($id)

**Deskripsi:** Menampilkan detail kegiatan dengan relasi.

**Eager Loading:**

```php
$kegiatan = Kegiatan::with(['user', 'anggaran', 'dokumentasi', 'laporan'])
    ->findOrFail($id);
```

#### Method: edit($id)

**Deskripsi:** Menampilkan form edit kegiatan.

#### Method: update(Request $request, $id)

**Deskripsi:** Memperbarui data kegiatan.

#### Method: destroy($id)

**Deskripsi:** Menghapus kegiatan dari database.

### 6.3 Staff\KegiatanController

**Lokasi:** `app/Http/Controllers/Staff/KegiatanController.php`

#### Method: index(Request $request)

**Deskripsi:** Menampilkan kegiatan milik staff yang login dengan filter.

**Filter yang tersedia:**

- Status (pending, disetujui, ditolak)
- Prioritas (rendah, sedang, tinggi)
- Range tanggal (start_date, end_date)

```php
$query = Kegiatan::with('user')
    ->where('user_id', Auth::id());

if ($request->filled('status')) {
    $query->where('status', $request->status);
}

if ($request->filled('prioritas')) {
    $query->where('prioritas', $request->prioritas);
}

if ($request->filled('start_date')) {
    $query->whereDate('tanggal', '>=', $request->start_date);
}

if ($request->filled('end_date')) {
    $query->whereDate('tanggal', '<=', $request->end_date);
}
```

#### Method: exportPdf(Request $request)

**Deskripsi:** Mengekspor kegiatan ke format PDF.

**Library:** Barryvdh\DomPDF

---

## 📊 7. Dokumentasi Model

### 7.1 User Model

**Lokasi:** `app/Models/User.php`

```php
class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'phone',
        'bio',
        'is_active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'is_active' => 'boolean',
        ];
    }

    // Relasi: User memiliki banyak Kegiatan
    public function kegiatan()
    {
        return $this->hasMany(Kegiatan::class);
    }
}
```

### 7.2 Kegiatan Model

**Lokasi:** `app/Models/Kegiatan.php`

```php
class Kegiatan extends Model
{
    use HasFactory;

    protected $table = 'kegiatan';

    protected $fillable = [
        'judul',
        'deskripsi',
        'tanggal',
        'waktu_mulai',
        'lokasi',
        'prioritas',
        'user_id',
        'status',
        'image',
    ];

    protected $casts = [
        'tanggal' => 'date',
    ];

    // Relasi: Kegiatan dimiliki oleh User
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Relasi: Kegiatan memiliki banyak Dokumentasi
    public function dokumentasi()
    {
        return $this->hasMany(Dokumentasi::class);
    }

    // Relasi: Kegiatan memiliki banyak Anggaran
    public function anggaran()
    {
        return $this->hasMany(Anggaran::class);
    }

    // Relasi: Kegiatan memiliki banyak Laporan
    public function laporan()
    {
        return $this->hasMany(Laporan::class);
    }
}
```

### 7.3 Anggaran Model

**Lokasi:** `app/Models/Anggaran.php`

```php
class Anggaran extends Model
{
    use HasFactory;

    protected $table = 'anggaran';

    protected $fillable = [
        'kegiatan_id',
        'item',
        'jumlah',
        'keterangan',
    ];

    protected $casts = [
        'jumlah' => 'decimal:2',
    ];

    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class);
    }
}
```

### 7.4 Dokumentasi Model

**Lokasi:** `app/Models/Dokumentasi.php`

```php
class Dokumentasi extends Model
{
    use HasFactory;

    protected $table = 'dokumentasi';

    protected $fillable = [
        'kegiatan_id',
        'file',
        'keterangan',
    ];

    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class);
    }
}
```

### 7.5 Laporan Model

**Lokasi:** `app/Models/Laporan.php`

```php
class Laporan extends Model
{
    use HasFactory;

    protected $table = 'laporan';

    protected $fillable = [
        'kegiatan_id',
        'ringkasan',
        'hasil',
        'kendala',
        'rekomendasi',
        'status_approval',
    ];

    public function kegiatan()
    {
        return $this->belongsTo(Kegiatan::class);
    }
}
```

---

## 🖼️ 8. Dokumentasi View

### 8.1 Layout Utama

**File:** `resources/views/layouts/app.blade.php`

Layout ini adalah template induk yang digunakan oleh semua halaman. Komponen utama:

1. **Head Section**
    - Meta tags untuk SEO dan responsif
    - Tailwind CSS via CDN
    - Font Awesome icons
    - SweetAlert2 library
    - Custom Tailwind config

2. **Body Structure**
    - Mobile menu toggle button
    - Mobile sidebar (slide-over)
    - Desktop sidebar (fixed)
    - Header bar
    - Main content area

3. **JavaScript Section**
    - Mobile menu functionality
    - SweetAlert flash message handler

### 8.2 Partial: Sidebar

**File:** `resources/views/partials/sidebar.blade.php`

Sidebar menampilkan:

- Logo aplikasi
- Nama aplikasi (SIMKEG)
- Navigation links (dari nav-links.blade.php)

### 8.3 Partial: Header

**File:** `resources/views/partials/header.blade.php`

Header menampilkan:

- Greeting dengan nama user
- Dark mode toggle (jika diimplementasikan)
- User avatar / initials
- Dropdown menu (Profile, Logout)

### 8.4 Partial: Nav Links

**File:** `resources/views/partials/nav-links.blade.php`

Navigation links dinamis berdasarkan role:

**Admin Navigation:**

- Dashboard
- Data Kegiatan
- Anggaran
- Dokumentasi
- Laporan
- Kelola Pengguna
- Profil

**Staff Navigation:**

- Dashboard
- Kegiatan Saya
- Anggaran
- Dokumentasi
- Laporan
- Profil

**Pimpinan Navigation:**

- Dashboard
- Kegiatan
- Anggaran
- Laporan
- Profil

---

## 🔐 9. Matriks Peran & Hak Akses

### 9.1 Role Middleware

**File:** `app/Http/Middleware/RoleMiddleware.php`

```php
class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!$request->user() || !in_array($request->user()->role, $roles)) {
            abort(403, 'Unauthorized action.');
        }

        return $next($request);
    }
}
```

### 9.2 Matriks Akses Lengkap

| Modul           | Aksi            | Admin | Staff | Pimpinan |
| --------------- | --------------- | :---: | :---: | :------: |
| **Dashboard**   | View            |  ✅   |  ✅   |    ✅    |
| **Kegiatan**    | List All        |  ✅   |  ❌   |    ✅    |
| **Kegiatan**    | List Own        |  ✅   |  ✅   |    ❌    |
| **Kegiatan**    | Create          |  ✅   |  ✅   |    ❌    |
| **Kegiatan**    | Edit            |  ✅   |  ✅   |    ❌    |
| **Kegiatan**    | Delete          |  ✅   |  ✅   |    ❌    |
| **Kegiatan**    | Export PDF      |  ✅   |  ✅   |    ✅    |
| **Anggaran**    | View            |  ✅   |  ✅   |    ✅    |
| **Anggaran**    | Create          |  ✅   |  ✅   |    ❌    |
| **Anggaran**    | Edit            |  ✅   |  ✅   |    ❌    |
| **Anggaran**    | Delete          |  ✅   |  ✅   |    ❌    |
| **Dokumentasi** | View            |  ✅   |  ✅   |    ❌    |
| **Dokumentasi** | Upload          |  ✅   |  ✅   |    ❌    |
| **Dokumentasi** | Delete          |  ✅   |  ✅   |    ❌    |
| **Laporan**     | View            |  ✅   |  ✅   |    ✅    |
| **Laporan**     | Create          |  ✅   |  ✅   |    ❌    |
| **Laporan**     | Approve         |  ❌   |  ❌   |    ✅    |
| **Pengguna**    | List            |  ✅   |  ❌   |    ❌    |
| **Pengguna**    | Create          |  ✅   |  ❌   |    ❌    |
| **Pengguna**    | Edit            |  ✅   |  ❌   |    ❌    |
| **Pengguna**    | Delete          |  ✅   |  ❌   |    ❌    |
| **Profile**     | View Own        |  ✅   |  ✅   |    ✅    |
| **Profile**     | Edit Own        |  ✅   |  ✅   |    ✅    |
| **Profile**     | Change Password |  ✅   |  ✅   |    ✅    |

---

## 🚀 10. Analisa Modul

### 10.1 Modul Dashboard

Dashboard menyediakan overview statistik sistem:

**Admin Dashboard:**

- Total kegiatan di seluruh sistem
- Jumlah pengguna aktif
- Statistik anggaran
- Kegiatan terbaru

**Staff Dashboard:**

- Kegiatan pribadi
- Status kegiatan (pending/approved)
- Quick actions (tambah kegiatan baru)

**Pimpinan Dashboard:**

- Overview seluruh kegiatan
- Laporan menunggu approval
- Statistik persetujuan

### 10.2 Modul Manajemen Kegiatan

Fitur lengkap:

1. **CRUD Operations**
    - Create: Form input kegiatan baru
    - Read: List dan detail view
    - Update: Form edit kegiatan
    - Delete: Soft/hard delete

2. **Filtering & Sorting**
    - Filter by status
    - Filter by prioritas
    - Filter by date range
    - Sort by latest/oldest

3. **File Upload**
    - Image untuk kegiatan
    - Dokumentasi pendukung

4. **Export**
    - Export ke PDF
    - Print-friendly layout

### 10.3 Modul Anggaran

Manajemen keuangan per kegiatan:

1. **Item Anggaran**
    - Nama item
    - Jumlah (currency)
    - Keterangan

2. **Kalkulasi**
    - Total anggaran per kegiatan
    - Rekapitulasi keseluruhan

### 10.4 Modul Dokumentasi

Penyimpanan bukti kegiatan:

1. **File Types**
    - Image (JPG, PNG, GIF, WebP)
    - Document (PDF, DOC)

2. **Gallery View**
    - Grid layout
    - Lightbox preview

### 10.5 Modul Laporan

Workflow pelaporan:

1. **Staff** membuat laporan
2. **Pimpinan** review laporan
3. **Pimpinan** approve/reject
4. Notifikasi status

---

## 🎨 11. Desain UI/UX

### 11.1 Design System

**Color Palette:**

```css
:root {
    --maroon-soft: #7b3f61;
    --beige-bg: #f9f7f2;
    --beige-accent: #f5f0e1;
    --abu-muda: #c2c2c2;
    --sage: #789473;
    --background-light: #f9f7f2;
    --background-dark: #1a1617;
}
```

### 11.2 Typography

**Font Family:** Inter (Google Fonts)

| Usage     | Weight | Size     |
| --------- | ------ | -------- |
| Heading 1 | 800    | 2.25rem  |
| Heading 2 | 700    | 1.875rem |
| Heading 3 | 700    | 1.5rem   |
| Body      | 400    | 0.875rem |
| Label     | 900    | 0.625rem |
| Button    | 800    | 0.75rem  |

### 11.3 Component Library

**Button Variants:**

```html
<!-- Primary Button -->
<button class="bg-maroon-soft text-white font-black px-6 py-3 rounded-xl">
    Primary
</button>

<!-- Secondary Button -->
<button class="bg-slate-100 text-slate-600 font-bold px-6 py-3 rounded-xl">
    Secondary
</button>

<!-- Danger Button -->
<button class="bg-rose-500 text-white font-bold px-6 py-3 rounded-xl">
    Delete
</button>
```

**Card Component:**

```html
<div class="bg-white rounded-xl shadow-card overflow-hidden">
    <div class="p-6 border-b border-gray-100 bg-slate-50/50">
        <h2 class="text-xl font-bold">Card Title</h2>
    </div>
    <div class="p-6">
        <!-- Content -->
    </div>
</div>
```

**Form Input:**

```html
<input
    type="text"
    class="w-full rounded-lg border-slate-200 
           focus:ring-maroon-soft focus:border-maroon-soft 
           transition-all text-sm font-medium"
/>
```

### 11.4 Responsive Breakpoints

| Breakpoint | Min Width | Usage         |
| ---------- | --------- | ------------- |
| sm         | 640px     | Small tablets |
| md         | 768px     | Tablets       |
| lg         | 1024px    | Laptops       |
| xl         | 1280px    | Desktops      |
| 2xl        | 1536px    | Large screens |

---

## 🛡️ 12. Keamanan

### 12.1 Authentication

Laravel default authentication dengan:

- Session-based auth
- Remember me token
- Password hashing (Bcrypt)

### 12.2 Authorization

- Role-based middleware
- Route grouping by role
- Controller-level checks

### 12.3 CSRF Protection

Semua form menggunakan `@csrf` directive:

```html
<form method="POST" action="/example">
    @csrf
    <!-- form fields -->
</form>
```

### 12.4 XSS Prevention

Blade otomatis escape output:

```php
{{ $userInput }}  // Escaped
{!! $trustedHtml !!}  // Raw (use with caution)
```

### 12.5 SQL Injection Prevention

Eloquent ORM menggunakan parameterized queries:

```php
// Safe - parameterized
User::where('email', $email)->first();

// Avoid - raw queries without binding
DB::select("SELECT * FROM users WHERE email = '$email'");
```

---

## 💾 13. Instalasi

### 13.1 System Requirements

| Requirement | Minimum Version |
| ----------- | --------------- |
| PHP         | 8.2+            |
| MySQL       | 8.0+            |
| Node.js     | 18+             |
| Composer    | 2.x             |
| NPM         | 9+              |

### 13.2 Step-by-Step Installation

**Step 1: Clone Repository**

```bash
git clone https://github.com/username/simkeg.git
cd simkeg
```

**Step 2: Install PHP Dependencies**

```bash
composer install
```

**Step 3: Install Node Dependencies**

```bash
npm install
```

**Step 4: Environment Setup**

```bash
cp .env.example .env
php artisan key:generate
```

**Step 5: Configure Database**

Edit `.env` file:

```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=simkeg
DB_USERNAME=root
DB_PASSWORD=
```

**Step 6: Run Migrations**

```bash
php artisan migrate
```

**Step 7: Seed Database**

```bash
php artisan db:seed
```

**Step 8: Build Assets**

```bash
npm run build
```

**Step 9: Start Server**

```bash
php artisan serve
```

### 13.3 Default Accounts

| Role     | Email                | Password |
| -------- | -------------------- | -------- |
| Admin    | admin@simkeg.test    | password |
| Pimpinan | pimpinan@simkeg.test | password |
| Staff    | (generated)          | password |

---

## 🔧 14. Troubleshooting

### 14.1 Common Issues

**Issue: 500 Internal Server Error**

Solution:

```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

**Issue: CSRF Token Mismatch**

Solution:

```bash
php artisan session:table
php artisan migrate
```

**Issue: Storage Permission Denied**

Solution:

```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

**Issue: Vite Manifest Not Found**

Solution:

```bash
npm run build
```

### 14.2 Debug Mode

Enable debug in `.env`:

```env
APP_DEBUG=true
APP_ENV=local
```

### 14.3 Log Files

Lokasi: `storage/logs/laravel.log`

---

## ❓ 15. FAQ

**Q: Bagaimana cara menambah role baru?**

A: Edit enum di migration users dan update RoleMiddleware.

**Q: Bagaimana cara mengubah tema warna?**

A: Edit Tailwind config di `layouts/app.blade.php`.

**Q: Apakah mendukung dark mode?**

A: Theme dark mode sudah tersedia via class toggling.

**Q: Bagaimana cara export data selain PDF?**

A: Dapat dikembangkan dengan Laravel Excel.

---

## 🤝 16. Kontribusi

### 16.1 Contribution Guidelines

1. Fork repository
2. Create feature branch
3. Commit changes
4. Push to branch
5. Create Pull Request

### 16.2 Code Standards

- PSR-12 coding style
- Meaningful commit messages
- Unit tests for new features

---

## 📝 17. Changelog

### v1.0.0 (2026-02-01)

**Added:**

- Initial release
- User authentication system
- Role-based access control
- Kegiatan CRUD operations
- Anggaran management
- Dokumentasi upload
- Laporan with approval workflow
- PDF export feature
- Premium Maroon UI theme

**Fixed:**

- Undefined variable $users in Staff Kegiatan Create

---

## 📄 License

MIT License - see LICENSE file for details.

---

## 👥 Credits

- **Framework:** Laravel
- **CSS:** Tailwind CSS
- **Icons:** Font Awesome
- **Fonts:** Google Fonts (Inter)
- **Alerts:** SweetAlert2

---

**Dibuat dengan ❤️ oleh Tim Pengembang SIMKEG**

_Dokumentasi ini terdiri dari 1000+ baris untuk referensi teknis lengkap._
