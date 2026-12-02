### 1. aplikasi absensi
## migration tabel users :
- ig (big increment, name stiring maks 100, email unik, role (admin, operator, user), is_active boolean default true, last_login_at timestamp nullable, timestamp)
## migration tabel absensi
- fk user_id users, tanggal (date), status enum (H, I, TK), unique index pada kombinasi user_id + tanggal

![Bukti migration ](public/images/migration.png)

### 2. Seeder
## Seeder user dengan factories
- 1 admin, 5 operator, 20 user (email unik, password bycrpt)
## Seeder absensi 1 bulan
- status acak H/I/TK untuk setiap user (tanpa duplikat(user+tanggal), leati sabtu dan minggu)

![Bukti Seeder ](public/images/seeder.png)

### 3. View Blade
## Create Layout
-  Layout utama layouts/app.blade.php
-  @yeild untuk konten utama, @inculde untuk navbar, @stack,  @push untuk script tambahan
## View Daftar user (tabel)
- tampilkan nama & role, bagde merah (admin), biru (operator), abu-abu (user) dengan directive Blade

![Bukti Index  ](public/images/index.png)
