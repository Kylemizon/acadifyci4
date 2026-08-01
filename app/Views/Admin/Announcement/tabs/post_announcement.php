<div class="row g-3">
  <div class="col-lg-8">
    <div class="card shadow-none border">
      <div class="card-body">
        <h5 class="fw-semibold mb-3">Create Announcement</h5>
        <form method="post" action="<?= base_url('admin/announcement/store') ?>" enctype="multipart/form-data">
          <?= csrf_field() ?>
          <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" placeholder="e.g. Midterm Schedule Update" required>
          </div>
          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label class="form-label">Audience</label>
              <div class="js-audience-group">
                <?php foreach (['All', 'Administrators', 'Teachers', 'Parents', 'Students'] as $audienceOption): ?>
                  <div class="form-check">
                    <input
                      class="form-check-input js-audience-checkbox"
                      type="checkbox"
                      name="audience[]"
                      value="<?= esc($audienceOption, 'attr') ?>"
                      id="postAudience<?= esc($audienceOption, 'attr') ?>"
                      <?= $audienceOption === 'All' ? 'checked' : '' ?>
                    >
                    <label class="form-check-label" for="postAudience<?= esc($audienceOption, 'attr') ?>"><?= esc($audienceOption) ?></label>
                  </div>
                <?php endforeach; ?>
              </div>
            </div>
            <div class="col-md-6">
              <label class="form-label">Status</label>
              <select name="status" class="form-select">
                <option value="Published">Published</option>
                <option value="Draft">Draft</option>
              </select>
              <label class="form-label mt-3">Category</label>
              <select name="category" class="form-select">
                <option value="General">General</option>
                <option value="Important">Important</option>
                <option value="Academic">Academic</option>
                <option value="Event">Event</option>
                <option value="Holiday">Holiday</option>
                <option value="Emergency">Emergency</option>
              </select>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Message</label>
            <textarea name="message" class="form-control" rows="7" placeholder="Type your announcement message here..." required></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label">Attachment</label>
            <input type="file" name="attachment" class="form-control" accept="image/*,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt">
            <div class="form-text">Optional. Attach an image or document for the announcement.</div>
          </div>
          <div class="d-flex justify-content-end gap-2">
            <button type="reset" class="btn btn-light">Clear</button>
            <button type="submit" class="btn btn-primary">Publish</button>
          </div>
        </form>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    <div class="card shadow-none border h-100">
      <div class="card-body">
        <h6 class="fw-semibold mb-3">Posting Tips</h6>
        <ul class="mb-0 ps-3">
          <li class="mb-2">Use clear, actionable titles.</li>
          <li class="mb-2">Include date/time for events.</li>
          <li class="mb-2">Keep messages concise and specific.</li>
          <li>Double-check audience before publishing.</li>
        </ul>
      </div>
    </div>
  </div>
</div>

<script>
  (function () {
    document.querySelectorAll('.js-audience-group').forEach((group) => {
      const checkboxes = group.querySelectorAll('.js-audience-checkbox');
      const allCheckbox = group.querySelector('.js-audience-checkbox[value="All"]');

      if (!allCheckbox) {
        return;
      }

      checkboxes.forEach((checkbox) => {
        checkbox.addEventListener('change', function () {
          if (this === allCheckbox) {
            if (this.checked) {
              checkboxes.forEach((other) => {
                if (other !== allCheckbox) {
                  other.checked = false;
                }
              });
            }
          } else if (this.checked) {
            allCheckbox.checked = false;
          }
        });
      });
    });
  })();
</script>
