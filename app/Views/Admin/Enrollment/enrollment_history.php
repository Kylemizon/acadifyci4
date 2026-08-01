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
        <div class="enrollment-hero mb-4">
            <div>
                <div class="text-uppercase fw-semibold small text-white-50 mb-2">Admin Enrollment Console</div>
                <h3 class="fw-bold mb-2 text-white"><?= esc($title) ?></h3>
                <p class="mb-0 text-white-75"><?= esc($subtitle) ?></p>
            </div>
            <div class="enrollment-hero-chip">
                <i class="fas fa-history me-2"></i> Admin has full enrollment record access
            </div>
        </div>

        <style>
            .enrollment-hero {
                background: linear-gradient(135deg, #0f172a 0%, #334155 55%, #0891b2 100%);
                color: #fff;
                border-radius: 24px;
                padding: 28px;
                display: flex;
                align-items: center;
                justify-content: space-between;
                gap: 20px;
                box-shadow: 0 20px 48px rgba(15, 23, 42, 0.22);
            }

            .enrollment-hero-chip {
                background: rgba(255, 255, 255, 0.12);
                border: 1px solid rgba(255, 255, 255, 0.18);
                border-radius: 999px;
                padding: 0.8rem 1rem;
                font-weight: 600;
                white-space: nowrap;
            }
        </style>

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
