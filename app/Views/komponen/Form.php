<?= $this->extend('layout') ?>
<?= $this->section('content') ?>

<h3><?= isset($k) ? 'Edit Komponen Gaji' : 'Tambah Komponen Gaji' ?></h3>

<form method="post" 
      action="<?= isset($k) ? site_url('komponen/update/'.$k['id_komponen_gaji']) : site_url('komponen/save') ?>">

  <div class="mb-3">
    <label>ID Komponen Gaji</label>
    <input type="number" name="id_komponen_gaji" class="form-control"
           value="<?= $k['id_komponen_gaji'] ?? '' ?>" 
           <?= isset($k) ? 'readonly' : 'required' ?>>
  </div>

  <div class="mb-3">
    <label>Nama Komponen</label>
    <input type="text" name="nama_komponen" class="form-control"
           value="<?= $k['nama_komponen'] ?? '' ?>" required>
  </div>

  <div class="mb-3">
    <label>Kategori</label>
    <select name="kategori" class="form-select" required>
      <option value="">Pilih...</option>
      <option <?= (isset($k) && $k['kategori']=='Gaji Pokok')?'selected':'' ?>>Gaji Pokok</option>
      <option <?= (isset($k) && $k['kategori']=='Tunjangan Melekat')?'selected':'' ?>>Tunjangan Melekat</option>
      <option <?= (isset($k) && $k['kategori']=='Tunjangan Lain')?'selected':'' ?>>Tunjangan Lain</option>
    </select>
  </div>

  <div class="mb-3">
    <label>Jabatan</label>
    <select name="jabatan" class="form-select" required>
      <option value="">Pilih...</option>
      <option <?= (isset($k) && $k['jabatan']=='Ketua')?'selected':'' ?>>Ketua</option>
      <option <?= (isset($k) && $k['jabatan']=='Wakil Ketua')?'selected':'' ?>>Wakil Ketua</option>
      <option <?= (isset($k) && $k['jabatan']=='Anggota')?'selected':'' ?>>Anggota</option>
      <option <?= (isset($k) && $k['jabatan']=='Semua')?'selected':'' ?>>Semua</option>
    </select>
  </div>

  <div class="mb-3">
    <label>Nominal</label>
    <input type="number" name="nominal" class="form-control"
           value="<?= $k['nominal'] ?? '' ?>" required>
  </div>

  <div class="mb-3">
    <label>Satuan</label>
    <select name="satuan" class="form-select" required>
      <option value="">Pilih...</option>
      <option <?= (isset($k) && $k['satuan']=='Bulan')?'selected':'' ?>>Bulan</option>
      <option <?= (isset($k) && $k['satuan']=='Hari')?'selected':'' ?>>Hari</option>
      <option <?= (isset($k) && $k['satuan']=='Periode')?'selected':'' ?>>Periode</option>
    </select>
  </div>

  <button class="btn btn-success">Simpan</button>
  <a href="<?= site_url('komponen') ?>" class="btn btn-secondary">Batal</a>
</form>

<?= $this->endSection() ?>
