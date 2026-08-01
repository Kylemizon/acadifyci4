<aside class="sidebar">
  <div class="brand">Student Dashboard</div>
  <a href="<?= site_url('student/dashboard') ?>" class="menu-link <?= ($activeMenu ?? '') === 'dashboard' ? 'active' : '' ?>"><i class="fas fa-tachometer-alt"></i> Dashboard</a>
  <a href="<?= site_url('student/profile') ?>" class="menu-link <?= ($activeMenu ?? '') === 'profile' ? 'active' : '' ?>"><i class="fas fa-user-circle"></i> My Profile</a>
  <a href="<?= site_url('student/enrollment') ?>" class="menu-link <?= ($activeMenu ?? '') === 'enrollment' ? 'active' : '' ?>"><i class="fas fa-file-signature"></i> Enrollment</a>
  <a href="<?= site_url('student/grades') ?>" class="menu-link <?= ($activeMenu ?? '') === 'grades' ? 'active' : '' ?>"><i class="fas fa-chart-bar"></i> Grades</a>
  <a href="<?= site_url('student/attendance') ?>" class="menu-link <?= ($activeMenu ?? '') === 'attendance' ? 'active' : '' ?>"><i class="fas fa-clipboard-check"></i> Attendance</a>
  <a href="<?= site_url('student/book-reservation') ?>" class="menu-link <?= ($activeMenu ?? '') === 'book-reservation' ? 'active' : '' ?>"><i class="fas fa-book"></i> Book Reservation</a>
  <a href="<?= site_url('student/payment-billing') ?>" class="menu-link <?= ($activeMenu ?? '') === 'payment-billing' ? 'active' : '' ?>"><i class="fas fa-money-bill"></i> Payment &amp; Billing</a>
  <a href="<?= site_url('student/announcements') ?>" class="menu-link <?= ($activeMenu ?? '') === 'announcements' ? 'active' : '' ?>"><i class="fas fa-bullhorn"></i> Announcements</a>
  <a href="<?= site_url('auth/logout') ?>" class="menu-link"><i class="fas fa-sign-out-alt"></i> Logout</a>
</aside>
