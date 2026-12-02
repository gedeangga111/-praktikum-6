<?php

// Mengubah angka menjadi format Rupiah
function formatRupiah(float|int $angka): string
{
    return "Rp " . number_format($angka, 0, ',', '.');
}

// Menghitung harga setelah diskon
function hargaSetelahDiskon(int $harga, int $diskon): int
{
    return (int) round($harga * (100 - $diskon) / 100);
}

// Menghitung diskon belanja
function diskonBelanja(int $total): int
{
    return $total >= 150000 ? (int) round($total * 0.05) : 0;
}

// Mengamankan teks HTML
function e(string $teks): string
{
    return htmlspecialchars($teks, ENT_QUOTES, 'UTF-8');
}

// Memindahkan halaman
function pindahKe(string $alamat): void
{
    header("Location: $alamat");
    exit;
}

// Menyimpan pesan sementara
function aturFlash(string $pesan, string $jenis = "sukses"): void
{
    $_SESSION["flash"] = [
        "pesan" => $pesan,
        "jenis" => $jenis
    ];
}

// Mengambil pesan sementara
function ambilFlash(): ?array
{
    $flash = $_SESSION["flash"] ?? null;
    unset($_SESSION["flash"]);
    return $flash;
}

// Memastikan pengguna sudah login
function wajibLogin(): void
{
    if (!isset($_SESSION["pengguna"])) {
        aturFlash("Silakan login terlebih dahulu.", "gagal");
        pindahKe("login.php");
    }
}

// Menghitung jumlah barang dalam keranjang
function jumlahDiKeranjang(): int
{
    return array_sum($_SESSION["keranjang"] ?? []);
}
