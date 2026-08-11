<?php
$schoolYears = is_array($schoolYears ?? null) ? $schoolYears : [];
$activeSchoolYearId = (int) ($activeSchoolYearId ?? 0);
$selectedSchoolYear = is_array($selectedSchoolYear ?? null) ? $selectedSchoolYear : null;
$context = is_array($context ?? null) ? $context : [];

$selectedId = (int) ($selectedSchoolYear['school_year_id'] ?? 0);
$terms = is_array($selectedSchoolYear['terms'] ?? null) ? $selectedSchoolYear['terms'] : [];
$activities = is_array($activities ?? null) ? $activities : [];
?>
<style>
  .cal-page { padding-bottom: 2rem; }

  .cal-hero {
    position: relative;
    overflow: hidden;
    border-radius: 28px;
    padding: 1.5rem;
    color: #f8fafc;
    background: linear-gradient(135deg, #0f172a 0%, #334155 55%, #0891b2 100%);
    box-shadow: 0 28px 60px rgba(15, 23, 42, 0.26);
    margin-bottom: 1.5rem;
  }

  .cal-eyebrow {
    display: inline-flex;
    align-items: center;
    gap: 0.5rem;
    padding: 0.45rem 0.8rem;
    border-radius: 999px;
    background: rgba(255, 255, 255, 0.12);
    border: 1px solid rgba(255, 255, 255, 0.18);
    font-size: 0.78rem;
    text-transform: uppercase;
    letter-spacing: 0.08em;
  }

  .cal-card {
    border: 0;
    border-radius: 22px;
    box-shadow: 0 18px 34px rgba(15, 23, 42, 0.08);
  }

  .cal-stat-col { flex: 1 0 22%; max-width: 25%; }

  @media (max-width: 767px) {
    .cal-stat-col { flex: 1 0 45%; max-width: 50%; }
  }

  .cal-stat-tile {
    border-radius: 18px;
    border: 1px solid #e2e8f0;
    background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
    padding: 1.1rem 1.2rem;
    height: 100%;
  }

  .cal-stat-label {
    font-size: 0.78rem;
    color: #64748b;
    font-weight: 600;
    margin-bottom: 0.35rem;
  }

  .cal-stat-value {
    font-size: 1.5rem;
    font-weight: 700;
    color: #0f172a;
    line-height: 1.15;
  }

  .cal-sy-pill {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    border: 1px solid #e2e8f0;
    border-radius: 999px;
    padding: 0.4rem 0.9rem 0.4rem 0.4rem;
    font-weight: 600;
    font-size: 0.85rem;
    color: #334155 !important;
    text-decoration: none;
    background: #fff;
  }

  .cal-sy-pill.is-selected {
    border-color: #0f172a;
    background: #0f172a;
    color: #fff !important;
  }

  .cal-sy-pill .badge {
    font-size: 0.65rem;
  }

  .cal-term-card {
    border: 1px solid #e2e8f0;
    border-radius: 18px;
    padding: 1.1rem;
    height: 100%;
  }

  .cal-term-title {
    font-weight: 700;
    color: #0f172a;
    font-size: 1.05rem;
    margin-bottom: 0.75rem;
  }

  .cal-block-row {
    padding: 0.6rem 0;
    border-bottom: 1px solid #f1f5f9;
  }

  .cal-block-row:last-child { border-bottom: 0; }

  .cal-block-label {
    font-weight: 600;
    color: #334155;
    font-size: 0.86rem;
    margin-bottom: 0.4rem;
  }

  .cal-block-dates {
    display: flex;
    align-items: center;
    gap: 0.5rem;
  }

  .cal-block-dates span {
    color: #94a3b8;
    font-size: 0.78rem;
    flex-shrink: 0;
  }

  .cal-block-dates input[type="date"] {
    flex: 1 1 0;
    min-width: 0;
    font-size: 0.82rem;
    padding: 0.3rem 0.5rem;
  }

  .cal-block-flags {
    display: flex;
    gap: 1rem;
    margin-top: 0.5rem;
  }

  .cal-block-flags .form-check {
    margin: 0;
  }

  .cal-block-flags .form-check-label {
    font-size: 0.78rem;
    color: #64748b;
  }
</style>

<div class="container cal-page">
  <div class="page-inner">
    <div class="cal-hero">
      <div class="cal-eyebrow"><i class="fas fa-calendar-alt"></i> Academic Calendar</div>
      <h3 class="fw-bold mt-2 mb-1 text-white">Academic Calendar</h3>
      <div class="text-white-50">The single source of truth for school year, term, and academic phase across the whole system.</div>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert alert-success"><?= esc((string) session()->getFlashdata('success')) ?></div>
    <?php endif; ?>

    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-danger"><?= esc((string) session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <div class="row g-3 mb-3">
      <div class="cal-stat-col">
        <div class="cal-stat-tile">
          <div class="cal-stat-label">Current school year</div>
          <div class="cal-stat-value"><?= esc((string) ($context['school_year'] ?? 'None')) ?></div>
        </div>
      </div>
      <div class="cal-stat-col">
        <div class="cal-stat-tile">
          <div class="cal-stat-label">Current term</div>
          <div class="cal-stat-value"><?= esc((string) ($context['term_name'] ?? 'None')) ?></div>
        </div>
      </div>
      <div class="cal-stat-col">
        <div class="cal-stat-tile">
          <div class="cal-stat-label">Current academic phase</div>
          <div class="cal-stat-value"><?= esc((string) ($context['phase_label'] ?? 'None')) ?></div>
        </div>
      </div>
      <div class="cal-stat-col">
        <div class="cal-stat-tile">
          <div class="cal-stat-label">Remaining days</div>
          <div class="cal-stat-value"><?= $context['remaining_days'] !== null ? esc((string) $context['remaining_days']) : 'None' ?></div>
        </div>
      </div>
    </div>

    <?php if (! ($context['has_active_school_year'] ?? false)): ?>
      <div class="alert alert-warning d-flex align-items-center gap-2 mb-3">
        <i class="fas fa-exclamation-triangle"></i>
        <div>No school year is marked Active yet. Create one below, fill in its block dates, then set it Active.</div>
      </div>
    <?php elseif (! empty($context['status_message'])): ?>
      <div class="alert alert-light border d-flex align-items-center gap-2 mb-3">
        <i class="fas fa-info-circle text-muted"></i>
        <div class="text-muted"><?= esc((string) $context['status_message']) ?></div>
      </div>
    <?php endif; ?>

    <div class="card cal-card mb-3">
      <div class="card-body">
        <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-3">
          <h6 class="fw-bold mb-0">School Years</h6>
          <form method="post" action="<?= base_url('admin/academic-calendar/store') ?>" class="d-flex gap-2">
            <input type="text" class="form-control form-control-sm" name="school_year" placeholder="e.g. 2027-2028" pattern="\d{4}-\d{4}" style="width:160px;" required>
            <button type="submit" class="btn btn-primary btn-sm"><i class="fas fa-plus me-1"></i>Add School Year</button>
          </form>
        </div>

        <?php if (empty($schoolYears)): ?>
          <div class="text-muted small">No school years yet — add one above to get started.</div>
        <?php else: ?>
          <div class="d-flex flex-wrap gap-2">
            <?php foreach ($schoolYears as $sy): ?>
              <?php $syId = (int) $sy['school_year_id']; ?>
              <a href="<?= base_url('admin/academic-calendar?school_year_id=' . $syId) ?>" class="cal-sy-pill <?= $syId === $selectedId ? 'is-selected' : '' ?>">
                <?= esc((string) $sy['school_year']) ?>
                <?php if ($syId === $activeSchoolYearId): ?>
                  <span class="badge bg-success">Active</span>
                <?php endif; ?>
              </a>
            <?php endforeach; ?>
          </div>
        <?php endif; ?>
      </div>
    </div>

    <?php if ($selectedSchoolYear): ?>
      <div class="card cal-card">
        <div class="card-body">
          <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
            <h6 class="fw-bold mb-0">
              <?= esc((string) $selectedSchoolYear['school_year']) ?>
            </h6>
            <?php if ($selectedId !== $activeSchoolYearId): ?>
              <form method="post" action="<?= base_url('admin/academic-calendar/set-active/' . $selectedId) ?>">
                <button type="submit" class="btn btn-outline-primary btn-sm"><i class="fas fa-check-circle me-1"></i>Set as Active School Year</button>
              </form>
            <?php else: ?>
              <form method="post" action="<?= base_url('admin/academic-calendar/deactivate/' . $selectedId) ?>" onsubmit="return confirm('Deactivate this school year? Enrollment, Attendance, Grades, and other academic modules will lock immediately.');">
                <button type="submit" class="btn btn-outline-danger btn-sm"><i class="fas fa-lock me-1"></i>Deactivate School Year</button>
              </form>
            <?php endif; ?>
          </div>

          <form method="post" action="<?= base_url('admin/academic-calendar/save-blocks') ?>">
            <input type="hidden" name="school_year_id" value="<?= $selectedId ?>">

            <div class="row g-3">
              <?php foreach ($terms as $term): ?>
                <div class="col-12 col-lg-4">
                  <div class="cal-term-card">
                    <div class="cal-term-title"><?= esc((string) $term['term_name']) ?></div>
                    <?php foreach ($term['blocks'] as $block): ?>
                      <?php $blockId = (int) $block['block_id']; ?>
                      <div class="cal-block-row">
                        <div class="cal-block-label"><?= esc((string) $block['block_label']) ?></div>
                        <div class="cal-block-dates">
                          <input type="date" class="form-control form-control-sm" name="blocks[<?= $blockId ?>][start_date]" value="<?= esc((string) ($block['start_date'] ?? ''), 'attr') ?>">
                          <span>to</span>
                          <input type="date" class="form-control form-control-sm" name="blocks[<?= $blockId ?>][end_date]" value="<?= esc((string) ($block['end_date'] ?? ''), 'attr') ?>">
                        </div>
                        <div class="cal-block-flags">
                          <div class="form-check">
                            <input type="hidden" name="blocks[<?= $blockId ?>][attendance_enabled]" value="0">
                            <input type="checkbox" class="form-check-input" id="attn-<?= $blockId ?>" name="blocks[<?= $blockId ?>][attendance_enabled]" value="1" <?= (int) ($block['attendance_enabled'] ?? 0) === 1 ? 'checked' : '' ?>>
                            <label class="form-check-label" for="attn-<?= $blockId ?>">Attendance Enabled</label>
                          </div>
                          <div class="form-check">
                            <input type="hidden" name="blocks[<?= $blockId ?>][grading_enabled]" value="0">
                            <input type="checkbox" class="form-check-input" id="grade-<?= $blockId ?>" name="blocks[<?= $blockId ?>][grading_enabled]" value="1" <?= (int) ($block['grading_enabled'] ?? 0) === 1 ? 'checked' : '' ?>>
                            <label class="form-check-label" for="grade-<?= $blockId ?>">Grading Enabled</label>
                          </div>
                        </div>
                      </div>
                    <?php endforeach; ?>
                  </div>
                </div>
              <?php endforeach; ?>
            </div>

            <div class="mt-3">
              <button type="submit" class="btn btn-primary"><i class="fas fa-save me-1"></i>Save Calendar</button>
            </div>
          </form>
        </div>
      </div>

      <div class="card cal-card mt-3">
        <div class="card-body">
          <h6 class="fw-bold mb-3">Calendar Activities</h6>
          <p class="text-muted small mb-3">Add meetings, holidays, or events on a specific date for <?= esc((string) $selectedSchoolYear['school_year']) ?>. These show up alongside term/block milestones on the Dashboard.</p>

          <form method="post" action="<?= base_url('admin/academic-calendar/activities/store') ?>" class="row g-2 align-items-end mb-4">
            <input type="hidden" name="school_year_id" value="<?= $selectedId ?>">
            <div class="col-6 col-md-2">
              <label class="form-label small text-muted mb-1">Date</label>
              <input type="date" class="form-control form-control-sm" name="activity_date" required>
            </div>
            <div class="col-12 col-md-3">
              <label class="form-label small text-muted mb-1">Title</label>
              <input type="text" class="form-control form-control-sm" name="title" placeholder="e.g. Faculty Meeting" required>
            </div>
            <div class="col-12 col-md-4">
              <label class="form-label small text-muted mb-1">Notes (optional)</label>
              <input type="text" class="form-control form-control-sm" name="description" placeholder="e.g. 2:00 PM, Conference Room">
            </div>
            <div class="col-12 col-md-3">
              <button type="submit" class="btn btn-primary btn-sm w-100"><i class="fas fa-plus me-1"></i>Add Activity</button>
            </div>
          </form>

          <?php if (empty($activities)): ?>
            <div class="text-muted small">No calendar activities added yet.</div>
          <?php else: ?>
            <div class="table-responsive">
              <table class="table table-sm align-middle mb-0">
                <thead>
                  <tr class="text-muted small text-uppercase">
                    <th>Date</th>
                    <th>Title</th>
                    <th>Notes</th>
                    <th class="text-end">Action</th>
                  </tr>
                </thead>
                <tbody>
                  <?php foreach ($activities as $activity): ?>
                    <tr>
                      <td><?= esc(date('M j, Y', strtotime((string) $activity['activity_date']))) ?></td>
                      <td class="fw-semibold"><?= esc((string) $activity['title']) ?></td>
                      <td class="text-muted"><?= esc((string) ($activity['description'] ?? '')) ?></td>
                      <td class="text-end">
                        <form method="post" action="<?= base_url('admin/academic-calendar/activities/delete/' . (int) $activity['activity_id']) ?>" onsubmit="return confirm('Remove this activity?');">
                          <input type="hidden" name="school_year_id" value="<?= $selectedId ?>">
                          <button type="submit" class="btn btn-outline-danger btn-sm"><i class="fas fa-trash"></i></button>
                        </form>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          <?php endif; ?>
        </div>
      </div>
    <?php endif; ?>
  </div>
</div>
