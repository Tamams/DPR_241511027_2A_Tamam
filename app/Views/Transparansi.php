<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Transparansi Gaji Anggota DPR</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">

<h3>Transparansi Gaji Anggota DPR</h3>
<p class="text-muted">Halaman ini menampilkan daftar anggota DPR dan total take home pay mereka.</p>

<a href="<?= site_url('logout') ?>" class="btn btn-secondary mb-3">Logout</a>

<table class="table table-striped table-bordered">
  <thead class="table-light">
    <tr>
      <th>ID</th>
      <th>Nama Lengkap</th>
      <th>Jabatan</th>
      <th>Status</th>
      <th>Total Gaji (Rp)</th>
      <th>Detail</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($anggota as $a): ?>
      <?php
        // hitung total gaji langsung di view (karena public read-only)
        $db = \Config\Database::connect();
        $rows = $db->query("
          SELECT nominal 
          FROM komponen_gaji 
          JOIN penggajian USING(id_komponen_gaji)
          WHERE id_anggota = ?
        ", [$a['id_anggota']])->getResultArray();
        $total = 0;
        foreach ($rows as $r) $total += $r['nominal'];
      ?>
      <tr>
        <td><?= $a['id_anggota'] ?></td>
        <td><?= esc(trim($a['gelar_depan'].' '.$a['nama_depan'].' '.$a['nama_belakang'].' '.$a['gelar_belakang'])) ?></td>
        <td><?= esc($a['jabatan']) ?></td>
        <td><?= esc($a['status_pernikahan']) ?></td>
        <td><?= number_format($total, 0, ',', '.') ?></td>
        <td><a href="<?= site_url('transparansi/detail/'.$a['id_anggota']) ?>" class="btn btn-info btn-sm">Lihat Detail</a></td>
      </tr>
    <?php endforeach; ?>
  </tbody>
</table>

</body>
</html>
