<?php include "../header.php"; ?>
<?php include "../config.php"; ?>

<div id="layoutSidenav">
<?php include "../sidebar.php"; ?>

<div id="layoutSidenav_content">
<main>
    <div class="container-fluid px-4">

        <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
            <h1 class="fw-bold">Users Management</h1>
            <div class="d-flex">
                <a href="../teachers/add-teacher.php" class="btn btn-outline-primary me-2">
                    <i class="fas fa-plus me-1"></i> Add Teacher
                </a>
            </div>
        </div>

        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li>
            <li class="breadcrumb-item active">Users</li>
        </ol>

        <?php display_session_message(); ?>

        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
                <span><i class="fas fa-users me-1"></i> System Users</span>

                <div class="col-md-3">
                    <select id="roleFilter" class="form-select form-select-sm text-dark" onchange="filterUsers()">
                        <option value="all">All Roles</option>
                        <option value="admin">Admin</option>
                        <option value="teacher">Teacher</option>
                    </select>
                </div>
            </div>

            <div class="card-body">
                <table id="datatablesSimple" class="table table-bordered table-striped">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Name</th>
                            <th>Email</th>
                            <th>Role</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>

                    <tbody>
                        <?php
                        // FIXED — teacher_id removed because teachers table does NOT contain it
                        $query = "
                            (SELECT id, name, email, 'admin' AS role, 'active' AS status FROM admins)
                            UNION ALL
                            (SELECT id, CONCAT(first_name, ' ', last_name) AS name, email, 'teacher' AS role, status FROM teachers)
                            ORDER BY role, name
                        ";

                        $result = $conn->query($query);

                        while ($row = $result->fetch_assoc()):
                            
                            $roleBadge = $row['role'] == 'admin' 
                                ? '<span class="badge bg-danger">Admin</span>'
                                : '<span class="badge bg-primary">Teacher</span>';

                            $statusBadge = $row['status'] == 'active' 
                                ? '<span class="badge bg-success">Active</span>'
                                : '<span class="badge bg-secondary">Inactive</span>';

                            // Edit Link
                            $editLink = ($row['role'] == 'admin')
                                ? "edit-admin.php?id=" . $row['id']
                                : "../teachers/edit-teacher.php?id=" . $row['id'];
                        ?>
                        
                        <tr class="user-row" data-role="<?= $row['role'] ?>">
                            <td>
                                <?= $row['role'] == 'admin' ? "ADMIN-" . $row['id'] : "TCH-" . $row['id'] ?>
                            </td>

                            <td><?= $row['name'] ?></td>

                            <td><?= $row['email'] ?></td>

                            <td><?= $roleBadge ?></td>

                            <td><?= $statusBadge ?></td>

                            <td>
                                <a href="<?= $editLink ?>" class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i>
                                </a>

                                <?php if(!($row['role'] == 'admin' && $row['email'] == ($_SESSION['email'] ?? ''))): ?>
                                <a href="delete-user.php?id=<?= $row['id'] ?>&role=<?= $row['role'] ?>"
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Are you sure you want to delete this user?');">
                                   <i class="fas fa-trash"></i>
                                </a>
                                <?php endif; ?>
                            </td>
                        </tr>

                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>

    </div>
</main>

<script>
function filterUsers() {
    var filter = document.getElementById("roleFilter").value;
    var rows = document.querySelectorAll(".user-row");

    rows.forEach(function(row) {
        row.style.display = (filter === "all" || row.dataset.role === filter) ? "" : "none";
    });
}
</script>

<?php include "../footer.php"; ?>
