<?php
$alerts = is_array($alerts ?? null) ? $alerts : [];
$statusFilter = (string) ($statusFilter ?? 'all');
$priorityFilter = (string) ($priorityFilter ?? 'all');
$recentActions = is_array($recentActions ?? null) ? $recentActions : [];

$statusOptions = ['all' => 'All', 'concern' => 'Needs Attention', 'positive' => 'Perfect Attendance'];
$priorityOptions = ['all' => 'All', 'high' => 'High', 'medium' => 'Medium', 'positive' => 'Positive'];
?>
<style>
  .attn-page { padding-bottom: 2rem; }

  .attn-shell {
    position: relative;
    overflow: hidden;
    border-radius: 28px;
    padding: 1.5rem;
    color: #f8fafc;
    background: linear-gradient(135deg, #0f172a 0%, #12385a 46%, #0f766e 100%);
    box-shadow: 0 28px 60px rgba(15, 23, 42, 0.26);
    margin-bottom: 1.5rem;
  }

  .attn-shell::before,
  .attn-shell::after {
    content: '';
    position: absolute;
    border-radius: 999px;
    pointer-events: none;
    filter: blur(12px);
    opacity: 0.18;
  }

  .attn-shell::before { width: 220px; height: 220px; right: -40px; top: -50px; background: #fbbf24; }
  .attn-shell::after { width: 160px; height: 160px; left: -20px; bottom: -50px; background: #34d399; }

  .attn-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.45rem 0.8rem;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.16);
    font-size: 0.78rem;
    text-transform: uppercase;
    letter-spacing: 0.08em;
    position: relative;
  }

  .attn-shell h3, .attn-shell .text-white-50 { position: relative; }

  .attn-card {
    border: 0;
    border-radius: 22px;
    box-shadow: 0 18px 34px rgba(15, 23, 42, 0.08);
  }

  .attn-controls label {
    font-size: 0.72rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
    color: #64748b;
    font-weight: 700;
    margin-bottom: 0.25rem;
    display: block;
  }

  .attn-alert-card {
    display: flex;
    gap: 1rem;
    align-items: flex-start;
    border: 1px solid #e2e8f0;
    border-radius: 16px;
    padding: 1rem 1.2rem;
    margin-bottom: 0.75rem;
    background: #fff;
  }

  .attn-alert-card:last-child { margin-bottom: 0; }

  .attn-alert-dot {
    width: 14px;
    height: 14px;
    border-radius: 50%;
    flex-shrink: 0;
    margin-top: 0.35rem;
  }

  .attn-alert-dot.red { background: #ef4444; box-shadow: 0 0 0 3px rgba(239, 68, 68, 0.15); }
  .attn-alert-dot.yellow { background: #f59e0b; box-shadow: 0 0 0 3px rgba(245, 158, 11, 0.15); }
  .attn-alert-dot.white { background: #e2e8f0; border: 1px solid #cbd5e1; }

  .attn-alert-body { flex: 1; min-width: 0; }

  .attn-alert-name { font-weight: 700; color: #0f172a; font-size: 1rem; }
  .attn-alert-context { color: #64748b; font-size: 0.8rem; margin-bottom: 0.3rem; }
  .attn-alert-message { color: #334155; font-size: 0.9rem; margin-bottom: 0.5rem; }

  .attn-alert-metric {
    display: inline-flex;
    flex-direction: column;
    margin-bottom: 0.5rem;
  }

  .attn-alert-metric .num { font-size: 1.4rem; font-weight: 700; color: #b91c1c; line-height: 1; }
  .attn-alert-metric .lbl { font-size: 0.72rem; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.04em; }

  .attn-alert-actions { display: flex; flex-wrap: wrap; gap: 0.5rem; }

  .attn-alert-actions .btn.is-done { pointer-events: none; opacity: 0.7; }

  .attn-recent-item {
    font-size: 0.82rem;
    color: #475569;
    padding: 0.5rem 0;
    border-bottom: 1px solid #edf2f7;
  }

  .attn-recent-item:last-child { border-bottom: 0; }

  .attn-recent-time { color: #94a3b8; font-size: 0.74rem; }
</style>

<div class="container attn-page">
  <div class="page-inner">
    <div class="attn-shell">
      <div class="attn-eyebrow"><i class="fas fa-bell"></i> Attendance Alerts</div>
      <h3 class="fw-bold mt-2 mb-1 text-white">Attendance Alerts</h3>
      <div class="text-white-50">Notify teachers or administrators about attendance concerns across your classes.</div>
    </div>

    <div class="card attn-card mb-3">
      <div class="card-body">
        <form method="get" action="<?= base_url('teacher/attendance/alerts') ?>" class="row g-3 align-items-end attn-controls">
          <div class="col-6 col-md-3">
            <label>Status</label>
            <select class="form-select" name="status" onchange="this.form.submit()">
              <?php foreach ($statusOptions as $key => $label): ?>
                <option value="<?= esc($key, 'attr') ?>" <?= $statusFilter === $key ? 'selected' : '' ?>><?= esc($label) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-6 col-md-3">
            <label>Priority</label>
            <select class="form-select" name="priority" onchange="this.form.submit()">
              <?php foreach ($priorityOptions as $key => $label): ?>
                <option value="<?= esc($key, 'attr') ?>" <?= $priorityFilter === $key ? 'selected' : '' ?>><?= esc($label) ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </form>
      </div>
    </div>

    <div class="row g-3">
      <div class="col-12 col-lg-8">
        <?php if (empty($alerts)): ?>
          <div class="card attn-card">
            <div class="card-body text-center text-muted py-5">
              <i class="fas fa-circle-check fa-2x mb-3 d-block text-success"></i>
              No alerts match this filter.
            </div>
          </div>
        <?php else: ?>
          <?php foreach ($alerts as $alert): ?>
            <div class="attn-alert-card" data-student="<?= (int) $alert['student_id'] ?>" data-schedule="<?= (int) $alert['schedule_id'] ?>" data-type="<?= esc($alert['type'], 'attr') ?>" data-message="<?= esc((string) $alert['message'], 'attr') ?>">
              <span class="attn-alert-dot <?= esc($alert['icon'], 'attr') ?>"></span>
              <div class="attn-alert-body">
                <div class="attn-alert-name"><?= esc((string) $alert['name']) ?></div>
                <div class="attn-alert-context"><?= esc((string) $alert['section']) ?><?= $alert['subject'] !== '' ? ' &middot; ' . esc((string) $alert['subject']) : '' ?></div>
                <div class="attn-alert-message">
                  <?= esc((string) $alert['message']) ?>
                  <?php if ($alert['type'] === 'perfect'): ?><br><span class="text-muted">Congratulations!</span><?php endif; ?>
                </div>
                <?php if ($alert['metric'] !== null): ?>
                  <div class="attn-alert-metric">
                    <span class="num"><?= esc(number_format((float) $alert['metric'], 0)) ?>%</span>
                    <span class="lbl">Current Attendance</span>
                  </div>
                <?php endif; ?>

                <?php if (! empty($alert['actions'])): ?>
                  <div class="attn-alert-actions">
                    <?php foreach ($alert['actions'] as $actionKey): ?>
                      <?php if ($actionKey === 'view_student'): ?>
                        <a href="<?= base_url('teacher/class/' . (int) $alert['schedule_id']) ?>" class="btn btn-outline-secondary btn-sm">View Student</a>
                      <?php elseif ($actionKey === 'view_details'): ?>
                        <a href="<?= base_url('teacher/attendance/sheet?schedule_id=' . (int) $alert['schedule_id']) ?>" class="btn btn-outline-secondary btn-sm">View Details</a>
                      <?php elseif ($actionKey === 'notify_parent'): ?>
                        <button type="button" class="btn btn-outline-danger btn-sm attn-alert-btn" data-action="notify_parent">Notify Parent</button>
                      <?php elseif ($actionKey === 'generate_warning'): ?>
                        <button type="button" class="btn btn-outline-danger btn-sm attn-alert-btn" data-action="generate_warning">Generate Warning</button>
                      <?php endif; ?>
                    <?php endforeach; ?>
                  </div>
                <?php endif; ?>
              </div>
            </div>
          <?php endforeach; ?>
        <?php endif; ?>
      </div>

      <div class="col-12 col-lg-4">
        <div class="card attn-card">
          <div class="card-body">
            <h6 class="fw-bold mb-3">Recent Actions</h6>
            <?php if (empty($recentActions)): ?>
              <div class="text-muted small">No actions logged yet.</div>
            <?php else: ?>
              <?php foreach ($recentActions as $entry): ?>
                <div class="attn-recent-item">
                  <div><?= $entry['action'] === 'notify_parent' ? 'Notified parent of' : 'Generated warning for' ?> <strong><?= esc((string) $entry['name']) ?></strong></div>
                  <div class="attn-recent-time"><?= esc(date('M j, g:i A', strtotime((string) $entry['created_at']))) ?></div>
                </div>
              <?php endforeach; ?>
            <?php endif; ?>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<script>
(function () {
  document.addEventListener('click', function (e) {
    var btn = e.target.closest('.attn-alert-btn');
    if (! btn) { return; }

    var card = btn.closest('.attn-alert-card');
    if (! card) { return; }

    var studentId = card.getAttribute('data-student');
    var scheduleId = card.getAttribute('data-schedule');
    var alertType = card.getAttribute('data-type');
    var action = btn.getAttribute('data-action');
    var message = card.getAttribute('data-message');

    var originalLabel = btn.textContent;
    btn.disabled = true;

    var body = new URLSearchParams();
    body.set('student_id', studentId);
    body.set('schedule_id', scheduleId);
    body.set('alert_type', alertType);
    body.set('action', action);
    body.set('message', message);

    fetch('<?= base_url('teacher/attendance/alert-action') ?>', {
      method: 'POST',
      headers: { 'X-Requested-With': 'XMLHttpRequest' },
      body: body
    })
      .then(function (res) { return res.json(); })
      .then(function (json) {
        if (json && json.ok) {
          btn.textContent = action === 'notify_parent' ? 'Notified ✓' : 'Warning Logged ✓';
          btn.classList.add('is-done');
        } else {
          btn.disabled = false;
          btn.textContent = originalLabel;
          alert((json && json.error) || 'Unable to log this action.');
        }
      })
      .catch(function () {
        btn.disabled = false;
        btn.textContent = originalLabel;
        alert('Network error.');
      });
  });
})();
</script>
