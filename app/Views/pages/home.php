<?= $this->extend('layout/template'); ?>

<?= $this->section('content'); ?>
    <h1>Welcome to My Website</h1>
    <?php if(session()->get('nama')) : ?>
        <p>Halo, <?= session()->get('nama'); ?>! Session kamu aktif.</p>
    <?php endif; ?>
    
    <p>Ini adalah konten halaman home.</p>
<?= $this->endSection(); ?>