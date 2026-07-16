<!-- Page Content -->
<!-- Banner Starts Here -->
<div class="main-banner header-text">
  <div class="container-fluid">
    <div class="owl-banner owl-carousel">
      <div class="item">
        <img src="<?= base_url('assets/assets_shop') ?>/images/1.jpg" alt="">
        <div class="item-content">
          <div class="main-content">
            <div class="meta-category">
            </div>
            <a href="fleet.html"><h4>Rent.</h4></a>
            <ul class="post-info">
              <li>Nikmati sensasi berkendara dengan mobil-mobil eksklusif dari kami. Hadirkan kesan mewah di setiap perjalanan Anda—untuk acara spesial, bisnis, atau sekadar memanjakan diri.</li>
            </ul>
          </div>
        </div>
      </div>
      <div class="item">
        <img src="<?= base_url('assets/assets_shop') ?>/images/2.jpg" alt="">
        <div class="item-content">
          <div class="main-content">
            <div class="meta-category">
            </div>
            <a href="fleet.html"><h4>Ride.</h4></a>
            <ul class="post-info">
              <li>Kami tidak hanya menyewakan mobil—kami menyewakan pengalaman. Pilih kendaraan impian Anda dan rasakan sendiri kelasnya.</li>
            </ul>
          </div>
        </div>
      </div>
      <div class="item">
        <img src="<?= base_url('assets/assets_shop') ?>/images/3.jpg" alt="">
        <div class="item-content">
          <div class="main-content">
            <div class="meta-category">
            </div>
            <a href="fleet.html"><h4>Rule.</h4></a>
            <ul class="post-info">
              <li>Dari supercar hingga mobil keluarga premium, kami menyediakan kendaraan terbaik untuk setiap kebutuhan. Pelayanan prima, kenyamanan tanpa kompromi.</li>
            </ul>
          </div>
        </div>
      </div>
      <div class="item">
        <img src="<?= base_url('assets/assets_shop') ?>/images/4.jpg" alt="">
        <div class="item-content">
          <div class="main-content">
          </div>
        </div>
      </div>
      <div class="item">
        <img src="<?= base_url('assets/assets_shop') ?>/images/5.jpg" alt="">
        <div class="item-content">
          <div class="main-content">
            <div class="meta-category">
          </div>
        </div>
      </div>
      <div class="item">
        <img src="<?= base_url('assets/assets_shop') ?>/images/2.jpg" alt="">
        <div class="item-content">
          <div class="main-content">
            <div class="meta-category">

            </div>
            <a href="fleet.html"></a>
            <ul class="post-info">
              <li></li>
            </ul>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- Banner Ends Here -->

