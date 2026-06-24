<?php
  $currentPath = trim(parse_url(current_url(), PHP_URL_PATH), '/');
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
  $isTeacherManagementMenu = preg_match('#^admin/teacher-management(?:/.*)?$#', $currentPath) === 1;
  $isTeacherAdd = $isTeacherManagementMenu && $activeTab === 'add';
  $isTeacherList = $isTeacherManagementMenu && ($activeTab === '' || $activeTab === 'list');
  $isTeacherSchedule = $isTeacherManagementMenu && $activeTab === 'schedule';
  $isTeacherSubmissions = $isTeacherManagementMenu && $activeTab === 'submissions';
  $isGradesAttendanceMenu = preg_match('#^admin/(?:view-student-grades|attendance-monitoring)(?:/.*)?$#', $currentPath) === 1;
  $isViewStudentGradesIndex = $isGradesAttendanceMenu && $currentPath === 'admin/view-student-grades';
  $isViewStudentGradesReview = $isGradesAttendanceMenu && preg_match('#^admin/view-student-grades/review/\d+$#', $currentPath) === 1;
  $isAttendanceMonitoringIndex = $isGradesAttendanceMenu && $currentPath === 'admin/attendance-monitoring';
  $isAttendanceMonitoringReview = $isGradesAttendanceMenu && preg_match('#^admin/attendance-monitoring/review/\d+$#', $currentPath) === 1;
  $isPaymentsBillingMenu = preg_match('#^admin/payments-billing(?:/.*)?$#', $currentPath) === 1;
  $isPaymentsBillingSummary = $isPaymentsBillingMenu && ($activeTab === '' || $activeTab === 'billing');
  $isPaymentsBillingRecord = $isPaymentsBillingMenu && $activeTab === 'record';
  $isPaymentsBillingTransactions = $isPaymentsBillingMenu && $activeTab === 'transactions';
  $isPaymentsBillingHistory = $isPaymentsBillingMenu && $activeTab === 'history';
  $isPaymentsBillingBalances = $isPaymentsBillingMenu && $activeTab === 'balances';
  $isBookReservationMenu = preg_match('#^admin/book-reservation(?:/.*)?$#', $currentPath) === 1;
  $isBookInventory = $isBookReservationMenu && ($activeTab === '' || $activeTab === 'inventory');
  $isBookRequests = $isBookReservationMenu && $activeTab === 'requests';
  $isBookApproved = $isBookReservationMenu && $activeTab === 'approved';
  $isBookHistory = $isBookReservationMenu && $activeTab === 'history';
  $isAnnouncementMenu = preg_match('#^admin/announcement(?:/.*)?$#', $currentPath) === 1;
  $isAnnouncementPost = $isAnnouncementMenu && ($activeTab === '' || $activeTab === 'post');
  $isAnnouncementManage = $isAnnouncementMenu && $activeTab === 'manage';
  $isSystemManagementMenu = preg_match('#^admin/system-management$#', $currentPath) === 1;
  $isSystemUserAccounts = $isSystemManagementMenu && $activeTab === 'accounts';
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

              <li class="nav-item<?= $isPaymentsBillingMenu ? ' active submenu' : '' ?>">
                <a data-bs-toggle="collapse" href="#paymentsBilling" aria-expanded="<?= $isPaymentsBillingMenu ? 'true' : 'false' ?>">
                  <i class="fas fa-money-check-alt"></i>
                  <p>Payments &amp; Billing</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse<?= $isPaymentsBillingMenu ? ' show' : '' ?>" id="paymentsBilling">
                  <ul class="nav nav-collapse">
                    <li class="<?= $isPaymentsBillingSummary ? 'active' : '' ?>"><a href="<?= base_url('admin/payments-billing?tab=billing') ?>"><span class="sub-item">Student Billing</span></a></li>
                    <li class="<?= $isPaymentsBillingRecord ? 'active' : '' ?>"><a href="<?= base_url('admin/payments-billing?tab=record') ?>"><span class="sub-item">Record Payment</span></a></li>
                    <li class="<?= $isPaymentsBillingTransactions ? 'active' : '' ?>"><a href="<?= base_url('admin/payments-billing?tab=transactions') ?>"><span class="sub-item">Payment Transactions</span></a></li>
                    <li class="<?= $isPaymentsBillingHistory ? 'active' : '' ?>"><a href="<?= base_url('admin/payments-billing?tab=history') ?>"><span class="sub-item">Payment History</span></a></li>
                    <li class="<?= $isPaymentsBillingBalances ? 'active' : '' ?>"><a href="<?= base_url('admin/payments-billing?tab=balances') ?>"><span class="sub-item">Outstanding Balances</span></a></li>
                  </ul>
                </div>
              </li>

              <li class="nav-item<?= $isAcademicManagementMenu ? ' active submenu' : '' ?>">
                <a data-bs-toggle="collapse" href="#academicManagement" aria-expanded="<?= $isAcademicManagementMenu ? 'true' : 'false' ?>">
                  <i class="fas fa-book-reader"></i>
                  <p>Academic Management</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse<?= $isAcademicManagementMenu ? ' show' : '' ?>" id="academicManagement">
                  <ul class="nav nav-collapse">
                    <li class="<?= $isAcademicOverview ? 'active' : '' ?>"><a href="<?= base_url('admin/academic-management') ?>"><span class="sub-item">Overview</span></a></li>
                    <li class="<?= $isAcademicRooms ? 'active' : '' ?>"><a href="<?= base_url('admin/academic-management/rooms') ?>"><span class="sub-item">Rooms</span></a></li>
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
                    <li class="<?= $isTeacherSchedule ? 'active' : '' ?>"><a href="<?= base_url('admin/teacher-management?tab=schedule') ?>"><span class="sub-item">Teacher Schedule</span></a></li>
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
                    <li class="disabled"><a href="javascript:void(0);" tabindex="-1" aria-disabled="true"><span class="sub-item text-muted">Encode Grades</span></a></li>
                    <li class="<?= ($isViewStudentGradesIndex || $isViewStudentGradesReview) ? 'active' : '' ?>"><a href="<?= base_url('admin/view-student-grades') ?>"><span class="sub-item">View Student Grades</span></a></li>
                    <li class="<?= ($isAttendanceMonitoringIndex || $isAttendanceMonitoringReview) ? 'active' : '' ?>"><a href="<?= base_url('admin/attendance-monitoring') ?>"><span class="sub-item">Attendance Monitoring</span></a></li>
                    <li><a href="#"><span class="sub-item">Attendance Reports</span></a></li>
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
                    <li class="<?= $isBookApproved ? 'active' : '' ?>"><a href="<?= base_url('admin/book-reservation?tab=approved') ?>"><span class="sub-item">Approved Reservations</span></a></li>
                    <li class="<?= $isBookHistory ? 'active' : '' ?>"><a href="<?= base_url('admin/book-reservation?tab=history') ?>"><span class="sub-item">Transaction History</span></a></li>
                  </ul>
                </div>
              </li>

              <li class="nav-item<?= $isAnnouncementMenu ? ' active submenu' : '' ?>">
                <a data-bs-toggle="collapse" href="#announcementMenu" aria-expanded="<?= $isAnnouncementMenu ? 'true' : 'false' ?>">
                  <i class="fas fa-bullhorn"></i>
                  <p>Announcement</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse<?= $isAnnouncementMenu ? ' show' : '' ?>" id="announcementMenu">
                  <ul class="nav nav-collapse">
                    <li class="<?= $isAnnouncementPost ? 'active' : '' ?>"><a href="<?= base_url('admin/announcement?tab=post') ?>"><span class="sub-item">Post Announcement</span></a></li>
                    <li class="<?= $isAnnouncementManage ? 'active' : '' ?>"><a href="<?= base_url('admin/announcement?tab=manage') ?>"><span class="sub-item">Manage Announcements</span></a></li>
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

              <li class="nav-item">
                <a data-bs-toggle="collapse" href="#accountMenu">
                  <i class="fas fa-user-circle"></i>
                  <p>Account</p>
                  <span class="caret"></span>
                </a>
                <div class="collapse" id="accountMenu">
                  <ul class="nav nav-collapse">
                    <li><a href="#"><span class="sub-item">My Profile</span></a></li>
                    <li><a href="#"><span class="sub-item">Change Password</span></a></li>
                    <li><a href="<?= site_url('auth/logout') ?>"><span class="sub-item">Logout</span></a></li>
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

              <span class="d-none d-lg-inline-block topbar-school-chip me-3">
                SY 2026-2027 Enrollment Window Open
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
                    id="messageDropdown"
                    role="button"
                    data-bs-toggle="dropdown"
                    aria-haspopup="true"
                    aria-expanded="false"
                  >
                    <i class="fa fa-envelope"></i>
                  </a>
                  <ul
                    class="dropdown-menu messages-notif-box animated fadeIn"
                    aria-labelledby="messageDropdown"
                  >
                    <li>
                      <div
                        class="dropdown-title d-flex justify-content-between align-items-center"
                      >
                        School Messages
                        <a href="#" class="small">Mark all as read</a>
                      </div>
                    </li>
                    <li>
                      <div class="message-notif-scroll scrollbar-outer">
                        <div class="notif-center">
                          <a href="#">
                            <div class="notif-img">
                              <img
                                src="<?= base_url('assets/')?>img/jm_denis.jpg"
                                alt="Img Profile"
                              />
                            </div>
                            <div class="notif-content">
                              <span class="subject">Admissions Office</span>
                              <span class="block"> 12 new applicants need review. </span>
                              <span class="time">5 minutes ago</span>
                            </div>
                          </a>
                          <a href="#">
                            <div class="notif-img">
                              <img
                                src="<?= base_url('assets/')?>img/chadengle.jpg"
                                alt="Img Profile"
                              />
                            </div>
                            <div class="notif-content">
                              <span class="subject">Guidance Office</span>
                              <span class="block"> Please update section advisories. </span>
                              <span class="time">12 minutes ago</span>
                            </div>
                          </a>
                          <a href="#">
                            <div class="notif-img">
                              <img
                                src="<?= base_url('assets/')?>img/mlane.jpg"
                                alt="Img Profile"
                              />
                            </div>
                            <div class="notif-content">
                              <span class="subject">Principal</span>
                              <span class="block">
                                Faculty meeting starts at 3:30 PM.
                              </span>
                              <span class="time">12 minutes ago</span>
                            </div>
                          </a>
                          <a href="#">
                            <div class="notif-img">
                              <img
                                src="<?= base_url('assets/')?>img/talha.jpg"
                                alt="Img Profile"
                              />
                            </div>
                            <div class="notif-content">
                              <span class="subject">Library</span>
                              <span class="block"> 8 books are due for return today. </span>
                              <span class="time">17 minutes ago</span>
                            </div>
                          </a>
                        </div>
                      </div>
                    </li>
                    <li>
                      <a class="see-all" href="javascript:void(0);"
                        >Open inbox<i class="fa fa-angle-right"></i>
                      </a>
                    </li>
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
                    <span class="notification">4</span>
                  </a>
                  <ul
                    class="dropdown-menu notif-box animated fadeIn"
                    aria-labelledby="notifDropdown"
                  >
                    <li>
                      <div class="dropdown-title">
                        You have 4 school notifications
                      </div>
                    </li>
                    <li>
                      <div class="notif-scroll scrollbar-outer">
                        <div class="notif-center">
                          <a href="#">
                            <div class="notif-icon notif-primary">
                              <i class="fa fa-user-plus"></i>
                            </div>
                            <div class="notif-content">
                              <span class="block"> 25 students pre-enrolled today </span>
                              <span class="time">5 minutes ago</span>
                            </div>
                          </a>
                          <a href="#">
                            <div class="notif-icon notif-success">
                              <i class="fa fa-comment"></i>
                            </div>
                            <div class="notif-content">
                              <span class="block">
                                Grade 10 attendance report is ready
                              </span>
                              <span class="time">12 minutes ago</span>
                            </div>
                          </a>
                          <a href="#">
                            <div class="notif-img">
                              <img
                                src="<?= base_url('assets/')?>img/profile2.jpg"
                                alt="Img Profile"
                              />
                            </div>
                            <div class="notif-content">
                              <span class="block">
                                Cashier recorded payment OR-2026-0481
                              </span>
                              <span class="time">12 minutes ago</span>
                            </div>
                          </a>
                          <a href="#">
                            <div class="notif-icon notif-danger">
                              <i class="fa fa-heart"></i>
                            </div>
                            <div class="notif-content">
                              <span class="block"> Backup completed successfully </span>
                              <span class="time">17 minutes ago</span>
                            </div>
                          </a>
                        </div>
                      </div>
                    </li>
                    <li>
                      <a class="see-all" href="javascript:void(0);"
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
                      <span class="fw-bold">Registrar</span>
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
                            <h4>Registrar Office</h4>
                            <p class="text-muted">registrar@acadify.edu</p>
                            <a
                              href="#"
                              class="btn btn-xs btn-secondary btn-sm"
                              >Open Profile</a
                            >
                          </div>
                        </div>
                      </li>
                      <li>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="#">My Profile</a>
                        <a class="dropdown-item" href="#">Notifications</a>
                        <a class="dropdown-item" href="#">Inbox</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="#">Account Settings</a>
                        <div class="dropdown-divider"></div>
                        <a class="dropdown-item" href="#">Logout</a>
                      </li>
                    </div>
                  </ul>
                </li>
              </ul>
            </div>
          </nav>
          <!-- End Navbar -->
        </div>
