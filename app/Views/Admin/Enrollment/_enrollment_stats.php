<?php
  $counts = $counts ?? [
    'total' => 0,
    'pending' => 0,
    'approved' => 0,
    'rejected' => 0,
  ];
?>

<style>
  .enrollment-stat-card {
    border: 0;
    border-radius: 14px;
    box-shadow: 0 10px 24px rgba(2, 48, 71, 0.12);
  }

  .stat-total {
    background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
    color: #ffffff;
  }

  .stat-pending {
    background: linear-gradient(135deg, #ffc107 0%, #e0a800 100%);
    color: #212529;
  }

  .stat-approved {
    background: linear-gradient(135deg, #198754 0%, #157347 100%);
    color: #ffffff;
  }

  .stat-rejected {
    background: linear-gradient(135deg, #dc3545 0%, #b02a37 100%);
    color: #ffffff;
  }

  .enrollment-stat-value {
    font-size: 1.8rem;
    font-weight: 700;
    line-height: 1;
  }

  .enrollment-stat-head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 0.75rem;
  }

  .enrollment-stat-icon {
    width: 38px;
    height: 38px;
    border-radius: 50%;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: rgba(255, 255, 255, 0.22);
  }
</style>

<div class="row g-3 mb-3">
  <div class="col-sm-6 col-lg-3">
    <div class="card enrollment-stat-card stat-total">
      <div class="card-body">
        <div class="enrollment-stat-head">
          <small>Total Enrollments</small>
          <span class="enrollment-stat-icon"><i class="fas fa-layer-group"></i></span>
        </div>
        <div class="enrollment-stat-value mt-2"><?= esc((string) $counts['total']) ?></div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-lg-3">
    <div class="card enrollment-stat-card stat-pending">
      <div class="card-body">
        <div class="enrollment-stat-head">
          <small>Pending</small>
          <span class="enrollment-stat-icon"><i class="fas fa-hourglass-half"></i></span>
        </div>
        <div class="enrollment-stat-value mt-2"><?= esc((string) $counts['pending']) ?></div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-lg-3">
    <div class="card enrollment-stat-card stat-approved">
      <div class="card-body">
        <div class="enrollment-stat-head">
          <small>Approved</small>
          <span class="enrollment-stat-icon"><i class="fas fa-check-circle"></i></span>
        </div>
        <div class="enrollment-stat-value mt-2"><?= esc((string) $counts['approved']) ?></div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-lg-3">
    <div class="card enrollment-stat-card stat-rejected">
      <div class="card-body">
        <div class="enrollment-stat-head">
          <small>Rejected</small>
          <span class="enrollment-stat-icon"><i class="fas fa-times-circle"></i></span>
        </div>
        <div class="enrollment-stat-value mt-2"><?= esc((string) $counts['rejected']) ?></div>
      </div>
    </div>
  </div>
</div>
