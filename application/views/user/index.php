<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

    <a href="<?= site_url('user/tambah') ?>" class="btn btn-primary mb-3">
        + Tambah User
    </a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Username</th>
                <th>NIP</th>
                <th>Role</th>
                <th width="150">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <?php $no=1; foreach($users as $u): ?>
            <tr>
                <td><?= $no++ ?></td>
                <td><?= $u->nama ?></td>
                <td><?= $u->username ?></td>
                <td><?= $u->nip ?></td>
                <td><?= $u->role ?></td>
                <td>
                    <a href="<?= site_url('user/edit/'.$u->id_user) ?>" class="btn btn-warning btn-sm">Edit</a>
                    <a href="<?= site_url('user/delete/'.$u->id_user) ?>" class="btn btn-danger btn-sm" onclick="return confirm('Yakin?')">Hapus</a>
                </td>
            </tr>
            <?php endforeach ?>
        </tbody>
    </table>

</div>