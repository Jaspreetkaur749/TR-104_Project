<?php 
include "../header.php";
include "../config.php";

$id = intval($_GET['id']);
$errors = [];

// ===== Fetch Existing Data =====
$q = $conn->query("SELECT * FROM aboutus WHERE id='$id'");
$data = $q->fetch_assoc();

if(!$data){
    die("<div class='alert alert-danger'>Record Not Found!</div>");
}

// ===== Update Code =====
if(isset($_POST['update'])){

    $title = trim($_POST['page_title']);
    $desc  = trim($_POST['page_description']);
    $img   = $data['page_image'];

    // ===== Validation =====
    if ($title == "") $errors[] = "Page Title is required.";
    if ($desc == "")  $errors[] = "Page Description is required.";

    if (!empty($_FILES['page_image']['name'])) {

        $allowed = ["image/jpeg", "image/png", "image/jpg"];
        $max_size = 3 * 1024 * 1024;

        if(!in_array($_FILES['page_image']['type'], $allowed)){
            $errors[] = "Only JPG or PNG allowed.";
        }

        if($_FILES['page_image']['size'] > $max_size){
            $errors[] = "Image size must be under 3MB.";
        }
    }

    // ===== If errors show =====
    if(!empty($errors)){
        echo "<div class='alert alert-danger'>";
        foreach($errors as $e){ echo "• $e<br>"; }
        echo "</div>";
    } else {

        // ===== Upload new Image =====
        if(!empty($_FILES['page_image']['name'])){

            $newImg = time() . "_" . basename($_FILES['page_image']['name']);
            $tmp = $_FILES['page_image']['tmp_name'];

            if(!file_exists("../uploads/aboutus/")){
                mkdir("../uploads/aboutus/", 0777, true);
            }

            // delete old
            if($img != "" && file_exists("../uploads/aboutus/".$img)){
                unlink("../uploads/aboutus/".$img);
            }

            move_uploaded_file($tmp, "../uploads/aboutus/".$newImg);
            $img = $newImg;
        }

        // ===== Update Query =====
        $stmt = $conn->prepare("
            UPDATE aboutus 
            SET page_title=?, page_description=?, page_image=?
            WHERE id=?
        ");

        $stmt->bind_param("sssi", $title, $desc, $img, $id);

        if($stmt->execute()){
            echo "<script>
                    alert('Page Updated Successfully');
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
            <h1 class="fw-bold text-primary">✏️ Edit About Us Page</h1>

            <a href="index.php" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>

        <!-- Edit Card -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Edit Page</h5>
            </div>

            <div class="card-body p-4">

                <form method="POST" enctype="multipart/form-data">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Page Title</label>
                        <input type="text" name="page_title" 
                               value="<?= $data['page_title']; ?>"
                               class="form-control form-control-lg" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Page Description</label>
                        <textarea name="page_description" 
                                  class="form-control form-control-lg" 
                                  rows="6"><?= $data['page_description']; ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Page Image</label>
                        <input type="file" name="page_image" 
                               class="form-control form-control-lg">

                        <label class="mt-3 fw-semibold">Current Image:</label>
                        <?php if($data['page_image'] && file_exists("../uploads/aboutus/".$data['page_image'])) { ?>
                            <img src="../uploads/aboutus/<?= $data['page_image']; ?>" 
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
                            <i class="fas fa-save me-2"></i> Update Page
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
