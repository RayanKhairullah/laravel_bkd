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

### 3. SQL1
-  in tabel users(id, name, role), absensi (id, user_id, tanggal, status)
## get all users with role operator
![Bukti SQL  ](public/images/sql1.png)

## hitung total kehadiran (status H) untuk setiap user
![Bukti SQL  ](public/images/sql2.png)

## show user yang tidak pernah memiliki absensi hadir
![Bukti SQL  ](public/images/sql3.png)
(0 rows karena di seeder, setiap user mendapat ~23 hari absensi acak (H/I/TK), sehingga semua user kebetulan minimal punya 1 status 'H'.)


### 3. SQL2
-  rekap absensi per user
## query sql native dengan kolom jumlah hadir(H), izin (I), dan tanpa ketergan (TK)

![Bukti SQL  ](public/images/sql4.png)
