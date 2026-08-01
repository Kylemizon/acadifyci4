<?php
$gradeLevelsWithContent = $gradeLevelsWithContent ?? [];
$activeGradeTab = $activeGradeTab ?? 0;
$teachers = $teachers ?? [];

// Set first grade level as active if no active tab is set
if ($activeGradeTab === 0 && !empty($gradeLevelsWithContent)) {
    $activeGradeTab = (int) $gradeLevelsWithContent[0]['grade_level_id'];
}
?>

<!-- Grade Level Tabs -->
<div class="mb-4">
  <ul class="nav nav-pills grade-tabs" id="gradeLevelTabs" role="tablist">
    <?php foreach ($gradeLevelsWithContent as $gradeLevel): ?>
      <?php
        $gradeLevelId = (int) ($gradeLevel['grade_level_id'] ?? 0);
        $gradeName = (string) ($gradeLevel['grade_name'] ?? '');
      ?>
      <li class="nav-item" role="presentation">
        <button 
          class="nav-link <?= $activeGradeTab === $gradeLevelId ? 'active' : '' ?>" 
          id="grade-tab-<?= $gradeLevelId ?>" 
          data-bs-toggle="pill" 
          data-bs-target="#grade-panel-<?= $gradeLevelId ?>" 
          type="button" 
          role="tab" 
          aria-controls="grade-panel-<?= $gradeLevelId ?>" 
          aria-selected="<?= $activeGradeTab === $gradeLevelId ? 'true' : 'false' ?>"
          data-grade-tab-btn="<?= $gradeLevelId ?>"
          data-grade-name="<?= esc($gradeName) ?>">
          <?= esc($gradeName) ?>
        </button>
      </li>
    <?php endforeach; ?>
  </ul>
</div>

