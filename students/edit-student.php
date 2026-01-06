<?php 
include "../header.php";
include "../config.php";

if (!isset($_GET['id']) || empty($_GET['id'])) {
    echo "<script>window.location.href='index.php';</script>";
    exit;
}

$id = $_GET['id'];
$student = null;

if (isset($_SESSION['role']) && $_SESSION['role'] == 'teacher') {
    $teacher_code = $_SESSION['user_id'];
    $stmt = $conn->prepare("
        SELECT s.* 
        FROM students s
        JOIN classes c ON s.class = c.id
        WHERE s.id = ? AND c.teacher_code = ?
    ");
    $stmt->bind_param("is", $id, $teacher_code);
} else {
    $stmt = $conn->prepare("SELECT * FROM students WHERE id = ?");
    $stmt->bind_param("i", $id);
}

$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows == 0) {
    echo "<div class='container mt-5'><div class='alert alert-danger'>Student not found or access denied.</div></div>";
    include "../footer.php";
    exit;
}

$stu = $result->fetch_assoc();

// ---------- UPDATE CODE ----------
if (isset($_POST['update_student'])) {

    $student_id = trim($_POST['student_id']);
    $class      = trim($_POST['class']);
    $first_name = trim($_POST['first_name']);
    $last_name  = trim($_POST['last_name']);
    $email      = trim($_POST['email']);
    $phone      = trim($_POST['phone']);
    $dob        = trim($_POST['dob']);
    $gender     = trim($_POST['gender']);
    $status     = trim($_POST['status']);
    $address    = trim($_POST['address']);
    $photo      = $stu['photo']; // Default to existing photo

    // Upload new image if added (similar to teacher)
    if (!empty($_FILES['photo']['name'])) {
        $img_name = time() . "_" . $_FILES['photo']['name'];
        $target = "../uploads/students/" . $img_name; // Assume students folder

        if (move_uploaded_file($_FILES['photo']['tmp_name'], $target)) {
            $photo = $img_name;
        }
    }

    // Update query using Prepared Statement (added photo)
    $stmt_update = $conn->prepare("UPDATE students SET
                student_id=?,
                class=?,
                first_name=?,
                last_name=?,
                email=?,
                phone=?,
                dob=?,
                gender=?,
                status=?,
                address=?,
                photo=?
            WHERE id=?");
    
    $stmt_update->bind_param("sssssssssssi", 
        $student_id, $class, $first_name, $last_name, $email, 
        $phone, $dob, $gender, $status, $address, $photo, $id
    );

    if ($stmt_update->execute()) {
        echo "<script>alert('Updated Successfully!'); window.location='index.php';</script>";
    } else {
        echo "<div class='alert alert-danger'>Update Failed: " . $stmt_update->error . "</div>";
    }
}
?>

<div id="layoutSidenav">
<?php include "../sidebar.php"; ?>

<div id="layoutSidenav_content">
<main>
<div class="container-fluid px-4">

<div class="d-flex justify-content-between align-items-center mt-4 mb-4">
    <h1 class="text-primary fw-bold">✏ Edit Student</h1>
    <a href="index.php" class="btn btn-outline-primary">
        <i class="fas fa-arrow-left me-2"></i>Back to List
    </a>
</div>

<div class="card shadow-sm mt-4">
<div class="card-header bg-primary text-white">
    <h5 class="mb-0">Update Student Details</h5>
</div>

<div class="card-body p-4">

<form method="post" action="" enctype="multipart/form-data"> <!-- Added enctype for file upload -->

<div class="row g-4">

    <div class="col-md-4">
        <label class="form-label fw-semibold">Student ID</label>
        <input type="text" class="form-control form-control-lg"
        name="student_id" value="<?php echo htmlspecialchars($stu['student_id']); ?>" required>
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold">Class</label>
        <select name="class" class="form-select form-select-lg" required>
            <option value="">Select Class</option>
            <?php
            // Fetch Classes based on Role
            if (isset($_SESSION['role']) && $_SESSION['role'] == 'teacher') {
                $t_id = $_SESSION['user_id'];
                $c_stmt = $conn->prepare("SELECT * FROM classes WHERE teacher_code = ?");
                $c_stmt->bind_param("s", $t_id);
                $c_stmt->execute();
                $classes = $c_stmt->get_result();
            } else {
                $classes = $conn->query("SELECT * FROM classes");
            }

            while ($row = $classes->fetch_assoc()) {
                $selected = ($row['id'] == $stu['class']) ? "selected" : "";
                echo "<option value='{$row['id']}' $selected>{$row['class_name']}</option>";
            }
            ?>
        </select>
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold">Date of Birth</label>
        <input type="date" class="form-control form-control-lg"
        name="dob" value="<?php echo $stu['dob']; ?>">
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">First Name</label>
        <input type="text" class="form-control form-control-lg"
        name="first_name" value="<?php echo htmlspecialchars($stu['first_name']); ?>" required>
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Last Name</label>
        <input type="text" class="form-control form-control-lg"
        name="last_name" value="<?php echo htmlspecialchars($stu['last_name']); ?>" required>
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Email</label>
        <input type="email" class="form-control form-control-lg"
        name="email" value="<?php echo htmlspecialchars($stu['email']); ?>">
    </div>

    <div class="col-md-6">
        <label class="form-label fw-semibold">Phone</label>
        <input type="tel" class="form-control form-control-lg"
        name="phone" value="<?php echo htmlspecialchars($stu['phone']); ?>">
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold">Gender</label>
        <select name="gender" class="form-select form-select-lg">
            <option value="male"   <?php if($stu['gender']=="male") echo "selected"; ?>>Male</option>
            <option value="female" <?php if($stu['gender']=="female") echo "selected"; ?>>Female</option>
            <option value="other"  <?php if($stu['gender']=="other") echo "selected"; ?>>Other</option>
        </select>
    </div>

    <div class="col-md-4">
        <label class="form-label fw-semibold">Status</label>
        <select name="status" class="form-select form-select-lg">
            <option value="active"   <?php if($stu['status']=="active") echo "selected"; ?>>Active</option>
            <option value="inactive" <?php if($stu['status']=="inactive") echo "selected"; ?>>Inactive</option>
        </select>
    </div>

    <!-- Photo Section (Added like teacher code, in the same row) -->
    <div class="col-md-4">
        <label class="form-label fw-semibold">Photo</label>
        <input type="file" class="form-control form-control-lg mb-2" name="photo" accept="image/*">
        <?php if (!empty($stu['photo'])) { ?>
            <img src="../uploads/students/<?php echo htmlspecialchars($stu['photo']); ?>" 
                 alt="Current Photo" class="img-thumbnail" style="width:70px; height:70px; border-radius:50%; display: block;">
        <?php } else { ?>
            <p class="text-muted small">No photo uploaded yet.</p>
        <?php } ?>
    </div>

    <div class="col-12">
        <label class="form-label fw-semibold">Address</label>
        <textarea class="form-control form-control-lg" name="address" rows="3"><?php echo htmlspecialchars($stu['address']); ?></textarea>
    </div>

    <div class="col-12 d-flex justify-content-end">
        <button type="submit" name="update_student" class="btn btn-primary btn-lg">
            <i class="fas fa-save me-2"></i>Update Student
        </button>
    </div>

</div>

</form>

</div>
</div>

</div>
</main>
 <?php include "../footer.php"; ?>
</div>
</div>