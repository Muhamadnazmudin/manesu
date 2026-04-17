<div class="container-fluid">

<h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

<div class="d-flex mb-3">

    <a href="<?= base_url('surat_masuk/tambah') ?>" class="btn btn-primary mr-2">
        + Tambah
    </a>

    <!-- 🔥 FORM IMPORT -->
    <form action="<?= base_url('surat_masuk/import_excel') ?>" method="post" enctype="multipart/form-data" class="mr-2">
        <div class="input-group">
            <input type="file" name="file" class="form-control" required accept=".xls,.xlsx">
            <div class="input-group-append">
                <button class="btn btn-success btn-sm" type="submit">
    <i class="fas fa-upload"></i> Import
</button>
            </div>
        </div>
    </form>

    <!-- 🔥 DOWNLOAD TEMPLATE -->
    <a href="<?= base_url('surat_masuk/download_template') ?>" class="btn btn-info">
        <i class="fas fa-download"></i> Template
    </a>
</div>
<?php if($this->session->flashdata('success')): ?>
    <div class="alert alert-success">
        <?= $this->session->flashdata('success') ?>
    </div>
<?php endif; ?>

<?php if($this->session->flashdata('error')): ?>
    <div class="alert alert-danger">
        <?= $this->session->flashdata('error') ?>
    </div>
<?php endif; ?>
<div class="card shadow mb-4">
<div class="card-body">

<div class="table-responsive">
<table class="table table-bordered table-hover">

<thead>
<tr>
    <th>No</th>
    <!-- <th>No Agenda</th> -->
    <th>No Surat</th>
    <th>Asal</th>
    <th>Klasifikasi</th>
    <th>Tgl Surat</th>
    <th>Tgl Diterima</th>
    <th class="text-center">Aksi</th>
</tr>
</thead>

<tbody>

<?php if(!empty($data)): ?>
    <?php $no=1; foreach($data as $d): ?>
    <tr>

        <td><?= $no++ ?></td>
        <!-- <td><?= $d->no_agenda ?></td> -->
        <td><?= $d->no_surat ?></td>
        <td><?= $d->asal_surat ?></td>

        <!-- 🔥 KLASIFIKASI -->
        <td>
            <span class="badge badge-primary">
                <?= $d->kode ?>
            </span><br>
            <small><?= isset($d->nama) ? $d->nama : '' ?></small>
        </td>

        <td><?= $d->tgl_surat ?></td>
        <td><?= $d->tgl_diterima ?></td>

        <!-- 🔥 AKSI -->
        <td class="text-center">
            <div class="d-flex justify-content-center">

                <a href="<?= base_url('surat_masuk/detail/'.$d->id_surat) ?>" 
                   class="text-info mr-2" title="Detail">
                    <i class="fas fa-eye"></i>
                </a>

                <a href="<?= base_url('surat_masuk/edit/'.$d->id_surat) ?>" 
                   class="text-warning mr-2" title="Edit">
                    <i class="fas fa-edit"></i>
                </a>

                <a href="<?= base_url('surat_masuk/hapus/'.$d->id_surat) ?>" 
                   class="text-danger" 
                   onclick="return confirm('Yakin?')" title="Hapus">
                    <i class="fas fa-trash"></i>
                </a>

            </div>
        </td>

    </tr>
    <?php endforeach; ?>

<?php else: ?>

<tr>
    <td colspan="8" class="text-center">Data kosong</td>
</tr>

<?php endif; ?>

</tbody>

</table>
</div>

</div>
</div>

</div>