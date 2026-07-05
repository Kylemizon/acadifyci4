<aside class="sidebar">
  <div class="brand">Student Dashboard</div>
  <a href="<?= site_url('student/dashboard') ?>" class="menu-link <?= ($activeMenu ?? '') === 'dashboard' ? 'active' : '' ?>">Dashboard</a>
  <a href="<?= site_url('student/profile') ?>" class="menu-link <?= ($activeMenu ?? '') === 'profile' ? 'active' : '' ?>">My Profile</a>
  <a href="<?= site_url('student/enrollment') ?>" class="menu-link <?= ($activeMenu ?? '') === 'enrollment' ? 'active' : '' ?>">Enrollment</a>
  <a href="<?= site_url('student/grades') ?>" class="menu-link <?= ($activeMenu ?? '') === 'grades' ? 'active' : '' ?>">Grades</a>
  <a href="<?= site_url('student/attendance') ?>" class="menu-link <?= ($activeMenu ?? '') === 'attendance' ? 'active' : '' ?>">Attendance</a>
  <a href="<?= site_url('student/book-reservation') ?>" class="menu-link <?= ($activeMenu ?? '') === 'book-reservation' ? 'active' : '' ?>">Book Reservation</a>
  <a href="<?= site_url('student/announcements') ?>" class="menu-link <?= ($activeMenu ?? '') === 'announcements' ? 'active' : '' ?>">Announcements</a>
  <a href="<?= site_url('auth/logout') ?>" class="menu-link">Logout</a>
</aside>
