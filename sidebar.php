<div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-dark" id="sidenavAccordion">
        
        <div class="sb-sidenav-menu">
            <div class="nav">

                <!--TEACHER SIDEBAR-->
                <?php if(isset($_SESSION['role']) && $_SESSION['role'] == 'teacher') { ?>

                    <div class="sb-sidenav-menu-heading">Core</div>

                    <a class="nav-link" href="<?php echo $base_url; ?>teacher_dashboard.php">
                        <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                        Teacher Dashboard
                    </a>

                    <div class="sb-sidenav-menu-heading">My Classes</div>

                    <a class="nav-link" href="<?php echo $base_url; ?>classes/index.php">
                        <div class="sb-nav-link-icon"><i class="fas fa-book"></i></div>
                        Assigned Classes
                    </a>

                    <a class="nav-link" href="<?php echo $base_url; ?>students/index.php">
                        <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
                        My Students
                    </a>

                    <a class="nav-link" href="<?php echo $base_url; ?>attendance/index.php">
                        <div class="sb-nav-link-icon"><i class="fas fa-calendar-check"></i></div>
                        Attendance
                    </a>

                    <a class="nav-link" href="<?php echo $base_url; ?>reports/attendance.php">
                        <div class="sb-nav-link-icon"><i class="fas fa-file-alt"></i></div>
                        Attendance Report
                    </a>

                       <!-- NOTICES -->
                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseNotice">
                    <div class="sb-nav-link-icon"><i class="fas fa-bullhorn"></i></div>
                    Public Notices
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapseNotice">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link" href="<?php echo $base_url; ?>notices/index.php">Manage Notices</a>
                    </nav>
                </div>
                <?php } else { ?>


                    

                <!-- ADMIN SIDEBAR -->

                <div class="sb-sidenav-menu-heading">Core</div>

                <a class="nav-link" href="<?php echo $base_url; ?>index.php">
                    <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                    Dashboard
                </a>

                <div class="sb-sidenav-menu-heading">Interface</div>

                <!-- CLASS MODULE -->
                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseClass">
                    <div class="sb-nav-link-icon"><i class="fas fa-columns"></i></div>
                    Class
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapseClass">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link" href="<?php echo $base_url; ?>classes/add-classes.php">Add Class</a>
                        <a class="nav-link" href="<?php echo $base_url; ?>classes/index.php">Manage Class</a>
                    </nav>
                </div>

                <!-- STUDENT MODULE -->
                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseStudents">
                    <div class="sb-nav-link-icon"><i class="fas fa-user-graduate"></i></div>
                    Students
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapseStudents">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link" href="<?php echo $base_url; ?>students/add-student.php">Add Student</a>
                        <a class="nav-link" href="<?php echo $base_url; ?>students/index.php">Manage Students</a>
                    </nav>
                </div>

                <!-- ATTENDANCE -->
                <a class="nav-link" href="<?php echo $base_url; ?>attendance/index.php">
                    <div class="sb-nav-link-icon"><i class="fas fa-calendar-check"></i></div>
                    Attendance
                </a>

                <!-- TEACHERS -->
                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseTeachers">
                    <div class="sb-nav-link-icon"><i class="fas fa-chalkboard-teacher"></i></div>
                    Teachers
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapseTeachers">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link" href="<?php echo $base_url; ?>teachers/add-teacher.php">Add Teacher</a>
                        <a class="nav-link" href="<?php echo $base_url; ?>teachers/index.php">Manage Teacher</a>
                    </nav>
                </div>

                <!-- NOTICES -->
                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseNotice">
                    <div class="sb-nav-link-icon"><i class="fas fa-bullhorn"></i></div>
                    Public Notices
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapseNotice">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link" href="<?php echo $base_url; ?>notices/notice-add.php">Add Notice</a>
                        <a class="nav-link" href="<?php echo $base_url; ?>notices/index.php">Manage Notices</a>
                    </nav>
                </div>

                <!-- PAGES -->
                <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapsePages">
                    <div class="sb-nav-link-icon"><i class="fas fa-file"></i></div>
                    Pages
                    <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                </a>
                <div class="collapse" id="collapsePages">
                    <nav class="sb-sidenav-menu-nested nav">
                        <a class="nav-link" href="<?php echo $base_url; ?>pages/aboutus-add.php">About Us</a>
                        <a class="nav-link" href="<?php echo $base_url; ?>inquires/add.php">Contact Us</a>
                        <a class="nav-link" href="<?php echo $base_url; ?>banner/add-banner.php">Banner</a>
                        <a class="nav-link" href="<?php echo $base_url; ?>course/add-course.php">Course</a>
                        <a class="nav-link" href="<?php echo $base_url; ?>trainers/add-trainers.php">Trainer</a>
                    </nav>
                </div>

                <!-- MANAGE USERS -->
                <a class="nav-link" href="<?php echo $base_url; ?>users/index.php">
                    <div class="sb-nav-link-icon"><i class="fas fa-users"></i></div>
                    Manage Users
                </a>

                <!-- INQUIRIES -->
                <a class="nav-link" href="<?php echo $base_url; ?>inquires/index.php">
                    <div class="sb-nav-link-icon"><i class="fas fa-question-circle"></i></div>
                    Inquiries
                </a>

                <!-- REPORTS -->
                <a class="nav-link" href="<?php echo $base_url; ?>reports/attendance.php">
                    <div class="sb-nav-link-icon"><i class="fas fa-file-alt"></i></div>
                    Attendence Reports
                </a>

                

                <?php } ?> <!-- END ADMIN SIDEBAR -->

            </div>
        </div>

        <div class="sb-sidenav-footer">
            <div class="small">Logged in as:</div>
            <?php echo isset($_SESSION['name']) ? htmlspecialchars($_SESSION['name']) : 'Admin'; ?>
        </div>

    </nav>
</div>
