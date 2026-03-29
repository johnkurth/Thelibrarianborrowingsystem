<?php
session_start();
include("../connect.php");

// ✅ SECURE SESSION CHECK
if (!isset($_SESSION['id'])) {
    header("Location: ../../Login.php");
    exit();
}

$id = (int)$_SESSION['id'];

// ✅ SECURE USER QUERY
$user_query = $conn->prepare("SELECT * FROM accounts WHERE id = ?");
$user_query->bind_param("i", $id);
$user_query->execute();
$user = $user_query->get_result()->fetch_assoc();
$user_query->close();

if (!$user) {
    die("User not found");
}

$raw_avatar = $user['avatar'] ?? '';
$first_name = $user['first_name'] ?? 'Admin';
$last_name = $user['last_name'] ?? '';
$student_number = $user['student_numbers'] ?? '';
$role = $user['role'] ?? 'Admin';

// ✅ MAIN FOLDER user.png DETECTION
if (empty($raw_avatar) || $raw_avatar === 'user.png' || $raw_avatar === null || $raw_avatar === '') {
    $nav_avatar = 'user.png';
} elseif (file_exists("../uploads/" . basename($raw_avatar))) {
    $nav_avatar = 'uploads/' . basename($raw_avatar);
} elseif (file_exists("../" . $raw_avatar)) {
    $nav_avatar = $raw_avatar;
} else {
    $nav_avatar = 'user.png';
}

// ✅ FORM PROCESSING
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $snumber = trim($_POST['snumber']);
    $first_name_post = trim($_POST['first_name']);
    $last_name_post = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $username = trim($_POST['username']);
    $password = trim($_POST['password']);
    $role_post = trim($_POST['role']);
    $status = 'Active';

    $allowed_roles = ['librarian', 'student'];

    if (!in_array($role_post, $allowed_roles)) {
        echo "<script>alert('Invalid Role!'); window.history.back();</script>";
        exit();
    }

    // ✅ CHECK DUPLICATE STUDENT NUMBER
    $check = $conn->prepare("SELECT * FROM accounts WHERE student_numbers = ?");
    $check->bind_param("s", $snumber);
    $check->execute();
    $result = $check->get_result();

    if ($result->num_rows > 0) {
        echo "<script>alert('Student Number already exists!'); window.history.back();</script>";
    } else {
        // ✅ SECURE INSERT
        $hashed_password = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare("INSERT INTO accounts(student_numbers,first_name,last_name,email,phone,username,password,role,status) VALUES(?,?,?,?,?,?,?,?,?)");
        $stmt->bind_param("sssssssss", $snumber, $first_name_post, $last_name_post, $email, $phone, $username, $hashed_password, $role_post, $status);

        if ($stmt->execute()) {
            $redirect = ($role_post == 'librarian') ? '../librarian.php' : '../borrower.php';
            echo "<script>alert('User added successfully!'); window.location.href='$redirect';</script>";
        } else {
            echo "<script>alert('Error: " . addslashes($stmt->error) . "');</script>";
        }
        $stmt->close();
    }
    $check->close();
}
?>

<!doctype html>
<html lang="en" class="layout-menu-fixed layout-compact" data-assets-path="../../assets/" data-template="vertical-menu-template-free">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <meta name="robots" content="noindex, nofollow" />
    <title>Add User | Library System</title>

    <!-- Favicon & Fonts -->
    <link rel="icon" type="image/x-icon" href="../assets/img/avatars/books.png" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="../../assets/vendor/fonts/iconify-icons.css" />
    <link rel="stylesheet" href="../../assets/vendor/libs/node-waves/node-waves.css" />
    <link rel="stylesheet" href="../../assets/vendor/css/core.css" />
    <link rel="stylesheet" href="../../assets/css/demo.css" />
    <link rel="stylesheet" href="../../assets/css/custom.css" />
    <link rel="stylesheet" href="../../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />
    
    <!-- Helpers -->
    <script src="../../assets/vendor/js/helpers.js"></script>
    <script src="../../assets/js/config.js"></script>
</head>

