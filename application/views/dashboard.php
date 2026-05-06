<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $this->load->view('templates/header', ['judul' => 'Dashboard']); ?>

<div class="page-header">
    <h2>👋 Halo, <?= $nama_lengkap ?>!</h2>
    <p>Selamat datang kembali di BiodataApp.</p>
</div>

<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon stat-icon-purple">👤</div>
        <div>
            <div class="stat-value"><?= $total_biodata ?></div>
            <div class="stat-label">Total Biodata</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon stat-icon-green">👥</div>
        <div>
            <div class="stat-value"><?= $total_users ?></div>
            <div class="stat-label">Pengguna Terdaftar</div>
        </div>
    </div>
    <div class="stat-card">
        <div class="stat-icon stat-icon-blue">🛡️</div>
        <div>
            <div class="stat-value" style="font-size:18px;text-transform:capitalize"><?= $role ?></div>
            <div class="stat-label">Role Anda</div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h3>Aksi Cepat</h3>
    </div>
    <div class="card-body" style="display:flex;gap:12px;flex-wrap:wrap;">
        <a href="<?= site_url('biodata') ?>" class="btn btn-primary">📋 Lihat Semua Biodata</a>
        <a href="<?= site_url('biodata/tambah') ?>" class="btn btn-ghost">➕ Tambah Biodata Baru</a>
    </div>
</div>

<?php $this->load->view('templates/footer'); ?>
