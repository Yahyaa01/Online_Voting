<?php
require_once 'config/database.php';
require_once 'config/functions.php';

if (is_logged_in()) {
    redirect('index.php');
}

$page_title = "Voter Registration";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = sanitize($_POST['full_name']);
    $email = sanitize($_POST['email']);
    $password = $_POST['password'];
    $confirm_password = $_POST['confirm_password'];

    // Validation
    if (empty($full_name) || empty($email) || empty($password)) {
        set_flash_message("All fields are required.", "danger");
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        set_flash_message("Invalid email format.", "danger");
    } elseif ($password !== $confirm_password) {
        set_flash_message("Passwords do not match.", "danger");
    } elseif (strlen($password) < 6) {
        set_flash_message("Password must be at least 6 characters.", "danger");
    } else {
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            set_flash_message("Email already registered.", "danger");
        } else {
            $hashed_password = password_hash($password, PASSWORD_DEFAULT);
            $stmt = $pdo->prepare("INSERT INTO users (full_name, email, password, role) VALUES (?, ?, ?, 'voter')");
            if ($stmt->execute([$full_name, $email, $hashed_password])) {
                set_flash_message("Registration successful! Please login. (Wait for admin verification for full access)", "success");
                redirect('login.php');
            } else {
                set_flash_message("Something went wrong. Please try again.", "danger");
            }
        }
    }
}

include 'includes/header.php';
?>

<div class="row justify-content-center mt-5">
    <div class="col-md-6 col-lg-4">
        <div class="card premium-card p-5 border-0 shadow-lg">
            <div class="text-center mb-5">
                <h2 class="fw-bold text-gradient mb-1">Register as a Voter</h2>
                <p class="text-muted small">Create your account to access the portal</p>
            </div>

            <?php display_flash_message(); ?>

            <form action="register.php" method="POST">
                <div class="mb-4">
                    <label for="full_name" class="form-label small fw-bold text-muted ps-2">Full Name</label>
                    <input type="text" name="full_name" id="full_name"
                        class="form-control rounded-pill border-0 bg-light px-4 py-2"
                        placeholder="John Doe" required>
                </div>

                <div class="mb-4">
                    <label for="email" class="form-label small fw-bold text-muted ps-2">Email</label>
                    <input type="email" name="email" id="email"
                        class="form-control rounded-pill border-0 bg-light px-4 py-2"
                        placeholder="name@university.edu" required>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label small fw-bold text-muted ps-2">Password</label>
                    <input type="password" name="password" id="password"
                        class="form-control rounded-pill border-0 bg-light px-4 py-2"
                        placeholder="••••••••" required>
                </div>

                <div class="mb-4">
                    <label for="confirm_password" class="form-label small fw-bold text-muted ps-2">Confirm Password</label>
                    <input type="password" name="confirm_password" id="confirm_password"
                        class="form-control rounded-pill border-0 bg-light px-4 py-2"
                        placeholder="••••••••" required>
                </div>

                <div class="d-grid mt-4">
                    <button type="submit" class="btn btn-premium py-3 fw-bold">Register</button>
                </div>
            </form>

            <div class="text-center mt-5">
                <p class="small text-muted mb-0">Already have an account? 
                    <a href="login.php" class="text-primary fw-bold text-decoration-none">Login here</a>
                </p>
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

    .premium-card {
        max-width: 400px;
        margin: 0 auto;
    }
</style>

<?php include 'includes/footer.php'; ?>
