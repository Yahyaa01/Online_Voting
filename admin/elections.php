<?php
require_once '../config/database.php';
require_once '../config/functions.php';

require_admin();

$page_title = "Manage Elections";
$action = isset($_GET['action']) ? $_GET['action'] : 'list';

// Handle Creation
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['create_election'])) {
    $title = sanitize($_POST['title']);
    $description = sanitize($_POST['description']);
    $start_date = $_POST['start_date'];
    $end_date = $_POST['end_date'];

    if (empty($title) || empty($start_date) || empty($end_date)) {
        set_flash_message("Please fill in required fields.", "danger");
    } else {
        $stmt = $pdo->prepare("INSERT INTO elections (title, description, start_date, end_date) VALUES (?, ?, ?, ?)");
        if ($stmt->execute([$title, $description, $start_date, $end_date])) {
            set_flash_message("Election created successfully.", "success");
            redirect('elections.php');
        }
    }
}

// Handle Status Update
if (isset($_GET['status']) && isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $status = sanitize($_GET['status']);
    $stmt = $pdo->prepare("UPDATE elections SET status = ? WHERE id = ?");
    $stmt->execute([$status, $id]);
    set_flash_message("Election status updated to $status.", "success");
    redirect('elections.php');
}

// Handle Deletion
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $stmt = $pdo->prepare("DELETE FROM elections WHERE id = ?");
    $stmt->execute([$id]);
    set_flash_message("Election deleted.", "success");
    redirect('elections.php');
}

$stmt = $pdo->query("SELECT * FROM elections ORDER BY created_at DESC");
$elections = $stmt->fetchAll();

include '../includes/header.php';
?>

<div class="d-flex justify-content-between align-items-center mb-4 animate-fade-up">
    <div>
        <h2 class="fw-bold mb-1">Election Control</h2>
        <p class="text-muted">Orchestrate your democratic processes</p>
    </div>
    <a href="?action=create" class="btn btn-premium">
        <i class="bi bi-plus-circle me-2"></i> Launch New Election
    </a>
</div>

<?php if ($action === 'create'): ?>
    <div class="card premium-card border-0 mb-5 animate-fade-up">
        <div class="card-body p-4">
            <h5 class="fw-bold mb-4">Ballot Configuration</h5>
            <form action="elections.php" method="POST">
                <div class="mb-3">
                    <label class="form-label small fw-bold">Election Title</label>
                    <input type="text" name="title" class="form-control bg-light border-0 py-2"
                        placeholder="e.g. Student Council 2026" required>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-bold">Mission Statement / Description</label>
                    <textarea name="description" class="form-control bg-light border-0 py-2" rows="3"
                        placeholder="Define the purpose of this election..."></textarea>
                </div>
                <div class="row">
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-bold">Commencement Date</label>
                        <input type="datetime-local" name="start_date" class="form-control bg-light border-0 py-2" required>
                    </div>
                    <div class="col-md-6 mb-3">
                        <label class="form-label small fw-bold">Conclusion Date</label>
                        <input type="datetime-local" name="end_date" class="form-control bg-light border-0 py-2" required>
                    </div>
                </div>
                <div class="mt-4">
                    <button type="submit" name="create_election" class="btn btn-premium px-4">Initialize Election</button>
                    <a href="elections.php" class="btn btn-link text-muted ms-2 text-decoration-none">Dismiss</a>
                </div>
            </form>
        </div>
    </div>
<?php endif; ?>

<div class="card premium-card border-0 animate-fade-up" style="animation-delay: 0.1s;">
    <div class="card-body p-4">
        <div class="table-responsive">
            <table class="table premium-table align-middle">
                <thead>
                    <tr>
                        <th class="ps-3">Election Identity</th>
                        <th>Status</th>
                        <th>Timeline</th>
                        <th class="text-end pe-3">Management</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($elections as $election): ?>
                        <tr>
                            <td class="ps-3">
                                <div class="fw-bold text-dark"><?php echo sanitize($election['title']); ?></div>
                                <div class="small text-muted">
                                    <?php echo substr(sanitize($election['description']), 0, 80); ?>...</div>
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button
                                        class="btn btn-sm btn-<?php echo $election['status'] == 'active' ? 'success' : ($election['status'] == 'completed' ? 'secondary' : 'warning'); ?> dropdown-toggle rounded-pill px-3"
                                        type="button" data-bs-toggle="dropdown">
                                        <?php echo ucfirst($election['status']); ?>
                                    </button>
                                    <ul class="dropdown-menu border-0 shadow-sm rounded-3">
                                        <li><a class="dropdown-item"
                                                href="?status=pending&id=<?php echo $election['id']; ?>">Set to Pending</a>
                                        </li>
                                        <li><a class="dropdown-item"
                                                href="?status=active&id=<?php echo $election['id']; ?>">Activate Portal</a>
                                        </li>
                                        <li><a class="dropdown-item"
                                                href="?status=completed&id=<?php echo $election['id']; ?>">Mark
                                                Completed</a></li>
                                    </ul>
                                </div>
                            </td>
                            <td>
                                <div class="small fw-semibold text-primary">Live:
                                    <?php echo date('M d, H:i', strtotime($election['start_date'])); ?></div>
                                <div class="small text-danger">Ends:
                                    <?php echo date('M d, H:i', strtotime($election['end_date'])); ?></div>
                            </td>
                            <td class="text-end pe-3">
                                <div class="btn-group">
                                    <a href="candidates.php?election_id=<?php echo $election['id']; ?>"
                                        class="btn btn-sm btn-outline-primary border-0 rounded-pill me-1"><i
                                            class="bi bi-people-fill"></i></a>
                                    <a href="results.php?id=<?php echo $election['id']; ?>"
                                        class="btn btn-sm btn-outline-dark border-0 rounded-pill me-1"><i
                                            class="bi bi-bar-chart-fill"></i></a>
                                    <a href="?delete=<?php echo $election['id']; ?>"
                                        class="btn btn-sm btn-outline-danger border-0 rounded-pill"
                                        onclick="return confirm('Permanent Action: Remove this election and all associated data?')"><i
                                            class="bi bi-trash3-fill"></i></a>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                    <?php if (empty($elections)): ?>
                        <tr>
                            <td colspan="4" class="text-center py-5 text-muted">Initialize your first election to begin.
                            </td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>