
<?php
require_once "includes/awal.php";

wajibLogin();

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    pindahKe("keranjang.php");
}

$aksi = $_POST["aksi"] ?? "";
$kode = $_POST["kode"] ?? "";

$keranjang = $_SESSION["keranjang"] ?? [];

// Mengosongkan keranjang
if ($aksi === "kosongkan") {
    $_SESSION["keranjang"] = [];
    aturFlash("Keranjang berhasil dikosongkan.");
    pindahKe("keranjang.php");
}

// Memeriksa kode produk
if (!isset($produk[$kode])) {
    aturFlash("Produk tidak ditemukan.", "gagal");
    pindahKe("keranjang.php");
}

switch ($aksi) {

    case "tambah":
        $jumlahBaru = ($keranjang[$kode] ?? 0) + 1;

        if ($jumlahBaru > $produk[$kode]["stok"]) {
            aturFlash("Stok produk tidak mencukupi.", "gagal");
        } else {
            $keranjang[$kode] = $jumlahBaru;
            aturFlash("Produk berhasil ditambahkan.");
        }
        break;

    case "kurang":
        if (isset($keranjang[$kode])) {
            $keranjang[$kode]--;

            if ($keranjang[$kode] <= 0) {
                unset($keranjang[$kode]);
            }

            aturFlash("Jumlah produk berhasil dikurangi.");
        }
        break;

    case "perbarui":
        $jumlahBaru = filter_var(
            $_POST["jumlah"] ?? null,
            FILTER_VALIDATE_INT
        );

        if ($jumlahBaru === false || $jumlahBaru === null || $jumlahBaru < 1) {
            aturFlash("Jumlah harus minimal 1.", "gagal");
        } elseif ($jumlahBaru > $produk[$kode]["stok"]) {
            aturFlash("Jumlah melebihi stok yang tersedia.", "gagal");
        } else {
            $keranjang[$kode] = $jumlahBaru;
            aturFlash("Jumlah produk berhasil diperbarui.");
        }
        break;

    case "hapus":
        unset($keranjang[$kode]);
        aturFlash("Produk berhasil dihapus.");
        break;

    default:
        aturFlash("Aksi tidak dikenal.", "gagal");
}

$_SESSION["keranjang"] = $keranjang;

pindahKe("keranjang.php");
