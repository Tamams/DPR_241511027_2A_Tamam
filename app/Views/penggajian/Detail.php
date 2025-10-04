<!DOCTYPE html>
<html>
<head>
  <title>Detail Gaji</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">
<h3>Rincian Penggajian</h3>
<table class="table table-striped">
<thead><tr><th>Komponen</th><th>Kategori</th><th>Jabatan</th><th>Nominal</th></tr></thead>
<tbody>
<?php foreach($komponen as $k): ?>
<tr>
  <td><?= $k['nama_komponen'] ?></td>
  <td><?= $k['kategori'] ?></td>
  <td><?= $k['jabatan'] ?></td>
  <td>Rp<?= number_format($k['nominal'],0,',','.') ?></td>
</tr>
<?php endforeach; ?>
</tbody>
<tfoot><tr><th colspan="3">Total Take Home Pay</th><th>Rp<?= number_format($total,0,',','.') ?></th></tr></tfoot>
</table>
<a href="<?= site_url('dashboard') ?>" class="btn btn-secondary">Kembali</a>
</body>
</html>
