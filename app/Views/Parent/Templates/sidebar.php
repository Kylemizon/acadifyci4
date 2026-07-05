<aside class="sidebar">
  <div class="brand">Parent Dashboard</div>
  <a href="<?= site_url('parent/dashboard') ?>" class="menu-link <?= ($activeMenu ?? '') === 'dashboard' ? 'active' : '' ?>">Dashboard</a>
  <a href="<?= site_url('parent/child-information') ?>" class="menu-link <?= ($activeMenu ?? '') === 'child-information' ? 'active' : '' ?>">Child Information</a>
  <a href="<?= site_url('parent/enrollment') ?>" class="menu-link <?= ($activeMenu ?? '') === 'enrollment' ? 'active' : '' ?>">Enrollment</a>
  <a href="<?= site_url('parent/attendance') ?>" class="menu-link <?= ($activeMenu ?? '') === 'attendance' ? 'active' : '' ?>">Attendance Monitoring</a>
  <a href="<?= site_url('parent/grades') ?>" class="menu-link <?= ($activeMenu ?? '') === 'grades' ? 'active' : '' ?>">Grades Monitoring</a>
  <a href="<?= site_url('parent/book-reservation') ?>" class="menu-link <?= ($activeMenu ?? '') === 'book-reservation' ? 'active' : '' ?>">Book Reservation</a>
  <a href="<?= site_url('parent/announcements') ?>" class="menu-link <?= ($activeMenu ?? '') === 'announcements' ? 'active' : '' ?>">Announcements</a>
  <a href="<?= site_url('auth/logout') ?>" class="menu-link">Logout</a>
</aside>
