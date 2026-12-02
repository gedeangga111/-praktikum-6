
<?php
require_once "includes/awal.php";

$judulHalaman = "Katalog Produk";
$halamanAktif = "index.php";

require_once "includes/header.php";
?>

<h1 class="text-2xl font-bold mb-2">
    Selamat Datang di <?= e($namaToko) ?>
</h1>

<p class="text-slate-500 mb-6">
    Temukan berbagai produk khas Bali di toko kami.
</p>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">

    <?php foreach ($produk as $kode => $barang): ?>

        <?php
        $hargaAkhir = hargaSetelahDiskon(
            $barang["harga"],
            $barang["diskon"]
        );
        ?>

        <div class="bg-white rounded-xl shadow p-5">

            <div class="text-5xl mb-4">
                <?= $barang["ikon"] ?>
            </div>

            <p class="text-sm text-blue-600">
                <?= e($barang["kategori"]) ?>
            </p>

            <h2 class="text-lg font-bold mt-1">
                <?= e($barang["nama"]) ?>
            </h2>

            <div class="mt-3">

                <?php if ($barang["diskon"] > 0): ?>
                    <p class="text-sm text-slate-400 line-through">
                        <?= formatRupiah($barang["harga"]) ?>
                    </p>
                    <p class="text-xl font-bold text-red-600">
                        <?= formatRupiah($hargaAkhir) ?>
                    </p>
                    <span class="text-sm text-red-600">
                        Diskon <?= $barang["diskon"] ?>%
                    </span>
                <?php else: ?>
                    <p class="text-xl font-bold">
                        <?= formatRupiah($barang["harga"]) ?>
                    </p>
                <?php endif; ?>

            </div>

            <p class="text-sm text-slate-500 mt-3">
                Stok: <?= $barang["stok"] ?>
            </p>

            <?php if ($barang["stok"] > 0): ?>
                <form action="keranjang-aksi.php" method="post">
                    <input type="hidden" name="aksi" value="tambah">
                    <input type="hidden" name="kode" value="<?= e($kode) ?>">

                    <button type="submit"
                        class="w-full mt-4 bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700">
                        + Keranjang
                    </button>
                </form>
            <?php else: ?>
                <button disabled
                    class="w-full mt-4 bg-slate-300 text-slate-500 py-2 rounded-lg">
                    Stok Habis
                </button>
            <?php endif; ?>

        </div>

    <?php endforeach; ?>

</div>

<?php require_once "includes/footer.php"; ?>
