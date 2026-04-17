<div class="container-fluid">

<h1 class="h3 mb-4 text-gray-800"><?= $title ?></h1>

<div class="card shadow">
<div class="card-body">

<form method="post" action="<?= base_url('surat_masuk/simpan') ?>" enctype="multipart/form-data">

<div class="row">

    <!-- KIRI -->
    <div class="col-md-6">

        <div class="form-group">
            <label>Nomor Agenda</label>
            <input type="text" name="no_agenda" 
                   value="<?= $no_agenda ?>" 
                   class="form-control">
            <small class="text-muted">Otomatis, bisa diubah</small>
        </div>

        <div class="form-group">
            <label>Asal Surat</label>
            <input type="text" name="asal_surat" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Nomor Surat</label>
            <input type="text" name="no_surat" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Isi Ringkasan</label>
            <textarea name="isi_ringkas" class="form-control"></textarea>
        </div>

    </div>

    <!-- KANAN -->
    <div class="col-md-6">

        <div class="form-group">
            <label>Kode Klasifikasi</label>
            <select name="id_klasifikasi" class="form-control" required>
                <option value="">-- Pilih --</option>
                <?php foreach($klasifikasi as $k): ?>
                    <option value="<?= $k->id_klasifikasi ?>">
                        <?= $k->kode ?> - <?= $k->nama ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="form-group">
            <label>Indeks Berkas</label>
            <input type="text" name="indeks" value="Surat Masuk" 
                   class="form-control" readonly>
        </div>

        <div class="form-group">
            <label>Tanggal Surat</label>
            <input type="date" name="tgl_surat" class="form-control" required>
        </div>

        <!-- ✅ TAMBAHAN PENTING -->
        <div class="form-group">
            <label>Tanggal Diterima</label>
            <input type="date" name="tgl_diterima" class="form-control" required>
        </div>

        <div class="form-group">
            <label>Keterangan</label>
            <input type="text" name="keterangan" class="form-control">
        </div>

        <div class="form-group">
            <label>Upload File (PDF)</label>
            <input type="file" name="file" class="form-control">
        </div>

    </div>

</div>

<button class="btn btn-success">Simpan</button>

</form>

</div>
</div>

</div>