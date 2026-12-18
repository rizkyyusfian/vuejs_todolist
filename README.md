# Daftar tugas • Vue dan Laravel

Vue 2 dan Axios memuat hasil pencarian tanpa memuat ulang halaman. Cari Vue, ubah satu entri, lalu coba tambah tugas. Formulir baru selalu dimulai dengan kolom kosong.

![Daftar tugas • Vue dan Laravel pada desktop](docs/desktop.png)

[Lihat tampilan ponsel](docs/mobile.png)

## Demo lokal

Diuji dengan Laravel 13, PHP 8.4, Composer dan SQLite. Jika konfigurasi dan database demo sudah tersedia, langsung jalankan server dari direktori proyek.

```sh
php artisan serve --host=127.0.0.1 --port=8515
```

[Buka demo](http://127.0.0.1:8515/todolist). Tidak perlu login.

## Persiapan salinan baru

Untuk salinan baru tanpa .env dan tanpa database, aktifkan ekstensi PHP pdo_sqlite. Buat .env khusus lokal dengan pengaturan berikut. Ganti lokasi SQLite dengan jalur absolut ke berkas di folder database proyek dan gunakan sandi acak yang berbeda di setiap proyek. Jangan bagikan .env atau database lokal.

```dotenv
APP_ENV=local
APP_DEBUG=false
APP_URL=http://127.0.0.1:8515
APP_KEY=
DB_CONNECTION=sqlite
DB_DATABASE=/jalur/absolut/vuejs_todolist/database/p5_demo.sqlite
DB_FOREIGN_KEYS=true
SESSION_DRIVER=file
SESSION_COOKIE=vuejs_todolist_demo
CACHE_DRIVER=file
CACHE_STORE=file
MAIL_MAILER=log
QUEUE_CONNECTION=sync
P5_DEMO_PASSWORD=
```

Sesudah mengisi .env, jalankan perintah berikut di macOS atau Linux. Seeder hanya untuk database demo baru dan dapat memperbarui baris contoh yang sudah ada.

```sh
composer install
php artisan key:generate
touch database/p5_demo.sqlite
php artisan migrate
php artisan db:seed --class='App\Seeders\PortfolioDemoSeeder'
```

## Verifikasi dan batasan

Jalankan `vendor/bin/phpunit --do-not-cache-result`. Sebanyak 3 tes lulus. Halaman utama diperiksa pada lebar 320, 390 dan 1360 piksel di Chrome lokal. Semua pengguna berbagi daftar tanpa autentikasi. Batasi server pada loopback.

## API Structure

1. **View TodoLists**
    - Endpoint: GET `/todolist`
    - Description: Displays the main page where users can view all their to-do lists.
    - Request: none
    - Response: return the view of the main page.

2. **Get TodoLists**
    - Endpoint: GET `/todolist/get`
    - Description: Retrieves all the to-do lists from the server.
    - Request: none
    - Response: Returns an object of all to-do lists.

3. **Get TodoList Detail**
    - Endpoint: POST `/todolist/getdetail/{id}`
    - Description: Retrieves the details of a specific to-do list based on its ID.
    - Request: id
    - Response: Returns specific to-do lists object with the given ID.

4. **Create TodoList**
    - Endpoint: POST `/todolist/create`
    - Description: Allows users to create a new to-do list.
    - Request: none
    - Response: return success response.

5. **Update TodoList**
    - Endpoint: POST `/todolist/update/{id}`
    - Description: Allows users to update the title and content of a to-do list.
    - Request: id
    - Response: return success response.

6. **Delete TodoList**
    - Endpoint: POST `/todolist/delete/{id}`
    - Description: Allows users to delete a to-do list.
    - Request: id
    - Response: return success response.

## Contribution

Contributions are welcome! If you find any issues or have suggestions for improvement, please feel free to submit a pull request or fork the repository for any purpose.

## License

This project is licensed under the [MIT License](LICENSE). You are free to use and modify the code as per the terms of the license.

## Author

Muhammad Rizky Yusfian Yusuf ([@rizkyyusfian](https://github.com/rizkyyusfian)). [MIT](LICENSE) covers original contributions only. Third-party assets, datasets and dependencies retain their own terms.
