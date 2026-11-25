<?= $this->extend('layout/template'); ?>
<?= $this->section('content'); ?>
<div class="container mt-5 text-center">
    <div class="alert alert-warning shadow-sm p-5">
        <h1 class="display-1"><i class="bi bi-exclamation-circle"></i></h1>
        <h4>Mohon Maaf</h4>
        <p class="lead"><?= $pesan ?></p>
        <a href="<?= base_url('dashboard') ?>" class="btn btn-secondary">Kembali ke Dashboard</a>
    </div>
</div>
<?= $this->endSection(); ?>