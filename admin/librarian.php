<?php
session_start();
include("connect.php");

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

// ✅ NOTIFICATION COUNTS QUERY - FIXES UNDEFINED VARIABLES
$totalPending = 0;
$totalReturned = 0;

// Check if borrow_books table exists and get counts
$checkTable = $conn->query("SHOW TABLES LIKE 'borrow_books'");
if ($checkTable && $checkTable->num_rows > 0) {
    // Pending returns
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM borrow_books WHERE status = 'pending'");
    if ($stmt) {
        $stmt->execute();
        $resultPending = $stmt->get_result();
        $totalPending = $resultPending->fetch_assoc()['count'];
        $stmt->close();
    }
    
    // Returned books
    $stmt = $conn->prepare("SELECT COUNT(*) as count FROM borrow_books WHERE status = 'returned'");
    if ($stmt) {
        $stmt->execute();
        $resultReturned = $stmt->get_result();
        $totalReturned = $resultReturned->fetch_assoc()['count'];
        $stmt->close();
    }
}

// ✅ SECURE SEARCH QUERY
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$sql = "SELECT * FROM accounts WHERE role = 'librarian'";
$params = [];
$types = "";

if (!empty($search)) {
    $like = "%$search%";
    $sql .= " AND (student_numbers LIKE ? OR first_name LIKE ? OR last_name LIKE ? OR email LIKE ? OR username LIKE ?)";
    $params = [$like, $like, $like, $like, $like];
    $types = "sssss";
}

$sql .= " ORDER BY id ASC";

