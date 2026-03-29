<?php
session_start();
include("../admin/connect.php");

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

// Navbar user info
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

// 🔒 Secure ID & fetch data
if(isset($_GET['id'])){
    $borrow_id = (int)$_GET['id'];
    
    $stmt = $conn->prepare("
        SELECT 
            returned_books.*,
            borrowed_bookss.borrow_date,
            accounts.first_name,
            accounts.last_name,
            accounts.email,
            accounts.phone,
            books.title,
            books.author,
            books.category
        FROM returned_books
        LEFT JOIN borrowed_bookss ON returned_books.book_number = borrowed_bookss.book_number 
            AND returned_books.student_numbers = borrowed_bookss.student_numbers
        LEFT JOIN accounts ON returned_books.student_numbers = accounts.student_numbers
        LEFT JOIN books ON returned_books.book_number = books.book_number
        WHERE returned_books.id = ?
        LIMIT 1
    ");
    $stmt->bind_param("i", $borrow_id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if($result->num_rows > 0){
        $data = $result->fetch_assoc();
    } else {
        die('Record not found');
    }
    $stmt->close();
} else {
    die('No ID specified');
}
?>

<!DOCTYPE html>
<html lang="en" class="layout-menu-fixed layout-compact" data-assets-path="../assets/" data-template="vertical-menu-template-free">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Return Details - Borrowing Management System</title>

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
            <!-- Sidebar (Simplified for Details Page) -->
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
                    <li class="menu-item ">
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
                    <li class="menu-item">
                        <a href="../admin/view/view-borrow-books.php" class="menu-link">
                            <i class="menu-icon icon-base ri ri-contacts-book-2-line"></i>
                            <div>Borrowed Books</div>
                        </a>
                    </li>
                    <li class="menu-item active">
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
                <!-- Modern Navbar -->
                <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme">
                    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-4 me-xl-0 d-xl-none">
                        <a class="nav-link px-0 me-xl-6" href="javascript:void(0)">
                            <i class="icon-base ri ri-menu-line icon-md"></i>
                        </a>
                    </div>

                    <div class="navbar-nav-right d-flex align-items-center w-100 justify-content-end">
                        <ul class="navbar-nav flex-row align-items-center ms-auto">
                            <!-- User Dropdown -->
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

                <!-- Content (ENHANCED ORIGINAL FLOW) -->
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <div class="row">
                            <div class="col-md-12">
                                <!-- Nav Pills (KEEP ORIGINAL) -->
                                <div class="nav-align-top mb-4">
                                    <ul class="nav nav-pills flex-column flex-md-row mb-3 gap-2 gap-lg-0">
                                        <li class="nav-item">
                                            <a class="nav-link active waves-effect waves-light" href="javascript:void(0);">
                                                <i class="icon-base ri ri-file-info-line icon-sm me-2"></i>Return Details
                                            </a>
                                        </li>
                                    </ul>
                                </div>

                                <!-- Main Card (ENHANCED) -->
                                <div class="card mb-4">
                                    <!-- Header with Book Cover -->
                                    <div class="card-header d-flex align-items-center justify-content-between pb-0">
                                        <div class="d-flex align-items-center gap-3">
                                            <div class="flex-shrink-0">
                                                <div class="avatar bg-primary text-white rounded" style="width: 60px; height: 80px;">
                                                    <i class="ri-book-2-line fs-3"></i>
                                                </div>
                                            </div>
                                            <div>
                                                <h4 class="mb-1"><?= htmlspecialchars($data['title']) ?></h4>
                                                <small class="text-muted">Return ID: #<?= str_pad($data['id'], 4, '0', STR_PAD_LEFT) ?></small>
                                            </div>
                                        </div>
                                        <span class="badge <?= strtolower($data['status']) == 'pending' ? 'bg-warning' : 'bg-success' ?>">
                                            <?= ucwords($data['status']) ?>
                                        </span>
                                    </div>

                                    <!-- Account Info (ORIGINAL FLOW ENHANCED) -->
                                    <div class="card-body pt-4">
                                        <div class="row g-4">
                                            <!-- Student Info -->
                                            <div class="col-md-6">
                                                <h6 class="text-primary mb-3"><i class="ri-user-line me-2"></i>Student Information</h6>
                                                <div class="row g-3">
                                                    <div class="col-12">
                                                        <label class="form-label fw-semibold">Student Number</label>
                                                        <div class="form-control-plaintext"><?= htmlspecialchars($data['student_numbers']) ?></div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold">First Name</label>
                                                        <div class="form-control-plaintext"><?= htmlspecialchars($data['first_name'] ?? 'N/A') ?></div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold">Last Name</label>
                                                        <div class="form-control-plaintext"><?= htmlspecialchars($data['last_name'] ?? 'N/A') ?></div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold">Email</label>
                                                        <div class="form-control-plaintext"><?= htmlspecialchars($data['email'] ?? 'N/A') ?></div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold">Phone</label>
                                                        <div class="form-control-plaintext"><?= htmlspecialchars($data['phone'] ?? 'N/A') ?></div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Book Info -->
                                            <div class="col-md-6">
                                                <h6 class="text-primary mb-3"><i class="ri-book-line me-2"></i>Book Information</h6>
                                                <div class="row g-3">
                                                    <div class="col-12">
                                                        <label class="form-label fw-semibold">Book Number</label>
                                                        <div class="form-control-plaintext"><?= htmlspecialchars($data['book_number']) ?></div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold">Author</label>
                                                        <div class="form-control-plaintext"><?= htmlspecialchars($data['author'] ?? 'N/A') ?></div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold">Category</label>
                                                        <div class="form-control-plaintext"><?= htmlspecialchars($data['category'] ?? 'N/A') ?></div>
                                                    </div>
                                                </div>
                                            </div>

                                            <!-- Dates & Status -->
                                            <div class="col-12">
                                                <h6 class="text-primary mb-3"><i class="ri-calendar-line me-2"></i>Transaction Details</h6>
                                                <div class="row g-3">
                                                    <div class="col-md-4">
                                                        <label class="form-label fw-semibold">Borrow Date</label>
                                                        <div class="form-control-plaintext"><?= date('M j, Y', strtotime($data['borrow_date'])) ?></div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label fw-semibold">Due Date</label>
                                                        <div class="form-control-plaintext <?= strtotime($data['due_date']) < strtotime($data['return_book']) ? 'text-danger fw-bold' : '' ?>">
                                                            <?= date('M j, Y', strtotime($data['due_date'])) ?>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-4">
                                                        <label class="form-label fw-semibold">Return Date</label>
                                                        <div class="form-control-plaintext"><?= date('M j, Y', strtotime($data['return_book'])) ?></div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold">Fine</label>
                                                        <div class="form-control-plaintext">
                                                            <strong>₱<?= number_format($data['fine'] ?? 0, 2) ?></strong>
                                                        </div>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold">Status</label>
                                                        <?php 
                                                        $status_badge = strtolower($data['status']);
                                                        $badge_class = match($status_badge) {
                                                            'returned' => 'bg-success',
                                                            'pending' => 'bg-warning',
                                                            'overdue' => 'bg-danger',
                                                            default => 'bg-secondary'
                                                        };
                                                        ?>
                                                        <span class="badge <?= $badge_class ?> fs-6"><?= ucwords($data['status']) ?></span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>

                                        <!-- Action Buttons (ORIGINAL FLOW) -->
                                        <div class="row mt-4 pt-3 border-top">
                                            <div class="col-12 text-end">
                                                <?php if(strtolower($data['status']) == 'pending'): ?>
                                                    <a href="accept.php?id=<?= htmlspecialchars($data['id']) ?>" 
                                                       class="btn btn-success waves-effect me-2">
                                                        <i class="ri-checkbox-circle-line me-1"></i>Accept Return
                                                    </a>
                                                <?php else: ?>
                                                    <span class="badge bg-success fs-6 px-3 py-2 me-2">✅ Completed</span>
                                                <?php endif; ?>
                                                <a href="track-borrowed-books.php" class="btn btn-outline-secondary waves-effect">
                                                    <i class="ri-arrow-left-line me-1"></i><small>Back to List</small>
                                                </a>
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
    <script src="../assets/js/sweetalert2.all.min.js"></script>
    <script src="../assets/js/main.js"></script>

    <!-- Perfect Styles (KEEPING ORIGINAL FLOW) -->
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

        /* Form control plaintext styling */
        .form-control-plaintext {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 0.375rem;
            padding: 0.75rem 1rem;
            font-size: 0.95rem;
            color: #495057;
            min-height: 48px;
            display: flex;
            align-items: center;
        }

        .form-label {
            color: #6c757d;
            font-weight: 600;
            margin-bottom: 0.5rem;
            font-size: 0.9rem;
        }

        /* Card enhancements */
        .card {
            box-shadow: 0 0.125rem 0.25rem rgba(161, 172, 184, 0.2);
            border: 1px solid rgba(0, 0, 0, 0.075);
        }

        .card-header {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-bottom: 1px solid #dee2e6;
        }

        /* Status badges */
        .badge {
            font-weight: 600;
            padding: 0.5em 0.75em;
            font-size: 0.85rem;
        }

        /* Button enhancements */
        .btn {
            border-radius: 0.5rem;
            font-weight: 500;
            padding: 0.625rem 1.25rem;
            transition: all 0.2s ease;
        }

        .btn:hover {
            transform: translateY(-1px);
            box-shadow: 0 0.25rem 0.5rem rgba(0,0,0,0.15);
        }

        /* Nav pills */
        .nav-pills .nav-link {
            border-radius: 0.75rem;
            padding: 0.75rem 1.5rem;
            font-weight: 500;
        }

        .nav-pills .nav-link.active {
            background: linear-gradient(135deg, #10b981, #059669);
            box-shadow: 0 0.25rem 0.5rem rgba(16, 185, 129, 0.3);
        }

        /* Responsive grid */
        @media (max-width: 768px) {
            .row.g-4 > .col-md-6 {
                margin-bottom: 1.5rem;
            }
            
            .card-header .d-flex {
                flex-direction: column;
                gap: 1rem;
                text-align: center;
            }
        }

        /* Print friendly */
        @media print {
            .sidebar, .navbar, .footer {
                display: none !important;
            }
            .card {
                box-shadow: none !important;
                border: none !important;
            }
        }

        /* Hover effects */
        .form-control-plaintext:hover {
            background: #f1f3f4;
            border-color: #dee2e6;
        }

        /* Section headers */
        h6.text-primary {
            position: relative;
            padding-bottom: 0.5rem;
            margin-bottom: 1.5rem;
        }

        h6.text-primary::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 40px;
            height: 3px;
            background: linear-gradient(90deg, #10b981, #059669);
            border-radius: 2px;
        }
    </style>
</body>
</html>