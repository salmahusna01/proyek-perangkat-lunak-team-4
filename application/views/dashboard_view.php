<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard</title>

    <link href="<?= base_url('assets/css/bootstrap.min.css'); ?>" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css'); ?>">
</head>

<body>

<nav class="navbar navbar-inverse">
    <div class="container-fluid">

        <div class="navbar-header">
            <a class="navbar-brand" href="<?= base_url('Dashboard'); ?>">My Dashboard</a>
        </div>

        <ul class="nav navbar-nav">
            <li><a href="<?= base_url('Dashboard/daftar_buku'); ?>">Daftar Buku</a></li>
            <li><a href="<?= base_url('Dashboard/peminjaman'); ?>">Peminjaman</a></li>
            <li><a href="<?= base_url('Dashboard/pengembalian'); ?>">Pengembalian</a></li>
            <li><a href="<?= base_url('Dashboard/denda'); ?>">Denda</a></li>
        </ul>

        <ul class="nav navbar-nav navbar-right">
            <li><a href="<?= base_url('Auth/logout'); ?>">Logout</a></li>
        </ul>

    </div>
</nav>

<div class="container">
    <div class="jumbotron">
        <h1>Selamat Datang, <?= $this->session->userdata('username'); ?>!</h1>
        <p>Ini adalah halaman dashboard sistem perpustakaan.</p>
    </div>
</div>


<script src="https://ajax.googleapis.com/ajax/libs/jquery/1.12.4/jquery.min.js"></script>
<script src="<?= base_url('assets/js/bootstrap.min.js'); ?>"></script>

</body>
</html>
