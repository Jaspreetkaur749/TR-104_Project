<?php
include "../header.php";
include "../config.php";
session_start();
?>

<div id="layoutSidenav">
<?php include "../sidebar.php"; ?>

<div id="layoutSidenav_content">
<main>
    <div class="container-fluid px-4">

        <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
            <h1 class="fw-bold">Public Notices</h1>

            <?php if ($_SESSION['role'] == 'admin') : ?>
                <a href="notice-add.php" class="btn btn-primary">
                    <i class="fas fa-plus me-2"></i>Add Notice
                </a>
            <?php endif; ?>
        </div>

        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li>
            <li class="breadcrumb-item active">Notices</li>
        </ol>

        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-primary text-white">
                <i class="fas fa-bullhorn me-1"></i> Notices Data
            </div>

            <div class="card-body">

                <table id="datatablesSimple" class="display nowrap table table-bordered table-striped" style="width:100%">
                    <thead class="table-light">
                        <tr>
                            <th>ID</th>
                            <th>Title</th>
                            <th>Notice Text</th>
                            <th>Notice Date</th>
                            <th width="120">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $result = $conn->query("SELECT * FROM notices ORDER BY id DESC");
                        while ($row = $result->fetch_assoc()):
                        ?>
                        <tr>
                            <td><?= $row['id'] ?></td>
                            <td><?= $row['title'] ?></td>
                            <td><?= $row['notice_text'], 0, 50 ?>...</td>
                            <td><?= $row['notice_date'] ?></td>
                            <td>
                                <a href="view-notices.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-info text-white" title="View Details">
                                    <i class="fas fa-eye"></i>
                                </a>

                                <?php if ($_SESSION['role'] == 'admin'): ?>
                                    <a href="notice-edit.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <a href="notice-delete.php?id=<?= $row['id'] ?>" 
                                       class="btn btn-sm btn-danger"
                                       onclick="return confirm('Are you sure you want to delete this notice?');"
                                       title="Delete">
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

<?php include "../footer.php"; ?>
</div>
</div>
