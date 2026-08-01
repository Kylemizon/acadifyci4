      </main>
    </div>
    <script src="<?= base_url('assets/')?>js/core/popper.min.js"></script>
    <script src="<?= base_url('assets/')?>js/core/bootstrap.min.js"></script>
    <script>
      (function () {
        var layout = document.getElementById('studentLayout');
        var toggleBtn = document.getElementById('sidebarToggleBtn');
        if (layout && toggleBtn) {
          toggleBtn.addEventListener('click', function () {
            var hidden = layout.classList.toggle('sidebar-hidden');
            localStorage.setItem('studentSidebarHidden', hidden ? '1' : '0');
          });
        }
      })();
    </script>
  </body>
</html>
