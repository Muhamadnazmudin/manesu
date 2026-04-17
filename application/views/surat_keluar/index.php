<div class="container-fluid">

<h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

<div class="d-flex flex-wrap align-items-center justify-content-between mb-3">

    <!-- KIRI -->
    <div>
        <a href="<?= site_url('surat_keluar/tambah') ?>" class="btn btn-primary mr-2">
            <i class="fas fa-plus"></i> Tambah
        </a>

        <a href="<?= site_url('surat_keluar/download_template') ?>" 
           class="btn btn-success">
           <i class="fas fa-download"></i> Template
        </a>
    </div>

    <!-- KANAN -->
    <form action="<?= site_url('surat_keluar/import_excel') ?>" 
          method="post" 
          enctype="multipart/form-data" 
          class="d-flex align-items-center">

        <input type="file" name="file" required 
               class="form-control mr-2" style="max-width:200px;">

        <button type="submit" class="btn btn-success">
            <i class="fas fa-file-import"></i> Import
        </button>
    </form>

</div>
<div class="card shadow mb-4">
<div class="card-body">

<div class="table-responsive">
<table class="table table-bordered table-hover">

<thead>
<tr>
    <th>No Urut Surat</th>
    <th>No Surat</th>
    <th>Klasifikasi</th>
    <th>Tujuan</th>
    <th>Tanggal</th>
    <th>File</th>
    <th class="text-center">Aksi</th>
</tr>
</thead>

<tbody>
<?php if(!empty($data)): ?>
    <?php foreach($data as $row): ?>
<tr>
    <td><?= $row->no_agenda ?></td>

        <td><?= $row->no_surat ?></td>

        <!-- 🔥 KLASIFIKASI -->
        <td>
            <span class="badge badge-primary">
                <?= $row->kode ?>
            </span><br>
            <small><?= $row->nama ?></small>
        </td>

        <td><?= $row->tujuan ?></td>

        <td><?= $row->tgl_surat ?></td>

        <td>
            <?php if($row->file): ?>
                <a href="<?= base_url('uploads/surat_keluar/'.$row->file) ?>" 
                   target="_blank" 
                   class="btn btn-sm btn-info">
                    <i class="fas fa-file"></i>
                </a>
            <?php else: ?>
                -
            <?php endif; ?>
        </td>

        <!-- 🔥 AKSI ICON -->
        <td class="text-center">
            <div class="d-flex justify-content-center">

                <a href="<?= site_url('surat_keluar/detail/'.$row->id_surat) ?>" 
                   class="btn btn-info btn-sm mr-1" title="Detail">
                    <i class="fas fa-eye"></i>
                </a>

                <a href="<?= site_url('surat_keluar/edit/'.$row->id_surat) ?>" 
                   class="btn btn-warning btn-sm mr-1" title="Edit">
                    <i class="fas fa-edit"></i>
                </a>

                <a href="<?= site_url('surat_keluar/hapus/'.$row->id_surat) ?>" 
                   class="btn btn-danger btn-sm" 
                   onclick="return confirm('Yakin?')" title="Hapus">
                    <i class="fas fa-trash"></i>
                </a>

            </div>
        </td>

    </tr>
    <?php endforeach; ?>
<?php else: ?>
<tr>
    <td colspan="7" class="text-center">Data kosong</td>
</tr>
<?php endif; ?>
</tbody>

</table>
<div class="mt-3">
    <?= $pagination ?>
</div>
</div>

</div>
</div>

</div>