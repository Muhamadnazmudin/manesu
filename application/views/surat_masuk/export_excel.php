<table border="1">
    <thead>
        <tr>
            <th>No Agenda</th>
            <th>Nomor Surat</th>
            <th>Asal Surat</th>
            <th>Klasifikasi</th>
            <th>Tanggal Surat</th>
            <th>Isi Ringkasan</th>
            <th>Keterangan</th>
        </tr>
    </thead>
    <tbody>
        <?php foreach($data as $d): ?>
        <tr>
            <td><?= $d->no_agenda ?></td>
            <td><?= $d->no_surat ?></td>
            <td><?= $d->asal_surat ?></td>
            <td><?= $d->nama_klasifikasi ?></td>
            <td><?= $d->tgl_surat ?></td>
            <td><?= $d->isi_ringkas ?></td>
            <td><?= $d->keterangan ?></td>
        </tr>
        <?php endforeach; ?>
    </tbody>
</table>