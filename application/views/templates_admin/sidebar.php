<body>

  <div id="app">
    <div class="main-wrapper">
      <div class="navbar-bg"></div>

      <!-- Navbar -->
      <nav class="navbar main-navbar">
        <a href="#" id="sidebarToggle" class="nav-link nav-link-lg text-white">
          <i class="fas fa-bars"></i>
        </a>

        <form class="form-inline ml-3" action="#" method="GET">
          <input class="form-control" type="search" placeholder="Search" aria-label="Search" />
          <button class="btn btn-light ml-2" type="submit"><i class="fas fa-search"></i></button>
        </form>

        <ul class="navbar-nav ml-auto">
          <li class="nav-item">
            <a href="#" class="nav-link text-white">Hi, Naufal</a>
          </li>
        </ul>
      </nav>

      <!-- Sidebar -->
      <div class="main-sidebar" id="sidebar">
        <aside id="sidebar-wrapper">
          <div class="sidebar-brand">
            APP RENTAL MOBIL
          </div>
          <ul class="sidebar-menu">
            <li><a class="nav-link" href="<?= base_url('admin/dashboard'); ?>"><i class="fas fa-tachometer-alt"></i> <span>Dashboard</span></a></li>
            <li><a class="nav-link" href="<?= base_url('admin/data_mobil'); ?>"><i class="fas fa-car"></i> <span>Data Mobil</span></a></li>
            <li><a class="nav-link" href="<?= base_url('admin/data_tipe'); ?>"><i class="fas fa-grip-horizontal"></i> <span>Data Tipe</span></a></li>
            <li><a class="nav-link" href="<?= base_url('admin/data_customer'); ?>"><i class="fas fa-users"></i> <span>Data Customer</span></a></li>
            <li><a class="nav-link" href="<?= base_url('admin/transaksi'); ?>"><i class="fas fa-random"></i> <span>Transaksi</span></a></li>
            <li><a class="nav-link" href="<?= base_url('admin/laporan'); ?>"><i class="fas fa-clipboard-list"></i> <span>Laporan</span></a></li>
            <li><a class="nav-link" href="<?= base_url('auth/logout'); ?>"><i class="fas fa-sign-out-alt"></i> <span>Logout</span></a></li>
            <li><a class="nav-link" href="<?= base_url('auth/ganti_password'); ?>"><i class="fas fa-lock"></i> <span>Ganti Password</span></a></li>
          </ul>
        </aside>
      </div>

      <!-- Content Wrapper -->
      <div class="content-wrapper" id="content-wrapper">
        <!-- Your page content here -->
      </div>
    </div>
  </div>

  <!-- JS -->
  <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
  <script>
    $(document).ready(function(){
      $('#sidebarToggle').on('click', function(e){
        e.preventDefault();
        $('#sidebar').toggleClass('collapsed');
        $('#content-wrapper').toggleClass('collapsed');
      });
    });
  </script>

</body>