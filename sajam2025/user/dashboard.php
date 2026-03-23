<?php
require_once "../config/database.php";
include "../includes/header.php";

if(!isset($_SESSION["user"]) || $_SESSION["user"]["role"]!="user"){
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION["user"]["id"];

$stmt = $pdo->prepare("
SELECT innovations.*, companies.company_name
FROM favorites
JOIN innovations ON favorites.innovation_id = innovations.id
JOIN companies ON innovations.company_id = companies.id
WHERE favorites.user_id = ?
");
$stmt->execute([$user_id]);
$favorites = $stmt->fetchAll();
?>

<h2 class="mb-4">User Dashboard</h2>

<h4 class="mb-3">Moji favoriti</h4>

<?php if(empty($favorites)): ?>
<p class="text-muted">Nemate sačuvane favorite.</p>
<?php endif; ?>

<div class="row">
<?php foreach($favorites as $fav): ?>
<div class="col-md-4 mb-4">
<div class="card shadow-sm h-100">

<img src="../uploads/images/<?php echo htmlspecialchars($fav["image"]); ?>" 
class="card-img-top" style="height:200px; object-fit:cover;">

<div class="card-body d-flex flex-column">

<h5><?php echo htmlspecialchars($fav["title"]); ?></h5>

<span class="badge bg-secondary mb-2">
<?php echo htmlspecialchars($fav["category"]); ?>
</span>

<p class="mb-3">
<strong>Kompanija:</strong>
<?php echo htmlspecialchars($fav["company_name"]); ?>
</p>

<a href="../view_innovation.php?id=<?php echo $fav["id"]; ?>" 
class="btn btn-outline-dark mt-auto">
Detalji
</a>

</div>
</div>
</div>
<?php endforeach; ?>
</div>

<?php include "../includes/footer.php"; ?>