<?php
require_once "../config/database.php";
include "../includes/header.php";

if(!isset($_SESSION["user"]) || $_SESSION["user"]["role"] != "company"){
    header("Location: ../index.php");
    exit();
}
?>

<h2>Company Dashboard</h2>

<div class="mb-3">
<a href="add_innovation.php" class="btn btn-success">Dodaj inovaciju</a>
<a href="my_innovations.php" class="btn btn-primary">Moje inovacije</a>
</div>

<?php include "../includes/footer.php"; ?>