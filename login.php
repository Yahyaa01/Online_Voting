<?php
require_once 'config/database.php';
require_once 'config/functions.php';

if (is_logged_in()) {
    redirect('index.php');
}

$page_title = "Login";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        set_flash_message("Please fill in all fields.", "danger");
    } else {
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        if ($user && password_verify($password, $user['password'])) {
            // Login success
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['full_name'] = $user['full_name'];
            $_SESSION['role'] = $user['role'];
            $_SESSION['is_verified'] = $user['is_verified'];

            set_flash_message("Welcome back, " . $user['full_name'] . "!", "success");

            if ($user['role'] === 'admin') {
                redirect('admin/dashboard.php');
            } else {
                redirect('voter/index.php');
            }
        } else {
            set_flash_message("Invalid email or password.", "danger");
        }
    }
}

include 'includes/header.php';
?>

<div class="row justify-content-center mt-5">
    <div class="col-md-6 col-lg-4 animate-fade-up">
        <div class="card premium-card p-5 border-0">
            <div class="text-center mb-5">
                <h2 class="fw-bold text-gradient mb-1">Welcome Back</h2>
                <p class="text-muted small">Please enter your credentials to access the portal</p>
            </div>
            <form action="login.php" method="POST">
                <div class="mb-4">
                    <label for="email" class="form-label small fw-bold text-muted ps-2">Email Identity</label>
                    <input type="email" name="email" id="email"
                        class="form-control rounded-pill border-0 bg-light px-4 py-2" placeholder="name@university.edu"
                        required>
                </div>
                <div class="mb-4">
                    <label for="password" class="form-label small fw-bold text-muted ps-2">Privacy Key</label>
                    <input type="password" name="password" id="password"
                        class="form-control rounded-pill border-0 bg-light px-4 py-2" placeholder="••••••••" required>
                </div>
                <div class="d-grid mt-5">
                    <button type="submit" class="btn btn-premium py-3 fw-bold">Sign In to Dashboard</button>
                </div>
            </form>
            <div class="text-center mt-5">
                <p class="small text-muted mb-0">New here? <a href="register.php"
                        class="text-primary fw-bold text-decoration-none">Create a Voter Profile</a></p>
            </div>
        </div>
    </div>
</div>

<style>
    .text-gradient {
        background: var(--primary-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .btn-premium {
        background: var(--primary-gradient);
        color: white;
        border: none;
        border-radius: 50px;
        transition: all 0.3s ease;
    }

    .btn-premium:hover {
        transform: translateY(-2px);
        box-shadow: 0 5px 15px rgba(99, 102, 241, 0.4);
        color: white;
    }
</style>

<?php include 'includes/footer.php'; ?>