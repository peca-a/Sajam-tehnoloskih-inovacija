<?php
require_once "../config/database.php";
include "../includes/header.php";

if(!isset($_SESSION["user"]) || $_SESSION["user"]["role"] !== "admin"){
    header("Location: ../index.php");
    exit();
}


if(isset($_GET["delete"])){
    $id = intval($_GET["delete"]);

    
    $stmt = $pdo->prepare("SELECT image, pdf_file FROM innovations WHERE id = ?");
    $stmt->execute([$id]);
    $innovation = $stmt->fetch();

    if($innovation){

        
        $image_path = "../uploads/images/" . $innovation["image"];
        $pdf_path = "../uploads/pdfs/" . $innovation["pdf_file"];

        if(file_exists($image_path)){
            unlink($image_path);
        }

        if(file_exists($pdf_path)){
            unlink($pdf_path);
        }

        
        $stmt = $pdo->prepare("DELETE FROM innovations WHERE id = ?");
        $stmt->execute([$id]);
    }

    header("Location: manage_innovations.php");
    exit();
}


$stmt = $pdo->query("
SELECT innovations.*, companies.company_name,
(SELECT COUNT(*) FROM votes WHERE votes.innovation_id = innovations.id) AS vote_count
FROM innovations
JOIN companies ON innovations.company_id = companies.id
ORDER BY innovations.created_at DESC
");

$innovations = $stmt->fetchAll();
?>

<h2 class="mb-4">Upravljanje inovacijama</h2>

<table class="table table-bordered table-hover align-middle">
<thead class="table-dark">
<tr>
<th>ID</th>
<th>Naziv</th>
<th>Kompanija</th>
<th>Kategorija</th>
<th>Pregledi</th>
<th>Glasovi</th>
<th>Akcija</th>
</tr>
</thead>

<tbody>
<?php foreach($innovations as $inv): ?>
<tr>
<td><?php echo $inv["id"]; ?></td>
<td><?php echo htmlspecialchars($inv["title"]); ?></td>
<td><?php echo htmlspecialchars($inv["company_name"]); ?></td>
<td><?php echo htmlspecialchars($inv["category"]); ?></td>
<td><?php echo $inv["views"]; ?></td>
<td><?php echo $inv["vote_count"]; ?></td>
<td>
<a href="?delete=<?php echo $inv["id"]; ?>" 
   class="btn btn-danger btn-sm"
   onclick="return confirm('Da li ste sigurni da želite da obrišete ovu inovaciju?')">
   Obriši
</a>
</td>
</tr>
<?php endforeach; ?>
</tbody>
</table>

<?php include "../includes/footer.php"; ?>