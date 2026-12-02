
<?php
require_once "includes/awal.php";

if (isset($_SESSION["pengguna"])) {
    pindahKe("index.php");
}

$judulHalaman = "Login";
$halamanAktif = "";

$usernameTersimpan = $_COOKIE["ingat_username"] ?? "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $username = trim($_POST["username"] ?? "");
    $password = $_POST["password"] ?? "";

    if (
        isset($pengguna[$username]) &&
        password_verify($password, $pengguna[$username]["password"])
    ) {

        session_regenerate_id(true);

        $_SESSION["pengguna"] = [
            "username" => $username,
            "nama" => $pengguna[$username]["nama"]
        ];

        // Fitur ingat username menggunakan cookie
        if (isset($_POST["ingat"])) {
            setcookie(
                "ingat_username",
                $username,
                time() + (60 * 60 * 24 * 30),
                "/"
            );
        } else {
            setcookie(
                "ingat_username",
                "",
                time() - 3600,
                "/"
            );
        }

        aturFlash("Login berhasil. Selamat datang!");
        pindahKe("index.php");

    } else {
        aturFlash("Username atau password salah.", "gagal");
        pindahKe("login.php");
    }
}

require_once "includes/header.php";
?>

<div class="max-w-md mx-auto bg-white rounded-xl shadow p-6">

    <h1 class="text-2xl font-bold mb-2">
        Login Pengguna
    </h1>

    <p class="text-slate-500 mb-6">
        Silakan masuk ke akun toko.
    </p>

    <form method="post" action="login.php">

        <label class="block mb-2 font-medium">
            Username
        </label>

        <input
            type="text"
            name="username"
            value="<?= e($usernameTersimpan) ?>"
            required
            class="w-full border rounded-lg p-3 mb-4"
            placeholder="Masukkan username"
        >

        <label class="block mb-2 font-medium">
            Password
        </label>

        <input
            type="password"
            name="password"
            required
            class="w-full border rounded-lg p-3 mb-4"
            placeholder="Masukkan password"
        >

        <label class="flex items-center gap-2 mb-5">
            <input
                type="checkbox"
                name="ingat"
                value="1"
                <?= $usernameTersimpan !== "" ? "checked" : "" ?>
            >
            Ingat username saya
        </label>

        <button
            type="submit"
            class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700"
        >
            Login
        </button>

    </form>

</div>

<?php require_once "includes/footer.php"; ?>
