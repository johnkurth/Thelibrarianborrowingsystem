<?php
session_start();

include("../admin/connect.php");

if (!isset($_SESSION['id'])) {
    header("Location: ../Login.php");
    exit();
}

$id = $_SESSION['id'];
$user_query = mysqli_query($conn, "SELECT * FROM accounts WHERE id='$id'");
$user = mysqli_fetch_assoc($user_query);

if(isset($_GET['id'])){
    $borrow_id = $_GET['id'];

    $sql = "SELECT 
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
    LEFT JOIN borrowed_bookss 
        ON returned_books.book_number = borrowed_bookss.book_number 
        AND returned_books.student_numbers = borrowed_bookss.student_numbers
    LEFT JOIN accounts 
        ON returned_books.student_numbers = accounts.student_numbers
    LEFT JOIN books 
        ON returned_books.book_number = books.book_number
    WHERE returned_books.id = '$borrow_id'
    LIMIT 1";

    $result = mysqli_query($conn,$sql);

    if(mysqli_num_rows($result) > 0){
        $data = mysqli_fetch_assoc($result);
    } else {
        die('Record not found'); 
    }

} else {
    die('No ID specified');
}
?>

<!doctype html>

<html
  lang="en"
  class="layout-menu-fixed layout-compact"
  data-assets-path="../assets/"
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

    <link rel="stylesheet" href="../assets/vendor/fonts/iconify-icons.css" />

    <!-- Core CSS -->
    <!-- build:css assets/vendor/css/theme.css -->

    <link rel="stylesheet" href="../assets/vendor/libs/node-waves/node-waves.css" />

    <link rel="stylesheet" href="../assets/vendor/css/core.css" />
    <link rel="stylesheet" href="../assets/css/demo.css" />
    <link rel="stylesheet" href="../assets/css/custom.css" />


    <!-- Vendors CSS -->

    <link rel="stylesheet" href="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />

    <!-- endbuild -->

    <link rel="stylesheet" href="../assets/vendor/libs/apex-charts/apex-charts.css" />

    <!-- Page CSS -->

    <!-- Helpers -->
    <script src="../assets/vendor/js/helpers.js"></script>
    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->

    <!--? Config: Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file. -->

    <script src="../assets/js/config.js"></script>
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
                    <img src="../assets/img/backgrounds/logo2.jpg" class= "imahe" alt="">
                </span>
              </span>

            </a>

            
          </div>

          <div class="menu-inner-shadow"></div>

          <ul class="menu-inner py-1">
            <!-- Dashboards -->
            <li class="menu-item">
              <a href="index.php" class="menu-link">
                <i class="menu-icon icon-base ri ri-home-smile-line"></i>
                <div data-i18n="Dashboards">Dashboard</div>
               
              </a>
            </li>


           <!-- Apps & Pages -->
             <li class="menu-header mt-7">
              <span class="menu-header-text">User Management</span>
            </li>
            <!-- SIDEBAR -->
             <li class="menu-item">
              <a href="borrower.php" class="menu-link">
                <i class="menu-icon icon-base ri ri-user-line"></i>
                <div data-i18n="Basic">Manage Borrower Account</div>
              </a>
            </li>
            <li class="menu-item">
              <a href="librarian.php " class="menu-link">
                <i class="menu-icon icon-base ri ri-user-line"></i>
                <div data-i18n="Basic">Manage Librarian Account</div>
              </a>
            </li>
            <li class="menu-item">
              <a href="../admin/add/add-user.php" class="menu-link">
                <i class="menu-icon icon-base ri ri-user-add-line"></i>
                <div data-i18n="Basic">Add User Account</div>
              </a>
            </li>
            <li class="menu-header mt-7">
              <span class="menu-header-text">Book Catalog Management</span>
            </li>        
            <li class="menu-item">
              <a href="../admin/view/view-book.php" class="menu-link">
                <i class="menu-icon icon-base ri ri-book-shelf-line"></i>
                <div data-i18n="Basic">View All Book</div>
              </a>
            </li> 
             <li class="menu-item">
              <a href="../admin/add/add-book.php" class="menu-link">
                <i class="menu-icon icon-base ri ri-health-book-line"></i>
                <div data-i18n="Basic">Add Book</div>
              </a>
            </li>
            <li class="menu-header mt-7">
              <span class="menu-header-text">Category Management</span>
            </li>   
            <li class="menu-item">
              <a href="../admin/view/view-categ.php" class="menu-link">
                <i class="menu-icon icon-base ri ri-book-3-line"></i>
                <div data-i18n="Basic">View Categories</div>
              </a>
            </li>
            <li class="menu-item">
              <a href="../admin/add/add-categ.php" class="menu-link">
                <i class="menu-icon icon-base ri ri-health-book-line"></i>
                <div data-i18n="Basic">Add Categories</div>
              </a>
            </li>
            <li class="menu-header mt-7">
              <span class="menu-header-text">Borrow & Return Management</span>
            </li>  
            <li class="menu-item">
              <a href="../admin/view/view-borrow-books.php" class="menu-link">
                <i class="menu-icon icon-base ri ri-contacts-book-2-line"></i>
                <div data-i18n="Basic">Track Borrowed Books</div>
              </a>
            </li>
            <li class="menu-item">
              <a href="track-borrowed-books.php" class="menu-link">
                <i class="menu-icon icon-base ri ri-calendar-schedule-line"></i>
                <div data-i18n="Basic">Track Returned Books</div>
              </a>
            </li> 
            <li class="menu-header mt-7">
              <span class="menu-header-text">Reports</span>
            </li>
            <li class="menu-item">
              <a href="../admin/view/view-history.php" class="menu-link">
                <i class="menu-icon icon-base ri ri-history-line"></i>
                <div data-i18n="Basic">Borrowing History</div>
              </a>
            </li>
            <li class="menu-item">
              <a href="overdue.php" class="menu-link">
                <i class="menu-icon icon-base ri ri-time-line"></i>
                <div data-i18n="Basic">Overdue List</div>
              </a>
            </li>
          
            
          


            <!-- / SIDEBAR-->


            
          </ul>
        </aside>
        <!-- / Menu -->

        <!-- Layout container -->
        <div class="layout-page">
          <!-- Navbar -->

          <nav
            class="layout-navbar container-xxl navbar-detached navbar navbar-expand-xl align-items-center bg-navbar-theme"
            id="layout-navbar">
            <div class="layout-menu-toggle navbar-nav align-items-xl-center me-4 me-xl-0 d-xl-none">
              <a class="nav-item nav-link px-0 me-xl-6" href="javascript:void(0)">
                <i class="icon-base ri ri-menu-line icon-md"></i>
              </a>
            </div>

            <div class="navbar-nav-right d-flex align-items-center justify-content-end" id="navbar-collapse">
              <!-- Search -->
              <div class="navbar-nav align-items-center">
                <div class="nav-item d-flex align-items-center">
                  <i class="icon-base ri ri-search-line icon-lg lh-0"></i>
                  <input
                    type="text"
                    class="form-control border-0 shadow-none"
                    placeholder="Search..."
                    aria-label="Search..." />
                </div>
              </div>
              <!-- /Search -->

              <ul class="navbar-nav flex-row align-items-center ms-md-auto">
                <!-- Place this tag where you want the button to render. -->
                <li class="nav-item lh-1 me-4">
                  <a
                    class="github-button"
                    href="https://github.com/themeselection/materio-bootstrap-html-admin-template-free"
                    data-icon="octicon-star"
                    data-size="large"
                    data-show-count="true"
                    aria-label="Star themeselection/materio-html-admin-template-free on GitHub"
                    >Star</a
                  >
                </li>

                <!-- User -->
                <li class="nav-item navbar-dropdown dropdown-user dropdown">
                  <a
                    class="nav-link dropdown-toggle hide-arrow p-0"
                    href="javascript:void(0);"
                    data-bs-toggle="dropdown">
                    <div class="avatar avatar-online">
                      <img src="../assets/img/avatars/1.png" alt="alt" class="rounded-circle" />
                    </div>
                  </a>
                  <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                      <a class="dropdown-item" href="#">
                        <div class="d-flex">
                          <div class="flex-shrink-0 me-3">
                            <div class="avatar avatar-online">
                              <img src="../assets/img/avatars/1.png" alt="alt" class="w-px-40 h-auto rounded-circle" />
                            </div>
                          </div>
                          <div class="flex-grow-1">
                            <h6 class="mb-0"><?php echo $user['first_name'] . ' ' . $user['last_name']; ?></h6>
                            <small class="text-body-secondary"><?php echo $user['role']; ?></small>
                          </div>
                        </div>
                      </a>
                    </li>
                    <li>
                      <div class="dropdown-divider my-1"></div>
                    </li>
                    <li>
                      <a class="dropdown-item" href="#">
                        <i class="icon-base ri ri-user-line icon-md me-3"></i>
                        <span>My Profile</span>
                      </a>
                    </li>
                    <li>
                      <a class="dropdown-item" href="#">
                        <i class="icon-base ri ri-settings-4-line icon-md me-3"></i>
                        <span>Settings</span>
                      </a>
                    </li>
                    <li>
                      <a class="dropdown-item" href="#">
                        <span class="d-flex align-items-center align-middle">
                          <i class="flex-shrink-0 icon-base ri ri-bank-card-line icon-md me-3"></i>
                          <span class="flex-grow-1 align-middle ms-1">Billing Plan</span>
                          <span class="flex-shrink-0 badge rounded-pill bg-danger">4</span>
                        </span>
                      </a>
                    </li>
                    <li>
                      <div class="dropdown-divider my-1"></div>
                    </li>
                    <li>
                      <div class="d-grid px-4 pt-2 pb-1">
                        <a class="btn btn-danger d-flex" href="../login.php">
                          <small class="align-middle">Logout</small>
                          <i class="ri ri-logout-box-r-line ms-2 ri-xs"></i>
                        </a>
                      </div>
                    </li>
                  </ul>
                </li>
                <!--/ User -->
              </ul>
            </div>
          </nav>

          <!-- / Navbar -->

          <!-- Content wrapper -->
          <div class="content-wrapper">
            <!-- Content -->
            <div class="container-xxl flex-grow-1 container-p-y">
              <div class="row">
                <div class="col-md-12">
                  <div class="nav-align-top">
                    <ul class="nav nav-pills flex-column flex-md-row mb-6 gap-2 gap-lg-0">
                      <li class="nav-item">
                        <a class="nav-link active waves-effect waves-light" href="javascript:void(0);"><i class="icon-base ri ri-group-line icon-sm me-1_5"></i>User Info</a>
                      </li>
                    </ul>
                  </div>
                  <div class="card mb-6">
                    <!-- Account -->
                    <div class="card-body">
                      <div class="d-flex align-items-start align-items-sm-center gap-6">
                        <img src="../assets/img/avatars/1.png" alt="user-avatar" class="d-block w-px-100 h-px-100 rounded" id="uploadedAvatar">
                        <div class="button-wrapper">
                          <label for="upload" class="btn btn-sm btn-primary me-3 mb-4 waves-effect waves-light" tabindex="0">
                            <span class="d-none d-sm-block">Upload new photo</span>
                            <i class="icon-base ri ri-upload-2-line d-block d-sm-none"></i>
                            <input type="file" id="upload" class="account-file-input" hidden="" accept="image/png, image/jpeg">
                          </label>
                          

                          <div>Allowed JPG, GIF or PNG. Max size of 800K</div>
                        </div>
                      </div>
                    </div>
                    <div class="card-body pt-0">
                      <form id="formAccountSettings" method="POST" onsubmit="return false">
                        <div class="row mt-1 g-5">
                          <div class="col-md-6 form-control-validation">
                            
                              
                            <label for="firstName">Student Number :</label>
                           <?= $data['student_numbers']; ?>
                          </div>
                          <div class="col-md-6 form-control-validation">
                            
                              
                              <label for="firstName">Book Number :</label>
                              <?= $data['book_number']; ?>
                            
                          </div>
                          <div class="col-md-6 form-control-validation">
                            
                              
                              <label for="firstName">Firstname :</label>
                              <?= $data['first_name']; ?>
                          </div>
                          <div class="col-md-6 form-control-validation">
                            
                              
                              <label for="firstName">Title :</label>
                             <?= $data['title']; ?>
                          </div>
                          <div class="col-md-6 form-control-validation">
                            
                              
                              <label for="firstName">Lastname :</label>
                              <?= $data['last_name']; ?>
                            
                          </div>
                          <div class="col-md-6 form-control-validation">
                            
                              
                              <label for="firstName">Author :</label>
                              <?= $data['author']; ?>
                            
                          </div>
                          <div class="col-md-6 form-control-validation">
                            
                              
                              <label for="firstName">Email :</label>
                              <?= $data['email']; ?>
                            
                          </div>
                          <div class="col-md-6 form-control-validation">
                            
                              
                              <label for="firstName">Category :</label>
                              <?= $data['category']; ?>
                            
                          </div>
                          <div class="col-md-6 form-control-validation">
                            
                              
                              <label for="firstName">Phone :</label>
                              <?= $data['phone']; ?>
                            
                          </div>
                          <div class="col-md-6 form-control-validation">
                            
                              
                              <label for="firstName">Borrow Date :</label>
                              <?= $data['borrow_book']; ?>
                            
                          </div>
                          <div class="col-md-6 form-control-validation">
                            
                              
                    
                            
                          </div>
                          <div class="col-md-6 form-control-validation">
                            
                              
                           
                            
                          </div>            
                          <a class="btn btn-outline-secondary waves-effect w-auto" href="<?php echo $_SERVER['HTTP_REFERER']; ?>">
    <small>Back</small>
</a>
                        </div>
                      </form>
                    </div>
                    <!-- /Account -->
                  </div>
                  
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
    

    <!-- endbuild -->

    <!-- Vendors JS -->
    <script src="../assets/vendor/libs/apex-charts/apexcharts.js"></script>

    <!-- Main JS -->

    <script src="../assets/js/main.js"></script>

    <!-- Page JS -->
    <script src="../assets/js/dashboards-analytics.js"></script>

    <!-- Place this tag before closing body tag for github widget button. -->
    <script async="async" defer="defer" src="https://buttons.github.io/buttons.js"></script>
  </body>
</html>
