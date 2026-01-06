<?php 
include "../header.php";
include "../config.php";

$errors = [];

if(isset($_POST['save'])){

    $title        = trim($_POST['title']);
    $category     = trim($_POST['category']);
    $price        = trim($_POST['price']);
    $description  = trim($_POST['description']);
    $trainer_name = trim($_POST['trainer_name']);
    $course_image = "";
    $trainer_image = "";

    // Validation
    if ($title == "")        $errors[] = "Course Title is required.";
    if ($category == "")     $errors[] = "Category is required.";
    if ($price == "")        $errors[] = "Price is required.";
    if ($description == "")  $errors[] = "Description is required.";
    if ($trainer_name == "") $errors[] = "Trainer Name is required.";

    // Course Image Validation
    if(!empty($_FILES['course_image']['name'])) {

        $allowed = ["image/jpeg", "image/png", "image/jpg"];
        $max_size = 3 * 1024 * 1024;

        if(!in_array($_FILES['course_image']['type'], $allowed)){
            $errors[] = "Only JPG or PNG images allowed for course.";
        }

        if($_FILES['course_image']['size'] > $max_size){
            $errors[] = "Course image size cannot exceed 3MB.";
        }
    } else {
        $errors[] = "Course image is required.";
    }

    // Trainer Image Validation
    if(!empty($_FILES['trainer_image']['name'])) {

        $allowed = ["image/jpeg", "image/png", "image/jpg"];
        $max_size = 3 * 1024 * 1024;

        if(!in_array($_FILES['trainer_image']['type'], $allowed)){
            $errors[] = "Only JPG or PNG images allowed for trainer.";
        }

        if($_FILES['trainer_image']['size'] > $max_size){
            $errors[] = "Trainer image size cannot exceed 3MB.";
        }
    } else {
        $errors[] = "Trainer image is required.";
    }

    // If errors
    if(!empty($errors)){
        echo "<div class='alert alert-danger'>";
        echo "<h5>Fix the following errors:</h5>";
        foreach($errors as $e){ echo "• $e<br>"; }
        echo "</div>";
    } 
    else {

        // Upload Course Image
        if(!empty($_FILES['course_image']['name'])){
            $course_image = time() . "_" . $_FILES['course_image']['name'];
            $tmp = $_FILES['course_image']['tmp_name'];

            if(!file_exists("../uploads/course/")){
                mkdir("../uploads/course/", 0777, true);
            }

            move_uploaded_file($tmp, "../uploads/course/".$course_image);
        }

        // Upload Trainer Image
        if(!empty($_FILES['trainer_image']['name'])){
            $trainer_image = time() . "_" . $_FILES['trainer_image']['name'];
            $tmp = $_FILES['trainer_image']['tmp_name'];

            if(!file_exists("../uploads/trainer/")){
                mkdir("../uploads/trainer/", 0777, true);
            }

            move_uploaded_file($tmp, "../uploads/trainer/".$trainer_image);
        }

        // INSERT QUERY
        $stmt = $conn->prepare("
            INSERT INTO courses 
            (title, category, price, description, course_image, trainer_name, trainer_image)
            VALUES (?, ?, ?, ?, ?, ?, ?)
        ");

        $stmt->bind_param("ssissss", $title, $category, $price, $description, $course_image, $trainer_name, $trainer_image);

        if($stmt->execute()){
            echo "<script>
                    alert('Course Added Successfully');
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
            <h1 class="fw-bold text-primary"> Add Course</h1>

            <a href="index.php" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left"></i> Back
            </a>
        </div>

        <!-- Card -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="fas fa-book me-2"></i> Course Details
                </h5>
            </div>

            <div class="card-body p-4">
                <form method="POST" enctype="multipart/form-data">

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Course Title</label>
                        <input type="text" name="title" class="form-control form-control-lg" placeholder="Enter Course Title" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Category</label>
                        <input type="text" name="category" class="form-control form-control-lg" placeholder="Example: Web Development" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Price</label>
                        <input type="text" name="price" class="form-control form-control-lg" placeholder="Enter Price" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Description</label>
                        <textarea name="description" class="form-control form-control-lg" rows="6" required></textarea>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Course Image</label>
                        <input type="file" name="course_image" class="form-control form-control-lg" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Trainer Name</label>
                        <input type="text" name="trainer_name" class="form-control form-control-lg" placeholder="Trainer Name" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Trainer Image</label>
                        <input type="file" name="trainer_image" class="form-control form-control-lg" required>
                    </div>

                    <div class="text-end">
                        <button type="submit" name="save" class="btn btn-primary btn-lg">
                            <i class="fas fa-save me-2"></i> Save Course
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
