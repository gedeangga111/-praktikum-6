
<?php
$judulHalaman = $judulHalaman ?? "Beranda";
$halamanAktif = $halamanAktif ?? "";
$flash = ambilFlash();

$menu = [
    "index.php" => "Katalog",
    "keranjang.php" => "Keranjang (" . jumlahDiKeranjang() . ")"
];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($judulHalaman) ?> - <?= e($namaToko) ?></title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>

<body class="bg-slate-100 text-slate-800 min-h-screen flex flex-col">

<header class="bg-white border-b">
    <div class="max-w-5xl mx-auto px-4 py-4 flex justify-between items-center">

        <a href="index.php" class="text-xl font-bold text-blue-700">
            🛍️ <?= e($namaToko) ?>
        </a>

        <nav class="flex items-center gap-2 text-sm">

            <?php foreach ($menu as $file => $teks): ?>
                <a href="<?= $file ?>"
                   class="px-3 py-2 rounded-lg <?= $file === $halamanAktif ? 'bg-blue-600 text-white' : 'text-slate-600 hover:bg-slate-100' ?>">
                    <?= e($teks) ?>
                </a>
            <?php endforeach; ?>

            <?php if (isset($_SESSION["pengguna"])): ?>
                <span>Halo, <?= e($_SESSION["pengguna"]["nama"]) ?></span>
                <form action="logout.php" method="post">
                    <button class="text-red-600 px-3 py-2">Logout</button>
                </form>
            <?php else: ?>
                <a href="login.php" class="px-3 py-2">Login</a>
            <?php endif; ?>

        </nav>
    </div>
</header>

<main class="max-w-5xl mx-auto px-4 py-8 w-full flex-1">

<?php if ($flash !== null): ?>
    <p class="rounded-lg p-3 mb-6 <?= $flash["jenis"] === "sukses" ? 'bg-green-50 text-green-700' : 'bg-red-50 text-red-700' ?>">
        <?= e($flash["pesan"]) ?>
    </p>
<?php endif; ?>
