<?php
  $studentId = (int) ($studentId ?? 0);
  $documents = $documents ?? [];
  $enrollmentForm = is_array($enrollmentForm ?? null) ? $enrollmentForm : [];
  $requirementUploads = is_array($requirementUploads ?? null) ? $requirementUploads : [];
  $studentUploadedFiles = is_array($studentUploadedFiles ?? null) ? $studentUploadedFiles : [];
  $enrollPhotoUrl = $enrollPhotoUrl ?? '';

  $groups = [
    [
      'key' => 'credentials',
      'title' => 'Credentials Presented',
      'icon' => 'fa-file-alt',
      'items' => [
        ['code' => 'birth_certificate', 'label' => 'Birth Certificate', 'present' => ! empty($enrollmentForm['birth_certificate'])],
        ['code' => 'municipal_birth_certificate', 'label' => 'Municipal Birth Certificate', 'present' => ! empty($enrollmentForm['municipal_birth_certificate'])],
        ['code' => 'sf10', 'label' => 'SF10', 'present' => ! empty($enrollmentForm['sf10'])],
        ['code' => 'sf9', 'label' => 'SF9', 'present' => ! empty($enrollmentForm['sf9'])],
        ['code' => 'diploma', 'label' => 'Diploma', 'present' => ! empty($enrollmentForm['diploma'])],
        ['code' => 'id_picture', 'label' => 'ID Picture', 'present' => ! empty($documents['id_picture'])],
      ],
    ],
    [
      'key' => 'transfer',
      'title' => 'Transfer Credentials',
      'icon' => 'fa-exchange-alt',
      'items' => [
        ['code' => 'good_moral', 'label' => 'Good Moral Certificate', 'present' => ! empty($enrollmentForm['good_moral'])],
        ['code' => 'form_138', 'label' => 'Form 138', 'present' => ! empty($enrollmentForm['form_138'])],
      ],
    ],
    [
      'key' => 'grade1',
      'title' => 'For Incoming Grade 1',
      'icon' => 'fa-child',
      'items' => [
        ['code' => 'for_grade1_ecd', 'label' => 'ECD', 'present' => ! empty($enrollmentForm['for_grade1_ecd'])],
        ['code' => 'for_grade1_sf9', 'label' => 'SF9', 'present' => ! empty($enrollmentForm['for_grade1_sf9'])],
        ['code' => 'for_grade1_sf10', 'label' => 'SF10', 'present' => ! empty($enrollmentForm['for_grade1_sf10'])],
        ['code' => 'for_grade1_diploma', 'label' => 'Diploma', 'present' => ! empty($enrollmentForm['for_grade1_diploma'])],
        ['code' => 'for_grade1_birth_certificate', 'label' => 'Birth Certificate', 'present' => ! empty($enrollmentForm['for_grade1_birth_certificate'])],
      ],
    ],
  ];

  $totalCount = 0;
  $presentCount = 0;

  foreach ($groups as $group) {
    foreach ($group['items'] as $item) {
      $totalCount++;

      if ($item['present']) {
        $presentCount++;
      }
    }
  }

  $missingCount = $totalCount - $presentCount;
  $completionPct = $totalCount > 0 ? (int) round(($presentCount / $totalCount) * 100) : 0;

  $fileForItem = static function (array $item) use ($requirementUploads, $studentUploadedFiles, $enrollPhotoUrl, $studentId): ?array {
    if ($item['code'] === 'id_picture') {
      if ($enrollPhotoUrl === '') {
        return null;
      }

      return ['url' => $enrollPhotoUrl, 'download' => 'ID-Picture', 'source' => 'admin'];
    }

    $upload = $requirementUploads[$item['code']] ?? null;
    $storedFileName = trim((string) ($upload['stored_file_name'] ?? ''));

    if ($storedFileName !== '') {
      $extension = pathinfo($storedFileName, PATHINFO_EXTENSION);
      $downloadName = preg_replace('/[^A-Za-z0-9]+/', '-', $item['label']) . ($extension !== '' ? '.' . $extension : '');

      return [
        'url' => base_url('admin/enrollment/requirement-file/' . rawurlencode($storedFileName)),
        'download' => $downloadName,
        'source' => 'admin',
      ];
    }

    $studentFileName = trim((string) ($studentUploadedFiles[$item['code']] ?? ''));

    if ($studentFileName === '') {
      return null;
    }

    $extension = pathinfo($studentFileName, PATHINFO_EXTENSION);
    $downloadName = preg_replace('/[^A-Za-z0-9]+/', '-', $item['label']) . ($extension !== '' ? '.' . $extension : '');

    return [
      'url' => base_url('admin/student-management/credential-file/' . $studentId . '/' . rawurlencode($item['code'])),
      'download' => $downloadName,
      'source' => 'student',
    ];
  };
