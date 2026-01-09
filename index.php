<?php
require_once 'config/database.php';
require_once 'config/functions.php';

if (is_logged_in()) {
    if (is_admin()) {
        redirect('admin/dashboard.php');
    } else {
        redirect('voter/index.php');
    }
}

$page_title = "Welcome";
include 'includes/header.php';
?>

<div class="row align-items-center py-5">
    <div class="col-lg-6">
        <h1 class="display-4 fw-bold mb-3 text-primary">Your Vote, Your Voice.</h1>
        <p class="lead mb-4">Participate in university elections securely and anonymously. Our platform ensures
            transparency and fairness in every step of the democratic process.</p>
        <div class="d-grid gap-2 d-md-flex">
            <a href="login.php" class="btn btn-primary btn-lg px-4">Get Started</a>
            <a href="register.php" class="btn btn-outline-secondary btn-lg px-4">Register as Voter</a>
        </div>
    </div>
    <div class="col-lg-6 d-none d-lg-block">
        <div class="text-center p-5 bg-white shadow-sm rounded-circle"
            style="width: 400px; height: 400px; margin: 0 auto; display: flex; align-items: center; justify-content: center;">
            <span style="font-size: 150px;">🗳️</span>
        </div>
    </div>
</div>

<div class="row text-center mt-5">
    <div class="col-md-4 mb-3">
        <div class="card glass-card p-4 h-100">
            <h3>🔒 Secure</h3>
            <p>End-to-end encryption and password hashing protect your data.</p>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card glass-card p-4 h-100">
            <h3>👤 Linked</h3>
            <p>Your identity is linked to your vote for transparent auditing.</p>
        </div>
    </div>
    <div class="col-md-4 mb-3">
        <div class="card glass-card p-4 h-100">
            <h3>📊 Real-time</h3>
            <p>Results are calculated instantly and presented clearly to admins.</p>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>