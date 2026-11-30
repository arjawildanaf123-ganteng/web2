<?= $this->extend('layout/main') ?>

<?= $this->section('judul') ?>
<i class="fas fa-tachometer-alt text-teal mr-1"></i> Dashboard
<?= $this->endSection() ?>

<?= $this->section('content') ?>

<!-- Banner sambutan -->
<div class="card welcome-banner border-0 mb-4">
    <div class="card-body d-flex flex-column flex-md-row align-items-md-center">
        <img src="<?= base_url($mhs['foto']) ?>" alt="Foto" class="img-circle elevation-2 mb-3 mb-md-0 mr-md-4" style="width:84px;height:84px;object-fit:cover;border:3px solid #fff">
        <div>
            <h4 class="mb-1">Selamat datang, <b><?= esc($mhs['nama']) ?></b>!</h4>
            <p class="mb-2 text-white-50">
                <?= esc($mhs['prodi']) ?> &middot; Kelas <?= esc($mhs['kelas']) ?> &middot;
                Semester <?= esc($mhs['semester']) ?> (<?= esc($mhs['periode']) ?> <?= esc($mhs['tahun']) ?>)
            </p>
            <span class="badge badge-light mr-1"><i class="fas fa-id-badge mr-1"></i><?= esc($mhs['nim']) ?></span>
            <span class="badge badge-light"><i class="fas fa-university mr-1"></i><?= esc($mhs['kampus']) ?></span>
        </div>
    </div>
</div>

<!-- Ringkasan -->
<div class="row">
    <div class="col-6 col-lg-3">
        <div class="info-box shadow-sm">
            <span class="info-box-icon bg-teal"><i class="fas fa-book"></i></span>
            <div class="info-box-content"><span class="info-box-text">Mata Kuliah</span><span class="info-box-number"><?= $jumlahMatkul ?></span></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="info-box shadow-sm">
            <span class="info-box-icon bg-indigo"><i class="fas fa-calendar-day"></i></span>
            <div class="info-box-content"><span class="info-box-text">Hari Kuliah</span><span class="info-box-number"><?= $jumlahHari ?></span></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="info-box shadow-sm">
            <span class="info-box-icon bg-orange"><i class="fas fa-clock"></i></span>
            <div class="info-box-content"><span class="info-box-text">Sesi / Minggu</span><span class="info-box-number"><?= $jumlahSesi ?></span></div>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="info-box shadow-sm">
            <span class="info-box-icon bg-pink"><i class="fas fa-laptop-code"></i></span>
            <div class="info-box-content"><span class="info-box-text">Sesi Praktek</span><span class="info-box-number"><?= $jumlahPraktek ?></span></div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Jadwal -->
    <div class="col-lg-8">
        <div class="card card-teal card-outline">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-calendar-alt mr-1"></i> Jadwal Kuliah Minggu Ini</h3>
            </div>
            <div class="card-body p-0 table-responsive">
                <table class="table table-sm table-striped mb-0">
                    <thead>
                        <tr><th>Hari</th><th>Jam</th><th>Ruang</th><th>Mata Kuliah</th><th>Jenis</th></tr>
                    </thead>
                    <tbody>
                    <?php foreach ($jadwal as $j): ?>
                        <tr>
                            <td><?= esc($j[0]) ?></td>
                            <td class="text-nowrap"><?= esc($j[1]) ?> - <?= esc($j[2]) ?></td>
                            <td><?= esc($j[3]) ?></td>
                            <td><?= esc($j[5]) ?></td>
                            <td><span class="badge <?= $j[7] === 'Praktek' ? 'badge-warning' : 'badge-info' ?>"><?= esc($j[7]) ?></span></td>
                        </tr>
                    <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Info proyek -->
    <div class="col-lg-4">
        <div class="card card-indigo card-outline">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-cogs mr-1"></i> Info Proyek</h3></div>
            <ul class="list-group list-group-flush">
                <li class="list-group-item d-flex justify-content-between">Framework <span class="badge badge-success">CodeIgniter <?= \CodeIgniter\CodeIgniter::CI_VERSION ?></span></li>
                <li class="list-group-item d-flex justify-content-between">Template <span class="badge badge-info">AdminLTE 3.2.0</span></li>
                <li class="list-group-item d-flex justify-content-between">URL <span class="badge badge-secondary">Tanpa index.php</span></li>
                <li class="list-group-item d-flex justify-content-between">Layout <span class="badge badge-primary">View Layouts</span></li>
            </ul>
            <div class="card-footer">
                <a href="<?= base_url('profil') ?>" class="btn btn-teal btn-block"><i class="fas fa-id-card mr-1"></i> Lihat Profil Mahasiswa</a>
            </div>
        </div>
    </div>
</div>

<?= $this->endSection() ?>
