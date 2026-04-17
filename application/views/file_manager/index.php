<div class="container-fluid">

<h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

<div class="card shadow">
<div class="card-body">

<div class="table-responsive">
<table class="table table-bordered table-hover">

<thead class="thead-dark">
<tr>
    <th width="5%">No</th>
    <th>No Surat</th>
    <th width="20%">File PDF</th>
</tr>
</thead>

<tbody>

<?php if(!empty($files)): ?>
    <?php $no = 1; foreach($files as $f): ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= $f->no_surat ?></td>
        <td class="text-center">
            <a href="<?= base_url('uploads/'.$f->folder.'/'.$f->file) ?>" 
               target="_blank" 
               class="btn btn-sm btn-primary">
               Lihat PDF
            </a>
        </td>
    </tr>
    <?php endforeach; ?>
<?php else: ?>
    <tr>
        <td colspan="3" class="text-center text-muted">
            Tidak ada file tersedia
        </td>
    </tr>
<?php endif; ?>

</tbody>

</table>
</div>

</div>
</div>

</div>