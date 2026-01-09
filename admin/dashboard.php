<?php
require_once '../config/database.php';
require_once '../config/functions.php';

require_admin();

$page_title = "Admin Dashboard";

// Fetch Stats
$total_voters = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'voter'")->fetchColumn();
$verified_voters = $pdo->query("SELECT COUNT(*) FROM users WHERE role = 'voter' AND is_verified = 1")->fetchColumn();
$total_elections = $pdo->query("SELECT COUNT(*) FROM elections")->fetchColumn();
$total_votes = $pdo->query("SELECT COUNT(*) FROM votes")->fetchColumn();

// Fetch Recent Elections
$stmt = $pdo->query("SELECT * FROM elections ORDER BY created_at DESC LIMIT 5");
$recent_elections = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2>Admin Dashboard</h2>
        <p class="text-muted">Welcome to the control panel of the Online Voting System.</p>
    </div>
</div>

<div class="row g-4 mb-5">
    <div class="col-md-3 animate-fade-up">
        <div class="card premium-card stat-card border-0 h-100" style="color: #6366f1;">
            <div class="card-body">
                <h6 class="fw-bold text-uppercase small opacity-75">Voters</h6>
                <h1 class="mb-0 fw-bold"><?php echo $total_voters; ?></h1>
                <small class="opacity-75"><?php echo $verified_voters; ?> Verified</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 animate-fade-up" style="animation-delay: 0.1s;">
        <div class="card premium-card stat-card border-0 h-100" style="color: #10b981;">
            <div class="card-body">
                <h6 class="fw-bold text-uppercase small opacity-75">Elections</h6>
                <h1 class="mb-0 fw-bold"><?php echo $total_elections; ?></h1>
                <small class="opacity-75">Active Portals</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 animate-fade-up" style="animation-delay: 0.2s;">
        <div class="card premium-card stat-card border-0 h-100" style="color: #3b82f6;">
            <div class="card-body">
                <h6 class="fw-bold text-uppercase small opacity-75">Total Ballots</h6>
                <h1 class="mb-0 fw-bold"><?php echo $total_votes; ?></h1>
                <small class="opacity-75">Verified Votes</small>
            </div>
        </div>
    </div>
    <div class="col-md-3 animate-fade-up" style="animation-delay: 0.3s;">
        <div class="card premium-card stat-card border-0 h-100" style="color: #f59e0b;">
            <div class="card-body">
                <h6 class="fw-bold text-uppercase small opacity-75">Pending</h6>
                <h1 class="mb-0 fw-bold"><?php echo $total_voters - $verified_voters; ?></h1>
                <a href="voters.php" class="small text-decoration-none">Audit Now &rarr;</a>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <div class="col-md-8 mb-4 animate-fade-up" style="animation-delay: 0.4s;">
        <div class="card premium-card border-0 p-4">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h5 class="mb-0 fw-bold">Live Portal Activity</h5>
                <a href="elections.php" class="btn btn-sm btn-premium">View Full Log</a>
            </div>
            <div class="table-responsive">
                <table class="table premium-table">
                    <thead>
                        <tr>
                            <th>Title</th>
                            <th>Status</th>
                            <th>Dates</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($recent_elections as $election): ?>
                            <tr>
                                <td class="fw-bold"><?php echo sanitize($election['title']); ?></td>
                                <td>
                                    <span
                                        class="badge rounded-pill bg-<?php echo $election['status'] === 'active' ? 'success' : 'secondary'; ?>">
                                        <?php echo ucfirst($election['status']); ?>
                                    </span>
                                </td>
                                <td class="small text-muted">
                                    <?php echo date('M d', strtotime($election['start_date'])); ?> -
                                    <?php echo date('M d', strtotime($election['end_date'])); ?>
                                </td>
                                <td>
                                    <a href="results.php?id=<?php echo $election['id']; ?>"
                                        class="btn btn-sm btn-outline-primary rounded-pill px-3">Stats</a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-md-4 mb-4 animate-fade-up" style="animation-delay: 0.5s;">
        <div class="card premium-card border-0 p-4">
            <h5 class="mb-4 fw-bold">Administrative Toolkit</h5>
            <div class="d-grid gap-3">
                <a href="elections.php?action=create" class="btn btn-premium py-2">
                    <i class="bi bi-plus-circle me-2"></i> New Election
                </a>
                <a href="voters.php" class="btn btn-outline-light text-dark border-1 py-2 fw-semibold">
                    <i class="bi bi-person-check me-2"></i> Manage Voters
                </a>
                <a href="candidates.php" class="btn btn-outline-light text-dark border-1 py-2 fw-semibold">
                    <i class="bi bi-person-badge me-2"></i> Add Candidates
                </a>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>