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
        background: linear-gradient(90deg, rgba(2, 48, 71, 0.05) 0%, rgba(33, 158, 188, 0.1) 100%), #ffffff;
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
      .sidebar .nav > .nav-item a:focus {
        background: linear-gradient(135deg, #219ebc 0%, #023047 100%) !important;
        box-shadow: 0 6px 14px rgba(2, 48, 71, 0.28);
        color: #ffffff !important;
      }

      .sidebar .nav > .nav-item > a:hover p,
      .sidebar .nav > .nav-item > a:hover i,
      .sidebar .nav > .nav-item > a:hover .caret,
      .sidebar .nav > .nav-item > a:focus p,
      .sidebar .nav > .nav-item > a:focus i,
      .sidebar .nav > .nav-item > a:focus .caret {
        color: #ffffff !important;
      }

      /* Theme's built-in "active item" indicator: a 2px colored bar pinned
         to the left edge via a :before pseudo-element. Hide it along with
         the background highlight removed above. */
      .sidebar .nav > .nav-item.active > a:before,
      .sidebar .nav > .nav-item > a[aria-expanded="true"]:before {
        display: none !important;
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

      /* Theme sets padding:0 on these, so the clickable area is just the
         bare icon glyph -- give it real breathing room to hit. */
      .nav-toggle .btn-toggle {
        padding: 8px !important;
        border-radius: 10px !important;
        transition: background 0.2s ease;
      }

      .nav-toggle .btn-toggle:hover {
        background: rgba(2, 48, 71, 0.08) !important;
      }

      .sidebar-logo .nav-toggle .btn-toggle:hover {
        background: rgba(255, 255, 255, 0.18) !important;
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
        border-top: none;
        background: var(--acadify-primary-gradient);
        color: #eafaff;
      }

      .footer .nav-link {
        color: rgba(255, 255, 255, 0.85) !important;
      }

      .footer .nav-link:hover {
        color: #ffffff !important;
      }

      .footer .copyright {
        color: rgba(255, 255, 255, 0.85);
      }

      .footer .brand-name {
        font-weight: 700;
        color: #ffffff;
      }

      .global-search-group {
        position: relative;
      }

      .global-search-dropdown {
        display: none;
        position: absolute;
        top: calc(100% + 8px);
        left: 0;
        width: max(100%, 340px);
        max-height: 420px;
        overflow-y: auto;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 14px;
        box-shadow: 0 20px 44px rgba(15, 23, 42, 0.16);
        z-index: 1050;
        padding: 0.4rem;
      }

      .global-search-dropdown.is-open {
        display: block;
      }

      .global-search-group-label {
        text-transform: uppercase;
        font-size: 0.68rem;
        letter-spacing: 0.06em;
        font-weight: 700;
        color: #94a3b8;
        padding: 0.5rem 0.6rem 0.2rem;
      }

      .global-search-item {
        display: flex;
        flex-direction: column;
        gap: 0.1rem;
        padding: 0.5rem 0.6rem;
        border-radius: 10px;
        text-decoration: none;
        color: #0f172a !important;
        cursor: pointer;
      }

      .global-search-item .gs-title {
        font-weight: 600;
        font-size: 0.88rem;
      }

      .global-search-item .gs-subtitle {
        font-size: 0.76rem;
        color: #64748b;
      }

      .global-search-item:hover,
      .global-search-item.is-active {
        background: rgba(8, 145, 178, 0.1);
      }

      .global-search-empty,
      .global-search-hint {
        padding: 0.7rem 0.6rem;
        font-size: 0.82rem;
        color: #94a3b8;
        text-align: center;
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