<section class="blog-posts grid-system">
  <div class="container">
    <div class="all-blog-posts">
      <h2 class="text-center">Daftar Mobil</h2>
      <br>
      <div class="row">
        <!-- Kolom Login dan Register, hanya tampil jika belum login -->
        <?php if(!$this->session->userdata('nama')) { ?>
          <div class="col-md-3 col-sm-12 mb-4">
            <div class="card p-3">
              <h5 class="card-title text-center">Login</h5>
              <form action="<?= base_url('auth/login') ?>" method="POST">
                <div class="form-group">
                  <label for="username">Username</label>
                  <input type="text" class="form-control" id="username" name="username" placeholder="Username" required />
                </div>
                <div class="form-group">
                  <label for="password">Password</label>
                  <input type="password" class="form-control" id="password" name="password" placeholder="Password" required />
                </div>
                <div class="d-flex justify-content-between">
                  <button type="submit" class="btn btn-primary">Login</button>
                  <a href="<?= base_url('register') ?>" class="btn btn-danger">Daftar</a>
                </div>
              </form>
            </div>
          </div>
        <?php } ?>

        <!-- Kolom Offers -->
        <div class="<?= !$this->session->userdata('nama') ? 'col-md-9' : 'col-md-12' ?> col-sm-12">
          <div class="row">
            <!-- Offer 1 -->
            <div class="col-md-4 col-sm-6 mb-4">
              <div class="blog-post border rounded shadow-sm h-100 d-flex flex-column">
                <div class="blog-thumb">
                  <img src="<?= base_url('assets/assets_shop') ?>/images/5.jpg" alt="" class="img-fluid rounded-top" style="height: 200px; object-fit: cover; width: 100%;">
                </div>
                <div class="down-content p-3 flex-grow-1 d-flex flex-column">
                  <a href="<?= base_url('customer/data_mobil'); ?>" class="mt-2"><h4>Mobil SUV (Sport Utility Vehicle)</h4></a>
                  <p class="text-muted flex-grow-1" style="max-width: 600px; margin: 0 auto; text-align: justify; line-height: 1.6;">
                  SUV merupakan mobil yang dirancang untuk melibas berbagai medan jalan. Desainnya tangguh dan kokoh, serta sering dibekali fitur penggerak empat roda (4WD) untuk menghadapi medan berat seperti jalan berlubang, berbatu, atau berbukit. Mobil ini sangat cocok untuk keluarga yang sering bepergian jauh atau berlibur ke daerah pegunungan atau pantai. Selain itu, SUV juga memberikan kenyamanan ekstra karena kabin yang lega dan posisi duduk yang tinggi memberikan pandangan luas bagi pengemudi. Umumnya, SUV dapat menampung

                  <div class="post-options mt-auto pt-2 border-top">
                    <div class="row">
                      <div class="col-lg-12">
                        <ul class="post-tags list-unstyled mb-0">
                          <li class="d-inline mr-3"><i class="fa fa-bullseye text-warning"></i></li>
                          <li class="d-inline">
                            <a href="<?= base_url('customer/data_mobil'); ?>" class="btn btn-success btn-sm text-white" style="padding: 5px 12px; font-weight: 600;">
                              <i class="fa fa-bullseye mr-1"></i> View More
                            </a>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Offer 2 -->
            <div class="col-md-4 col-sm-6 mb-4">
              <div class="blog-post border rounded shadow-sm h-100 d-flex flex-column">
                <div class="blog-thumb">
                  <img src="<?= base_url('assets/assets_shop') ?>/images/6.jpg" alt="" class="img-fluid rounded-top" style="height: 200px; object-fit: cover; width: 100%;">
                </div>
                <div class="down-content p-3 flex-grow-1 d-flex flex-column">
                  <a href="<?= base_url('customer/data_mobil'); ?>" class="mt-2"><h4>Hatchback</h4></a>
                  <p class="text-muted flex-grow-1" style="max-width: 600px; margin: 0 auto; text-align: justify; line-height: 1.6;">
              Hatchback adalah mobil kompak dengan desain sederhana namun fungsional. Perbedaan utamanya dibanding sedan adalah pada bagian bagasi yang menyatu dengan kabin dan dibuka lewat pintu belakang yang mengayun ke atas. Mobil ini sangat cocok digunakan di area perkotaan karena ukurannya kecil sehingga mudah untuk parkir dan bermanuver di jalan sempit. Hatchback juga cukup hemat bahan bakar dan efisien untuk penggunaan sehari-hari. Biasanya, mobil ini dapat menampung 4 hingga 5 penumpang, cocok untuk anak muda, pasangan muda, atau keluarga kecil. Meskipun ukurannya kecil, beberapa model hatchback modern dirancang dengan ruang kabin dan bagasi yang cukup fleksibel.
                  <div class="post-options mt-auto pt-2 border-top">
                    <div class="row">
                      <div class="col-lg-12">
                        <ul class="post-tags list-unstyled mb-0">
                          <li class="d-inline mr-3"><i class="fa fa-bullseye text-warning"></i></li>
                          <li class="d-inline">
                            <a href="<?= base_url('customer/data_mobil'); ?>" class="btn btn-success btn-sm text-white" style="padding: 5px 12px; font-weight: 600;">
                              <i class="fa fa-bullseye mr-1"></i> View More
                            </a>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

            <!-- Offer 3 -->
            <div class="col-md-4 col-sm-6 mb-4">
              <div class="blog-post border rounded shadow-sm h-100 d-flex flex-column">
                <div class="blog-thumb">
                  <img src="<?= base_url('assets/assets_shop') ?>/images/7.jpg" alt="" class="img-fluid rounded-top" style="height: 200px; object-fit: cover; width: 100%;">
                </div>
                <div class="down-content p-3 flex-grow-1 d-flex flex-column">
    
                  <a href="<?= base_url('customer/data_mobil'); ?>" class="mt-2"><h4>MNV</h4></a>
                   <p class="text-muted flex-grow-1" style="max-width: 600px; margin: 0 auto; text-align: justify; line-height: 1.6;">
                  Minivan, atau sering disebut juga MPV versi besar, adalah mobil yang dirancang khusus untuk mengangkut banyak penumpang dengan kenyamanan maksimal. Ciri utama minivan adalah bodinya yang tinggi dan panjang dengan kabin luas, pintu geser di samping (sliding door), serta konfigurasi tempat duduk 3 baris atau lebih. Hal ini memungkinkan akses keluar-masuk yang mudah dan ruang gerak yang lebih lapang di dalam mobil.
                  Minivan sangat cocok digunakan oleh keluarga besar, perusahaan yang membutuhkan kendaraan antar-jemput karyawan, atau usaha travel yang mengutamakan kenyamanan. Selain tempat duduk yang lega, minivan juga biasanya dilengkapi dengan berbagai fitur hiburan, ventilasi AC di setiap baris, dan ruang bagasi yang besar.
                  <div class="post-options mt-auto pt-2 border-top">
                    <div class="row">
                      <div class="col-lg-12">
                        <ul class="post-tags list-unstyled mb-0">
                          <li class="d-inline mr-3"><i class="fa fa-bullseye text-warning"></i></li>
                          <li class="d-inline">
                            <a href="<?= base_url('customer/data_mobil'); ?>" class="btn btn-success btn-sm text-white" style="padding: 5px 12px; font-weight: 600;">
                              <i class="fa fa-bullseye mr-1"></i> View More
                            </a>
                          </li>
                        </ul>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </div>

          </div> <!-- end inner row -->
        </div> <!-- end col-md -->
      </div> <!-- end row -->
    </div> <!-- end all-blog-posts -->
  </div> <!-- end container -->
