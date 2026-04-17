<div class="container-fluid">

<h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

<div class="card shadow">
<div class="card-body">

<form method="post" action="<?= site_url('surat_keluar/simpan') ?>" enctype="multipart/form-data">

<div class="form-group">
    <label>No Agenda</label>
    <input type="text" name="no_agenda" value="<?= $no_agenda ?>" class="form-control">
    <small class="text-muted">Otomatis, tapi bisa diubah</small>
</div>

<div class="form-group">
    <label>No Surat</label>
    <input type="text" name="no_surat" class="form-control" required>
</div>

<div class="form-group">
    <label>Kode Surat</label>
    <select name="id_klasifikasi" id="klasifikasi" class="form-control" required>

        <option value="">-- Pilih Klasifikasi --</option>

        <?php foreach($klasifikasi as $k): ?>
            <option value="<?= $k->id_klasifikasi ?>" data-kode="<?= $k->kode ?>">
                <?= $k->kode ?> - <?= $k->nama ?>
            </option>
        <?php endforeach; ?>

    </select>

    <!-- hidden kode -->
    <input type="hidden" name="kode" id="kode">
</div>

<div class="form-group">
    <label>Tujuan</label>
    <input type="text" name="tujuan" class="form-control">
</div>

<div class="form-group">
    <label>Isi Surat</label>
    <textarea name="isi" class="form-control"></textarea>
</div>

<div class="form-group">
    <label>Tanggal Surat</label>
    <input type="date" name="tgl_surat" class="form-control">
</div>

<div class="form-group">
    <label>Upload File</label>
    <input type="file" name="file" class="form-control">
</div>

<div class="form-group">
    <label>Keterangan</label>
    <textarea name="keterangan" class="form-control"></textarea>
</div>

<button class="btn btn-primary">Simpan</button>

</form>

</div>
</div>

</div>

<script>
// isi kode saat pilih
document.getElementById('klasifikasi').addEventListener('change', function() {
    let kode = this.options[this.selectedIndex].getAttribute('data-kode');
    document.getElementById('kode').value = kode;
});

// isi kode saat pertama load (kalau default terpilih)
window.addEventListener('load', function() {
    let select = document.getElementById('klasifikasi');
    if (select.selectedIndex > 0) {
        let kode = select.options[select.selectedIndex].getAttribute('data-kode');
        document.getElementById('kode').value = kode;
    }
});
</script>