<body>
    <!-- Layout wrapper -->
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
                    <li class="menu-item active">
                        <a href="add-user.php" class="menu-link">
                            <i class="menu-icon icon-base ri ri-user-add-line"></i>
                            <div>Add User</div>
                        </a>
                    </li>
                    <li class="menu-header mt-7"><span class="menu-header-text">Book Management</span></li>
                    <li class="menu-item"><a href="../view/view-book.php" class="menu-link"><i class="menu-icon icon-base ri ri-book-shelf-line"></i><div>View Books</div></a></li>
                    <li class="menu-item"><a href="add-book.php" class="menu-link"><i class="menu-icon icon-base ri ri-add-circle-line"></i><div>Add Book</div></a></li>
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

            <!-- Layout page -->
            <div class="layout-page">
                <!-- Navbar -->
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
                                            <img src="../../uploads/<?= htmlspecialchars($nav_avatar) ?>" 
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
                                                        <img src="../../uploads/<?= htmlspecialchars($nav_avatar) ?>" 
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
                        <!-- Breadcrumb -->
                        <div class="row">
                            <div class="col-12">
                                <h4 class="py-3 mb-4">
                                    <span class="text-muted fw-light">User Management /</span> Add User
                                </h4>
                            </div>
                        </div>

                        <!-- Form Card -->
                        <div class="row">
                            <div class="col-xl-8">
                                <div class="card">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0">User Details</h5>
                                    </div>
                                    <div class="card-body">
                                        <form action="add-user.php" method="POST">
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <div class="form-floating form-floating-outline">
                                                        <input type="text" required name="snumber" class="form-control" id="snumber" placeholder="220001" />
                                                        <label for="snumber">Student/Librarian Number *</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <div class="form-floating form-floating-outline">
                                                        <input type="text" required name="first_name" class="form-control" id="first_name" placeholder="John" />
                                                        <label for="first_name">First Name *</label>
                                                    </div>
                                                </div>
                                            </div>
                                            
                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <div class="form-floating form-floating-outline">
                                                        <input type="text" required name="last_name" class="form-control" id="last_name" placeholder="Doe" />
                                                        <label for="last_name">Last Name *</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <div class="form-floating form-floating-outline">
                                                        <input type="email" required name="email" class="form-control" id="email" placeholder="john@example.com" />
                                                        <label for="email">Email *</label>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <div class="form-floating form-floating-outline">
                                                        <input type="text" required maxlength="11" pattern="[0-9]{11}" name="phone" class="form-control phone-mask" id="phone" placeholder="09123456789" />
                                                        <label for="phone">Phone Number *</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <div class="form-floating form-floating-outline">
                                                        <input type="text" required name="username" class="form-control" id="username" placeholder="johndoe" />
                                                        <label for="username">Username *</label>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6 mb-3">
                                                    <div class="form-floating form-floating-outline">
                                                        <input type="password" required name="password" class="form-control" id="password" placeholder="Password123" />
                                                        <label for="password">Password *</label>
                                                    </div>
                                                </div>
                                                <div class="col-md-6 mb-3">
                                                    <div class="form-floating form-floating-outline">
                                                        <select name="role" class="form-select" id="role" required>
                                                            <option value="" disabled selected>Select Role</option>
                                                            <option value="student">Student</option>
                                                            <option value="librarian">Librarian</option>
                                                        </select>
                                                        <label for="role">Role *</label>
                                                    </div>
                                                </div>
                                            </div>

                                            <div class="d-flex gap-2 pt-3">
                                                <button type="submit" class="btn btn-primary">
                                                    <i class="ri-user-add-line me-2"></i>Add User
                                                </button>
                                                <a href="../borrower.php" class="btn btn-outline-secondary">
                                                    <i class="ri-arrow-left-line me-2"></i>Cancel
                                                </a>
                                            </div>
                                        </form>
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
    <script src="../../assets/vendor/libs/jquery/jquery.js"></script>
    <script src="../../assets/vendor/libs/popper/popper.js"></script>
    <script src="../../assets/vendor/js/bootstrap.js"></script>
    <script src="../../assets/vendor/libs/node-waves/node-waves.js"></script>
    <script src="../../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="../../assets/vendor/js/menu.js"></script>

        <script>
document.addEventListener('DOMContentLoaded', function() {
    // REMOVED PHONE MASK - PLAIN DIGITS ONLY
    const phoneInput = document.getElementById('phone');
    if (phoneInput) {
        phoneInput.addEventListener('input', function(e) {
            // Only allow digits, max 11 chars
            e.target.value = e.target.value.replace(/\D/g, '').slice(0, 11);
        });
    }

    new PerfectScrollbar('#layout-menu', { wheelPropagation: false });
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

    .form-floating > .form-control:focus ~ label,
    .form-floating > .form-select:focus ~ label {
        color: #697a8d;
    }
    .phone-mask {
        font-family: 'Courier New', monospace;
    }
    </style>
</body>
</html>