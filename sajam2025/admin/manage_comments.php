<?php
require_once "../config/database.php";
include "../includes/header.php";

if(!isset($_SESSION["user"]) || $_SESSION["user"]["role"]!="admin"){
    header("Location: ../index.php");
    exit();
}

if(isset($_GET["delete"])){
    $id = $_GET["delete"];
    $pdo->prepare("DELETE FROM comments WHERE id=?")->execute([$id]);
}

$stmt = $pdo->query("
SELECT comments.*, users.username, innovations.title
FROM comments
JOIN users ON comments.user_id = users.id
JOIN innovations ON comments.innovation_id = innovations.id
ORDER BY created_at DESC
");

$comments = $stmt->fetchAll();
?>

<h2>Komentari</h2>

<table class="table">
<tr>
<th>Korisnik</th>
<th>Inovacija</th>
<th>Komentar</th>
<th>Akcija</th>
</tr>

<?php foreach($comments as $c): ?>
<tr>
<td><?php echo htmlspecialchars($c["username"]); ?></td>
<td><?php echo htmlspecialchars($c["title"]); ?></td>
<td><?php echo htmlspecialchars($c["comment_text"]); ?></td>
<td>
<a href="?delete=<?php echo $c["id"]; ?>" class="btn btn-danger btn-sm">Obriši</a>
</td>
</tr>
<?php endforeach; ?>
</table>

<?php include "../includes/footer.php"; ?>