</section>

<!--Batas -->

<section class="call-to-action" style="background-color: #222831; padding: 40px 0; color: white;">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-8">
        <span style="color: #f68b1e; font-weight: 600; font-size: 18px;">Temukan Mobil Impian Anda – Kontak Kami Hari Ini!</span>
        <h4 style="font-weight: 700; font-size: 28px; margin-top: 10px;"></h4>
      </div>
      <div class="col-lg-4 text-lg-right mt-3 mt-lg-0">
        <a href="https://wa.me/6285774331504" target="_blank" style="
          background-color: #f68b1e;
          color: white;
          padding: 12px 25px;
          text-transform: uppercase;
          font-weight: 700;
          border-radius: 3px;
          text-decoration: none;
          display: inline-block;
          transition: background-color 0.3s ease;
        " onmouseover="this.style.backgroundColor='#e07b13'" onmouseout="this.style.backgroundColor='#f68b1e'">
          Contact Us
        </a>
      </div>
    </div>
  </div>
</section>
<!--Batas-->

<section class="blog-posts grid-system py-5">
  <div class="container">
    <div class="all-blog-posts">
      <h2 class="text-center mb-4">Tentang Kami</h2>
      <div class="row">
        <!-- Blog Post 1 -->
        <div class="col-md-4 col-sm-6 mb-4">
          <div class="blog-post border rounded shadow-sm h-100 d-flex flex-column">
            <div class="blog-thumb">
              <img src="<?= base_url('assets/assets_shop') ?>/images/1.jpg" alt="Blog 1" class="img-fluid rounded-top" style="height: 200px; object-fit: cover; width: 100%;">
            </div>
            <div class="down-content p-3 flex-grow-1 d-flex flex-column">
              <a href="blog-details.html" class="mb-3"><h4 class="font-weight-bold">Sewa Mobil Mewah & Sport</h4></a>
              <p class="text-muted flex-grow-1">Rasakan sensasi berkendara luar biasa dengan koleksi mobil sport dan premium kami. Cocok untuk acara istimewa, sesi foto, atau sekadar memanjakan diri dengan kecepatan dan kemewahan.
              Nikmati momen tak terlupakan dengan performa terbaik di kelasnya.

              </p>
            </div>
          </div>
        </div>

        <!-- Blog Post 2 -->
        <div class="col-md-4 col-sm-6 mb-4">
          <div class="blog-post border rounded shadow-sm h-100 d-flex flex-column">
            <div class="blog-thumb">
              <img src="<?= base_url('assets/assets_shop') ?>/images/blog-2-720x480.jpg" alt="Blog 2" class="img-fluid rounded-top" style="height: 200px; object-fit: cover; width: 100%;">
            </div>
            <div class="down-content p-3 flex-grow-1 d-flex flex-column">
              <a href="blog-details.html" class="mb-3"><h4 class="font-weight-bold">Armada Lengkap & Terawat</h4></a>
              <p class="text-muted flex-grow-1">Kami menyediakan berbagai jenis mobil—dari city car, SUV, hingga MPV keluarga—yang selalu dalam kondisi prima. Setiap unit kami rawat secara rutin demi keamanan dan kenyamanan Anda.
              Pilih kendaraan sesuai kebutuhan, dan biarkan kami urus sisanya.</p>
            </div>
          </div>
        </div>

        <!-- Blog Post 3 -->
        <div class="col-md-4 col-sm-6 mb-4">
          <div class="blog-post border rounded shadow-sm h-100 d-flex flex-column">
            <div class="blog-thumb">
              <img src="<?= base_url('assets/assets_shop') ?>/images/blog-3-720x480.jpg" alt="Blog 3" class="img-fluid rounded-top" style="height: 200px; object-fit: cover; width: 100%;">
            </div>
            <div class="down-content p-3 flex-grow-1 d-flex flex-column">
              <a href="blog-details.html" class="mb-3"><h4 class="font-weight-bold">Sewa Mobil untuk Liburan</h4></a>
              <p class="text-muted flex-grow-1">Jelajahi destinasi favorit Anda dengan mobil nyaman dan siap jalan. Kami hadir untuk menemani setiap petualangan, dari wisata alam, city tour, hingga road trip bersama keluarga.
