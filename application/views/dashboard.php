<div class="container-fluid">

    <div class="card shadow mb-4 border-left-primary">
    <div class="card-body d-flex align-items-center">

        <!-- LOGO -->
        <?php if(!empty($instansi->logo)): ?>
            <img src="<?= base_url('uploads/logo/'.$instansi->logo) ?>" 
                 style="width:70px; height:70px; object-fit:cover; margin-right:15px;">
        <?php endif; ?>

        <!-- TEXT -->
        <div>
            <h4 class="mb-1 font-weight-bold text-primary">
                <?= $instansi->nama ?? 'Nama Instansi' ?>
            </h4>

            <div class="text-muted" style="font-size:14px;">
                <?= $instansi->institusi ?? '-' ?>
            </div>

            <small class="text-gray-600">
                <?= $instansi->alamat ?? '' ?>
            </small>
        </div>

        <!-- KANAN -->
        <div class="ml-auto text-right">
            <h5 class="mb-0 text-gray-800">Dashboard</h5>
            <small class="text-muted">
                <?= tanggal_indo(); ?>
            </small>
        </div>

    </div>
</div>

    <!-- FILTER -->
    <form method="get" class="mb-3">
        <div style="width:200px;">
            <select name="tahun" class="form-control" onchange="this.form.submit()">
                <?php $tahun_now = date('Y'); ?>
                <option value="">-- Semua Tahun --</option>
                <?php for($i = $tahun_now; $i >= $tahun_now-5; $i--): ?>
                    <option value="<?= $i ?>" <?= ($tahun == $i) ? 'selected' : '' ?>>
                        <?= $i ?>
                    </option>
                <?php endfor; ?>
            </select>
        </div>
    </form>

    <small class="text-muted mb-3 d-block">
        Menampilkan data <?= $tahun ? 'tahun '.$tahun : 'semua tahun' ?>
    </small>

    <!-- STATISTIK -->
    <div class="row">

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">
                        Surat Masuk
                    </div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $masuk ?></div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                        Surat Keluar
                    </div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $keluar ?></div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">
                        Disposisi
                    </div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $disposisi ?></div>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-dark shadow h-100 py-2">
                <div class="card-body">
                    <div class="text-xs font-weight-bold text-dark text-uppercase mb-1">
                        User
                    </div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?= $user ?></div>
                </div>
            </div>
        </div>

    </div>

    <!-- GRAFIK -->
    <div class="card mb-4">
        <div class="card-header">
            Grafik Surat <?= $tahun ? 'Tahun '.$tahun : '' ?>
        </div>
        <div class="card-body">
            <canvas id="grafik"></canvas>
        </div>
    </div>

    <div class="row">

        <!-- SURAT TERBARU -->
        <div class="col-md-6">
            <div class="card shadow mb-4">
                <div class="card-header">Surat Masuk Terbaru</div>
                <div class="card-body">
                    <ul class="mb-0">
                        <?php foreach ($surat as $s): ?>
                            <li><?= $s->no_surat ?> - <?= $s->asal_surat ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>

        <!-- DISPOSISI -->
        <div class="col-md-6">
            <div class="card shadow mb-4">
                <div class="card-header">Disposisi Terbaru</div>
                <div class="card-body">
                    <ul class="mb-0">
                        <?php foreach ($disposisi_list as $d): ?>
                            <li><?= $d->tujuan ?> - <?= $d->sifat ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            </div>
        </div>

    </div>

</div>

<!-- CHART JS -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<?php
$nama_bulan = [
    1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
    5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
    9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des'
];
?>

<script>
var ctx = document.getElementById('grafik').getContext('2d');

var chart = new Chart(ctx, {
    type: 'line',
    data: {
        labels: [
            <?php foreach ($grafik as $g): ?>
                '<?= $nama_bulan[$g['bulan']] ?>',
            <?php endforeach; ?>
        ],
        datasets: [
            {
                label: 'Surat Masuk',
                data: [<?php foreach ($grafik as $g) echo $g['masuk'].","; ?>],
                borderWidth: 2,
                borderColor: 'blue',
                tension: 0.3,
                fill: false
            },
            {
                label: 'Surat Keluar',
                data: [<?php foreach ($grafik as $g) echo $g['keluar'].","; ?>],
                borderWidth: 2,
                borderColor: 'green',
                tension: 0.3,
                fill: false
            }
        ]
    },
    options: {
        responsive: true,
        plugins: {
            legend: {
                position: 'top'
            }
        }
    }
});
</script>