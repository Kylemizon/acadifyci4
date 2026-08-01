<style>
  .tm-add-avatar {
    width: 56px;
    height: 56px;
    border-radius: 16px;
    background: linear-gradient(135deg, #b45309, #ea580c);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 700;
    font-size: 1.3rem;
    flex-shrink: 0;
  }

  .tm-add-group-label {
    text-transform: uppercase;
    font-size: 0.7rem;
    font-weight: 700;
    letter-spacing: 0.06em;
    color: #92400e;
    margin-bottom: 4px;
  }

  .tm-add-hint {
    font-size: 0.78rem;
    color: #78716c;
    margin-top: 4px;
  }

  .tm-notes-card {
    background: #fff7ed;
    border: 1px solid #fde8cf;
  }

  .tm-notes-list {
    list-style: none;
    padding: 0;
    margin: 0;
    display: flex;
    flex-direction: column;
    gap: 12px;
  }

  .tm-notes-list li {
    display: flex;
    gap: 10px;
    font-size: 0.86rem;
    color: #57534e;
  }

  .tm-notes-list i {
    color: #b45309;
    margin-top: 2px;
  }
</style>

<div class="row g-3">
  <div class="col-lg-8">
    <div class="card card-round">
      <div class="card-body">
        <div class="d-flex align-items-center gap-3 mb-4">
          <div class="tm-add-avatar" id="tmAvatarPreview">?</div>
          <div>
            <h5 class="mb-1">New Teacher Profile</h5>
            <p class="text-muted mb-0 small">Creates a login account and a faculty record in one step.</p>
          </div>
        </div>

        <form class="row g-3" action="<?= base_url('admin/teacher-management/store') ?>" method="post">
          <?= csrf_field() ?>

          <div class="col-12">
            <div class="tm-add-group-label">Identity</div>
          </div>
          <div class="col-md-6">
            <label class="form-label">First Name</label>
            <input type="text" name="first_name" id="tmFirstName" class="form-control" placeholder="e.g. Maria" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Last Name</label>
            <input type="text" name="last_name" id="tmLastName" class="form-control" placeholder="e.g. Cruz" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Contact Number</label>
            <input type="text" name="contact_number" class="form-control" placeholder="09XXXXXXXXX">
            <div class="tm-add-hint">Optional.</div>
          </div>

          <div class="col-12 mt-4">
            <div class="tm-add-group-label">Account Access</div>
          </div>
          <div class="col-md-6">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" placeholder="teacher@acadify.edu" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Username</label>
            <input type="text" name="username" class="form-control" placeholder="Defaults to email">
            <div class="tm-add-hint">Leave blank to sign in with the email above.</div>
          </div>
          <div class="col-md-6">
            <label class="form-label">Password</label>
            <input type="password" name="password" class="form-control" placeholder="Leave blank to auto-generate a password" autocomplete="new-password">
            <div class="tm-add-hint">If left blank, a random password is generated and shown once after saving -- share it with the teacher so they can log in and change it.</div>
          </div>

          <div class="col-12 d-flex justify-content-end mt-4">
            <button type="submit" class="btn btn-primary px-4">
              <i class="fas fa-user-plus me-1"></i> Create Teacher
            </button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card card-round tm-notes-card h-100">
      <div class="card-body">
        <h6 class="mb-3">Before you create this account</h6>
        <ul class="tm-notes-list">
          <li><i class="fas fa-envelope"></i> Use the school email format so directory search stays consistent.</li>
          <li><i class="fas fa-toggle-on"></i> New teachers are added as Active and can sign in immediately.</li>
          <li><i class="fas fa-key"></i> They should change the default password on first login.</li>
        </ul>
      </div>
    </div>
  </div>
</div>

<script>
  (function () {
    const firstName = document.getElementById('tmFirstName');
    const lastName = document.getElementById('tmLastName');
    const avatar = document.getElementById('tmAvatarPreview');

    if (!firstName || !lastName || !avatar) {
      return;
    }

    function updateAvatar() {
      const initials = (firstName.value.trim().charAt(0) + lastName.value.trim().charAt(0)).toUpperCase();
      avatar.textContent = initials !== '' ? initials : '?';
    }

    firstName.addEventListener('input', updateAvatar);
    lastName.addEventListener('input', updateAvatar);
  })();
</script>
