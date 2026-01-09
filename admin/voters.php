<?php
require_once '../config/database.php';
require_once '../config/functions.php';

require_admin();

$page_title = "Manage Voters";

// Handle Verification
if (isset($_GET['verify'])) {
    $id = (int) $_GET['verify'];
    $stmt = $pdo->prepare("UPDATE users SET is_verified = 1 WHERE id = ?");
    $stmt->execute([$id]);
    set_flash_message("Voter verified successfully.", "success");
    redirect('voters.php');
}

// Handle Revocation
if (isset($_GET['revoke'])) {
    $id = (int) $_GET['revoke'];
    $stmt = $pdo->prepare("UPDATE users SET is_verified = 0 WHERE id = ?");
    $stmt->execute([$id]);
    set_flash_message("Voter verification revoked.", "warning");
    redirect('voters.php');
}

// Fetch Voters
$stmt = $pdo->query("SELECT * FROM users WHERE role = 'voter' ORDER BY created_at DESC");
$voters = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="mb-4 animate-fade-up">
    <h2 class="fw-bold mb-1">Identity Management</h2>
    <p class="text-muted">Review and authenticate voter credentials</p>
</div>

<div class="card premium-card border-0 animate-fade-up" style="animation-delay: 0.1s;">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table premium-table align-middle">
                <thead>
                    <tr>
                        <th class="ps-3">Full Candidate Name</th>
                        <th>Communication Path</th>
                        <th>Registry Date</th>
                        <th>Verification Posture</th>
                        <th class="text-end pe-3">Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($voters as $voter): ?>
                        <tr>
                            <td class="ps-3">
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center me-3"
                                        style="width: 40px; height: 40px;">
                                        <i class="bi bi-person-fill"></i>
                                    </div>
                                    <div class="fw-bold"><?php echo sanitize($voter['full_name']); ?></div>
                                </div>
                            </td>
                            <td><span class="text-muted small"><?php echo sanitize($voter['email']); ?></span></td>
                            <td><span
                                    class="text-secondary small fw-medium"><?php echo date('M d, Y', strtotime($voter['created_at'])); ?></span>
                            </td>
                            <td>
                                <?php if ($voter['is_verified']): ?>
                                    <span
                                        class="badge rounded-pill bg-success bg-opacity-10 text-success border border-success border-opacity-20 px-3">Authenticated</span>
                                <?php else: ?>
                                    <span
                                        class="badge rounded-pill bg-warning bg-opacity-10 text-warning border border-warning border-opacity-20 px-3">Awaiting
                                        Review</span>
                                <?php endif; ?>
                            </td>
                            <td class="text-end pe-3">
                                <?php if (!$voter['is_verified']): ?>
                                    <a href="?verify=<?php echo $voter['id']; ?>"
                                        class="btn btn-sm btn-premium py-1 px-3">Approve Agent</a>
                                <?php else: ?>
                                    <a href="?revoke=<?php echo $voter['id']; ?>"
                                        class="btn btn-sm btn-outline-danger border-0 rounded-pill"><i
                                            class="bi bi-shield-x me-1"></i> Revoke</a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($voters)): ?>
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">No voter registries detected in the system.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>