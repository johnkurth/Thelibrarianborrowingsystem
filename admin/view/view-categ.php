<?php
session_start();
include("../connect.php");

if (!isset($_SESSION['id'])) {
    header("Location: ../Login.php");
    exit();
}

// ✅ SECURE NAVBAR USER QUERY
$id = (int)$_SESSION['id'];

$stmt = $conn->prepare("SELECT first_name, last_name, avatar, role, student_numbers FROM accounts WHERE id = ? LIMIT 1");
$stmt->bind_param("i", $id);
$stmt->execute();
$result_user = $stmt->get_result();

if ($result_user->num_rows > 0) {
    $user = $result_user->fetch_assoc();

    $first_name = $user['first_name'] ?? 'User';
    $last_name = $user['last_name'] ?? '';
    $nav_avatar = !empty($user['avatar']) ? $user['avatar'] : 'user.png';
    $role = $user['role'] ?? 'User';
    $student_number = $user['student_numbers'] ?? '';
} else {
    // fallback values
    $first_name = 'User';
    $last_name = '';
    $nav_avatar = 'user.png';
    $role = 'User';
    $student_number = '';
}

$stmt->close();

// ✅ OPTIONAL: para walang error sa navbar notifications
$totalPending = 0;
$totalOverdue = 0;

// ✅ CATEGORY QUERY (same as yours)
$sql = "SELECT * FROM categories";
$result = $conn->query($sql);
?>


<!doctype html>

