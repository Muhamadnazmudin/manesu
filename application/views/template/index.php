<div class="container-fluid">

<h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

<?php if($this->session->flashdata('success')): ?>
<div class="alert alert-success"><?= $this->session->flashdata('success') ?></div>
<?php endif; ?>

<?php if($this->session->flashdata('error')): ?>
<div class="alert alert-danger"><?= $this->session->flashdata('error') ?></div>
<?php endif; ?>

<a href="<?= site_url('template/create') ?>" class="btn btn-primary mb-3">
    <i class="fa fa-plus"></i> Tambah Template
</a>

<div class="card shadow">
<div class="card-body">

<div class="table-responsive">
<table class="table table-bordered table-hover">
<thead class="thead-dark">
<tr>
    <th>No</th>
    <th>Nama Template</th>
    <th>File</th>
    <th>Aksi</th>
</tr>
</thead>
<tbody>

<?php if(empty($template)): ?>
<tr>
    <td colspan="4" class="text-center">Belum ada data</td>
</tr>
<?php endif; ?>

<?php $no=1; foreach($template as $t): ?>
<tr>
    <td><?= $no++ ?></td>
    <td><?= $t->nama_template ?></td>
    <td><?= $t->file_template ?></td>
    <td>

    <a href="<?= site_url('template/lihat/'.$t->id_template) ?>" 
       class="btn btn-info btn-sm">
       <i class="fa fa-eye"></i>
    </a>

    <a href="<?= site_url('template/download/'.$t->id_template) ?>" 
       class="btn btn-success btn-sm">
       <i class="fa fa-download"></i>
    </a>

    <a href="<?= site_url('template/edit/'.$t->id_template) ?>" 
       class="btn btn-warning btn-sm">
       <i class="fa fa-edit"></i>
    </a>

    <a href="<?= site_url('template/delete/'.$t->id_template) ?>" 
       class="btn btn-danger btn-sm"
       onclick="return confirm('Hapus template ini?')">
       <i class="fa fa-trash"></i>
    </a>

</td>
</tr>
<?php endforeach; ?>

</tbody>
</table>
</div>

</div>
</div>

</div>