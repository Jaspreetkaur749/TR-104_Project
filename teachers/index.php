<?php include "../header.php"; ?>
<?php include "../config.php"; ?>

<div id="layoutSidenav">
<?php include "../sidebar.php"; ?>

<div id="layoutSidenav_content">
<main>
    <div class="container-fluid px-4">

        <div class="d-flex justify-content-between align-items-center mt-4 mb-4">
            <h1 class="fw-bold">Teachers List</h1>
            <a href="add-teacher.php" class="btn btn-primary">
                <i class="fas fa-user-plus me-2"></i>Add Teacher
            </a>
        </div>

        <ol class="breadcrumb mb-4">
            <li class="breadcrumb-item"><a href="../index.php">Dashboard</a></li>
            <li class="breadcrumb-item active">Teachers</li>
        </ol>

        <?php display_session_message(); ?>

        <div class="card mb-4 shadow-sm">
            <div class="card-header bg-primary text-white">
                <i class="fas fa-table me-1"></i> Teacher Data
            </div>
            <div class="card-body">
<table id="datatablesSimple" class="display nowrap table table-bordered table-striped" style="width:100%">
    <thead class="table-light">
        <tr>
            <th>Photo</th>
            <th>Teacher ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
             <th>Gender</th>
            <th>Status</th>
            <th>Address</th>
             <th>Qualification</th>
            <th>Experience</th>
            <th>Salary</th>
            
            <th style="width:120px;">Actions</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $query = "SELECT * FROM teachers ORDER BY id DESC";
        $result = $conn->query($query);

        while ($row = $result->fetch_assoc()):
            $photo = $row['photo'] 
                ? "../uploads/teachers/" . $row['photo'] 
                : "../assets/no-image.png";
        ?>
       <tr>
    <td><img src="<?= $photo ?>" style="width:55px; height:55px; object-fit:cover; border-radius:50%;"></td>
    <td><?= $row['teacher_code']; ?></td>
    <td><?= $row['first_name'] . " " . $row['last_name']; ?></td>
    <td><?= $row['email']; ?></td>
    <td><?= $row['phone']; ?></td>

    <td><?= $row['gender']; ?></td>

    <td>
        <?= $row['status'] === "active"
            ? "<span class='badge bg-success'>Active</span>"
            : "<span class='badge bg-secondary'>Inactive</span>";
        ?>
    </td>

    <td><?= $row['address']; ?></td>
    <td><?= $row['qualification']; ?></td>
    <td><?= $row['experience']; ?> Years</td>
    <td>₹ <?= number_format($row['salary']); ?></td>

    <td style="width:120px;">
    <a href="edit-teacher.php?id=<?= $row['id']; ?>" class="btn btn-sm btn-warning">
        <i class="fas fa-edit"></i>
    </a>
    <a href="delete-teacher.php?id=<?= $row['id']; ?>" 
       class="btn btn-sm btn-danger"
       onclick="return confirm('Are you sure you want to delete this teacher?');">
       <i class="fas fa-trash"></i>
    </a>
    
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
      