<?php 
include "../header.php";
include "../config.php";

$errors = [];

if(isset($_POST['save'])){

    $title = trim($_POST['page_title']);
    $desc  = trim($_POST['page_description']);
    $img   = "";

    // ===== Validation =====
    if ($title == "") $errors[] = "Page Title is required.";
    if ($desc == "")  $errors[] = "Page Description is required.";

    // ===== Image Validation =====
    if(!empty($_FILES['page_image']['name'])) {

        $allowed = ["image/jpeg", "image/png", "image/jpg"];
        $max_size = 3 * 1024 * 1024; // 3MB

        if(!in_array($_FILES['page_image']['type'], $allowed)){
            $errors[] = "Only JPG or PNG images allowed.";
        }

        if($_FILES['page_image']['size'] > $max_size){
            $errors[] = "Image size cannot exceed 3MB.";
        }
    }

    // ===== If errors, show and stop =====
    if(!empty($errors)){
        echo "<div class='alert alert-danger'>";
        echo "<h5>Fix the following errors:</h5>";
        foreach($errors as $e){ echo "• $e<br>"; }
        echo "</div>";
    } 
    else {

        // ===== Image Upload =====
        if(!empty($_FILES['page_image']['name'])){
            $img = time() . "_" . $_FILES['page_image']['name'];
            $tmp = $_FILES['page_image']['tmp_name'];

            if(!file_exists("../uploads/aboutus/")){
                mkdir("../uploads/aboutus/", 0777, true);
            }

            move_uploaded_file($tmp, "../uploads/aboutus/".$img);
        }

        // ===== Insert Query =====
        $stmt = $conn->prepare("
            INSERT INTO aboutus (page_title, page_description, page_image)
            VALUES (?, ?, ?)
        ");

        $stmt->bind_param("sss", $title, $desc, $img);

        if($stmt->execute()){
            echo "<script>
                    alert('About Us Added Successfully');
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
            <h1 class="fw-bold text-primary">➕ Add About Us Page</h1>

            <a href="index.php" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>

        <!-- Card -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Page Details</h5>
            </div>

            <div class="card-body p-4">
                <form method="POST" enctype="multipart/form-data">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Page Title</label>
                        <input type="text" name="page_title" 
                               class="form-control form-control-lg" 
                               placeholder="Enter Page Title" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Page Description</label>
                        <textarea name="page_description" 
                                  class="form-control form-control-lg" 
                                  rows="6" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Page Image</label>
                        <input type="file" name="page_image" 
                               class="form-control form-control-lg">
                    </div>

                    <div class="text-end">
                        <button type="submit" name="save" class="btn btn-primary btn-lg">
                            <i class="fas fa-save me-2"></i> Save Page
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
