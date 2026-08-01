<aside class="sidebar">
  <div class="brand">
    <i class="fas fa-user-friends"></i> Parent Portal
    <button type="button" class="header-icon-btn sidebar-toggle-inline" id="sidebarToggleBtn" aria-label="Toggle sidebar">
      <i class="fas fa-bars"></i>
    </button>
  </div>
  <a href="<?= site_url('parent/dashboard') ?>" class="menu-link <?= ($activeMenu ?? '') === 'dashboard' ? 'active' : '' ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
  <a href="<?= site_url('parent/child-information') ?>" class="menu-link <?= ($activeMenu ?? '') === 'child-information' ? 'active' : '' ?>"><i class="fas fa-child"></i> Child Information</a>
  <a href="<?= site_url('parent/enrollment') ?>" class="menu-link <?= ($activeMenu ?? '') === 'enrollment' ? 'active' : '' ?>"><i class="fas fa-file-signature"></i> Enrollment</a>
  <a href="<?= site_url('parent/attendance') ?>" class="menu-link <?= ($activeMenu ?? '') === 'attendance' ? 'active' : '' ?>"><i class="fas fa-clipboard-check"></i> Attendance Monitoring</a>
  <a href="<?= site_url('parent/grades') ?>" class="menu-link <?= ($activeMenu ?? '') === 'grades' ? 'active' : '' ?>"><i class="fas fa-chart-bar"></i> Grades Monitoring</a>
  <a href="<?= site_url('parent/book-reservation') ?>" class="menu-link <?= ($activeMenu ?? '') === 'book-reservation' ? 'active' : '' ?>"><i class="fas fa-book"></i> Book Reservation</a>
  <a href="<?= site_url('parent/payment-billing') ?>" class="menu-link <?= ($activeMenu ?? '') === 'payment-billing' ? 'active' : '' ?>"><i class="fas fa-money-bill"></i> Payment &amp; Billing</a>
  <a href="<?= site_url('parent/announcements') ?>" class="menu-link <?= ($activeMenu ?? '') === 'announcements' ? 'active' : '' ?>"><i class="fas fa-bullhorn"></i> Announcements</a>
  <a href="<?= site_url('auth/logout') ?>" class="menu-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
</aside>
