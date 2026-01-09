<?php
require_once '../config/database.php';
require_once '../config/functions.php';

require_admin();

$page_title = "Manage Candidates";
$election_id = isset($_GET['election_id']) ? (int)$_GET['election_id'] : 0;

if ($election_id == 0) {
    set_flash_message("Please select an election first.", "warning");
    redirect('elections.php');
}

// Fetch Election Details
$stmt = $pdo->prepare("SELECT * FROM elections WHERE id = ?");
$stmt->execute([$election_id]);
$election = $stmt->fetch();

if (!$election) {
    redirect('elections.php');
}

// Handle Creation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_candidate'])) {
    $name = sanitize($_POST['name']);
    $bio = sanitize($_POST['bio']);
    
    $photo_data = null;
    $photo_type = null;

    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == 0) {
        $photo_data = file_get_contents($_FILES['photo']['tmp_name']);
        $photo_type = $_FILES['photo']['type'];
    }

    if (empty($name)) {
        set_flash_message("Candidate name is required.", "danger");
    } else {
        $stmt = $pdo->prepare("INSERT INTO candidates (election_id, name, bio, photo_data, photo_type) VALUES (?, ?, ?, ?, ?)");
        if ($stmt->execute([$election_id, $name, $bio, $photo_data, $photo_type])) {
            set_flash_message("Candidate added successfully.", "success");
        }
    }
}

// Handle Deletion
if (isset($_GET['delete'])) {
    $id = (int)$_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM candidates WHERE id = ? AND election_id = ?");
    $stmt->execute([$id, $election_id]);
    set_flash_message("Candidate removed.", "success");
    redirect("candidates.php?election_id=$election_id");
}

// Fetch Candidates
$stmt = $pdo->prepare("SELECT * FROM candidates WHERE election_id = ?");
$stmt->execute([$election_id]);
$candidates = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="mb-4 animate-fade-up">
    <nav aria-label="breadcrumb">
      <ol class="breadcrumb mb-2">
        <li class="breadcrumb-item small"><a href="dashboard.php" class="text-decoration-none text-muted">Dashboard</a></li>
        <li class="breadcrumb-item small"><a href="elections.php" class="text-decoration-none text-muted">Elections</a></li>
        <li class="breadcrumb-item small active"><?php echo sanitize($election['title']); ?></li>
      </ol>
    </nav>
    <h2 class="fw-bold mb-1">Candidate Registry</h2>
    <p class="text-muted">Managing representatives for: <span class="bg-primary bg-opacity-10 text-primary px-2 py-1 rounded small fw-bold"><?php echo sanitize($election['title']); ?></span></p>
</div>

<div class="row g-4">
    <div class="col-md-4 animate-fade-up">
        <div class="card premium-card border-0">
            <div class="card-body p-4">
                <h5 class="fw-bold mb-4">Recruit Candidate</h5>
                <form action="candidates.php?election_id=<?php echo $election_id; ?>" method="POST" enctype="multipart/form-data">
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Full Identity Name</label>
                        <input type="text" name="name" class="form-control bg-light border-0 py-2" placeholder="e.g. John Doe" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Professional Bio</label>
                        <textarea name="bio" class="form-control bg-light border-0 py-2" rows="3" placeholder="Candidate's background..."></textarea>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-bold">Official Portrait</label>
                        <input type="file" name="photo" class="form-control bg-light border-0 py-2" accept="image/*">
                    </div>
                    <div class="d-grid mt-4">
                        <button type="submit" name="add_candidate" class="btn btn-premium">Onboard Candidate</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    <div class="col-md-8 animate-fade-up" style="animation-delay: 0.1s;">
        <div class="card premium-card border-0">
            <div class="card-body p-4">
                <div class="table-responsive">
                    <table class="table premium-table align-middle">
                        <thead>
                            <tr>
                                <th class="ps-3">Profile</th>
                                <th>Identity</th>
                                <th>Manifesto Snippet</th>
                                <th class="text-end pe-3">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($candidates as $candidate): ?>
                            <tr>
                                <td class="ps-3">
                                    <?php if ($candidate['photo_data']): ?>
                                        <div class="candidate-avatar-wrapper p-1 rounded-circle bg-white shadow-sm d-inline-block">
                                            <img src="../assets/get_image.php?id=<?php echo $candidate['id']; ?>" class="rounded-circle" width="45" height="45" style="object-fit: cover;">
                                        </div>
                                    <?php else: ?>
                                        <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold shadow-sm" style="width: 45px; height: 45px;">
                                            <?php echo strtoupper(substr($candidate['name'], 0, 1)); ?>
                                        </div>
                                    <?php endif; ?>
                                </td>
                                <td><div class="fw-bold"><?php echo sanitize($candidate['name']); ?></div></td>
                                <td><div class="small text-muted" style="max-width: 250px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;"><?php echo sanitize($candidate['bio']); ?></div></td>
                                <td class="text-end pe-3">
                                    <a href="?election_id=<?php echo $election_id; ?>&delete=<?php echo $candidate['id']; ?>" class="btn btn-sm btn-outline-danger border-0 rounded-pill" onclick="return confirm('Immediate Impact: Remove this candidate from the ballot?')"><i class="bi bi-x-circle-fill me-1"></i> Discard</a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                            <?php if (empty($candidates)): ?>
                                <tr><td colspan="4" class="text-center py-5 text-muted">No candidates have been recruited for this election yet.</td></tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>
