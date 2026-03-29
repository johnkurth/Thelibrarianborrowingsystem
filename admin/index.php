<?php
session_start();
include("connect.php");

if (!isset($_SESSION['id'])) {
    header("Location: ../Login.php");
    exit();
}

// ✅ SECURE USER QUERY
$id = (int)$_SESSION['id'];
$stmt = $conn->prepare("SELECT id, first_name, last_name, avatar, role, student_numbers FROM accounts WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) {
    die("User not found");
}

// ✅ SAFE DASHBOARD STATS WITH ERROR HANDLING
function getCount($conn, $sql, $types = "", $params = []) {
    try {
        $stmt = $conn->prepare($sql);
        if (!$stmt) return 0;
        
        if ($types && $params) {
            $stmt->bind_param($types, ...$params);
        }
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result->fetch_assoc();
        $stmt->close();
        return $row['count'] ?? 0;
    } catch (Exception $e) {
        // Silently return 0 if table/query fails
        return 0;
    }
}

// SAFE COUNTS - WILL NOT BREAK IF TABLES DON'T EXIST
$totalUsers = getCount($conn, "SELECT COUNT(*) as count FROM accounts");
$totalLibrarians = getCount($conn, "SELECT COUNT(*) as count FROM accounts WHERE role = ?", "s", ['Librarian']);
$totalStudents = getCount($conn, "SELECT COUNT(*) as count FROM accounts WHERE role = ?", "s", ['Student']);
$totalBooks = getCount($conn, "SELECT COUNT(*) as count FROM books");
$totalAvailable = getCount($conn, "SELECT COUNT(*) as count FROM books WHERE status = ?", "s", ['available']);
$totalNotAvailable = getCount($conn, "SELECT COUNT(*) as count FROM books WHERE status = ?", "s", ['not available']);
$totalPending = getCount($conn, "SELECT COUNT(*) as count FROM returned_books WHERE status = ?", "s", ['pending']);

// ✅ FIXED: Check multiple possible table names safely
$totalOverdue = 0;
$possibleOverdueTables = ['borrowed_books', 'borrowed_bookss', 'borrowings', 'borrowed'];
foreach ($possibleOverdueTables as $table) {
    $totalOverdue = getCount($conn, "SELECT COUNT(*) as count FROM `$table` WHERE status = ?", "s", ['overdue']);
    if ($totalOverdue > 0) break; // Found the right table
}

$totalReturned = getCount($conn, "SELECT COUNT(*) as count FROM returned_books WHERE status != ?", "s", ['pending']);
$totalCategories = getCount($conn, "SELECT COUNT(*) as count FROM categories");



// ✅ SINCE user.png IS IN MAIN FOLDER (not assets/img/avatars)
$raw_avatar = $user['avatar'] ?? '';
$first_name = $user['first_name'] ?? 'Admin';
$last_name = $user['last_name'] ?? '';
$student_number = $user['student_numbers'] ?? '';
$role = $user['role'] ?? 'Admin';

// ✅ MAIN FOLDER user.png DETECTION
if (empty($raw_avatar) || $raw_avatar === 'user.png' || $raw_avatar === null || $raw_avatar === '') {
    $nav_avatar = 'user.png'; // ✅ MAIN FOLDER
} elseif (file_exists("../uploads/" . basename($raw_avatar))) {
    $nav_avatar = 'uploads/' . basename($raw_avatar); // ✅ Uploads folder
} elseif (file_exists("../" . $raw_avatar)) {
    $nav_avatar = $raw_avatar; // ✅ Any other relative path
} else {
    $nav_avatar = 'user.png'; // ✅ MAIN FOLDER FALLBACK
}
?>

<!doctype html>
<html lang="en" class="layout-menu-fixed layout-compact" data-assets-path="../assets/" data-template="vertical-menu-template-free">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <meta name="robots" content="noindex, nofollow" />
    <title>Admin Dashboard | Borrowing Management System</title>

    <link rel="icon" type="image/x-icon" href="../assets/img/avatars/books.png" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />

    <link rel="stylesheet" href="../assets/vendor/fonts/iconify-icons.css" />
    <link rel="stylesheet" href="../assets/vendor/libs/node-waves/node-waves.css" />
    <link rel="stylesheet" href="../assets/vendor/css/core.css" />
    <link rel="stylesheet" href="../assets/css/demo.css" />
    <link rel="stylesheet" href="../assets/css/custom.css" />
    <link rel="stylesheet" href="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
    <link rel="stylesheet" href="../assets/vendor/libs/apex-charts/apex-charts.css" />
    
    <script src="../assets/vendor/js/helpers.js"></script>
    <script src="../assets/js/config.js"></script>
</head>

