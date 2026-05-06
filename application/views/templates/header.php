<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($judul) ? $judul . ' — BiodataApp' : 'BiodataApp'; ?></title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=DM+Mono:wght@400;500&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg: #0f1117;
            --surface: #1a1d27;
            --surface2: #222537;
            --border: #2e3148;
            --accent: #6c63ff;
            --accent2: #a78bfa;
            --success: #22c55e;
            --danger: #ef4444;
            --warning: #f59e0b;
            --text: #e2e8f0;
            --text-muted: #8892a4;
            --radius: 12px;
            --shadow: 0 4px 24px rgba(0,0,0,0.4);
        }
        * { margin:0; padding:0; box-sizing:border-box; }
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--bg);
            color: var(--text);
            min-height: 100vh;
            display: flex;
        }
        /* Sidebar */
        .sidebar {
            width: 240px;
            background: var(--surface);
            border-right: 1px solid var(--border);
            display: flex;
            flex-direction: column;
            position: fixed;
            top: 0; left: 0; bottom: 0;
            z-index: 100;
        }
        .sidebar-brand {
            padding: 24px 20px 20px;
            border-bottom: 1px solid var(--border);
        }
        .sidebar-brand h1 {
            font-size: 18px;
            font-weight: 700;
            color: var(--text);
            letter-spacing: -0.3px;
        }
        .sidebar-brand h1 span {
            color: var(--accent2);
        }
        .sidebar-brand p {
            font-size: 11px;
            color: var(--text-muted);
            margin-top: 3px;
            font-family: 'DM Mono', monospace;
        }
        .sidebar-nav {
            flex: 1;
            padding: 12px 10px;
        }
        .nav-label {
            font-size: 10px;
            text-transform: uppercase;
            letter-spacing: 1.2px;
            color: var(--text-muted);
            padding: 8px 10px 6px;
            font-weight: 600;
        }
        .nav-item {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 8px;
            color: var(--text-muted);
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.15s;
            margin-bottom: 2px;
        }
        .nav-item:hover { background: var(--surface2); color: var(--text); }
        .nav-item.active { background: rgba(108,99,255,0.15); color: var(--accent2); }
        .nav-item .icon { font-size: 16px; width: 20px; text-align: center; }
        .sidebar-footer {
            padding: 16px;
            border-top: 1px solid var(--border);
        }
        .user-card {
            display: flex;
            align-items: center;
            gap: 10px;
            padding: 10px 12px;
            border-radius: 8px;
            background: var(--surface2);
        }
        .user-avatar {
            width: 32px; height: 32px;
            border-radius: 50%;
            background: linear-gradient(135deg, var(--accent), var(--accent2));
            display: flex; align-items: center; justify-content: center;
            font-size: 13px; font-weight: 700; color: white;
            flex-shrink: 0;
        }
        .user-info { flex: 1; min-width: 0; }
        .user-name { font-size: 13px; font-weight: 600; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
        .user-role {
            font-size: 10px; color: var(--text-muted); text-transform: capitalize;
            font-family: 'DM Mono', monospace;
        }
        .logout-btn {
            background: none; border: none;
            color: var(--text-muted); cursor: pointer;
            font-size: 16px; padding: 4px;
            transition: color 0.15s;
        }
        .logout-btn:hover { color: var(--danger); }
        /* Main */
        .main {
            margin-left: 240px;
            flex: 1;
            padding: 32px;
            max-width: calc(100vw - 240px);
        }
        .page-header {
            margin-bottom: 28px;
        }
        .page-header h2 {
            font-size: 24px;
            font-weight: 700;
            letter-spacing: -0.4px;
        }
        .page-header p {
            font-size: 14px;
            color: var(--text-muted);
            margin-top: 4px;
        }
        /* Alert */
        .alert {
            padding: 12px 16px;
            border-radius: var(--radius);
            margin-bottom: 20px;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        .alert-success { background: rgba(34,197,94,0.12); color: #4ade80; border: 1px solid rgba(34,197,94,0.2); }
        .alert-danger  { background: rgba(239,68,68,0.12);  color: #f87171; border: 1px solid rgba(239,68,68,0.2); }
        /* Card */
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            overflow: hidden;
        }
        .card-header {
            padding: 18px 20px;
            border-bottom: 1px solid var(--border);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }
        .card-header h3 { font-size: 15px; font-weight: 600; }
        .card-body { padding: 20px; }
        /* Table */
        .table-wrap { overflow-x: auto; }
        table { width: 100%; border-collapse: collapse; }
        th {
            text-align: left;
            font-size: 11px;
            text-transform: uppercase;
            letter-spacing: 0.8px;
            color: var(--text-muted);
            padding: 12px 14px;
            border-bottom: 1px solid var(--border);
            font-weight: 600;
        }
        td {
            padding: 13px 14px;
            font-size: 14px;
            border-bottom: 1px solid rgba(46,49,72,0.5);
            vertical-align: middle;
        }
        tr:last-child td { border-bottom: none; }
        tr:hover td { background: rgba(255,255,255,0.02); }
        /* Badge */
        .badge {
            display: inline-flex; align-items: center;
            padding: 3px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            font-family: 'DM Mono', monospace;
        }
        .badge-laki { background: rgba(99,179,237,0.15); color: #63b3ed; }
        .badge-perempuan { background: rgba(246,135,179,0.15); color: #f687b3; }
        /* Buttons */
        .btn {
            display: inline-flex; align-items: center; gap: 6px;
            padding: 9px 16px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            border: none;
            cursor: pointer;
            transition: all 0.15s;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        .btn-primary { background: var(--accent); color: white; }
        .btn-primary:hover { background: #7c74ff; }
        .btn-warning { background: rgba(245,158,11,0.15); color: var(--warning); border: 1px solid rgba(245,158,11,0.25); }
        .btn-warning:hover { background: rgba(245,158,11,0.25); }
        .btn-danger  { background: rgba(239,68,68,0.12);  color: var(--danger);  border: 1px solid rgba(239,68,68,0.2); }
        .btn-danger:hover { background: rgba(239,68,68,0.25); }
        .btn-ghost { background: var(--surface2); color: var(--text-muted); border: 1px solid var(--border); }
        .btn-ghost:hover { color: var(--text); border-color: #3e4160; }
        .btn-sm { padding: 6px 12px; font-size: 12px; }
        /* Form */
        .form-group { margin-bottom: 20px; }
        .form-label { display: block; font-size: 13px; font-weight: 600; color: var(--text-muted); margin-bottom: 7px; }
        .form-control, .form-select {
            width: 100%;
            padding: 10px 14px;
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 8px;
            color: var(--text);
            font-size: 14px;
            font-family: 'Plus Jakarta Sans', sans-serif;
            transition: border-color 0.15s;
            outline: none;
        }
        .form-control:focus, .form-select:focus { border-color: var(--accent); box-shadow: 0 0 0 3px rgba(108,99,255,0.15); }
        .form-select { cursor: pointer; }
        textarea.form-control { resize: vertical; min-height: 80px; }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 16px; }
        .form-actions { display: flex; gap: 10px; margin-top: 24px; }
        /* Stats */
        .stats-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 16px; margin-bottom: 28px; }
        .stat-card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 20px;
            display: flex;
            align-items: center;
            gap: 16px;
        }
        .stat-icon {
            width: 48px; height: 48px;
            border-radius: 12px;
            display: flex; align-items: center; justify-content: center;
            font-size: 22px;
            flex-shrink: 0;
        }
        .stat-icon-purple { background: rgba(108,99,255,0.15); }
        .stat-icon-green  { background: rgba(34,197,94,0.12); }
        .stat-icon-blue   { background: rgba(99,179,237,0.12); }
        .stat-value { font-size: 28px; font-weight: 700; line-height: 1; }
        .stat-label { font-size: 13px; color: var(--text-muted); margin-top: 4px; }
        /* No data */
        .empty-state {
            text-align: center;
            padding: 48px 20px;
            color: var(--text-muted);
        }
        .empty-state .empty-icon { font-size: 40px; margin-bottom: 12px; }
        .empty-state p { font-size: 14px; }
    </style>
</head>
<body>

<aside class="sidebar">
    <div class="sidebar-brand">
        <h1>Biodata<span>App</span></h1>
        <p>v1.0 · CodeIgniter 3</p>
    </div>
    <nav class="sidebar-nav">
        <div class="nav-label">Menu</div>
        <a href="<?= site_url('dashboard') ?>" class="nav-item <?= ($this->uri->segment(1) == 'dashboard') ? 'active' : '' ?>">
            <span class="icon">📊</span> Dashboard
        </a>
        <a href="<?= site_url('biodata') ?>" class="nav-item <?= ($this->uri->segment(1) == 'biodata') ? 'active' : '' ?>">
            <span class="icon">👤</span> Data Biodata
        </a>
    </nav>
    <div class="sidebar-footer">
        <div class="user-card">
            <div class="user-avatar">
                <?= strtoupper(substr($this->session->userdata('username') ?: 'U', 0, 1)) ?>
            </div>
            <div class="user-info">
                <div class="user-name"><?= $this->session->userdata('nama_lengkap') ?: $this->session->userdata('username') ?></div>
                <div class="user-role"><?= $this->session->userdata('role') ?: 'user' ?></div>
            </div>
            <a href="<?= site_url('auth/logout') ?>" class="logout-btn" title="Logout">⏏</a>
        </div>
    </div>
</aside>

<main class="main">

<?php if ($this->session->flashdata('success')): ?>
<div class="alert alert-success">✓ <?= $this->session->flashdata('success') ?></div>
<?php endif; ?>
<?php if ($this->session->flashdata('error')): ?>
<div class="alert alert-danger">✕ <?= $this->session->flashdata('error') ?></div>
<?php endif; ?>
