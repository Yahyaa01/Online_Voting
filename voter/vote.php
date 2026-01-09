<?php
require_once '../config/database.php';
require_once '../config/functions.php';

require_login();

$user_id = $_SESSION['user_id'] ?? 0;
$stmt = $pdo->prepare("SELECT is_verified FROM users WHERE id = ?");
$stmt->execute([$user_id]);
$is_verified = $stmt->fetchColumn() ?? 0;
$_SESSION['is_verified'] = $is_verified;

$election_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if (!$is_verified) {
    set_flash_message("Your account must be verified to vote.", "danger");
    redirect('index.php');
}

// Check if election exists
$stmt = $pdo->prepare("SELECT * FROM elections WHERE id = ?");
$stmt->execute([$election_id]);
$election = $stmt->fetch();

if (!$election) {
    set_flash_message("Election portal not found in the registry.", "danger");
    redirect('index.php');
}

if ($election['status'] !== 'active') {
    $status_msg = $election['status'] === 'pending' ? "This election has not commenced yet." : "This election has concluded.";
    set_flash_message($status_msg, "warning");
    redirect('index.php');
}

// Check if already voted
$stmt = $pdo->prepare("SELECT id FROM votes WHERE user_id = ? AND election_id = ?");
$stmt->execute([$user_id, $election_id]);
if ($stmt->fetch()) {
    set_flash_message("Your participation in this election has already been recorded.", "info");
    redirect('index.php');
}

// Handle Voting
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['cast_vote'])) {
    $candidate_id = (int) $_POST['candidate_id'];

    // Verify candidate belongs to this election
    $stmt = $pdo->prepare("SELECT id FROM candidates WHERE id = ? AND election_id = ?");
    $stmt->execute([$candidate_id, $election_id]);
    if (!$stmt->fetch()) {
        die("Security Breach: Invalid candidate selection detected.");
    }

    try {
        $pdo->beginTransaction();

        // Record vote linked to user (Non-anonymous as requested)
        $stmt = $pdo->prepare("INSERT INTO votes (election_id, candidate_id, user_id) VALUES (?, ?, ?)");
        $stmt->execute([$election_id, $candidate_id, $user_id]);

        $pdo->commit();
        set_flash_message("Ballot successfully processed. Your voice has been heard!", "success");
        redirect('status.php');

    } catch (Exception $e) {
        $pdo->rollBack();
        set_flash_message("Transmission error: Unable to record ballot. Please re-authenticate and try again.", "danger");
    }
}

// Fetch Candidates
$stmt = $pdo->prepare("SELECT * FROM candidates WHERE election_id = ?");
$stmt->execute([$election_id]);
$candidates = $stmt->fetchAll();

$page_title = "Secure Ballot: " . sanitize($election['title']);
include '../includes/header.php';
?>

<div class="row justify-content-center animate-fade-up">
    <div class="col-lg-8">
        <div class="mb-5">
            <h2 class="fw-bold mb-1"><?php echo sanitize($election['title']); ?></h2>
            <p class="text-muted"><?php echo sanitize($election['description']); ?></p>
            <div class="p-3 glass-card bg-primary bg-opacity-10 border-0 rounded-4 d-flex align-items-center">
                <i class="bi bi-shield-check-fill text-primary fs-4 me-3"></i>
                <div class="small fw-500 text-dark">
                    <strong>Authenticated Session:</strong> Your identity is verified and your ballot will be securely
                    linked to your academic record for auditing.
                </div>
            </div>
        </div>

        <form action="vote.php?id=<?php echo $election_id; ?>" method="POST">
            <div class="row g-4 mb-5">
                <?php foreach ($candidates as $candidate): ?>
                    <div class="col-md-6">
                        <label class="w-100 h-100 cursor-pointer">
                            <input type="radio" name="candidate_id" value="<?php echo $candidate['id']; ?>"
                                class="btn-check" id="cand_<?php echo $candidate['id']; ?>" required>
                            <div class="card premium-card h-100 border-0 candidate-selection-card">
                                <div class="card-body p-4 text-center">
                                    <?php if ($candidate['photo_data']): ?>
                                        <img src="../assets/get_image.php?id=<?php echo $candidate['id']; ?>"
                                            class="rounded-circle shadow-sm mb-3 border border-3 border-white" width="80"
                                            height="80" style="object-fit: cover;">
                                    <?php else: ?>
                                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold shadow-sm mx-auto mb-3"
                                            style="width: 80px; height: 80px; font-size: 1.5rem;">
                                            <?php echo strtoupper(substr($candidate['name'], 0, 1)); ?>
                                        </div>
                                    <?php endif; ?>

                                    <h5 class="fw-800 mb-2"><?php echo sanitize($candidate['name']); ?></h5>
                                    <p class="text-muted small mb-0 px-2"><?php echo sanitize($candidate['bio']); ?></p>

                                    <div class="selection-indicator mt-3">
                                        <div
                                            class="badge rounded-pill bg-light text-muted border px-3 py-2 fw-bold select-text">
                                            Select Path</div>
                                        <div
                                            class="badge rounded-pill bg-success text-white px-3 py-2 fw-bold selected-text d-none">
                                            <i class="bi bi-check-circle-fill me-1"></i> Chosen
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </label>
                    </div>
                <?php endforeach; ?>
            </div>

            <div class="text-center">
                <button type="submit" name="cast_vote" class="btn btn-premium px-5 py-3 shadow-lg">
                    Confirm & Submit Ballot <i class="bi bi-arrow-right-short ms-2"></i>
                </button>
                <div class="mt-3">
                    <a href="index.php" class="text-muted small text-decoration-none fw-bold"><i
                            class="bi bi-x-circle me-1"></i> Abort Mission</a>
                </div>
            </div>
        </form>
    </div>
</div>

<style>
    .candidate-selection-card {
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
    }

    .btn-check:checked+.candidate-selection-card {
        background: var(--primary-gradient) !important;
        transform: translateY(-8px) scale(1.02);
        box-shadow: 0 20px 40px rgba(99, 102, 241, 0.2) !important;
    }

    .btn-check:checked+.candidate-selection-card * {
        color: white !important;
    }

    .btn-check:checked+.candidate-selection-card .select-text {
        display: none;
    }

    .btn-check:checked+.candidate-selection-card .selected-text {
        display: inline-block !important;
        background: rgba(255, 255, 255, 0.2) !important;
        border-color: rgba(255, 255, 255, 0.4) !important;
    }
</style>

<?php include '../includes/footer.php'; ?>