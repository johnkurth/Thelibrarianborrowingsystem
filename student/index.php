<?php
session_start();
include("../admin/connect.php");

if (!isset($_SESSION['id'])) {
    header("Location: ../Login.php");
    exit();
}

// ✅ SECURE USER QUERY
$id = (int)$_SESSION['id'];
$stmt = $conn->prepare("SELECT * FROM accounts WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) {
    die("User not found");
}

// Navbar user info
$first_name = $user['first_name'] ?? 'Student';
$last_name = $user['last_name'] ?? '';
$nav_avatar = !empty($user['avatar']) ? $user['avatar'] : 'user.png';
$student_number = $user['student_numbers'] ?? '';
$role = $user['role'] ?? 'Student';

// ===== STUDENT-SPECIFIC STATS =====
// Books borrowed by this student
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM borrowed_bookss WHERE student_numbers = ? AND status != 'returned'");
$stmt->bind_param("i", $id);
$stmt->execute();
$borrowed_books = $stmt->get_result()->fetch_assoc()['count'] ?? 0;
$stmt->close();

// Pending returns for this student
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM returned_books WHERE student_numbers = ? AND status = 'pending'");
$stmt->bind_param("i", $id);
$stmt->execute();
$pending_returns = $stmt->get_result()->fetch_assoc()['count'] ?? 0;
$stmt->close();

// Overdue books for this student
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM borrowed_bookss WHERE student_numbers = ? AND status = 'overdue'");
$stmt->bind_param("i", $id);
$stmt->execute();
$overdue_books = $stmt->get_result()->fetch_assoc()['count'] ?? 0;
$stmt->close();

// Total available books in library
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM books WHERE available_copies > 0");
$stmt->execute();
$total_available = $stmt->get_result()->fetch_assoc()['count'] ?? 0;
$stmt->close();

// Total categories
$stmt = $conn->prepare("SELECT COUNT(*) as count FROM categories");
$stmt->execute();
$total_categories = $stmt->get_result()->fetch_assoc()['count'] ?? 0;
$stmt->close();
?>

<!doctype html>
<html lang="en" class="layout-menu-fixed layout-compact" data-assets-path="../assets/" data-template="vertical-menu-template-free">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <meta name="robots" content="noindex, nofollow" />
    <title>Student Dashboard | Library System</title>

    <!-- Favicon & Fonts -->
    <link rel="icon" type="image/x-icon" href="../assets/img/avatars/books.png" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="../assets/vendor/fonts/iconify-icons.css" />
    <link rel="stylesheet" href="../assets/vendor/libs/node-waves/node-waves.css" />
    <link rel="stylesheet" href="../assets/vendor/css/core.css" />
    <link rel="stylesheet" href="../assets/css/demo.css" />
    <link rel="stylesheet" href="../assets/css/custom.css" />
    <link rel="stylesheet" href="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
    
    <!-- Helpers -->
    <script src="../assets/vendor/js/helpers.js"></script>
    <script src="../assets/js/config.js"></script>
</head>

