<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Acadify - Parent Portal</title>
    <link rel="stylesheet" href="<?= base_url('assets/')?>css/bootstrap.min.css" />
    <style>
      body {
        margin: 0;
        font-family: "Public Sans", sans-serif;
        background: #f4f9fc;
      }
      .layout {
        min-height: 100vh;
        display: grid;
        grid-template-columns: 260px 1fr;
      }
      .sidebar {
        background: linear-gradient(180deg, #023047 0%, #156b84 100%);
        color: #fff;
        padding: 1.25rem;
      }
      .brand {
        font-weight: 700;
        font-size: 1.2rem;
        margin-bottom: 1.2rem;
      }
      .menu-link {
        display: block;
        color: #e9f7fc;
        text-decoration: none;
        padding: 0.6rem 0.75rem;
        border-radius: 8px;
        margin-bottom: 0.35rem;
      }
      .menu-link:hover,
      .menu-link.active {
        background: rgba(255, 255, 255, 0.18);
        color: #fff;
      }
      .content { padding: 1.5rem; }
      .card-soft {
        border: 1px solid #e2edf3;
        border-radius: 12px;
      }
      @media (max-width: 900px) {
        .layout { grid-template-columns: 1fr; }
      }
    </style>
  </head>
  <body>
    <div class="layout">
      <?= view('Parent/Templates/sidebar', ['activeMenu' => $activeMenu ?? '']) ?>
      <main class="content">
        <div class="d-flex align-items-center justify-content-between mb-3">
          <div>
            <h3 class="mb-1"><?= esc((string) ($title ?? 'Dashboard')) ?></h3>
            <p class="text-muted mb-0">Hello, <?= esc((string) session()->get('username')) ?>.</p>
          </div>
          <span class="badge text-bg-primary"><?= esc((string) ($summary['label'] ?? 'Parent')) ?></span>
        </div>
