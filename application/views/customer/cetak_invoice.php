<link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">

<div class="container mt-5">
  <div class="card shadow border-primary">
    <div class="card-header bg-primary text-white text-center">
      <h4 class="mb-0">INVOICE PEMBAYARAN</h4>
    </div>
    <div class="card-body">
      <table class="table table-sm table-bordered">
        <tbody>
          <?php foreach($transaksi as $tr): ?>
          <tr>
            <th width="40%">Nama Customer</th>
            <td><?= $tr->nama; ?></td>
          </tr>
          <tr>
            <th>Merek Mobil</th>
            <td><?= $tr->merek; ?></td>
          </tr>
          <tr>
            <th>Tanggal Rental</th>
            <td><?= date('d/m/Y', strtotime($tr->tgl_rental)); ?></td>
          </tr>
          <tr>
            <th>Tanggal Kembali</th>
            <td><?= date('d/m/Y', strtotime($tr->tgl_kembali)); ?></td>
          </tr>
          <tr>
            <th>Biaya Sewa Perhari</th>
            <td>Rp.<?= number_format($tr->harga, 0, ',', '.'); ?>,-</td>
          </tr>
          <?php 
            $x = strtotime($tr->tgl_kembali);
            $y = strtotime($tr->tgl_rental);
            $jmlHari = abs(($x - $y)/(60*60*24));
          ?>
          <tr>
            <th>Jumlah Hari Sewa</th>
            <td><?= $jmlHari; ?> Hari</td>
          </tr>
          <tr>
            <th>Status Pembayaran</th>
            <td>
              <?php if($tr->status_pembayaran == '0'): ?>
                <span class="badge badge-danger">Belum Lunas</span>
              <?php else: ?>
                <span class="badge badge-success">Lunas</span>
              <?php endif; ?>
            </td>
          </tr>
          <tr class="bg-danger text-white font-weight-bold">
            <th>JUMLAH PEMBAYARAN</th>
            <td>Rp.<?= number_format($tr->harga * $jmlHari, 0, ',', '.'); ?>,-</td>
          </tr>
          <tr>
            <th>Rekening Pembayaran</th>
            <td>
              <ul class="mb-0 pl-3">
                <li>Bank Mandiri 1212423344</li>
                <li>Bank BCA 645623534</li>
                <li>Bank BNI 56435645</li>
              </ul>
            </td>
          </tr>
          <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>

<script>
  window.print();
</script>
