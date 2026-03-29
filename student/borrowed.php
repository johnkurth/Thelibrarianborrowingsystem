<?php
session_start();
include("../admin/connect.php");

if (!isset($_SESSION['id'])) {
    header("Location: ../Login.php");
    exit();
}

// GET logged-in user info (single query)
$id = $_SESSION['id'];
$user_query = mysqli_query($conn, "SELECT * FROM accounts WHERE id='$id'");
$user = mysqli_fetch_assoc($user_query);

if (!$user) {
    die("User not found.");
}

$first_name = $user['first_name'];
$last_name = $user['last_name'];
$nav_avatar = !empty($user['avatar']) ? $user['avatar'] : 'user.png';
$student_number = $user['student_numbers'] ?? 'Student';
$role = $user['role'] ?? 'User';

// GET filters
$search = isset($_GET['search']) ? $_GET['search'] : '';
$status = isset($_GET['status']) ? $_GET['status'] : '';

// BASE QUERY
$query = "SELECT *,
CASE 
    WHEN NOW() > due_date AND status='borrowed' THEN 'overdue'
    ELSE status
END AS current_status
FROM borrowed_bookss 
WHERE student_numbers='$student_number'";

// SEARCH FILTER
if(!empty($search)){
    $search = $conn->real_escape_string($search);
    $query .= " AND (
        title LIKE '%$search%' 
        OR status LIKE '%$search%' 
        OR book_number LIKE '%$search%'
    )";
}

// STATUS FILTER
if(!empty($status)){
    $status = $conn->real_escape_string($status);
    if($status == 'overdue'){
        $query .= " AND NOW() > due_date AND status='borrowed'";
    } else {
        $query .= " AND status = '$status'";
    }
}

// ORDER
$query .= " ORDER BY borrow_date DESC";

// EXECUTE
$result = mysqli_query($conn, $query);

if(!$result){
    die("Query failed: " . mysqli_error($conn));
}
?>