?>
<div class="tab-pane fade" id="studentTabDocuments" role="tabpanel">
  <div class="doc-requirements">
    <div class="doc-summary">
      <div class="doc-summary-count">
        <?= (int) $presentCount ?><small>/ <?= (int) $totalCount ?> submitted</small>
      </div>
      <div class="doc-summary-bar-track">
        <div class="doc-summary-bar-fill" style="width: <?= $completionPct ?>%;"></div>
      </div>
      <?php if ($missingCount > 0): ?>
        <span class="doc-summary-missing-tag"><?= (int) $missingCount ?> missing</span>
      <?php else: ?>
        <span class="doc-summary-complete-tag">All submitted</span>
      <?php endif; ?>
    </div>

    <div class="row g-3">
      <?php foreach ($groups as $group): ?>
        <?php
          $groupTotal = count($group['items']);
          $groupPresent = count(array_filter($group['items'], static fn (array $item): bool => $item['present']));
        ?>
        <div class="col-lg-4">
          <div class="doc-group" data-cat="<?= esc($group['key']) ?>">
            <div class="doc-group-accent"></div>
            <div class="doc-group-head">
              <span class="doc-group-icon"><i class="fas <?= esc($group['icon']) ?>"></i></span>
              <span class="doc-group-title"><?= esc($group['title']) ?></span>
              <span class="doc-group-frac"><?= $groupPresent ?>/<?= $groupTotal ?></span>
            </div>
            <ul class="doc-rows">
              <?php foreach ($group['items'] as $item): ?>
                <?php $file = $fileForItem($item); ?>
                <li class="doc-row<?= $item['present'] ? '' : ' is-missing' ?>">
                  <span class="doc-label"><?= esc($item['label']) ?></span>
                  <div class="doc-row-actions">
                    <?php if ($file): ?>
                      <a href="<?= esc($file['url']) ?>" target="_blank" rel="noopener" class="doc-action-btn" title="Preview <?= esc($item['label']) ?>">
                        <i class="fas fa-eye"></i>
                      </a>
                      <a href="<?= esc($file['url']) ?>" download="<?= esc($file['download']) ?>" class="doc-action-btn" title="Download <?= esc($item['label']) ?>">
                        <i class="fas fa-download"></i>
                      </a>
                    <?php endif; ?>
                    <button
                      type="button"
                      class="doc-action-btn"
                      title="Upload <?= esc($item['label']) ?>"
                      data-bs-toggle="modal"
                      data-bs-target="#uploadRequirementModal"
                      data-requirement-code="<?= esc($item['code']) ?>"
                      data-requirement-label="<?= esc($item['label']) ?>"
                    >
                      <i class="fas fa-upload"></i>
                    </button>
                    <?php if ($item['present']): ?>
                      <span class="doc-chip ok" title="<?= esc($item['label']) ?> is on file"><i class="fas fa-check"></i>On file</span>
                      <?php if ($file && ($file['source'] ?? '') === 'student'): ?>
                        <span class="doc-chip student" title="Uploaded by the student through the student portal"><i class="fas fa-user-graduate"></i>From student</span>
                      <?php elseif (! $file): ?>
                        <span class="doc-chip nofile" title="Marked as presented, but no digital copy has been uploaded yet"><i class="fas fa-exclamation-circle"></i>No copy uploaded</span>
                      <?php endif; ?>
                    <?php elseif ($item['code'] === 'id_picture'): ?>
                      <span class="doc-chip missing" title="No photo has been uploaded for this student"><i class="fas fa-times"></i>No photo uploaded</span>
                    <?php else: ?>
                      <span class="doc-chip missing" title="<?= esc($item['label']) ?> has not been uploaded"><i class="fas fa-times"></i>Not uploaded</span>
                    <?php endif; ?>
                  </div>
                </li>
              <?php endforeach; ?>
            </ul>
          </div>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</div>

