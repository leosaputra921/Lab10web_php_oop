<?php
session_start();
require_once __DIR__ . "/class/Database.php";
require_once __DIR__ . "/class/Form.php";

$path = $_SERVER["PATH_INFO"] ?? "/";
$segments = array_values(array_filter(explode("/", trim($path, "/"))));
$module = $segments[0] ?? "artikel";
$page = $segments[1] ?? "index";
$routes = [
    "artikel/index" => __DIR__ . "/module/artikel/index.php",
    "artikel/tambah" => __DIR__ . "/module/artikel/tambah.php",
    "artikel/ubah" => __DIR__ . "/module/artikel/ubah.php",
    "artikel/hapus" => __DIR__ . "/module/artikel/hapus.php"
];
$routeKey = $module . "/" . $page;
$pageTitle = "Aplikasi Modular PHP";
include __DIR__ . "/template/header.php";
if (isset($routes[$routeKey])) {
    require $routes[$routeKey];
} else {
    http_response_code(404);
    echo '<section class="panel"><h2>404 - Halaman tidak ditemukan</h2><p>Route yang diminta belum tersedia.</p><a href="' . BASE_URL . '/artikel/index">Kembali ke daftar artikel</a></section>';
}
include __DIR__ . "/template/footer.php";
