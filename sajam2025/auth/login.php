<?php
require_once "../config/database.php";
include "../includes/header.php";

$error = "";

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $email = trim($_POST["email"]);
    $password = $_POST["password"];

    $stmt = $pdo->prepare("SELECT * FROM users WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    if($user && password_verify($password, $user["password"])){

        if(isset($user["blocked"]) && $user["blocked"] == 1){

            $error = "Vaš nalog je blokiran od strane administratora.";

        } else {

            session_regenerate_id(true);

            $_SESSION["user"] = [
                "id" => $user["id"],
                "username" => $user["username"],
                "email" => $user["email"],
                "role" => $user["role"]
            ];

            if($user["role"] === "admin"){
                header("Location: ../admin/dashboard.php");
            }
            elseif($user["role"] === "company"){
                header("Location: ../company/dashboard.php");
            }
            else{
                header("Location: ../user/dashboard.php");
            }

            exit();
        }

    } else {

        $error = "Pogrešni podaci.";
    }
}
?>

<div class="d-flex justify-content-center">
<div class="card shadow-sm p-4" style="max-width:500px; width:100%;">

<h2 class="mb-4 text-center">Login</h2>

<?php if(!empty($error)): ?>
<div class="alert alert-danger text-center">
    <?php echo $error; ?>
</div>
<?php endif; ?>

<form method="POST">

    <div class="mb-3">
        <label class="form-label">Email adresa</label>
        <input 
            class="form-control" 
            type="email" 
            name="email" 
            placeholder="Unesite vašu email adresu"
            required>
    </div>

    <div class="mb-3">
        <label class="form-label">Lozinka</label>
        <input 
            class="form-control" 
            type="password" 
            name="password" 
            placeholder="Unesite lozinku"
            required>
    </div>

    <button class="btn btn-primary w-100">Login</button>

</form>

</div>
</div>

<?php include "../includes/footer.php"; ?>