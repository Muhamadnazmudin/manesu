<!DOCTYPE html>
<html>
<head>
    <title>Agenda Surat Keluar</title>
    <style>
        body { font-family: Arial; font-size: 11px; }
        h3 { text-align:center; }
        table { border-collapse: collapse; width: 100%; }
        th, td { border:1px solid #000; padding:4px; }
        th { background:#eee; }
    </style>
</head>
<body>

<h3>AGENDA SURAT KELUAR</h3>

<table>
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
        <td><?= $d->klasifikasi ?></td>
        <td><?= date('d-m-Y', strtotime($d->tgl_surat)) ?></td>

        <!-- 🔥 BATASI TEKS -->
        <td><?= substr(strip_tags($d->isi), 0, 50) ?></td>
        <td><?= substr(strip_tags($d->keterangan), 0, 50) ?></td>
    </tr>
    <?php endforeach; ?>
</table>

</body>
</html>