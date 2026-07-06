<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $_SESSION["user"] = $_POST["email"];
    header("Location: ../index.php");
    exit();
}
?>

<?php include '../includes/header.php'; ?>

<section class="auth-layout">
    <div class="auth-card">
        <span class="eyebrow">Create account</span>
        <h1>Start generating today</h1>
        <form method="POST">
            <label>Full Name</label>
            <input type="text" name="name" placeholder="Your name" required>
            <label>Email</label>
            <input type="email" name="email" placeholder="you@example.com" required>
            <label>Password</label>
            <input type="password" name="password" placeholder="Create password" required>
            <button class="btn btn-primary full" type="submit">Sign Up</button>
        </form>
        <p class="auth-switch">Already have an account? <a href="<?= url('auth/login.php') ?>">Login</a></p>
    </div>
    <div class="auth-side">
        <h2>Your creative AI studio.</h2>
        <p>Beautiful frontend screens ready for database and real AI integration.</p>
    </div>
</section>

<?php include '../includes/footer.php'; ?>
