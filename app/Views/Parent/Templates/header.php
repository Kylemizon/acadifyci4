<?php
$headerDashboardModel = new \App\Models\Parent_Models\DashboardModel();
$headerParent         = $headerDashboardModel->getParentByUserId((int) session()->get('user_id'));
$headerParentId       = (int) ($headerParent['parent_id'] ?? 0);
$headerChild          = $datasets['child'] ?? ($headerParentId > 0 ? $headerDashboardModel->getLinkedStudent($headerParentId) : null);
$headerNotifications  = $headerDashboardModel->getAnnouncements(5);
?>
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Acadify - Parent Portal</title>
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
        display: flex;
        align-items: center;
        gap: 0.5rem;
      }
      .brand .sidebar-toggle-inline {
        margin-left: auto;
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
      .sidebar-backdrop {
        display: none;
        position: fixed;
        inset: 0;
        background: rgba(2, 48, 71, 0.45);
        z-index: 999;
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
      .sidebar-restore-btn {
        display: none;
        position: fixed;
        top: 14px;
        left: 14px;
        z-index: 1001;
        background: #023047;
      }
      .layout.sidebar-hidden .sidebar-restore-btn {
        display: inline-flex;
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
      .parent-header {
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
      .parent-brand {
        display: flex;
        align-items: center;
        gap: 0.75rem;
      }
      .parent-brand img {
        width: 44px;
        height: 44px;
        border-radius: 10px;
        object-fit: cover;
        border: 1px solid rgba(255, 255, 255, 0.35);
      }
      .parent-brand-title {
        font-weight: 700;
        color: #fff;
        margin: 0;
        line-height: 1.1;
      }
      .parent-brand-sub {
        font-size: 0.8rem;
        color: rgba(255, 255, 255, 0.78);
        margin: 0;
      }
      .parent-child-chip {
        display: none;
        align-items: center;
        gap: 0.5rem;
        background: rgba(255, 255, 255, 0.14);
        border-radius: 999px;
        padding: 0.35rem 0.9rem 0.35rem 0.5rem;
        color: #fff;
      }
      .parent-child-chip .avatar-circle {
        width: 26px;
        height: 26px;
        font-size: 0.75rem;
      }
      .parent-child-chip-text { font-size: 0.8rem; line-height: 1.1; }
      .parent-child-chip-text small { color: rgba(255, 255, 255, 0.7); display: block; font-size: 0.68rem; }
      @media (min-width: 992px) {
        .parent-child-chip { display: inline-flex; }
      }
      .parent-profile {
        display: flex;
        align-items: center;
        gap: 0.65rem;
      }
      .avatar-circle {
        border-radius: 50%;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-weight: 700;
        color: #023047;
        background: #e9f4fa;
        flex-shrink: 0;
      }
      .parent-profile .avatar-circle {
        width: 42px;
        height: 42px;
        font-size: 1.05rem;
        background: rgba(255, 255, 255, 0.85);
        border: 2px solid rgba(255, 255, 255, 0.6);
      }
      .parent-profile-name {
        margin: 0;
        font-weight: 600;
        color: #fff;
      }
      .parent-profile-role {
        margin: 0;
        font-size: 0.78rem;
        color: rgba(255, 255, 255, 0.75);
      }
      .card-soft {
        border: 1px solid #e2edf3;
        border-radius: 12px;
      }
      @media (max-width: 900px) {
        .content { margin-left: 0; }
        .parent-header { flex-direction: column; align-items: flex-start; }
        .sidebar { width: min(260px, 82vw); box-shadow: 0 0 32px rgba(0, 0, 0, 0.25); }
        .layout:not(.sidebar-hidden) .sidebar-backdrop { display: block; }
      }
      .parent-hero {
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
      .parent-hero-eyebrow {
        text-transform: uppercase;
        font-size: 0.7rem;
        font-weight: 700;
        letter-spacing: 0.08em;
        color: rgba(255, 255, 255, 0.72);
        margin-bottom: 0.35rem;
      }
      .parent-hero-title { font-weight: 700; color: #fff; margin: 0 0 0.3rem; }
      .parent-hero-sub { margin: 0; color: rgba(255, 255, 255, 0.85); max-width: 52ch; }
      .parent-hero-badge {
        background: rgba(255, 255, 255, 0.18);
        color: #fff;
        font-weight: 600;
        padding: 0.4rem 0.85rem;
        border-radius: 999px;
      }
    </style>
  </head>
  <body>
    <div class="layout" id="parentLayout">
      <script>
        (function () {
          var isMobile = window.matchMedia('(max-width: 900px)').matches;
          var shouldHide = isMobile ? true : localStorage.getItem('parentSidebarHidden') === '1';
          if (shouldHide) {
            document.getElementById('parentLayout').classList.add('sidebar-hidden');
          }
        })();
      </script>
      <?= view('Parent/Templates/sidebar', ['activeMenu' => $activeMenu ?? '']) ?>
      <div class="sidebar-backdrop" id="sidebarBackdrop"></div>
      <button type="button" class="header-icon-btn sidebar-restore-btn" id="sidebarRestoreBtn" aria-label="Show sidebar">
        <i class="fas fa-bars"></i>
      </button>
      <main class="content">
        <header class="parent-header">
          <div class="parent-brand">
            <img src="<?= base_url('assets/')?>img/623381410_1468931061469393_6590592323862709608_n.jpg" alt="Acadify Logo">
            <div>
              <p class="parent-brand-title">Acadify Parent Portal</p>
              <p class="parent-brand-sub">School Year 2026-2027</p>
            </div>
          </div>
          <div class="d-flex align-items-center gap-3">
            <?php if ($headerChild): ?>
              <div class="parent-child-chip">
                <span class="avatar-circle"><?= esc(strtoupper(substr((string) ($headerChild['first_name'] ?? 'C'), 0, 1))) ?></span>
                <span class="parent-child-chip-text">
                  <?= esc(trim(($headerChild['first_name'] ?? '') . ' ' . ($headerChild['last_name'] ?? ''))) ?>
                  <small><?= esc((string) ($headerChild['grade_name'] ?? 'No grade on file')) ?></small>
                </span>
              </div>
            <?php endif; ?>
            <div class="dropdown">
              <button type="button" class="header-icon-btn" id="parentNotifBtn" data-bs-toggle="dropdown" aria-expanded="false" aria-label="Notifications">
                <i class="fas fa-bell"></i>
                <?php if (! empty($headerNotifications)): ?>
                  <span class="notif-badge"><?= esc((string) count($headerNotifications)) ?></span>
                <?php endif; ?>
              </button>
              <ul class="dropdown-menu dropdown-menu-end notif-dropdown-menu" aria-labelledby="parentNotifBtn">
                <li><h6 class="dropdown-header">Announcements</h6></li>
                <?php if (empty($headerNotifications)): ?>
                  <li><span class="dropdown-item-text text-muted">No announcements yet.</span></li>
                <?php else: ?>
                  <?php foreach ($headerNotifications as $notif): ?>
                    <li>
                      <a class="dropdown-item" href="<?= site_url('parent/announcements') ?>">
                        <div class="notif-item-title"><?= esc((string) ($notif['title'] ?? 'Announcement')) ?></div>
                        <div class="notif-item-time"><?= esc((string) ($notif['posted_date'] ?? '')) ?></div>
                      </a>
                    </li>
                  <?php endforeach; ?>
                <?php endif; ?>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-center fw-semibold" href="<?= site_url('parent/announcements') ?>">View all announcements</a></li>
              </ul>
            </div>
            <div class="parent-profile">
              <span class="avatar-circle"><i class="fas fa-user"></i></span>
              <div>
                <p class="parent-profile-name"><?= esc((string) session()->get('username')) ?></p>
                <p class="parent-profile-role">Parent Account</p>
              </div>
            </div>
          </div>
        </header>

        <?php
          $switcherChildren = $datasets['linkedChildren'] ?? [];
          $switcherChildId  = (int) ($datasets['child']['student_id'] ?? 0);
          $switcherMenuMap  = [
            'dashboard'         => 'parent/dashboard',
            'child-information' => 'parent/child-information',
            'enrollment'        => 'parent/enrollment',
            'attendance'        => 'parent/attendance',
            'grades'            => 'parent/grades',
            'announcements'     => 'parent/announcements',
            'payment-billing'   => 'parent/payment-billing',
          ];
          $switcherBase = site_url($switcherMenuMap[$activeMenu ?? ''] ?? 'parent/dashboard');
        ?>
        <?php if (count($switcherChildren) > 1): ?>
          <div class="d-flex align-items-center gap-2 mb-3 flex-wrap">
            <span class="text-muted small fw-semibold">Viewing child:</span>
            <?php foreach ($switcherChildren as $ch): ?>
              <?php $chId = (int) ($ch['student_id'] ?? 0); ?>
              <a href="<?= esc($switcherBase . '?child=' . $chId) ?>"
                 class="btn btn-sm <?= $chId === $switcherChildId ? 'btn-primary' : 'btn-outline-secondary' ?>">
                <?= esc(trim(($ch['first_name'] ?? '') . ' ' . ($ch['last_name'] ?? ''))) ?>
                <?php if (!empty($ch['grade_name'])): ?>
                  <span class="badge <?= $chId === $switcherChildId ? 'bg-light text-primary' : 'bg-secondary' ?> ms-1">
                    <?= esc((string) $ch['grade_name']) ?>
                  </span>
                <?php endif; ?>
              </a>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>

        <?php if (in_array($activeMenu ?? '', ['book-reservation', 'announcements', 'payment-billing'], true)): ?>
          <div class="parent-hero mb-3">
            <div>
              <div class="parent-hero-eyebrow">Parent &middot; <?= esc((string) ($title ?? 'Overview')) ?></div>
              <h3 class="parent-hero-title"><?= esc((string) ($title ?? 'Overview')) ?></h3>
              <p class="parent-hero-sub"><?= esc((string) ($purpose ?? '')) ?></p>
            </div>
            <span class="badge parent-hero-badge"><?= esc((string) ($summary['label'] ?? 'Parent')) ?></span>
          </div>
        <?php elseif (($activeMenu ?? '') !== 'dashboard'): ?>
          <div class="d-flex align-items-center justify-content-between mb-3">
            <div>
              <h3 class="mb-1"><?= esc((string) ($title ?? 'Dashboard')) ?></h3>
              <p class="text-muted mb-0">Hello, <?= esc((string) session()->get('username')) ?>.</p>
            </div>
            <span class="badge text-bg-primary"><?= esc((string) ($summary['label'] ?? 'Parent')) ?></span>
          </div>
        <?php endif; ?>
