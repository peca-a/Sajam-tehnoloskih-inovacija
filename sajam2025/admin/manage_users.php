<?php
require_once "../config/database.php";
include "../includes/header.php";

if(!isset($_SESSION["user"]) || $_SESSION["user"]["role"] !== "admin"){
    header("Location: ../index.php");
    exit();
}


if(isset($_GET["block"])){
    $id = intval($_GET["block"]);

    
    if($id !== $_SESSION["user"]["id"]){
        $stmt = $pdo->prepare("UPDATE users SET blocked = 1 WHERE id = ?");
        $stmt->execute([$id]);
    }

    header("Location: manage_users.php");
    exit();
}

if(isset($_GET["unblock"])){
    $id = intval($_GET["unblock"]);

    $stmt = $pdo->prepare("UPDATE users SET blocked = 0 WHERE id = ?");
    $stmt->execute([$id]);

    header("Location: manage_users.php");
    exit();
}


$stmt = $pdo->query("SELECT id, username, email, role, blocked FROM users ORDER BY id DESC");
$users = $stmt->fetchAll();
?>

<h2 class="mb-4">Upravljanje korisnicima</h2>

<table class="table table-bordered table-hover align-middle">
<thead class="table-dark">
<tr>
<th>ID</th>
<th>Username</th>
<th>Email</th>
<th>Role</th>
<th>Status</th>
<th>Akcija</th>
</tr>
</thead>

<tbody>
<?php foreach($users as $u): ?>
<tr>
<td><?php echo $u["id"]; ?></td>
<td><?php echo htmlspecialchars($u["username"]); ?></td>
<td><?php echo htmlspecialchars($u["email"]); ?></td>
<td><?php echo htmlspecialchars($u["role"]); ?></td>

<td>
<?php if($u["blocked"]): ?>
<span class="badge bg-danger">Blokiran</span>
<?php else: ?>
<span class="badge bg-success">Aktivan</span>
<?php endif; ?>
</td>

<td>
<?php if($u["role"] !== "admin"): ?>

    <?php if($u["blocked"]): ?>
        <a href="?unblock=<?php echo $u["id"]; ?>" 
           class="btn btn-success btn-sm"
           onclick="return confirm('Da li ste sigurni da želite da odblokirate korisnika?')">
           Unblock
        </a>
    <?php else: ?>
        <a href="?block=<?php echo $u["id"]; ?>" 
           class="btn btn-danger btn-sm"
           onclick="return confirm('Da li ste sigurni da želite da blokirate korisnika?')">
           Block
        </a>
    <?php endif; ?>

<?php else: ?>
    <span class="text-muted">Admin</span>
<?php endif; ?>
</td>

</tr>
<?php endforeach; ?>
</tbody>
</table>

<?php include "../includes/footer.php"; ?>