<!doctype html>
<html lang="en" class="layout-menu-fixed layout-compact" data-assets-path="../assets/" data-template="vertical-menu-template-free">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <meta name="robots" content="noindex, nofollow" />
    <title>Enrollment System</title>
    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="../assets/img/avatars/books.png" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet" />

    <link rel="stylesheet" href="../assets/vendor/fonts/iconify-icons.css" />

    <!-- Core CSS -->
    <link rel="stylesheet" href="../assets/vendor/libs/node-waves/node-waves.css" />
    <link rel="stylesheet" href="../assets/vendor/css/core.css" />
    <link rel="stylesheet" href="../assets/css/demo.css" />
    <link rel="stylesheet" href="../assets/css/custom.css" />

    <!-- Vendors CSS -->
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
            <!-- Menu -->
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
                    <li class="menu-item ">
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
                    <li class="menu-item active">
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
            <!-- / Menu -->

            <!-- Layout container -->
            <div class="layout-page">
                <!-- Navbar -->
                <nav class="layout-navbar container-xxl navbar navbar-expand-xl navbar-detached align-items-center bg-navbar-theme">
                    <div class="layout-menu-toggle navbar-nav align-items-xl-center me-4 me-xl-0 d-xl-none">
                        <a class="nav-item nav-link px-0 me-xl-6" href="javascript:void(0)">
                            <i class="icon-base ri ri-menu-line icon-md"></i>
                        </a>
                    </div>

                    <div class="navbar-nav-right d-flex align-items-center w-100 justify-content-end">
                        <ul class="navbar-nav flex-row align-items-center ms-auto">
                            <?php 
                                $nav_avatar = !empty($user['avatar']) ? $user['avatar'] : 'user.png';
                            ?>

                            <li class="nav-item navbar-dropdown dropdown-user dropdown">
                                <a class="nav-link dropdown-toggle hide-arrow p-0" href="javascript:void(0);" data-bs-toggle="dropdown">
                                    <div class="d-flex align-items-center gap-2">
                                        <!-- ✅ PERFECT CIRCLE AVATAR -->
                                        <div class="avatar avatar-online">
                                            <img src="../uploads/<?php echo $nav_avatar; ?>" 
                                                 alt="User avatar"
                                                 class="w-px-40 h-px-40 rounded-circle object-fit-cover"
                                                 style="width: 40px; height: 40px; object-fit: cover;">
                                        </div>

                                        <div>
                                            <h5 class="d-flex flex-column mb-0">
                                                <span class="fw-semibold" style="font-size: 14px;">
                                                    <?php echo $first_name . ' ' . $last_name; ?>
                                                </span>
                                            </h5>
                                        </div>
                                    </div>
                                </a>

                                <ul class="dropdown-menu dropdown-menu-end">
                                    <li>
                                        <a class="dropdown-item" href="#">
                                            <div class="d-flex">
                                                <div class="flex-shrink-0 me-3">
                                                    <!-- ✅ PERFECT CIRCLE AVATAR IN DROPDOWN -->
                                                    <div class="avatar avatar-online">
                                                        <img src="../uploads/<?php echo $nav_avatar; ?>" 
                                                             alt="User avatar"
                                                             class="w-px-40 h-px-40 rounded-circle object-fit-cover"
                                                             style="width: 40px; height: 40px; object-fit: cover;">
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <h6 class="mb-0">
                                                        <?php echo $student_number; ?>
                                                    </h6>
                                                    <small class="text-body-secondary">
                                                        <?php echo $role; ?>
                                                    </small>
                                                </div>
                                            </div>
                                        </a>
                                    </li>

                                    <li><div class="dropdown-divider my-1"></div></li>

                                    <li>
                                        <a class="dropdown-item" href="profile.php">
                                            <i class="icon-base ri ri-user-line icon-md me-3"></i>
                                            <span>My Profile</span>
                                        </a>
                                    </li>

                                    <li><div class="dropdown-divider my-1"></div></li>

                                    <li>
                                        <div class="d-grid px-4 pt-2 pb-1">
                                            <a class="btn btn-danger d-flex" href="../admin/logout.php">
                                                <small class="align-middle">Logout</small>
                                                <i class="ri ri-logout-box-r-line ms-2 ri-xs"></i>
                                            </a>
                                        </div>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div>
                </nav>
                <!-- / Navbar -->

                <!-- Content wrapper -->
                <div class="content-wrapper">
                    <!-- Content -->
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <!-- Basic Bootstrap Table -->
                        <h3 class="mb-1">View Borrowed Books</h3>
                        <div class="card">
                            <h5 class="card-header">Record</h5>
                            <div class="card-body">
                                <form method="GET" class="mb-3 d-flex gap-2 align-items-center">
                                    <input type="text" name="search" class="form-control w-25"
                                           placeholder="Search"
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
                                    <table class="table table-bordered">
                                        <thead>
                                            <tr>
                                                <th>Book number</th>
                                                <th>Title</th>
                                                <th>Borrow Date</th>
                                                <th>Due Date</th>
                                                <th>Status</th>
                                                <th>Action</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php
                                            if($result->num_rows > 0){
                                                while($row = $result->fetch_assoc()){
                                                    echo "<tr>";
                                                    echo "<td>".$row['book_number']."</td>";
                                                    echo "<td>".$row['title']."</td>";
                                                    echo "<td>".date('M j, Y', strtotime($row['borrow_date']))."</td>";
                                                    echo "<td>".date('M j, Y', strtotime($row['due_date']))."</td>";

                                                    // Status color & badge
                                                    $statusClass = '';
                                                    $statusText = ucfirst($row['current_status']);
                                                    
                                                    if($row['current_status'] == 'returned'){
                                                        $statusClass = 'bg-success text-white';
                                                    } elseif($row['current_status'] == 'overdue'){
                                                        $statusClass = 'bg-danger text-white';
                                                        $statusText = 'Overdue';
                                                    } else { // borrowed
                                                        $statusClass = 'bg-warning text-dark';
                                                    }

                                                    echo "<td><span class='badge $statusClass'>$statusText</span></td>";

                                                    // Action button
                                                    echo "<td>";
                                                    if($row['current_status'] == 'borrowed' || $row['current_status'] == 'overdue'){
                                                        echo "<a href='return.php?id=".$row['id']."' class='btn btn-sm btn-outline-primary' onclick=\"return confirm('Return this book?');\">Return</a>";
                                                    } else {
                                                        echo "<span class='text-muted'>-</span>";
                                                    }
                                                    echo "</td>";
                                                    echo "</tr>";
                                                }
                                            } else {
                                                echo "<tr><td colspan='6' class='text-center py-4'>No borrowed books found.</td></tr>";
                                            }
                                            ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- / Content -->

                    <!-- Footer -->
                    <footer class="content-footer footer bg-footer-theme">
                        <div class="container-xxl">
                            <div class="footer-container d-flex align-items-center justify-content-between py-4 flex-md-row flex-column">
                                <div class="mb-2 mb-md-0">
                                    &#169;
                                    <script>
                                        document.write(new Date().getFullYear());
                                    </script>
                                    Borrowing Management System
                                </div>
                            </div>
                        </div>
                    </footer>
                    <!-- / Footer -->

                    <div class="content-backdrop fade"></div>
                </div>
                <!-- Content wrapper -->
            </div>
            <!-- / Layout page -->
        </div>

        <!-- Overlay -->
        <div class="layout-overlay layout-menu-toggle"></div>
    </div>
    <!-- / Layout wrapper -->

    <!-- Core JS -->
    <script src="../assets/vendor/libs/jquery/jquery.js"></script>
    <script src="../assets/vendor/libs/popper/popper.js"></script>
    <script src="../assets/vendor/js/bootstrap.js"></script>
    <script src="../assets/vendor/libs/node-waves/node-waves.js"></script>
    <script src="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>
    <script src="../assets/vendor/js/menu.js"></script>
    <script src="../assets/js/sweetalert2.all.min.js"></script>
    <script src="../assets/js/jquery-4.0.0.min.js"></script>

    <!-- Vendors JS -->
    <script src="../assets/vendor/libs/apex-charts/apexcharts.js"></script>

    <!-- Main JS -->
    <script src="../assets/js/main.js"></script>

    <!-- Page JS -->
    <script src="../assets/js/dashboards-analytics.js"></script>
</body>
</html>