<!-- Grade Level Content Panels -->
<div class="tab-content" id="gradeLevelTabContent">
  <?php foreach ($gradeLevelsWithContent as $gradeLevel): ?>
    <?php
      $gradeLevelId = (int) ($gradeLevel['grade_level_id'] ?? 0);
      $gradeName = (string) ($gradeLevel['grade_name'] ?? '');
      $subjects = $gradeLevel['subjects'] ?? [];
      $sections = $gradeLevel['sections'] ?? [];
    ?>
    <div class="tab-pane fade <?= $activeGradeTab === $gradeLevelId ? 'show active' : '' ?>" id="grade-panel-<?= $gradeLevelId ?>" role="tabpanel" aria-labelledby="grade-tab-<?= $gradeLevelId ?>" tabindex="0">
      <div class="row g-4">
        <!-- Subjects Section -->
        <div class="col-lg-6">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
              <h5 class="mb-1">Subjects</h5>
              <p class="text-muted mb-0" style="font-size: 0.9rem;">Subjects for <?= esc($gradeName) ?></p>
            </div>
            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#subjectCreateModal" data-grade-id="<?= $gradeLevelId ?>" data-grade-name="<?= esc($gradeName) ?>">
              <i class="fas fa-plus me-1"></i>Add Subject
            </button>
          </div>
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 table-sm">
              <thead>
                <tr>
                  <th style="width:40px">#</th>
                  <th>Code</th>
                  <th>Subject Name</th>
                  <th>Type</th>
                  <th class="text-end">Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($subjects as $subIdx => $subject): ?>
                  <?php
                    $subjectId = (int) ($subject['subject_id'] ?? 0);
                    $subjectName = (string) ($subject['subject_name'] ?? '');
                    $subjectCode = (string) ($subject['subject_code'] ?? '');
                    $type = (string) ($subject['subject_type'] ?? 'Core');
                  ?>
                  <tr>
                    <td><?= $subIdx + 1 ?></td>
                    <td><span class="am-chip am-chip-code"><?= esc($subjectCode !== '' ? $subjectCode : ('SUBJ' . str_pad((string) $subjectId, 3, '0', STR_PAD_LEFT))) ?></span></td>
                    <td class="fw-semibold"><?= esc($subjectName) ?></td>
                    <td>
                      <span class="am-chip <?= $type === 'Core' ? 'am-chip-core' : 'am-chip-elective' ?>">
                        <?= esc($type) ?>
                      </span>
                    </td>
                    <td class="text-end am-row-actions">
                      <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#subjectEditModal<?= $subjectId ?>" title="Edit subject"><i class="fas fa-pen"></i></button>
                      <form action="<?= base_url('admin/academic-management/subjects/delete/' . $subjectId) ?>" method="post" class="d-inline">
                        <?= csrf_field() ?>
                        <button class="btn btn-sm btn-outline-danger" type="submit" title="Delete subject" onclick="return confirm('Delete this subject?')"><i class="fas fa-trash"></i></button>
                      </form>
                    </td>
                  </tr>
                <?php endforeach; ?>
                <?php if (empty($subjects)): ?>
                  <tr>
                    <td colspan="5" class="text-center text-muted py-3" style="font-size: 0.9rem;">No subjects found for this grade level.</td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>

        <!-- Sections Section -->
        <div class="col-lg-6">
          <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
              <h5 class="mb-1">Sections</h5>
              <p class="text-muted mb-0" style="font-size: 0.9rem;">Sections for <?= esc($gradeName) ?></p>
            </div>
            <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#sectionCreateModal" data-grade-id="<?= $gradeLevelId ?>" data-grade-name="<?= esc($gradeName) ?>">
              <i class="fas fa-plus me-1"></i>Add Section
            </button>
          </div>
          <div class="table-responsive">
            <table class="table table-hover align-middle mb-0 table-sm">
              <thead>
                <tr>
                  <th style="width: 40px;">#</th>
                  <th>Section Name</th>
                  <th>Room</th>
                  <th class="text-end">Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($sections as $index => $section): ?>
                  <?php
                    $sectionId = (int) ($section['section_id'] ?? 0);
                    $sectionName = (string) ($section['section_name'] ?? '');
                    $roomName = (string) ($section['room_name'] ?? '');
                  ?>
                  <tr>
                    <td><?= $index + 1 ?></td>
                    <td class="fw-semibold"><?= esc($sectionName) ?></td>
                    <td>
                      <?php if ($roomName !== ''): ?>
                        <span class="am-chip am-chip-room"><i class="fas fa-door-open"></i> <?= esc($roomName) ?></span>
                      <?php else: ?>
                        <span class="am-chip am-chip-noroom"><i class="fas fa-exclamation-triangle"></i> No room</span>
                      <?php endif; ?>
                    </td>
                    <td class="text-end am-row-actions">
                      <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#sectionEditModal<?= $sectionId ?>" title="Edit section"><i class="fas fa-pen"></i></button>
                      <form action="<?= base_url('admin/academic-management/sections/delete/' . $sectionId) ?>" method="post" class="d-inline">
                        <?= csrf_field() ?>
                        <button class="btn btn-sm btn-outline-danger" type="submit" title="Delete section" onclick="return confirm('Delete this section?')"><i class="fas fa-trash"></i></button>
                      </form>
                    </td>
                  </tr>
                <?php endforeach; ?>
                <?php if (empty($sections)): ?>
                  <tr>
                    <td colspan="4" class="text-center text-muted py-3" style="font-size: 0.9rem;">No sections found for this grade level.</td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>
  <?php endforeach; ?>
</div>

<!-- Include modals for subjects and sections -->
<?= view('Admin/Academic Management/tabs/_subject_modals', ['gradeLevels' => $gradeLevelsWithContent]) ?>
<?= view('Admin/Academic Management/tabs/_section_modals', ['gradeLevels' => $gradeLevelsWithContent, 'teachers' => $teachers, 'rooms' => $rooms ?? []]) ?>
