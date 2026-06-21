# Pweb2026-2500018037-Mizani-Alriyzqi-PART13.2

## Aplikasi Kasir Kantin Sederhana

Repository ini dibuat untuk memenuhi tugas Pemrograman Web Pertemuan 13 tentang penerapan **array** dan **function** pada bahasa pemrograman PHP.

Aplikasi yang dibuat adalah **Aplikasi Kasir Kantin Sederhana**. Program ini digunakan untuk menampilkan daftar menu kantin, menginput jumlah pembelian, menghitung subtotal, memberikan diskon otomatis, dan menampilkan total pembayaran.

## Identitas Mahasiswa

* Nama: Mizani Alriyzqi
* NIM: 2500018037
* Kelas: A
* Mata Kuliah: Pemrograman Web
* Tugas: Pertemuan 13 - Array dan Function PHP

## Fitur Aplikasi

* Menampilkan daftar menu makanan dan minuman.
* Menginput jumlah pembelian setiap menu.
* Menghitung subtotal berdasarkan harga dan jumlah beli.
* Menghitung total belanja.
* Memberikan diskon otomatis berdasarkan total belanja.
* Menampilkan total akhir yang harus dibayar.
* Menggunakan tampilan sederhana dengan HTML dan CSS.

## Penerapan Array

Array digunakan untuk menyimpan data menu kantin. Setiap data menu memiliki nama, harga, dan kategori. Dengan menggunakan array, data menu dapat ditampilkan secara otomatis menggunakan perulangan.

Contoh penggunaan array:

```php
$menuKantin = [
    [
        "nama" => "Nasi Goreng",
        "harga" => 12000,
        "kategori" => "Makanan"
    ],
    [
        "nama" => "Es Teh",
        "harga" => 4000,
        "kategori" => "Minuman"
    ]
];
```

## Penerapan Function

Function digunakan untuk memisahkan proses perhitungan agar kode program lebih rapi, mudah dibaca, dan mudah dikembangkan.

Function yang digunakan dalam program:

* `formatRupiah()` untuk mengubah angka menjadi format mata uang rupiah.
* `hitungSubtotal()` untuk menghitung subtotal setiap menu.
* `hitungDiskon()` untuk menghitung diskon berdasarkan total belanja.
* `hitungTotalBayar()` untuk menghitung total akhir setelah diskon.

## Cara Menjalankan Program

1. Aktifkan Apache pada XAMPP.
2. Simpan file program di folder:

```text
C:\xampp\htdocs\WEB
```

3. Buka browser.
4. Akses program melalui alamat:

```text
http://localhost/WEB
```

5. Masukkan jumlah pembelian pada menu yang tersedia.
6. Klik tombol **Hitung Total Belanja** untuk melihat hasil perhitungan.

## Kesimpulan

Program ini menunjukkan penerapan array dan function dalam aplikasi nyata berbasis PHP. Array digunakan untuk menyimpan data menu secara terstruktur, sedangkan function digunakan untuk memproses perhitungan subtotal, diskon, dan total pembayaran. Dengan penggunaan array dan function, program menjadi lebih rapi, efisien, dan mudah dipahami.
