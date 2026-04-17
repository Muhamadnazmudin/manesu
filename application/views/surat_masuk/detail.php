<div class="container-fluid">

<h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

<a href="<?= base_url('surat_masuk') ?>" class="btn btn-secondary mb-3">
    ← Kembali
</a>

<?php if($row): ?>

<div class="card shadow">
<div class="card-body">

<div class="row">

    <!-- KIRI -->
    <div class="col-md-6">

        <table class="table table-bordered">

        <tr>
            <th width="40%">No Agenda</th>
            <td><?= $row->no_agenda ?></td>
        </tr>

        <tr>
            <th>No Surat</th>
            <td><?= $row->no_surat ?></td>
        </tr>

        <tr>
            <th>Asal Surat</th>
            <td><?= $row->asal_surat ?></td>
        </tr>

        <tr>
            <th>Klasifikasi</th>
            <td>
                <span class="badge badge-primary"><?= $row->kode ?></span><br>
                <small><?= isset($row->nama) ? $row->nama : '' ?></small>
            </td>
        </tr>

        <tr>
            <th>Tanggal Surat</th>
            <td><?= $row->tgl_surat ?></td>
        </tr>

        <tr>
            <th>Tanggal Diterima</th>
            <td><?= $row->tgl_diterima ?></td>
        </tr>

        </table>

    </div>

    <!-- KANAN -->
    <div class="col-md-6">

        <table class="table table-bordered">

        <tr>
            <th width="40%">Isi Ringkasan</th>
            <td><?= nl2br($row->isi_ringkas) ?></td>
        </tr>

        <tr>
            <th>Keterangan</th>
            <td><?= $row->keterangan ? $row->keterangan : '-' ?></td>
        </tr>

        <tr>
            <th>File</th>
            <td>
                <?php if($row->file): ?>
                    <a href="<?= base_url('uploads/surat_masuk/'.$row->file) ?>" 
                       target="_blank" 
                       class="btn btn-info btn-sm mb-2">
                        <i class="fas fa-eye"></i> Lihat File
                    </a>

                    <iframe src="<?= base_url('uploads/surat_masuk/'.$row->file) ?>" 
                            width="100%" height="300"></iframe>
                <?php else: ?>
                    Tidak ada file
                <?php endif; ?>
            </td>
        </tr>

        </table>

    </div>

</div>

</div>
</div>

<?php else: ?>
<div class="alert alert-danger">Data tidak ditemukan</div>
<?php endif; ?>

</div>