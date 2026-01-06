<?php 
include "../header.php";
include "../config.php";

$errors = [];

if(isset($_POST['save'])){

    $text        = trim($_POST['banner_text']);
    $description = trim($_POST['banner_description']);
    $btn_text    = trim($_POST['button_text']);
    $btn_click   = trim($_POST['button_click']);
    $img         = "";

    // Validation
    if ($text == "")        $errors[] = "Banner Text is required.";
    if ($description == "") $errors[] = "Banner Description is required.";
    if ($btn_text == "")    $errors[] = "Button Text is required.";
    if ($btn_click == "")   $errors[] = "Button Click URL is required.";

    // Image validation
    if(!empty($_FILES['banner_image']['name'])) {

        $allowed = ["image/jpeg", "image/png", "image/jpg"];
        $max_size = 3 * 1024 * 1024;

        if(!in_array($_FILES['banner_image']['type'], $allowed)){
            $errors[] = "Only JPG or PNG images allowed.";
        }

        if($_FILES['banner_image']['size'] > $max_size){
            $errors[] = "Image size cannot exceed 3MB.";
        }
    }

    // If errors
    if(!empty($errors)){
        echo "<div class='alert alert-danger'>";
        echo "<h5>Fix the following errors:</h5>";
        foreach($errors as $e){ echo "• $e<br>"; }
        echo "</div>";
    } 
    else {

        // Image Upload
        if(!empty($_FILES['banner_image']['name'])){
            $img = time() . "_" . $_FILES['banner_image']['name'];
            $tmp = $_FILES['banner_image']['tmp_name'];

            if(!file_exists("../uploads/banner/")){
                mkdir("../uploads/banner/", 0777, true);
            }

            move_uploaded_file($tmp, "../uploads/banner/".$img);
        }

        // INSERT QUERY
        $stmt = $conn->prepare("
            INSERT INTO banner 
            (banner_text, banner_description, button_text, button_click, banner_image)
            VALUES (?, ?, ?, ?, ?)
        ");

        $stmt->bind_param("sssss", $text, $description, $btn_text, $btn_click, $img);

        if($stmt->execute()){
            echo "<script>
                    alert('Banner Added Successfully');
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
            <h1 class="fw-bold text-primary"> Add Banner</h1>

            <a href="index.php" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>

        <!-- Card -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="fas fa-image me-2"></i> Banner Details
                </h5>
            </div>

            <div class="card-body p-4">
                <form method="POST" enctype="multipart/form-data">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Banner Text</label>
                        <input type="text" name="banner_text" 
                               class="form-control form-control-lg"
                               placeholder="Enter Banner Heading" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Banner Description</label>
                        <textarea name="banner_description" 
                                  class="form-control form-control-lg" 
                                  rows="6" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Button Text</label>
                        <input type="text" name="button_text"
                               class="form-control form-control-lg"
                               placeholder="Example: Learn More" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Button Click URL</label>
                        <input type="text" name="button_click"
                               class="form-control form-control-lg"
                               placeholder="Example: contact.php" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Banner Image</label>
                        <input type="file" name="banner_image" 
                               class="form-control form-control-lg" required>
                    </div>

                    <div class="text-end">
                        <button type="submit" name="save" class="btn btn-primary btn-lg">
                            <i class="fas fa-save me-2"></i> Save Banner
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
