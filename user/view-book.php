<?php
session_start();
include("../admin/connect.php");

if (!isset($_SESSION['id'])) {
    header("Location: ../Login.php");
    exit();
}

// ✅ SECURE USER QUERY (admin style)
$id = (int)$_SESSION['id'];
$stmt = $conn->prepare("SELECT * FROM accounts WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$user) {
    die("User not found");
}

// Navbar user info (EXACT admin)
$first_name = $user['first_name'] ?? 'Librarian';
$last_name = $user['last_name'] ?? '';
$nav_avatar = !empty($user['avatar']) ? $user['avatar'] : 'user.png';
$student_number = $user['student_numbers'] ?? '';
$role = $user['role'] ?? 'Librarian';

// 📊 Navbar stats (secure)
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

// GET params
$search = $_GET['search'] ?? '';
$category = $_GET['category'] ?? '';

// ✅ SECURE BOOKS QUERY (admin style)
$sql = "SELECT b.*, c.subject as category_name 
        FROM books b 
        LEFT JOIN categories c ON b.category = c.subject 
        WHERE b.status != 'inactive'";
$params = [];
$types = "";

if (!empty($search)) {
    $sql .= " AND (b.title LIKE ? OR b.author LIKE ? OR b.category LIKE ? OR b.book_number LIKE ?)";
    $search_param = "%$search%";
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
    $params[] = $search_param;
    $types .= "ssss";
}

if (!empty($category)) {
    $sql .= " AND b.category = ?";
    $params[] = $category;
    $types .= "s";
}

$sql .= " ORDER BY b.id DESC";

$stmt = $conn->prepare($sql);
if (!empty($types)) {
    $stmt->bind_param($types, ...$params);
}
$stmt->execute();
$books_result = $stmt->get_result();
?>

