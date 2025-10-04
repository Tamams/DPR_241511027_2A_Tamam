<h2>Edit Data Penggajian</h2>
<form action="<?= base_url('penggajian/update/'.$penggajian['id']) ?>" method="post">
    <div class="form-group">
        <label>ID Anggota</label>
        <select name="id_anggota" class="form-control">
            <?php foreach($anggota as $a): ?>
                <option value="<?= $a['id_anggota'] ?>" <?= $a['id_anggota']==$penggajian['id_anggota']?'selected':'' ?>>
                    <?= $a['nama_depan'].' '.$a['nama_belakang'] ?> (<?= $a['jabatan'] ?>)
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <div class="form-group">
        <label>Komponen Gaji</label>
        <select name="id_komponen_gaji" class="form-control">
            <?php foreach($komponen as $k): ?>
                <option value="<?= $k['id_komponen_gaji'] ?>" <?= $k['id_komponen_gaji']==$penggajian['id_komponen_gaji']?'selected':'' ?>>
                    <?= $k['nama_komponen'] ?> - Rp<?= number_format($k['nominal'],0,',','.') ?>
                </option>
            <?php endforeach; ?>
        </select>
    </div>

    <button type="submit" class="btn btn-warning">Update</button>
</form>
