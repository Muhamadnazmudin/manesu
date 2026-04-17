<div class="container-fluid">

    <div class="d-flex justify-content-between align-items-center mb-3">
        <h4 class="font-weight-bold text-primary">
            <i class="fas fa-paper-plane"></i> Agenda Surat Keluar
        </h4>

        <div>
            <a href="<?= base_url('surat_keluar/export_excel') ?>" class="btn btn-success btn-sm">
                <i class="fas fa-file-excel"></i> Excel
            </a>

            <a href="<?= base_url('surat_keluar/export_pdf') ?>" target="_blank" class="btn btn-danger btn-sm">
                <i class="fas fa-file-pdf"></i> PDF
            </a>
        </div>
    </div>

    <div class="card shadow">
        <div class="card-body">

            <div class="table-responsive">
                <table class="table table-bordered table-hover table-striped">
                    <thead class="bg-primary text-white text-center">
                        <tr>
                            <th>No</th>
                            <th>No Agenda</th>
                            <th>No Surat</th>
                            <th>Tujuan</th>
                            <th>Klasifikasi</th>
                            <th>Tgl Surat</th>
                            <th>Isi</th>
                            <th>Keterangan</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php $no=1; foreach($data as $d): ?>
                        <tr>
                            <td class="text-center"><?= $no++ ?></td>
                            <td><?= $d->no_agenda ?></td>
                            <td><?= $d->no_surat ?></td>
                            <td><?= $d->tujuan ?></td>
                            <td><?= $d->klasifikasi ?></td>
                            <td class="text-center"><?= date('d-m-Y', strtotime($d->tgl_surat)) ?></td>
                            <td><?= $d->isi ?></td>
                            <td><?= $d->keterangan ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>

                </table>
            </div>

        </div>
    </div>

</div>