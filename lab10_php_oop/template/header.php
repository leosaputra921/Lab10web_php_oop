<?php
if (!defined("BASE_URL")) define("BASE_URL", "/lab10_php_oop");
?>
<!DOCTYPE html><html lang="id"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?= htmlspecialchars($pageTitle ?? "Aplikasi Modular") ?></title><link rel="stylesheet" href="<?= BASE_URL ?>/assets/style.css"></head><body>
<header class="site-header"><div class="container header-inner"><h1>Aplikasi Modular PHP</h1><span>Praktikum 10 - PHP OOP</span></div></header>
<div class="container layout"><aside class="sidebar"><h3>Menu Praktikum</h3><a href="<?= BASE_URL ?>/artikel/index">Daftar Artikel</a><a href="<?= BASE_URL ?>/artikel/tambah">Tambah Artikel</a><hr><a href="<?= BASE_URL ?>/mobil.php">Class Mobil</a><a href="<?= BASE_URL ?>/mahasiswa.php">Class Mahasiswa</a><a href="<?= BASE_URL ?>/form_input.php">Form Dinamis</a><a href="<?= BASE_URL ?>/database_test.php">Tes Database</a><a href="<?= BASE_URL ?>/tambah_user.php">Form + Database User</a></aside><main class="content">