<!doctype html>
<html lang="en" class="layout-menu-fixed layout-compact" data-assets-path="../assets/" data-template="vertical-menu-template-free">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <meta name="robots" content="noindex, nofollow" />
    <title>View Books | Library System</title>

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
            <!-- Sidebar (Librarian menu - your links) -->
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
                    <li class="menu-header mt-7"><span class="menu-header-text">Book Management</span></li>
                    <li class="menu-item active">
                        <a href="view-book.php" class="menu-link">
                            <i class="menu-icon icon-base ri ri-book-shelf-line"></i>
                            <div>View Books</div>
                        </a>
                    </li>
                    <li class="menu-item"><a href="add-book.php" class="menu-link"><i class="menu-icon icon-base ri ri-add-circle-line"></i><div>Add Book</div></a></li>
                    <li class="menu-header mt-7"><span class="menu-header-text">Borrow & Return</span></li>
                    <li class="menu-item"><a href="Borrowed-books.php" class="menu-link"><i class="menu-icon icon-base ri ri-contacts-book-2-line"></i><div>Borrowed Books</div></a></li>
                    <li class="menu-item"><a href="track-returned-books.php" class="menu-link"><i class="menu-icon icon-base ri ri-calendar-schedule-line"></i><div>Track Returned Books</div></a></li>
                </ul>
            </aside>

            <!-- Layout page -->
            <div class="layout-page">
                <!-- Navbar (EXACT admin with notifications) -->
                <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme">
                    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-4 me-xl-0 d-xl-none">
                        <a class="nav-link px-0 me-xl-6" href="javascript:void(0)">
                            <i class="icon-base ri ri-menu-line icon-md"></i>
                        </a>
                    </div>

                    <div class="navbar-nav-right d-flex align-items-center w-100 justify-content-end">
                        <ul class="navbar-nav flex-row align-items-center ms-auto">
                            <!-- Notification Bell (your stats) -->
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

                            <!-- User Dropdown (EXACT admin) -->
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
                                    <li>
                                        <a class="dropdown-item" href="view-profile.php">
                                            <i class="icon-base ri ri-user-line icon-md me-3 text-primary"></i>
                                            <span>My Profile</span>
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
                                    <span class="text-muted fw-light">Book Management /</span> View Books
                                </h4>
                            </div>
                        </div>

                        <!-- Filter Form (ENHANCED admin style) -->
                        <div class="card">
                            <h5 class="card-header">Book Records</h5>
                            <div class="card-body">
                                <form method="GET" class="mb-3 d-flex gap-2 align-items-center flex-wrap">
                                    <input type="text" name="search" class="form-control" style="min-width: 300px;"
                                           placeholder="Search by title, author, category, book number..." value="<?= htmlspecialchars($search) ?>">
                                    <select name="category" class="form-select" style="min-width: 200px;">
                                        <option value="">All Categories</option>
                                        <?php
                                        $cat_query = $conn->prepare("SELECT DISTINCT b.category FROM books b ORDER BY b.category ASC");
                                        $cat_query->execute();
                                        $cat_result = $cat_query->get_result();
                                        while($cat = $cat_result->fetch_assoc()){
                                            $selected = ($category === $cat['category']) ? 'selected' : '';
                                            echo "<option value='".htmlspecialchars($cat['category'])."' $selected>".htmlspecialchars($cat['category'])."</option>";
                                        }
                                        $cat_query->close();
                                        ?>
                                    </select>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="ri-search-line me-1"></i>Filter
                                    </button>
                                    <a href="view-book.php" class="btn btn-outline-secondary">
                                        <i class="ri-refresh-line me-1"></i>Clear
                                    </a>
                                </form>

                                <!-- Books Table (PERFECT admin table) -->
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead class="table-dark">
                                            <tr>
                                                <th>Book Number</th>
                                                <th>Title</th>
                                                <th>Author</th>
                                                <th>Publisher</th>
                                                <th>Year</th>
                                                <th>Category</th>
                                                <th>Available</th>
                                                <th>Status</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php if($books_result->num_rows > 0): ?>
                                                <?php while($row = $books_result->fetch_assoc()): ?>
                                                <tr>
                                                    <td><strong><?= htmlspecialchars($row['book_number']) ?></strong></td>
                                                    <td><?= htmlspecialchars($row['title']) ?></td>
                                                    <td><?= htmlspecialchars($row['author']) ?></td>
                                                    <td><?= htmlspecialchars($row['publisher']) ?></td>
                                                    <td><?= htmlspecialchars($row['publication_year']) ?></td>
                                                    <td>
                                                        <span class="badge bg-primary">
                                                            <?= htmlspecialchars($row['category_name'] ?? $row['category']) ?>
                                                        </span>
                                                    </td>
                                                    <td><span class="fw-bold"><?= htmlspecialchars($row['available_copies']) ?></span></td>
                                                    <td>
                                                        <?php 
                                                        // Your librarian status logic
                                                        $status = $row['available_copies'] > 0 ? 'available' : 'not available';
                                                        $statusClass = $status === 'available' ? 'bg-success' : 'bg-danger';
                                                        ?>
                                                        <span class="badge <?= $statusClass ?>"><?= ucfirst(htmlspecialchars($status)) ?></span>
                                                    </td>
                                                    <td>
                                                      <!-- ✅ LIBRARIAN ACTIONS (your original functionality) -->
                                                      <div class="dropdown">
                                                          <button class="btn btn-sm btn-icon btn-outline-primary dropdown-toggle" 
                                                                  type="button" 
                                                                  data-bs-toggle="dropdown" 
                                                                  aria-expanded="false">
                                                              <i class="ri-more-2-fill"></i>
                                                          </button>
                                                          <ul class="dropdown-menu dropdown-menu-end">
                                                              <li>
                                                                  <a class="dropdown-item" href="update-book.php?id=<?= $row['id'] ?>"
                                                                     onclick="return confirm('Are you sure you want to update this book?')">
                                                                      <i class="ri-edit-2-line me-2"></i>Update Book
                                                                  </a>
                                                              </li>
                                                              <?php if($row['status'] !== 'inactive'): ?>
                                                              <li><hr class="dropdown-divider"></li>
                                                              <li>
                                                                  <a class="dropdown-item text-danger" href="deactivate-book.php?id=<?= $row['id'] ?>"
                                                                     onclick="return confirm('Are you sure you want to deactivate this book?')">
                                                                      <i class="ri-delete-bin-line me-2"></i>Delete
                                                                  </a>
                                                              <?php endif; ?>
                                                          </ul>
                                                      </div>
                                                  </td>
                                                </tr>
                                                <?php endwhile; ?>
                                            <?php else: ?>
                                                <tr>
                                                    <td colspan="9" class="text-center py-5">
                                                        <i class="ri-book-line text-muted fs-1 mb-3 d-block"></i>
                                                        <h5 class="text-muted">No books found</h5>
                                                        <p class="text-muted">Try adjusting your search or filters</p>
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

    <!-- Scripts (continued) -->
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
      /* DROPDOWN 100% FIX (EXACT admin) */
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
      
      /* Notification badge enhancements */
      .badge {
          font-weight: 600;
          min-width: 18px;
          height: 18px;
          line-height: 18px;
      }
      
      .nav-link i {
          transition: all 0.2s ease;
      }
      
      .nav-link:hover i {
          transform: scale(1.1);
      }
    </style>
</body>
</html>

<?php
// ✅ CLOSE STATEMENT
$stmt->close();
$conn->close();
?>