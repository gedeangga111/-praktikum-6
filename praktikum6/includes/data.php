
<?php

// Nama toko
$namaToko = "BALI HERITAGE SHOP";

// Data pengguna
// Password disimpan dalam bentuk HASH
// Akun: admin / rahasia123
// Akun: ayu / pembeli123
// Akun: angga / angga123

$pengguna = [
    "admin" => [
        "nama" => "Admin Toko",
        "password" => '$2y$10$Ja2orY28ln5ZMOqJHxVCuOQB.wPmXyQGwzNq5pgieQ.hKSE0SjaWu',
    ],

    "ayu" => [
        "nama" => "Putu Ayu",
        "password" => '$2y$10$igzE2SyPm8hDzZ8lJARMUukNZrbckxRRasv/hzLlnx19tu5qiyHUq',
    ],

    "angga" => [
        "nama" => "I Gede Angga Taruna Saputra",
        "password" => '$2y$10$ZUNAM0.hSFJ2TkNMdmK8Tuj/elxMNhy.32eeS7H/72SYXP5ZmaZ4G',
    ],
];

// Data produk toko
$produk = [
    "P001" => [
        "nama" => "Kopi Kintamani 250 g",
        "kategori" => "Minuman",
        "harga" => 65000,
        "diskon" => 10,
        "stok" => 24,
        "ikon" => "☕"
    ],

    "P002" => [
        "nama" => "Kain Endek Motif Cepuk",
        "kategori" => "Kerajinan",
        "harga" => 350000,
        "diskon" => 0,
        "stok" => 3,
        "ikon" => "🧵"
    ],

    "P003" => [
        "nama" => "Pie Susu Isi 20",
        "kategori" => "Makanan",
        "harga" => 45000,
        "diskon" => 15,
        "stok" => 40,
        "ikon" => "🥧"
    ],

    "P004" => [
        "nama" => "Gelang Perak Celuk",
        "kategori" => "Kerajinan",
        "harga" => 275000,
        "diskon" => 5,
        "stok" => 0,
        "ikon" => "💍"
    ],

    "P005" => [
        "nama" => "Madu Khas Bali",
        "kategori" => "Minuman",
        "harga" => 38000,
        "diskon" => 0,
        "stok" => 12,
        "ikon" => "🍯"
    ],

    "P006" => [
        "nama" => "Kacang Disco 500 g",
        "kategori" => "Makanan",
        "harga" => 32000,
        "diskon" => 20,
        "stok" => 4,
        "ikon" => "🥜"
    ],
];
