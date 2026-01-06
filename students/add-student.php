<?php include "../header.php";
include "../config.php";

// Auto-generate Student ID
$new_student_id = "GNE1001"; // Default start
$last_st_query = "SELECT student_id FROM students ORDER BY id DESC LIMIT 1";
$last_st_res = $conn->query($last_st_query);
if ($last_st_res->num_rows > 0) {
    $last_st_row = $last_st_res->fetch_assoc();
    $last_id_val = $last_st_row['student_id'];
    
    // Check if it matches expected format GNE...
    if (preg_match('/^GNE(\d+)$/', $last_id_val, $matches)) {
        $new_student_id = "GNE" . ($matches[1] + 1);
    }
}

$errors = [];  // store errors

if (isset($_POST['submit_student'])) {

    // ---- SANITIZE INPUTS ----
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

    // ------- VALIDATION ------- //

    // Required fields
    if ($student_id == "") $errors[] = "Student ID is required.";
    if ($class == "") $errors[] = "Class is required.";
    if ($first_name == "") $errors[] = "First name is required.";
    if ($last_name == "") $errors[] = "Last name is required.";

    // Email validation
    if ($email != "" && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    // Phone validation (numbers and + allowed)
    if ($phone != "" && !preg_match("/^[0-9+\- ]+$/", $phone)) {
        $errors[] = "Phone number contains invalid characters.";
    }

    // DOB validation (not future date)
    if ($dob != "") {
        if (strtotime($dob) > time()) {
            $errors[] = "Date of birth cannot be a future date.";
        }
    }

    // Gender validation
    if (!in_array($gender, ["male", "female", "other", ""])) {
        $errors[] = "Invalid gender selected.";
    }

    // Status validation
    if (!in_array($status, ["active", "inactive"])) {
        $errors[] = "Invalid status selected.";
    }

    // ------- IMAGE VALIDATION ------- //
    $photo_name = null;

    if (!empty($_FILES["photo"]["name"])) {

        $allowed_types = ["image/jpeg", "image/png", "image/jpg"];
        $max_size = 2 * 1024 * 1024; // 2MB

        if (!in_array($_FILES["photo"]["type"], $allowed_types)) {
            $errors[] = "Photo must be JPG or PNG only.";
        }

        if ($_FILES["photo"]["size"] > $max_size) {
            $errors[] = "Photo size cannot exceed 2MB.";
        }
    }

    // ---------- IF ERRORS, SHOW & STOP ----------
    if (!empty($errors)) {
        echo "<div class='alert alert-danger'><strong>Fix the following errors:</strong><br>";
        foreach ($errors as $err) {
            echo "• $err <br>";
        }
        echo "</div>";
        return; // STOP insert
    }

    // ---------- FILE UPLOAD ----------
    if (!empty($_FILES['photo']['name'])) {
        $targetDir = "../uploads/students/";
        if (!file_exists($targetDir)) mkdir($targetDir, 0777, true);

        $photoName = time() . "_" . basename($_FILES["photo"]["name"]);
        $targetFile = $targetDir . $photoName;

        if (move_uploaded_file($_FILES["photo"]["tmp_name"], $targetFile)) {
            $photo_name = $photoName;
        }
    }

    // ---------- INSERT INTO DATABASE ----------
    $stmt = $conn->prepare("
        INSERT INTO students 
        (student_id, class, first_name, last_name, email, phone, dob, gender, status, address, photo)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param(
        "sssssssssss",
        $student_id, $class, $first_name, $last_name, $email,
        $phone, $dob, $gender, $status, $address, $photo_name
    );

    if ($stmt->execute()) {
        echo "<script>
           
            window.location.href='index.php';
        </script>";
    } else {
        echo "<div class='alert alert-danger'>Insert Failed: " . $conn->error . "</div>";
    }

    $stmt->close();
}
?>

<div id="layoutSidenav">
    <?php include "../sidebar.php"; ?>

    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4">

                <!-- Page Header -->
                <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
                    <div>
                        <h1 class="fw-bold text-primary">➕ Add New Student</h1>
                        <p class="text-muted mb-0">Fill the form below to add a new student to the system.</p>
                    </div>

                    <a href="/GNE/students/index.php" 
                       class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left me-2"></i>Back to Students
                    </a>
                </div>

                <!-- Breadcrumb -->
                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="index.php">Students</a></li>
                    <li class="breadcrumb-item active">Add Student</li>
                </ol>

                <!-- Beautiful Form Card -->
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-primary text-white py-3">
                        <h5 class="mb-0"><i class="fas fa-user-graduate me-2"></i>Student Details</h5>
                    </div>

                    <div class="card-body p-4">
                        <form method="post" action="" enctype="multipart/form-data">

                            <div class="row g-4">

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Student ID</label>
                                    <input type="text" class="form-control form-control-lg bg-light" 
                                           name="student_id" value="<?= $new_student_id; ?>" readonly>
                                </div>

                               <div class="col-md-4">
                                <label class="form-label fw-semibold">Class </label>
                                <select name="class" class="form-select form-select-lg" required>
                                    <option value="" selected>Select Class</option>

                                    <?php
                                    $selectedClass = '';
                                      $qryy = "SELECT * FROM classes";
                                        $resultt = $conn->query($qryy);

                                        while ($row = $resultt->fetch_assoc()) {
            $selected = '';
            $disabled = '';

            if ($row['teacher_code'] == $_SESSION['user_id']) {
                $selected = 'selected';
            } else {
                if($_SESSION['role'] == 'admin')
                $disabled = '';
            else{
                $disabled = 'disabled';
            }
            }

            echo '<option tid="'.$row['teacher_code'].'" value="'.$row['id'].'" '.$selected.' '.$disabled.'>'
                .$row['class_name'].
                '</option>';


                                              }

                                            ?>

                                            
                                </select>
                            </div>


                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Date of Birth</label>
                                    <input type="date" class="form-control form-control-lg" name="dob">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">First Name</label>
                                    <input type="text" class="form-control form-control-lg" name="first_name" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Last Name</label>
                                    <input type="text" class="form-control form-control-lg" name="last_name" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Email</label>
                                    <input type="email" class="form-control form-control-lg" 
                                           name="email" placeholder="student@example.com">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Phone</label>
                                    <input type="tel" class="form-control form-control-lg" 
                                           name="phone" placeholder="+1 555 0123">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Gender</label>
                                    <select name="gender" class="form-select form-select-lg">
                                        <option value="" selected>Select Gender</option>
                                        <option value="male">Male</option>
                                        <option value="female">Female</option>
                                        <option value="other">Other</option>
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Status</label>
                                    <select name="status" class="form-select form-select-lg">
                                        <option value="active" selected>Active</option>
                                        <option value="inactive">Inactive</option>
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Photo</label>
                                    <input type="file" class="form-control form-control-lg" 
                                           name="photo" accept="image/*">
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-semibold">Address</label>
                                    <textarea class="form-control form-control-lg" 
                                              name="address" rows="3"></textarea>
                                </div>

                                <!-- Buttons -->
                                <div class="col-12 d-flex justify-content-end pt-3">
                                    <button type="reset" class="btn btn-light btn-lg me-2">
                                        <i class="fas fa-redo me-1"></i> Reset
                                    </button>

                                    <button type="submit" name="submit_student" class="btn btn-primary btn-lg">
                                        <i class="fas fa-save me-2"></i>Save Student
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
