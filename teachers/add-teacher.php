<?php 
include "../header.php";
include "../config.php";

$errors = [];  

if (isset($_POST['submit_teacher'])) {

    $teacher_code = trim($_POST['teacher_code']);
    $first_name = trim($_POST['first_name']);
    $last_name  = trim($_POST['last_name']);
    $email      = trim($_POST['email']);
    $phone      = trim($_POST['phone']);
    $dob        = trim($_POST['dob']);
    $gender     = trim($_POST['gender']);
    $status     = trim($_POST['status']);
    $address    = trim($_POST['address']);
    $qualification = trim($_POST['qualification']);
    $experience    = trim($_POST['experience']);
    $experience    = trim($_POST['experience']);
    $salary        = trim($_POST['salary']);
    $password      = trim($_POST['password']); // New Password Field

    // VALIDATION
    if ($teacher_code == "") $errors[] = "Teacher Code is required.";
    if ($first_name == "") $errors[] = "First name is required.";
    if ($last_name == "") $errors[] = "Last name is required.";
    if ($password == "") $errors[] = "Password is required.";

    if ($email != "" && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    }

    if ($phone != "" && !preg_match("/^[0-9+\- ]+$/", $phone)) {
        $errors[] = "Invalid phone number.";
    }

    if ($dob != "" && strtotime($dob) > time()) {
        $errors[] = "DOB cannot be in the future.";
    }

    // PHOTO VALIDATION
    $photo_name = null;

    if (!empty($_FILES['photo']['name'])) {
        $allowed_types = ["image/jpeg", "image/png"];
        $max_size = 2 * 1024 * 1024;

        if (!in_array($_FILES['photo']['type'], $allowed_types)) {
            $errors[] = "Photo must be JPG or PNG.";
        }

        if ($_FILES['photo']['size'] > $max_size) {
            $errors[] = "Photo size cannot exceed 2MB.";
        }
    }

    // Show Errors
    if (!empty($errors)) {
        echo "<div class='alert alert-danger'>";
        foreach ($errors as $e) echo "• $e <br>";
        echo "</div>";
    } 
    else {

        // UPLOAD PHOTO
        if (!empty($_FILES['photo']['name'])) {

            $folder = "../uploads/teachers/";
            if (!file_exists($folder)) mkdir($folder, 0777, true);

            $photo_name = time() . "_" . basename($_FILES['photo']['name']);
            move_uploaded_file($_FILES['photo']['tmp_name'], $folder . $photo_name);
        }

        // INSERT QUERY (FINAL FIXED)
        $stmt = $conn->prepare("
            INSERT INTO teachers 
            (teacher_code, first_name, last_name, email, phone, dob, gender, status, address, qualification, experience, salary, photo, password)
            VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)
        ");

        $hashed_password = password_hash($password, PASSWORD_DEFAULT);

        $stmt->bind_param(
            "ssssssssssisss",
            $teacher_code,
            $first_name,
            $last_name,
            $email,
            $phone,
            $dob,
            $gender,
            $status,
            $address,
            $qualification,
            $experience,
            $salary,
            $photo_name,
            $hashed_password
        );

        if ($stmt->execute()) {
            echo "<script>window.location.href='index.php';</script>";
            exit;
        } else {
            echo "<div class='alert alert-danger'>Error: " . $stmt->error . "</div>";
        }
    }
}
?>

<!-- HTML STARTS -->

<div id="layoutSidenav">
    <?php include "../sidebar.php"; ?>

    <div id="layoutSidenav_content">
        <main>
            <div class="container-fluid px-4">

                <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
                    <div>
                        <h1 class="fw-bold text-primary">➕ Add New Teacher</h1>
                        <p class="text-muted mb-0">Fill the form below to add a new teacher.</p>
                    </div>

                    <a href="index.php" class="btn btn-outline-primary">
                        <i class="fas fa-arrow-left me-2"></i>Back to Teacher
                    </a>
                </div>

                <ol class="breadcrumb mb-4">
                    <li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li>
                    <li class="breadcrumb-item"><a href="index.php">Teachers</a></li>
                    <li class="breadcrumb-item active">Add Teacher</li>
                </ol>

                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-primary text-white py-3">
                        <h5 class="mb-0"><i class="fas fa-chalkboard-teacher me-2"></i>Teachers Details</h5>
                    </div>

                    <div class="card-body p-4">

                        <form method="post" action="" enctype="multipart/form-data">

                            <div class="row g-4">

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Teacher ID</label>
                                    <input type="text" class="form-control form-control-lg"  
                                           name="teacher_code" placeholder="e.g., T1" required>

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
                                    <input type="email" class="form-control form-control-lg" name="email">
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Password</label>
                                    <input type="password" class="form-control form-control-lg" name="password" required>
                                </div>

                                <div class="col-md-6">
                                    <label class="form-label fw-semibold">Phone</label>
                                    <input type="tel" class="form-control form-control-lg" name="phone">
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
                                    <select name="status" class="form-select form-select-lg" required>
                                        <option value="active" selected>Active</option>
                                        <option value="inactive">Inactive</option>
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Photo</label>
                                    <input type="file" class="form-control form-control-lg" name="photo">
                                </div>

                                <div class="col-12">
                                    <label class="form-label fw-semibold">Address</label>
                                    <textarea class="form-control form-control-lg" name="address" rows="3"></textarea>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Qualification</label>
                                    <input type="text" class="form-control form-control-lg" name="qualification">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Experience (Years)</label>
                                    <input type="number" class="form-control form-control-lg" name="experience">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label fw-semibold">Salary</label>
                                    <input type="number" class="form-control form-control-lg" name="salary">
                                </div>

                                <div class="col-12 d-flex justify-content-end pt-3">
                                    <button type="reset" class="btn btn-light btn-lg me-2">Reset</button>
                                    <button type="submit" name="submit_teacher" class="btn btn-primary btn-lg">Save Teacher</button>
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
