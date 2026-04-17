<div class="container-fluid">

<h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

<a href="<?= site_url('surat_keluar') ?>" class="btn btn-secondary mb-3">
    ← Kembali
</a>

<div class="card shadow">
<div class="card-body">

<?php if($row): ?>

<form method="post" action="<?= site_url('surat_keluar/update/'.$row->id_surat) ?>" enctype="multipart/form-data">

<div class="form-group">
    <label>No Agenda</label>
    <input type="text" name="no_agenda" value="<?= $row->no_agenda ?>" class="form-control">
</div>

<div class="form-group">
    <label>No Surat</label>
    <input type="text" name="no_surat" value="<?= $row->no_surat ?>" class="form-control">
</div>

<div class="form-group">
    <label>Kode Surat</label>
    <select name="id_klasifikasi" id="klasifikasi" class="form-control" required>

        <option value="">-- Pilih Klasifikasi --</option>

        <?php foreach($klasifikasi as $k): ?>
            <option value="<?= $k->id_klasifikasi ?>" 
                data-kode="<?= $k->kode ?>"
                <?= ($k->id_klasifikasi == $row->id_klasifikasi ? 'selected' : '') ?>>
                
                <?= $k->kode ?> - <?= $k->nama ?>

            </option>
        <?php endforeach; ?>

    </select>

    <!-- hidden kode -->
    <input type="hidden" name="kode" id="kode">
</div>

<div class="form-group">
    <label>Tujuan</label>
    <input type="text" name="tujuan" value="<?= $row->tujuan ?>" class="form-control">
</div>

<div class="form-group">
    <label>Isi</label>
    <textarea name="isi" class="form-control"><?= $row->isi ?></textarea>
</div>

<div class="form-group">
    <label>Tanggal</label>
    <input type="date" name="tgl_surat" value="<?= $row->tgl_surat ?>" class="form-control">
</div>

<div class="form-group">
    <label>File Lama</label><br>
    <?php if($row->file): ?>
        <a href="<?= base_url('uploads/surat_keluar/'.$row->file) ?>" target="_blank" class="btn btn-info btn-sm">Lihat</a>
    <?php else: ?>
        Tidak ada file
    <?php endif; ?>
</div>

<div class="form-group">
    <label>Ganti File</label>
    <input type="file" name="file" class="form-control">
</div>

<div class="form-group">
    <label>Keterangan</label>
    <textarea name="keterangan" class="form-control"><?= $row->keterangan ?></textarea>
</div>

<button type="submit" class="btn btn-primary">Update</button>

</form>

<?php else: ?>
<div class="alert alert-danger">Data tidak ditemukan</div>
<?php endif; ?>

</div>
</div>

</div>

<script>
// update kode saat ganti dropdown
document.getElementById('klasifikasi').addEventListener('change', function() {
    let selected = this.options[this.selectedIndex];
    let kode = selected.getAttribute('data-kode') || '';
    document.getElementById('kode').value = kode;
});

// isi kode saat load (edit mode)
window.addEventListener('load', function() {
    let select = document.getElementById('klasifikasi');
    if (select && select.selectedIndex > 0) {
        let selected = select.options[select.selectedIndex];
        let kode = selected.getAttribute('data-kode') || '';
        document.getElementById('kode').value = kode;
    }
});
</script>