<?php 
include "../header.php";
include "../config.php";

$id = intval($_GET['id']);
$errors = [];

// ===== Fetch Existing Banner =====
$q = $conn->query("SELECT * FROM banner WHERE id='$id'");
$data = $q->fetch_assoc();

if(!$data){
    die("<div class='alert alert-danger'>Record Not Found!</div>");
}

// ===== Update Code =====
if(isset($_POST['update'])){

    $text        = trim($_POST['banner_text']);
    $description = trim($_POST['banner_description']);
    $btn_text    = trim($_POST['button_text']);
    $btn_click   = trim($_POST['button_click']);
    $img         = $data['banner_image'];

    // ===== Validation =====
    if ($text == "")        $errors[] = "Banner Text is required.";
    if ($description == "") $errors[] = "Banner Description is required.";
    if ($btn_text == "")    $errors[] = "Button Text is required.";
    if ($btn_click == "")   $errors[] = "Button Click URL is required.";

    // Image validation
    if (!empty($_FILES['banner_image']['name'])) {

        $allowed = ["image/jpeg", "image/png", "image/jpg"];
        $max_size = 3 * 1024 * 1024;

        if(!in_array($_FILES['banner_image']['type'], $allowed)){
            $errors[] = "Only JPG or PNG allowed.";
        }

        if($_FILES['banner_image']['size'] > $max_size){
            $errors[] = "Image size must be under 3MB.";
        }
    }

    // ===== Error Show =====
    if(!empty($errors)){
        echo "<div class='alert alert-danger'>";
        foreach($errors as $e){ echo "• $e<br>"; }
        echo "</div>";
    } else {

        // ===== Upload New Image =====
        if(!empty($_FILES['banner_image']['name'])){

            $newImg = time() . "_" . basename($_FILES['banner_image']['name']);
            $tmp = $_FILES['banner_image']['tmp_name'];

            if(!file_exists("../uploads/banner/")){
                mkdir("../uploads/banner/", 0777, true);
            }

            // delete old image
            if($img != "" && file_exists("../uploads/banner/".$img)){
                unlink("../uploads/banner/".$img);
            }

            move_uploaded_file($tmp, "../uploads/banner/".$newImg);
            $img = $newImg;
        }

        // ===== Update Query =====
        $stmt = $conn->prepare("
            UPDATE banner 
            SET banner_text=?, banner_description=?, button_text=?, button_click=?, banner_image=?
            WHERE id=?
        ");

        $stmt->bind_param("sssssi", $text, $description, $btn_text, $btn_click, $img, $id);

        if($stmt->execute()){
            echo "<script>
                    alert('Banner Updated Successfully');
                    window.location='index.php';
                  </script>";
        }
        else {
            echo "<div class='alert alert-danger'>Update Failed: ".$conn->error."</div>";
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
            <h1 class="fw-bold text-primary">✏️ Edit Home Banner</h1>

            <a href="index.php" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>

        <!-- Edit Card -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Edit Banner</h5>
            </div>

            <div class="card-body p-4">

                <form method="POST" enctype="multipart/form-data">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Banner Text</label>
                        <input type="text" name="banner_text" 
                               value="<?= $data['banner_text']; ?>"
                               class="form-control form-control-lg" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Banner Description</label>
                        <textarea name="banner_description" 
                                  class="form-control form-control-lg" 
                                  rows="6"><?= $data['banner_description']; ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Button Text</label>
                        <input type="text" name="button_text" 
                               value="<?= $data['button_text']; ?>"
                               class="form-control form-control-lg" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Button Click URL</label>
                        <input type="text" name="button_click" 
                               value="<?= $data['button_click']; ?>"
                               class="form-control form-control-lg" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Banner Image</label>
                        <input type="file" name="banner_image" 
                               class="form-control form-control-lg">

                        <label class="mt-3 fw-semibold">Current Image:</label>
                        <?php if($data['banner_image'] && file_exists("../uploads/banner/".$data['banner_image'])) { ?>
                            
                            <img src="../uploads/banner/<?= $data['banner_image']; ?>" 
                                 class="img-fluid mt-2 w-100" 
                                 style="max-height:350px; object-fit:cover;">
                        
                        <?php } else { ?>
                            
                            <img src="../assets/img/placeholder.png" 
                                 class="img-fluid mt-2 w-100" 
                                 style="max-height:350px; object-fit:cover;">
                        
                        <?php } ?>
                    </div>

                    <div class="text-end">
                        <button type="submit" name="update" class="btn btn-primary btn-lg">
                            <i class="fas fa-save me-2"></i> Update Banner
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
