<?php
// accreditation_system/dashboard/dashboard.php
// Provide quick counts for each new module (tables should already exist)
echo "<h2>Dashboard</h2>";

// helper to safely count table if exists
function safe_count($pdo, $table) {
    try {
        $stmt = $pdo->query("SELECT COUNT(*) AS c FROM `$table`");
        $row = $stmt->fetch();
        return $row ? (int)$row['c'] : 0;
    } catch (Exception $e) {
        return 0;
    }
}

$counts = [
    'repository'     => safe_count($pdo, 'repository'),
    'sar_reports'    => safe_count($pdo, 'sar_reports'),
    'compliance'     => safe_count($pdo, 'compliance_matrix'),
    'audits'         => safe_count($pdo, 'audits'),
    'visits'         => safe_count($pdo, 'visits'),
    'programs'       => safe_count($pdo, 'programs'),
    'qualifications' => safe_count($pdo, 'qualifications'),
    'facilities'     => safe_count($pdo, 'facilities'),
    'actions'        => safe_count($pdo, 'actions'),
    'reports'        => safe_count($pdo, 'reports'),
    'users'          => safe_count($pdo, 'users'),
];
?>

<div class="dashboard-cards">
  <div class="dashboard-card" style="border-left:8px solid #2563eb;">
    <div class="card-label">Repository</div>
    <div class="card-value"><?= $counts['repository'] ?></div>
  </div>

  <div class="dashboard-card" style="border-left:8px solid #9333ea;">
    <div class="card-label">SAR Reports</div>
    <div class="card-value"><?= $counts['sar_reports'] ?></div>
  </div>

  <div class="dashboard-card" style="border-left:8px solid #16a34a;">
    <div class="card-label">Compliance Items</div>
    <div class="card-value"><?= $counts['compliance'] ?></div>
  </div>

  <div class="dashboard-card" style="border-left:8px solid #e11d48;">
    <div class="card-label">Audits</div>
    <div class="card-value"><?= $counts['audits'] ?></div>
  </div>

  <div class="dashboard-card" style="border-left:8px solid #f59e0b;">
    <div class="card-label">Visits</div>
    <div class="card-value"><?= $counts['visits'] ?></div>
  </div>

  <div class="dashboard-card" style="border-left:8px solid #3b82f6;">
    <div class="card-label">Programs</div>
    <div class="card-value"><?= $counts['programs'] ?></div>
  </div>

  <div class="dashboard-card" style="border-left:8px solid #14b8a6;">
    <div class="card-label">Qualifications</div>
    <div class="card-value"><?= $counts['qualifications'] ?></div>
  </div>

  <div class="dashboard-card" style="border-left:8px solid #84cc16;">
    <div class="card-label">Facilities</div>
    <div class="card-value"><?= $counts['facilities'] ?></div>
  </div>

  <div class="dashboard-card" style="border-left:8px solid #ec4899;">
    <div class="card-label">Action Plans</div>
    <div class="card-value"><?= $counts['actions'] ?></div>
  </div>

  <div class="dashboard-card" style="border-left:8px solid #6b7280;">
    <div class="card-label">Reports</div>
    <div class="card-value"><?= $counts['reports'] ?></div>
  </div>

  <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
    <div class="dashboard-card" style="border-left:8px solid #000;">
      <div class="card-label">Users</div>
      <div class="card-value"><?= $counts['users'] ?></div>
    </div>
  <?php endif; ?>
</div>
