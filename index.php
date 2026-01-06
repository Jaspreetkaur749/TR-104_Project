<?php 
include "header.php"; 
include "config.php";

?>
<?php
// Redirect Teacher to their dashboard if they try to access admin dashboard
if (isset($_SESSION['role']) && $_SESSION['role'] == 'teacher') {
    header("Location: teacher_dashboard.php");
    exit;
}
?>
      
      <div id="layoutSidenav">
<?php include "sidebar.php"; ?>
           <div id="layoutSidenav_content">
    <main>
        <div class="container-fluid px-4">
            <h1 class="mt-4">Dashboard</h1>
            <ol class="breadcrumb mb-4">
                <li class="breadcrumb-item active">Dashboard</li>
            </ol>
            
            <?php display_session_message(); ?>

            <?php
            // Fetch Counts
            $count_classes = $conn->query("SELECT COUNT(*) as count FROM classes")->fetch_assoc()['count'];
            $count_students = $conn->query("SELECT COUNT(*) as count FROM students")->fetch_assoc()['count'];
            $count_teachers = $conn->query("SELECT COUNT(*) as count FROM teachers")->fetch_assoc()['count'];
            $count_users = $conn->query("SELECT COUNT(*) as count FROM admins")->fetch_assoc()['count'];
            ?>

            <div class="row">
                
                    <!-- Total Classes -->
            <div class="col-xl-3 col-md-6">
    <div class="card mb-4 shadow" style="background-color:#1E3A8A; color:white;">
        <div class="card-body d-flex align-items-center justify-content-between">
            <div>
                <div class="h3 mb-0"><?php echo $count_classes; ?></div>
                <div>Total Classes</div>
            </div>
            <i class="fas fa-chalkboard fa-2x opacity-50"></i>
        </div>
        <div class="card-footer d-flex align-items-center justify-content-between" style="color:white;">
            <a class="small text-white stretched-link" href="classes/index.php">View Details</a>
            <div class="small text-white"><i class="fas fa-angle-right"></i></div>
        </div>
    </div>
</div>

                <!-- Total Students -->
                    <div class="col-xl-3 col-md-6">
    <div class="card mb-4 shadow" style="background-color:#1E3A8A; color:white;">
        <div class="card-body d-flex align-items-center justify-content-between">
            <div>
                <div class="h3 mb-0"><?php echo $count_students; ?></div>
                <div>Total Students</div>
            </div>
            <i class="fas fa-user-graduate fa-2x opacity-50"></i>
        </div>
        <div class="card-footer d-flex align-items-center justify-content-between" style="color:white;">
            <a class="small text-white stretched-link" href="students/index.php">View Details</a>
            <div class="small text-white"><i class="fas fa-angle-right"></i></div>
        </div>
    </div>
</div>

                <!-- Total Teachers -->
              <div class="col-xl-3 col-md-6">
    <div class="card mb-4 shadow" style="background-color:#1E3A8A; color:white;">
        <div class="card-body d-flex align-items-center justify-content-between">
            <div>
                <div class="h3 mb-0"><?php echo $count_teachers; ?></div>
                <div>Total Teachers</div>
            </div>
            <i class="fas fa-chalkboard-teacher fa-2x opacity-50"></i>
        </div>
        <div class="card-footer d-flex align-items-center justify-content-between" style="color:white;">
            <a class="small text-white stretched-link" href="teachers/index.php">View Details</a>
            <div class="small text-white"><i class="fas fa-angle-right"></i></div>
        </div>
    </div>
</div>

               <!-- Total Users -->
                        <div class="col-xl-3 col-md-6">
    <div class="card mb-4 shadow" style="background-color:#1E3A8A; color:white;">
        <div class="card-body d-flex align-items-center justify-content-between">
            <div>
                <div class="h3 mb-0"><?php echo $count_users; ?></div>
                <div>Total Users</div>
            </div>
            <i class="fas fa-users fa-2x opacity-50"></i>
        </div>
        <div class="card-footer d-flex align-items-center justify-content-between" style="color:white;">
            <a class="small text-white stretched-link" href="users/index.php">View Details</a>
            <div class="small text-white"><i class="fas fa-angle-right"></i></div>
        </div>
    </div>
</div>

            </div>

<!-- BIG NOTICE SECTION-->

<div class="row mt-4">
    <div class="col-12">
        <div class="p-4 shadow" 
             style="background:#ffffff; border-left:6px solid #1E3A8A; border-radius:8px;">

            <?php
                $notice_q = "SELECT * FROM notices ORDER BY id DESC"; 
                $notice_res = $conn->query($notice_q);
            ?>

            <?php if ($notice_res->num_rows > 0) { ?>

                <h3 style="font-weight:700; color:#1E3A8A;;">
                    📢 Latest Notices
                </h3>

                <?php while ($notice = $notice_res->fetch_assoc()) { ?>
                    <div class="mt-3 pb-3 border-bottom">
                        <h4 style="font-weight:600;"><?= $notice['title']; ?></h4>
                        <p class="mb-1" style="font-size:16px;"><?= $notice['notice_text']; ?></p>
                        <p class="text-muted mb-0" style="font-size:14px;">
                            <i class="bi bi-calendar2-week"></i>
                            <?= $notice['notice_date']; ?>
                        </p>
                    </div>
                <?php } ?>

            <?php } else { ?>

                <div class="alert alert-warning text-center m-0">
                    No Notices Available
                </div>

            <?php } ?>

        </div>
    </div>
</div>
<!-- END BIG NOTICE SECTION -->

            <footer class="py-4 bg-light mt-auto">
                <div class="container-fluid px-4">
                    <div class="d-flex align-items-center justify-content-between small">
                        <div class="text-muted">Copyright &copy; Your Website GNE</div>
                        <div>
                            <a href="#">Privacy Policy</a>
                            &middot;
                            <a href="#">Terms &amp; Conditions</a>
                        </div>
                    </div>
                </div>
            </footer>
        </div> <!-- Close container-fluid px-4 -->
    </main>
</div> <!-- Close layoutSidenav_content -->
</div> <!-- Close layoutSidenav -->
<?php include "footer.php"; ?>