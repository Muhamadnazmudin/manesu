<div class="container-fluid">

<h3>Tambah Klasifikasi</h3>

<form method="post" action="<?= base_url('klasifikasi/simpan') ?>">

    <div class="form-group">
        <label>Kode</label>
        <input type="text" name="kode" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Nama</label>
        <input type="text" name="nama" class="form-control" required>
    </div>

    <div class="form-group">
        <label>Uraian</label>
        <textarea name="uraian" class="form-control"></textarea>
    </div>

    <button class="btn btn-success">Simpan</button>
    <a href="<?= base_url('klasifikasi') ?>" class="btn btn-secondary">Kembali</a>

</form>

</div>