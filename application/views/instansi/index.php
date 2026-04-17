<div class="container-fluid">

<h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

<div class="card shadow">
<div class="card-body">

<form method="post" action="<?= site_url('instansi/save') ?>" enctype="multipart/form-data">

<div class="row">

    <div class="col-md-6">

        <div class="form-group">
            <label>Nama Instansi</label>
            <input type="text" name="nama" class="form-control"
                value="<?= $row->nama ?? '' ?>">
        </div>

        <div class="form-group">
            <label>Institusi</label>
            <input type="text" name="institusi" class="form-control"
                value="<?= $row->institusi ?? '' ?>">
        </div>

        <div class="form-group">
            <label>Status</label>
            <input type="text" name="status" class="form-control"
                value="<?= $row->status ?? '' ?>">
        </div>

        <div class="form-group">
            <label>Alamat</label>
            <textarea name="alamat" class="form-control"><?= $row->alamat ?? '' ?></textarea>
        </div>

    </div>

    <div class="col-md-6">

        <div class="form-group">
            <label>Kepala Instansi</label>
            <input type="text" name="kepsek" class="form-control"
                value="<?= $row->kepsek ?? '' ?>">
        </div>

        <div class="form-group">
            <label>NIP</label>
            <input type="text" name="nip" class="form-control"
                value="<?= $row->nip ?? '' ?>">
        </div>

        <div class="form-group">
            <label>Website</label>
            <input type="text" name="website" class="form-control"
                value="<?= $row->website ?? '' ?>">
        </div>

        <div class="form-group">
            <label>Email</label>
            <input type="email" name="email" class="form-control"
                value="<?= $row->email ?? '' ?>">
        </div>

        <div class="form-group">
            <label>Logo</label>
            <input type="file" name="logo" class="form-control">
        </div>

        <?php if (!empty($row->logo)) : ?>
            <img src="<?= base_url('uploads/logo/'.$row->logo) ?>" width="100">
        <?php endif; ?>

    </div>

</div>

<button type="submit" class="btn btn-primary mt-3">
    Simpan
</button>

</form>

</div>
</div>

</div>