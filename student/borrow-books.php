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
  $id = $_GET['id'];
  $sql = "SELECT * FROM books WHERE id='$id' LIMIT 1";
  $result = $conn->query($sql);

  if(mysqli_num_rows($result) > 0){
      $row = mysqli_fetch_assoc($result);
  }
}


if(isset($_POST['borrow'])){

    $book_number = $_POST['book_number'];
    $student_numbers = $_POST['student_numbers'];
    $borrow_date = $_POST['borrow_date'];
    $due_date = $_POST['due_date'];

    // CHECK kung existing student
    $checkStudent = "SELECT * FROM accounts WHERE student_numbers='$student_numbers'";
    $result = mysqli_query($conn,$checkStudent);

    if(mysqli_num_rows($result) == 0){
        echo "<script>alert('Student Number not found!'); window.history.back();</script>";
        exit();
    }

    // GET current book info
    $bookQuery = "SELECT * FROM books WHERE book_number='$book_number'";
    $bookResult = mysqli_query($conn, $bookQuery);
    $book = mysqli_fetch_assoc($bookResult);

    if($book['available_copies'] <= 0){
        echo "<script>alert('Book is not available!'); window.history.back();</script>";
        exit();
    }

    // INSERT borrow record
    $sql = "INSERT INTO borrowed_books
            (book_number, student_numbers, borrow_date, due_date, status)
            VALUES
            ('$book_number','$student_numbers','$borrow_date','$due_date','Borrowed')";

    if(mysqli_query($conn,$sql)){

        // UPDATE books table: bawasan available_copies
        $newCopies = $book['available_copies'] - 1;
        $newStatus = ($newCopies == 0) ? 'not available' : 'available';

        $updateBook = "UPDATE books SET available_copies='$newCopies', status='$newStatus' WHERE book_number='$book_number'";
        mysqli_query($conn, $updateBook);

        echo "<script>alert('Book Borrowed Successfully!'); window.location='Borrowed-books.php';</script>";

    }else{
        echo "Error: ".mysqli_error($conn);
    }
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
              <a href="../index.php" class="menu-link">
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
              <a href="view-book.php" class="menu-link">
                <i class="menu-icon icon-base ri ri-user-line"></i>
                <div data-i18n="Basic">View Book</div>
              </a>
            </li>

            
            <li class="menu-item">
              <a href="Borrowed-books.php" class="menu-link">
                <i class="menu-icon icon-base ri ri-contacts-book-2-line"></i>
                <div data-i18n="Basic">Borrowed Books</div>
              </a>
            </li>
            <li class="menu-item ">
              <a href="track-returned-books.php" class="menu-link">
                <i class="menu-icon icon-base ri ri-calendar-schedule-line"></i>
                <div data-i18n="Basic">Track Returned Books</div>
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
                      <a class="dropdown-item" href="profile.php">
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
             
              <h3 class="mb-1"> Borrow Book</h3>
              <div class="row mb-6 gy-6">
                <div class="col-xl">
                  <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                      <h5 class="mb-0">Details</h5>
                    
                    </div>
                    <div class="card-body">
                     
                      <form method="POST">
                        <input type="hidden" name="id" value=" <?= $row['id'];?>">
                        <div class="row mb-4">
                          <label class="col-sm-2 col-form-label" for="basic-default-name">Book Number</label>
                          <div class="col-sm-10">
                            <input type="text" value="<?=$row['book_number'];?>" readonly
                            name="book_number" class="form-control" id="basic-default-name" placeholder="" />
                          </div>
                        </div>
                        <div class="row mb-4">
                          <label class="col-sm-2 col-form-label" for="basic-default-name">Student Number</label>
                          <div class="col-sm-10">
                            <input type="text" 
                            name="student_numbers" class="form-control" id="basic-default-name" placeholder=" " />
                          </div>
                        </div>
                        <div class="row mb-4">
                          <label class="col-sm-2 col-form-label" for="basic-default-name">Borrow Date</label>
                          <div class="col-sm-10">
                            <input type="date" 
                            name="borrow_date" class="form-control" id="basic-default-name" placeholder="" />
                          </div>
                        </div>
                        <div class="row mb-4">
                          <label class="col-sm-2 col-form-label" for="basic-default-name">Due Date</label>
                          <div class="col-sm-10">
                            <input type="date"
                            name="due_date" class="form-control" id="basic-default-name" placeholder="" />
                          </div>
                        </div>
                        <div class="row justify-content-end">
                          <div class="col-sm-10">
                            <button type="submit" name= "borrow" class="btn btn-primary">Save Changes</button>
                          </div>
                        </div>
                      </form>

                    </div>
                  </div>
                </div>




             <!-- / CONTENT AREA-->
            </div>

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

    <script src="../assets/vendor/libs/jquery/jquery.js"></scrip

    <script src="../assets/vendor/libs/popper/popper.js"></script>

    <script src="../assets/vendor/js/bootstrap.js"></script>

    <script src="../assets/vendor/libs/node-waves/node-waves.js"></scrip>

    <script src="../assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></scrip>

    <script src="../assets/vendor/js/menu.js"></scrip>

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
