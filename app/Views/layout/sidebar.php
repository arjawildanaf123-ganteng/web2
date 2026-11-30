<aside class="main-sidebar sidebar-dark-teal elevation-4">
    <a href="<?= base_url('/') ?>" class="brand-link">
        <img src="<?= base_url('assets/img/AdminLTELogo.png') ?>" alt="Logo" class="brand-image img-circle elevation-3" style="opacity:.9">
        <span class="brand-text font-weight-light">Portal PBW 2</span>
    </a>

    <div class="sidebar">
        <div class="user-panel mt-3 pb-3 mb-3 d-flex">
            <div class="image">
                <img src="<?= base_url($mhs['foto']) ?>" class="img-circle elevation-2" alt="Foto" style="object-fit:cover">
            </div>
            <div class="info">
                <a href="<?= base_url('profil') ?>" class="d-block"><?= esc($mhs['nama']) ?></a>
                <small class="text-muted"><?= esc($mhs['nim']) ?></small>
            </div>
        </div>

        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-header">MENU UTAMA</li>
                <li class="nav-item">
                    <a href="<?= base_url('/') ?>" class="nav-link <?= $active === 'dashboard' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-home"></i>
                        <p>Dashboard</p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="<?= base_url('profil') ?>" class="nav-link <?= $active === 'profil' ? 'active' : '' ?>">
                        <i class="nav-icon fas fa-id-card"></i>
                        <p>Profil Mahasiswa</p>
                    </a>
                </li>
                <li class="nav-header">INFO KELAS</li>
                <li class="nav-item">
                    <a href="#" class="nav-link disabled">
                        <i class="nav-icon fas fa-users"></i>
                        <p>Kelas <?= esc($mhs['kelas']) ?></p>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" class="nav-link disabled">
                        <i class="nav-icon fas fa-calendar-alt"></i>
                        <p>Gasal <?= esc($mhs['tahun']) ?></p>
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>
