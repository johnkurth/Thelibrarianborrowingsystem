<?php
session_start();
include("../admin/connect.php");

if (!isset($_SESSION['id'])) {
    header("Location: ../Login.php");
    exit();
}

$id = $_SESSION['id'];

// Single query for user data
$user_query = mysqli_query($conn, "SELECT * FROM accounts WHERE id='$id'");
$user = mysqli_fetch_assoc($user_query);

if (!$user) {
    die("User not found!");
}

$first_name = $user['first_name'];
$last_name = $user['last_name'];
$email = $user['email'];
$phone = $user['phone'];
$user_id = $user['id'];
$username = $user['username'];
$password_db = $user['password'];
$student_number = $user['student_numbers'] ?? '';
$nav_avatar = !empty($user['avatar']) ? $user['avatar'] : 'user.png';

// Handle form submission
if($_SERVER['REQUEST_METHOD'] == "POST"){
    $id = $_POST['id'];
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    // DEFAULT IMAGE (existing)
    $avatarName = $user['avatar']; // get current from DB
    
    // CHECK IF NEW IMAGE UPLOADED
    if (!empty($_FILES['avatar']['name'])) {
        $fileName = $_FILES['avatar']['name'];
        $tmpName = $_FILES['avatar']['tmp_name'];
        $fileSize = $_FILES['avatar']['size'];

        // LIMIT 800KB
        if ($fileSize <= 800000) {
            $newFileName = time() . "_" . $fileName;
            $uploadPath = "../uploads/" . $newFileName;

            if (move_uploaded_file($tmpName, $uploadPath)) {
                $avatarName = $newFileName;
            }
        } else {
            echo "<script>alert('Image too large (max 800KB)');</script>";
        }
    }

    // UPDATE INCLUDING IMAGE
    $sql_update = "UPDATE accounts SET 
                        first_name='$first_name',
                        last_name='$last_name',
                        email='$email',
                        phone='$phone',
                        username='$username',
                        password='$password',
                        avatar='$avatarName'
                   WHERE id='$id'";

    $result_update = mysqli_query($conn, $sql_update);

    if($result_update){
        $_SESSION['username'] = $username;
        echo "<script>
                alert('Profile Updated Successfully');
                window.location.href='profile.php';
              </script>";
        exit();
    } else {
        echo mysqli_error($conn);
    }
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
            <!-- / Menu -->

            <!-- Layout container -->
            <div class="layout-page">
                <!-- Navbar START -->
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
                                                             class="w-px-40 h-px-40 rounded-circle object-fit-cover"
                                                             style="width: 40px; height: 40px; object-fit: cover;">
                                                    </div>
                                                </div>
                                                <div class="flex-grow-1">
                                                    <h6 class="mb-0">
                                                        <?php echo $student_number; ?>
                                                    </h6>
                                                    <small class="text-body-secondary">
                                                        <?php echo $user['role']; ?>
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
                <!-- Navbar END -->

                <!-- Content wrapper -->
                <div class="content-wrapper">
                    <!-- Content -->
                    <div class="container-xxl flex-grow-1 container-p-y">
                        <div class="row">
                            <div class="col-md-12">
                                <div class="nav-align-top">
                                    <ul class="nav nav-pills flex-column flex-md-row mb-6 gap-2 gap-lg-0">
                                        <li class="nav-items">
                                            <a class="nav-link active waves-effect waves-light"
                                               href="javascript:void(0);"
                                               style="background-color: #ff6b6b; color: #fff;">
                                                <i class="icon-base ri ri-group-line icon-sm me-1_5"></i>
                                                Account
                                            </a>
                                        </li>
                                    </ul>
                                </div>

                                <div class="card mb-6">
                                    <!-- Account -->
                                      <div class="card-body">
                                          <div class="d-flex align-items-start align-items-sm-center gap-4 gap-lg-6">
                                              <!-- ✅ PERFECT CIRCLE AVATAR - NO GREEN RING, PROPER ALIGNMENT -->
                                              <?php 
                                                  $avatar = !empty($user['avatar']) ? $user['avatar'] : 'user.png';
                                              ?>
                                              <div style="position: relative; display: inline-block;">
                                                  <img src="../uploads/<?php echo $avatar; ?>" 
                                                       alt="user-avatar" 
                                                       class="d-block w-px-100 h-px-100 rounded-circle object-fit-cover border border-3 border-white shadow-sm"
                                                       id="uploadedAvatar"
                                                       style="width: 100px; height: 100px; object-fit: cover;">
                                              </div>

                                              <!-- ✅ BUTTONS & TEXT - PROPERLY ALIGNED -->
                                              <div class="flex-grow-1 ms-3 ms-sm-0">
                                                  <div class="button-wrapper d-flex flex-column flex-sm-row gap-2 align-items-start align-items-sm-center mb-3">
                                                      <label for="avatar" class="btn btn-sm btn-primary waves-effect waves-light" style="white-space: nowrap;">
                                                          <i class="icon-base ri ri-upload-2-line me-1"></i>
                                                          <span>Upload new photo</span>
                                                      </label>

                                                      <button type="button" class="btn btn-sm btn-outline-danger account-image-reset waves-effect">
                                                          <i class="icon-base ri ri-refresh-line me-1"></i>
                                                          Reset
                                                      </button>
                                                  </div>

                                                  <small class="text-muted">Allowed JPG, GIF or PNG. Max size of 800K</small>
                                              </div>
                                          </div>
                                      </div>

                                    <!-- FORM -->
                                    <div class="card-body pt-0">
                                        <form id="formAccountSettings" method="POST" enctype="multipart/form-data">
                                            <input type="hidden" name="id" value="<?php echo $user_id; ?>">

                                            <input 
                                                type="file" 
                                                name="avatar" 
                                                id="avatar" 
                                                class="account-file-input" 
                                                hidden 
                                                accept="image/png, image/jpeg">

                                            <div class="row mt-1 g-5">
                                                <div class="col-md-6 form-control-validation">
                                                    <div class="form-floating form-floating-outline">
                                                        <input class="form-control" type="text" name="first_name" value="<?php echo $first_name; ?>">
                                                        <label>First Name</label>
                                                    </div>
                                                </div>

                                                <div class="col-md-6 form-control-validation">
                                                    <div class="form-floating form-floating-outline">
                                                        <input class="form-control" type="text" name="last_name" value="<?php echo $last_name; ?>">
                                                        <label>Last Name</label>
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-floating form-floating-outline">
                                                        <input class="form-control" type="email" name="email" value="<?php echo $email; ?>">
                                                        <label>E-mail</label>
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="input-group input-group-merge">
                                                        <div class="form-floating form-floating-outline">
                                                            <input class="form-control" type="number" name="phone" value="<?php echo $phone; ?>">
                                                            <label>Phone Number</label>
                                                        </div>
                                                        <span class="input-group-text">US (+1)</span>
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="form-floating form-floating-outline">
                                                        <input class="form-control" type="text" name="username" value="<?php echo $username; ?>">
                                                        <label>Username</label>
                                                    </div>
                                                </div>

                                                <div class="col-md-6">
                                                    <div class="input-group form-floating form-floating-outline">
                                                        <input class="form-control" type="password" name="password" value="<?php echo $password_db; ?>" id="passwordField">
                                                        <label>Password</label>
                                                        <button type="button" class="btn btn-outline-secondary" onclick="togglePassword()">👁️</button>
                                                    </div>
                                                </div>

                                                <div class="mt-6">
                                                    <button type="button" name="update" class="btn btn-primary me-3 waves-effect waves-light" onclick="confirmUpdate()">
                                                        Save changes
                                                    </button>
                                                    <button type="reset" class="btn btn-outline-secondary waves-effect">Reset</button>
                                                </div>
                                            </div>
                                        </form>
                                    </div>
                                    <!-- /FORM -->
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- /Content -->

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

    <script>
        function togglePassword() {
            const pw = document.getElementById('passwordField');
            pw.type = (pw.type === "password") ? "text" : "password";
        }

        function confirmUpdate(){
            Swal.fire({
                title: "Update Profile?",
                text: "Do you want to change your information?",
                icon: "question",
                showCancelButton: true,
                confirmButtonColor: "#3085d6",
                cancelButtonColor: "#d33",
                confirmButtonText: "Yes, update it!"
            }).then((result) => {
                if(result.isConfirmed){
                    document.getElementById("formAccountSettings").submit();
                }
            });
        }

        document.addEventListener("DOMContentLoaded", function () {
            const avatarInput = document.getElementById('avatar');

            if (avatarInput) {
                avatarInput.addEventListener('change', function(event) {
                    const file = event.target.files[0];

                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            document.getElementById('uploadedAvatar').src = e.target.result;
                        }
                        reader.readAsDataURL(file);
                    }
                });
            }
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
    </style>
</body>
</html>