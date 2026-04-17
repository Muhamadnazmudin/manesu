<table border="1">
    <tr>
        <th>No</th>
        <th>No Agenda</th>
        <th>No Surat</th>
        <th>Tujuan</th>
        <th>Klasifikasi</th>
        <th>Tanggal</th>
        <th>Isi</th>
        <th>Keterangan</th>
    </tr>

    <?php $no=1; foreach($data as $d): ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= $d->no_agenda ?></td>
        <td><?= $d->no_surat ?></td>
        <td><?= $d->tujuan ?></td>
        <td><?= $d->nama_klasifikasi ?></td>
        <td><?= $d->tgl_surat ?></td>
        <td><?= $d->isi ?></td>
        <td><?= $d->keterangan ?></td>
    </tr>
    <?php endforeach; ?>
</table>