<body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <!-- Sidebar (Student menu) -->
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
                    <li class="menu-item active">
                        <a href="index.php" class="menu-link">
                            <i class="menu-icon icon-base ri ri-home-smile-line"></i>
                            <div>Dashboard</div>
                        </a>
                    </li>
                    <li class="menu-header mt-7"><span class="menu-header-text">Student Portal</span></li>
                    <li class="menu-item">
                        <a href="view-book.php" class="menu-link">
                            <i class="menu-icon icon-base ri ri-book-shelf-line"></i>
                            <div>View All Books</div>
                        </a>
                    </li> 
                    <li class="menu-item">
                        <a href="borrowed.php" class="menu-link">
                            <i class="menu-icon icon-base ri ri-contacts-book-2-line"></i>
                            <div>My Borrowed Books</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="history.php" class="menu-link">
                            <i class="menu-icon icon-base ri ri-history-line"></i>
                            <div>Borrowing History</div>
                        </a>
                    </li>
                </ul>
            </aside>

            <!-- Layout page -->
            <div class="layout-page">
                <!-- Navbar (PERFECT admin style) -->
                <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme">
                    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-4 me-xl-0 d-xl-none">
                        <a class="nav-link px-0 me-xl-6" href="javascript:void(0)">
                            <i class="icon-base ri ri-menu-line icon-md"></i>
                        </a>
                    </div>

                    <div class="navbar-nav-right d-flex align-items-center w-100 justify-content-end">
                        <ul class="navbar-nav flex-row align-items-center ms-auto">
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
                                                <?= htmlspecialchars($role) ?> • <?= htmlspecialchars($student_number) ?>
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
                                                </div>
                                            </div>
                                        </a>
                                    </li>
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
                        <!-- Breadcrumb -->
                        <div class="row">
                            <div class="col-12">
                                <h4 class="py-3 mb-4">
                                    <span class="text-muted fw-light">Welcome back, </span> 
                                    <strong><?= htmlspecialchars($first_name) ?></strong>
                                </h4>
                            </div>
                        </div>

                        <!-- STUDENT DASHBOARD CARDS -->
                        <div class="row g-4 mb-6">
                            <!-- My Borrowed Books -->
                            <div class="col-lg-3 col-md-6">
                                <div class="card h-100 border-0 shadow-sm">
                                    <div class="card-body d-flex align-items-center">
                                        <div class="flex-shrink-0 bg-primary bg-opacity-10 p-3 rounded-3 me-3">
                                            <i class="ri-contacts-book-2-line text-primary fs-2"></i>
                                        </div>
                                        <div>
                                            <h6 class="card-title mb-1 text-muted">My Borrowed Books</h6>
                                            <h3 class="mb-0 fw-bold"><?= $borrowed_books ?></h3>
                                        </div>
                                    </div>
                                    <a href="borrowed.php" class="card-footer bg-transparent border-0 text-primary text-decoration-none">
                                        View Details <i class="ri-arrow-right-line ms-1"></i>
                                    </a>
                                </div>
                            </div>

                            <!-- Pending Returns -->
                            <div class="col-lg-3 col-md-6">
                                <div class="card h-100 border-0 shadow-sm">
                                    <div class="card-body d-flex align-items-center">
                                        <div class="flex-shrink-0 bg-warning bg-opacity-10 p-3 rounded-3 me-3">
                                            <i class="ri-time-line text-warning fs-2"></i>
                                        </div>
                                        <div>
                                            <h6 class="card-title mb-1 text-muted">Pending Returns</h6>
                                            <h3 class="mb-0 fw-bold"><?= $pending_returns ?></h3>
                                        </div>
                                    </div>
                                    <a href="borrowed.php" class="card-footer bg-transparent border-0 text-warning text-decoration-none">
                                        Manage Returns <i class="ri-arrow-right-line ms-1"></i>
                                    </a>
                                </div>
                            </div>

                            <!-- Overdue Books (ALERT) -->
                            <div class="col-lg-3 col-md-6">
                                <div class="card h-100 border-0 shadow-sm bg-danger bg-opacity-10">
                                    <div class="card-body d-flex align-items-center">
                                        <div class="flex-shrink-0 bg-danger bg-opacity-20 p-3 rounded-3 me-3">
                                            <i class="ri-alarm-warning-line text-danger fs-2"></i>
                                        </div>
                                        <div>
                                            <h6 class="card-title mb-1 text-muted">Overdue Books</h6>
                                            <h3 class="mb-0 fw-bold text-danger"><?= $overdue_books ?></h3>
                                            <?php if($overdue_books > 0): ?>
                                            <small class="text-danger">Please return immediately!</small>
                                            <?php endif; ?>
                                        </div>
                                    </div>
                                    <a href="borrowed.php" class="card-footer bg-transparent border-0 text-danger text-decoration-none">
                                        View Overdue <i class="ri-arrow-right-line ms-1"></i>
                                    </a>
                                </div>
                            </div>

                            <!-- Available Books -->
                            <div class="col-lg-3 col-md-6">
                                <div class="card h-100 border-0 shadow-sm">
                                    <div class="card-body d-flex align-items-center">
                                        <div class="flex-shrink-0 bg-success bg-opacity-10 p-3 rounded-3 me-3">
                                            <i class="ri-book-open-line text-success fs-2"></i>
                                        </div>
                                        <div>
                                            <h6 class="card-title mb-1 text-muted">Available Books</h6>
                                            <h3 class="mb-0 fw-bold"><?= number_format($total_available) ?></h3>
                                        </div>
                                    </div>
                                    <a href="view-book.php" class="card-footer bg-transparent border-0 text-success text-decoration-none">
                                        Browse Books <i class="ri-arrow-right-line ms-1"></i>
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Quick Stats Row -->
                        <div class="row g-4">
                            <!-- Borrowing History -->
                            <div class="col-lg-6">
                                <div class="card h-100">
                                    <div class="card-header d-flex align-items-center">
                                        <h5 class="card-title mb-0">Library Stats</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row text-center">
                                            <div class="col-6 border-end">
                                                <div class="h6 mb-1 text-muted">Total Categories</div>
                                                <div class="h4 fw-bold"><?= $total_categories ?></div>
                                            </div>
                                            <div class="col-6">
                                                <div class="h6 mb-1 text-muted">Your Borrowing Score</div>
                                                <div class="h4 fw-bold text-primary"><?= $borrowed_books + $pending_returns ?></div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Quick Actions -->
                            <div class="col-lg-6">
                                <div class="card h-100">
                                    <div class="card-header d-flex align-items-center">
                                        <h5 class="card-title mb-0">Quick Actions</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="d-grid gap-2">
                                            <a href="view-book.php" class="btn btn-primary">
                                                <i class="ri-book-line me-2"></i>Browse Books
                                            </a>
                                            <a href="borrowed.php" class="btn btn-outline-primary">
                                                <i class="ri-contacts-book-line me-2"></i>My Loans
                                            </a>
                                            <a href="history.php" class="btn btn-outline-secondary">
                                                <i class="ri-history-line me-2"></i>History
                                            </a>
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
                                    © <script>document.write(new Date().getFullYear());</script> Library Management System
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

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        new PerfectScrollbar('#layout-menu', { wheelPropagation: false });
    });
    </script>

    <style>
      /* PERFECT ADMIN STYLING */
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

      .card {
          transition: all 0.3s ease;
          border: none !important;
      }

      .card:hover {
          transform: translateY(-4px);
          box-shadow: 0 20px 40px rgba(0,0,0,0.1) !important;
      }

      .btn {
          transition: all 0.2s ease;
      }
    </style>
</body>
</html>