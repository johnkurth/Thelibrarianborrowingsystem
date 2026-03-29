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

// ✅ UPDATE BOOK (ADDED)
if (isset($_POST['update_book'])) {

    $book_id = (int)$_POST['book_id'];
    $book_number = trim($_POST['book_number']);
    $title = trim($_POST['title']);
    $author = trim($_POST['author']);
    $publisher = trim($_POST['publisher']);
    $publication_year = !empty($_POST['publication_year']) ? (int)$_POST['publication_year'] : null;
    $category = trim($_POST['category']);
    $available_copies = (int)$_POST['available_copies'];

    // ✅ CHECK DUPLICATE BOOK NUMBER
    $check = $conn->prepare("SELECT id FROM books WHERE book_number = ? AND id != ?");
    $check->bind_param("si", $book_number, $book_id);
    $check->execute();
    $check_result = $check->get_result();

    if ($check_result->num_rows > 0) {
        header("Location: ?id=$book_id&book_number_error=Book number already exists!");
        exit();
    }
    $check->close();

    // ✅ UPDATE QUERY
    $stmt = $conn->prepare("UPDATE books 
        SET book_number = ?, 
            title = ?, 
            author = ?, 
            publisher = ?, 
            publication_year = ?, 
            category = ?, 
            available_copies = ?
        WHERE id = ?");

    $stmt->bind_param(
        "ssssissi",
        $book_number,
        $title,
        $author,
        $publisher,
        $publication_year,
        $category,
        $available_copies,
        $book_id
    );

    if ($stmt->execute()) {
        echo "<script>
                alert('Book updated successfully!');
                window.location.href='view-book.php';
              </script>";
        exit();
    } else {
        echo "<script>
                alert('Update failed!');
              </script>";
    }

    $stmt->close();
}

// ✅ SECURE BOOK QUERY
if (!isset($_GET['id'])) {
    header("Location: view-book.php");
    exit();
}

$book_id = (int)$_GET['id'];

$stmt = $conn->prepare("SELECT * FROM books WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $book_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 0) {
    echo "<script> 
            alert('No Record Found!'); 
            window.location.href='view-book.php'; 
          </script>";
    exit();
}

$row = $result->fetch_assoc();
$stmt->close();

// ✅ NOTIFICATION COUNTS FOR NAVBAR
function getCount($conn, $sql) {
    $stmt = $conn->prepare($sql);
    $stmt->execute();
    $result = $stmt->get_result();
    $row = $result->fetch_assoc();
    $stmt->close();
    return $row['count'] ?? 0;
}

$totalPending = getCount($conn, "SELECT COUNT(*) as count FROM returned_books WHERE status = 'pending'");
$totalReturned = getCount($conn, "SELECT COUNT(*) as count FROM returned_books WHERE status = 'completed'");

// ✅ USER INFO FOR NAVBAR
$first_name = $user['first_name'] ?? 'User';
$last_name = $user['last_name'] ?? '';
$nav_avatar = !empty($user['avatar']) ? $user['avatar'] : 'user.png';
$student_number = $user['student_numbers'] ?? 'Student';
$role = $user['role'] ?? 'User';
?>

<!doctype html>
<html lang="en" class="layout-menu-fixed layout-compact" data-assets-path="../assets/" data-template="vertical-menu-template-free">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <meta name="robots" content="noindex, nofollow" />
    <title>Edit Book - #<?= htmlspecialchars($row['id']) ?> | Borrowing Management System</title>

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="../assets/img/avatars/books.png" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />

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
            <!-- SIDEBAR -->
            <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
                <div class="app-brand demo">
                    <a href="index.php" class="app-brand-link">
                        <span class="app-brand-logo demo me-1">
                            <img src="../assets/img/backgrounds/logo2.jpg" class="img-fluid" alt="">
                        </span>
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
                    <li class="menu-header mt-7">
                        <span class="menu-header-text">Book Management</span>
                    </li>
                    <li class="menu-item">
                        <a href="view-book.php" class="menu-link active">
                            <i class="menu-icon icon-base ri ri-book-line"></i>
                            <div>View Books</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="add-book.php" class="menu-link">
                            <i class="menu-icon icon-base ri ri-add-circle-line"></i>
                            <div>Add Book</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="Borrowed-books.php" class="menu-link">
                            <i class="menu-icon icon-base ri ri-contacts-book-2-line"></i>
                            <div>Borrowed Books</div>
                        </a>
                    </li>
                    <li class="menu-item">
                        <a href="track-returned-books.php" class="menu-link">
                            <i class="menu-icon icon-base ri ri-calendar-schedule-line"></i>
                            <div>Track Returned Books</div>
                        </a>
                    </li>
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
                                    <li><a class="dropdown-item" href="view-profile.php"><i class="icon-base ri ri-user-line icon-md me-3 text-primary"></i>My Profile</a></li>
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

                <!-- Content wrapper -->
                <div class="content-wrapper">
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <!-- Page Header -->
                        <div class="row mb-4">
                            <div class="col-12">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div>
                                        <h3 class="mb-1">Edit Book</h3>
                                        <small class="text-muted">Book ID: #<?= htmlspecialchars($row['id']) ?> | <?= htmlspecialchars($row['title']) ?></small>
                                    </div>
                                    <a href="view-book.php" class="btn btn-outline-secondary">
                                        <i class="ri-arrow-left-line me-1"></i>Back to Books
                                    </a>
                                </div>
                            </div>
                        </div>

                        <!-- Edit Form -->
                        <div class="row">
                            <div class="col-lg-8 col-xl-6">
                                <div class="card">
                                    <div class="card-header d-flex justify-content-between align-items-center">
                                        <h5 class="mb-0"><i class="ri-edit-2-line text-primary me-2"></i>Update Book Details</h5>
                                    </div>
                                    <div class="card-body">
                                        <form action="update-book.php" method="POST" enctype="multipart/form-data">
                                            <input type="hidden" name="book_id" value="<?= $row['id'] ?>">
                                            
                                            <div class="row mb-3">
                                                <label class="col-sm-4 col-form-label fw-semibold">Book Number <span class="text-danger">*</span></label>
                                                <div class="col-sm-8">
                                                    <input type="text" 
                                                           class="form-control <?= isset($_GET['book_number_error']) ? 'is-invalid' : '' ?>" 
                                                           name="book_number" 
                                                           value="<?= htmlspecialchars($row['book_number']) ?>"
                                                           required>
                                                    <?php if (isset($_GET['book_number_error'])): ?>
                                                        <div class="invalid-feedback"><?= htmlspecialchars($_GET['book_number_error']) ?></div>
                                                    <?php endif; ?>
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <label class="col-sm-4 col-form-label fw-semibold">Title <span class="text-danger">*</span></label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control" name="title" value="<?= htmlspecialchars($row['title']) ?>" required>
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <label class="col-sm-4 col-form-label fw-semibold">Author <span class="text-danger">*</span></label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control" name="author" value="<?= htmlspecialchars($row['author']) ?>" required>
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <label class="col-sm-4 col-form-label fw-semibold">Publisher</label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control" name="publisher" value="<?= htmlspecialchars($row['publisher']) ?>">
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <label class="col-sm-4 col-form-label fw-semibold">Publication Year</label>
                                                <div class="col-sm-8">
                                                    <input type="number" min="1900" max="<?= date('Y') + 5 ?>" class="form-control" name="publication_year" value="<?= htmlspecialchars($row['publication_year']) ?>">
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <label class="col-sm-4 col-form-label fw-semibold">Category</label>
                                                <div class="col-sm-8">
                                                    <input type="text" class="form-control" name="category" value="<?= htmlspecialchars($row['category']) ?>">
                                                </div>
                                            </div>

                                            <div class="row mb-3">
                                                <label class="col-sm-4 col-form-label fw-semibold">Available Copies <span class="text-danger">*</span></label>
                                                <div class="col-sm-8">
                                                    <input type="number" min="0" class="form-control" name="available_copies" value="<?= htmlspecialchars($row['available_copies']) ?>" required>
                                                </div>
                                            </div>

                                            <div class="row justify-content-end">
                                                <div class="col-sm-12">
                                                    <button type="submit" name="update_book" class="btn btn-primary waves-effect waves-light me-2">
                                                        <i class="ri-save-3-line me-1"></i>Save Changes
                                                    </button>
                                                    <a href="view-book.php" class="btn btn-outline-secondary">Cancel</a>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>

                            <!-- Book Summary -->
                            <div class="col-lg-4 col-xl-6">
                                <div class="card h-100">
                                    <div class="card-header">
                                        <h5 class="mb-0">Book Summary</h5>
                                    </div>
                                    <div class="card-body">
                                        <div class="text-center mb-4">
                                            <div class="avatar bg-primary bg-gradient rounded-circle mx-auto mb-3" style="width: 80px; height: 80px;">
                                                <i class="ri-book-3-line fs-1"></i>
                                            </div>
                                            <h4 class="mb-1"><?= htmlspecialchars($row['title']) ?></h4>
                                            <h6 class="text-muted mb-0"><?= htmlspecialchars($row['author']) ?></h6>
                                        </div>
                                        <ul class="list-group list-group-flush">
                                            <li class="list-group-item d-flex justify-content-between">
                                                <span>ID:</span>
                                                <strong>#<?= htmlspecialchars($row['id']) ?></strong>
                                            </li>
                                            <li class="list-group-item d-flex justify-content-between">
                                                <span>Book No:</span>
                                                <strong><?= htmlspecialchars($row['book_number']) ?></strong>
                                            </li>
                                            <li class="list-group-item d-flex justify-content-between">
                                                <span>Available:</span>
                                                <span class="badge <?= $row['available_copies'] > 0 ? 'bg-success' : 'bg-danger' ?>">
                                                    <?= $row['available_copies'] ?> copies
                                                </span>
                                            </li>
                                            <li class="list-group-item d-flex justify-content-between">
                                                <span>Category:</span>
                                                <span class="badge bg-label-primary"><?= htmlspecialchars($row['category']) ?></span>
                                            </li>
                                        </ul>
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

    <script>
    $(document).ready(function() {
        // Perfect Scrollbar init
        new PerfectScrollbar('#layout-menu', { wheelPropagation: false });
        
        // Form validation
        $('form').on('submit', function() {
            const bookNumber = $('input[name="book_number"]').val().trim();
            if (!bookNumber) {
                Swal.fire('Error!', 'Book number is required!', 'error');
                return false;
            }
        });
    });
    </script>
</body>
</html>