<style>
  .doc-requirements {
    --doc-ok: #157347;
    --doc-ok-soft: #e6f4ec;
    --doc-ok-border: #bfe3cd;
    --doc-missing: #b42318;
    --doc-missing-soft: #fdeceb;
    --doc-missing-border: #f3c8c3;
    --doc-accent: #2f6fed;
    --doc-cat-credentials: #2f6fed;
    --doc-cat-transfer: #b8860b;
    --doc-cat-grade1: #7c3aed;
  }

  .doc-summary {
    display: flex;
    align-items: center;
    gap: 1rem;
    background: #ffffff;
    border: 1px solid #e5e9f0;
    border-radius: 12px;
    padding: 0.9rem 1.1rem;
    box-shadow: 0 1px 2px rgba(24,34,51,0.04), 0 8px 24px rgba(24,34,51,0.06);
    margin-bottom: 1rem;
    flex-wrap: wrap;
  }

  .doc-summary-count {
    font-size: 1.3rem;
    font-weight: 800;
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
  }

  .doc-summary-count small {
    font-size: 0.78rem;
    font-weight: 600;
    color: #6c757d;
    margin-left: 0.3rem;
  }

  .doc-summary-bar-track {
    flex: 1;
    min-width: 140px;
    height: 8px;
    border-radius: 999px;
    background: var(--doc-missing-soft);
    overflow: hidden;
  }

  .doc-summary-bar-fill {
    height: 100%;
    border-radius: 999px;
    background: linear-gradient(90deg, var(--doc-ok), #2fae6f);
  }

  .doc-summary-missing-tag,
  .doc-summary-complete-tag {
    font-size: 0.76rem;
    font-weight: 700;
    border-radius: 999px;
    padding: 0.25rem 0.65rem;
    white-space: nowrap;
    border: 1px solid transparent;
  }

  .doc-summary-missing-tag {
    color: var(--doc-missing);
    background: var(--doc-missing-soft);
    border-color: var(--doc-missing-border);
  }

  .doc-summary-complete-tag {
    color: var(--doc-ok);
    background: var(--doc-ok-soft);
    border-color: var(--doc-ok-border);
  }

  .doc-group {
    background: #ffffff;
    border: 1px solid #e5e9f0;
    border-radius: 14px;
    box-shadow: 0 1px 2px rgba(24,34,51,0.04), 0 8px 24px rgba(24,34,51,0.06);
    overflow: hidden;
    height: 100%;
    display: flex;
    flex-direction: column;
  }

  .doc-group-accent { height: 3px; background: var(--cat); }
  .doc-group[data-cat="credentials"] { --cat: var(--doc-cat-credentials); }
  .doc-group[data-cat="transfer"] { --cat: var(--doc-cat-transfer); }
  .doc-group[data-cat="grade1"] { --cat: var(--doc-cat-grade1); }

  .doc-group-head {
    display: flex;
    align-items: center;
    gap: 0.6rem;
    padding: 0.85rem 1rem 0.7rem;
  }

  .doc-group-icon {
    width: 28px;
    height: 28px;
    border-radius: 8px;
    display: flex;
    align-items: center;
    justify-content: center;
    background: color-mix(in srgb, var(--cat) 16%, transparent);
    color: var(--cat);
    flex-shrink: 0;
    font-size: 0.8rem;
  }

  .doc-group-title {
    font-size: 0.86rem;
    font-weight: 700;
    line-height: 1.2;
    flex: 1;
  }

  .doc-group-frac {
    font-size: 0.7rem;
    font-weight: 700;
    color: #6c757d;
    background: #f8fafc;
    border: 1px solid #e5e9f0;
    border-radius: 999px;
    padding: 0.15rem 0.5rem;
    font-variant-numeric: tabular-nums;
    white-space: nowrap;
  }

  .doc-rows {
    list-style: none;
    margin: 0;
    padding: 0 0.35rem 0.5rem;
  }

  .doc-row {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.5rem;
    padding: 0.45rem 0.65rem;
    border-radius: 8px;
  }

  .doc-row.is-missing {
    background: rgba(180,35,24,0.06);
  }

  .doc-label {
    font-size: 0.82rem;
    font-weight: 500;
    flex: 1;
    min-width: 0;
  }

  .doc-row-actions {
    display: flex;
    align-items: center;
    justify-content: flex-end;
    flex-wrap: wrap;
    gap: 0.35rem;
    flex-shrink: 0;
  }

  .doc-action-btn {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    width: 22px;
    height: 22px;
    border-radius: 6px;
    border: none;
    padding: 0;
    color: #5b6779;
    background: #f1f3f6;
    font-size: 0.68rem;
    text-decoration: none;
    cursor: pointer;
    transition: background 0.15s ease, color 0.15s ease;
  }

  .doc-action-btn:hover,
  .doc-action-btn:focus-visible {
    background: var(--doc-accent);
    color: #ffffff;
    outline: none;
  }

  .doc-chip {
    display: inline-flex;
    align-items: center;
    gap: 0.3rem;
    font-size: 0.7rem;
    font-weight: 700;
    padding: 0.2rem 0.55rem;
    border-radius: 999px;
    white-space: nowrap;
    border: 1px solid transparent;
  }

  .doc-chip.ok {
    color: var(--doc-ok);
    background: var(--doc-ok-soft);
    border-color: var(--doc-ok-border);
  }

  .doc-chip.missing {
    color: var(--doc-missing);
    background: var(--doc-missing-soft);
    border-color: var(--doc-missing-border);
  }

  .doc-chip.nofile {
    color: #92650c;
    background: #fdf3e0;
    border-color: #f2dba8;
  }

  .doc-chip.student {
    color: #1d4ed8;
    background: #eff6ff;
    border-color: #bfdbfe;
  }
</style>

<div class="modal fade" id="uploadRequirementModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <form action="<?= base_url('admin/student-management/upload-requirement/' . $studentId) ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <input type="hidden" name="requirement_code" id="uploadRequirementCode" value="">
        <div class="modal-header">
          <h5 class="modal-title">Upload <span id="uploadRequirementLabel">Requirement</span></h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <label class="form-label">Choose file</label>
          <input type="file" name="requirement_file" class="form-control" accept=".jpg,.jpeg,.png,.webp,.pdf,image/*,application/pdf" required>
          <div class="form-text">Accepted: JPG, JPEG, PNG, WEBP, PDF</div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary"><i class="fas fa-upload me-1"></i>Upload</button>
        </div>
      </form>
    </div>
  </div>
</div>

<script>
  (function () {
    const uploadModal = document.getElementById('uploadRequirementModal');

    if (uploadModal) {
      uploadModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        if (!button) {
          return;
        }

        const code = button.getAttribute('data-requirement-code') || '';
        const label = button.getAttribute('data-requirement-label') || 'Requirement';

        document.getElementById('uploadRequirementCode').value = code;
        document.getElementById('uploadRequirementLabel').textContent = label;
      });
    }

    // Bootstrap loads after this script (footer.php), so defer the tab activation.
    window.addEventListener('load', function () {
      if (window.location.hash === '#studentTabDocuments') {
        const tabTrigger = document.querySelector('[data-bs-target="#studentTabDocuments"]');

        if (tabTrigger && typeof bootstrap !== 'undefined') {
          new bootstrap.Tab(tabTrigger).show();
        }
      }
    });
  })();
</script>
