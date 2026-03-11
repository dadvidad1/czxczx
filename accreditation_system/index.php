<?php
// accreditation_system/index.php
session_start();
include 'config.php';

// Require login (keep your existing login.php behavior)
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

// Page routing: default to dashboard
$page = $_GET['page'] ?? 'dashboard/dashboard.php';

// Allowed top-level modules (we replaced old modules with these)
$allowed_prefixes = [
    'dashboard', 'repository', 'sar', 'compliance', 'audit', 'visits',
    'programs', 'qualifications', 'facilities', 'actions', 'reports', 'users'
];

$parts = explode('/', $page);
if (!in_array($parts[0], $allowed_prefixes)) {
    $page = 'dashboard/dashboard.php';
}
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Accreditation System</title>
  <link rel="stylesheet" href="css/styles.css" />
  <style>
    /* minimal local overrides if needed */
    .brand { color: var(--brand-color); }
    .logout-link { color:#f87171; font-weight:bold; }
  </style>
</head>
<body>

  <aside class="sidebar" id="sidebar">
    <div>
      <h2 class="brand">Accreditation System</h2>
      <nav>
        <a href="index.php?page=dashboard/dashboard.php">Dashboard</a>
        <a href="index.php?page=repository/list.php">Document Repository</a>
        <a href="index.php?page=sar/list.php">SAR Builder</a>
        <a href="index.php?page=compliance/list.php">Compliance Matrix</a>
        <a href="index.php?page=audit/list.php">Audit Scheduler</a>
        <a href="index.php?page=visits/list.php">Accreditor Visits</a>
        <a href="index.php?page=programs/list.php">Programs</a>
        <a href="index.php?page=qualifications/list.php">Qualifications</a>
        <a href="index.php?page=facilities/list.php">Facilities</a>
        <a href="index.php?page=actions/list.php">Action Plans</a>
        <a href="index.php?page=reports/list.php">Reports & Analytics</a>
        <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
          <a href="index.php?page=users/list.php">Users</a>
        <?php endif; ?>
      </nav>
    </div>
    <div>
      <a href="logout.php" class="logout-link">Logout</a>
    </div>
  </aside>

  <main class="content">
    <header class="topbar">
      <button id="toggleSidebar" class="hamburger" aria-label="Toggle sidebar">
        <span></span><span></span><span></span>
      </button>
      <h1><?= ucfirst(htmlspecialchars($_SESSION['role'] ?? 'User')) ?> - <?= htmlspecialchars($_SESSION['username'] ?? '') ?></h1>
    </header>

    <section class="page">
      <?php
        $fullpath = __DIR__ . '/' . $page;
        if (file_exists($fullpath)) {
            include $fullpath;
        } else {
            echo "<p>Page not found: " . htmlspecialchars($page) . "</p>";
        }
      ?>
    </section>
  </main>

  <script src="js/main.js"></script>
</body>
</html>
