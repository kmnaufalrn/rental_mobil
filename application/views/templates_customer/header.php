<!DOCTYPE html>
<html lang="en">

  <head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <link href="https://fonts.googleapis.com/css?family=Roboto:100,100i,300,300i,400,400i,500,500i,700,700i,900,900i&display=swap" rel="stylesheet">

    <title>Rental Mobil</title>

    <!-- Bootstrap core CSS -->
    <link href="<?= base_url('assets/assets_shop') ?>/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">


    <!-- Additional CSS Files -->
    <link rel="stylesheet" href="<?= base_url('assets/assets_shop') ?>/css/fontawesome.css">
    <link rel="stylesheet" href="<?= base_url('assets/assets_shop') ?>/css/style.css">
    <link rel="stylesheet" href="<?= base_url('assets/assets_shop') ?>/css/owl.css">

  </head>

  <body>

<header>
  <nav class="navbar navbar-light bg-light flex-column">

    <!-- Brand di baris atas full lebar -->
    <div class="container py-2">
      <a class="navbar-brand font-weight-bold mb-0" href="<?= base_url('customer/dashboard'); ?>">RENTAL Mobil Naufal</a>
    </div>

    <!-- Baris menu, search, welcome/logout -->
    <div class="container d-flex justify-content-between align-items-center border-top pt-2">

      <!-- Menu navigasi kiri -->
      <ul class="nav">
        <li class="nav-item">
          <a class="nav-link <?= ($this->uri->segment(1) == 'customer' && $this->uri->segment(2) == 'dashboard') ? 'font-weight-bold text-warning' : '' ?>" href="<?= base_url('customer/dashboard'); ?>">BERANDA</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= ($this->uri->segment(2) == 'data_mobil') ? 'font-weight-bold text-warning' : '' ?>" href="<?= base_url('customer/data_mobil'); ?>">MOBIL</a>
        </li>
        <li class="nav-item">
          <a class="nav-link <?= ($this->uri->segment(2) == 'transaksi') ? 'font-weight-bold text-warning' : '' ?>" href="<?= base_url('customer/transaksi'); ?>">TRANSAKSI</a>
        </li>
      </ul>

      <!-- Search dan Welcome / Logout kanan -->
<div class="d-flex align-items-center">
  <ul class="nav mb-0">
    <?php if(!$this->session->userdata('nama')) { ?>
      <li class="nav-item">
        <a class="nav-link <?= ($this->uri->segment(1) == 'register') ? 'font-weight-bold text-warning' : '' ?>" href="<?= base_url('register'); ?>">REGISTER</a>
      </li>
      <li class="nav-item">
        <a class="nav-link <?= ($this->uri->segment(1) == 'auth' && $this->uri->segment(2) == 'login') ? 'font-weight-bold text-warning' : '' ?>" href="<?= base_url('auth/login'); ?>">LOGIN</a>
      </li>
    <?php } else { ?>
      <li class="nav-item">
        <a class="nav-link d-inline" href="<?= base_url('customer/profile'); ?>">
          Welcome <?= $this->session->userdata('nama'); ?>
        </a>
        <span class="text-muted d-inline mx-2">|</span>
        <a class="nav-link d-inline" href="<?= base_url('auth/logout'); ?>">
          Logout
        </a>
      </li>
    <?php } ?>
  </ul>
</div>

    </div>
  </nav>
</header>