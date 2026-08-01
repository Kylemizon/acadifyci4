<?php
$headerDashboardModel = new \App\Models\Student_Models\DashboardModel();
$headerNotifications = $headerDashboardModel->getAnnouncements(5);

$headerStudent = $headerDashboardModel->getStudentByUserId((int) session()->get('user_id'));
$headerStudentId = (int) ($headerStudent['student_id'] ?? 0);
$headerProfile = $headerStudentId > 0 ? $headerDashboardModel->getStudentProfile($headerStudentId) : null;
$headerPhotoPath = (string) ($headerProfile['photo'] ?? '');
$headerPhotoFile = $headerPhotoPath !== '' ? basename($headerPhotoPath) : '';
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Acadify - Student Portal</title>
    <script src="<?= base_url('assets/')?>js/plugin/webfont/webfont.min.js"></script>
    <script>
      WebFont.load({
        custom: {
          families: [
            "Font Awesome 5 Solid",
            "Font Awesome 5 Regular",
            "Font Awesome 5 Brands",
          ],
          urls: ["<?= base_url('assets/')?>css/fonts.min.css"],
        },
      });
    </script>
    <link rel="stylesheet" href="<?= base_url('assets/')?>css/bootstrap.min.css" />
    <style>
      body {
        margin: 0;
        font-family: "Public Sans", sans-serif;
        background: #f4f9fc;
      }
      .layout {
        min-height: 100vh;
      }
      .sidebar {
        position: fixed;
        top: 0;
        left: 0;
        width: 260px;
        height: 100vh;
        overflow-y: auto;
        background: linear-gradient(180deg, #023047 0%, #156b84 100%);
        color: #fff;
        padding: 1.25rem;
        z-index: 1000;
        transition: transform 0.25s ease;
      }
      .layout.sidebar-hidden .sidebar {
        transform: translateX(-100%);
      }
      .brand {
        font-weight: 700;
        font-size: 1.2rem;
        margin-bottom: 1.2rem;
      }
      .menu-link {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        color: #e9f7fc;
        text-decoration: none;
        padding: 0.6rem 0.75rem;
        border-radius: 8px;
        margin-bottom: 0.35rem;
      }
      .menu-link i {
        width: 18px;
        text-align: center;
        color: rgba(255, 255, 255, 0.75);
      }
      .menu-link:hover,
      .menu-link.active {
        background: rgba(255, 255, 255, 0.18);
        color: #fff;
      }
      .menu-link:hover i,
      .menu-link.active i {
        color: #fff;
      }
      .content {
        margin-left: 260px;
        padding: 1.5rem;
        transition: margin-left 0.25s ease;
      }
      .layout.sidebar-hidden .content {
        margin-left: 0;
      }
      .header-icon-btn {
        background: rgba(255, 255, 255, 0.16);
        border: none;
        color: #fff;
        width: 40px;
        height: 40px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.05rem;
        cursor: pointer;
        flex-shrink: 0;
        position: relative;
      }
      .header-icon-btn:hover {
        background: rgba(255, 255, 255, 0.3);
      }
      .notif-badge {
        position: absolute;
        top: -4px;
        right: -4px;
        background: #e63946;
        color: #fff;
        font-size: 0.65rem;
        font-weight: 700;
        min-width: 18px;
        height: 18px;
        border-radius: 999px;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 0 4px;
        border: 2px solid #14738c;
      }
      .notif-dropdown-menu {
        min-width: 320px;
        max-height: 380px;
        overflow-y: auto;
        padding: 0.5rem 0;
        border-radius: 12px;
        border: 1px solid #e2edf3;
        box-shadow: 0 16px 36px rgba(2, 48, 71, 0.2);
      }
      .notif-item-title {
        font-weight: 600;
        color: #23495f;
        font-size: 0.88rem;
        white-space: normal;
      }
      .notif-item-time {
        font-size: 0.75rem;
        color: #6f8d9f;
      }
      .student-header {
        background: linear-gradient(135deg, #023047 0%, #156b84 55%, #219ebc 100%);
        border: none;
        border-radius: 14px;
        padding: 0.9rem 1.15rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        margin-bottom: 1rem;
        box-shadow: 0 14px 32px rgba(2, 48, 71, 0.22);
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
        border: 1px solid rgba(255, 255, 255, 0.35);
      }
      .student-brand-title {
        font-weight: 700;
        color: #fff;
        margin: 0;
        line-height: 1.1;
      }
      .student-brand-sub {
        font-size: 0.8rem;
        color: rgba(255, 255, 255, 0.78);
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
        border: 2px solid rgba(255, 255, 255, 0.6);
      }
      .student-profile-name {
        margin: 0;
        font-weight: 600;
        color: #fff;
      }
      .student-profile-role {
        margin: 0;
        font-size: 0.78rem;
        color: rgba(255, 255, 255, 0.75);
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
        .content { margin-left: 0; }
        .student-header { flex-direction: column; align-items: flex-start; }
      }
      .student-hero {
        background: linear-gradient(135deg, #023047 0%, #14738c 60%, #219ebc 100%);
        color: #fff;
        border-radius: 14px;
        padding: 1.25rem 1.5rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 1rem;
        flex-wrap: wrap;
        box-shadow: 0 14px 32px rgba(2, 48, 71, 0.2);
      }
      .student-hero-eyebrow {
        text-transform: uppercase;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        color: rgba(255, 255, 255, 0.72);
        margin-bottom: 0.35rem;
      }
      .student-hero-title { font-weight: 700; color: #fff; margin: 0 0 0.3rem; }
      .student-hero-sub { margin: 0; color: rgba(255, 255, 255, 0.85); max-width: 52ch; }
      .student-hero-badge {
        background: rgba(255, 255, 255, 0.18);
        color: #fff;
        font-weight: 600;
        padding: 0.4rem 0.85rem;
        border-radius: 999px;
      }
    </style>
  </head>
  <body>
    <div class="layout" id="studentLayout">
      <script>
        if (localStorage.getItem('studentSidebarHidden') === '1') {
          document.getElementById('studentLayout').classList.add('sidebar-hidden');
        }
      </script>
      <?= view('Student/Templates/sidebar', ['activeMenu' => $activeMenu ?? '']) ?>
      <main class="content">
        <header class="student-header">
          <div class="student-brand">
            <button type="button" class="header-icon-btn" id="sidebarToggleBtn" aria-label="Toggle sidebar">
              <i class="fas fa-bars"></i>
            </button>
            <img src="<?= base_url('assets/')?>img/623381410_1468931061469393_6590592323862709608_n.jpg" alt="Acadify Logo">
            <div>
              <p class="student-brand-title">Acadify Student Portal</p>
              <p class="student-brand-sub">School Year 2026-2027</p>
            </div>
          </div>
          <div class="d-flex align-items-center gap-3">
            <div class="dropdown">
              <button type="button" class="header-icon-btn" id="studentNotifBtn" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifications">
                <i class="fas fa-bell"></i>
                <?php if (! empty($headerNotifications)): ?>
                  <span class="notif-badge"><?= esc((string) count($headerNotifications)) ?></span>
                <?php endif; ?>
              </button>
              <ul class="dropdown-menu dropdown-menu-end notif-dropdown-menu" aria-labelledby="studentNotifBtn">
                <li><h6 class="dropdown-header">Announcements</h6></li>
                <?php if (empty($headerNotifications)): ?>
                  <li><span class="dropdown-item-text text-muted">No announcements yet.</span></li>
                <?php else: ?>
                  <?php foreach ($headerNotifications as $notif): ?>
                    <li>
                      <a class="dropdown-item" href="<?= site_url('student/announcements') ?>">
                        <div class="notif-item-title"><?= esc((string) ($notif['title'] ?? 'Announcement')) ?></div>
                        <div class="notif-item-time"><?= esc((string) ($notif['posted_date'] ?? '')) ?></div>
                      </a>
                    </li>
                  <?php endforeach; ?>
                <?php endif; ?>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-center fw-semibold" href="<?= site_url('student/announcements') ?>">View all announcements</a></li>
              </ul>
            </div>
            <div class="student-profile">
              <?php if ($headerPhotoFile !== ''): ?>
                <img src="<?= esc(site_url('student/photo/' . rawurlencode($headerPhotoFile))) ?>" alt="Student Profile">
              <?php else: ?>
                <img src="<?= base_url('assets/')?>img/profile.jpg" alt="Student Profile">
              <?php endif; ?>
              <div>
                <p class="student-profile-name"><?= esc((string) session()->get('username')) ?></p>
                <p class="student-profile-role">Student Account</p>
              </div>
            </div>
          </div>
        </header>

        <?php if (in_array($activeMenu ?? '', ['book-reservation', 'announcements', 'payment-billing'], true)): ?>
          <div class="student-hero mb-3">
            <div>
              <div class="student-hero-eyebrow">Student &middot; <?= esc((string) ($title ?? 'Overview')) ?></div>
              <h3 class="student-hero-title"><?= esc((string) ($title ?? 'Overview')) ?></h3>
              <p class="student-hero-sub"><?= esc((string) ($purpose ?? '')) ?></p>
            </div>
            <span class="badge student-hero-badge"><?= esc((string) ($summary['label'] ?? 'Student')) ?></span>
          </div>
        <?php elseif (($activeMenu ?? '') !== 'dashboard'): ?>
          <div class="d-flex align-items-center justify-content-between mb-3">
            <div>
              <h3 class="mb-1"><?= esc((string) ($title ?? 'Dashboard')) ?></h3>
              <p class="text-muted mb-0">Hello, <?= esc((string) session()->get('username')) ?>.</p>
            </div>
            <span class="badge text-bg-primary"><?= esc((string) ($summary['label'] ?? 'Student')) ?></span>
          </div>
        <?php endif; ?>
