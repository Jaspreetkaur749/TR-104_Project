<?php 
include "../header.php";
include "../config.php";

$id = intval($_GET['id']);
$errors = [];

// ========== Fetch Trainer ==========
$stmt = $conn->prepare("SELECT * FROM trainers WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$data = $res->fetch_assoc();
$stmt->close();

if(!$data){
    die("<div class='alert alert-danger'>Record Not Found!</div>");
}

// ========== Update ==========
if(isset($_POST['update'])){
    
    $name        = trim($_POST['trainer_name']);
    $category    = trim($_POST['trainer_category']);
    $description = trim($_POST['trainer_description']);
    $join_link   = trim($_POST['join_link']);
    $image       = $data['image'];

    // validations
    if ($name == "")        $errors[] = "Trainer name is required.";
    if ($category == "")    $errors[] = "Trainer category is required.";
    if ($description == "") $errors[] = "Trainer description is required.";
    if ($join_link == "")   $errors[] = "Join link is required.";

    // image validation
    if(!empty($_FILES['trainer_image']['name'])){
        $allowed = ["image/jpeg","image/png","image/jpg"];
        if(!in_array($_FILES['trainer_image']['type'],$allowed))
            $errors[] = "Only JPG and PNG allowed.";

        if($_FILES['trainer_image']['size'] > 3*1024*1024)
            $errors[] = "Image must be under 3MB.";
    }

    if(empty($errors)){

        // upload new image
        if(!empty($_FILES['trainer_image']['name'])){
            $newImg = time()."_".basename($_FILES['trainer_image']['name']);
            $tmp = $_FILES['trainer_image']['tmp_name'];

            if(!file_exists("../uploads/trainers/")){
                mkdir("../uploads/trainers/",0777,true);
            }

            // delete old image
            if($image != "" && file_exists("../uploads/trainers/".$image)){
                unlink("../uploads/trainers/".$image);
            }

            move_uploaded_file($tmp,"../uploads/trainers/".$newImg);
            $image = $newImg;
        }

        // update query
        $stmtUpdate = $conn->prepare("
            UPDATE trainers 
            SET name=?, category=?, description=?, join_link=?, image=? 
            WHERE id=?
        ");
        $stmtUpdate->bind_param("sssssi",
            $name, $category, $description, $join_link, $image, $id);

        if($stmtUpdate->execute()){
            echo "<script>
                alert('Trainer Updated Successfully');
                window.location='index.php';
            </script>";
        } else {
            echo "<div class='alert alert-danger'>Update Failed</div>";
        }
    }
}
?>

<div id="layoutSidenav">

<?php include "../sidebar.php"; ?>

<div id="layoutSidenav_content">

<main>
    <div class="container-fluid px-4">

        <h1 class="mt-4 mb-4 text-primary">Edit Trainer</h1>

        <div class="card shadow-sm">

            <div class="card-header bg-primary text-white">
                Edit Trainer
            </div>

            <div class="card-body">

                <?php if(!empty($errors)){ ?>
                    <div class="alert alert-danger">
                        <?php foreach($errors as $e) echo "• $e<br>"; ?>
                    </div>
                <?php } ?>

                <form method="POST" enctype="multipart/form-data">

                     

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Trainer Name</label>
                        <input type="text" name="trainer_name"
                            class="form-control form-control-lg"
                            value="<?php echo $data['name']; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Trainer Category</label>
                        <input type="text" name="trainer_category"
                            class="form-control form-control-lg"
                            value="<?php echo $data['category']; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Trainer Description</label>
                        <textarea name="trainer_description"
                                class="form-control form-control-lg"
                                rows="6" required><?php echo $data['description']; ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Join Link</label>
                        <input type="text" name="join_link"
                            class="form-control"
                            value="<?php echo $data['join_link']; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Trainer Image</label>
                        <input type="file" name="trainer_image" class="form-control form-control-lg">

                        <br>
                        <img src="../uploads/trainers/<?php echo $data['image']; ?>"
                            height="100" style="border-radius:10px;">
                    </div>

                    <div class="text-end">
                        <button type="submit" name="update" class="btn btn-primary btn-lg">
                            <i class="fas fa-save me-2"></i> Update Trainer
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
