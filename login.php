<?php
session_start();
include "config.php";

if (isset($_POST['login_btn'])) {

    $email = trim($_POST['email']);
    $password = trim($_POST['password']);

    if (empty($email) || empty($password)) {
        $_SESSION['error'] = "Email and Password are required.";
    } else {

        /* ================= ADMIN LOGIN ================= */
        $stmt = $conn->prepare("SELECT * FROM admins WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $res = $stmt->get_result();

        if ($res->num_rows > 0) {

            $admin = $res->fetch_assoc();
            if (password_verify($password, $admin['password'])) {

                $_SESSION['user_id'] = $admin['id'];
                $_SESSION['name'] = $admin['name'];
                $_SESSION['role'] = 'admin';

                header("Location: index.php");
                exit;
            } else {
                $_SESSION['error'] = "Invalid Admin Password";
            }

        } else {

            /* ================= TEACHER LOGIN ================= */
            $stmt = $conn->prepare("SELECT * FROM teachers WHERE email=? AND status='active'");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $res = $stmt->get_result();

            if ($res->num_rows > 0) {

                $teacher = $res->fetch_assoc();

                if (password_verify($password, $teacher['password'])) {

                    $_SESSION['user_id']   = $teacher['teacher_code'];
                    $_SESSION['name']      = $teacher['first_name']." ".$teacher['last_name'];
                    $_SESSION['role']      = 'teacher';
                    $_SESSION['branch_id'] = $teacher['branch_id'];
                    $_SESSION['class_id']  = $teacher['class_id'];

                    header("Location: teacher_dashboard.php");
                    exit;

                } else {
                    $_SESSION['error'] = "Invalid Teacher Password";
                }

            } else {
                $_SESSION['error'] = "User not found or inactive";
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<title>Login | GNE College</title>
<meta name="viewport" content="width=device-width, initial-scale=1">

<link href="css/styles.css" rel="stylesheet">
<script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js"></script>

<style>
/* ====== GLOBAL ====== */
body{
    margin:0;
    min-height:100vh;
    display:flex;
    align-items:center;
    justify-content:center;
    background: linear-gradient(135deg,#0d6efd,#6610f2);
    font-family: 'Segoe UI', Tahoma, sans-serif;
}

/* ====== CARD ====== */
.card{
    width:100%;
    max-width:420px;
    border-radius:18px;
    box-shadow:0 15px 35px rgba(0,0,0,.25);
    background:#fff;
    overflow:hidden;
}

.card-header{
    background:linear-gradient(135deg,#0d6efd,#6610f2);
    color:#fff;
    text-align:center;
    padding:25px;
}

.card-header h3{
    margin:0;
    font-weight:600;
}

.card-body{
    padding:30px;
}

/* ====== FORM ====== */
.form-control{
    border-radius:10px;
    padding:12px;
    font-size:15px;
}

.form-control:focus{
    border-color:#0d6efd;
    box-shadow:0 0 0 .15rem rgba(13,110,253,.25);
}

.btn-primary{
    width:100%;
    padding:12px;
    border:none;
    border-radius:10px;
    background:linear-gradient(135deg,#0d6efd,#6610f2);
    font-size:16px;
    font-weight:600;
}

.btn-primary:hover{
    opacity:.95;
}

/* ====== ALERT ====== */
.alert{
    border-radius:10px;
    font-size:14px;
}
</style>
</head>

<body>

<div class="card">
    <div class="card-header">
        <h3> Admin & Teacher Login</h3>
      
    </div>

    <div class="card-body">

        <?php
        if(isset($_SESSION['error'])){
            echo '<div class="alert alert-danger">'.$_SESSION['error'].'</div>';
            unset($_SESSION['error']);
        }
        ?>

        <form method="POST">
            <div class="mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required>
            </div>

            <div class="mb-4">
                <label>Password</label>
                <input type="password" name="password" class="form-control" required>
            </div>

            <button name="login_btn" class="btn btn-primary">
                <i class="fas fa-sign-in-alt me-2"></i> Login
            </button>
        </form>

    </div>
</div>

</body>
</html>
