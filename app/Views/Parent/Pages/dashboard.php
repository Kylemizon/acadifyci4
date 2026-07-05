<?php
$parent          = $datasets['parent'] ?? null;
$linkedChildren  = $datasets['linkedChildren'] ?? [];
$child           = $datasets['child'] ?? null;
$profile         = $datasets['profile'] ?? null;
$enrollment      = $datasets['enrollment'] ?? null;
$attendanceRows  = $datasets['attendanceRows'] ?? [];
$grades          = $datasets['grades'] ?? [];
$announcements   = $datasets['announcements'] ?? [];
$bookReservations = $datasets['bookReservations'] ?? [];
?>

<div class="card card-soft mb-3">
  <div class="card-body">
    <h6 class="text-uppercase text-muted mb-2">Purpose</h6>
    <p class="mb-0"><?= esc((string) ($purpose ?? '')) ?></p>
  </div>
</div>

<div class="row g-3">
  <div class="col-lg-7">
    <div class="card card-soft h-100">
      <div class="card-body">
        <h6 class="text-uppercase text-muted mb-3">Features</h6>
        <ul class="mb-0">
          <?php foreach (($features ?? []) as $feature): ?>
            <li><?= esc((string) $feature) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    </div>
  </div>
  <div class="col-lg-5">
    <div class="card card-soft h-100">
      <div class="card-body">
        <h6 class="text-uppercase text-muted mb-3">Tables</h6>
        <?php foreach (($tables ?? []) as $table): ?>
          <span class="badge text-bg-light border me-1 mb-1"><?= esc((string) $table) ?></span>
        <?php endforeach; ?>
      </div>
    </div>
  </div>
</div>

<?php if ($parent): ?>
  <div class="card card-soft mt-3">
    <div class="card-body">
      <h6 class="text-uppercase text-muted mb-3">Parent Info</h6>
      <div class="row g-2">
        <div class="col-md-4"><strong>Name:</strong> <?= esc((string) ($parent['full_name'] ?? 'N/A')) ?></div>
        <div class="col-md-4"><strong>Contact:</strong> <?= esc((string) ($parent['contact_number'] ?? 'N/A')) ?></div>
        <div class="col-md-4"><strong>Address:</strong> <?= esc((string) ($parent['address'] ?? 'N/A')) ?></div>
      </div>
    </div>
  </div>
<?php endif; ?>

<?php if (! empty($linkedChildren)): ?>
  <div class="card card-soft mt-3">
    <div class="card-body">
      <h6 class="text-uppercase text-muted mb-3">Linked Children</h6>
      <?php foreach ($linkedChildren as $item): ?>
        <span class="badge text-bg-light border me-1 mb-1">
          <?= esc(trim((string) (($item['first_name'] ?? '') . ' ' . ($item['last_name'] ?? '')))) ?>
          <?php if ((int) ($item['is_primary'] ?? 0) === 1): ?>(Primary)<?php endif; ?>
        </span>
      <?php endforeach; ?>
    </div>
  </div>
<?php endif; ?>

<?php if ($child): ?>
  <div class="card card-soft mt-3">
    <div class="card-body">
      <h6 class="text-uppercase text-muted mb-3">Child Information</h6>
      <div class="row g-2">
        <div class="col-md-4"><strong>Name:</strong> <?= esc(trim(($child['first_name'] ?? '') . ' ' . ($child['last_name'] ?? ''))) ?></div>
        <div class="col-md-4"><strong>Grade:</strong> <?= esc((string) ($child['grade_name'] ?? 'N/A')) ?></div>
        <div class="col-md-4"><strong>Section:</strong> <?= esc((string) ($child['section_name'] ?? 'N/A')) ?></div>
      </div>
    </div>
  </div>
<?php endif; ?>

<?php if ($enrollment): ?>
  <div class="card card-soft mt-3">
    <div class="card-body">
      <h6 class="text-uppercase text-muted mb-3">Enrollment</h6>
      <div class="row g-2">
        <div class="col-md-4"><strong>School Year:</strong> <?= esc((string) ($enrollment['school_year'] ?? 'N/A')) ?></div>
        <div class="col-md-4"><strong>Status:</strong> <?= esc((string) ($enrollment['enrollment_status'] ?? 'N/A')) ?></div>
        <div class="col-md-4"><strong>Date:</strong> <?= esc((string) ($enrollment['enrollment_date'] ?? 'N/A')) ?></div>
      </div>
    </div>
  </div>
<?php endif; ?>
