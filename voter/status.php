<?php
require_once '../config/database.php';
require_once '../config/functions.php';

require_login();

$user_id = $_SESSION['user_id'];

$stmt = $pdo->prepare("
    SELECT e.title, v.created_at as voted_at, e.status, e.id as election_id
    FROM votes v
    JOIN elections e ON v.election_id = e.id
    WHERE v.user_id = ?
    ORDER BY v.created_at DESC
");
$stmt->execute([$user_id]);
$vote_history = $stmt->fetchAll();

$page_title = "My Vote Status";
include '../includes/header.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <h2 class="fw-bold mb-4">My Participation History</h2>

        <div class="card glass-card overflow-hidden">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table premium-table mb-0 align-middle">
                        <thead>
                            <tr>
                                <th class="ps-4 py-3">Election Name</th>
                                <th class="py-3 text-center">Date Voted</th>
                                <th class="py-3 text-center">Status</th>
                                <th class="pe-4 py-3 text-end">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($vote_history as $history): ?>
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold"><?php echo sanitize($history['title']); ?></div>
                                        <small class="text-muted">ID: #RE-<?php echo $history['election_id']; ?></small>
                                    </td>
                                    <td class="text-center">
                                        <div class="small fw-semibold">
                                            <?php echo date('M d, Y', strtotime($history['voted_at'])); ?></div>
                                        <div class="small text-muted">
                                            <?php echo date('H:i', strtotime($history['voted_at'])); ?></div>
                                    </td>
                                    <td class="text-center">
                                        <span
                                            class="badge rounded-pill bg-<?php echo $history['status'] == 'completed' ? 'secondary' : 'success'; ?> px-3">
                                            <?php echo ucfirst($history['status']); ?>
                                        </span>
                                    </td>
                                    <td class="pe-4 text-end">
                                        <?php if ($history['status'] == 'completed'): ?>
                                            <a href="../admin/results.php?id=<?php echo $history['election_id']; ?>"
                                                class="btn btn-sm btn-primary rounded-pill px-3">Results</a>
                                        <?php else: ?>
                                            <span class="badge bg-soft-success text-success border-0 px-3"><i
                                                    class="bi bi-patch-check-fill me-1"></i> Casted</span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                            <?php endforeach; ?>
                            <?php if (empty($vote_history)): ?>
                                <tr>
                                    <td colspan="4" class="text-center py-5">
                                        <div class="mb-3 fs-1 text-muted">🗳️</div>
                                        <h5 class="text-muted">No voting history found</h5>
                                        <p class="small text-muted">Go to active elections to cast your first vote.</p>
                                    </td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="mt-5 text-center">
            <a href="index.php" class="btn btn-primary rounded-pill px-5 py-2 fw-bold shadow-sm">Browse Active
                Elections</a>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>