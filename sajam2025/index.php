<?php
require_once "config/database.php";
include "includes/header.php";

$search = $_GET["search"] ?? "";
$category = $_GET["category"] ?? "";

$sql = "
SELECT innovations.*, companies.company_name,
(SELECT COUNT(*) FROM votes WHERE votes.innovation_id = innovations.id) AS vote_count
FROM innovations
JOIN companies ON innovations.company_id = companies.id
WHERE 1
";

$params = [];

if(!empty($search)){
    $sql .= " AND innovations.title LIKE ?";
    $params[] = "%$search%";
}

if(!empty($category)){
    $sql .= " AND innovations.category LIKE ?";
    $params[] = "%$category%";
}

$sql .= " ORDER BY vote_count DESC";

$stmt = $pdo->prepare($sql);
$stmt->execute($params);
$innovations = $stmt->fetchAll();
?>

<div class="hero-section">
    <h1 class="fw-bold">Virtualni Sajam Tehnoloških Inovacija 2025</h1>
    <p class="text-muted">
        Platforma za predstavljanje inovacija, glasanje i povezivanje kompanija i korisnika.
    </p>
</div>

<form method="GET" class="mb-5">
<div class="row g-2">
<div class="col-md-5">
<input class="form-control" type="text" name="search" 
placeholder="Pretraga po nazivu..."
value="<?php echo htmlspecialchars($search); ?>">
</div>

<div class="col-md-5">
<input class="form-control" type="text" name="category" 
placeholder="Kategorija (AI, IoT, Robotika...)"
value="<?php echo htmlspecialchars($category); ?>">
</div>

<div class="col-md-2">
<button class="btn btn-outline-dark w-100">Pretraži</button>
</div>
</div>
</form>

<div class="row">
<?php foreach($innovations as $inv): ?>
<div class="col-md-4 mb-4">
<div class="card shadow-sm h-100">

<img src="uploads/images/<?php echo htmlspecialchars($inv["image"]); ?>" 
class="card-img-top" style="height:200px; object-fit:cover;">

<div class="card-body d-flex flex-column">

<h5 class="fw-semibold">
<?php echo htmlspecialchars($inv["title"]); ?>
</h5>

<span class="badge bg-secondary badge-category mb-2">
<?php echo htmlspecialchars($inv["category"]); ?>
</span>

<p class="mb-1">
<strong>Kompanija:</strong>
<?php echo htmlspecialchars($inv["company_name"]); ?>
</p>

<p class="mb-3">
<strong>Glasova:</strong>
<?php echo $inv["vote_count"]; ?>
</p>

<a href="view_innovation.php?id=<?php echo $inv["id"]; ?>" 
class="btn btn-outline-dark mt-auto w-100">
Detalji
</a>

</div>
</div>
</div>
<?php endforeach; ?>
</div>

<?php include "includes/footer.php"; ?>