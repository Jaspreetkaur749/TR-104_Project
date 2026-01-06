<?php 
include "../header.php";
include "../config.php";

$errors = [];

if(isset($_POST['save'])){

    $name        = trim($_POST['trainer_name']);
    $category    = trim($_POST['trainer_category']);
    $description = trim($_POST['trainer_description']);
    $join_link   = trim($_POST['join_link']);
    $img         = "";

    // Validation
    if ($name == "")        $errors[] = "Trainer Name is required.";
    if ($category == "")    $errors[] = "Trainer Category is required.";
    if ($description == "") $errors[] = "Trainer Description is required.";
    if ($join_link == "")   $errors[] = "Join Link is required.";

    // Image validation
    if(!empty($_FILES['trainer_image']['name'])) {

        $allowed = ["image/jpeg", "image/png", "image/jpg"];
        $max_size = 3 * 1024 * 1024;

        if(!in_array($_FILES['trainer_image']['type'], $allowed)){
            $errors[] = "Only JPG or PNG images allowed.";
        }

        if($_FILES['trainer_image']['size'] > $max_size){
            $errors[] = "Image size cannot exceed 3MB.";
        }
    } else {
        $errors[] = "Trainer Image is required.";
    }

    // If errors found -> show
    if(!empty($errors)){
        echo "<div class='alert alert-danger'>";
        echo "<h5>Fix the following errors:</h5>";
        foreach($errors as $e){ echo "• $e<br>"; }
        echo "</div>";
    } 
    else {

        // Image Upload
        if(!empty($_FILES['trainer_image']['name'])){
            $img = time() . "_" . $_FILES['trainer_image']['name'];
            $tmp = $_FILES['trainer_image']['tmp_name'];

            if(!file_exists("../uploads/trainers/")){
                mkdir("../uploads/trainers/", 0777, true);
            }

            move_uploaded_file($tmp, "../uploads/trainers/".$img);
        }

        // INSERT QUERY FIXED ✔
        $stmt = $conn->prepare("
            INSERT INTO trainers 
            (name, category, description, join_link, image)
            VALUES (?, ?, ?, ?, ?)
        ");

        // BIND 5 VALUES ✔
        $stmt->bind_param("sssss", $name, $category, $description, $join_link, $img);

        if($stmt->execute()){
            echo "<script>
                    alert('Trainer Added Successfully');
                    window.location='index.php';
                  </script>";
        } 
        else {
            echo "<div class='alert alert-danger'>Insert Failed: ".$conn->error."</div>";
        }
    }
}
?>

<div id="layoutSidenav">

<?php include "../sidebar.php"; ?>

<div id="layoutSidenav_content">

<main>
    <div class="container-fluid px-4">

        <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
            <h1 class="fw-bold text-primary"> Add Trainer</h1>

            <a href="index.php" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>

        <!-- Card -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="fas fa-user-tie me-2"></i> Trainer Details
                </h5>
            </div>

            <div class="card-body p-4">
                <form method="POST" enctype="multipart/form-data">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Trainer Name</label>
                        <input type="text" name="trainer_name" 
                               class="form-control form-control-lg"
                               placeholder="Enter Trainer Name" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Trainer Category</label>
                        <input type="text" name="trainer_category"
                               class="form-control form-control-lg"
                               placeholder="Example: Web Development" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Trainer Description</label>
                        <textarea name="trainer_description" 
                                  class="form-control form-control-lg" 
                                  rows="6" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Join Link</label>
                        <input type="text" name="join_link" class="form-control"
                               placeholder="Enter trainer meeting/class link" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Trainer Image</label>
                        <input type="file" name="trainer_image" 
                               class="form-control form-control-lg" required>
                    </div>

                    <div class="text-end">
                        <button type="submit" name="save" class="btn btn-primary btn-lg">
                            <i class="fas fa-save me-2"></i> Save Trainer
                        </button>
                    </div>

                </form>
            </div>
        </div>

    </div>
</main>

<?php include "../footer.php"; ?>

</div>
</div>
