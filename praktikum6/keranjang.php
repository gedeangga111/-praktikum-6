
<?php
require_once "includes/awal.php";

wajibLogin();

$judulHalaman = "Keranjang Belanja";
$halamanAktif = "keranjang.php";

$total = 0;

// Menghitung jumlah jenis produk
$jumlahJenis = 0;
foreach ($_SESSION["keranjang"] ?? [] as $kode => $jumlah) {
    if (isset($produk[$kode])) {
        $jumlahJenis++;
    }
}

require_once "includes/header.php";
?>

<h1 class="text-2xl font-bold mb-6">Keranjang Belanja</h1>

<?php if (empty($_SESSION["keranjang"])): ?>

    <div class="bg-white rounded-xl shadow p-6 text-center">
        <p class="text-slate-500 mb-4">Keranjang masih kosong.</p>
        <a href="index.php" class="text-blue-600 font-medium">
            Kembali Belanja
        </a>
    </div>

<?php else: ?>

    <div class="bg-white rounded-xl shadow p-5">

        <p class="mb-4 text-blue-600 font-semibold">
            Jumlah Jenis Produk: <?= $jumlahJenis ?> jenis
        </p>

        <?php foreach ($_SESSION["keranjang"] as $kode => $jumlah): ?>

            <?php
            if (!isset($produk[$kode])) {
                continue;
            }

            $barang = $produk[$kode];

            $harga = hargaSetelahDiskon(
                $barang["harga"],
                $barang["diskon"]
            );

            $subtotal = $harga * $jumlah;
            $total += $subtotal;
            ?>

            <div class="border-b py-5 flex flex-col sm:flex-row justify-between gap-4">

                <div>
                    <h2 class="font-bold text-lg">
                        <?= e($barang["nama"]) ?>
                    </h2>

                    <p class="text-slate-500">
                        <?= formatRupiah($harga) ?> / produk
                    </p>

                    <p class="font-bold mt-2">
                        Subtotal: <?= formatRupiah($subtotal) ?>
                    </p>
                </div>

                <div class="flex items-center gap-2 flex-wrap">

                    <form action="keranjang-aksi.php" method="post"
                        class="flex items-center gap-2">

                        <input type="hidden" name="kode" value="<?= e($kode) ?>">
                        <input type="hidden" name="aksi" value="perbarui">

                        <input
                            type="number"
                            name="jumlah"
                            min="1"
                            value="<?= (int)$jumlah ?>"
                            required
                            class="w-20 border rounded-lg px-3 py-2">

                        <button type="submit"
                            class="bg-blue-600 text-white px-3 py-2 rounded-lg">
                            Perbarui
                        </button>
                    </form>

                    <form action="keranjang-aksi.php" method="post">
                        <input type="hidden" name="kode" value="<?= e($kode) ?>">
                        <input type="hidden" name="aksi" value="hapus">

                        <button type="submit"
                            class="bg-red-600 text-white px-3 py-2 rounded-lg">
                            Hapus
                        </button>
                    </form>

                </div>
            </div>

        <?php endforeach; ?>

        <?php
        $diskon = diskonBelanja($total);
        $totalBayar = $total - $diskon;
        ?>

        <div class="mt-6 text-right space-y-2">

            <p class="text-slate-500">
                Total Belanja: <?= formatRupiah($total) ?>
            </p>

            <p class="text-green-600">
                Diskon Belanja: -<?= formatRupiah($diskon) ?>
            </p>

            <p class="text-2xl font-bold text-blue-600">
                Total Bayar: <?= formatRupiah($totalBayar) ?>
            </p>

        </div>

        <form action="keranjang-aksi.php" method="post" class="mt-5 text-right">
            <input type="hidden" name="aksi" value="kosongkan">

            <button type="submit"
                class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700">
                Kosongkan Keranjang
            </button>
        </form>

    </div>

<?php endif; ?>

<?php require_once "includes/footer.php"; ?>
