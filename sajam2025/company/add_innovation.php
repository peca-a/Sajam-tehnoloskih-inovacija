<?php
require_once "../config/database.php";
include "../includes/header.php";

if(!isset($_SESSION["user"]) || $_SESSION["user"]["role"] !== "company"){
    header("Location: ../index.php");
    exit();
}

$user_id = $_SESSION["user"]["id"];

$stmt = $pdo->prepare("SELECT id FROM companies WHERE user_id=?");
$stmt->execute([$user_id]);
$company = $stmt->fetch();

if(!$company){
    echo "<div class='alert alert-danger'>Kompanija nije pronađena.</div>";
    include "../includes/footer.php";
    exit();
}

if($_SERVER["REQUEST_METHOD"]=="POST"){

    $title = trim($_POST["title"]);
    $description = trim($_POST["description"]);
    $category = trim($_POST["category"]);

    if(empty($title) || empty($description) || empty($category)){
        echo "<div class='alert alert-danger'>Sva polja su obavezna.</div>";
    } else {

        $image = $_FILES["image"];
        $pdf = $_FILES["pdf"];

        $allowed_images = ["image/jpeg","image/png"];
        $allowed_pdf = ["application/pdf"];

        
        if(!in_array($image["type"], $allowed_images)){
            echo "<div class='alert alert-danger'>Dozvoljene su samo JPG i PNG slike.</div>";
        }
        elseif(!in_array($pdf["type"], $allowed_pdf)){
            echo "<div class='alert alert-danger'>Dozvoljen je samo PDF fajl.</div>";
        }
        elseif($image["size"] > 2000000){
            echo "<div class='alert alert-danger'>Slika je prevelika (max 2MB).</div>";
        }
        elseif($pdf["size"] > 5000000){
            echo "<div class='alert alert-danger'>PDF je prevelik (max 5MB).</div>";
        }
        else{

            
            $image_ext = pathinfo($image["name"], PATHINFO_EXTENSION);
            $pdf_ext = pathinfo($pdf["name"], PATHINFO_EXTENSION);

            $new_image = uniqid("img_", true) . "." . $image_ext;
            $new_pdf = uniqid("pdf_", true) . "." . $pdf_ext;

            $image_path = "../uploads/images/" . $new_image;
            $pdf_path = "../uploads/pdfs/" . $new_pdf;

            if(move_uploaded_file($image["tmp_name"], $image_path) &&
               move_uploaded_file($pdf["tmp_name"], $pdf_path)){

                $stmt = $pdo->prepare("
                    INSERT INTO innovations 
                    (company_id,title,description,category,image,pdf_file)
                    VALUES(?,?,?,?,?,?)
                ");

                $stmt->execute([
                    $company["id"],
                    $title,
                    $description,
                    $category,
                    $new_image,
                    $new_pdf
                ]);

                echo "<div class='alert alert-success'>
                        Inovacija uspešno dodata!
                      </div>";

            } else {
                echo "<div class='alert alert-danger'>
                        Greška pri upload-u fajlova.
                      </div>";
            }
        }
    }
}
?>

<h2 class="mb-4">Dodaj novu inovaciju</h2>

<form method="POST" enctype="multipart/form-data" class="card p-4 shadow-sm">

    <div class="mb-3">
        <label class="form-label">Naziv inovacije</label>
        <input class="form-control" name="title" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Opis</label>
        <textarea class="form-control" name="description" rows="4" required></textarea>
    </div>

    <div class="mb-3">
        <label class="form-label">Kategorija</label>
        <input class="form-control" name="category" placeholder="AI, IoT, Robotika..." required>
    </div>

    <div class="mb-3">
        <label class="form-label">Slika (JPG/PNG, max 2MB)</label>
        <input class="form-control" type="file" name="image" required>
    </div>

    <div class="mb-3">
        <label class="form-label">PDF prezentacija (max 5MB)</label>
        <input class="form-control" type="file" name="pdf" required>
    </div>

    <button class="btn btn-success w-100">Dodaj inovaciju</button>

</form>

<?php include "../includes/footer.php"; ?>