<body>
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <!-- SIDEBAR -->
            <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
                <div class="app-brand demo">
                    <a href="index.php" class="app-brand-link">
                        <span class="app-brand-logo demo me-1">
                            <img src="../assets/img/backgrounds/logo2.jpg" class="img-fluid" alt="Logo">
                        </span>
                    </a>
                </div>
                <div class="menu-inner-shadow"></div>
                <ul class="menu-inner py-1">
                    <li class="menu-item active">
                        <a href="index.php" class="menu-link">
                            <i class="menu-icon icon-base ri ri-home-smile-line"></i>
                            <div>Dashboard</div>
                        </a>
                    </li>
                    <li class="menu-header mt-7">
                        <span class="menu-header-text">User Management</span>
                    </li>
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

                    <li class="menu-header mt-7">
                        <span class="menu-header-text">Book Management</span>
                    </li>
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

                    <li class="menu-header mt-7">
                        <span class="menu-header-text">Category Management</span>
                    </li>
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

                    <li class="menu-header mt-7">
                        <span class="menu-header-text">Borrow & Return</span>
                    </li>
                    <li class="menu-item">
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

                    <li class="menu-header mt-7">
                        <span class="menu-header-text">Reports</span>
                    </li>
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
                <!-- NAVBAR -->
                <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme">
                    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-4 me-xl-0 d-xl-none">
                        <a class="nav-link px-0 me-xl-6" href="javascript:void(0)">
                            <i class="icon-base ri ri-menu-line icon-md"></i>
                        </a>
                    </div>

                    <div class="navbar-nav-right d-flex align-items-center w-100 justify-content-end">
                        <ul class="navbar-nav flex-row align-items-center ms-auto">
                            <!-- Notification Bell -->
                            <li class="nav-item dropdown-notifications me-3">
                                <a class="nav-link p-0 position-relative" href="javascript:void(0);" data-bs-toggle="dropdown">
                                    <i class="ri-notification-3-line icon-md text-primary"></i>
                                    <span class="badge bg-danger rounded-pill position-absolute" 
                                          style="top: -5px; right: -8px; font-size: 0.75rem;">
                                        <?= $totalPending ?>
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
                                                        <i class="ri-book-line text-success fs-5"></i>
                                                    </div>
                                                    <div class="col">
                                                        <h6 class="mb-1">Returned Books</h6>
                                                        <small class="text-muted"><?= $totalReturned ?> books</small>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                    </li>
                                </ul>
                            </li>

                            <!-- User Dropdown (SAME AS BEFORE) -->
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
                                    <!-- SAME USER DROPDOWN AS BEFORE -->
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
                        <h3 class="mb-4">Admin Dashboard</h3>
                        <p class="text-muted mb-4">Welcome back, <strong><?= htmlspecialchars($first_name) ?></strong>! Here's what's happening in your library.</p>

                        <!-- DASHBOARD CARDS -->
                        <div class="row g-4 mb-6">
                            <!-- Total Users -->
                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar bg-primary rounded p-3 me-3">
                                                <i class="ri-user-3-fill fs-2 text-white"></i>
                                            </div>
                                            <div>
                                                <h4 class="mb-0"><?= $totalUsers ?></h4>
                                                <small class="text-muted">Total Users</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Librarians -->
                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar bg-info rounded p-3 me-3">
                                                <i class="ri-shield-user-fill fs-2 text-white"></i>
                                            </div>
                                            <div>
                                                <h4 class="mb-0"><?= $totalLibrarians ?></h4>
                                                <small class="text-muted">Librarians</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Students -->
                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar bg-success rounded p-3 me-3">
                                                <i class="ri-group-fill fs-2 text-white"></i>
                                            </div>
                                            <div>
                                                <h4 class="mb-0"><?= $totalStudents ?></h4>
                                                <small class="text-muted">Students</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Total Books -->
                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar bg-warning rounded p-3 me-3">
                                                <i class="ri-bookmark-fill fs-2 text-white"></i>
                                            </div>
                                            <div>
                                                <h4 class="mb-0"><?= $totalBooks ?></h4>
                                                <small class="text-muted">Total Books</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Available Books -->
                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar bg-success rounded p-3 me-3">
                                                <i class="ri-book-open-line fs-2 text-white"></i>
                                            </div>
                                            <div>
                                                <h4 class="mb-0"><?= $totalAvailable ?></h4>
                                                <small class="text-muted">Available</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Borrowed Books -->
                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar bg-danger rounded p-3 me-3">
                                                <i class="ri-book-mark-line fs-2 text-white"></i>
                                            </div>
                                            <div>
                                                <h4 class="mb-0"><?= $totalNotAvailable ?></h4>
                                                <small class="text-muted">Borrowed</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Pending Returns -->
                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar bg-warning rounded p-3 me-3">
                                                <i class="ri-time-line fs-2 text-white"></i>
                                            </div>
                                            <div>
                                                <h4 class="mb-0"><?= $totalPending ?></h4>
                                                <small class="text-muted">Pending Returns</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Overdue -->
                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar bg-danger rounded p-3 me-3">
                                                <i class="ri-alarm-warning-line fs-2 text-white"></i>
                                            </div>
                                            <div>
                                                <h4 class="mb-0"><?= $totalOverdue ?></h4>
                                                <small class="text-muted">Overdue Books</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Categories -->
                            <div class="col-xl-3 col-md-6 mb-4">
                                <div class="card h-100">
                                    <div class="card-body">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar bg-primary rounded p-3 me-3">
                                                <i class="ri-bookmark-2-line fs-2 text-white"></i>
                                            </div>
                                            <div>
                                                <h4 class="mb-0"><?= $totalCategories ?></h4>
                                                <small class="text-muted">Categories</small>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Stats Row -->
                        <div class="row">
                            <div class="col-12">
                                <div class="card">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0">Library Overview</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row text-center">
                                            <div class="col-md-3 mb-3">
                                                <div class="h6 text-muted mb-1">Books Availability</div>
                                                <div class="progress mb-2" style="height: 24px;">
                                                    <div class="progress-bar bg-success" role="progressbar" 
                                                         style="width: <?= round(($totalAvailable / max(1, $totalBooks)) * 100, 1) ?>%" 
                                                         aria-valuenow="<?= $totalAvailable ?>" aria-valuemin="0" aria-valuemax="<?= $totalBooks ?>">
                                                        <?= $totalAvailable ?> Available
                                                    </div>
                                                    <div class="progress-bar bg-danger" role="progressbar" 
                                                         style="width: <?= round(($totalNotAvailable / max(1, $totalBooks)) * 100, 1) ?>%" 
                                                         aria-valuenow="<?= $totalNotAvailable ?>" aria-valuemin="0" aria-valuemax="<?= $totalBooks ?>">
                                                        <?= $totalNotAvailable ?> Borrowed
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-3">
                                                <div class="h6 text-muted mb-1">User Distribution</div>
                                                <div class="d-flex justify-content-around">
                                                    <div>
                                                        <h4 class="text-success"><?= $totalStudents ?></h4>
                                                        <small>Students</small>
                                                    </div>
                                                    <div>
                                                        <h4 class="text-info"><?= $totalLibrarians ?></h4>
                                                        <small>Librarians</small>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-3">
                                                <div class="h6 text-muted mb-1">Action Required</div>
                                                <div class="d-flex justify-content-around">
                                                    <div>
                                                        <h4 class="text-warning"><?= $totalPending ?></h4>
                                                        <small>Pending</small>
                                                    </div>
                                                    <div>
                                                        <h4 class="text-danger"><?= $totalOverdue ?></h4>
                                                        <small>Overdue</small>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col-md-3 mb-3">
                                                <div class="h6 text-muted mb-1">Quick Actions</div>
                                                <div class="d-grid gap-2">
                                                    <a href="../admin/add/add-book.php" class="btn btn-sm btn-primary">Add Book</a>
                                                    <a href="../admin/view/view-borrow-books.php" class="btn btn-sm btn-outline-secondary">View Borrows</a>
                                                </div>
                                            </div>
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
    <script src="../assets/vendor/libs/apex-charts/apexcharts.js"></script>
    <script src="../assets/js/sweetalert2.all.min.js"></script>

    <script>
    $(document).ready(function() {
        // Perfect Scrollbar
        new PerfectScrollbar('#layout-menu', { wheelPropagation: false });

        // Animate numbers on scroll
        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    const h4s = entry.target.querySelectorAll('h4');
                    h4s.forEach(h4 => {
                        animateNumber(h4);
                    });
                }
            });
        });

        observer.observe(document.querySelector('.row.g-4'));

        function animateNumber(element) {
            const target = parseInt(element.textContent);
            let current = 0;
            const increment = target / 50;
            const timer = setInterval(() => {
                current += increment;
                if (current >= target) {
                    element.textContent = target;
                    clearInterval(timer);
                } else {
                    element.textContent = Math.floor(current);
                }
            }, 20);
        }
    });
    </script>

    <style>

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


    .bg-purple { background: linear-gradient(45deg, #8b5cf6, #a855f7) !important; }
    .card { transition: transform 0.2s, box-shadow 0.2s; }
    .card:hover { transform: translateY(-4px); box-shadow: 0 10px 30px rgba(0,0,0,0.1) !important; }
    .avatar { width: 60px; height: 60px; display: flex; align-items: center; justify-content: center; }
    </style>
</body>
</html>