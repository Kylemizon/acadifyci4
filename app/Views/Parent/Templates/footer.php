      </main>
    </div>
    <script src="<?= base_url('assets/')?>js/core/popper.min.js"></script>
    <script src="<?= base_url('assets/')?>js/core/bootstrap.min.js"></script>
    <script>
      (function () {
        var layout = document.getElementById('parentLayout');
        var toggleBtn = document.getElementById('sidebarToggleBtn');
        var restoreBtn = document.getElementById('sidebarRestoreBtn');
        var backdrop = document.getElementById('sidebarBackdrop');

        function hideSidebar() {
          layout.classList.add('sidebar-hidden');
          localStorage.setItem('parentSidebarHidden', '1');
        }

        function showSidebar() {
          layout.classList.remove('sidebar-hidden');
          localStorage.setItem('parentSidebarHidden', '0');
        }

        if (layout && toggleBtn) {
          toggleBtn.addEventListener('click', function () {
            if (layout.classList.contains('sidebar-hidden')) {
              showSidebar();
            } else {
              hideSidebar();
            }
          });
        }
        if (layout && restoreBtn) {
          restoreBtn.addEventListener('click', showSidebar);
        }
        if (layout && backdrop) {
          backdrop.addEventListener('click', hideSidebar);
        }
      })();
    </script>
  </body>
</html>
