<div class="container-fluid">

<h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

<a href="<?= base_url('surat_masuk') ?>" class="btn btn-secondary mb-3">
    ← Kembali
</a>

<div class="card shadow">
<div class="card-body">

<?php if($row): ?>

<form method="post" action="<?= base_url('surat_masuk/update/'.$row->id_surat) ?>" enctype="multipart/form-data">

<div class="row">

    <!-- KIRI -->
    <div class="col-md-6">

        <div class="form-group">
            <label>Nomor Agenda</label>
            <input type="text" name="no_agenda" 
                   value="<?= $row->no_agenda ?>" 
                   class="form-control">
        </div>

        <div class="form-group">
            <label>Asal Surat</label>
            <input type="text" name="asal_surat" 
                   value="<?= $row->asal_surat ?>" 
                   class="form-control" required>
        </div>

        <div class="form-group">
            <label>Nomor Surat</label>
            <input type="text" name="no_surat" 
                   value="<?= $row->no_surat ?>" 
                   class="form-control" required>
        </div>

        <div class="form-group">
            <label>Isi Ringkasan</label>
            <textarea name="isi_ringkas" class="form-control"><?= $row->isi_ringkas ?></textarea>
        </div>

    </div>

    <!-- KANAN -->
    <div class="col-md-6">

        <div class="form-group">
            <label>Kode Klasifikasi</label>
            <select name="id_klasifikasi" class="form-control" required>
                <?php foreach($klasifikasi as $k): ?>
                    <option value="<?= $k->id_klasifikasi ?>"
                        <?= ($k->id_klasifikasi == $row->id_klasifikasi ? 'selected' : '') ?>>
                        <?= $k->kode ?> - <?= $k->nama ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Indeks Berkas</label>
            <input type="text" name="indeks" 
                   value="<?= $row->indeks ?>" 
                   class="form-control" readonly>
        </div>

        <div class="form-group">
            <label>Tanggal Surat</label>
            <input type="date" name="tgl_surat" 
                   value="<?= $row->tgl_surat ?>" 
                   class="form-control" required>
        </div>

        <div class="form-group">
            <label>Tanggal Diterima</label>
            <input type="date" name="tgl_diterima" 
                   value="<?= $row->tgl_diterima ?>" 
                   class="form-control" required>
        </div>

        <div class="form-group">
            <label>Keterangan</label>
            <input type="text" name="keterangan" 
                   value="<?= $row->keterangan ?>" 
                   class="form-control">
        </div>

        <div class="form-group">
            <label>File Lama</label><br>
            <?php if($row->file): ?>
                <a href="<?= base_url('uploads/surat_masuk/'.$row->file) ?>" target="_blank" class="btn btn-info btn-sm">
                    Lihat File
                </a>
            <?php else: ?>
                Tidak ada file
            <?php endif; ?>
        </div>

        <div class="form-group">
            <label>Ganti File (PDF)</label>
            <input type="file" name="file" class="form-control">
        </div>

    </div>

</div>

<button type="submit" class="btn btn-primary">Update</button>

</form>

<?php else: ?>
<div class="alert alert-danger">Data tidak ditemukan</div>
<?php endif; ?>

</div>
</div>

</div>