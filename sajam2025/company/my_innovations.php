<?php
require_once "../config/database.php";
include "../includes/header.php";

if(!isset($_SESSION["user"]) || $_SESSION["user"]["role"] != "company"){
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION["user"]["id"];

$stmt = $pdo->prepare("
SELECT innovations.* 
FROM innovations
JOIN companies ON innovations.company_id = companies.id
WHERE companies.user_id = ?
");
$stmt->execute([$user_id]);

$innovations = $stmt->fetchAll();
?>

<h2>Moje inovacije</h2>

<table class="table">
<tr>
<th>Naziv</th>
<th>Kategorija</th>
<th>Pregledi</th>
<th>Akcija</th>
</tr>

<?php foreach($innovations as $inv): ?>
<tr>
<td><?php echo $inv["title"]; ?></td>
<td><?php echo $inv["category"]; ?></td>
<td><?php echo $inv["views"]; ?></td>
<td>
<a href="../view_innovation.php?id=<?php echo $inv["id"]; ?>" class="btn btn-dark btn-sm">Pregled</a>
</td>
</tr>
<?php endforeach; ?>

</table>

<?php include "../includes/footer.php"; ?>