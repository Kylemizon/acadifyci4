<?php
    $title = 'Enrollment History';
    $subtitle = 'All enrollment records across statuses.';
    $enrollments = $enrollments ?? [];
    $gradeLevels = $gradeLevels ?? [];
    $sections = $sections ?? [];
    $filters = $filters ?? ['search' => '', 'status' => '', 'grade' => 0, 'section' => 0];
?>

<div class="container">
    <div class="page-inner">
        <div class="page-header mb-3">
            <div>
                <h3 class="fw-bold mb-1"><?= esc($title) ?></h3>
                <p class="mb-0 text-muted"><?= esc($subtitle) ?></p>
            </div>
        </div>

        <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success"><?= esc(session()->getFlashdata('success')) ?></div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
            <div class="alert alert-danger"><?= esc(session()->getFlashdata('error')) ?></div>
        <?php endif; ?>

        <?= view('Admin/Enrollment/_enrollment_stats_enhanced', get_defined_vars()) ?>

        <?= view('Admin/Enrollment/_enrollment_table', get_defined_vars()) ?>
    </div>
</div>
