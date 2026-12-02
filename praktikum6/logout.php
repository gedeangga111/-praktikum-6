
<?php
require_once "includes/awal.php";

session_unset();
session_destroy();

session_start();
aturFlash("Kamu berhasil logout.", "sukses");

pindahKe("index.php");
