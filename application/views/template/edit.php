<div class="container-fluid">

<h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

<div class="card shadow">
<div class="card-body">

<form method="post" action="<?= site_url('template/update/'.$row->id_template) ?>" enctype="multipart/form-data">

<div class="form-group">
    <label>Nama Template</label>
    <input type="text" name="nama_template" 
           value="<?= $row->nama_template ?>" 
           class="form-control" required>
</div>

<div class="form-group">
    <label>File Lama</label><br>
    <?= $row->file_template ?>
</div>

<div class="form-group">
    <label>Ganti File (opsional)</label>
    <input type="file" name="file_template" class="form-control">
</div>

<button type="submit" class="btn btn-primary">
    <i class="fa fa-save"></i> Update
</button>

<a href="<?= site_url('template') ?>" class="btn btn-secondary">
    Kembali
</a>

</form>

</div>
</div>

</div>