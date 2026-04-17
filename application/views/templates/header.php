<!DOCTYPE html>
<html lang="en">
<head>
    <?php
    $CI =& get_instance();
    $CI->load->model('Instansi_model');
    $instansi = $CI->Instansi_model->get();
    ?>

    <title><?= $title ?> - <?= $instansi->nama ?? 'Aplikasi Surat' ?></title>

    <!-- 🔥 FAVICON DINAMIS -->
    <?php if($instansi && $instansi->logo): ?>
        <link rel="icon" type="image/png" href="<?= base_url('uploads/logo/'.$instansi->logo) ?>">
        <link rel="shortcut icon" href="<?= base_url('uploads/logo/'.$instansi->logo) ?>">
    <?php else: ?>
        <link rel="icon" href="<?= base_url('assets/img/default.png') ?>">
    <?php endif; ?>

    <!-- CSS -->
    <link href="<?= base_url('assets/sbadmin2/vendor/fontawesome-free/css/all.min.css') ?>" rel="stylesheet">
    <link href="<?= base_url('assets/sbadmin2/css/sb-admin-2.min.css') ?>" rel="stylesheet">

</head>

<body id="page-top">
<div id="wrapper">