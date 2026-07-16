<div style="height: 150px;"></div> <!-- spacer supaya tidak tertutup header -->

<div class="container" style="max-width: 900px;">
  <?php if($this->session->flashdata('pesan')): ?>
    <div class="alert alert-success"><?= $this->session->flashdata('pesan') ?></div>
  <?php endif; ?>

  <!-- Tabel data profil -->
  <div class="card mb-4">
    <div class="card-header">
      Profile
    </div>
    <div class="card-body">
      <table class="table table-bordered mb-0">
        <tr>
          <th>Nama</th>
          <td><?= htmlspecialchars($customer->nama) ?></td>
        </tr>
        <tr>
          <th>Username</th>
          <td><?= htmlspecialchars($customer->username) ?></td>
        </tr>
        <tr>
          <th>Alamat</th>
          <td><?= htmlspecialchars($customer->alamat) ?></td>
        </tr>
        <tr>
          <th>Gender</th>
          <td><?= htmlspecialchars($customer->gender) ?></td>
        </tr>
        <tr>
          <th>No. Telepon</th>
          <td><?= htmlspecialchars($customer->no_telepon) ?></td>
        </tr>
        <tr>
          <th>No. KTP</th>
          <td><?= htmlspecialchars($customer->no_ktp) ?></td>
        </tr>
      </table>
    </div>
  </div>

  <!-- Row untuk dua form berdampingan -->
  <div class="row">
    <!-- Form Update Profile -->
    <div class="col-md-6">
      <div class="card mb-4">
        <div class="card-header">
          Update Profile
        </div>
        <div class="card-body">
          <form action="<?= base_url('customer/profile/update_profile') ?>" method="post">
            <div class="form-group">
              <label>Nama</label>
              <input type="text" name="nama" class="form-control" value="<?= set_value('nama', $customer->nama) ?>">
              <?= form_error('nama', '<small class="text-danger">', '</small>') ?>
            </div>
            <div class="form-group">
              <label>Username</label>
              <input type="text" name="username" class="form-control" value="<?= set_value('username', $customer->username) ?>">
              <?= form_error('username', '<small class="text-danger">', '</small>') ?>
            </div>
            <div class="form-group">
              <label>No. KTP</label>
              <input type="text" name="no_ktp" class="form-control" value="<?= set_value('no_ktp', $customer->no_ktp) ?>">
              <?= form_error('no_ktp', '<small class="text-danger">', '</small>') ?>
            </div>
            <div class="form-group">
              <label>Alamat</label>
              <input type="text" name="alamat" class="form-control" value="<?= set_value('alamat', $customer->alamat) ?>">
              <?= form_error('alamat', '<small class="text-danger">', '</small>') ?>
            </div>
            <div class="form-group">
              <label>Gender</label>
              <select name="gender" class="form-control">
                <option value="Laki-laki" <?= set_select('gender', 'Laki-laki', ($customer->gender == 'Laki-laki')) ?>>Laki-laki</option>
                <option value="Perempuan" <?= set_select('gender', 'Perempuan', ($customer->gender == 'Perempuan')) ?>>Perempuan</option>
              </select>
              <?= form_error('gender', '<small class="text-danger">', '</small>') ?>
            </div>
            <div class="form-group">
              <label>No. Telepon</label>
              <input type="text" name="no_telepon" class="form-control" value="<?= set_value('no_telepon', $customer->no_telepon) ?>">
              <?= form_error('no_telepon', '<small class="text-danger">', '</small>') ?>
            </div>
            <button type="submit" class="btn btn-primary">Update Profile</button>
          </form>
        </div>
      </div>
    </div>

    <!-- Form Ganti Password -->
    <div class="col-md-6">
      <div class="card mb-4">
        <div class="card-header">
          Ganti Password
        </div>
        <div class="card-body">
          <form action="<?= base_url('customer/profile/change_password') ?>" method="post">
            <div class="form-group">
              <label>Password Lama</label>
              <input type="password" name="password_lama" class="form-control">
              <?= form_error('password_lama', '<small class="text-danger">', '</small>') ?>
            </div>
            <div class="form-group">
              <label>Password Baru</label>
              <input type="password" name="password_baru" class="form-control">
              <?= form_error('password_baru', '<small class="text-danger">', '</small>') ?>
            </div>
            <div class="form-group">
              <label>Konfirmasi Password</label>
              <input type="password" name="konfirmasi_password" class="form-control">
              <?= form_error('konfirmasi_password', '<small class="text-danger">', '</small>') ?>
            </div>
            <button type="submit" class="btn btn-warning">Ganti Password</button>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<div style="height: 180px;"></div> <!-- spacer bawah, opsional -->
