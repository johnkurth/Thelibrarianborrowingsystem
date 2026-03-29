<?php
  include("connect.php");

  if($_SERVER["REQUEST_METHOD"] == "POST"){

      $snumber = trim($_POST['snumber']);
      $lastname = trim($_POST['lastname']);
      $firstname = trim($_POST['firstname']);
      $email = trim($_POST['email']);
      $phone = trim($_POST['phone']);
      $address = trim($_POST['address']);

      $stmt = $conn->prepare("INSERT INTO students(student_number,lastname,firstname,email,phone,address)
      VALUE(?,?,?,?,?,?)");
      $stmt->bind_param("ssssss", $snumber, $lastname, $firstname, $email, $phone, $address);

      if($stmt->execute()){
        echo "<script>
                alert('Data Submited Successfully');
                window.location.href = 'view.php';
        </script>";
      }else{
        echo "<script>
                alert('Error: ".addslashes($stmt->error)."');
        </script>";
      }
      $stmt->close();
      $conn->close();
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
    <link rel="icon" type="image/x-icon" href="../assets/img/favicon/favicon.ico" />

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
    <link rel="stylesheet" href="../assets/css/custom.css">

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

            <a href="javascript:void(0);" class="layout-menu-toggle menu-link text-large ms-auto">
              <i class="menu-toggle-icon d-xl-inline-block align-middle"></i>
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
              <a href="../borrower.php" class="menu-link">
                <i class="menu-icon icon-base ri ri-apps-2-add-line"></i>
                <div data-i18n="Basic">Manage Borrower Account</div>
              </a>
            </li>
            <li class="menu-item">
              <a href="../librarian.php" class="menu-link">
                <i class="menu-icon icon-base ri ri-apps-2-add-line"></i>
                <div data-i18n="Basic">Manage Librarian Account</div>
              </a>
            </li>
            <li class="menu-item">
              <a href="add-user.php" class="menu-link">
                <i class="menu-icon icon-base ri ri-quill-pen-ai-line"></i>
                <div data-i18n="Basic">Add User Account</div>
              </a>
            </li>
            <li class="menu-header mt-7">
              <span class="menu-header-text">Book Catalog Management</span>
            </li>        
            <li class="menu-item">
              <a href="view-book.php" class="menu-link">
                <i class="menu-icon icon-base ri ri-book-shelf-line"></i>
                <div data-i18n="Basic">View All Book</div>
              </a>
            </li> 
             <li class="menu-item">
              <a href="add-book.php" class="menu-link">
                <i class="menu-icon icon-base ri ri-health-book-line"></i>
                <div data-i18n="Basic">Add Book</div>
              </a>
            </li>
            <li class="menu-header mt-7">
              <span class="menu-header-text">Category Management</span>
            </li>   
            <li class="menu-item">
              <a href="view-categ.php" class="menu-link">
                <i class="menu-icon icon-base ri ri-book-3-line"></i>
                <div data-i18n="Basic">View Categories</div>
              </a>
            </li>
            <li class="menu-item">
              <a href="add-categ.php" class="menu-link">
                <i class="menu-icon icon-base ri ri-health-book-line"></i>
                <div data-i18n="Basic">Add Categories</div>
              </a>
            </li>
            <li class="menu-header mt-7">
              <span class="menu-header-text">Borrow & Return Management</span>
            </li>  
            <li class="menu-item">
              <a href="view-borrow-books.php" class="menu-link">
                <i class="menu-icon icon-base ri ri-contacts-book-2-line"></i>
                <div data-i18n="Basic">Track Borrowed Books</div>
              </a>
            </li>
            <li class="menu-item">
              <a href="viewbook.php" class="menu-link">
                <i class="menu-icon icon-base ri ri-calendar-schedule-line"></i>
                <div data-i18n="Basic">Track Returned Books</div>
              </a>
            </li> 
            <li class="menu-header mt-7">
              <span class="menu-header-text">Reports</span>
            </li>
            <li class="menu-item">
              <a href="view-history.php" class="menu-link">
                <i class="menu-icon icon-base ri ri-history-line"></i>
                <div data-i18n="Basic">Borrowing History</div>
              </a>
            </li>
            <li class="menu-item">
              <a href="viewbook.php" class="menu-link">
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
                            <h6 class="mb-0">John Doe</h6>
                            <small class="text-body-secondary">Admin</small>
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
             <!-- CONTENT AREA -->
             
              <h3 class="mb-1"> Add Information</h3>
              <div class="row mb-6 gy-6">
                <div class="col-xl">
                  <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                      <h5 class="mb-0">Details</h5>
                    
                    </div>
                    <div class="card-body">
                     
                      <form action="add.php" method="POST">
                        <div class="form-floating form-floating-outline mb-6">
                          <input type="number"required name="snumber" class="form-control" id="basic-default-fullname" placeholder="220293" />
                          <label for="basic-default-fullname">Student Number</label>
                        </div>
                        <div class="form-floating form-floating-outline mb-6">
                          <input type="text"required name="lastname" class="form-control" id="basic-default-fullname" placeholder="Dela Cruz" />
                          <label for="basic-default-fullname">Lastname</label>
                        </div>
                        <div class="form-floating form-floating-outline mb-6">
                          <input type="text"required name="firstname" class="form-control" id="basic-default-company" placeholder="Pedro" />
                          <label for="basic-default-company">Firstname</label>
                        </div>
                        <div class="mb-6">
                          <div class="input-group input-group-merge">
                            <div class="form-floating form-floating-outline">
                              <input
                                type="email"required
                                name="email"
                                id="basic-default-email"
                                class="form-control"
                                placeholder="dcpedro@gmail.com"
                                aria-label="john.doe"
                                aria-describedby="basic-default-email2" />
                              <label for="basic-default-email">Email</label>
                            </div>
                            <span class="input-group-text" id="basic-default-email2">@gmail.com</span>
                          </div>
                          <div class="form-text">You can use letters, numbers & periods</div>
                        </div>
                        <div class="form-floating form-floating-outline mb-6">
                          <input
                            type="text"required
                            maxlength="11"
                            pattern="[0-9]{11}"
                            name="phone"
                            id="basic-default-phone"
                            class="form-control phone-mask"
                            placeholder="658 799 8941" />
                          <label for="basic-default-phone">Phone No</label>
                        </div>
                        <div class="form-floating form-floating-outline mb-6">
                          <textarea
                            id="basic-default-message"required
                            name="address"
                            class="form-control"
          
                            style="height: 60px"></textarea>
                          <label for="basic-default-message">Address</label>
                        </div>
                        <button type="submit" class="btn btn-primary">Submit</button>
                      </form>
                    </div>
                  </div>
                </div>




             <!-- / CONTENT AREA-->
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

    <script src="../assets/vendor/libs/jquery/jquery.js"></script>

    <script src="../assets/vendor/libs/popper/popper.js"></script>
    <script src="../assets/vendor/js/bootstrap.js"></script>
    <script src="../assets/vendor/libs/node-waves/node-waves.js"></script>

    <script src="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

    <script src="../assets/vendor/js/menu.js"></script>

    <script src="..//assets/js/sweetalert.js"></script>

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
