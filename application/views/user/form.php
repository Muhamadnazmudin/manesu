<div class="container-fluid">

    <h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

    <form method="post">

        <div class="form-group">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control"
                value="<?= isset($user) ? $user->nama : '' ?>" required>
        </div>

        <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" class="form-control"
                value="<?= isset($user) ? $user->username : '' ?>" required>
        </div>

        <div class="form-group">
            <label>Password (kosongkan jika tidak diubah)</label>
            <input type="password" name="password" class="form-control">
        </div>

        <div class="form-group">
            <label>NIP</label>
            <input type="text" name="nip" class="form-control"
                value="<?= isset($user) ? $user->nip : '' ?>">
        </div>

        <div class="form-group">
            <label>Role</label>
            <select name="role" class="form-control">
                <option value="admin" <?= (isset($user) && $user->role=='admin')?'selected':'' ?>>Admin</option>
                <option value="user" <?= (isset($user) && $user->role=='user')?'selected':'' ?>>User</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Simpan</button>
        <a href="<?= site_url('user') ?>" class="btn btn-secondary">Kembali</a>

    </form>

</div>