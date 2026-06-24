<div class="row g-3">
  <div class="col-lg-8">
    <div class="card card-round">
      <div class="card-header">
        <h5 class="mb-0">Add Teacher</h5>
      </div>
      <div class="card-body">
        <form class="row g-3" action="<?= base_url('admin/teacher-management/store') ?>" method="post">
          <?= csrf_field() ?>
          <div class="col-md-6">
            <label class="form-label">First Name</label>
            <input type="text" name="first_name" class="form-control" placeholder="Enter first name" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Last Name</label>
            <input type="text" name="last_name" class="form-control" placeholder="Enter last name" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Contact Number</label>
            <input type="text" name="contact_number" class="form-control" placeholder="09XXXXXXXXX">
          </div>
          <div class="col-md-6">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" placeholder="teacher@acadify.edu" required>
          </div>
          <div class="col-md-6">
            <label class="form-label">Username (optional)</label>
            <input type="text" name="username" class="form-control" placeholder="Defaults to email">
          </div>
          <div class="col-md-6">
            <label class="form-label">Password (optional)</label>
            <input type="text" name="password" class="form-control" placeholder="Defaults to Teacher@123">
          </div>
          <div class="col-md-6">
            <label class="form-label">Status</label>
            <select name="status" class="form-select" required>
              <option value="Active">Active</option>
              <option value="Inactive">Inactive</option>
            </select>
          </div>
          <div class="col-md-6 d-flex align-items-end">
            <button type="submit" class="btn btn-primary w-100">Create Teacher</button>
          </div>
        </form>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card card-round h-100">
      <div class="card-header">
        <h6 class="mb-0">Quick Notes</h6>
      </div>
      <div class="card-body">
        <ul class="mb-0 ps-3">
          <li>Use school email format for consistency.</li>
          <li>Set status to Active for currently teaching staff.</li>
          <li>Schedule assignments are managed in Teacher Schedule.</li>
        </ul>
      </div>
    </div>
  </div>
</div>
