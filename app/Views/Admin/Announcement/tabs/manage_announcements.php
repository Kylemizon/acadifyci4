<?php $announcements = $announcements ?? []; ?>

<div class="table-responsive">
  <table class="table table-hover align-middle mb-0">
    <thead>
      <tr>
        <th>Title</th>
        <th>Audience</th>
        <th>Status</th>
        <th>Message Preview</th>
        <th>Attachment</th>
        <th>Posted By</th>
        <th>Posted Date</th>
        <th class="text-end">Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($announcements as $row): ?>
        <?php
          $announcementId = (int) ($row['announcement_id'] ?? 0);
          $message = (string) ($row['message'] ?? '');
          $attachmentPath = trim((string) ($row['attachment_path'] ?? ''));
          $attachmentName = trim((string) ($row['attachment_name'] ?? ''));
          $attachmentLabel = $attachmentName !== '' ? $attachmentName : basename($attachmentPath);
          $attachmentExtension = strtolower((string) pathinfo($attachmentLabel, PATHINFO_EXTENSION));
          $isImageAttachment = in_array($attachmentExtension, ['jpg', 'jpeg', 'png', 'gif', 'webp', 'bmp', 'svg'], true);
        ?>
        <tr>
          <td><?= esc((string) ($row['title'] ?? 'Untitled')) ?></td>
          <td><span class="badge bg-info text-dark"><?= esc((string) ($row['audience'] ?? 'All')) ?></span></td>
          <td>
            <?php $status = (string) ($row['status'] ?? 'Published'); ?>
            <span class="badge <?= $status === 'Draft' ? 'bg-secondary' : 'bg-success' ?>"><?= esc($status) ?></span>
          </td>
          <td><?= esc(strlen($message) > 90 ? substr($message, 0, 90) . '...' : $message) ?></td>
          <td>
            <?php if ($attachmentPath !== ''): ?>
              <a
                href="<?= base_url('admin/announcement/view-attachment?path=' . rawurlencode($attachmentPath)) ?>"
                target="_blank"
                rel="noopener"
                title="<?= esc($attachmentPath, 'attr') ?>"
                class="d-inline-block"
              >
                <?php if ($isImageAttachment): ?>
                  <img
                    src="<?= base_url('admin/announcement/view-attachment?path=' . rawurlencode($attachmentPath)) ?>"
                    alt="<?= esc($attachmentLabel, 'attr') ?>"
                    class="img-thumbnail"
                    style="max-width: 96px; max-height: 96px; object-fit: cover;"
                  >
                <?php else: ?>
                  <div class="d-inline-flex align-items-center gap-2 px-3 py-2 border rounded-3 bg-light text-break" style="max-width: 220px;">
                    <i class="fas fa-file-alt text-primary"></i>
                    <span class="small"><?= esc($attachmentLabel) ?></span>
                  </div>
                <?php endif; ?>
              </a>
            <?php else: ?>
              <span class="text-muted">No file</span>
            <?php endif; ?>
          </td>
          <td><?= esc((string) ($row['posted_by_username'] ?? 'System')) ?></td>
          <td><?= esc((string) ($row['posted_date'] ?? 'N/A')) ?></td>
          <td class="text-end">
            <div class="d-inline-flex gap-1">
              <button
                type="button"
                class="btn btn-sm btn-outline-primary js-announcement-edit-btn"
                data-announcement-id="<?= esc((string) $announcementId, 'attr') ?>"
                data-announcement-title="<?= esc((string) ($row['title'] ?? ''), 'attr') ?>"
                data-announcement-message="<?= esc((string) $message, 'attr') ?>"
                data-announcement-audience="<?= esc((string) ($row['audience'] ?? 'All'), 'attr') ?>"
                data-announcement-status="<?= esc((string) ($row['status'] ?? 'Published'), 'attr') ?>"
              >
                Edit
              </button>
              <form method="post" action="<?= base_url('admin/announcement/delete/' . $announcementId) ?>" class="d-inline" onsubmit="return confirm('Delete this announcement?');">
                <?= csrf_field() ?>
                <button type="submit" class="btn btn-sm btn-outline-danger">Delete</button>
              </form>
            </div>
          </td>
        </tr>
      <?php endforeach; ?>
      <?php if (empty($announcements)): ?>
        <tr><td colspan="8" class="text-center text-muted py-4">No announcements found.</td></tr>
      <?php endif; ?>
    </tbody>
  </table>
</div>

<div class="modal fade" id="editAnnouncementModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-lg modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Edit Announcement</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form id="editAnnouncementForm" method="post" action="<?= base_url('admin/announcement/update/0') ?>">
        <?= csrf_field() ?>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" id="editAnnouncementTitle" name="title" class="form-control" required>
          </div>
          <div class="row g-3 mb-3">
            <div class="col-md-6">
              <label class="form-label">Audience</label>
              <select id="editAnnouncementAudience" name="audience" class="form-select">
                <option value="All">All</option>
                <option value="Administrators">Administrators</option>
                <option value="Teachers">Teachers</option>
                <option value="Parents">Parents</option>
                <option value="Students">Students</option>
              </select>
            </div>
            <div class="col-md-6">
              <label class="form-label">Status</label>
              <select id="editAnnouncementStatus" name="status" class="form-select">
                <option value="Published">Published</option>
                <option value="Draft">Draft</option>
              </select>
            </div>
          </div>
          <div class="mb-3">
            <label class="form-label">Message</label>
            <textarea id="editAnnouncementMessage" name="message" class="form-control" rows="8" required></textarea>
          </div>
          <div class="mb-3">
            <label class="form-label">Attachment</label>
            <input type="file" name="attachment" class="form-control" accept="image/*,.pdf,.doc,.docx,.xls,.xlsx,.ppt,.pptx,.txt">
            <div class="form-text">Upload a replacement file only if needed. Leave blank to keep the existing attachment.</div>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Update Announcement</button>
        </div>
      </form>
    </div>
  </div>
</div>
