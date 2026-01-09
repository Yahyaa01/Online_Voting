<?php
require_once '../config/database.php';
require_once '../config/functions.php';

require_admin();

$page_title = "Election Results";
$election_id = isset($_GET['id']) ? (int) $_GET['id'] : 0;

if ($election_id == 0) {
    // List all elections with results link
    $stmt = $pdo->query("SELECT * FROM elections WHERE status IN ('active', 'completed') ORDER BY created_at DESC");
    $elections = $stmt->fetchAll();

    include '../includes/header.php';
    ?>
    <div class="mb-4 animate-fade-up">
        <h2 class="fw-bold mb-1">Democratic Insights</h2>
        <p class="text-muted">Analyze live participation and election outcomes</p>
    </div>
    <div class="row g-4 animate-fade-up" style="animation-delay: 0.1s;">
        <?php foreach ($elections as $e): ?>
            <div class="col-md-6 mb-2">
                <div class="card premium-card border-0 h-100">
                    <div class="card-body p-4 d-flex justify-content-between align-items-center">
                        <div>
                            <h5 class="fw-bold mb-1 text-dark">
                                <?php echo sanitize($e['title']); ?>
                            </h5>
                            <span
                                class="badge rounded-pill bg-<?php echo $e['status'] == 'completed' ? 'secondary' : 'success'; ?> bg-opacity-10 text-<?php echo $e['status'] == 'completed' ? 'secondary' : 'success'; ?> border border-<?php echo $e['status'] == 'completed' ? 'secondary' : 'success'; ?> border-opacity-20 px-3">
                                <?php echo ucfirst($e['status']); ?>
                            </span>
                        </div>
                        <a href="?id=<?php echo $e['id']; ?>" class="btn btn-sm btn-premium py-2 px-4 shadow-none">Inspect
                            Stats</a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
        <?php if (empty($elections)): ?>
            <div class="col-12 text-center py-5">
                <div class="fs-1 text-muted opacity-25">📉</div>
                <p class="text-muted mt-3">No active or completed portals found to analyze.</p>
            </div>
        <?php endif; ?>
    </div>
    <?php
    include '../includes/footer.php';
    exit();
}

// ... rest of the content for specific results ...
// Specific Election Results
$stmt = $pdo->prepare("SELECT * FROM elections WHERE id = ?");
$stmt->execute([$election_id]);
$election = $stmt->fetch();

if (!$election)
    redirect('results.php');

// Fetch Vote counts per candidate
$stmt = $pdo->prepare("
    SELECT c.name, COUNT(v.id) as vote_count 
    FROM candidates c
    LEFT JOIN votes v ON c.id = v.candidate_id
    WHERE c.election_id = ?
    GROUP BY c.id
    ORDER BY vote_count DESC
");
$stmt->execute([$election_id]);
$results = $stmt->fetchAll();

$total_votes = array_sum(array_column($results, 'vote_count'));

include '../includes/header.php';
?>

<div class="mb-4 d-flex justify-content-between align-items-end animate-fade-up">
    <div>
        <nav aria-label="breadcrumb">
            <ol class="breadcrumb mb-2">
                <li class="breadcrumb-item small"><a href="dashboard.php"
                        class="text-decoration-none text-muted">Dashboard</a></li>
                <li class="breadcrumb-item small"><a href="results.php" class="text-decoration-none text-muted">Portal
                        Results</a></li>
                <li class="breadcrumb-item small active"><?php echo sanitize($election['title']); ?></li>
            </ol>
        </nav>
        <h2 class="fw-bold mb-1">Impact Analytics</h2>
        <p class="text-muted mb-0">Portal: <span
                class="fw-bold text-dark"><?php echo sanitize($election['title']); ?></span></p>
    </div>
    <div class="d-print-none">
        <a href="audit_log.php?id=<?php echo $election_id; ?>"
            class="btn btn-sm btn-outline-primary border-0 rounded-pill me-2 px-3 fw-semibold"><i
                class="bi bi-shield-check me-1"></i> Audit Trail</a>
        <button onclick="window.print()" class="btn btn-sm btn-premium px-3"><i class="bi bi-printer-fill me-1"></i>
            Report</button>
    </div>
</div>

<div class="row g-4">
    <div class="col-md-7 animate-fade-up" style="animation-delay: 0.1s;">
        <div class="card premium-card border-0 h-100">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-4">Ballot Distribution</h5>
                <?php foreach ($results as $res):
                    $percent = $total_votes > 0 ? round(($res['vote_count'] / $total_votes) * 100, 1) : 0;
                    ?>
                    <div class="mb-4">
                        <div class="d-flex justify-content-between mb-2">
                            <span class="fw-bold text-dark">
                                <?php echo sanitize($res['name']); ?>
                            </span>
                            <span class="small text-muted">
                                <span class="fw-bold text-primary"><?php echo $res['vote_count']; ?></span> ballots (<span
                                    class="fw-bold text-dark"><?php echo $percent; ?>%</span>)
                            </span>
                        </div>
                        <div class="progress rounded-pill overflow-hidden"
                            style="height: 12px; background: rgba(0,0,0,0.05);">
                            <div class="progress-bar rounded-pill" role="progressbar"
                                style="width: <?php echo $percent; ?>%; background: var(--primary-gradient);"
                                aria-valuenow="<?php echo $percent; ?>" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                <?php endforeach; ?>
                <?php if (empty($results)): ?>
                    <div class="text-center py-5 text-muted">No candidates assigned to this portal.</div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-md-5 animate-fade-up" style="animation-delay: 0.2s;">
        <div class="card premium-card border-0 h-100 bg-white">
            <div class="card-body text-center d-flex flex-column justify-content-center p-5">
                <div class="mb-4">
                    <div class="display-1 fw-800 text-primary mb-0"><?php echo $total_votes; ?></div>
                    <div class="text-uppercase small fw-800 text-muted tracking-widest">Aggregate Participation</div>
                </div>

                <div class="py-4 border-top border-bottom border-light">
                    <div class="small fw-700 text-muted text-uppercase mb-2">Projected Victor</div>
                    <?php if (!empty($results) && $results[0]['vote_count'] > 0): ?>
                        <h3 class="fw-800 text-success mb-1">
                            <?php echo sanitize($results[0]['name']); ?>
                        </h3>
                        <div class="badge rounded-pill bg-success bg-opacity-10 text-success px-3">Secured Lead</div>
                    <?php else: ?>
                        <div class="text-muted italic small">Awaiting initial participation...</div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>