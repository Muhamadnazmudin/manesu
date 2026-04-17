<div class="container-fluid">

<h3>Edit Klasifikasi</h3>

<form method="post" action="<?= base_url('klasifikasi/update') ?>">

    <input type="hidden" name="id" value="<?= $row->id_klasifikasi ?>">

    <div class="form-group">
        <label>Kode</label>
        <input type="text" name="kode" value="<?= $row->kode ?>" class="form-control">
    </div>

    <div class="form-group">
        <label>Nama</label>
        <input type="text" name="nama" value="<?= $row->nama ?>" class="form-control">
    </div>

    <div class="form-group">
        <label>Uraian</label>
        <textarea name="uraian" class="form-control"><?= $row->uraian ?></textarea>
    </div>

    <button class="btn btn-success">Update</button>
    <a href="<?= base_url('klasifikasi') ?>" class="btn btn-secondary">Kembali</a>

</form>

</div>