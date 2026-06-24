<?php
  $timeBased = $timeBased ?? [];
?>

<style>
  .enrollment-stat-card {
    border: 0;
    border-radius: 14px;
    box-shadow: 0 10px 24px rgba(2, 48, 71, 0.12);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
  }

  .enrollment-stat-card:hover {
    transform: translateY(-4px);
    box-shadow: 0 15px 35px rgba(2, 48, 71, 0.18);
  }

  .stat-all-time {
    background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);
    color: #ffffff;
  }

  .stat-school-year {
    background: linear-gradient(135deg, #6f42c1 0%, #5a32a3 100%);
    color: #ffffff;
  }

  .stat-this-month {
    background: linear-gradient(135deg, #198754 0%, #157347 100%);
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
  <div class="col-sm-6 col-lg-4">
    <div class="card enrollment-stat-card stat-all-time">
      <div class="card-body">
        <div class="enrollment-stat-head">
          <small>Total Enrollments (All-Time)</small>
          <span class="enrollment-stat-icon"><i class="fas fa-layer-group"></i></span>
        </div>
        <div class="enrollment-stat-value mt-2"><?= esc((string) ($timeBased['total_all_time'] ?? 0)) ?></div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-lg-4">
    <div class="card enrollment-stat-card stat-school-year">
      <div class="card-body">
        <div class="enrollment-stat-head">
          <small>This School Year</small>
          <span class="enrollment-stat-icon"><i class="fas fa-graduation-cap"></i></span>
        </div>
        <div class="enrollment-stat-value mt-2"><?= esc((string) ($timeBased['this_school_year'] ?? 0)) ?></div>
      </div>
    </div>
  </div>
  <div class="col-sm-6 col-lg-4">
    <div class="card enrollment-stat-card stat-this-month">
      <div class="card-body">
        <div class="enrollment-stat-head">
          <small>New Enrollments (This Month)</small>
          <span class="enrollment-stat-icon"><i class="fas fa-calendar-check"></i></span>
        </div>
        <div class="enrollment-stat-value mt-2"><?= esc((string) ($timeBased['this_month'] ?? 0)) ?></div>
      </div>
    </div>
  </div>
</div>
