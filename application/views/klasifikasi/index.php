<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800">Klasifikasi Surat</h1>

    <a href="<?= base_url('klasifikasi/tambah') ?>" class="btn btn-primary mb-3">
        + Tambah
    </a>

    <?php if($this->session->flashdata('success')): ?>
        <div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
    <?php endif; ?>

    <table class="table table-bordered">
        <tr>
            <th>No</th>
            <th>Kode</th>
            <th>Nama</th>
            <th>Uraian</th>
            <th>Aksi</th>
        </tr>

        <?php $no=1; foreach($data as $d): ?>
        <tr>
            <td><?= $no++ ?></td>
            <td><?= $d->kode ?></td>
            <td><?= $d->nama ?></td>
            <td><?= $d->uraian ?></td>
            <td>
                <a href="<?= base_url('klasifikasi/edit/'.$d->id_klasifikasi) ?>" class="btn btn-warning btn-sm">Edit</a>
                <a href="<?= base_url('klasifikasi/hapus/'.$d->id_klasifikasi) ?>" 
                   class="btn btn-danger btn-sm"
                   onclick="return confirm('Hapus data?')">Hapus</a>
            </td>
        </tr>
        <?php endforeach; ?>

    </table>

</div>