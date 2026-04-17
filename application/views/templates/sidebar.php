<?php 
$CI =& get_instance();
$CI->load->model('Instansi_model');
$instansi = $CI->Instansi_model->get();
$uri  = $this->uri->segment(1);
$uri2 = $this->uri->segment(2);
?>

<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar">

    <!-- BRAND -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?= base_url('dashboard') ?>">
        <div class="sidebar-brand-icon">
    <i class="fas fa-envelope-open-text"></i>
</div>

<div class="sidebar-brand-text mx-2 text-center">
    <div style="font-size:15px; font-weight:bold;">
        MANESU
    </div>
    <small>
        Manajemen Surat
    </small>
</div>
    </a>

    <hr class="sidebar-divider">

    <!-- DASHBOARD -->
    <li class="nav-item <?= ($uri == 'dashboard' || $uri == '') ? 'active' : '' ?>">
        <a class="nav-link" href="<?= base_url('dashboard') ?>">
            <i class="fas fa-fw fa-tachometer-alt"></i>
            <span>Dashboard</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <!-- TRANSAKSI -->
    <div class="sidebar-heading">Transaksi</div>

    <li class="nav-item <?= is_active('surat_masuk') ?>">
        <a class="nav-link" href="<?= base_url('surat_masuk') ?>">
            <i class="fas fa-inbox"></i>
            <span>Surat Masuk</span>
        </a>
    </li>

    <li class="nav-item <?= is_active('surat_keluar') ?>">
        <a class="nav-link" href="<?= base_url('surat_keluar') ?>">
            <i class="fas fa-paper-plane"></i>
            <span>Surat Keluar</span>
        </a>
    </li>

    <li class="nav-item <?= is_active('disposisi') ?>">
        <a class="nav-link" href="<?= base_url('disposisi') ?>">
            <i class="fas fa-share"></i>
            <span>Disposisi</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <!-- AGENDA (COLLAPSE) -->
    <div class="sidebar-heading">Agenda</div>

    <li class="nav-item <?= ($uri == 'surat_masuk' && $uri2 == 'agenda') || ($uri == 'surat_keluar' && $uri2 == 'agenda') ? 'active' : '' ?>">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#menuAgenda">
            <i class="fas fa-book"></i>
            <span>Agenda</span>
        </a>

        <div id="menuAgenda" class="collapse <?= is_open(['surat_masuk','surat_keluar']) ?>" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">

                <a class="collapse-item <?= is_active_sub('surat_masuk','agenda') ?>" href="<?= base_url('surat_masuk/agenda') ?>">
                    Agenda Surat Masuk
                </a>

                <a class="collapse-item <?= is_active_sub('surat_keluar','agenda') ?>" href="<?= base_url('surat_keluar/agenda') ?>">
                    Agenda Surat Keluar
                </a>

            </div>
        </div>
    </li>

    <hr class="sidebar-divider">

    <!-- ARSIP -->
    <div class="sidebar-heading">Arsip & File</div>

    <li class="nav-item <?= is_active('arsip') ?>">
        <a class="nav-link" href="<?= base_url('arsip') ?>">
            <i class="fas fa-archive"></i>
            <span>Arsip Surat</span>
        </a>
    </li>

    <li class="nav-item <?= is_active('file_manager') ?>">
        <a class="nav-link" href="<?= base_url('file_manager') ?>">
            <i class="fas fa-folder"></i>
            <span>File Manager</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <!-- REFERENSI -->
    <div class="sidebar-heading">Referensi</div>

    <li class="nav-item <?= is_active('klasifikasi') ?>">
        <a class="nav-link" href="<?= base_url('klasifikasi') ?>">
            <i class="fas fa-tags"></i>
            <span>Klasifikasi Surat</span>
        </a>
    </li>

    <li class="nav-item <?= is_active('kode_surat') ?>">
        <a class="nav-link" href="<?= base_url('kode_surat') ?>">
            <i class="fas fa-code"></i>
            <span>Kode Surat</span>
        </a>
    </li>

    <li class="nav-item <?= is_active('template') ?>">
        <a class="nav-link" href="<?= base_url('template') ?>">
            <i class="fas fa-file-alt"></i>
            <span>Template Surat</span>
        </a>
    </li>

    <li class="nav-item <?= is_active('tag') ?>">
        <a class="nav-link" href="<?= base_url('tag') ?>">
            <i class="fas fa-tag"></i>
            <span>Tag Surat</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <!-- MONITORING -->
    <div class="sidebar-heading">Monitoring</div>

    <li class="nav-item <?= is_active('notifikasi') ?>">
        <a class="nav-link" href="<?= base_url('notifikasi') ?>">
            <i class="fas fa-bell"></i>
            <span>Notifikasi</span>
        </a>
    </li>

    <li class="nav-item <?= is_active('log') ?>">
        <a class="nav-link" href="<?= base_url('log') ?>">
            <i class="fas fa-history"></i>
            <span>Log Aktivitas</span>
        </a>
    </li>

    <li class="nav-item <?= is_active('login_history') ?>">
        <a class="nav-link" href="<?= base_url('login_history') ?>">
            <i class="fas fa-user-clock"></i>
            <span>Riwayat Login</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <!-- PENGATURAN -->
    <div class="sidebar-heading">Pengaturan</div>

    <li class="nav-item <?= is_active('instansi') ?>">
        <a class="nav-link" href="<?= base_url('instansi') ?>">
            <i class="fas fa-school"></i>
            <span>Instansi</span>
        </a>
    </li>

    <li class="nav-item <?= is_active('user') ?>">
        <a class="nav-link" href="<?= base_url('user') ?>">
            <i class="fas fa-users"></i>
            <span>User</span>
        </a>
    </li>

    <li class="nav-item <?= is_active('backup') ?>">
        <a class="nav-link" href="<?= base_url('backup') ?>">
            <i class="fas fa-database"></i>
            <span>Backup & Restore</span>
        </a>
    </li>

    <li class="nav-item <?= is_active('setting') ?>">
        <a class="nav-link" href="<?= base_url('setting') ?>">
            <i class="fas fa-cogs"></i>
            <span>Pengaturan Sistem</span>
        </a>
    </li>

    <hr class="sidebar-divider">

    <!-- LOGOUT -->
    <li class="nav-item">
        <a class="nav-link" href="<?= base_url('auth/logout') ?>">
            <i class="fas fa-sign-out-alt"></i>
            <span>Logout</span>
        </a>
    </li>

</ul>