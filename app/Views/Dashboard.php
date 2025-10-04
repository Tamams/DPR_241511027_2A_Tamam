<!DOCTYPE html>
<html>
<head><title>Dashboard</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-5">
<h3>Dashboard - Halo, <?= session('user')['username'] ?></h3>
<a href="<?= site_url('logout') ?>" class="btn btn-danger mb-3">Logout</a>
<table class="table table-bordered">
  <thead><tr><th>ID</th><th>Nama</th><th>Jabatan</th><th>Status</th><th>Anak</th><th>Detail</th></tr></thead>
  <tbody>
    <?php foreach($anggota as $a): ?>
      <tr>
        <td><?= $a['id_anggota'] ?></td>
        <td><?= $a['nama_depan'].' '.$a['nama_belakang'] ?></td>
        <td><?= $a['jabatan'] ?></td>
        <td><?= $a['status_pernikahan'] ?></td>
        <td><?= $a['jumlah_anak'] ?></td>
        <td><a href="<?= site_url('penggajian/detail/'.$a['id_anggota']) ?>" class="btn btn-sm btn-primary">Lihat</a></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>
</body>
</html>