<html
  lang="en"
  class="layout-menu-fixed layout-compact"
  data-assets-path="../../assets/"
  data-template="vertical-menu-template-free">
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <meta name="robots" content="noindex, nofollow" />

    <title>Enrollment System</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="../assets/img/avatars/books.png" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&ampdisplay=swap"
      rel="stylesheet" />

    <link rel="stylesheet" href="../../assets/vendor/fonts/iconify-icons.css" />

    <!-- Core CSS -->
    <!-- build:css assets/vendor/css/theme.css -->

    <link rel="stylesheet" href="../../assets/vendor/libs/node-waves/node-waves.css" />

    <link rel="stylesheet" href="../../assets/vendor/css/core.css" />
    <link rel="stylesheet" href="../../assets/css/demo.css" />
    <link rel="stylesheet" href="../../assets/css/custom.css" />


    <!-- Vendors CSS -->

    <link rel="stylesheet" href="../../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />

    <!-- endbuild -->

    <link rel="stylesheet" href="../../assets/vendor/libs/apex-charts/apex-charts.css" />

    <!-- Page CSS -->

    <!-- Helpers -->
    <script src="../../assets/vendor/js/helpers.js"></script>
    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->

    <!--? Config: Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file. -->

    <script src="../../assets/js/config.js"></script>
  </head>

  <body>
    <!-- Layout wrapper -->
    <div class="layout-wrapper layout-content-navbar">
      <div class="layout-container">
        <!-- Menu -->

        <aside id="layout-menu" class="layout-menu menu-vertical menu bg-menu-theme">
          <div class="app-brand demo">
            <a href="index.html" class="app-brand-link">
              <span class="app-brand-logo demo me-1">
                <span class="text-primary">
                    <img src="../../assets/img/backgrounds/logo2.jpg" class= "imahe" alt="">
                </span>
              </span>

            </a>

            
          </div>

          <div class="menu-inner-shadow"></div>

          <ul class="menu-inner py-1">
            <!-- Dashboards -->
            <li class="menu-item">
              <a href="../index.php" class="menu-link">
                <i class="menu-icon icon-base ri ri-home-smile-line"></i>
                <div data-i18n="Dashboards">Dashboard</div>
               
              </a>
            </li>


            <!-- Apps & Pages -->
            <li class="menu-header mt-7"><span class="menu-header-text">User Management</span></li>
                    <li class="menu-item"><a href="../borrower.php" class="menu-link"><i class="menu-icon icon-base ri ri-user-line"></i><div>Manage Borrowers</div></a></li>
                    <li class="menu-item"><a href="../librarian.php" class="menu-link"><i class="menu-icon icon-base ri ri-shield-user-line"></i><div>Manage Librarians</div></a></li>
                    <li class="menu-item ">
                        <a href="../add/add-user.php" class="menu-link">
                            <i class="menu-icon icon-base ri ri-user-add-line"></i>
                            <div>Add User</div>
                        </a>
                    </li>
                    <li class="menu-header mt-7"><span class="menu-header-text">Book Management</span></li>
                    <li class="menu-item"><a href="../view/view-book.php" class="menu-link"><i class="menu-icon icon-base ri ri-book-shelf-line"></i><div>View Books</div></a></li>
                    <li class="menu-item "><a href="../add/add-book.php" class="menu-link"><i class="menu-icon icon-base ri ri-add-circle-line"></i><div>Add Book</div></a></li>
                    <li class="menu-header mt-7"><span class="menu-header-text">Category Management</span></li>
                    <li class="menu-item active"><a href="../view/view-categ.php" class="menu-link"><i class="menu-icon icon-base ri ri-bookmark-line"></i><div>View Categories</div></a></li>
                    <li class="menu-item"><a href="../add/add-categ.php" class="menu-link"><i class="menu-icon icon-base ri ri-add-circle-line"></i><div>Add Category</div></a></li>
                    <li class="menu-header mt-7"><span class="menu-header-text">Borrow & Return</span></li>
                    <li class="menu-item"><a href="../view/view-borrow-books.php" class="menu-link"><i class="menu-icon icon-base ri ri-contacts-book-2-line"></i><div>Borrowed Books</div></a></li>
                    <li class="menu-item"><a href="../track-borrowed-books.php" class="menu-link"><i class="menu-icon icon-base ri ri-calendar-schedule-line"></i><div>Returned Books</div></a></li>
                    <li class="menu-header mt-7"><span class="menu-header-text">Reports</span></li>
                    <li class="menu-item"><a href="../view/view-history.php" class="menu-link"><i class="menu-icon icon-base ri ri-history-line"></i><div>Borrowing History</div></a></li>
                    <li class="menu-item"><a href="../overdue.php" class="menu-link"><i class="menu-icon icon-base ri ri-alarm-warning-line"></i><div>Overdue List</div></a></li>
            




            <!-- / SIDEBAR-->


            
          </ul>
        </aside>
        <!-- / Menu -->

        <!-- Layout container -->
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

          <!-- / Navbar -->

          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->
            <div class="container-xxl flex-grow-1 container-p-y">
              <!-- Basic Bootstrap Table -->
              <h3 class="mb-1">View Category</h3>
               <div class="category-table">
                <h5 class="card-header">Record</h5>
                <div class="card-body">
                  <div class="table-responsive text-nowrap">
                    <table class="table table-bordered">
                      <thead>
                        <tr>
                          <th>Category</th>     
                          <th>Action</th>
                        </tr>
                      </thead>
                      <tbody>
                          <?php
                            if($result->num_rows > 0){
                              while($row =$result ->fetch_assoc()){
                                echo "<tr>";
                                echo "<td>".$row['subject'] ."</td>";
                                echo "<td>
                            <div class='dropdown'>
                            <button
                              type='button'
                              class='btnn p-0 dropdown-toggle hide-arrow shadow-none'
                              data-bs-toggle='dropdown'>
                              <i class='icon-base ri ri-more-2-line icon-18px'></i>
                            </button>
                            <div class='dropdown-menu'>
                              <a class='dropdown-item' href='../update/update-categ.php?id=".$row['id']."'
                                onclick=\"return confirm('Are you sure you want to edit this record?');\">
                                <i class='icon-base ri ri-pencil-line icon-18px me-1'></i>
                                Edit</a
                              >
                              <a class='dropdown-item'
                                href='../delete/delete-categ.php?id=".$row['id']."'
                                onclick=\"return confirm('Are you sure you want to delete this record?');\">
                                <i class='icon-base ri ri-delete-bin-6-line icon-18px me-1'></i>
                                Delete
                                </a>
                            </div>
                            </div>
                                        </td>
                                ";
                                echo "</tr>";
                              }
                            }
                          ?>
                       </tbody>
                    </table>
                  </div>
                </div>
              </div>
            <!-- / Content -->

            <!-- Footer -->
            <footer class="content-footer footer bg-footer-theme">
              <div class="container-xxl">
                <div
                  class="footer-container d-flex align-items-center justify-content-between py-4 flex-md-row flex-column">
                  <div class="mb-2 mb-md-0">
                    &#169;
                    <script>
                      document.write(new Date().getFullYear());
                    </script>
                    Enrollment Management System
                   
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

    <script src="../../assets/vendor/libs/jquery/jquery.js"></script>

    <script src="../../assets/vendor/libs/popper/popper.js"></script>
    <script src="../../assets/vendor/js/bootstrap.js"></script>
    <script src="../../assets/vendor/libs/node-waves/node-waves.js"></script>

    <script src="../../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

    <script src="../../assets/vendor/js/menu.js"></script>

    <script src="../../assets/js/sweetalert2.all.min.js"></script>
    <script src="../../assets/js/jquery-4.0.0.min.js"></script>
    

    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="../../assets/vendor/libs/apex-charts/apexcharts.js"></script>

    <!-- Main JS -->

    <script src="../../assets/js/main.js"></script>

    <!-- Page JS -->
    <script src="../../assets/js/dashboards-analytics.js"></script>

    <!-- Place this tag before closing body tag for github widget button. -->
    <script async="async" defer="defer" src="https://buttons.github.io/buttons.js"></script>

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

    </style>
  </body>
</html>
