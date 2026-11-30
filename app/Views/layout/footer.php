<footer class="main-footer">
    <strong>&copy; <?= date('Y') ?> <?= esc($mhs['nama']) ?> (<?= esc($mhs['nim']) ?>)</strong>
    &mdash; <?= esc($mhs['prodi']) ?> <?= esc($mhs['kampus']) ?>.
    <div class="float-right d-none d-sm-inline-block">
        <b>CodeIgniter</b> <?= \CodeIgniter\CodeIgniter::CI_VERSION ?> &middot; <b>AdminLTE</b> 3.2.0
    </div>
</footer>

<!-- Script lokal: public/assets -->
<script src="<?= base_url('assets/vendor/jquery/jquery.min.js') ?>"></script>
<script src="<?= base_url('assets/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
<script src="<?= base_url('assets/js/adminlte.min.js') ?>"></script>
