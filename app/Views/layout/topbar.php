<nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <ul class="navbar-nav">
        <li class="nav-item">
            <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="<?= base_url('/') ?>" class="nav-link <?= $active === 'dashboard' ? 'font-weight-bold text-teal' : '' ?>">Home</a>
        </li>
        <li class="nav-item d-none d-sm-inline-block">
            <a href="<?= base_url('profil') ?>" class="nav-link <?= $active === 'profil' ? 'font-weight-bold text-teal' : '' ?>">Profil</a>
        </li>
    </ul>

    <ul class="navbar-nav ml-auto">
        <li class="nav-item d-flex align-items-center">
            <img src="<?= base_url($mhs['foto']) ?>" alt="Foto <?= esc($mhs['nama']) ?>" class="img-circle elevation-1 mr-2" style="width:32px;height:32px;object-fit:cover">
            <span class="d-none d-md-inline font-weight-bold mr-2"><?= esc($mhs['nama']) ?></span>
            <span class="badge badge-teal"><?= esc($mhs['nim']) ?></span>
        </li>
        <li class="nav-item">
            <a class="nav-link" data-widget="fullscreen" href="#" role="button"><i class="fas fa-expand-arrows-alt"></i></a>
        </li>
    </ul>
</nav>
