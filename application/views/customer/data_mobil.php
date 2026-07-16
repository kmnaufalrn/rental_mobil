<div style="height: 150px;"></div> <!-- spacer agar tidak tertutup header -->

<section class="blog-posts grid-system">
  <div class="container">
    <?= $this->session->flashdata('pesan'); ?>
    <div class="all-blog-posts">
      <div class="row">

        <?php foreach($mobil as $mb): ?>
        <div class="col-md-4 col-sm-6 mb-4">
          <div class="card h-100">
            <img src="<?= base_url('assets/upload/') . $mb->gambar ?>" class="card-img-top" alt="<?= $mb->merek ?>" style="height:220px; object-fit: cover;">
            <div class="card-body d-flex flex-column">
              <h5 class="card-title"><?= $mb->merek; ?></h5>
              <p class="text-danger font-weight-bold mb-2">Rp. <?= number_format($mb->harga,0,',','.'); ?>,- <small class="text-muted font-weight-normal">per hari</small></p>

              <div class="mb-3">
                <?php if($mb->ac == '1'){ ?>
                  <span class="badge badge-success mr-1"><i class="fa fa-check"></i> AC</span>
                <?php } else { ?>
                  <span class="badge badge-danger mr-1"><i class="fa fa-times"></i> AC</span>
                <?php } ?>

                <?php if($mb->sopir == '1'){ ?>
                  <span class="badge badge-success mr-1"><i class="fa fa-check"></i> Sopir</span>
                <?php } else { ?>
                  <span class="badge badge-danger mr-1"><i class="fa fa-times"></i> Sopir</span>
                <?php } ?>

                <?php if($mb->mp3_player == '1'){ ?>
                  <span class="badge badge-success mr-1"><i class="fa fa-check"></i> MP3 Player</span>
                <?php } else { ?>
                  <span class="badge badge-danger mr-1"><i class="fa fa-times"></i> MP3 Player</span>
                <?php } ?>

                <?php if($mb->central_lock == '1'){ ?>
                  <span class="badge badge-success"><i class="fa fa-check"></i> Central Lock</span>
                <?php } else { ?>
                  <span class="badge badge-danger"><i class="fa fa-times"></i> Central Lock</span>
                <?php } ?>
              </div>

              <div class="mt-auto d-flex justify-content-between align-items-center pt-3 border-top">
                <?php if($mb->status == "1"){ ?>
                  <span class="text-success font-weight-bold"><i class="fa fa-check-circle"></i> Available</span>
                  <a href="<?= base_url('customer/rental/tambah_rental/'.$mb->id_mobil) ?>" class="btn btn-success btn-sm">Booking now!</a>
                  <a href="<?= base_url('customer/data_mobil/detail_mobil/'.$mb->id_mobil) ?>" class="btn btn-info btn-sm">Detail</a>
                <?php } else { ?>
                  <span class="text-danger font-weight-bold"><i class="fa fa-times-circle"></i> Tidak Tersedia</span>
                  <a href="<?= base_url('customer/data_mobil/detail_mobil/'.$mb->id_mobil) ?>" class="btn btn-info btn-sm">Detail</a>
                <?php } ?>
              </div>
            </div>
          </div>
        </div>
        <?php endforeach; ?>

      </div>
    </div>
  </div>
</section>
