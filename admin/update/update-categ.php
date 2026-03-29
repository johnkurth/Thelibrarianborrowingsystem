<?php 
session_start();
include("../connect.php");

if (!isset($_SESSION['id'])) {
    header("Location: ../Login.php");
    exit();
}

// ✅ NAVBAR USER
$id = (int)$_SESSION['id'];

$stmt = $conn->prepare("SELECT first_name, last_name, avatar, role, student_numbers FROM accounts WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $id);
$stmt->execute();
$result_user = $stmt->get_result();

if ($result_user->num_rows > 0) {
    $user = $result_user->fetch_assoc();
    $first_name = $user['first_name'];
    $last_name = $user['last_name'];
    $nav_avatar = !empty($user['avatar']) ? $user['avatar'] : 'user.png';
    $role = $user['role'];
    $student_number = $user['student_numbers'];
}

$stmt->close();

$totalPending = 0;
$totalOverdue = 0;

// ================= CATEGORY FETCH =================
if(isset($_GET['id'])){
    $cat_id = (int)$_GET['id'];

    $stmt = $conn->prepare("SELECT * FROM categories WHERE id = ? LIMIT 1");
    $stmt->bind_param("i", $cat_id);
    $stmt->execute();
    $result = $stmt->get_result();

    if($result->num_rows > 0){
        $row = $result->fetch_assoc();
?>
<!DOCTYPE html>
<html lang="en" class="layout-menu-fixed layout-compact">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Update Category</title>

<link rel="icon" type="image/x-icon" href="../assets/img/avatars/books.png" />
<link rel="stylesheet" href="../../assets/vendor/css/core.css">
<link rel="stylesheet" href="../../assets/css/demo.css">
<link rel="stylesheet" href="../../assets/css/custom.css">
<link rel="stylesheet" href="../../assets/vendor/libs/node-waves/node-waves.css">
<link rel="stylesheet" href="../../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css">

<script src="../../assets/vendor/js/helpers.js"></script>
<script src="../../assets/js/config.js"></script>
</head>

<body>

<div class="layout-wrapper layout-content-navbar">
<div class="layout-container">

<!-- SIDEBAR -->
<aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
                <div class="app-brand demo">
                    <a href="../index.php" class="app-brand-link">
                        <span class="app-brand-logo demo me-1">
                            <img src="../../assets/img/backgrounds/logo2.jpg" class="img-fluid" alt="Logo">
                        </span>
                    </a>
                    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
                        <i class="menu-toggle-icon d-xl-inline-block align-middle"></i>
                    </a>
                </div>
                <div class="menu-inner-shadow"></div>
                <ul class="menu-inner py-1">
                    <li class="menu-item">
                        <a href="../index.php" class="menu-link">
                            <i class="menu-icon icon-base ri ri-home-smile-line"></i>
                            <div>Dashboard</div>
                        </a>
                    </li>
                    <li class="menu-header mt-7"><span class="menu-header-text">User Management</span></li>
                    <li class="menu-item">
                        <a href="../borrower.php" class="menu-link">
                            <i class="menu-icon icon-base ri ri-user-line"></i>
                            <div>Manage Borrowers</div>
                        </a>
                    </li>
                    <li class="menu-item active">
                        <a href="../librarian.php" class="menu-link">
                            <i class="menu-icon icon-base ri ri-shield-user-line"></i>
                            <div>Manage Librarians</div>
                        </a>
                    </li>
                    <li class="menu-item"><a href="../add/add-user.php" class="menu-link"><i class="menu-icon icon-base ri ri-user-add-line"></i><div>Add User</div></a></li>
                    <li class="menu-header mt-7"><span class="menu-header-text">Book Management</span></li>        
                    <li class="menu-item">
                        <a href="../view/view-book.php" class="menu-link">
                            <i class="menu-icon icon-base ri ri-book-shelf-line"></i>
                            <div>View All Books</div>
                        </a>
                    </li> 
                    <li class="menu-item"><a href="../add/add-book.php" class="menu-link"><i class="menu-icon icon-base ri ri-add-circle-line"></i><div>Add Book</div></a></li>
                    <li class="menu-header mt-7"><span class="menu-header-text">Category Management</span></li>   
                    <li class="menu-item"><a href="../view/view-categ.php" class="menu-link"><i class="menu-icon icon-base ri ri-bookmark-line"></i><div>View Categories</div></a></li>
                    <li class="menu-item"><a href="../add/add-categ.php" class="menu-link"><i class="menu-icon icon-base ri ri-add-circle-line"></i><div>Add Category</div></a></li>
                    <li class="menu-header mt-7"><span class="menu-header-text">Borrow & Return</span></li>  
                    <li class="menu-item"><a href="../view/view-borrow-books.php" class="menu-link"><i class="menu-icon icon-base ri ri-contacts-book-2-line"></i><div>Borrowed Books</div></a></li>
                    <li class="menu-item"><a href="../track-borrowed-books.php" class="menu-link"><i class="menu-icon icon-base ri ri-calendar-schedule-line"></i><div>Returned Books</div></a></li> 
                    <li class="menu-header mt-7"><span class="menu-header-text">Reports</span></li>
                    <li class="menu-item"><a href="../view/view-history.php" class="menu-link"><i class="menu-icon icon-base ri ri-history-line"></i><div>Borrowing History</div></a></li>
                    <li class="menu-item"><a href="../overdue.php" class="menu-link"><i class="menu-icon icon-base ri ri-alarm-warning-line"></i><div>Overdue List</div></a></li>
                </ul>
            </aside>>

<div class="layout-page">

<!-- NAVBAR -->
<nav class="layout-navbar navbar navbar-expand-xl bg-navbar-theme">
<div class="navbar-nav-right d-flex align-items-center w-100 justify-content-end">
<ul class="navbar-nav flex-row align-items-center ms-auto">

<li class="nav-item dropdown-user dropdown">
<a class="nav-link dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
<div class="d-flex align-items-center gap-2">
<img src="../../uploads/<?= $nav_avatar ?>" class="rounded-circle" width="40">
<div>
<h6 class="mb-0"><?= $first_name ?> <?= $last_name ?></h6>
<small><?= $role ?></small>
</div>
</div>
</a>

<ul class="dropdown-menu dropdown-menu-end">
<li><a class="dropdown-item" href="../logout.php">Logout</a></li>
</ul>
</li>

</ul>
</div>
</nav>

<!-- CONTENT -->
<div class="content-wrapper">
<div class="container-xxl flex-grow-1 container-p-y">

<!-- HEADER -->
<div class="row mb-4">
<div class="col">
<div class="d-flex align-items-center gap-3">
<div class="avatar bg-primary text-white rounded" style="width:60px;height:60px;">
<i class="ri-edit-2-line fs-4"></i>
</div>
<div>
<h3 class="mb-1 fw-bold">Update Category</h3>
<small class="text-muted">Category ID: #<?= str_pad($row['id'],4,'0',STR_PAD_LEFT) ?></small>
</div>
</div>
</div>

<div class="col-auto">
<a href="../view/view-categ.php" class="btn btn-outline-secondary">Back</a>
</div>
</div>

<!-- CARD -->
<div class="card">
<div class="card-header d-flex justify-content-between">
<h5>Edit Category</h5>
<span class="badge bg-primary"><?= $row['subject'] ?></span>
</div>

<div class="card-body">
<form action="../edit/edit-categ.php" method="POST">

<input type="hidden" name="id" value="<?= $row['id']; ?>">

<div class="row mb-4">
<label class="col-sm-2 col-form-label">Category</label>
<div class="col-sm-10">
<input type="text" 
value="<?= htmlspecialchars($row['subject']); ?>" 
name="subject" 
class="form-control" 
required>
</div>
</div>

<div class="row justify-content-end">
<div class="col-sm-10">
<button type="submit" name="update" class="btn btn-primary">
Save Changes
</button>
<a href="../view/view-categ.php" class="btn btn-outline-secondary ms-2">Cancel</a>
</div>
</div>

</form>
</div>
</div>

</div>
</div>

<!-- FOOTER -->
<footer class="content-footer footer bg-footer-theme text-center py-3">
© <?= date('Y') ?> Enrollment System
</footer>

</div>
</div>
</div>

<!-- SCRIPTS -->
<script src="../../assets/vendor/libs/jquery/jquery.js"></script>
<script src="../../assets/vendor/js/bootstrap.js"></script>

<!-- STYLE SAME AS USER PAGE -->
<style>
.card {
  box-shadow: 0 0.25rem 1rem rgba(161,172,184,0.2);
  border-radius: 1rem;
}

.card-header {
  background: linear-gradient(135deg,#f8f9fa,#e9ecef);
}

.form-control {
  border-radius: .75rem;
  padding: .8rem;
}

.form-control:focus {
  border-color: #10b981;
  box-shadow: 0 0 0 .2rem rgba(16,185,129,.15);
}

.btn {
  border-radius: .75rem;
}

.btn-primary {
  background: linear-gradient(135deg,#10b981,#059669);
  border: none;
}

h3 {
  background: linear-gradient(135deg,#10b981,#059669);
  -webkit-background-clip: text;
  -webkit-text-fill-color: transparent;
}
/* DROPDOWN 100% FIX */
        .dropdown-toggle {
            padding: 0.375rem 0.5rem !important;
            border-radius: 0.375rem !important;
            border: 1px solid transparent !important;
            transition: all 0.2s ease !important;
        }

        .dropdown-toggle:hover {
            background-color: #f8f9fa !important;
            border-color: #dee2e6 !important;
            color: #495057 !important;
        }

        .dropdown-menu {
            min-width: 160px !important;
            margin-top: 0.5rem !important;
            box-shadow: 0 0.5rem 1rem rgba(0,0,0,0.15) !important;
            border: 1px solid #dee2e6 !important;
            border-radius: 0.5rem !important;
        }

        .dropdown-item {
            padding: 0.5rem 1rem !important;
            font-size: 0.875rem !important;
            border-radius: 0.375rem !important;
        }

        .dropdown-item:hover {
            background-color: #e9ecef !important;
            color: #212529 !important;
        }
</style>

</body>
</html>

<?php
    } else {
        echo "<h4>No Record Found</h4>";
    }
} else {
    echo "<script>alert('No ID Found'); window.location.href='view-categ.php';</script>";
}
?>