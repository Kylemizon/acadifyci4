<?php
$rooms = $rooms ?? [];
$filters = $filters ?? ['search' => '', 'min_capacity' => 0];
$totalCapacity = 0;
foreach ($rooms as $room) {
    $totalCapacity += (int) ($room['capacity'] ?? 0);
}
?>

<style>
  .rm-hero {
    background: linear-gradient(135deg, #0f172a 0%, #047857 55%, #0ea5e9 100%);
    color: #fff;
    border-radius: 20px;
    padding: 24px 28px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    flex-wrap: wrap;
    gap: 20px;
    box-shadow: 0 20px 48px rgba(15, 23, 42, 0.2);
  }

  .rm-hero-eyebrow {
    text-transform: uppercase;
    font-size: 0.72rem;
    font-weight: 700;
    letter-spacing: 0.08em;
    color: rgba(255, 255, 255, 0.7);
    margin-bottom: 4px;
  }

  .rm-hero-title { font-weight: 700; color: #fff; margin-bottom: 4px; }
  .rm-hero-sub { margin: 0; color: rgba(255, 255, 255, 0.82); }

  .rm-hero-stats { display: flex; gap: 10px; }

  .rm-stat {
    background: rgba(255, 255, 255, 0.1);
    border: 1px solid rgba(255, 255, 255, 0.16);
    border-radius: 14px;
    padding: 10px 16px;
    min-width: 78px;
    text-align: center;
  }

  .rm-stat-value { font-size: 1.3rem; font-weight: 700; color: #fff; display: block; font-variant-numeric: tabular-nums; }
  .rm-stat-label { text-transform: uppercase; font-size: 0.6rem; font-weight: 700; letter-spacing: 0.06em; color: rgba(255, 255, 255, 0.7); }

  .rm-chip {
    border-radius: 999px;
    font-size: 0.75rem;
    font-weight: 600;
    padding: 0.3rem 0.7rem;
    background: #e0f2fe;
    color: #0369a1;
    display: inline-flex;
    align-items: center;
    gap: 0.35rem;
  }

  .table thead th {
    background: #0f172a;
    color: #fff;
    border-bottom: 0;
  }
</style>

<div class="container">
  <div class="page-inner">
    <div class="rm-hero mb-4">
      <div>
        <div class="rm-hero-eyebrow">Academic Management &middot; Rooms</div>
        <h3 class="rm-hero-title">Room Management</h3>
        <p class="rm-hero-sub">Maintain room names and seating capacity for scheduling.</p>
      </div>
      <div class="d-flex align-items-center gap-3">
        <div class="rm-hero-stats">
          <div class="rm-stat">
            <span class="rm-stat-value"><?= esc((string) count($rooms)) ?></span>
            <span class="rm-stat-label">Rooms</span>
          </div>
          <div class="rm-stat">
            <span class="rm-stat-value"><?= esc((string) $totalCapacity) ?></span>
            <span class="rm-stat-label">Total Seats</span>
          </div>
        </div>
        <button class="btn btn-light fw-semibold" data-bs-toggle="modal" data-bs-target="#roomCreateModal">
          <i class="fas fa-plus me-1"></i>Add Room
        </button>
      </div>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert alert-success d-flex align-items-center gap-2"><i class="fas fa-check-circle"></i><?= esc((string) session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-danger d-flex align-items-center gap-2"><i class="fas fa-exclamation-triangle"></i><?= esc((string) session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <div class="card card-round mb-3">
      <div class="card-body">
        <form method="get" action="<?= base_url('admin/academic-management/rooms') ?>" class="row g-2 align-items-end">
          <div class="col-12 col-md-5">
            <label class="form-label small text-muted">Search room name</label>
            <input
              type="text"
              class="form-control"
              name="search"
              value="<?= esc((string) ($filters['search'] ?? '')) ?>"
              placeholder="e.g. Room 101"
            />
          </div>
          <div class="col-6 col-md-4">
            <label class="form-label small text-muted">Minimum capacity</label>
            <input
              type="number"
              class="form-control"
              name="min_capacity"
              min="1"
              value="<?= (int) ($filters['min_capacity'] ?? 0) ?>"
              placeholder="e.g. 30"
            />
          </div>
          <div class="col-6 col-md-3 d-grid d-md-flex gap-2">
            <button class="btn btn-primary flex-fill" type="submit">Apply</button>
            <a class="btn btn-light flex-fill" href="<?= base_url('admin/academic-management/rooms') ?>">Reset</a>
          </div>
        </form>
      </div>
    </div>

    <div class="card card-round">
      <div class="card-body">
        <div class="table-responsive">
          <table class="table table-hover align-middle mb-0" id="roomListTable">
            <thead>
              <tr>
                <th style="width:40px">#</th>
                <th>Room Name</th>
                <th>Capacity</th>
                <th class="text-end">Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($rooms as $roomIdx => $room): ?>
                <?php
                  $roomId = (int) ($room['room_id'] ?? 0);
                  $roomName = (string) ($room['room_name'] ?? '');
                  $capacity = (int) ($room['capacity'] ?? 0);
                ?>
                <tr>
                  <td><?= $roomIdx + 1 ?></td>
                  <td class="fw-semibold"><i class="fas fa-door-open me-2 text-muted"></i><?= esc($roomName) ?></td>
                  <td><?= $capacity > 0 ? '<span class="rm-chip"><i class="fas fa-users"></i> ' . esc((string) $capacity) . '</span>' : '<span class="text-muted">&mdash;</span>' ?></td>
                  <td class="text-end">
                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#roomEditModal<?= $roomId ?>" title="Edit room"><i class="fas fa-pen"></i></button>
                    <form action="<?= base_url('admin/academic-management/rooms/delete/' . $roomId) ?>" method="post" class="d-inline">
                      <?= csrf_field() ?>
                      <button class="btn btn-sm btn-outline-danger" type="submit" title="Delete room" onclick="return confirm('Delete this room?')"><i class="fas fa-trash"></i></button>
                    </form>
                  </td>
                </tr>
              <?php endforeach; ?>

            <script>
              document.addEventListener('DOMContentLoaded', function () {
                const table = document.getElementById('roomListTable');

                if (!table || typeof DataTable === 'undefined') {
                  return;
                }

                let roomTable = new DataTable('#roomListTable', {
                  pageLength: 10,
                  lengthMenu: [10, 25, 50, 100],
                  order: [[0, 'asc']],
                  language: {
                    search: 'Search:',
                    searchPlaceholder: 'Filter rooms...',
                    lengthMenu: 'Show _MENU_ entries',
                  },
                });

                void roomTable;
              });
            </script>
              <?php if (empty($rooms)): ?>
                <tr>
                  <td colspan="4" class="text-center text-muted py-4">No rooms found.</td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal fade" id="roomCreateModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Add Room</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <form action="<?= base_url('admin/academic-management/rooms/store') ?>" method="post">
        <?= csrf_field() ?>
        <div class="modal-body">
          <div class="mb-3">
            <label for="roomName" class="form-label">Room Name</label>
            <input type="text" class="form-control" id="roomName" name="room_name" placeholder="e.g., Room 101" required>
          </div>
          <div class="mb-3">
            <label for="roomCapacity" class="form-label">Capacity</label>
            <input type="number" class="form-control" id="roomCapacity" name="capacity" min="1" placeholder="e.g., 40">
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
          <button type="submit" class="btn btn-primary">Add Room</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?php foreach ($rooms as $room): ?>
  <?php
    $roomId = (int) ($room['room_id'] ?? 0);
    $roomName = (string) ($room['room_name'] ?? '');
    $capacity = (int) ($room['capacity'] ?? 0);
  ?>
  <div class="modal fade" id="roomEditModal<?= $roomId ?>" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Room</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <form action="<?= base_url('admin/academic-management/rooms/update/' . $roomId) ?>" method="post">
          <?= csrf_field() ?>
          <div class="modal-body">
            <div class="mb-3">
              <label for="roomName<?= $roomId ?>" class="form-label">Room Name</label>
              <input type="text" class="form-control" id="roomName<?= $roomId ?>" name="room_name" value="<?= esc($roomName) ?>" required>
            </div>
            <div class="mb-3">
              <label for="roomCapacity<?= $roomId ?>" class="form-label">Capacity</label>
              <input type="number" class="form-control" id="roomCapacity<?= $roomId ?>" name="capacity" value="<?= $capacity > 0 ? $capacity : '' ?>" min="1">
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
            <button type="submit" class="btn btn-primary">Update Room</button>
          </div>
        </form>
      </div>
    </div>
  </div>
<?php endforeach; ?>
