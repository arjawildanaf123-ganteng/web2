<?= $this->extend('layout/main') ?>

<?= $this->section('judul') ?>
<i class="fas fa-id-card text-teal mr-1"></i> Profil Mahasiswa
<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="row">
    <!-- Kartu profil -->
    <div class="col-lg-4">
        <div class="card card-teal card-outline">
            <div class="card-body box-profile text-center">
                <img src="<?= base_url($mhs['foto']) ?>" alt="Foto <?= esc($mhs['nama']) ?>" class="profile-user-img img-fluid img-circle" style="width:120px;height:120px;object-fit:cover">
                <h3 class="profile-username mt-3"><?= esc($mhs['nama']) ?></h3>
                <p class="text-muted mb-1"><?= esc($mhs['prodi']) ?> &middot; <?= esc($mhs['kampus']) ?></p>
                <span class="badge badge-teal mb-3"><i class="fas fa-id-badge mr-1"></i>NIM <?= esc($mhs['nim']) ?></span>

                <ul class="list-group list-group-unbordered text-left mb-3">
                    <li class="list-group-item"><b>Kelas</b> <span class="float-right"><?= esc($mhs['kelas']) ?></span></li>
                    <li class="list-group-item"><b>Semester</b> <span class="float-right"><span class="badge badge-success">Semester <?= esc($mhs['semester']) ?> (Aktif)</span></span></li>
                    <li class="list-group-item"><b>Tahun Akademik</b> <span class="float-right"><?= esc($mhs['periode']) ?> <?= esc($mhs['tahun']) ?></span></li>
                </ul>
                <a href="<?= base_url('/') ?>" class="btn btn-outline-teal btn-block"><i class="fas fa-arrow-left mr-1"></i> Kembali ke Dashboard</a>
            </div>
        </div>

        <div class="card card-outline card-indigo">
            <div class="card-header"><h3 class="card-title"><i class="fas fa-lightbulb mr-1"></i> Minat Belajar</h3></div>
            <div class="card-body">
                <?php foreach ($mhs['minat'] as $m): ?>
                    <span class="badge badge-indigo p-2 mb-1"><?= esc($m) ?></span>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Tab biodata -->
    <div class="col-lg-8">
        <div class="card">
            <div class="card-header p-2">
                <ul class="nav nav-pills">
                    <li class="nav-item"><a class="nav-link active" href="#biodata" data-toggle="tab">Biodata</a></li>
                    <li class="nav-item"><a class="nav-link" href="#jadwal" data-toggle="tab">Jadwal Kuliah</a></li>
                    <li class="nav-item"><a class="nav-link" href="#skill" data-toggle="tab">Teknologi</a></li>
                </ul>
            </div>
            <div class="card-body">
                <div class="tab-content">
                    <div class="tab-pane active" id="biodata">
                        <table class="table table-bordered mb-0">
                            <tbody>
                                <tr><th style="width:35%"><i class="fas fa-user text-teal mr-2"></i>Nama Lengkap</th><td><?= esc($mhs['nama']) ?></td></tr>
                                <tr><th><i class="fas fa-id-badge text-teal mr-2"></i>NIM</th><td><?= esc($mhs['nim']) ?></td></tr>
                                <tr><th><i class="fas fa-birthday-cake text-teal mr-2"></i>Tempat, Tanggal Lahir</th><td><?= esc($mhs['ttl']) ?></td></tr>
                                <tr><th><i class="fas fa-venus-mars text-teal mr-2"></i>Jenis Kelamin</th><td><?= esc($mhs['gender']) ?></td></tr>
                                <tr><th><i class="fas fa-map-marker-alt text-teal mr-2"></i>Alamat Domisili</th><td><?= esc($mhs['alamat']) ?></td></tr>
                                <tr><th><i class="fas fa-envelope text-teal mr-2"></i>Email</th><td><?= esc($mhs['email']) ?></td></tr>
                                <tr><th><i class="fas fa-graduation-cap text-teal mr-2"></i>Program Studi</th><td><?= esc($mhs['prodi']) ?> (<?= esc($mhs['jenjang']) ?>)</td></tr>
                                <tr><th><i class="fas fa-university text-teal mr-2"></i>Perguruan Tinggi</th><td>Institut Widya Pratama (IWIMA) Pekalongan</td></tr>
                            </tbody>
                        </table>
                    </div>

                    <div class="tab-pane" id="jadwal">
                        <div class="table-responsive">
                            <table class="table table-sm table-hover mb-0">
                                <thead class="thead-light">
                                    <tr><th>Hari</th><th>Jam</th><th>Ruang</th><th>Mata Kuliah</th><th>Dosen</th><th>Jenis</th></tr>
                                </thead>
                                <tbody>
                                <?php foreach ($jadwal as $j): ?>
                                    <tr>
                                        <td><?= esc($j[0]) ?></td>
                                        <td class="text-nowrap"><?= esc($j[1]) ?>-<?= esc($j[2]) ?></td>
                                        <td><?= esc($j[3]) ?></td>
                                        <td><?= esc($j[5]) ?></td>
                                        <td><?= esc($j[6]) ?></td>
                                        <td><?= esc($j[7]) ?></td>
                                    </tr>
                                <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <div class="tab-pane" id="skill">
                        <?php foreach ($mhs['skill'] as $s): ?>
                            <span class="badge badge-teal p-2 mr-1 mb-1"><?= esc($s) ?></span>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <div class="callout callout-info">
            <h5>Catatan Praktikum PBW 2</h5>
            <p class="mb-0">Proyek <code>CI4_Project_25240005</code> menerapkan arsitektur MVC CodeIgniter 4 dengan templating modular AdminLTE 3 (View Layouts).</p>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
