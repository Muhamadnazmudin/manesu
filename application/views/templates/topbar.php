<div id="content-wrapper" class="d-flex flex-column">
<div id="content">

<nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 shadow">

    <ul class="navbar-nav ml-auto">

        <li class="nav-item">
            <span class="mr-2"><?= $this->session->userdata('nama') ?></span>
        </li>

        <li class="nav-item">
            <a href="<?= base_url('auth/logout') ?>" class="btn btn-sm btn-danger">
                Logout
            </a>
        </li>

    </ul>

</nav>