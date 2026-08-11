<?php
$sidebarAcademicContext = (new \App\Models\AcademicCalendarModel())->getContext();
$sidebarSchoolYearChip = ($sidebarAcademicContext['has_active_school_year'] ?? false)
  ? 'SY ' . $sidebarAcademicContext['school_year'] . (($sidebarAcademicContext['phase_label'] ?? null) !== null ? ' · ' . $sidebarAcademicContext['term_name'] . ' - ' . $sidebarAcademicContext['phase_label'] : '')
  : 'No active school year set';

$currentPath = trim(uri_string(), '/');
$activeTab = (string) (service('request')->getGet('tab') ?? '');
$activeMenu = isset($activeMenu) ? (string) $activeMenu : $activeTab;

$storedClassListUrl = (string) (session()->get('teacher_class_list_url') ?? '');
$defaultClassListUrl = base_url('teacher/class-list');
$classListUrl = $storedClassListUrl !== '' ? $storedClassListUrl : $defaultClassListUrl;

$storedGradesContext = session()->get('teacher_grades_context');
$storedGradesContext = is_array($storedGradesContext) ? $storedGradesContext : [];
$gradeContextQuery = array_filter([
  'schedule_id' => (int) ($storedGradesContext['schedule_id'] ?? 0) > 0 ? (int) ($storedGradesContext['schedule_id'] ?? 0) : null,
  'assign_id' => (int) ($storedGradesContext['assign_id'] ?? 0) > 0 ? (int) ($storedGradesContext['assign_id'] ?? 0) : null,
  'quarter' => trim((string) ($storedGradesContext['quarter'] ?? '')) !== '' ? trim((string) ($storedGradesContext['quarter'] ?? '')) : null,
], static fn($value) => $value !== null && $value !== '');
$gradeQueryString = ! empty($gradeContextQuery) ? ('?' . http_build_query($gradeContextQuery)) : '';
$encodeGradesUrl = base_url('teacher/grades/encode' . $gradeQueryString);
$gradebookUrl = base_url('teacher/grades/gradebook/index' . $gradeQueryString);
$gradeSummaryUrl = base_url('teacher/grades/summary' . $gradeQueryString);
$gradeSubmissionUrl = base_url('teacher/grades/submission' . $gradeQueryString);

$isDashboard = $activeMenu === 'dashboard' || preg_match('#^teacher/dashboard$#', $currentPath) === 1;
$isClassList = $activeMenu === 'classes' || preg_match('#^teacher/class-list#', $currentPath) === 1;
$isClassDetails = preg_match('#^teacher/class-details#', $currentPath) === 1 || preg_match('#^teacher/class/\d+#', $currentPath) === 1;
$gradeTab = (string) (service('request')->getGet('grade_tab') ?? '');
$isGradeEncode = preg_match('#^teacher/grades/encode$#', $currentPath) === 1 || ($currentPath === 'teacher/grades' && ($gradeTab === '' || $gradeTab === 'encode'));
$isGradebook = preg_match('#^teacher/grades/gradebook(?:/index)?$#', $currentPath) === 1 || ($currentPath === 'teacher/grades' && $gradeTab === 'gradebook');
$isGradeSummary = preg_match('#^teacher/grades/summary(?:/index)?$#', $currentPath) === 1 || ($currentPath === 'teacher/grades' && $gradeTab === 'summary');
$isGradeSubmission = preg_match('#^teacher/grades/submission(?:/index)?$#', $currentPath) === 1 || ($currentPath === 'teacher/grades' && $gradeTab === 'submission');
$isGradeReportCards = preg_match('#^teacher/grades/report-cards$#', $currentPath) === 1 || ($currentPath === 'teacher/grades' && ($gradeTab === 'report-cards' || $gradeTab === 'report_cards'));
$isGrades = $activeMenu === 'grades' || $isGradeEncode || $isGradebook || $isGradeSummary || $isGradeSubmission || $isGradeReportCards;
$isAttendance = $activeMenu === 'attendance' || preg_match('#^teacher/attendance#', $currentPath) === 1;
$isAttendanceBare = $currentPath === 'teacher/attendance';
$isAttendanceTake = preg_match('#^teacher/attendance(?:/take)?$#', $currentPath) === 1 || ($isAttendanceBare && (string) (service('request')->getGet('attendance_tab') ?? 'take') === 'take');
$isAttendanceSheet = preg_match('#^teacher/attendance/sheet$#', $currentPath) === 1 || ($isAttendanceBare && (string) (service('request')->getGet('attendance_tab') ?? '') === 'sheet');
$isAttendanceSummary = preg_match('#^teacher/attendance/summary$#', $currentPath) === 1 || ($isAttendanceBare && (string) (service('request')->getGet('attendance_tab') ?? '') === 'summary');
$isAttendanceReports = preg_match('#^teacher/attendance/reports$#', $currentPath) === 1 || ($isAttendanceBare && (string) (service('request')->getGet('attendance_tab') ?? '') === 'reports');
$isAttendanceAlerts = preg_match('#^teacher/attendance/alerts$#', $currentPath) === 1 || ($isAttendanceBare && (string) (service('request')->getGet('attendance_tab') ?? '') === 'alerts');
$isAttendanceRecordsMenu = $isAttendanceSheet || $isAttendanceSummary || $isAttendanceReports;
$isReports = $activeMenu === 'reports' || preg_match('#^teacher/reports#', $currentPath) === 1;
$isRoomInfo = $activeMenu === 'room-info' || preg_match('#^teacher/room-info#', $currentPath) === 1;
$isNotifications = $activeMenu === 'notifications' || preg_match('#^teacher/notifications#', $currentPath) === 1;
$isAccount = $activeMenu === 'account' || preg_match('#^teacher/account#', $currentPath) === 1;

