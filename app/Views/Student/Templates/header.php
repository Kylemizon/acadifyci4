<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Acadify - Student Portal</title>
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
      .content {
        padding: 1.5rem;
      }
      .student-header {
        background: #ffffff;
        border: 1px solid #e2edf3;
        border-radius: 12px;
        padding: 0.85rem 1rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1rem;
      }
      .student-brand {
        display: flex;
        align-items: center;
        gap: 0.75rem;
      }
      .student-brand img {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        object-fit: cover;
        border: 1px solid #d5e7f2;
      }
      .student-brand-title {
        font-weight: 700;
        color: #023047;
        margin: 0;
        line-height: 1.1;
      }
      .student-brand-sub {
        font-size: 0.8rem;
        color: #5f7d90;
        margin: 0;
      }
      .student-profile {
        display: flex;
        align-items: center;
        gap: 0.65rem;
      }
      .student-profile img {
        width: 42px;
        height: 42px;
        border-radius: 50%;
        object-fit: cover;
        border: 2px solid #8ac3da;
      }
      .student-profile-name {
        margin: 0;
        font-weight: 600;
        color: #24495f;
      }
      .student-profile-role {
        margin: 0;
        font-size: 0.78rem;
        color: #6f8d9f;
      }
      .card-soft {
        border: 1px solid #e2edf3;
        border-radius: 12px;
      }
      .readonly-form .form-control[readonly],
      .readonly-form .form-select:disabled {
        background: #f8fbfd;
      }
      @media (max-width: 900px) {
        .layout { grid-template-columns: 1fr; }
        .student-header { flex-direction: column; align-items: flex-start; }
      }
    </style>
  </head>
  <body>
    <div class="layout">
      <?= view('Student/Templates/sidebar', ['activeMenu' => $activeMenu ?? '']) ?>
      <main class="content">
        <header class="student-header">
          <div class="student-brand">
            <img src="<?= base_url('assets/')?>img/623381410_1468931061469393_6590592323862709608_n.jpg" alt="Acadify Logo">
            <div>
              <p class="student-brand-title">Acadify Student Portal</p>
              <p class="student-brand-sub">School Year 2026-2027</p>
            </div>
          </div>
          <div class="student-profile">
            <img src="<?= base_url('assets/')?>img/profile.jpg" alt="Student Profile">
            <div>
              <p class="student-profile-name"><?= esc((string) session()->get('username')) ?></p>
              <p class="student-profile-role">Student Account</p>
            </div>
          </div>
        </header>

        <div class="d-flex align-items-center justify-content-between mb-3">
          <div>
            <h3 class="mb-1"><?= esc((string) ($title ?? 'Dashboard')) ?></h3>
            <p class="text-muted mb-0">Hello, <?= esc((string) session()->get('username')) ?>.</p>
          </div>
          <span class="badge text-bg-primary"><?= esc((string) ($summary['label'] ?? 'Student')) ?></span>
        </div>
