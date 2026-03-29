<?php
session_start();
include("connect.php");

if (!isset($_SESSION['id'])) {
    header("Location: ../Login.php");
    exit();
}

// ✅ Secure user query
$id = (int)$_SESSION['id'];
$stmt = $conn->prepare("SELECT * FROM accounts WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) {
    die("User not found");
}

// ✅ Get user info for navbar
$first_name = $user['first_name'] ?? 'User';
$last_name = $user['last_name'] ?? '';
$nav_avatar = !empty($user['avatar']) ? $user['avatar'] : 'user.png';
$student_number = $user['student_numbers'] ?? 'Student';
$role = $user['role'] ?? 'User';

// ✅ Helper function for notification count
function getCount($conn, $sql) {
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();
    return $row['count'] ?? 0;
}

// ✅ Secure ID param - DATABASE QUERY
if (!isset($_GET['id'])) {
    header("Location: Borrowed-books.php");
    exit();
}

$borrow_id = (int)$_GET['id'];

$stmt = $conn->prepare("
    SELECT 
        borrowed_bookss.*,
        accounts.first_name,
        accounts.last_name,
        accounts.email,
        accounts.phone,
        books.title,
        books.author,
        books.category
    FROM borrowed_bookss
    LEFT JOIN accounts ON borrowed_bookss.student_numbers = accounts.student_numbers
    LEFT JOIN books ON borrowed_bookss.book_number = books.book_number
    WHERE borrowed_bookss.id = ?
    LIMIT 1
");

$stmt->bind_param("i", $borrow_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    header("Location: Borrowed-books.php?error=no_record");
    exit();
}

$data = $result->fetch_assoc();
$stmt->close();

// ✅ Calculate fine & status + days borrowed
$fine = 0;
$days_late = 0;
$current_status = $data['status'];
$days_borrowed = ceil((time() - strtotime($data['borrow_date'])) / (60*60*24));

if (strtotime($data['due_date']) < time() && $data['status'] == 'borrowed') {
    $days_late = ceil((time() - strtotime($data['due_date'])) / (60*60*24));
    $fine = $days_late * 10; // ₱10 per day
    $current_status = 'overdue';
}
?>

<!DOCTYPE html>
<html lang="en" class="layout-menu-fixed layout-compact" data-assets-path="../assets/" data-template="vertical-menu-template-free">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Borrow Details - #<?= htmlspecialchars($data['id']) ?> | Borrowing Management System</title>

    <link rel="icon" type="image/x-icon" href="../assets/img/avatars/books.png" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="../assets/vendor/fonts/iconify-icons.css">
    <link rel="stylesheet" href="../assets/vendor/libs/node-waves/node-waves.css">
    <link rel="stylesheet" href="../assets/vendor/css/core.css">
    <link rel="stylesheet" href="../assets/css/demo.css">
    <link rel="stylesheet" href="../assets/css/custom.css">
    <link rel="stylesheet" href="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css">
    
    <script src="../assets/vendor/js/helpers.js"></script>
    <script src="../assets/js/config.js"></script>
</head>

<body>
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <!-- SIDEBAR (EXACT SAME) -->
            <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
                <div class="app-brand demo">
                    <a href="index.php" class="app-brand-link">
                        <span class="app-brand-logo demo me-1">
                            <img src="../assets/img/backgrounds/logo2.jpg" class="img-fluid" alt="Logo">
                        </span>
                    </a>
                    <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
                        <i class="menu-toggle-icon d-xl-inline-block align-middle"></i>
                    </a>
                </div>
                <div class="menu-inner-shadow"></div>
                <ul class="menu-inner py-1">
                    <li class="menu-item">
                        <a href="index.php" class="menu-link">
                            <i class="menu-icon icon-base ri ri-home-smile-line"></i>
                            <div>Dashboard</div>
                        </a>
                    </li>
                    <li class="menu-header mt-7"><span class="menu-header-text">User Management</span></li>
                    <li class="menu-item">
                        <a href="borrower.php" class="menu-link">
                            <i class="menu-icon icon-base ri ri-user-line"></i>
                            <div>Manage Borrowers</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="librarian.php" class="menu-link">
                            <i class="menu-icon icon-base ri ri-shield-user-line"></i>
                            <div>Manage Librarians</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="../admin/add/add-user.php" class="menu-link">
                            <i class="menu-icon icon-base ri ri-user-add-line"></i>
                            <div>Add User</div>
                        </a>
                    </li>
                    <li class="menu-header mt-7"><span class="menu-header-text">Book Management</span></li>
                    <li class="menu-item">
                        <a href="../admin/view/view-book.php" class="menu-link">
                            <i class="menu-icon icon-base ri ri-book-shelf-line"></i>
                            <div>View Books</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="../admin/add/add-book.php" class="menu-link">
                            <i class="menu-icon icon-base ri ri-add-circle-line"></i>
                            <div>Add Book</div>
                        </a>
                    </li>
                    <li class="menu-header mt-7"><span class="menu-header-text">Category Management</span></li>
                    <li class="menu-item">
                        <a href="../admin/view/view-categ.php" class="menu-link">
                            <i class="menu-icon icon-base ri ri-bookmark-line"></i>
                            <div>View Categories</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="../admin/add/add-categ.php" class="menu-link">
                            <i class="menu-icon icon-base ri ri-add-circle-line"></i>
                            <div>Add Category</div>
                        </a>
                    </li>
                    <li class="menu-header mt-7"><span class="menu-header-text">Borrow & Return</span></li>
                    <li class="menu-item active">
                        <a href="../admin/view/view-borrow-books.php" class="menu-link">
                            <i class="menu-icon icon-base ri ri-contacts-book-2-line"></i>
                            <div>Borrowed Books</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="track-borrowed-books.php" class="menu-link">
                            <i class="menu-icon icon-base ri ri-calendar-schedule-line"></i>
                            <div>Returned Books</div>
                        </a>
                    </li>
                    <li class="menu-header mt-7"><span class="menu-header-text">Reports</span></li>
                    <li class="menu-item">
                        <a href="../admin/view/view-history.php" class="menu-link">
                            <i class="menu-icon icon-base ri ri-history-line"></i>
                            <div>Borrowing History</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="overdue.php" class="menu-link">
                            <i class="menu-icon icon-base ri ri-alarm-warning-line"></i>
                            <div>Overdue List</div>
                        </a>
                    </li>
                </ul>
            </aside>

            <div class="layout-page">
                <!-- NAVBAR (EXACT SAME AS YOUR CODE) -->
                <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme">
                    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-4 me-xl-0 d-xl-none">
                        <a class="nav-link px-0 me-xl-6" href="javascript:void(0)">
                            <i class="icon-base ri ri-menu-line icon-md"></i>
                        </a>
                    </div>

                    <div class="navbar-nav-right d-flex align-items-center w-100 justify-content-end">
                        <ul class="navbar-nav flex-row align-items-center ms-auto">
                            <!-- Notification Bell (EXACT SAME) -->
                            <li class="nav-item dropdown-notifications me-3">
                                <a class="nav-link p-0 position-relative" href="javascript:void(0);" data-bs-toggle="dropdown">
                                    <i class="ri-notification-3-line icon-md text-primary"></i>
                                    <span class="badge bg-danger rounded-pill position-absolute" 
                                          style="top: -5px; right: -8px; font-size: 0.75rem;">
                                        <?php 
                                        $totalPending = getCount($conn, "SELECT COUNT(*) as count FROM returned_books WHERE status = 'pending'");
                                        echo $totalPending;
                                        ?>
                                    </span>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end" style="min-width: 300px;">
                                    <li class="px-4 py-3 border-bottom">
                                        <h6 class="mb-0">Notifications</h6>
                                    </li>
                                    <li class="p-0">
                                        <ul class="list-group list-group-flush">
                                            <li class="list-group-item border-bottom">
                                                <div class="row align-items-center">
                                                    <div class="col-auto">
                                                        <i class="ri-time-line text-primary fs-5"></i>
                                                    </div>
                                                    <div class="col">
                                                        <h6 class="mb-1">Pending Returns</h6>
                                                        <small class="text-muted"><?= $totalPending ?> items</small>
                                                    </div>
                                                </div>
                                            </li>
                                            <li class="list-group-item">
                                                <div class="row align-items-center">
                                                    <div class="col-auto">
                                                        <i class="ri-alarm-warning-line text-danger fs-5"></i>
                                                    </div>
                                                    <div class="col">
                                                        <h6 class="mb-1">Overdue Books</h6>
                                                        <small class="text-muted">
                                                            <?php 
                                                            $totalOverdue = getCount($conn, "SELECT COUNT(*) as count FROM borrowed_bookss WHERE status = 'borrowed' AND NOW() > due_date");
                                                            echo $totalOverdue;
                                                            ?> books
                                                        </small>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                    </li>
                                </ul>
                            </li>

                            <!-- User Dropdown (EXACT SAME AS DASHBOARD) -->
                            <li class="nav-item navbar-dropdown dropdown-user dropdown">
                                <a class="nav-link dropdown-toggle hide-arrow p-0" href="javascript:void(0);" data-bs-toggle="dropdown">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="avatar avatar-online position-relative">
                                            <img src="../uploads/<?= htmlspecialchars($nav_avatar) ?>" 
                                                 alt="<?= htmlspecialchars($first_name) ?>"
                                                 class="w-px-40 h-px-40 rounded-circle object-fit-cover"
                                                 style="width: 40px; height: 40px; object-fit: cover;"
                                                 onerror="this.src='../assets/img/avatars/1.png'">
                                        </div>
                                        <div class="d-none d-md-block">
                                            <h6 class="mb-0 fw-semibold text-truncate" style="max-width: 150px; font-size: 14px;">
                                                <?= htmlspecialchars($first_name . ' ' . $last_name) ?>
                                            </h6>
                                            <small class="text-muted text-truncate d-block" style="max-width: 150px;">
                                                <?= htmlspecialchars($role) ?>
                                            </small>
                                        </div>
                                    </div>
                                </a>
                                <ul class="dropdown-menu dropdown-menu-end" style="min-width: 280px;">
                                    <li>
                                        <a class="dropdown-item" href="#">
                                            <div class="d-flex">
                                                <div class="flex-shrink-0 me-3">
                                                    <div class="avatar avatar-online">
                                                        <img src="../uploads/<?= htmlspecialchars($nav_avatar) ?>" 
                                                             alt="<?= htmlspecialchars($first_name) ?>"
                                                             class="w-px-40 h-px-40 rounded-circle object-fit-cover"
                                                             style="width: 40px; height: 40px; object-fit: cover;"
                                                             onerror="this.src='../assets/img/avatars/1.png'">
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <span class="fw-semibold d-block mb-1"><?= htmlspecialchars($student_number) ?></span>
                                                    <small class="text-body-secondary"><?= htmlspecialchars($role) ?></small>
                                                    <?php if (isset($student_number) && $role === 'Student'): ?>
                                                        <br><small class="text-primary"><?= htmlspecialchars($student_number) ?></small>
                                                    <?php endif; ?>
                                                </div>
                                            </div>
                                        </a>
                                    </li>
                                    <li><div class="dropdown-divider"></div></li>
                                    
                                    <li><div class="dropdown-divider"></div></li>
                                    <li>
                                        <div class="d-grid px-4 pt-2 pb-1">
                                            <a class="btn btn-danger d-flex align-items-center" href="../admin/logout.php">
                                                <i class="ri ri-logout-box-r-line me-2 ri-xs"></i>
                                                <small class="align-middle">Logout</small>
                                            </a>
                                        </div>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </nav>

                <!-- Content -->
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <!-- Page Header -->
                        <div class="row mb-5">
                            <div class="col-12">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h2 class="mb-2">Borrow Details</h2>
                                        <small class="text-muted">Record ID: #<?= htmlspecialchars($data['id']) ?></small>
                                    </div>
                                    <a href="../admin/view/view-borrow-books.php" class="btn btn-outline-secondary">
                                        <i class="ri-arrow-left-line me-1"></i>Back to Borrowed Books
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Main Details Card -->
                        <div class="row g-4 mb-5">
                            <!-- Student Info -->
                            <div class="col-lg-4 col-md-6">
                                <div class="card h-100">
                                    <div class="card-header d-flex align-items-start">
                                        <div class="avatar me-3">
                                            <img src="../assets/img/avatars/1.png" alt="Student Avatar" class="rounded-circle" width="50" height="50">
                                        </div>
                                        <div>
                                            <h5 class="mb-0"><?= htmlspecialchars(($data['first_name'] ?? '') . ' ' . ($data['last_name'] ?? '')) ?: 'N/A' ?></h5>
                                            <small class="text-muted"><?= htmlspecialchars($data['student_numbers'] ?? 'N/A') ?></small>
                                        </div>
                                    </div>
                                    <div class="card-body">
                                        <ul class="list-unstyled mb-0">
                                            <li class="mb-2"><strong>Email:</strong> <?= htmlspecialchars($data['email'] ?? 'N/A') ?></li>
                                            <li class="mb-2"><strong>Phone:</strong> <?= htmlspecialchars($data['phone'] ?? 'N/A') ?></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <!-- Book Info -->
                            <div class="col-lg-4 col-md-6">
                                <div class="card h-100">
                                    <div class="card-header pb-0">
                                        <h6 class="mb-0"><i class="ri-book-line text-primary me-1"></i>Book Details</h6>
                                    </div>
                                    <div class="card-body">
                                        <ul class="list-unstyled mb-0">
                                            <li class="mb-3">
                                                <strong><?= htmlspecialchars($data['book_number'] ?? 'N/A') ?></strong>
                                                <p class="mb-0 text-muted small"><?= htmlspecialchars($data['title'] ?? 'N/A') ?></p>
                                            </li>
                                            <li class="mb-2"><strong>Author:</strong> <?= htmlspecialchars($data['author'] ?? 'N/A') ?></li>
                                            <li><strong>Category:</strong> <?= htmlspecialchars($data['category'] ?? 'N/A') ?></li>
                                        </ul>
                                    </div>
                                </div>
                            </div>

                            <!-- Dates & Status -->
                            <div class="col-lg-4 col-md-12">
                                <div class="card h-100">
                                    <div class="card-header pb-0">
                                        <h6 class="mb-0"><i class="ri-time-line text-warning me-1"></i>Timeline</h6>
                                    </div>
                                    <div class="card-body">
                                        <div class="timeline">
                                            <div class="timeline-item">
                                                <div class="timeline-dot bg-primary"></div>
                                                <div class="timeline-info">
                                                    <small class="text-muted">Borrow Date</small>
                                                    <h6><?= date('M j, Y', strtotime($data['borrow_date'])) ?></h6>
                                                </div>
                                            </div>
                                            <div class="timeline-item">
                                                <div class="timeline-dot <?= $current_status === 'overdue' ? 'bg-danger' : 'bg-warning' ?>"></div>
                                                <div class="timeline-info">
                                                    <small class="text-muted">Due Date</small>
                                                    <h6><?= date('M j, Y', strtotime($data['due_date'])) ?></h6>
                                                </div>
                                            </div>
                                            <?php if ($current_status === 'returned'): ?>
                                            <div class="timeline-item">
                                                <div class="timeline-dot bg-success"></div>
                                                <div class="timeline-info">
                                                    <small class="text-muted">Return Date</small>
                                                    <h6><?= date('M j, Y', strtotime($data['return_date'])) ?></h6>
                                                </div>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Status & Fine Summary -->
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-body">
                                        <div class="row text-center text-lg-start">
                                            <div class="col-lg-3 col-md-6 mb-4">
                                                <div class="d-flex flex-column align-items-center align-items-lg-start">
                                                    <div class="avatar <?= $current_status === 'overdue' ? 'bg-label-danger' : ($current_status === 'borrowed' ? 'bg-label-warning' : 'bg-label-success') ?> rounded p-2 mb-2">
                                                        <i class="ri-<?= $current_status === 'overdue' ? 'alarm-warning-line' : ($current_status === 'borrowed' ? 'play-fill' : 'checkbox-circle-line') ?> fs-3"></i>
                                                    </div>
                                                    <div>
                                                        <h3 class="<?= $current_status === 'overdue' ? 'text-danger' : ($current_status === 'borrowed' ? 'text-warning' : 'text-success') ?> mb-1"><?= htmlspecialchars($current_status ?? 'N/A') ?></h3>
                                                        <small class="text-muted">Status</small>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-6 mb-4">
                                                <div class="d-flex flex-column align-items-center align-items-lg-start">
                                                    <div class="avatar <?= $fine > 0 ? 'bg-label-danger' : 'bg-label-success' ?> rounded p-2 mb-2">
                                                        <i class="ri-money-dollar-circle-line fs-3"></i>
                                                    </div>
                                                    <div>
                                                        <h3 class="<?= $fine > 0 ? 'text-danger' : 'text-success' ?> mb-1">₱<?= number_format($fine, 2) ?></h3>
                                                        <small class="text-muted">Fine Amount</small>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-6 mb-4">
                                                <div class="d-flex flex-column align-items-center align-items-lg-start">
                                                    <div class="avatar <?= $days_late > 0 ? 'bg-label-danger' : 'bg-label-success' ?> rounded p-2 mb-2">
                                                        <i class="ri-<?= $days_late > 0 ? 'time-line' : 'check-line' ?> fs-3"></i>
                                                    </div>
                                                    <div>
                                                        <h3 class="<?= $days_late > 0 ? 'text-danger' : 'text-success' ?> mb-1>                                                        <?= $days_late > 0 ? $days_late . ' days late' : 'On time' ?></h3>
                                                        <small class="text-muted">Due Status</small>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-lg-3 col-md-6 mb-4">
                                                <div class="d-flex flex-column align-items-center align-items-lg-start">
                                                    <div class="avatar bg-label-primary rounded p-2 mb-2">
                                                        <i class="ri-calendar-line fs-3"></i>
                                                    </div>
                                                    <div>
                                                        <h3 class="text-primary mb-1">
                                                            <?php 
                                                            $days_borrowed = ceil((time() - strtotime($data['borrow_date'])) / (60*60*24));
                                                            echo $days_borrowed; 
                                                            ?> days
                                                        </h3>
                                                        <small class="text-muted">Days Borrowed</small>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Additional Details -->
                        <div class="row g-4">
                            <div class="col-lg-8">
                                <div class="card">
                                    <div class="card-header">
                                        <h5 class="mb-0"><i class="ri-file-list-3-line me-2 text-primary"></i>Transaction Details</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            <div class="col-md-6">
                                                <table class="table table-borderless">
                                                    <tr><td><strong>Borrow ID:</strong></td><td>#<?= htmlspecialchars($data['id']) ?></td></tr>
                                                    <tr><td><strong>Book Number:</strong></td><td><?= htmlspecialchars($data['book_number']) ?></td></tr>
                                                    <tr><td><strong>Student Number:</strong></td><td><?= htmlspecialchars($data['student_numbers']) ?></td></tr>
                                                    <tr><td><strong>Borrow Date:</strong></td><td><?= date('M j, Y H:i', strtotime($data['borrow_date'])) ?></td></tr>
                                                </table>
                                            </div>
                                            <div class="col-md-6">
                                                <table class="table table-borderless">
                                                    <tr><td><strong>Due Date:</strong></td><td><?= date('M j, Y H:i', strtotime($data['due_date'])) ?></td></tr>
                                                    <?php if (isset($data['return_date'])): ?>
                                                    <tr><td><strong>Return Date:</strong></td><td><?= date('M j, Y H:i', strtotime($data['return_date'])) ?></td></tr>
                                                    <?php endif; ?>
                                                    <tr><td><strong>Fine (₱10/day):</strong></td><td>₱<?= number_format($fine, 2) ?></td></tr>
                                                    <tr><td><strong>Days Late:</strong></td><td><?= $days_late ?> days</td></tr>
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-4">
                                <div class="card h-100">
                                    <div class="card-header d-flex align-items-center justify-content-between">
                                        <h5 class="mb-0">Status Summary</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="d-flex flex-column gap-3">
                                            <div class="d-flex justify-content-between">
                                                <span>Current Status:</span>
                                                <span class="badge <?= $current_status === 'overdue' ? 'bg-danger' : ($current_status === 'borrowed' ? 'bg-warning' : 'bg-success') ?>">
                                                    <?= htmlspecialchars($current_status) ?>
                                                </span>
                                            </div>
                                            <div class="d-flex justify-content-between">
                                                <span>Fine Amount:</span>
                                                <span class="fw-bold text-danger">₱<?= number_format($fine, 2) ?></span>
                                            </div>
                                            <div class="d-flex justify-content-between">
                                                <span>Days Borrowed:</span>
                                                <span class="fw-bold"><?= $days_borrowed ?> days</span>
                                            </div>
                                            <?php if ($days_late > 0): ?>
                                            <div class="d-flex justify-content-between">
                                                <span>Days Overdue:</span>
                                                <span class="fw-bold text-danger"><?= $days_late ?> days</span>
                                            </div>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Footer -->
                    <footer class="content-footer footer bg-footer-theme">
                        <div class="container-xxl">
                            <div class="footer-container d-flex align-items-center justify-content-between py-4 flex-md-row flex-column">
                                <div class="mb-2 mb-md-0">
                                    © <script>document.write(new Date().getFullYear());</script> Borrowing Management System
                                </div>
                            </div>
                        </div>
                    </footer>
                    <div class="content-backdrop fade"></div>
                </div>
            </div>
        </div>
        <div class="layout-overlay layout-menu-toggle"></div>
    </div>

    <!-- Scripts -->
    <script src="../assets/vendor/libs/jquery/jquery.js"></script>
    <script src="../assets/vendor/libs/popper/popper.js"></script>
    <script src="../assets/vendor/js/bootstrap.js"></script>
    <script src="../assets/vendor/libs/node-waves/node-waves.js"></script>
    <script src="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="../assets/vendor/js/menu.js"></script>
    <script src="../assets/js/sweetalert2.all.min.js"></script>
    <script src="../assets/js/main.js"></script>

    <!-- Custom JS -->
    <script>
    $(document).ready(function() {
        // Perfect Scrollbar
        const menu = new PerfectScrollbar(document.getElementById('layout-menu'), {
            wheelPropagation: false
        });
    });
    </script>

    <!-- Styles -->
    <style>
    .timeline {
        position: relative;
        padding-left: 2rem;
    }
    .timeline-item {
        position: relative;
        margin-bottom: 1.5rem;
    }
    .timeline-dot {
        position: absolute;
        left: -2.5rem;
        top: 0.25rem;
        width: 12px;
        height: 12px;
        border-radius: 50%;
    }
    .timeline-info h6 {
        margin-bottom: 0.25rem;
    }
    .avatar {
        width: 50px;
        height: 50px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .bg-label-primary { background-color: rgba(13,110,253,.2) !important; }
    .bg-label-success { background-color: rgba(40,199,111,.2) !important; }
    .bg-label-danger { background-color: rgba(220,53,69,.2) !important; }
    .bg-label-warning { background-color: rgba(255,193,7,.2) !important; }
    .bg-label-info { background-color: rgba(13,202,240,.2) !important; }
    
    .avatar-online::after {
        content: '';
        position: absolute;
        bottom: 0;
        right: 0;
        width: 12px;
        height: 12px;
        border-radius: 50%;
        border: 2px solid white;
        background-color: #10b981;
        box-shadow: 0 0 0 2px #fff;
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

    @media print {
        .no-print, .layout-menu, .layout-navbar, .content-backdrop { display: none !important; }
        .card { box-shadow: none !important; border: 1px solid #dee2e6; }
    }
    
    @media (max-width: 768px) {
        .timeline { padding-left: 1.5rem; }
        .timeline-dot { left: -1.75rem; }
    }
    </style>
</body>
</html>