$stmt = $conn->prepare($sql);
if (!empty($search)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<!doctype html>
<html lang="en" class="layout-menu-fixed layout-compact" data-assets-path="../assets/" data-template="vertical-menu-template-free">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <meta name="robots" content="noindex, nofollow" />
    <title>Manage Borrowers | Library System</title>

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
    <link rel="stylesheet" href="../assets/vendor/libs/apex-charts/apex-charts.css" />
    
    <!-- Helpers -->
    <script src="../assets/vendor/js/helpers.js"></script>
    <script src="../assets/js/config.js"></script>
</head>

<body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <!-- Sidebar -->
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
                    <li class="menu-item active">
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

            <!-- Layout page -->
            <div class="layout-page">
                <!-- ✅ PERFECT NAVBAR WITH DYNAMIC AVATAR -->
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
                        <div class="row">
                            <div class="col-12">
                                <h4 class="py-3 mb-4">
                                    <span class="text-muted fw-light">User Management /</span> Manage Borrowers
                                </h4>
                            </div>
                        </div>

                        <!-- Search Form + Table -->
                        <div class="card">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5 class="mb-0">Borrower Records (<?= $result->num_rows ?> found)</h5>
                                <div class="d-flex gap-2">
                                    <form method="GET" class="d-flex">
                                        <input type="text" name="search" class="form-control w-100" 
                                               placeholder="Search by name, student #, email..." 
                                               value="<?= htmlspecialchars($search) ?>" style="min-width: 250px;">
                                        <button type="submit" class="btn btn-primary ms-2">
                                            <i class="ri-search-line me-1"></i>Search
                                        </button>
                                        <?php if ($search): ?>
                                            <a href="borrower.php" class="btn btn-outline-secondary ms-1">
                                                <i class="ri-close-line"></i> Clear
                                            </a>
                                        <?php endif; ?>
                                    </form>
                                </div>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive text-nowrap">
                                    <table class="table table-hover">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>Avatar</th>
                                                <th>Student #</th>
                                                <th>Name</th>
                                                <th>Email</th>
                                                <th>Phone</th>
                                                <th>Username</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody class="table-group-divider">
                                            <?php if ($result->num_rows > 0): ?>
                                                <?php while ($row = $result->fetch_assoc()): ?>
                                                    <tr>
                                                        <td>
                                                            <div class="avatar avatar-sm me-3">
                                                                <img src="../assets/img/avatars/1.png" 
                                                                     alt="<?= htmlspecialchars($row['first_name']) ?>"
                                                                     class="rounded-circle" 
                                                                     style="width: 40px; height: 40px; object-fit: cover;"
                                                                     onerror="this.src='../user.png'">
                                                            </div>
                                                        </td>
                                                        <td><strong><?= htmlspecialchars($row['student_numbers']) ?></strong></td>
                                                        <td>
                                                            <div>
                                                                <div class="fw-semibold"><?= htmlspecialchars($row['first_name'] . ' ' . $row['last_name']) ?></div>
                                                                <small class="text-muted"><?= htmlspecialchars($row['role']) ?></small>
                                                            </div>
                                                        </td>
                                                        <td><?= htmlspecialchars($row['email']) ?></td>
                                                        <td><?= htmlspecialchars($row['phone']) ?></td>
                                                        <td><code><?= htmlspecialchars($row['username']) ?></code></td>
                                                        <td>
                                                            <span class="badge <?= $row['status'] == 'active' ? 'bg-success' : 'bg-danger' ?>">
                                                                <?= ucfirst($row['status']) ?>
                                                            </span>
                                                        </td>
                                                        <td>
                                                            <div class="dropdown">
                                                                <button class="btn p-0 dropdown-toggle hide-arrow" data-bs-toggle="dropdown">
                                                                    <i class="ri-more-2-fill icon-md"></i>
                                                                </button>
                                                                <ul class="dropdown-menu">
                                                                    <li><a class="dropdown-item" href="../admin/update/update-user.php?id=<?= $row['id'] ?>">
                                                                        <i class="ri-edit-line me-2"></i>Edit</a></li>
                                                                    <li><a class="dropdown-item text-danger" href="../admin/delete/delete-student.php?id=<?= $row['id'] ?>" 
                                                                           onclick="return confirm('Delete <?= htmlspecialchars($row['first_name']) ?>?')">
                                                                        <i class="ri-delete-bin-line me-2"></i>Delete</a></li>
                                                                </ul>
                                                            </div>
                                                        </td>
                                                    </tr>
                                                <?php endwhile; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="8" class="text-center py-5">
                                                        <div class="text-muted">
                                                            <i class="ri-search-eye-line fs-1 d-block mb-3"></i>
                                                            <h5>No borrowers found</h5>
                                                            <p class="mb-0">Try adjusting your search terms</p>
                                                        </div>
                                                    </td>
                                                </tr>
                                            <?php endif; ?>
                                        </tbody>
                                    </table>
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
    <script src="../assets/vendor/libs/apex-charts/apexcharts.js"></script>

    <!-- ✅ PERFECT PROFILE PIC SCRIPT -->
    <script>
    function fixProfilePic(img) {
        img.onerror = null;
        console.log('Profile pic failed:', img.src);
        
        // Fallback 1: Main folder user.png (YOUR LOCATION)
        img.src = '../user.png';
        img.onerror = function() {
            // Fallback 2: Assets backup
            img.src = '../assets/img/avatars/1.png';
            img.onerror = function() {
                // Ultimate fallback: Gradient avatar
                img.style.background = 'linear-gradient(135deg, #667eea 0%, #764ba2 100%)';
                img.style.color = 'white';
                img.style.display = 'flex';
                img.style.alignItems = 'center';
                img.style.justifyContent = 'center';
                img.style.fontWeight = 'bold';
                img.style.fontSize = '16px';
                img.textContent = 'U';
            };
        };
    }

    // Search on Enter key
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.querySelector('input[name="search"]');
        if (searchInput) {
            searchInput.addEventListener('keypress', function(e) {
                if (e.key === 'Enter') {
                    this.form.submit();
                }
            });
        }

        // Perfect scrollbar
        new PerfectScrollbar('#layout-menu', { wheelPropagation: false });
    });
    </script>

    <!-- ✅ STYLES -->
    <style>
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
    
    .profile-avatar {
        object-fit: cover !important;
    }
    
    .table-hover tbody tr:hover {
        background-color: rgba(0,0,0,.025);
    }
    
    .dropdown-menu {
        box-shadow: 0 0.25rem 1rem rgba(161, 172, 184, 0.45);
    }
    
    .badge {
        font-weight: 600;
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
    
    @media (max-width: 768px) {
        .navbar-nav-right {
            flex-direction: column !important;
            gap: 1rem;
        }
    }
    </style>
</body>
</html>