$sidebarTeacher = isset($teacher) && is_array($teacher) ? $teacher : [];
$sidebarTeacherId = (int) ($sidebarTeacher['teacher_id'] ?? 0);
$sidebarTeacherName = trim((string) (($sidebarTeacher['first_name'] ?? '') . ' ' . ($sidebarTeacher['last_name'] ?? '')));
$sidebarTeacherEmail = (string) ($sidebarTeacher['email'] ?? '');

$sidebarNotifications = [];
if ($sidebarTeacherId > 0) {
    $sidebarNotificationsModel = new \App\Models\Teacher_Models\NotificationsModel();
    $sidebarNotifications = $sidebarNotificationsModel->getNotifications($sidebarTeacherId);
}

?>

<!-- Sidebar -->
      <div class="sidebar" data-background-color="dark">
        <div class="sidebar-logo">
          <!-- Logo Header -->
          <div class="logo-header" data-background-color="dark">
            <a href="<?= base_url('/') ?>" class="logo acadify-logo">
              <img
                src="<?= base_url('assets/')?>img/623381410_1468931061469393_6590592323862709608_n.jpg"
                alt="Acadify Logo"
                class="acadify-logo-img"
              />
              <span class="brand-text">Acadify</span>
            </a>
            <div class="nav-toggle">
              <button class="btn btn-toggle toggle-sidebar">
                <i class="gg-menu-right"></i>
              </button>
              <button class="btn btn-toggle sidenav-toggler">
                <i class="gg-menu-left"></i>
              </button>
            </div>
            <button class="topbar-toggler more">
              <i class="gg-more-vertical-alt"></i>
            </button>
          </div>
          <!-- End Logo Header -->
        </div>
        <div class="sidebar-wrapper scrollbar scrollbar-inner">
          <div class="sidebar-content">
            <ul class="nav nav-secondary">
              <li class="nav-item<?= (isset($isDashboard) && $isDashboard) ? ' active' : '' ?>">
                <a href="<?= base_url('teacher/dashboard') ?>">
                  <i class="fas fa-tachometer-alt"></i>
                  <p>Dashboard</p>
                </a>
              </li>

              <li class="nav-item<?= (isset($isClassList) && $isClassList) ? ' active submenu' : '' ?>">
                <a data-bs-toggle="collapse" href="#classListMenu" aria-expanded="<?= (isset($isClassList) && $isClassList) ? 'true' : 'false' ?>">
                  <i class="fas fa-chalkboard"></i>
                  <p>Class List</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse<?= (isset($isClassList) && $isClassList) ? ' show' : '' ?>" id="classListMenu">
                  <ul class="nav nav-collapse">
                    <li class="<?= (isset($isClassDetails) && $isClassDetails) ? 'active' : '' ?>"><a href="<?= esc($classListUrl) ?>"><span class="sub-item">Students</span></a></li>
                  </ul>
                </div>
              </li>

              <li class="nav-item<?= (isset($isGrades) && $isGrades) ? ' active submenu' : '' ?>">
                <a data-bs-toggle="collapse" href="#gradesMenu" aria-expanded="<?= (isset($isGrades) && $isGrades) ? 'true' : 'false' ?>">
                  <i class="fas fa-clipboard"></i>
                  <p>Grades</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse<?= (isset($isGrades) && $isGrades) ? ' show' : '' ?>" id="gradesMenu">
                  <ul class="nav nav-collapse">
                    <li class="<?= (isset($isGradebook) && $isGradebook) ? 'active' : '' ?>"><a href="<?= esc($gradebookUrl) ?>"><span class="sub-item">Gradebook</span></a></li>
                    <li class="<?= (isset($isGradeEncode) && $isGradeEncode) ? 'active' : '' ?>"><a href="<?= esc($encodeGradesUrl) ?>"><span class="sub-item">Encode Grades</span></a></li>
                    <li class="<?= (isset($isGradeSubmission) && $isGradeSubmission) ? 'active' : '' ?>"><a href="<?= esc($gradeSubmissionUrl) ?>"><span class="sub-item">Grade Submission</span></a></li>
                    <li class="<?= (isset($isGradeSummary) && $isGradeSummary) ? 'active' : '' ?>"><a href="<?= esc($gradeSummaryUrl) ?>"><span class="sub-item">Reports</span></a></li>
                    <!-- <li class="<?= (isset($isGradeReportCards) && $isGradeReportCards) ? 'active' : '' ?>"><a href="<?= base_url('teacher/grades/report-cards') ?>"><span class="sub-item">Report Cards</span></a></li> -->
                  </ul>
                </div>
              </li>

              <li class="nav-item<?= (isset($isAttendance) && $isAttendance) ? ' active submenu' : '' ?>">
                <a data-bs-toggle="collapse" href="#attendanceMenu" aria-expanded="<?= (isset($isAttendance) && $isAttendance) ? 'true' : 'false' ?>">
                  <i class="fas fa-user-check"></i>
                  <p>Attendance</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse<?= (isset($isAttendance) && $isAttendance) ? ' show' : '' ?>" id="attendanceMenu">
                  <ul class="nav nav-collapse">
                    <li class="<?= (isset($isAttendanceTake) && $isAttendanceTake) ? 'active' : '' ?>"><a href="<?= base_url('teacher/attendance/take') ?>"><span class="sub-item">Take Attendance</span></a></li>
                    <li class="submenu<?= $isAttendanceRecordsMenu ? ' active' : '' ?>">
                      <a data-bs-toggle="collapse" href="#attendanceRecordsMenu" aria-expanded="<?= $isAttendanceRecordsMenu ? 'true' : 'false' ?>">
                        <span class="sub-item">Attendance Records</span>
                        <span class="caret"></span>
                      </a>
                      <div class="collapse<?= $isAttendanceRecordsMenu ? ' show' : '' ?>" id="attendanceRecordsMenu">
                        <ul class="nav nav-collapse subnav">
                          <li class="<?= (isset($isAttendanceSheet) && $isAttendanceSheet) ? 'active' : '' ?>"><a href="<?= base_url('teacher/attendance/sheet') ?>"><span class="sub-item">Sheet</span></a></li>
                          <li class="<?= (isset($isAttendanceSummary) && $isAttendanceSummary) ? 'active' : '' ?>"><a href="<?= base_url('teacher/attendance/summary') ?>"><span class="sub-item">Summary</span></a></li>
                          <li class="<?= (isset($isAttendanceReports) && $isAttendanceReports) ? 'active' : '' ?>"><a href="<?= base_url('teacher/attendance/reports') ?>"><span class="sub-item">Reports</span></a></li>
                        </ul>
                      </div>
                    </li>
                    <li class="<?= (isset($isAttendanceAlerts) && $isAttendanceAlerts) ? 'active' : '' ?>"><a href="<?= base_url('teacher/attendance/alerts') ?>"><span class="sub-item">Alerts</span></a></li>
                  </ul>
                </div>
              </li>

              <li class="nav-item<?= (isset($isReports) && $isReports) ? ' active submenu' : '' ?>">
                <a data-bs-toggle="collapse" href="#teacherReports" aria-expanded="<?= (isset($isReports) && $isReports) ? 'true' : 'false' ?>">
                  <i class="fas fa-file-alt"></i>
                  <p>Reports</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse<?= (isset($isReports) && $isReports) ? ' show' : '' ?>" id="teacherReports">
                  <ul class="nav nav-collapse">
                    <li class="<?= (isset($isReports) && $isReports) ? 'active' : '' ?>"><a href="<?= base_url('teacher/reports/school-register') ?>"><span class="sub-item">School Register</span></a></li>
                    <li class="<?= (isset($isReports) && $isReports) ? 'active' : '' ?>"><a href="<?= base_url('teacher/reports/daily-attendance') ?>"><span class="sub-item">Daily Attendance Report</span></a></li>
                    <li class="<?= (isset($isReports) && $isReports) ? 'active' : '' ?>"><a href="<?= base_url('teacher/reports/promotion') ?>"><span class="sub-item">Promotion Report</span></a></li>
                    <li class="<?= (isset($isReports) && $isReports) ? 'active' : '' ?>"><a href="<?= base_url('teacher/reports/learner-progress') ?>"><span class="sub-item">Learner Progress Report</span></a></li>
                  </ul>
                </div>
              </li>

              <li class="nav-item<?= (isset($isRoomInfo) && $isRoomInfo) ? ' active' : '' ?>">
                <a href="<?= base_url('teacher/room-info') ?>">
                  <i class="fas fa-door-open"></i>
                  <p>Room Information</p>
                </a>
              </li>

              <li class="nav-item<?= (isset($isNotifications) && $isNotifications) ? ' active' : '' ?>">
                <a href="<?= base_url('teacher/notifications') ?>">
                  <i class="fas fa-bell"></i>
                  <p>Notifications</p>
                </a>
              </li>

              <li class="nav-item<?= (isset($isAccount) && $isAccount) ? ' active submenu' : '' ?>">
                <a data-bs-toggle="collapse" href="#teacherAccount" aria-expanded="<?= (isset($isAccount) && $isAccount) ? 'true' : 'false' ?>">
                  <i class="fas fa-user-circle"></i>
                  <p>Account</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse<?= (isset($isAccount) && $isAccount) ? ' show' : '' ?>" id="teacherAccount">
                  <ul class="nav nav-collapse">
                    <li class="<?= (isset($isAccount) && $isAccount) ? 'active' : '' ?>"><a href="<?= base_url('teacher/account/profile') ?>"><span class="sub-item">My Profile</span></a></li>
                    <li class="<?= (isset($isAccount) && $isAccount) ? 'active' : '' ?>"><a href="<?= base_url('teacher/account/change-password') ?>"><span class="sub-item">Change Password</span></a></li>
                    <li class="<?= (isset($isAccount) && $isAccount) ? 'active' : '' ?>"><a href="<?= site_url('auth/logout') ?>"><span class="sub-item">Logout</span></a></li>
                  </ul>
                </div>
              </li>
            </ul>
          </div>
        </div>
      </div>
      <!-- End Sidebar -->

      <div class="main-panel">
        <div class="main-header">
          <div class="main-header-logo">
            <!-- Logo Header -->
            <div class="logo-header" data-background-color="dark">
              <a href="<?= base_url('/') ?>" class="logo acadify-logo">
                <img
                  src="<?= base_url('assets/')?>img/623381410_1468931061469393_6590592323862709608_n.jpg"
                  alt="Acadify SIS Logo"
                  class="acadify-logo-img"
                />
                <span class="brand-text">Acadify SIS</span>
              </a>
              <div class="nav-toggle">
                <button class="btn btn-toggle toggle-sidebar">
                  <i class="gg-menu-right"></i>
                </button>
                <button class="btn btn-toggle sidenav-toggler">
                  <i class="gg-menu-left"></i>
                </button>
              </div>
              <button class="topbar-toggler more">
                <i class="gg-more-vertical-alt"></i>
              </button>
            </div>
            <!-- End Logo Header -->
          </div>
          <!-- Navbar Header -->
          <nav
            class="navbar navbar-header navbar-header-transparent navbar-expand-lg border-bottom"
          >
            <div class="container-fluid">
              <nav
                class="navbar navbar-header-left navbar-expand-lg navbar-form nav-search p-0 d-none d-lg-flex"
              >
                <div class="input-group">
                  <div class="input-group-prepend">
                    <button type="submit" class="btn btn-search pe-1">
                      <i class="fa fa-search search-icon"></i>
                    </button>
                  </div>
                  <input
                    type="text"
                    placeholder="Search students, teachers, payments..."
                    class="form-control"
                  />
                </div>
              </nav>

              <span class="d-none d-lg-inline-block topbar-school-chip ms-3 me-3">
                <?= esc($sidebarSchoolYearChip) ?>
              </span>

              <ul class="navbar-nav topbar-nav ms-md-auto align-items-center">
                <li
                  class="nav-item topbar-icon dropdown hidden-caret d-flex d-lg-none"
                >
                  <a
                    class="nav-link dropdown-toggle"
                    data-bs-toggle="dropdown"
                    href="#"
                    role="button"
                    aria-expanded="false"
                    aria-haspopup="true"
                  >
                    <i class="fa fa-search"></i>
                  </a>
                  <ul class="dropdown-menu dropdown-search animated fadeIn">
                    <form class="navbar-left navbar-form nav-search">
                      <div class="input-group">
                        <input
                          type="text"
                          placeholder="Search students, teachers, payments..."
                          class="form-control"
                        />
                      </div>
                    </form>
                  </ul>
                </li>
                <li class="nav-item topbar-icon dropdown hidden-caret">
                  <a
                    class="nav-link dropdown-toggle"
                    href="#"
                    id="notifDropdown"
                    role="button"
                    data-bs-toggle="dropdown"
                    aria-haspopup="true"
                    aria-expanded="false"
                  >
                    <i class="fa fa-bell"></i>
                    <?php if (! empty($sidebarNotifications)): ?>
                      <span class="notification"><?= esc((string) count($sidebarNotifications)) ?></span>
                    <?php endif; ?>
                  </a>
                  <ul
                    class="dropdown-menu notif-box animated fadeIn"
                    aria-labelledby="notifDropdown"
                  >
                    <li>
                      <div class="dropdown-title">
                        <?= count($sidebarNotifications) > 0
                          ? 'You have ' . count($sidebarNotifications) . ' notification' . (count($sidebarNotifications) === 1 ? '' : 's')
                          : 'No pending notifications' ?>
                      </div>
                    </li>
                    <li>
                      <div class="notif-scroll scrollbar-outer">
                        <div class="notif-center">
                          <?php if (empty($sidebarNotifications)): ?>
                            <a href="javascript:void(0);">
                              <div class="notif-content">
                                <span class="block">You're all caught up.</span>
                              </div>
                            </a>
                          <?php else: ?>
                            <?php foreach ($sidebarNotifications as $notificationText): ?>
                              <a href="<?= base_url('teacher/notifications') ?>">
                                <div class="notif-icon notif-primary">
                                  <i class="fa fa-info-circle"></i>
                                </div>
                                <div class="notif-content">
                                  <span class="block"><?= esc((string) $notificationText) ?></span>
                                </div>
                              </a>
                            <?php endforeach; ?>
                          <?php endif; ?>
                        </div>
                      </div>
                    </li>
                    <li>
                      <a class="see-all" href="<?= base_url('teacher/notifications') ?>"
                        >View notification center<i class="fa fa-angle-right"></i>
                      </a>
                    </li>
                  </ul>
                </li>
                <li class="nav-item topbar-icon dropdown hidden-caret">
                  <a
                    class="nav-link"
                    data-bs-toggle="dropdown"
                    href="#"
                    aria-expanded="false"
                  >
                    <i class="fas fa-layer-group"></i>
                  </a>
                  <div class="dropdown-menu quick-actions animated fadeIn">
                    <div class="quick-actions-header">
                      <span class="title mb-1">Registrar Shortcuts</span>
                      <span class="subtitle op-7">Common tasks</span>
                    </div>
                    <div class="quick-actions-scroll scrollbar-outer">
                      <div class="quick-actions-items">
                        <div class="row m-0">
                          <a class="col-6 col-md-4 p-0" href="#">
                            <div class="quick-actions-item">
                              <div class="avatar-item bg-danger rounded-circle">
                                <i class="far fa-calendar-alt"></i>
                              </div>
                              <span class="text">Class Calendar</span>
                            </div>
                          </a>
                          <a class="col-6 col-md-4 p-0" href="#">
                            <div class="quick-actions-item">
                              <div
                                class="avatar-item bg-warning rounded-circle"
                              >
                                <i class="fas fa-map"></i>
                              </div>
                              <span class="text">Campus Map</span>
                            </div>
                          </a>
                          <a class="col-6 col-md-4 p-0" href="#">
                            <div class="quick-actions-item">
                              <div class="avatar-item bg-info rounded-circle">
                                <i class="fas fa-file-excel"></i>
                              </div>
                              <span class="text">Reports</span>
                            </div>
                          </a>
                          <a class="col-6 col-md-4 p-0" href="#">
                            <div class="quick-actions-item">
                              <div
                                class="avatar-item bg-success rounded-circle"
                              >
                                <i class="fas fa-envelope"></i>
                              </div>
                              <span class="text">Announcements</span>
                            </div>
                          </a>
                          <a class="col-6 col-md-4 p-0" href="#">
                            <div class="quick-actions-item">
                              <div
                                class="avatar-item bg-primary rounded-circle"
                              >
                                <i class="fas fa-file-invoice-dollar"></i>
                              </div>
                              <span class="text">Billing</span>
                            </div>
                          </a>
                          <a class="col-6 col-md-4 p-0" href="#">
                            <div class="quick-actions-item">
                              <div
                                class="avatar-item bg-secondary rounded-circle"
                              >
                                <i class="fas fa-credit-card"></i>
                              </div>
                              <span class="text">Payments</span>
                            </div>
                          </a>
                        </div>
                      </div>
                    </div>
                  </div>
                </li>

                <li class="nav-item topbar-user dropdown hidden-caret">
                  <a
                    class="dropdown-toggle profile-pic"
                    data-bs-toggle="dropdown"
                    href="#"
                    aria-expanded="false"
                  >
                    <div class="avatar-sm">
                      <img
                        src="<?= base_url('assets/')?>img/profile.jpg"
                        alt="..."
                        class="avatar-img rounded-circle"
                      />
                    </div>
                    <span class="profile-username">
                      <span class="op-7">Hi,</span>
                      <span class="fw-bold"><?= esc($sidebarTeacherName !== '' ? $sidebarTeacherName : 'Teacher') ?></span>
                    </span>
                  </a>
                  <ul class="dropdown-menu dropdown-user animated fadeIn">
                    <div class="dropdown-user-scroll scrollbar-outer">
                      <li>
                        <div class="user-box">
                          <div class="avatar-lg">
                            <img
                              src="<?= base_url('assets/')?>img/profile.jpg"
                              alt="image profile"
                              class="avatar-img rounded"
                            />
                          </div>
                          <div class="u-text">
                            <h4><?= esc($sidebarTeacherName !== '' ? $sidebarTeacherName : 'Teacher') ?></h4>
                            <p class="text-muted"><?= esc($sidebarTeacherEmail !== '' ? $sidebarTeacherEmail : 'None') ?></p>
                            <a
                              href="<?= base_url('teacher/account/profile') ?>"
                              class="btn btn-xs btn-secondary btn-sm"
                              >Open Profile</a
                            >
                          </div>
                        </div>
                      </li>
                      <li>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="<?= base_url('teacher/account/profile') ?>">My Profile</a>
                        <a class="dropdown-item" href="<?= base_url('teacher/notifications') ?>">Notifications</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="<?= base_url('teacher/account/change-password') ?>">Account Settings</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="<?= base_url('auth/logout') ?>">Logout</a>
                      </li>
                    </div>
                  </ul>
                </li>
              </ul>
            </div>
          </nav>
          <!-- End Navbar -->
        </div>

        <?php if (session()->getFlashdata('success')): ?>
          <div class="container-fluid mt-3">
            <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
              <i class="fas fa-check-circle"></i><?= esc((string) session()->getFlashdata('success')) ?>
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
          </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
          <div class="container-fluid mt-3">
            <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2" role="alert">
              <i class="fas fa-exclamation-triangle"></i><?= esc((string) session()->getFlashdata('error')) ?>
              <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
            </div>
          </div>
        <?php endif; ?>
