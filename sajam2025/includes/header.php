<?php
if(session_status() === PHP_SESSION_NONE){
    session_start();
}
?>
<!DOCTYPE html>
<html>
<head>
<meta charset="UTF-8">
<title>Sajam 2025</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>


<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">

<style>
body {
    background-color: #f8f9fa;
    font-family: 'Inter', sans-serif;
}

.navbar-brand {
    font-weight: 600;
    font-size: 20px;
}

.card {
    border-radius: 12px;
    transition: transform 0.2s ease;
}

.card:hover {
    transform: translateY(-4px);
}

.badge-category {
    font-size: 12px;
}

.hero-section {
    padding: 40px 0;
    text-align: center;
}
</style>

</head>
<body>

<nav class="navbar navbar-expand-lg navbar-dark bg-dark shadow-sm">
<div class="container">

<a class="navbar-brand d-flex align-items-center" href="/sajam2025">
    <span style="font-size:20px; margin-right:10px;"></span>
    Sajam 2025
</a>

<div class="d-flex align-items-center">

<?php if(isset($_SESSION["user"])): ?>

    <?php if($_SESSION["user"]["role"] === "admin"): ?>
        <a href="/sajam2025/admin/dashboard.php" class="btn btn-outline-light btn-sm me-2">Admin</a>
    <?php elseif($_SESSION["user"]["role"] === "company"): ?>
        <a href="/sajam2025/company/dashboard.php" class="btn btn-outline-light btn-sm me-2">Company</a>
    <?php else: ?>
        <a href="/sajam2025/user/dashboard.php" class="btn btn-outline-light btn-sm me-2">Dashboard</a>
    <?php endif; ?>

    <span class="text-white me-3">
        <?php echo htmlspecialchars($_SESSION["user"]["username"]); ?>
    </span>

    <a href="/sajam2025/auth/logout.php" class="btn btn-danger btn-sm">Logout</a>

<?php else: ?>

    <a href="/sajam2025/auth/login.php" class="btn btn-primary btn-sm me-2">Login</a>
    <a href="/sajam2025/auth/register.php" class="btn btn-success btn-sm">Register</a>

<?php endif; ?>

</div>

</div>
</nav>

<div class="container mt-4">