<?php
require_once "../config/database.php";
include "../includes/header.php";

$error = "";
$success = "";

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $username = trim($_POST["username"]);
    $email = trim($_POST["email"]);
    $password_raw = $_POST["password"];
    $role = $_POST["role"];

    if(empty($username) || empty($email) || empty($password_raw)){
        $error = "Sva polja su obavezna.";
    } else {

        
        $stmt = $pdo->prepare("SELECT id FROM users WHERE email=?");
        $stmt->execute([$email]);

        if($stmt->fetch()){
            $error = "Email već postoji.";
        } else {

            $password = password_hash($password_raw, PASSWORD_DEFAULT);

            $stmt = $pdo->prepare("INSERT INTO users(username,email,password,role) VALUES(?,?,?,?)");
            $stmt->execute([$username,$email,$password,$role]);

            $user_id = $pdo->lastInsertId();

            if($role == "company"){
                $stmt = $pdo->prepare("INSERT INTO companies(user_id, company_name, description) VALUES(?,?,?)");
                $stmt->execute([$user_id, $username, "Opis kompanije"]);
            }

            $success = "Uspešna registracija! Sada se možete prijaviti.";
        }
    }
}
?>

<div class="d-flex justify-content-center">
<div class="card shadow-sm p-4" style="max-width:500px; width:100%;">

<h2 class="mb-4 text-center">Registracija</h2>

<?php if(!empty($error)): ?>
<div class="alert alert-danger text-center">
    <?php echo $error; ?>
</div>
<?php endif; ?>

<?php if(!empty($success)): ?>
<div class="alert alert-success text-center">
    <?php echo $success; ?>
</div>
<?php endif; ?>

<form method="POST">

    <div class="mb-3">
        <label class="form-label">Korisničko ime</label>
        <input 
            class="form-control" 
            name="username" 
            placeholder="Unesite korisničko ime"
            required>
    </div>

    <div class="mb-3">
        <label class="form-label">Email adresa</label>
        <input 
            class="form-control" 
            type="email" 
            name="email" 
            placeholder="Unesite email adresu"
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

    <div class="mb-3">
        <label class="form-label">Tip naloga</label>
        <select class="form-control" name="role">
            <option value="user">User</option>
            <option value="company">Company</option>
        </select>
    </div>

    <button class="btn btn-success w-100">Registruj se</button>

</form>

</div>
</div>

<?php include "../includes/footer.php"; ?>