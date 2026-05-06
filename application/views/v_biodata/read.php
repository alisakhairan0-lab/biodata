<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php $this->load->view('templates/header', ['judul' => 'Data Biodata']); ?>

<div class="page-header">
    <h2>Data Biodata</h2>
    <p>Kelola seluruh data biodata yang tersimpan.</p>
</div>

<div class="card">
    <div class="card-header">
        <h3>Daftar Biodata <span style="color:var(--text-muted);font-weight:400;font-size:13px">(<?= count($read) ?> data)</span></h3>
        <a href="<?= site_url('biodata/tambah') ?>" class="btn btn-primary btn-sm">➕ Tambah Biodata</a>
    </div>
    <div class="table-wrap">
        <?php if (empty($read)): ?>
        <div class="empty-state">
            <div class="empty-icon">📭</div>
            <p>Belum ada data biodata. <a href="<?= site_url('biodata/tambah') ?>" style="color:var(--accent2)">Tambahkan sekarang</a>.</p>
        </div>
        <?php else: ?>
        <table>
            <thead>
                <tr>
                    <th>#</th>
                    <th>Nama</th>
                    <th>Jenis Kelamin</th>
                    <th>Tempat, Tgl Lahir</th>
                    <th>No. Telepon</th>
                    <th>Email</th>
                    <th>Pekerjaan</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
            <?php $no = 1; foreach ($read as $row): ?>
                <tr>
                    <td style="color:var(--text-muted);font-family:'DM Mono',monospace;font-size:12px"><?= $no++ ?></td>
                    <td style="font-weight:600"><?= html_escape($row->nama) ?></td>
                    <td>
                        <span class="badge <?= $row->jenis_kelamin === 'Laki-laki' ? 'badge-laki' : 'badge-perempuan' ?>">
                            <?= $row->jenis_kelamin === 'Laki-laki' ? '♂' : '♀' ?> <?= $row->jenis_kelamin ?>
                        </span>
                    </td>
                    <td style="font-size:13px">
                        <?= html_escape($row->tempat_lahir) ?><br>
                        <span style="color:var(--text-muted);font-size:12px;font-family:'DM Mono',monospace">
                            <?= date('d M Y', strtotime($row->tanggal_lahir)) ?>
                        </span>
                    </td>
                    <td style="font-family:'DM Mono',monospace;font-size:13px"><?= html_escape($row->no_telepon) ?></td>
                    <td style="font-size:13px"><?= html_escape($row->email) ?></td>
                    <td style="font-size:13px;color:var(--text-muted)"><?= html_escape($row->pekerjaan ?: '-') ?></td>
                    <td>
                        <div style="display:flex;gap:6px">
                            <a href="<?= site_url('biodata/edit/' . $row->id) ?>" class="btn btn-warning btn-sm">✏️ Edit</a>
                            <a href="<?= site_url('biodata/hapus/' . $row->id) ?>" class="btn btn-danger btn-sm"
                               onclick="return confirm('Yakin ingin menghapus data <?= html_escape($row->nama) ?>?')">🗑️ Hapus</a>
                        </div>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<?php $this->load->view('templates/footer'); ?>
