<?php
require_once "../config/database.php";
include "../includes/header.php";

if(!isset($_SESSION["user"]) || $_SESSION["user"]["role"]!="admin"){
    header("Location: ../index.php");
    exit();
}


$total_users = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$total_innovations = $pdo->query("SELECT COUNT(*) FROM innovations")->fetchColumn();
$total_votes = $pdo->query("SELECT COUNT(*) FROM votes")->fetchColumn();
$total_comments = $pdo->query("SELECT COUNT(*) FROM comments")->fetchColumn();
?>

<h2 class="mb-4">Admin Dashboard</h2>


<div class="row mb-4">

    <div class="col-md-3">
        <div class="card text-center shadow-sm p-3">
            <h5>Korisnika</h5>
            <h3><?php echo $total_users; ?></h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-center shadow-sm p-3">
            <h5>Inovacija</h5>
            <h3><?php echo $total_innovations; ?></h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-center shadow-sm p-3">
            <h5>Glasova</h5>
            <h3><?php echo $total_votes; ?></h3>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card text-center shadow-sm p-3">
            <h5>Komentara</h5>
            <h3><?php echo $total_comments; ?></h3>
        </div>
    </div>

</div>


<div class="d-grid gap-2 d-md-flex">

    <a href="manage_users.php" class="btn btn-primary me-2">
        Upravljanje korisnicima
    </a>

    <a href="manage_innovations.php" class="btn btn-dark me-2">
        Upravljanje inovacijama
    </a>

    <a href="manage_comments.php" class="btn btn-warning">
        Moderacija komentara
    </a>

</div>

<?php include "../includes/footer.php"; ?>