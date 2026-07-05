<?php
$rooms = $rooms ?? [];
$filters = $filters ?? ['search' => '', 'min_capacity' => 0];
?>

<div class="container">
  <div class="page-inner">
    <div class="d-flex align-items-center justify-content-between flex-wrap gap-3 mb-4">
      <div>
        <h3 class="fw-bold mb-1">Room Management</h3>
        <p class="mb-0 text-muted">Maintain room name and capacity.</p>
      </div>
      <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#roomCreateModal">
        <i class="fas fa-plus me-1"></i>Add Room
      </button>
    </div>

    <?php if (session()->getFlashdata('success')): ?>
      <div class="alert alert-success"><?= esc((string) session()->getFlashdata('success')) ?></div>
    <?php endif; ?>
    <?php if (session()->getFlashdata('error')): ?>
      <div class="alert alert-danger"><?= esc((string) session()->getFlashdata('error')) ?></div>
    <?php endif; ?>

    <div class="card card-round mb-3">
      <div class="card-body">
        <div class="d-flex flex-wrap gap-2 justify-content-between align-items-start mb-3">
          <div>
            <p class="text-muted mb-0">Search by room name and filter by minimum capacity.</p>
          </div>
        </div>

        <form method="get" action="<?= base_url('admin/academic-management/rooms') ?>" class="row g-2">
          <div class="col-12 col-md-6">
            <input
              type="text"
              class="form-control"
              name="search"
              value="<?= esc((string) ($filters['search'] ?? '')) ?>"
              placeholder="Search room name"
            />
          </div>
          <div class="col-6 col-md-4">
            <input
              type="number"
              class="form-control"
              name="min_capacity"
              min="1"
              value="<?= (int) ($filters['min_capacity'] ?? 0) ?>"
              placeholder="Min capacity"
            />
          </div>
          <div class="col-6 col-md-2 d-grid d-md-flex gap-2">
            <button class="btn btn-primary w-100" type="submit">Apply</button>
            <a class="btn btn-light w-100" href="<?= base_url('admin/academic-management/rooms') ?>">Reset</a>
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
                  <td><?= esc($roomName) ?></td>
                  <td><?= $capacity > 0 ? $capacity : '-' ?></td>
                  <td class="text-end">
                    <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#roomEditModal<?= $roomId ?>">Edit</button>
                    <form action="<?= base_url('admin/academic-management/rooms/delete/' . $roomId) ?>" method="post" class="d-inline">
                      <?= csrf_field() ?>
                      <button class="btn btn-sm btn-outline-danger" type="submit" onclick="return confirm('Delete this room?')">Del</button>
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