Liburan jadi lebih seru, tanpa ribet, dan penuh kebebasan berkendara.</p>
            </div>
          </div>
        </div>
      </div> <!-- end row -->
    </div> <!-- end all-blog-posts -->
  </div> <!-- end container -->
</section>

<!--Batas-->

<div class="blog-posts">
  <div class="container">
    <div class="sidebar-item comments">
        <h2 class="text-center">Testimonials</h2>
      <br>
      <br>
      <div class="content">
        <ul>
          <li>
            <div class="author-thumb">
              <img src="<?= base_url('assets/assets_shop') ?>/images/comment-author-01.jpg" alt="">
            </div>
            <div class="right-content">
              <h4>John Doe<span>10.07.2020</span></h4>
              <p>Fusce ornare mollis eros. Duis et diam vitae justo fringilla condimentum eu quis leo. Vestibulum id turpis porttitor sapien facilisis scelerisque. Curabitur a nisl eu lacus convallis eleifend posuere id tellus.</p>
            </div>
          </li>
          <li>
            <div class="author-thumb">
              <img src="<?= base_url('assets/assets_shop') ?>/images/comment-author-02.jpg" alt="">
            </div>
            <div class="right-content">
              <h4>Jane Smith<span>10.07.2020</span></h4>
              <p>Nullam nec pharetra nibh. Cras tortor nulla, faucibus id tincidunt in, ultrices eget ligula. Sed vitae suscipit ligula. Vestibulum id turpis volutpat, lobortis turpis ac, molestie nibh.</p>
            </div>
          </li>
          <li>
            <div class="author-thumb">
              <img src="<?= base_url('assets/assets_shop') ?>/images/comment-author-03.jpg" alt="">
            </div>
            <div class="right-content">
              <h4>Kate Blue<span>10.07.2020</span></h4>
              <p>Nullam nec pharetra nibh. Cras tortor nulla, faucibus id tincidunt in, ultrices eget ligula. Sed vitae suscipit ligula. Vestibulum id turpis volutpat, lobortis turpis ac, molestie nibh.</p>
            </div>
          </li>
        </ul>
      </div>

      <br>
      <br>
    
      <div class="row justify-content-md-center">
        <div class="col-md-3">
          <div class="main-button">
            <a href="testimonials.html">Read More</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<div style="height: 180px;"></div>