<!DOCTYPE html>
<html lang="en">
  <head>
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <title>Acadify - School Management Dashboard</title>
    <meta
      content="width=device-width, initial-scale=1.0, shrink-to-fit=no"
      name="viewport"
    />
    <link
      rel="icon"
      href="<?= base_url('assets/')?>img/kaiadmin/favicon.ico"
      type="image/x-icon"
    />

    <!-- Fonts and icons -->
    <script src="<?= base_url('assets/')?>js/plugin/webfont/webfont.min.js"></script>
    <script>
      WebFont.load({
        google: { families: ["Public Sans:300,400,500,600,700"] },
        custom: {
          families: [
            "Font Awesome 5 Solid",
            "Font Awesome 5 Regular",
            "Font Awesome 5 Brands",
            "simple-line-icons",
          ],
          urls: ["<?= base_url('assets/')?>css/fonts.min.css"],
        },
        active: function () {
          sessionStorage.fonts = true;
        },
      });
    </script>



    <!-- CSS Files -->
    <link rel="stylesheet" href="<?= base_url('assets/')?>css/bootstrap.min.css" />
    <link rel="stylesheet" href="<?= base_url('assets/')?>css/plugins.min.css" />
    <link rel="stylesheet" href="<?= base_url('assets/')?>css/kaiadmin.min.css" />
    
    <!-- CSS Just for demo purpose, don't include it in your project -->
    <link rel="stylesheet" href="<?= base_url('assets/')?>css/demo.css" />
    <link rel="stylesheet" href="https://cdn.datatables.net/2.3.7/css/dataTables.dataTables.min.css" />

    <style>
      :root {
        --acadify-orange: #fb8500;
        --acadify-yellow: #ffb703;
        --acadify-navy: #023047;
        --acadify-cyan: #219ebc;
        --acadify-redorange: #f42b03;
        --acadify-bg: #f2f8fb;
        --acadify-text: #0f2f45;
        --acadify-primary-gradient: linear-gradient(135deg, #023047 0%, #219ebc 55%, #8ad8ea 100%);
      }

      body {
        background: radial-gradient(circle at top right, rgba(33, 158, 188, 0.24), transparent 42%),
          radial-gradient(circle at bottom left, rgba(255, 183, 3, 0.2), transparent 38%),
          var(--acadify-bg);
        color: var(--acadify-text);
      }

      .main-header,
      .navbar-header {
        background: linear-gradient(90deg, #ffffff 0%, #f6fcfd 100%);
      }

      .sidebar[data-background-color="dark"] {
        background: linear-gradient(180deg, #023047 0%, #219ebc 58%, #15748c 100%) !important;
      }

      .logo-header[data-background-color="dark"] {
        background: rgba(0, 0, 0, 0.14) !important;
      }

      .sidebar .nav > .nav-item a,
      .sidebar .nav > .nav-item a p,
      .sidebar .nav > .nav-item a i,
      .sidebar .nav > .nav-item a .caret,
      .sidebar .nav-collapse li a .sub-item {
        color: #effcff !important;
      }

      .sidebar .nav > .nav-item > a {
        border-radius: 14px;
        margin: 4px 10px;
        transition: all 0.2s ease;
      }

      .sidebar .nav > .nav-item a:hover,
      .sidebar .nav > .nav-item a:focus,
      .sidebar .nav > .nav-item a[aria-expanded="true"] {
        background: linear-gradient(135deg, #219ebc 0%, #023047 100%) !important;
        box-shadow: 0 6px 14px rgba(2, 48, 71, 0.28);
        color: #ffffff !important;
      }

      .sidebar .nav > .nav-item.active > a,
      .sidebar .nav > .nav-item.active > a i,
      .sidebar .nav > .nav-item.active > a p,
      .sidebar .nav > .nav-item.active > a .caret {
        background: linear-gradient(135deg, #fb8500 0%, #f42b03 55%, #ffb703 100%) !important;
        color: #fffef6 !important;
      }

      .sidebar .nav > .nav-item > a:hover p,
      .sidebar .nav > .nav-item > a:hover i,
      .sidebar .nav > .nav-item > a:hover .caret,
      .sidebar .nav > .nav-item > a:focus p,
      .sidebar .nav > .nav-item > a:focus i,
      .sidebar .nav > .nav-item > a:focus .caret,
      .sidebar .nav > .nav-item > a[aria-expanded="true"] p,
      .sidebar .nav > .nav-item > a[aria-expanded="true"] i,
      .sidebar .nav > .nav-item > a[aria-expanded="true"] .caret {
        color: #ffffff !important;
      }

      .sidebar .nav-collapse li a {
        border-radius: 12px;
        margin: 3px 18px;
      }

      .sidebar .nav-collapse li a:hover {
        background: linear-gradient(135deg, #219ebc 0%, #023047 100%) !important;
        box-shadow: 0 5px 12px rgba(2, 48, 71, 0.24);
      }

      .sidebar .nav-collapse li a:hover .sub-item {
        color: #ffffff !important;
      }

      .btn-primary,
      .btn-primary:hover,
      .btn-primary:focus {
        background: var(--acadify-primary-gradient) !important;
        border-color: #023047 !important;
      }

      .bg-primary,
      .badge-primary,
      .avatar-title.bg-primary,
      .notification,
      .nav-pills .nav-link.active,
      .pagination .page-item.active .page-link,
      .form-check-input:checked,
      .progress-bar {
        background: var(--acadify-primary-gradient) !important;
        border-color: #023047 !important;
        color: #ffffff !important;
      }

      .btn-outline-primary {
        color: #023047 !important;
        border-color: #023047 !important;
      }

      .btn-outline-primary:hover,
      .btn-outline-primary:focus {
        color: #ffffff !important;
        background: var(--acadify-primary-gradient) !important;
        border-color: #023047 !important;
      }

      .btn-label-info {
        background: rgba(251, 133, 0, 0.16) !important;
        border-color: rgba(251, 133, 0, 0.28) !important;
        color: #8c4200 !important;
      }

      .btn-label-success {
        background: rgba(33, 158, 188, 0.16) !important;
        border-color: rgba(33, 158, 188, 0.28) !important;
        color: #0d5b73 !important;
      }

      .card,
      .card.card-round {
        border: 1px solid rgba(251, 133, 0, 0.18);
        box-shadow: 0 14px 32px rgba(251, 133, 0, 0.09);
      }

      .card .card-title,
      .h1,
      .h2,
      h1,
      h2,
      h3,
      h4,
      h5,
      h6 {
        color: #7f3e09;
      }

      .icon-primary {
        background: var(--acadify-primary-gradient) !important;
      }

      .icon-info {
        background: linear-gradient(135deg, #ffb703 0%, #fb8500 100%) !important;
      }

      .icon-success {
        background: linear-gradient(135deg, #219ebc 0%, #023047 100%) !important;
      }

      .icon-secondary {
        background: linear-gradient(135deg, #f42b03 0%, #fb8500 100%) !important;
      }

      .card-primary {
        background: var(--acadify-primary-gradient) !important;
      }

      .text-primary,
      a {
        color: #023047 !important;
      }

      a:hover,
      a:focus,
      .text-primary:hover {
        color: #219ebc !important;
      }

      .badge-success {
        background-color: #219ebc !important;
        color: #ffffff !important;
      }

      .table thead th {
        color: #b15a00;
      }

      .acadify-logo {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        color: #ffffff !important;
        text-decoration: none;
      }

      .acadify-logo .brand-mark {
        width: 30px;
        height: 30px;
        border-radius: 10px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background: linear-gradient(135deg, #023047 0%, #219ebc 100%);
        color: #0f2f45;
      }

      .acadify-logo-img {
        width: 30px;
        height: 30px;
        border-radius: 8px;
        object-fit: contain;
        background: #ffffff;
        padding: 2px;
      }

      .acadify-logo .brand-text {
        font-weight: 700;
        letter-spacing: 0.35px;
      }

      .topbar-school-chip {
        background: rgba(33, 158, 188, 0.2);
        color: #0c4f64;
        border: 1px solid rgba(2, 48, 71, 0.25);
        border-radius: 999px;
        padding: 6px 12px;
        font-size: 12px;
        font-weight: 600;
      }

      .footer {
        border-top: 1px solid rgba(251, 133, 0, 0.25);
        background: rgba(255, 255, 255, 0.75);
        backdrop-filter: blur(2px);
      }

      .footer .brand-name {
        font-weight: 700;
        color: #9d4c00;
      }

      .page-inner {
        animation: fadeUp 0.35s ease-out;
      }

      @keyframes fadeUp {
        from {
          opacity: 0;
          transform: translateY(8px);
        }
        to {
          opacity: 1;
          transform: translateY(0);
        }
      }
    </style>
  </head>
  <body>
    <div class="wrapper">
