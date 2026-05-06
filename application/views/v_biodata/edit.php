<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $this->load->view('templates/header', ['judul' => 'Edit Biodata']); ?>

<div class="page-header">
    <h2>Edit Biodata</h2>
    <p>Perbarui data biodata untuk <strong><?= html_escape($biodata->nama) ?></strong>.</p>
</div>

<div class="card">
    <div class="card-header">
        <h3>Formulir Edit</h3>
        <a href="<?= site_url('biodata') ?>" class="btn btn-ghost btn-sm">← Kembali</a>
    </div>
    <div class="card-body">
        <form method="post" action="<?= site_url('biodata/update/' . $biodata->id) ?>">
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Nama Lengkap *</label>
                    <input type="text" name="nama" class="form-control" required value="<?= html_escape($biodata->nama) ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Jenis Kelamin *</label>
                    <select name="jenis_kelamin" class="form-select" required>
                        <option value="Laki-laki"  <?= $biodata->jenis_kelamin === 'Laki-laki'  ? 'selected' : '' ?>>Laki-laki</option>
                        <option value="Perempuan"  <?= $biodata->jenis_kelamin === 'Perempuan'  ? 'selected' : '' ?>>Perempuan</option>
                    </select>
                </div>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Tempat Lahir *</label>
                    <input type="text" name="tempat_lahir" class="form-control" required value="<?= html_escape($biodata->tempat_lahir) ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Tanggal Lahir *</label>
                    <input type="date" name="tanggal_lahir" class="form-control" required value="<?= $biodata->tanggal_lahir ?>">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Alamat Lengkap *</label>
                <textarea name="alamat" class="form-control" required><?= html_escape($biodata->alamat) ?></textarea>
            </div>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">No. Telepon *</label>
                    <input type="text" name="no_telepon" class="form-control" required value="<?= html_escape($biodata->no_telepon) ?>">
                </div>
                <div class="form-group">
                    <label class="form-label">Email *</label>
                    <input type="email" name="email" class="form-control" required value="<?= html_escape($biodata->email) ?>">
                </div>
            </div>
            <div class="form-group">
                <label class="form-label">Pekerjaan</label>
                <input type="text" name="pekerjaan" class="form-control" value="<?= html_escape($biodata->pekerjaan) ?>">
            </div>
            <div class="form-actions">
                <button type="submit" class="btn btn-primary">💾 Perbarui Data</button>
                <a href="<?= site_url('biodata') ?>" class="btn btn-ghost">Batal</a>
            </div>
        </form>
    </div>
</div>

<?php $this->load->view('templates/footer'); ?>
