<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $this->load->view('templates/header', ['judul' => 'Tambah Biodata']); ?>

<div class="page-header">
    <h2>Tambah Biodata</h2>
    <p>Isi formulir berikut untuk menambahkan data biodata baru.</p>
</div>

<div class="card">
    <div class="card-header">
        <h3>Formulir Biodata</h3>
        <a href="<?= site_url('biodata') ?>" class="btn btn-ghost btn-sm">← Kembali</a>
    </div>
    <div class="card-body">
        <form method="post" action="<?= site_url('biodata/simpan') ?>">
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Nama Lengkap *</label>
                    <input type="text" name="nama" class="form-control" placeholder="cth: Budi Santoso" required value="<?= set_value('nama') ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Jenis Kelamin *</label>
                    <select name="jenis_kelamin" class="form-select" required>
                        <option value="">-- Pilih --</option>
                        <option value="Laki-laki" <?= set_select('jenis_kelamin', 'Laki-laki') ?>>Laki-laki</option>
                        <option value="Perempuan" <?= set_select('jenis_kelamin', 'Perempuan') ?>>Perempuan</option>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Tempat Lahir *</label>
                    <input type="text" name="tempat_lahir" class="form-control" placeholder="cth: Jakarta" required value="<?= set_value('tempat_lahir') ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Tanggal Lahir *</label>
                    <input type="date" name="tanggal_lahir" class="form-control" required value="<?= set_value('tanggal_lahir') ?>">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Alamat Lengkap *</label>
                <textarea name="alamat" class="form-control" placeholder="cth: Jl. Merdeka No. 1, Jakarta Pusat" required><?= set_value('alamat') ?></textarea>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">No. Telepon *</label>
                    <input type="text" name="no_telepon" class="form-control" placeholder="cth: 081234567890" required value="<?= set_value('no_telepon') ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" class="form-control" placeholder="cth: nama@email.com" required value="<?= set_value('email') ?>">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Pekerjaan</label>
                <input type="text" name="pekerjaan" class="form-control" placeholder="cth: Programmer (opsional)" value="<?= set_value('pekerjaan') ?>">
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">💾 Simpan Data</button>
                <a href="<?= site_url('biodata') ?>" class="btn btn-ghost">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php $this->load->view('templates/footer'); ?>
