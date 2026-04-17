<!DOCTYPE html>
<html>
<head>
    <title>Agenda Surat Masuk</title>
    <style>
        body { font-family: Arial; font-size: 12px; }
        h3 { text-align:center; }
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border:1px solid #000;
            padding:5px;
        }
        th {
            background:#eee;
        }
    </style>
</head>
<body>

<h3>AGENDA SURAT MASUK</h3>

<table>
    <tr>
        <th>No</th>
        <th>No Agenda</th>
        <th>No Surat</th>
        <th>Asal</th>
        <th>Klasifikasi</th>
        <th>Tgl Surat</th>
        <th>Ringkasan</th>
        <th>Keterangan</th>
    </tr>

    <?php $no=1; foreach($data as $d): ?>
    <tr>
        <td><?= $no++ ?></td>
        <td><?= $d->no_agenda ?></td>
        <td><?= $d->no_surat ?></td>
        <td><?= $d->asal_surat ?></td>
        <td><?= $d->klasifikasi ?></td>
        <td><?= date('d-m-Y', strtotime($d->tgl_surat)) ?></td>
        <td><?= $d->isi_ringkas ?></td>
        <td><?= $d->keterangan ?></td>
    </tr>
    <?php endforeach; ?>

</table>

</body>
</html>