<?php
  $sidebarAcademicContext = (new \App\Models\AcademicCalendarModel())->getContext();
  $sidebarSchoolYearChip = ($sidebarAcademicContext['has_active_school_year'] ?? false)
    ? 'SY ' . $sidebarAcademicContext['school_year'] . (($sidebarAcademicContext['phase_label'] ?? null) !== null ? ' · ' . $sidebarAcademicContext['term_name'] . ' - ' . $sidebarAcademicContext['phase_label'] : '')
    : 'No active school year set';

  $currentPath = trim(uri_string(), '/');
  $isDashboard = $currentPath === 'admin';
  $activeTab = (string) (service('request')->getGet('tab') ?? '');
  $studentTab = (string) (service('request')->getGet('student_tab') ?? 'list');
  $studentStatusFilter = (string) (service('request')->getGet('status') ?? '');
  $isStudentGraduatesPath = preg_match('#^admin/student-management/graduates$#', $currentPath) === 1;

  $isStudentMenu = preg_match('#^admin/student-management(?:/.*)?$#', $currentPath) === 1;
  $isStudentProfiles = $isStudentMenu && $studentTab === 'profiles';
  $isStudentGraduated = $isStudentMenu && ($studentStatusFilter === 'Graduated' || $isStudentGraduatesPath);
  $isStudentList = $isStudentMenu && ! $isStudentProfiles && ! $isStudentGraduated;
  $isEnrollmentMenu = preg_match('#^admin/enrollment(?:/.*)?$#', $currentPath) === 1;
  $isEnrollmentNew = preg_match('#^admin/enrollment$#', $currentPath) === 1;
  $isEnrollmentHistory = preg_match('#^admin/enrollment/history$#', $currentPath) === 1;
  $isAcademicManagementMenu = preg_match('#^admin/academic-management(?:/.*)?$#', $currentPath) === 1;
  $isAcademicOverview = $isAcademicManagementMenu && $currentPath === 'admin/academic-management';
  $isAcademicRooms = $isAcademicManagementMenu && preg_match('#^admin/academic-management/rooms$#', $currentPath) === 1;
  $isAcademicCalendarMenu = preg_match('#^admin/academic-calendar$#', $currentPath) === 1;
  $isAcademicGroupMenu = $isAcademicManagementMenu || $isAcademicCalendarMenu;
  $isTeacherManagementMenu = preg_match('#^admin/teacher-management(?:/.*)?$#', $currentPath) === 1;
  $isTeacherAdd = $isTeacherManagementMenu && $activeTab === 'add';
  $isTeacherList = $isTeacherManagementMenu && ($activeTab === '' || $activeTab === 'list');
  $isTeacherSubmissions = $isTeacherManagementMenu && $activeTab === 'submissions';
  $isGradesAttendanceMenu = preg_match('#^admin/(?:view-student-grades|attendance-monitoring)(?:/.*)?$#', $currentPath) === 1;
  $isViewStudentGradesIndex = $isGradesAttendanceMenu && $currentPath === 'admin/view-student-grades';
  $isViewStudentGradesReview = $isGradesAttendanceMenu && preg_match('#^admin/view-student-grades/review/\d+$#', $currentPath) === 1;
  $isAttendanceMonitoringIndex = $isGradesAttendanceMenu && $currentPath === 'admin/attendance-monitoring';
  $isAttendanceMonitoringReview = $isGradesAttendanceMenu && preg_match('#^admin/attendance-monitoring/review/\d+$#', $currentPath) === 1;
  $isPaymentsBillingMenu = preg_match('#^admin/payments-billing(?:/.*)?$#', $currentPath) === 1;
  $isPaymentsBillingSummary = $isPaymentsBillingMenu && ($activeTab === '' || $activeTab === 'billing');
  $isPaymentsBillingProcess = $isPaymentsBillingMenu && $activeTab === 'process';
  $isPaymentsBillingTransactions = $isPaymentsBillingMenu && $activeTab === 'transactions';
  $isPaymentsBillingHistory = $isPaymentsBillingMenu && $activeTab === 'history';
  $isPaymentsBillingBalances = $isPaymentsBillingMenu && $activeTab === 'balances';
  $isBookReservationMenu = preg_match('#^admin/book-reservation(?:/.*)?$#', $currentPath) === 1;
  $isBookInventory = $isBookReservationMenu && ($activeTab === '' || $activeTab === 'inventory');
  $isBookRequests = $isBookReservationMenu && $activeTab === 'requests';
  $isBookWalkin = $isBookReservationMenu && $activeTab === 'walkin';
  $isBookHistory = $isBookReservationMenu && $activeTab === 'history';
  $isAnnouncementMenu = preg_match('#^admin/announcement(?:/.*)?$#', $currentPath) === 1;
  $isAnnouncementPost = $isAnnouncementMenu && ($activeTab === '' || $activeTab === 'post');
  $isAnnouncementManage = $isAnnouncementMenu && $activeTab === 'manage';
  $isOnlineEnrollmentMenu = preg_match('#^admin/online-enrollment(?:/.*)?$#', $currentPath) === 1;
  $isSystemManagementMenu = preg_match('#^admin/system-management$#', $currentPath) === 1;
  $isSystemUserAccounts = $isSystemManagementMenu && $activeTab === 'accounts';
  $isNotificationsMenu = preg_match('#^admin/notifications$#', $currentPath) === 1;
  $isAnnouncementGroupMenu = $isAnnouncementMenu || $isNotificationsMenu;

  $sidebarAdminAlerts = (new \App\Models\Admin_Models\AdminNotificationsModel())->getAlerts();

  $sidebarLoggedInUsername = trim((string) (session()->get('username') ?? ''));
  $sidebarLoggedInUsername = $sidebarLoggedInUsername !== '' ? $sidebarLoggedInUsername : 'Administrator';
  $sidebarLoggedInRole = trim((string) (session()->get('role') ?? 'Administrator'));

  $sidebarAdminProfile = (new \App\Models\Admin_Models\AccountModel())->getProfile((int) (session()->get('user_id') ?? 0));
  $sidebarAdminPhotoFile = basename(trim((string) ($sidebarAdminProfile['photo'] ?? '')));
  $sidebarAdminPhotoUrl = $sidebarAdminPhotoFile !== '' ? base_url('admin/account/photo/' . rawurlencode($sidebarAdminPhotoFile)) : base_url('assets/') . 'img/profile.jpg';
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
              <li class="nav-item<?= $isDashboard ? ' active' : '' ?>">
                <a href="<?= base_url('admin') ?>">
                  <i class="fas fa-tachometer-alt"></i>
                  <p>Dashboard</p>
                </a>
              </li>

              <li class="nav-item<?= $isStudentMenu ? ' active submenu' : '' ?>">
                <a data-bs-toggle="collapse" href="#studentManagement" aria-expanded="<?= $isStudentMenu ? 'true' : 'false' ?>">
                  <i class="fas fa-user-graduate"></i>
                  <p>Student Management</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse<?= $isStudentMenu ? ' show' : '' ?>" id="studentManagement">
                  <ul class="nav nav-collapse">
                    <li class="<?= $isStudentList ? 'active' : '' ?>"><a href="<?= base_url('admin/student-management?student_tab=list') ?>"><span class="sub-item">Student List</span></a></li>
                    <li class="<?= $isStudentGraduated ? 'active' : '' ?>"><a href="<?= base_url('admin/student-management/graduates') ?>"><span class="sub-item">Graduated Students</span></a></li>
                  </ul>
                </div>
              </li>

              <li class="nav-item<?= $isEnrollmentMenu ? ' active submenu' : '' ?>">
                <a data-bs-toggle="collapse" href="#enrollmentMenu" aria-expanded="<?= $isEnrollmentMenu ? 'true' : 'false' ?>">
                  <i class="fas fa-file-signature"></i>
                  <p>Enrollment</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse<?= $isEnrollmentMenu ? ' show' : '' ?>" id="enrollmentMenu">
                  <ul class="nav nav-collapse">
                    <li class="<?= $isEnrollmentNew ? 'active' : '' ?>"><a href="<?= base_url('admin/enrollment') ?>"><span class="sub-item">New Enrollment</span></a></li>
                    <li class="<?= $isEnrollmentHistory ? 'active' : '' ?>"><a href="<?= base_url('admin/enrollment/history') ?>"><span class="sub-item">Enrollment History</span></a></li>
                  </ul>
                </div>
              </li>

              <li class="nav-item<?= $isOnlineEnrollmentMenu ? ' active' : '' ?>">
                <a href="<?= base_url('admin/online-enrollment') ?>">
                  <i class="fas fa-laptop"></i>
                  <p>Online Enrollment</p>
                </a>
              </li>

              <li class="nav-item<?= $isPaymentsBillingMenu ? ' active submenu' : '' ?>">
                <a data-bs-toggle="collapse" href="#paymentsBilling" aria-expanded="<?= $isPaymentsBillingMenu ? 'true' : 'false' ?>">
                  <i class="fas fa-money-check-alt"></i>
                  <p>Payments &amp; Billing</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse<?= $isPaymentsBillingMenu ? ' show' : '' ?>" id="paymentsBilling">
                  <ul class="nav nav-collapse">
                    <li class="<?= $isPaymentsBillingSummary ? 'active' : '' ?>"><a href="<?= base_url('admin/payments-billing?tab=billing') ?>"><span class="sub-item">Student Billing</span></a></li>
                    <li class="<?= $isPaymentsBillingProcess ? 'active' : '' ?>"><a href="<?= base_url('admin/payments-billing?tab=process') ?>"><span class="sub-item">Process Payment</span></a></li>
                    <li class="<?= $isPaymentsBillingTransactions ? 'active' : '' ?>"><a href="<?= base_url('admin/payments-billing?tab=transactions') ?>"><span class="sub-item">Payment Transactions</span></a></li>
                    <li class="<?= $isPaymentsBillingHistory ? 'active' : '' ?>"><a href="<?= base_url('admin/payments-billing?tab=history') ?>"><span class="sub-item">Payment History</span></a></li>
                    <li class="<?= $isPaymentsBillingBalances ? 'active' : '' ?>"><a href="<?= base_url('admin/payments-billing?tab=balances') ?>"><span class="sub-item">Outstanding Balances</span></a></li>
                  </ul>
                </div>
              </li>

              <li class="nav-item<?= $isAcademicGroupMenu ? ' active submenu' : '' ?>">
                <a data-bs-toggle="collapse" href="#academicManagement" aria-expanded="<?= $isAcademicGroupMenu ? 'true' : 'false' ?>">
                  <i class="fas fa-book-reader"></i>
                  <p>Academic Management</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse<?= $isAcademicGroupMenu ? ' show' : '' ?>" id="academicManagement">
                  <ul class="nav nav-collapse">
                    <li class="<?= $isAcademicOverview ? 'active' : '' ?>"><a href="<?= base_url('admin/academic-management') ?>"><span class="sub-item">Overview</span></a></li>
                    <li class="<?= $isAcademicRooms ? 'active' : '' ?>"><a href="<?= base_url('admin/academic-management/rooms') ?>"><span class="sub-item">Rooms</span></a></li>
                    <li class="<?= $isAcademicCalendarMenu ? 'active' : '' ?>"><a href="<?= base_url('admin/academic-calendar') ?>"><span class="sub-item">Academic Calendar</span></a></li>
                  </ul>
                </div>
              </li>

              <li class="nav-item<?= $isTeacherManagementMenu ? ' active submenu' : '' ?>">
                <a data-bs-toggle="collapse" href="#teacherManagement" aria-expanded="<?= $isTeacherManagementMenu ? 'true' : 'false' ?>">
                  <i class="fas fa-chalkboard-teacher"></i>
                  <p>Teacher Management</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse<?= $isTeacherManagementMenu ? ' show' : '' ?>" id="teacherManagement">
                  <ul class="nav nav-collapse">
                    <li class="<?= $isTeacherAdd ? 'active' : '' ?>"><a href="<?= base_url('admin/teacher-management?tab=add') ?>"><span class="sub-item">Add Teacher</span></a></li>
                    <li class="<?= $isTeacherList ? 'active' : '' ?>"><a href="<?= base_url('admin/teacher-management?tab=list') ?>"><span class="sub-item">Teacher List</span></a></li>
                    <li class="<?= $isTeacherSubmissions ? 'active' : '' ?>"><a href="<?= base_url('admin/teacher-management?tab=submissions') ?>"><span class="sub-item">Grade Submissions</span></a></li>
                  </ul>
                </div>
              </li>

              <li class="nav-item<?= $isGradesAttendanceMenu ? ' active submenu' : '' ?>">
                <a data-bs-toggle="collapse" href="#gradesAttendance" aria-expanded="<?= $isGradesAttendanceMenu ? 'true' : 'false' ?>">
                  <i class="fas fa-clipboard-check"></i>
                  <p>Grades &amp; Attendance</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse<?= $isGradesAttendanceMenu ? ' show' : '' ?>" id="gradesAttendance">
                  <ul class="nav nav-collapse">
                    <li class="<?= ($isViewStudentGradesIndex || $isViewStudentGradesReview) ? 'active' : '' ?>"><a href="<?= base_url('admin/view-student-grades') ?>"><span class="sub-item">View Student Grades</span></a></li>
                    <li class="<?= ($isAttendanceMonitoringIndex || $isAttendanceMonitoringReview) ? 'active' : '' ?>"><a href="<?= base_url('admin/attendance-monitoring') ?>"><span class="sub-item">Attendance Monitoring</span></a></li>
                  </ul>
                </div>
              </li>

              <li class="nav-item<?= $isBookReservationMenu ? ' active submenu' : '' ?>">
                <a data-bs-toggle="collapse" href="#bookReservation" aria-expanded="<?= $isBookReservationMenu ? 'true' : 'false' ?>">
                  <i class="fas fa-book"></i>
                  <p>Book Reservation</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse<?= $isBookReservationMenu ? ' show' : '' ?>" id="bookReservation">
                  <ul class="nav nav-collapse">
                    <li class="<?= $isBookInventory ? 'active' : '' ?>"><a href="<?= base_url('admin/book-reservation?tab=inventory') ?>"><span class="sub-item">Books Inventory</span></a></li>
                    <li class="<?= $isBookRequests ? 'active' : '' ?>"><a href="<?= base_url('admin/book-reservation?tab=requests') ?>"><span class="sub-item">Book Reservation Requests</span></a></li>
                    <li class="<?= $isBookWalkin ? 'active' : '' ?>"><a href="<?= base_url('admin/book-reservation?tab=walkin') ?>"><span class="sub-item">Walk-in Reservation</span></a></li>
                    <li class="<?= $isBookHistory ? 'active' : '' ?>"><a href="<?= base_url('admin/book-reservation?tab=history') ?>"><span class="sub-item">Transaction History</span></a></li>
                  </ul>
                </div>
              </li>

              <li class="nav-item<?= $isAnnouncementGroupMenu ? ' active submenu' : '' ?>">
                <a data-bs-toggle="collapse" href="#announcementMenu" aria-expanded="<?= $isAnnouncementGroupMenu ? 'true' : 'false' ?>">
                  <i class="fas fa-bullhorn"></i>
                  <p>Announcement</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse<?= $isAnnouncementGroupMenu ? ' show' : '' ?>" id="announcementMenu">
                  <ul class="nav nav-collapse">
                    <li class="<?= $isAnnouncementPost ? 'active' : '' ?>"><a href="<?= base_url('admin/announcement?tab=post') ?>"><span class="sub-item">Post Announcement</span></a></li>
                    <li class="<?= $isAnnouncementManage ? 'active' : '' ?>"><a href="<?= base_url('admin/announcement?tab=manage') ?>"><span class="sub-item">Manage Announcements</span></a></li>
                    <li class="<?= $isNotificationsMenu ? 'active' : '' ?>">
                      <a href="<?= base_url('admin/notifications') ?>">
                        <span class="sub-item">Notifications</span>
                        <?php if (! empty($sidebarAdminAlerts)): ?>
                          <span class="badge badge-danger ms-1"><?= esc((string) count($sidebarAdminAlerts)) ?></span>
                        <?php endif; ?>
                      </a>
                    </li>
                  </ul>
                </div>
              </li>

              <li class="nav-item">
                <a data-bs-toggle="collapse" href="#reportsMenu">
                  <i class="fas fa-chart-pie"></i>
                  <p>Reports</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse" id="reportsMenu">
                  <ul class="nav nav-collapse">
                    <li><a href="#"><span class="sub-item">Enrollment Reports</span></a></li>
                    <li><a href="#"><span class="sub-item">Attendance Reports</span></a></li>
                    <li><a href="#"><span class="sub-item">Payment Reports</span></a></li>
                    <li><a href="#"><span class="sub-item">Student Reports</span></a></li>
                  </ul>
                </div>
              </li>

              <li class="nav-item<?= $isSystemManagementMenu ? ' active submenu' : '' ?>">
                <a data-bs-toggle="collapse" href="#systemManagement" aria-expanded="<?= $isSystemManagementMenu ? 'true' : 'false' ?>">
                  <i class="fas fa-cogs"></i>
                  <p>System Management</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse<?= $isSystemManagementMenu ? ' show' : '' ?>" id="systemManagement">
                  <ul class="nav nav-collapse">
                    <li class="<?= $isSystemUserAccounts ? 'active' : '' ?>"><a href="<?= base_url('admin/system-management?tab=accounts') ?>"><span class="sub-item">User Accounts</span></a></li>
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
                <div class="input-group global-search-group">
                  <div class="input-group-prepend">
                    <button type="button" class="btn btn-search pe-1">
                      <i class="fa fa-search search-icon"></i>
                    </button>
                  </div>
                  <input
                    type="text"
                    id="globalSearchInput"
                    placeholder="Search students, teachers, payments..."
                    class="form-control"
                    autocomplete="off"
                  />
                  <div class="global-search-dropdown" id="globalSearchDropdown"></div>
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
                    <form class="navbar-left navbar-form nav-search" onsubmit="return false;">
                      <div class="input-group global-search-group">
                        <input
                          type="text"
                          id="globalSearchInputMobile"
                          placeholder="Search students, teachers, payments..."
                          class="form-control"
                          autocomplete="off"
                        />
                        <div class="global-search-dropdown" id="globalSearchDropdownMobile"></div>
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
                    <?php if (! empty($sidebarAdminAlerts)): ?>
                      <span class="notification"><?= esc((string) count($sidebarAdminAlerts)) ?></span>
                    <?php endif; ?>
                  </a>
                  <ul
                    class="dropdown-menu notif-box animated fadeIn"
                    aria-labelledby="notifDropdown"
                  >
                    <li>
                      <div class="dropdown-title">
                        <?= count($sidebarAdminAlerts) > 0
                          ? 'You have ' . count($sidebarAdminAlerts) . ' alert' . (count($sidebarAdminAlerts) === 1 ? '' : 's')
                          : 'No pending alerts' ?>
                      </div>
                    </li>
                    <li>
                      <div class="notif-scroll scrollbar-outer">
                        <div class="notif-center">
                          <?php if (empty($sidebarAdminAlerts)): ?>
                            <a href="javascript:void(0);">
                              <div class="notif-content">
                                <span class="block">You're all caught up.</span>
                              </div>
                            </a>
                          <?php else: ?>
                            <?php foreach ($sidebarAdminAlerts as $sidebarAlert):
                              $sidebarAlertIconClass = match ($sidebarAlert['priority'] ?? 'low') {
                                  'high' => 'notif-danger',
                                  'medium' => 'notif-info',
                                  default => 'notif-primary',
                              };
                            ?>
                              <a href="<?= esc((string) ($sidebarAlert['action_url'] ?? base_url('admin/notifications'))) ?>">
                                <div class="notif-icon <?= $sidebarAlertIconClass ?>">
                                  <i class="fa fa-exclamation-circle"></i>
                                </div>
                                <div class="notif-content">
                                  <span class="block"><?= esc((string) $sidebarAlert['message']) ?></span>
                                </div>
                              </a>
                            <?php endforeach; ?>
                          <?php endif; ?>
                        </div>
                      </div>
                    </li>
                    <li>
                      <a class="see-all" href="<?= base_url('admin/notifications') ?>"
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
                          <a class="col-6 col-md-4 p-0" href="<?= base_url('admin/academic-calendar') ?>">
                            <div class="quick-actions-item">
                              <div class="avatar-item bg-danger rounded-circle">
                                <i class="far fa-calendar-alt"></i>
                              </div>
                              <span class="text">Class Calendar</span>
                            </div>
                          </a>
                          <a class="col-6 col-md-4 p-0" href="<?= base_url('admin/academic-management') ?>">
                            <div class="quick-actions-item">
                              <div
                                class="avatar-item bg-warning rounded-circle"
                              >
                                <i class="fas fa-book-reader"></i>
                              </div>
                              <span class="text">Academic Management</span>
                            </div>
                          </a>
                          <a class="col-6 col-md-4 p-0" href="<?= base_url('admin/enrollment/history') ?>">
                            <div class="quick-actions-item">
                              <div class="avatar-item bg-info rounded-circle">
                                <i class="fas fa-file-signature"></i>
                              </div>
                              <span class="text">Enrollment History</span>
                            </div>
                          </a>
                          <a class="col-6 col-md-4 p-0" href="<?= base_url('admin/announcement') ?>">
                            <div class="quick-actions-item">
                              <div
                                class="avatar-item bg-success rounded-circle"
                              >
                                <i class="fas fa-envelope"></i>
                              </div>
                              <span class="text">Announcements</span>
                            </div>
                          </a>
                          <a class="col-6 col-md-4 p-0" href="<?= base_url('admin/payments-billing?tab=billing') ?>">
                            <div class="quick-actions-item">
                              <div
                                class="avatar-item bg-primary rounded-circle"
                              >
                                <i class="fas fa-file-invoice-dollar"></i>
                              </div>
                              <span class="text">Billing</span>
                            </div>
                          </a>
                          <a class="col-6 col-md-4 p-0" href="<?= base_url('admin/payments-billing?tab=process') ?>">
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
                        src="<?= esc($sidebarAdminPhotoUrl) ?>"
                        alt="..."
                        class="avatar-img rounded-circle"
                      />
                    </div>
                    <span class="profile-username">
                      <span class="op-7">Hi,</span>
                      <span class="fw-bold"><?= esc($sidebarLoggedInUsername) ?></span>
                    </span>
                  </a>
                  <ul class="dropdown-menu dropdown-user animated fadeIn">
                    <div class="dropdown-user-scroll scrollbar-outer">
                      <li>
                        <div class="user-box">
                          <div class="avatar-lg">
                            <img
                              src="<?= esc($sidebarAdminPhotoUrl) ?>"
                              alt="image profile"
                              class="avatar-img rounded"
                            />
                          </div>
                          <div class="u-text">
                            <h4><?= esc($sidebarLoggedInUsername) ?></h4>
                            <p class="text-muted"><?= esc($sidebarLoggedInRole) ?></p>
                            <a
                              href="<?= base_url('admin/account') ?>"
                              class="btn btn-xs btn-secondary btn-sm"
                              >Open Profile</a
                            >
                          </div>
                        </div>
                      </li>
                      <li>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="<?= base_url('admin/account') ?>">My Profile</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="<?= site_url('auth/logout') ?>">Logout</a>
                      </li>
                    </div>
                  </ul>
                </li>
              </ul>
            </div>
          </nav>
          <!-- End Navbar -->

          <script>
            (function () {
              const SEARCH_URL = <?= json_encode(base_url('admin/search-suggest')) ?>;
              const GROUP_LABELS = { students: 'Students', teachers: 'Teachers', payments: 'Payments' };
              const GROUP_ORDER = ['students', 'teachers', 'payments'];

              function attachGlobalSearch(inputId, dropdownId) {
                const input = document.getElementById(inputId);
                const dropdown = document.getElementById(dropdownId);

                if (!input || !dropdown) {
                  return;
                }

                let debounceTimer = null;
                let activeIndex = -1;
                let items = [];
                let requestToken = 0;

                function closeDropdown() {
                  dropdown.classList.remove('is-open');
                  dropdown.innerHTML = '';
                  activeIndex = -1;
                  items = [];
                }

                function renderMessage(text) {
                  dropdown.innerHTML = '<div class="global-search-empty">' + text + '</div>';
                  dropdown.classList.add('is-open');
                }

                function renderResults(data) {
                  const fragments = [];
                  items = [];

                  GROUP_ORDER.forEach(function (group) {
                    const rows = data[group] || [];

                    if (rows.length === 0) {
                      return;
                    }

                    fragments.push('<div class="global-search-group-label">' + GROUP_LABELS[group] + '</div>');

                    rows.forEach(function (row) {
                      const idx = items.length;
                      items.push(row);
                      fragments.push(
                        '<a href="' + row.url + '" class="global-search-item" data-idx="' + idx + '">' +
                          '<span class="gs-title"></span>' +
                          '<span class="gs-subtitle"></span>' +
                        '</a>'
                      );
                    });
                  });

                  if (items.length === 0) {
                    renderMessage('No matches found.');
                    return;
                  }

                  dropdown.innerHTML = fragments.join('');
                  dropdown.classList.add('is-open');

                  const anchors = dropdown.querySelectorAll('.global-search-item');
                  anchors.forEach(function (anchor) {
                    const row = items[parseInt(anchor.getAttribute('data-idx'), 10)];
                    anchor.querySelector('.gs-title').textContent = row.label;
                    anchor.querySelector('.gs-subtitle').textContent = row.subtitle;
                  });
                }

                function updateActiveHighlight() {
                  const anchors = dropdown.querySelectorAll('.global-search-item');
                  anchors.forEach(function (anchor, idx) {
                    anchor.classList.toggle('is-active', idx === activeIndex);
                  });
                }

                function runSearch(query) {
                  const token = ++requestToken;

                  fetch(SEARCH_URL + '?q=' + encodeURIComponent(query), { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
                    .then(function (res) { return res.json(); })
                    .then(function (data) {
                      if (token !== requestToken) {
                        return;
                      }
                      renderResults(data);
                    })
                    .catch(function () {
                      if (token !== requestToken) {
                        return;
                      }
                      renderMessage('Search is unavailable right now.');
                    });
                }

                input.addEventListener('input', function () {
                  const query = input.value.trim();

                  clearTimeout(debounceTimer);
                  activeIndex = -1;

                  if (query.length < 2) {
                    closeDropdown();
                    if (query.length > 0) {
                      renderMessage('Keep typing (2+ characters)...');
                    }
                    return;
                  }

                  renderMessage('Searching...');
                  debounceTimer = setTimeout(function () { runSearch(query); }, 300);
                });

                input.addEventListener('keydown', function (e) {
                  const anchors = dropdown.querySelectorAll('.global-search-item');

                  if (!dropdown.classList.contains('is-open') || anchors.length === 0) {
                    return;
                  }

                  if (e.key === 'ArrowDown') {
                    e.preventDefault();
                    activeIndex = Math.min(activeIndex + 1, anchors.length - 1);
                    updateActiveHighlight();
                  } else if (e.key === 'ArrowUp') {
                    e.preventDefault();
                    activeIndex = Math.max(activeIndex - 1, 0);
                    updateActiveHighlight();
                  } else if (e.key === 'Enter') {
                    e.preventDefault();
                    const target = activeIndex >= 0 ? anchors[activeIndex] : anchors[0];
                    if (target) {
                      window.location.href = target.getAttribute('href');
                    }
                  } else if (e.key === 'Escape') {
                    closeDropdown();
                    input.blur();
                  }
                });

                document.addEventListener('click', function (e) {
                  if (!input.contains(e.target) && !dropdown.contains(e.target)) {
                    closeDropdown();
                  }
                });
              }

              attachGlobalSearch('globalSearchInput', 'globalSearchDropdown');
              attachGlobalSearch('globalSearchInputMobile', 'globalSearchDropdownMobile');
            })();
          </script>
        </div>
