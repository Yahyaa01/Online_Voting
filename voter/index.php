<?php
require_once '../config/database.php';
require_once '../config/functions.php';

require_login();

$page_title = "Online Elections";
$user_id = $_SESSION['user_id'] ?? 0;

// Re-verify from DB to avoid stale session data after admin approval
$stmt = $pdo->prepare("SELECT is_verified FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$is_verified = $stmt->fetchColumn() ?? 0;
$_SESSION['is_verified'] = $is_verified;


// Fetch Active and Upcoming Elections
$stmt = $pdo->query("SELECT * FROM elections WHERE status IN ('active', 'pending') ORDER BY start_date ASC");
$elections = $stmt->fetchAll();

// Check which elections the user has already voted in
$stmt = $pdo->prepare("SELECT election_id FROM votes WHERE user_id = ?");
$stmt->execute([$user_id]);
$voted_elections = $stmt->fetchAll(PDO::FETCH_COLUMN);

include '../includes/header.php';
?>

<div class="row mb-4">
    <div class="col-md-12">
        <h2 class="fw-bold">Available Elections</h2>
        <?php if (!$is_verified): ?>
            <div class="alert alert-warning">
                <strong>Attention:</strong> Your account is pending verification by the admin. You will be able to vote once
                verified.
            </div>
        <?php endif; ?>
    </div>
</div>

<div class="row">
    <?php if (empty($elections)): ?>
        <div class="col-12 text-center py-5">
            <h4 class="text-muted">No active elections at the moment.</h4>
        </div>
    <?php endif; ?>

    <?php foreach ($elections as $election):
        $has_voted = in_array($election['id'], $voted_elections);
        $is_active = $election['status'] === 'active';
        $can_vote = $is_active && $is_verified && !$has_voted;
        ?>
        <div class="col-md-6 col-lg-4 mb-4 animate-fade-up">
            <div class="card premium-card h-100 border-0">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h5 class="fw-bold mb-0"><?php echo sanitize($election['title']); ?></h5>
                        <?php if ($has_voted): ?>
                            <span class="badge rounded-pill bg-success px-3">Subscribed</span>
                        <?php else: ?>
                            <span
                                class="badge rounded-pill bg-<?php echo $is_active ? 'primary' : 'warning text-dark'; ?> px-3">
                                <?php echo ucfirst($election['status']); ?>
                            </span>
                        <?php endif; ?>
                    </div>
                    <p class="text-muted small mb-4" style="line-height: 1.6;">
                        <?php echo sanitize($election['description']); ?></p>
                    <div class="p-3 bg-light rounded-3 mb-4">
                        <div class="small mb-2"><i class="bi bi-clock-history text-primary me-2"></i> Starts:
                            <strong><?php echo date('M d, H:i', strtotime($election['start_date'])); ?></strong></div>
                        <div class="small"><i class="bi bi-stopwatch-fill text-danger me-2"></i> Ends:
                            <strong><?php echo date('M d, H:i', strtotime($election['end_date'])); ?></strong></div>
                    </div>

                    <?php if ($can_vote): ?>
                        <a href="vote.php?id=<?php echo $election['id']; ?>" class="btn btn-premium w-100">Cast Your Vote</a>
                    <?php elseif ($has_voted): ?>
                        <button class="btn btn-outline-success w-100 rounded-pill py-2" disabled><i
                                class="bi bi-check2-all me-2"></i>Participation Verified</button>
                    <?php elseif (!$is_active): ?>
                        <button class="btn btn-outline-secondary w-100 rounded-pill py-2" disabled><i
                                class="bi bi-hourglass me-2"></i>Upcoming</button>
                    <?php elseif (!$is_verified): ?>
                        <button class="btn btn-outline-warning w-100 rounded-pill py-2 text-dark" disabled><i
                                class="bi bi-shield-lock me-2"></i>Verification Required</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    <?php endforeach; ?>
</div>

<?php include '../includes/footer.php'; ?>