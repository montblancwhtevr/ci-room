<?= $this->extend('layouts/main') ?>
<?= $this->section('content') ?>

<ul class="nav nav-pills mb-3">
    <li class="nav-item">
        <button class="nav-link active" data-bs-toggle="pill" data-bs-target="#availability" type="button">
            <i class="bi bi-calendar-week"></i> Ketersediaan
        </button>
    </li>
    <li class="nav-item">
        <button class="nav-link <?= session()->get('logged_in') ? '' : 'disabled' ?>"
            data-bs-toggle="pill" data-bs-target="#admin" type="button"
            title="<?= session()->get('logged_in') ? '' : 'Silakan login terlebih dahulu' ?>">
            <i class="bi bi-shield-lock"></i> Admin
        </button>
    </li>
</ul>

<div class="tab-content">
    <div class="tab-pane fade show active" id="availability">
        <?= view('booking/partials/availability') ?>
    </div>

    <div class="tab-pane fade" id="admin">
        <?php if (session()->get('logged_in')): ?>
            <?= view('booking/partials/admin') ?>
        <?php else: ?>
            <div class="alert alert-warning mt-3">Silakan <a href="<?= base_url('login') ?>">login</a> terlebih dahulu untuk mengakses halaman admin.</div>
        <?php endif; ?>
    </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script src="<?= base_url('js/booking.js') ?>"></script>
<?= $this->endSection() ?>