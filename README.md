# Pertemuan 11 - Model dalam CodeIgniter 4 (ShopEase: Database dan Autentikasi)

Nama: Muhammad Hilman Azhar
NRP: 5025241264
Kelas: PBKK C

Lanjutan dari Pertemuan 10. Materi dari blog Pak Fajar ([Model pada CI](https://fajarbaskoro.blogspot.com/2022/04/pbkk-model-pada-ci.html)) dan HOL ShopEase (Praktikum 2 database, Praktikum 6 authentication dan authorization). Data katalog yang sebelumnya berupa array sekarang dipindah ke MySQL dan diakses lewat Model. Ditambah juga registrasi, login, logout, dan pembatasan halaman berdasarkan role.

## Cara Menjalankan

```bash
mysql -u root < database/db_shopease.sql
cd shopease
composer install
cp env .env      # isi app.baseURL dan database.default.* (database db_shopease)
php spark serve
```

Akun contoh (hanya untuk pengujian lokal):

| Role | Email | Password |
| --- | --- | --- |
| admin | admin@shopease.test | admin123 |
| operator | operator@shopease.test | operator123 |
| customer | budi@shopease.test | customer123 |

## Database

Tabel mengikuti HOL ShopEase: `users` (dengan kolom `role`), `categories`, `products`, plus `orders` dan `order_items` yang disiapkan untuk pertemuan berikutnya. Produk ada 13, satu di antaranya berstatus `inactive` untuk menguji aturan BR-002 (produk nonaktif tidak tampil di katalog).

## Model

| Model | Isi |
| --- | --- |
| `UserModel` | `allowedFields`, timestamps, validasi (email unik, password min. 8), callback `beforeInsert` untuk hash password |
| `CategoryModel` | `cariBySlug()` |
| `ProductModel` | `aktif()` (JOIN kategori + filter status), `unggulan()`, `katalog()` dengan filter, pencarian, urutan, dan `paginate()`, `detailBySlug()` |

Password di-hash otomatis lewat model event, jadi controller cukup mengirim password biasa:

```php
protected $beforeInsert = ['hashPassword'];
protected $beforeUpdate = ['hashPassword'];

protected function hashPassword(array $data)
{
    if (isset($data['data']['password'])) {
        $data['data']['password'] = password_hash($data['data']['password'], PASSWORD_DEFAULT);
    }
    return $data;
}
```

Katalog dengan pagination:

```php
public function katalog($categoryId = null, $q = '', $sort = null, $perPage = 6)
{
    $builder = $this->aktif();
    if ($categoryId) $builder->where('products.category_id', $categoryId);
    if ($q !== '')   $builder->like('products.name', $q);
    // ... orderBy sesuai $sort
    return $builder->paginate($perPage);
}
```

Bukti password tersimpan sebagai hash bcrypt: [bukti_password_hash.txt](bukti_password_hash.txt).

## Autentikasi dan Role

`AuthFilter` menerima argumen role, sehingga satu filter bisa dipakai untuk beberapa grup route:

```php
$routes->get('akun', 'AccountController::index', ['filter' => 'auth']);

$routes->group('admin', ['filter' => 'auth:admin'], static function ($routes) {
    $routes->get('dashboard', 'Admin\DashboardController::index');
});

$routes->group('operator', ['filter' => 'auth:operator,admin'], static function ($routes) {
    $routes->get('stok', 'Operator\StockController::index');
});
```

```php
if (! session()->get('logged_in')) {
    return redirect()->to('/login')->with('error', 'Silakan login terlebih dahulu.');
}
if ($arguments && ! in_array(session()->get('role'), $arguments, true)) {
    return redirect()->to('/')->with('error', 'Kamu tidak punya akses ke halaman tersebut.');
}
```

Hal lain yang diterapkan:

- Registrasi publik selalu membuat role `customer`.
- `session()->regenerate()` setelah login berhasil.
- Pesan login gagal dibuat umum ("Email atau password salah") supaya tidak membocorkan email terdaftar atau tidak.
- Setelah login, user diarahkan sesuai role: admin ke dashboard, operator ke halaman stok, customer ke beranda.

## Hasil Pengujian

| Skenario | Hasil |
| --- | --- |
| Katalog membaca dari database | 12 produk aktif tampil, produk inactive tidak muncul |
| Pagination 6 per halaman | Halaman 2 berisi 6 produk berikutnya |
| Buka `/admin/dashboard` tanpa login | Diarahkan ke login |
| Register dengan nama 2 huruf, email terpakai, password 3 karakter | Tiga pesan validasi muncul |
| Register data benar | Berhasil, diarahkan ke login |
| Customer membuka `/admin/dashboard` | Ditolak, kembali ke beranda |
| Login password salah | "Email atau password salah" |
| Login admin | Dashboard: 13 produk, 12 aktif, 4 kategori, 2 customer |
| Login operator | Halaman stok menipis (3 produk) |
| Operator membuka `/admin/dashboard` | Ditolak |

| | |
| --- | --- |
| ![](screenshots/01_katalog_dari_database.jpg) | ![](screenshots/02_pagination_halaman_2.jpg) |
| ![](screenshots/03_akses_admin_tanpa_login.jpg) | ![](screenshots/04_register_validasi.jpg) |
| ![](screenshots/05_register_berhasil.jpg) | ![](screenshots/06_akun_customer.jpg) |
| ![](screenshots/07_customer_ditolak_admin.jpg) | ![](screenshots/08_login_gagal.jpg) |
| ![](screenshots/09_dashboard_admin.jpg) | ![](screenshots/10_operator_stok.jpg) |
| ![](screenshots/11_operator_ditolak_admin.jpg) | |
