<?php
require_once "config/database.php";
include "includes/header.php";

$id = intval($_GET["id"] ?? 0);

if($id <= 0){
    echo "<div class='alert alert-danger'>Nevažeći ID.</div>";
    include "includes/footer.php";
    exit();
}

$stmt = $pdo->prepare("
SELECT innovations.*, companies.company_name 
FROM innovations
JOIN companies ON innovations.company_id = companies.id
WHERE innovations.id = ?
");
$stmt->execute([$id]);
$innovation = $stmt->fetch();

if(!$innovation){
    echo "<div class='alert alert-danger'>Inovacija ne postoji.</div>";
    include "includes/footer.php";
    exit();
}

$pdo->prepare("UPDATE innovations SET views = views + 1 WHERE id=?")->execute([$id]);

$stmt = $pdo->prepare("SELECT COUNT(*) FROM votes WHERE innovation_id=?");
$stmt->execute([$id]);
$vote_count = $stmt->fetchColumn();

if($_SERVER["REQUEST_METHOD"]=="POST" && isset($_POST["comment"]) && isset($_SESSION["user"])){

    $user_id = $_SESSION["user"]["id"];
    $comment = trim($_POST["comment"]);

    if(!empty($comment)){
        $stmt = $pdo->prepare("INSERT INTO comments(innovation_id,user_id,comment_text) VALUES(?,?,?)");
        $stmt->execute([$id,$user_id,$comment]);
    }

    header("Location: view_innovation.php?id=".$id);
    exit();
}
?>

<div class="card shadow-sm p-4 mb-4">

<h2 class="fw-bold"><?php echo htmlspecialchars($innovation["title"]); ?></h2>

<span class="badge bg-secondary mb-2">
<?php echo htmlspecialchars($innovation["category"]); ?>
</span>

<p class="mb-1">
<strong>Kompanija:</strong>
<?php echo htmlspecialchars($innovation["company_name"]); ?>
</p>

<p class="mb-1">
<strong>Pregledi:</strong>
<?php echo $innovation["views"] + 1; ?>
</p>

<p>
<strong>Glasova:</strong>
<span id="voteCount"><?php echo $vote_count; ?></span>
</p>

<?php if(isset($_SESSION["user"]) && $_SESSION["user"]["role"]=="user"): ?>
<div class="mb-3">
<button id="voteBtn" class="btn btn-success me-2">Glasaj</button>
<button id="favBtn" class="btn btn-warning">Dodaj u favorite</button>
</div>
<?php endif; ?>

<img src="uploads/images/<?php echo htmlspecialchars($innovation["image"]); ?>" 
class="img-fluid rounded mb-3" style="max-height:400px; object-fit:cover;">

<p>
<?php echo nl2br(htmlspecialchars($innovation["description"])); ?>
</p>

<a href="uploads/pdfs/<?php echo htmlspecialchars($innovation["pdf_file"]); ?>" 
target="_blank" 
class="btn btn-outline-dark">
Preuzmi PDF
</a>

</div>

<hr>

<h4 class="mb-3">Komentari</h4>

<?php if(isset($_SESSION["user"])): ?>
<form method="POST" class="mb-4">
<textarea class="form-control mb-2" name="comment" placeholder="Unesite komentar..." required></textarea>
<button class="btn btn-primary btn-sm">Dodaj komentar</button>
</form>
<?php endif; ?>

<?php
$stmt = $pdo->prepare("
SELECT comments.*, users.username
FROM comments
JOIN users ON comments.user_id = users.id
WHERE innovation_id=?
ORDER BY created_at DESC
");
$stmt->execute([$id]);
$comments = $stmt->fetchAll();

if(empty($comments)){
    echo "<p class='text-muted'>Još nema komentara.</p>";
}

foreach($comments as $c){
    echo "<div class='card mb-2 shadow-sm'>";
    echo "<div class='card-body'>";
    echo "<strong>".htmlspecialchars($c["username"])."</strong><br>";
    echo nl2br(htmlspecialchars($c["comment_text"]));
    echo "</div></div>";
}
?>

<script>
$(document).ready(function(){

    $("#voteBtn").click(function(){
        $.post("vote.php",
            { innovation_id: <?php echo $id; ?> },
            function(data){

                if(data === "already"){
                    alert("Već ste glasali.");
                }
                else if(!isNaN(data)){
                    $("#voteCount").text(data);
                }
                else{
                    alert("Greška pri glasanju.");
                }

            }
        ).fail(function(){
            alert("Server greška.");
        });
    });


    $("#favBtn").click(function(){
        $.post("favorite.php",
            { innovation_id: <?php echo $id; ?> },
            function(data){

                if(data === "already"){
                    alert("Već je u favoritima.");
                }
                else if(data === "ok"){
                    alert("Dodato u favorite.");
                }
                else{
                    alert("Greška.");
                }

            }
        ).fail(function(){
            alert("Server greška.");
        });
    });

});
</script>

<?php include "includes/footer.php"; ?>