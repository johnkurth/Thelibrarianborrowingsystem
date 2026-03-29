<?php
session_start();
include("../connect.php");

if (!isset($_SESSION['id'])) {
    header("Location: ../Login.php");
    exit();
}

// ✅ FIXED: Secure user query with prepared statement
$id = (int)$_SESSION['id'];
$stmt = $conn->prepare("SELECT * FROM accounts WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Get additional user info for navbar (EXACT FROM DASHBOARD)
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

// 🔒 Secure categories query
$cat_stmt = $conn->prepare("SELECT * FROM categories ORDER BY subject ASC");
$cat_stmt->execute();
$cat_result = $cat_stmt->get_result();

if($_SERVER["REQUEST_METHOD"] == "POST"){
    $book_number = trim($_POST['book_number']);
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $publisher = trim($_POST['publisher']);
    $publication_year = trim($_POST['publication_year']);
    $category = trim($_POST['category']);
    $available_copies = (int)trim($_POST['available_copies']);

    // ✅ Check duplicate book number
    $check = $conn->prepare("SELECT * FROM books WHERE book_number = ?");
    $check->bind_param("s", $book_number);
    $check->execute();
    $result = $check->get_result();
    $number = $result->fetch_assoc();

    if($number){ 
        echo "<script>Swal.fire('Error','This Book Number already exists!','error');</script>";
    }else{
        $stmt = $conn->prepare("INSERT INTO books(book_number,title,author,publisher,publication_year,category,available_copies,status) VALUES(?,?,?,?,?,?,?,?)");
        $status = $available_copies > 0 ? 'available' : 'not available';
        $stmt->bind_param("ssssssss", $book_number, $title, $author, $publisher, $publication_year, $category, $available_copies, $status);

        if($stmt->execute()){
            echo "<script>
                Swal.fire({
                    title: 'Success!',
                    text: 'Book added successfully!',
                    icon: 'success',
                    timer: 2000,
                    timerProgressBar: true
                }).then(() => {
                    window.location.href = 'view-book.php';
                });
            </script>";
        }else{
            echo "<script>Swal.fire('Error','Failed to add book: ".$conn->error."','error');</script>";
        }
        $stmt->close();
    }
    $check->close();
}
$cat_stmt->close();
?>

<!DOCTYPE html>
<html lang="en" class="layout-menu-fixed layout-compact" data-assets-path="../../assets/" data-template="vertical-menu-template-free">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>Add Book - Borrowing Management System</title>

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
                    <a href="index.php" class="app-brand-link">
                        <span class="app-brand-logo demo me-1">
                            <img src="../../assets/img/backgrounds/logo2.jpg" class="img-fluid" alt="">
                        </span>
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
                    
            <!-- SIDEBAR -->
             <li class="menu-header mt-7"><span class="menu-header-text">User Management</span></li>
                    <li class="menu-item"><a href="../borrower.php" class="menu-link"><i class="menu-icon icon-base ri ri-user-line"></i><div>Manage Borrowers</div></a></li>
                    <li class="menu-item"><a href="../librarian.php" class="menu-link"><i class="menu-icon icon-base ri ri-shield-user-line"></i><div>Manage Librarians</div></a></li>
                    <li class="menu-item ">
                        <a href="add-user.php" class="menu-link">
                            <i class="menu-icon icon-base ri ri-user-add-line"></i>
                            <div>Add User</div>
                        </a>
                    </li>
                    <li class="menu-header mt-7"><span class="menu-header-text">Book Management</span></li>
                    <li class="menu-item"><a href="../view/view-book.php" class="menu-link"><i class="menu-icon icon-base ri ri-book-shelf-line"></i><div>View Books</div></a></li>
                    <li class="menu-item active"><a href="add-book.php" class="menu-link"><i class="menu-icon icon-base ri ri-add-circle-line"></i><div>Add Book</div></a></li>
                    <li class="menu-header mt-7"><span class="menu-header-text">Category Management</span></li>
                    <li class="menu-item"><a href="../view/view-categ.php" class="menu-link"><i class="menu-icon icon-base ri ri-bookmark-line"></i><div>View Categories</div></a></li>
                    <li class="menu-item"><a href="add-categ.php" class="menu-link"><i class="menu-icon icon-base ri ri-add-circle-line"></i><div>Add Category</div></a></li>
                    <li class="menu-header mt-7"><span class="menu-header-text">Borrow & Return</span></li>
                    <li class="menu-item"><a href="../view/view-borrow-books.php" class="menu-link"><i class="menu-icon icon-base ri ri-contacts-book-2-line"></i><div>Borrowed Books</div></a></li>
                    <li class="menu-item"><a href="../track-borrowed-books.php" class="menu-link"><i class="menu-icon icon-base ri ri-calendar-schedule-line"></i><div>Returned Books</div></a></li>
                    <li class="menu-header mt-7"><span class="menu-header-text">Reports</span></li>
                    <li class="menu-item"><a href="../view/view-history.php" class="menu-link"><i class="menu-icon icon-base ri ri-history-line"></i><div>Borrowing History</div></a></li>
                    <li class="menu-item"><a href="../overdue.php" class="menu-link"><i class="menu-icon icon-base ri ri-alarm-warning-line"></i><div>Overdue List</div></a></li>
                </ul>
            </aside>

            <div class="layout-page">
                <!-- ✅ DASHBOARD NAVBAR -->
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
                        <h3 class="mb-4">Add New Book</h3>
                        
                        <div class="row g-4 mb-6">
                            <div class="col-xl-8">
                                <div class="card h-100">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0">Book Details</h5>
                                        <a href="..//view/view-book.php" class="btn btn-outline-secondary">
                                            <i class="ri-arrow-left-line me-1"></i>View Books
                                        </a>
                                    </div>
                                    <div class="card-body">
                                        <form action="add-book.php" method="POST">
                                            <div class="row g-4">
                                                <div class="col-md-6">
                                                    <label class="form-label">Book Number <span class="text-danger">*</span></label>
                                                    <input type="text" required name="book_number" class="form-control" placeholder="BK-0001">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Quantity <span class="text-danger">*</span></label>
                                                    <input type="number" min="1" required name="available_copies" class="form-control" placeholder="1" value="1">
                                                </div>
                                                <div class="col-12">
                                                    <label class="form-label">Title <span class="text-danger">*</span></label>
                                                    <input type="text" required name="title" class="form-control" placeholder="Enter book title">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Author <span class="text-danger">*</span></label>
                                                    <input type="text" required name="author" class="form-control" placeholder="Enter author name">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Publisher <span class="text-danger">*</span></label>
                                                    <input type="text" required name="publisher" class="form-control" placeholder="Enter publisher">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Publication Year <span class="text-danger">*</span></label>
                                                    <input type="number" min="1900" max="<?= date('Y') ?>" required name="publication_year" class="form-control" placeholder="2024">
                                                </div>
                                                <div class="col-md-6">
                                                    <label class="form-label">Category <span class="text-danger">*</span></label>
                                                    <select name="category" class="form-select" required>
                                                        <option value="">Select Category</option>
                                                        <?php while($row = $cat_result->fetch_assoc()) { ?>
                                                            <option value="<?= htmlspecialchars($row['subject']) ?>"><?= htmlspecialchars($row['subject']) ?></option>
                                                        <?php } ?>
                                                    </select>
                                                </div>
                                            </div>
                                            <div class="mt-4 pt-4 border-top">
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="ri-add-line me-2"></i>Add Book
                                                </button>
                                                <a href="../view/view-book.php" class="btn btn-outline-secondary ms-2">
                                                    Cancel
                                                </a>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xl-4">
                                <div class="card h-100">
                                    <div class="card-header">
                                        <h5 class="mb-0">Quick Stats</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="row text-center">
                                            <div class="col-6 border-end">
                                                <div class="mb-2"><i class="ri-book-line text-primary fs-3"></i></div>
                                                <h4 class="mb-0"><?= getCount($conn, "SELECT COUNT(*) as count FROM books") ?></h4>
                                                <small class="text-muted">Total Books</small>
                                            </div>
                                            <div class="col-6">
                                                <div class="mb-2"><i class="ri-book-open-line text-success fs-3"></i></div>
                                                <h4 class="mb-0"><?= getCount($conn, "SELECT COUNT(*) as count FROM books WHERE status='available'") ?></h4>
                                                <small class="text-muted">Available</small>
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

    <!-- Navbar Styles (EXACT FROM DASHBOARD) -->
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
        
        .nav-link i {
            transition: all 0.2s ease;
        }
        
        .nav-link:hover i {
            transform: scale(1.1);
        }
        
        .badge {
            font-weight: 600;
            min-width: 18px;
            height: 18px;
            line-height: 18px;
        }
        
        .form-floating > .form-control:focus ~ label,
        .form-floating > .form-control:not(:placeholder-shown) ~ label {
            color: #697a8d;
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

    <!-- Custom JS -->
    <script>
        // Form validation
        document.querySelector('form').addEventListener('submit', function(e) {
            const bookNumber = document.querySelector('input[name="book_number"]').value;
            const year = document.querySelector('input[name="publication_year"]').value;
            
            if (bookNumber.length < 3) {
                e.preventDefault();
                Swal.fire('Error', 'Book number must be at least 3 characters', 'error');
                return;
            }
            
            if (year < 1900 || year > <?= date('Y') ?>) {
                e.preventDefault();
                Swal.fire('Error', 'Publication year must be between 1900 and <?= date('Y') ?>', 'error');
                return;
            }
        });

        // Auto-hide empty badges
        document.addEventListener('DOMContentLoaded', function() {
            const badges = document.querySelectorAll('.badge');
            badges.forEach(badge => {
                if (badge.textContent.trim() === '0') {
                    badge.style.display = 'none';
                }
            });
        });
    </script>
</body>
</html>
