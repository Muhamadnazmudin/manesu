<div class="container-fluid">

<h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

<!-- 🔥 FILTER TAHUN -->
<form method="get" class="mb-3">
    <select name="tahun" class="form-control w-auto d-inline" onchange="this.form.submit()">
        <?php for($i=date('Y'); $i>=2020; $i--): ?>
            <option value="<?= $i ?>" <?= ($tahun==$i?'selected':'') ?>>
                <?= $i ?>
            </option>
        <?php endfor; ?>
    </select>
</form>

<div class="card shadow mb-4">
<div class="card-body">

<div class="table-responsive">
<table class="table table-bordered table-hover">

<thead>
<tr>
    <th>No</th>
    <th>Jenis</th>
    <th>No Surat</th>
    <th>Asal/Tujuan</th>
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

        <!-- 🔥 JENIS -->
        <td>
            <?php if($d->jenis == 'masuk'): ?>
                <span class="badge badge-primary">Masuk</span>
            <?php else: ?>
                <span class="badge badge-success">Keluar</span>
            <?php endif; ?>
        </td>

        <td><?= $d->no_surat ?></td>
        <td><?= $d->asal_tujuan ?></td>

        <!-- 🔥 KLASIFIKASI -->
        <td>
            <span class="badge badge-info">
                <?= $d->kode ?>
            </span><br>
            <?= isset($d->kode) ? $d->nama : '-' ?>
        </td>

        <td><?= $d->tgl_surat ?></td>
        <td><?= $d->tgl_diterima ?></td>

        <!-- 🔥 AKSI -->
        <td class="text-center">
            <div class="d-flex justify-content-center">

                <?php if($d->jenis == 'masuk'): ?>
                    <a href="<?= base_url('surat_masuk/detail/'.$d->id_surat) ?>" 
                       class="text-info mr-2" title="Detail">
                        <i class="fas fa-eye"></i>
                    </a>
                <?php else: ?>
                    <a href="<?= base_url('surat_keluar/detail/'.$d->id_surat) ?>" 
                       class="text-info mr-2" title="Detail">
                        <i class="fas fa-eye"></i>
                    </a>
                <?php endif; ?>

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