<?php
session_start();

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $_SESSION["user"] = $_POST["email"];
    header("Location: ../index.php");
    exit();
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Login</title>
    <link rel="stylesheet" href="../assets/css/auth.css">
</head>
<body>

<div class="container">

<?php if(isset($_SESSION["user"])): ?>

    <h2>Welcome</h2>
    <p><?php echo $_SESSION["user"]; ?></p>

    <a href="logout.php" class="logout-btn">Logout</a>

<?php else: ?>

    <h2>Login</h2>

    <form method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" placeholder="Password" required>
        <button type="submit">Login</button>
    </form>

<?php endif; ?>

</div>

</body>
</html>