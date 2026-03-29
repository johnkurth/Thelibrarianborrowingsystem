<?php
session_start();
include("../connect.php");

if (!isset($_SESSION['id'])) {
    header("Location: ../Login.php");
    exit();
}

// ✅ FIXED: Secure user query
$id = (int)$_SESSION['id'];
$stmt = $conn->prepare("SELECT * FROM accounts WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Navbar user info (EXACT FROM DASHBOARD)
if ($user) {
    $first_name = $user['first_name'] ?? 'User';
    $last_name = $user['last_name'] ?? '';
    $nav_avatar = !empty($user['avatar']) ? $user['avatar'] : 'user.png';
    $student_number = $user['student_numbers'] ?? 'Student';
    $role = $user['role'] ?? 'User';
} else {
    $first_name = 'User';
    $last_name = '';
    $nav_avatar = 'user.png';
    $student_number = 'Student';
    $role = 'User';
}

// 📊 Navbar stats
function getCount($conn, $sql) {
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    $count = $result['count'] ?? 0;
    $stmt->close();
    return $count;
}

$totalPending = getCount($conn, "SELECT COUNT(*) as count FROM returned_books WHERE status = 'pending'");
$totalOverdue = getCount($conn, "SELECT COUNT(*) as count FROM borrowed_bookss WHERE status = 'overdue'");

// 🔒 Secure search params
$search = $_GET['search'] ?? '';
$status = $_GET['status'] ?? '';

// 🔒 Secure borrowed books query
$query = "
SELECT *,
CASE 
    WHEN NOW() > due_date AND status='borrowed' THEN 'overdue'
    ELSE status
END AS current_status
FROM borrowed_bookss
WHERE 1=1
";

$params = [];
$types = "";

if(!empty($search)) {
    $query .= " AND (
        title LIKE ? OR student_numbers LIKE ? OR status LIKE ? OR book_number LIKE ?
    )";
    $search_param = "%$search%";
    $params = [$search_param, $search_param, $search_param, $search_param];
    $types .= "ssss";
}

if(!empty($status)){
    if($status == 'overdue'){
        $query .= " AND NOW() > due_date AND status = 'borrowed'";
    } else {
        $query .= " AND status = ?";
        $params[] = $status;
        $types .= "s";
    }
}

$query .= " ORDER BY borrow_date DESC";

