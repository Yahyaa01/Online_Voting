<?php
require_once '../config/database.php';
require_once '../config/functions.php';

require_admin();

$page_title = "Voting Audit Log";
$election_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($election_id == 0) {
    redirect('results.php');
}

// Fetch Election Details
$stmt = $pdo->prepare("SELECT title FROM elections WHERE id = ?");
$stmt->execute([$election_id]);
$election_title = $stmt->fetchColumn();

// Fetch Detailed Votes
$stmt = $pdo->prepare("
    SELECT v.created_at, u.full_name, u.email, c.name as candidate_name
    FROM votes v
    JOIN users u ON v.user_id = u.id
    JOIN candidates c ON v.candidate_id = c.id
    WHERE v.election_id = ?
    ORDER BY v.created_at DESC
");
$stmt->execute([$election_id]);
$audit_logs = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="mb-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="dashboard.php">Dashboard</a></li>
            <li class="breadcrumb-item"><a href="results.php">Results</a></li>
            <li class="breadcrumb-item active">Audit Log</li>
        </ol>
    </nav>
    <h2>Audit Log: <?php echo sanitize($election_title); ?></h2>
    <p class="text-muted">Detailed record of which voter chose which candidate.</p>
</div>

<div class="card premium-card border-0">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table premium-table align-middle">
                <thead>
                    <tr>
                        <th>Time</th>
                        <th>Voter Name</th>
                        <th>Email</th>
                        <th>Choice</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($audit_logs as $log): ?>
                        <tr>
                            <td class="small text-muted"><?php echo date('Y-m-d H:i:s', strtotime($log['created_at'])); ?>
                            </td>
                            <td>
                                <div class="fw-bold"><?php echo sanitize($log['full_name']); ?></div>
                            </td>
                            <td><?php echo sanitize($log['email']); ?></td>
                            <td><span
                                    class="badge bg-primary bg-opacity-75 px-3 py-2"><?php echo sanitize($log['candidate_name']); ?></span>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($audit_logs)): ?>
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">No votes recorded for this election.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="mt-4">
    <button onclick="window.print()" class="btn btn-outline-dark d-print-none">Print Audit Trail</button>
</div>

<?php include '../includes/footer.php'; ?>