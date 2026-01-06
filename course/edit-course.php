<?php 
include "../header.php";
include "../config.php";

$id = intval($_GET['id']);
$errors = [];

// ===== Fetch Existing Course =====
$q = $conn->query("SELECT * FROM courses WHERE id='$id'");
$data = $q->fetch_assoc();

if(!$data){
    die("<div class='alert alert-danger'>Record Not Found!</div>");
}

// ===== Update Code =====
if(isset($_POST['update'])){

    $title        = trim($_POST['title']);
    $category     = trim($_POST['category']);
    $price        = trim($_POST['price']);
    $description  = trim($_POST['description']);
    $trainer_name = trim($_POST['trainer_name']);
    $course_image = $data['course_image'];
    $trainer_image = $data['trainer_image'];

    // ===== Validation =====
    if ($title == "")        $errors[] = "Course Title is required.";
    if ($category == "")     $errors[] = "Category is required.";
    if ($price == "")        $errors[] = "Price is required.";
    if ($description == "")  $errors[] = "Description is required.";
    if ($trainer_name == "") $errors[] = "Trainer Name is required.";

    // Course Image validation
    if (!empty($_FILES['course_image']['name'])) {

        $allowed = ["image/jpeg", "image/png", "image/jpg"];
        $max_size = 3 * 1024 * 1024;

        if(!in_array($_FILES['course_image']['type'], $allowed)){
            $errors[] = "Only JPG or PNG allowed for course image.";
        }

        if($_FILES['course_image']['size'] > $max_size){
            $errors[] = "Course image size must be under 3MB.";
        }
    }

    // Trainer Image validation
    if (!empty($_FILES['trainer_image']['name'])) {

        $allowed = ["image/jpeg", "image/png", "image/jpg"];
        $max_size = 3 * 1024 * 1024;

        if(!in_array($_FILES['trainer_image']['type'], $allowed)){
            $errors[] = "Only JPG or PNG allowed for trainer image.";
        }

        if($_FILES['trainer_image']['size'] > $max_size){
            $errors[] = "Trainer image size must be under 3MB.";
        }
    }

    // ===== Error Show =====
    if(!empty($errors)){
        echo "<div class='alert alert-danger'>";
        foreach($errors as $e){ echo "• $e<br>"; }
        echo "</div>";
    } else {

        // ===== Upload New Course Image =====
        if(!empty($_FILES['course_image']['name'])){
            $newCourseImg = time() . "_" . basename($_FILES['course_image']['name']);
            $tmp = $_FILES['course_image']['tmp_name'];

            if(!file_exists("../uploads/course/")){
                mkdir("../uploads/course/", 0777, true);
            }

            // delete old image
            if($course_image != "" && file_exists("../uploads/course/".$course_image)){
                unlink("../uploads/course/".$course_image);
            }

            move_uploaded_file($tmp, "../uploads/course/".$newCourseImg);
            $course_image = $newCourseImg;
        }

        // ===== Upload New Trainer Image =====
        if(!empty($_FILES['trainer_image']['name'])){
            $newTrainerImg = time() . "_" . basename($_FILES['trainer_image']['name']);
            $tmp = $_FILES['trainer_image']['tmp_name'];

            if(!file_exists("../uploads/trainer/")){
                mkdir("../uploads/trainer/", 0777, true);
            }

            // delete old image
            if($trainer_image != "" && file_exists("../uploads/trainer/".$trainer_image)){
                unlink("../uploads/trainer/".$trainer_image);
            }

            move_uploaded_file($tmp, "../uploads/trainer/".$newTrainerImg);
            $trainer_image = $newTrainerImg;
        }

        // ===== Update Query =====
        $stmt = $conn->prepare("
            UPDATE courses 
            SET title=?, category=?, price=?, description=?, course_image=?, trainer_name=?, trainer_image=?
            WHERE id=?
        ");

        $stmt->bind_param("ssissssi", $title, $category, $price, $description, $course_image, $trainer_name, $trainer_image, $id);

        if($stmt->execute()){
            echo "<script>
                    alert('Course Updated Successfully');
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
            <h1 class="fw-bold text-primary">✏️ Edit Course</h1>

            <a href="index.php" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>

        <!-- Edit Card -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-edit me-2"></i>Edit Course</h5>
            </div>

            <div class="card-body p-4">

                <form method="POST" enctype="multipart/form-data">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Course Title</label>
                        <input type="text" name="title" value="<?= $data['title']; ?>"
                               class="form-control form-control-lg" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Category</label>
                        <input type="text" name="category" value="<?= $data['category']; ?>"
                               class="form-control form-control-lg" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Price</label>
                        <input type="text" name="price" value="<?= $data['price']; ?>"
                               class="form-control form-control-lg" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" class="form-control form-control-lg" rows="6"><?= $data['description']; ?></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Course Image</label>
                        <input type="file" name="course_image" class="form-control form-control-lg">

                        <label class="mt-3 fw-semibold">Current Image:</label>
                        <?php if($data['course_image'] && file_exists("../uploads/course/".$data['course_image'])) { ?>
                            <img src="../uploads/course/<?= $data['course_image']; ?>" 
                                 class="img-fluid mt-2 w-100" 
                                 style="max-height:350px; object-fit:cover;">
                        <?php } else { ?>
                            <img src="../assets/img/placeholder.png" 
                                 class="img-fluid mt-2 w-100" 
                                 style="max-height:350px; object-fit:cover;">
                        <?php } ?>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Trainer Name</label>
                        <input type="text" name="trainer_name" value="<?= $data['trainer_name']; ?>" 
                               class="form-control form-control-lg" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Trainer Image</label>
                        <input type="file" name="trainer_image" class="form-control form-control-lg">

                        <label class="mt-3 fw-semibold">Current Image:</label>
                        <?php if($data['trainer_image'] && file_exists("../uploads/trainer/".$data['trainer_image'])) { ?>
                            <img src="../uploads/trainer/<?= $data['trainer_image']; ?>" 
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
                            <i class="fas fa-save me-2"></i> Update Course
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
