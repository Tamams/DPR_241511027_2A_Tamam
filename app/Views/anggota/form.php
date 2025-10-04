<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title><?= isset($a) ? 'Edit' : 'Tambah' ?> Anggota DPR</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="container py-4">

<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<h3><?= isset($a) ? 'Edit' : 'Tambah' ?> Data Anggota DPR</h3>

<form method="post" action="<?= isset($a) ? site_url('anggota/update/'.$a['id_anggota']) : site_url('anggota/save') ?>">

    <div class="mb-3">
        <label>ID Anggota</label>
        <input type="number" name="id_anggota" class="form-control"
                value="<?= $a['id_anggota'] ?? '' ?>" 
                <?= isset($a) ? 'readonly' : 'required' ?>>
    </div>


  <div class="mb-3">
    <label>Nama Depan</label>
    <input type="text" name="nama_depan" class="form-control" value="<?= $a['nama_depan'] ?? '' ?>" required>
  </div>

  <div class="mb-3">
    <label>Nama Belakang</label>
    <input type="text" name="nama_belakang" class="form-control" value="<?= $a['nama_belakang'] ?? '' ?>">
  </div>

  <div class="mb-3">
    <label>Gelar Depan</label>
    <input type="text" name="gelar_depan" class="form-control" value="<?= $a['gelar_depan'] ?? '' ?>">
  </div>

  <div class="mb-3">
    <label>Gelar Belakang</label>
    <input type="text" name="gelar_belakang" class="form-control" value="<?= $a['gelar_belakang'] ?? '' ?>">
  </div>

  <div class="mb-3">
    <label>Jabatan</label>
    <select name="jabatan" class="form-select" required>
      <option value="">Pilih...</option>
      <option <?= (isset($a) && $a['jabatan']=='Ketua')?'selected':'' ?>>Ketua</option>
      <option <?= (isset($a) && $a['jabatan']=='Wakil Ketua')?'selected':'' ?>>Wakil Ketua</option>
      <option <?= (isset($a) && $a['jabatan']=='Anggota')?'selected':'' ?>>Anggota</option>
    </select>
  </div>

  <div class="mb-3">
    <label>Status Pernikahan</label>
    <select name="status_pernikahan" class="form-select" required>
      <option value="">Pilih...</option>
      <option <?= (isset($a) && $a['status_pernikahan']=='Kawin')?'selected':'' ?>>Kawin</option>
      <option <?= (isset($a) && $a['status_pernikahan']=='Belum Kawin')?'selected':'' ?>>Belum Kawin</option>
      <option <?= (isset($a) && $a['status_pernikahan']=='Cerai Hidup')?'selected':'' ?>>Cerai Hidup</option>
      <option <?= (isset($a) && $a['status_pernikahan']=='Cerai Mati')?'selected':'' ?>>Cerai Mati</option>
    </select>
  </div>

  <div class="mb-3">
    <label>Jumlah Anak</label>
    <input type="number" name="jumlah_anak" class="form-control" value="<?= $a['jumlah_anak'] ?? 0 ?>" min="0">
  </div>

  <button class="btn btn-success">Simpan</button>
  <a href="<?= site_url('anggota') ?>" class="btn btn-secondary">Batal</a>

</form>

</body>
<?= $this->endSection() ?>

</html>