$stmt = $conn->prepare($query);
if (!empty($types)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en" class="layout-menu-fixed layout-compact" data-assets-path="../../assets/" data-template="vertical-menu-template-free">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Borrowed Books - Borrowing Management System</title>

    <link rel="icon" type="image/x-icon" href="../assets/img/avatars/books.png" />
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <link rel="stylesheet" href="../../assets/vendor/fonts/iconify-icons.css">
    <link rel="stylesheet" href="../../assets/vendor/libs/node-waves/node-waves.css">
    <link rel="stylesheet" href="../../assets/vendor/css/core.css">
    <link rel="stylesheet" href="../../assets/css/demo.css">
    <link rel="stylesheet" href="../../assets/css/custom.css">
    <link rel="stylesheet" href="../../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css">
    
    <script src="../../assets/vendor/js/helpers.js"></script>
    <script src="../../assets/js/config.js"></script>
</head>

<body>
    <div class="layout-wrapper layout-content-navbar">
        <div class="layout-container">
            <!-- Sidebar -->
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
                    <li class="menu-item"><a href="../borrower.php" class="menu-link"><i class="menu-icon icon-base ri ri-user-line"></i><div>Manage Borrowers</div></a></li>
                    <li class="menu-item"><a href="../librarian.php" class="menu-link"><i class="menu-icon icon-base ri ri-shield-user-line"></i><div>Manage Librarians</div></a></li>
                    <li class="menu-item">
                        <a href="../add/add-user.php" class="menu-link">
                            <i class="menu-icon icon-base ri ri-user-add-line"></i>
                            <div>Add User</div>
                        </a>
                    </li>
                    <li class="menu-header mt-7"><span class="menu-header-text">Book Management</span></li>
                    <li class="menu-item"><a href="../view/view-book.php" class="menu-link"><i class="menu-icon icon-base ri ri-book-shelf-line"></i><div>View Books</div></a></li>
                    <li class="menu-item"><a href="../add/add-book.php" class="menu-link"><i class="menu-icon icon-base ri ri-add-circle-line"></i><div>Add Book</div></a></li>
                    <li class="menu-header mt-7"><span class="menu-header-text">Category Management</span></li>
                    <li class="menu-item"><a href="../view/view-categ.php" class="menu-link"><i class="menu-icon icon-base ri ri-bookmark-line"></i><div>View Categories</div></a></li>
                    <li class="menu-item"><a href="../add/add-categ.php" class="menu-link"><i class="menu-icon icon-base ri ri-add-circle-line"></i><div>Add Category</div></a></li>
                    <li class="menu-header mt-7"><span class="menu-header-text">Borrow & Return</span></li>
                    <li class="menu-item active"><a href="../view/view-borrow-books.php" class="menu-link"><i class="menu-icon icon-base ri ri-contacts-book-2-line"></i><div>Borrowed Books</div></a></li>
                    <li class="menu-item"><a href="../track-borrowed-books.php" class="menu-link"><i class="menu-icon icon-base ri ri-calendar-schedule-line"></i><div>Returned Books</div></a></li>
                    <li class="menu-header mt-7"><span class="menu-header-text">Reports</span></li>
                    <li class="menu-item"><a href="../view/view-history.php" class="menu-link"><i class="menu-icon icon-base ri ri-history-line"></i><div>Borrowing History</div></a></li>
                    <li class="menu-item"><a href="../overdue.php" class="menu-link"><i class="menu-icon icon-base ri ri-alarm-warning-line"></i><div>Overdue List</div></a></li>
                </ul>
            </aside>

            <div class="layout-page">
                <!-- ✅ DASHBOARD NAVBAR (EXACT) -->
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
                                                        <i class="ri-alarm-warning-line text-danger fs-5"></i>
                                                    </div>
                                                    <div class="col">
                                                        <h6 class="mb-1">Overdue Books</h6>
                                                        <small class="text-muted"><?= $totalOverdue ?> books</small>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                    </li>
                                </ul>
                            </li>

                            <!-- User Dropdown (EXACT FROM DASHBOARD) -->
                            <li class="nav-item navbar-dropdown dropdown-user dropdown">
                                <a class="nav-link dropdown-toggle hide-arrow p-0" href="javascript:void(0);" data-bs-toggle="dropdown">
                                    <div class="d-flex align-items-center gap-2">
                                        <div class="avatar avatar-online position-relative">
                                            <img src="../../uploads/<?= htmlspecialchars($nav_avatar) ?>" 
                                                 alt="<?= htmlspecialchars($first_name) ?>"
                                                 class="w-px-40 h-px-40 rounded-circle object-fit-cover"
                                                 style="width: 40px; height: 40px; object-fit: cover;"
                                                 onerror="this.src='../../assets/img/avatars/1.png'">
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
                                                        <img src="../../uploads/<?= htmlspecialchars($nav_avatar) ?>" 
                                                             alt="<?= htmlspecialchars($first_name) ?>"
                                                             class="w-px-40 h-px-40 rounded-circle object-fit-cover"
                                                             style="width: 40px; height: 40px; object-fit: cover;"
                                                             onerror="this.src='../../assets/img/avatars/1.png'">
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
                                            <a class="btn btn-danger d-flex align-items-center" href="../logout.php">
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
                        <!-- Basic Bootstrap Table -->
                        <h3 class="mb-1">View Borrowed Books</h3>
                        
                        <div class="card">
                            <h5 class="card-header">Record (<?= $result->num_rows ?> records)</h5>
                            <div class="card-body">
                                <!-- Filter Form (Simplified style from 2nd code) -->
                                <form method="GET" class="mb-3 d-flex gap-2 align-items-center">
                                    <input type="text" name="search" class="form-control w-25"
                                           placeholder="Search student or book..."
                                           value="<?= htmlspecialchars($search) ?>">
                                    <select name="status" class="form-select w-25">
                                        <option value="">All Status</option>
                                        <option value="borrowed" <?= ($status=='borrowed')?'selected':'' ?>>Borrowed</option>
                                        <option value="returned" <?= ($status=='returned')?'selected':'' ?>>Returned</option>
                                        <option value="overdue" <?= ($status=='overdue')?'selected':'' ?>>Overdue</option>
                                    </select>
                                    <button type="submit" class="btn btn-primary">Filter</button>
                                </form>
                                
                                <div class="table-responsive text-nowrap">
                                    <table class="table table-bordered table-hover">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>Student number</th>
                                                <th>Book number</th>
                                                <th>Title</th>
                                                <th>Borrow Date</th>
                                                <th>Due Date</th>
                                                <th>Fine</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if($result->num_rows > 0): ?>
                                                <?php while($row = $result->fetch_assoc()): ?>
                                                <tr>
                                                    <td><strong><?= htmlspecialchars($row['student_numbers']) ?></strong></td>
                                                    <td><?= htmlspecialchars($row['book_number']) ?></td>
                                                    <td><?= htmlspecialchars($row['title']) ?></td>
                                                    <td><?= date('M j, Y', strtotime($row['borrow_date'])) ?></td>
                                                    <td>
                                                        <span class="<?= strtotime($row['due_date']) < time() ? 'text-danger fw-bold' : '' ?>">
                                                            <?= date('M j, Y', strtotime($row['due_date'])) ?>
                                                        </span>
                                                    </td>
                                                    <?php
                                                    $fine = 0;
                                                    if($row['current_status'] == 'overdue'){
                                                        $days_late = ceil((time() - strtotime($row['due_date'])) / (60*60*24));
                                                        $fine = $days_late * 10; // ₱10 per day
                                                    }
                                                    ?>
                                                    <td><strong>₱<?= number_format($fine, 2) ?></strong></td>
                                                    <td>
                                                        <?php 
                                                        $status_badge = strtolower($row['current_status']);
                                                        $badge_class = match($status_badge) {
                                                            'returned' => 'bg-success',
                                                            'overdue' => 'bg-danger',
                                                            'borrowed' => 'bg-warning',
                                                            default => 'bg-secondary'
                                                        };
                                                        ?>
                                                        <span class="badge <?= $badge_class ?>"><?= ucwords($row['current_status']) ?></span>
                                                    </td>
                                                    <td>
                                                        <div class="dropdown">
                                                            <button class="btn p-0 dropdown-toggle" data-bs-toggle="dropdown">
                                                                <i class="ri-more-2-fill text-muted"></i>
                                                            </button>
                                                            <ul class="dropdown-menu">
                                                                <li><a class="dropdown-item" href="../info.php?id=<?= htmlspecialchars($row['id']) ?>">
                                                                    <i class="ri-eye-line me-2"></i>View Details
                                                                </a></li>
                                                            </ul>
                                                        </div>
                                                    </td>
                                                </tr>
                                                <?php endwhile; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="8" class="text-center py-5">
                                                        <i class="ri-bookmark-line fs-1 text-muted mb-3 d-block"></i>
                                                        <h5 class="text-muted mb-1">No borrowed books found</h5>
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
    <script src="../../assets/vendor/libs/jquery/jquery.js"></script>
    <script src="../../assets/vendor/libs/popper/popper.js"></script>
    <script src="../../assets/vendor/js/bootstrap.js"></script>
    <script src="../../assets/vendor/libs/node-waves/node-waves.js"></script>
    <script src="../../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="../../assets/vendor/js/menu.js"></script>
    <script src="../../assets/js/sweetalert2.all.min.js"></script>
    <script src="../../assets/js/jquery-4.0.0.min.js"></script>
    <script src="../../assets/vendor/libs/apex-charts/apexcharts.js"></script>
    <script src="../../assets/js/main.js"></script>
    <script src="../../assets/js/dashboards-analytics.js"></script>

    <!-- Navbar Styles -->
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
        
        .navbar-dropdown .dropdown-menu {
            min-width: 280px;
            box-shadow: 0 0.25rem 1rem rgba(161, 172, 184, 0.45);
        }
        .nav-link i { transition: all 0.2s ease; }
        .nav-link:hover i { transform: scale(1.1); }
        
        .badge { font-weight: 600; min-width: 18px; height: 18px; line-height: 18px; }
        
        .table th { font-weight: 600; color: #6c757d; }
        .table-hover tbody tr:hover { background-color: rgba(0,0,0,.025); }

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

        /* Filter form style from 2nd code */
        .d-flex.gap-2 {
            gap: 0.5rem !important;
        }
        
        .w-25 {
            width: 25% !important;
        }
    </style>
</body>
</html>        