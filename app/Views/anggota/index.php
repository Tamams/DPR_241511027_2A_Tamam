<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Data Anggota DPR</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">

<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<h3>Data Anggota DPR</h3>

<form method="get" class="d-flex mb-3" style="gap:10px;">
  <input type="text" name="q" class="form-control" placeholder="Cari ID, nama, atau jabatan..."
         value="<?= esc($keyword ?? '') ?>">
  <button class="btn btn-outline-primary" type="submit">Cari</button>
  <a href="<?= site_url('anggota') ?>" class="btn btn-outline-secondary">Reset</a>
  <a href="<?= site_url('anggota/add') ?>" class="btn btn-success">Tambah</a>
  <a href="<?= site_url('logout') ?>" class="btn btn-danger">Logout</a>
</form>

<table class="table table-bordered table-striped">
  <thead class="table-light">
    <tr>
      <th>ID</th>
      <th>Nama Lengkap</th>
      <th>Jabatan</th>
      <th>Status</th>
      <th>Jumlah Anak</th>
      <th>Aksi</th>
    </tr>
  </thead>
  <tbody>
    <?php foreach ($anggota as $a): ?>
    <tr>
      <td><?= $a['id_anggota'] ?></td>
      <td><?= trim($a['gelar_depan'].' '.$a['nama_depan'].' '.$a['nama_belakang'].' '.$a['gelar_belakang']) ?></td>
      <td><?= $a['jabatan'] ?></td>
      <td><?= $a['status_pernikahan'] ?></td>
      <td><?= $a['jumlah_anak'] ?></td>
      <td>
        <a href="<?= site_url('anggota/edit/'.$a['id_anggota']) ?>" class="btn btn-sm btn-warning">Edit</a>
        <a href="<?= site_url('anggota/delete/'.$a['id_anggota']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
      </td>
    </tr>
    <?php endforeach; ?>
  </tbody>
</table>

</body>
<?= $this->endSection() ?>

</html>
