<?php
$current_dir = basename(dirname($_SERVER['PHP_SELF']));
$base_path = ($current_dir == 'voter' || $current_dir == 'admin') ? '../' : './';
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo isset($page_title) ? $page_title . ' - Online Voting' : 'Online Voting System'; ?></title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="<?php echo $base_path; ?>assets/css/style.css">
</head>

<body>

    <!-- Mobile Navbar -->
    <div class="mobile-navbar d-lg-none">
        <div class="d-flex justify-content-between align-items-center">
            <a class="navbar-brand fw-bold text-primary" href="<?php echo $base_path; ?>index.php">🗳️ VoteMaster</a>
            <button class="btn btn-link link-dark p-0" id="sidebarCollapse">
                <i class="bi bi-list fs-1"></i>
            </button>
        </div>
    </div>

    <!-- Glassmorphic Sidebar -->
    <nav id="sidebar">
        <div class="sidebar-brand">
            🗳️ VoteMaster
        </div>

        <ul class="nav flex-column flex-grow-1">
            <?php if (is_logged_in()): ?>
                <li class="nav-item">
                    <a class="nav-link"
                        href="<?php echo $base_path; ?><?php echo is_admin() ? 'admin/dashboard.php' : 'voter/index.php'; ?>">
                        <i class="bi bi-grid-1x2-fill"></i> Dashboard
                    </a>
                </li>

                <?php if (is_admin()): ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $base_path; ?>admin/elections.php">
                            <i class="bi bi-calendar-check-fill"></i> Elections
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $base_path; ?>admin/voters.php">
                            <i class="bi bi-people-fill"></i> Manage Voters
                        </a>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo $base_path; ?>voter/index.php">
                            <i class="bi bi-send-fill"></i> Active Elections
                        </a>
                    </li>
                <?php endif; ?>

                <li class="nav-item">
                    <a class="nav-link"
                        href="<?php echo $base_path; ?><?php echo is_admin() ? 'admin/results.php' : 'voter/status.php'; ?>">
                        <i class="bi bi-bar-chart-fill"></i> View Results
                    </a>
                </li>

                <li class="nav-item mt-auto pt-3">
                    <a class="nav-link text-danger logout-btn" href="<?php echo $base_path; ?>logout.php">
                        <i class="bi bi-power"></i> Logout
                    </a>
                </li>
            <?php else: ?>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo $base_path; ?>login.php">
                        <i class="bi bi-person-fill"></i> Login
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="<?php echo $base_path; ?>register.php">
                        <i class="bi bi-person-plus-fill"></i> Create Account
                    </a>
                </li>
            <?php endif; ?>
        </ul>

        <!-- Theme Toggle -->
        <div class="theme-toggle" id="themeToggle">
            <span class="small fw-bold text-muted">Appearance</span>
            <div class="d-flex align-items-center">
                <i class="bi bi-sun-fill text-warning me-2" id="themeIcon"></i>
                <div class="form-check form-switch m-0">
                    <input class="form-check-input cursor-pointer" type="checkbox" id="themeSwitch">
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content wrapper -->
    <div id="content">
        <div class="container-fluid">
            <?php display_flash_message(); ?>