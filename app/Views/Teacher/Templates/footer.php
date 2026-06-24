<footer class="footer">
          <div class="container-fluid d-flex justify-content-between">
            <nav class="pull-left">
              <ul class="nav">
                <li class="nav-item">
                  <a class="nav-link" href="#">About Acadify</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="#">Help Center</a>
                </li>
                <li class="nav-item">
                  <a class="nav-link" href="#">Contact Registrar</a>
                </li>
              </ul>
            </nav>
            <div class="copyright">
              <?= date('Y') ?> <span class="brand-name">Acadify School Information System</span>
            </div>
            <div>
              Version 1.0 | Secure Campus Operations
            </div>
          </div>
        </footer>
      </div>    
    </div>
    <!--   Core JS Files   -->
    <script src="<?= base_url('assets/')?>js/core/jquery-3.7.1.min.js"></script>
    <script src="<?= base_url('assets/')?>js/core/popper.min.js"></script>
    <script src="<?= base_url('assets/')?>js/core/bootstrap.min.js"></script>

    <!-- jQuery Scrollbar -->
    <script src="<?= base_url('assets/')?>js/plugin/jquery-scrollbar/jquery.scrollbar.min.js"></script>

    <!-- Chart JS -->
    <script src="<?= base_url('assets/')?>js/plugin/chart.js/chart.min.js"></script>

    <!-- jQuery Sparkline -->
    <script src="<?= base_url('assets/')?>js/plugin/jquery.sparkline/jquery.sparkline.min.js"></script>

    <!-- Chart Circle -->
    <script src="<?= base_url('assets/')?>js/plugin/chart-circle/circles.min.js"></script>

    <!-- Datatables -->
    <script src="https://cdn.datatables.net/2.3.7/js/dataTables.min.js"></script>

    <!-- Bootstrap Notify -->
    <script src="<?= base_url('assets/')?>js/plugin/bootstrap-notify/bootstrap-notify.min.js"></script>

    <!-- jQuery Vector Maps -->
    <script src="<?= base_url('assets/')?>js/plugin/jsvectormap/jsvectormap.min.js"></script>
    <script src="<?= base_url('assets/')?>js/plugin/jsvectormap/world.js"></script>

    <!-- Sweet Alert -->
    <script src="<?= base_url('assets/')?>js/plugin/sweetalert/sweetalert.min.js"></script>

    <!-- Kaiadmin JS -->
    <script src="<?= base_url('assets/')?>js/kaiadmin.min.js"></script>

    <!-- Kaiadmin DEMO methods, don't include it in your project! -->
    <script src="<?= base_url('assets/')?>js/setting-demo.js"></script>
    <script src="<?= base_url('assets/')?>js/demo.js"></script>
    <script>
      function resetTeacherShellState() {
        const root = document.documentElement;
        const body = document.body;

        if (root) {
          root.classList.remove('modal-open', 'nav_open', 'topbar_open', 'pagesidebar_open', 'quick_sidebar_open');
        }

        if (body) {
          body.classList.remove('modal-open');
          body.style.removeProperty('overflow');
          body.style.removeProperty('padding-right');
        }

        document.querySelectorAll('.modal-backdrop, .quick-sidebar-overlay, .note-modal-backdrop').forEach((overlay) => {
          overlay.remove();
        });

        document.querySelectorAll('.sidebar, .main-panel, .wrapper').forEach((element) => {
          element.classList.remove('show', 'is-show', 'sidebar_minimize_hover');
        });
      }

      resetTeacherShellState();
      window.addEventListener('pageshow', resetTeacherShellState);

      $("#lineChart").sparkline([102, 109, 120, 99, 110, 105, 115], {
        type: "line",
        height: "70",
        width: "100%",
        lineWidth: "2",
        lineColor: "#219ebc",
        fillColor: "rgba(33, 158, 188, 0.2)",
      });

      $("#lineChart2").sparkline([99, 125, 122, 105, 110, 124, 115], {
        type: "line",
        height: "70",
        width: "100%",
        lineWidth: "2",
        lineColor: "#023047",
        fillColor: "rgba(2, 48, 71, 0.2)",
      });

      $("#lineChart3").sparkline([105, 103, 123, 100, 95, 105, 115], {
        type: "line",
        height: "70",
        width: "100%",
        lineWidth: "2",
        lineColor: "#219ebc",
        fillColor: "rgba(33, 158, 188, 0.12)",
      });
    </script>
  </body>
</html>
