<?php
include "../header.php";
include "../config.php";

// FORM SUBMIT
if (isset($_POST['add_contact'])) {

    $name    = $_POST['name'];
    $email   = $_POST['email'];
    $subject = $_POST['subject'];
    $message = $_POST['message'];

    $sql = "INSERT INTO contact_messages (name, email, subject, message)
            VALUES ('$name', '$email', '$subject', '$message')";

    if ($conn->query($sql)) {
        echo "<script>alert('Message Saved Successfully!'); window.location='index.php';</script>";
    } else {
        echo "<div class='alert alert-danger'>Error Saving Message!</div>";
    }
}
?>

<!-- DASHBOARD LAYOUT -->
<div id="layoutSidenav">

<?php include "../sidebar.php"; ?>

<div id="layoutSidenav_content">
<main>
    <div class="container-fluid px-4">

        <!-- PAGE INFO -->
        <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
            <h1 class="fw-bold text-primary"> ➕ Add Contact Messages</h1>

            <a href="index.php" class="btn btn-outline-primary">
                <i class="fas fa-arrow-left me-2"></i> Back to Contact Messages
            </a>
        </div>

        <!-- BREADCRUMB -->
        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li>
            <li class="breadcrumb-item active">Contact Form</li>
        </ol>

        <!-- CARD -->
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0"><i class="fas fa-envelope me-2"></i>Contact Details</h5>
            </div>

            <div class="card-body p-4">

                <form method="post" action="">
                    <div class="row g-4">

                        <!-- Name -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Your Name</label>
                            <input type="text" name="name" class="form-control form-control-lg"
                                   placeholder="Enter your name" required>
                        </div>

                        <!-- Email -->
                        <div class="col-md-6">
                            <label class="form-label fw-semibold">Your Email</label>
                            <input type="email" name="email" class="form-control form-control-lg"
                                   placeholder="Enter your email" required>
                        </div>

                        <!-- Subject -->
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Subject</label>
                            <input type="text" name="subject" class="form-control form-control-lg"
                                   placeholder="Enter subject" required>
                        </div>

                        <!-- Message -->
                        <div class="col-md-12">
                            <label class="form-label fw-semibold">Message</label>
                            <textarea name="message" class="form-control form-control-lg"
                                      rows="5" placeholder="Write your message..." required></textarea>
                        </div>

                    </div>

                    <div class="mt-4 text-end">
                        <button type="submit" name="add_contact" class="btn btn-primary btn-lg px-4">
                            Save Message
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
