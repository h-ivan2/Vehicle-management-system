<?php
require_once '../includes/auth.php';
require_once '../config/db.php';
include_once '../includes/header.php';

$records_per_page = 8;
$current_page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($current_page - 1) * $records_per_page;

try {
    $total_records = $pdo->query("SELECT COUNT(*) FROM client_vehicles")->fetchColumn();
    $total_pages   = ceil($total_records / $records_per_page);

    $stmt = $pdo->prepare("
        SELECT cv.tracking_number, cv.linked_at,
               c.client_name, c.national_id AS client_nid, c.phone AS client_phone,
               v.chassis_number, v.manufacturer, v.model_name, v.price
        FROM client_vehicles cv
        JOIN clients c  ON cv.client_id  = c.id
        JOIN vehicles v ON cv.vehicle_id = v.id
        ORDER BY cv.id DESC
        LIMIT :limit OFFSET :offset
    ");
    $stmt->bindValue(':limit',  $records_per_page, PDO::PARAM_INT);
    $stmt->bindValue(':offset', $offset,           PDO::PARAM_INT);
    $stmt->execute();
    $records = $stmt->fetchAll();
} catch (PDOException $e) {
    die("Database error.");
}
?>

<div class="d-flex align-items-center justify-content-between mb-4">
  <div>
    <p class="mb-1" style="font-size:.72rem;font-weight:700;text-transform:uppercase;letter-spacing:.08em;color:var(--green-500)">Tracking</p>
    <h1 style="font-size:1.5rem;margin:0;">Audit Records</h1>
  </div>
  <a href="link_vehicle.php" class="btn-mg-primary" style="border-radius:var(--radius-sm);padding:.5rem 1rem;font-size:.875rem;">
    <i class="fa-solid fa-plus"></i>New linkage
  </a>
</div>

<div class="mg-table-wrap">
  <div class="table-header">
    <h6><i class="fa-solid fa-file-lines"></i>All Linkage Records
      <span style="color:var(--slate-400);font-weight:400;font-size:.8rem">(<?= $total_records ?> total)</span>
    </h6>
    <?php if ($total_pages > 1): ?>
      <span style="font-size:.8rem;color:var(--slate-400)">Page <?= $current_page ?> of <?= $total_pages ?></span>
    <?php endif; ?>
  </div>

  <div class="table-responsive">
    <table class="mg-table">
      <thead>
        <tr>
          <th>Tracking Code</th>
          <th>Client</th>
          <th>Vehicle</th>
          <th>Value</th>
          <th>Linked</th>
        </tr>
      </thead>
      <tbody>
        <?php if (empty($records)): ?>
          <tr><td colspan="5">
            <div class="mg-empty">
              <i class="fa-solid fa-folder-open"></i>
              <p>No linkages yet. <a href="link_vehicle.php" style="color:var(--green-700);font-weight:600;">Create one</a></p>
            </div>
          </td></tr>
        <?php else: foreach ($records as $r): ?>
          <tr>
            <td>
              <span class="mg-track-badge">
                <i class="fa-solid fa-hashtag" style="font-size:.65rem"></i>
                <?= htmlspecialchars($r['tracking_number']) ?>
              </span>
            </td>
            <td>
              <div class="td-name"><?= htmlspecialchars($r['client_name']) ?></div>
              <div class="td-muted">NID: <?= htmlspecialchars($r['client_nid']) ?></div>
            </td>
            <td>
              <div class="td-name"><?= htmlspecialchars($r['manufacturer'] . ' ' . $r['model_name']) ?></div>
              <div class="td-muted">Chassis: <code><?= htmlspecialchars($r['chassis_number']) ?></code></div>
            </td>
            <td style="font-weight:600;color:var(--green-700)">$<?= number_format($r['price'], 2) ?></td>
            <td class="td-muted"><?= date('d M Y', strtotime($r['linked_at'])) ?></td>
          </tr>
        <?php endforeach; endif; ?>
      </tbody>
    </table>
  </div>

  <?php if ($total_pages > 1): ?>
    <div class="d-flex justify-content-center py-3" style="border-top:1px solid var(--slate-100)">
      <div class="mg-pagination">
        <?php if ($current_page > 1): ?>
          <a href="?page=<?= $current_page - 1 ?>"><i class="fa-solid fa-chevron-left" style="font-size:.7rem"></i></a>
        <?php else: ?>
          <span class="disabled"><i class="fa-solid fa-chevron-left" style="font-size:.7rem"></i></span>
        <?php endif; ?>

        <?php for ($i = 1; $i <= $total_pages; $i++): ?>
          <?php if ($i === $current_page): ?>
            <span class="active"><?= $i ?></span>
          <?php else: ?>
            <a href="?page=<?= $i ?>"><?= $i ?></a>
          <?php endif; ?>
        <?php endfor; ?>

        <?php if ($current_page < $total_pages): ?>
          <a href="?page=<?= $current_page + 1 ?>"><i class="fa-solid fa-chevron-right" style="font-size:.7rem"></i></a>
        <?php else: ?>
          <span class="disabled"><i class="fa-solid fa-chevron-right" style="font-size:.7rem"></i></span>
        <?php endif; ?>
      </div>
    </div>
  <?php endif; ?>
</div>

<?php include_once '../includes/footer.php'; ?>
