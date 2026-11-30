# CI4_Project_25240005

Tugas PBW 2 - CodeIgniter 4 + AdminLTE 3.2.0 (View Layouts, aset lokal di `public/assets/`).

## Menjalankan
```
composer install
php spark serve
```
Buka http://localhost:8080 (Dashboard) dan http://localhost:8080/profil

## Struktur
- `app/Views/layout/` : header, sidebar, topbar, footer, main (renderSection)
- `app/Views/dashboard.php`, `app/Views/profil.php` : extend `layout/main`
- `app/Controllers/Dashboard.php` : data mahasiswa & jadwal (edit biodata di sini)
- `app/Config/Routes.php` : route `/`, `/dashboard`, `/profil`
- `public/assets/` : css, js, img, vendor (jquery, bootstrap, fontawesome)
