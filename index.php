<?php
session_start();
include("admin/connect.php");

// 🔐 Prevent session fixation (security)
session_regenerate_id(true);

$error = "";

// 👉 kapag naka-login na, hindi na pwede bumalik sa login page
if(isset($_SESSION['id'])){
    header("Location: admin/index.php"); // or pwede mo i-detect role
    exit();
}

if(isset($_POST['login'])){

$username = mysqli_real_escape_string($conn, $_POST['username']);
$password = mysqli_real_escape_string($conn, $_POST['password']);

$sql = "SELECT * FROM accounts 
        WHERE username='$username' 
        AND password='$password' 
        AND status='active'";

$result = mysqli_query($conn,$sql);

if(mysqli_num_rows($result) > 0){

$row = mysqli_fetch_assoc($result);

// ✅ MAIN SESSION (IMPORTANT - ito gagamitin sa auth)
$_SESSION['id'] = $row['id'];

// OPTIONAL (ok lang to keep)
$_SESSION['student_numbers'] = $row['student_numbers'];
$_SESSION['first_name'] = $row['first_name'];
$_SESSION['last_name'] = $row['last_name'];
$_SESSION['username'] = $row['username'];
$_SESSION['role'] = $row['role'];


// 🔥 CHECK ROLE (same flow mo, untouched)
if($row['role'] == "admin"){

    header("Location: admin/index.php");
    exit();

}else if($row['role'] == "librarian"){

    header("Location: user/index.php");
    exit();

}else if($row['role'] == "student"){

    header("Location: student/index.php");
    exit();

}else{

    $error = "Unknown role!";
}

}else{
    // 🔥 ADD THIS (para hindi silent fail)
    $error = "Invalid username or password!";
}

}
?>

<!doctype html>

<html
  lang="en"
  class="layout-wide customizer-hide"
  data-assets-path="../assets/"
  data-template="vertical-menu-template-free">
  <head>
    <meta charset="utf-8" />
    <meta
      name="viewport"
      content="width=device-width, initial-scale=1.0, user-scalable=no, minimum-scale=1.0, maximum-scale=1.0" />
    <meta name="robots" content="noindex, nofollow" />

    <title>Student Information</title>

    <meta name="description" content="" />

    <!-- Favicon -->
    <link rel="icon" type="image/x-icon" href="assets/img/avatars/books.png" />

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
      href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&ampdisplay=swap"
      rel="stylesheet" />

    <link rel="stylesheet" href="assets/vendor/fonts/iconify-icons.css" />

    <!-- Core CSS -->
    <!-- build:css assets/vendor/css/theme.css -->

    <link rel="stylesheet" href="assets/vendor/libs/node-waves/node-waves.css" />

    <link rel="stylesheet" href="assets/vendor/css/core.css" />
    <link rel="stylesheet" href="assets/css/demo.css" />
    <link rel="stylesheet" href="assets/css/custom.css" />
    <link rel="stylesheet" href="assets/css/another.css">

    <!-- Vendors CSS -->

    <link rel="stylesheet" href="assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.css" />

    <!-- endbuild -->

    <!-- Page CSS -->
    <!-- Page -->
    <link rel="stylesheet" href="assets/vendor/css/pages/page-auth.css" />

    <!-- Helpers -->
    <script src="assets/vendor/js/helpers.js"></script>
    <!--! Template customizer & Theme config files MUST be included after core stylesheets and helpers.js in the <head> section -->

    <!--? Config: Mandatory theme config file contain global vars & default theme options, Set your preferred theme option in this file. -->

    <script src="assets/js/config.js"></script>
  </head>

  <body>
    <!-- Content -->

    <div class="position-relative">
      <div class="authentication-wrapper authentication-basic container-p-y">
        <div class="authentication-inner py-6 mx-4">
          <!-- Login -->
          <div class="card-login p-sm-7 p-2">
            <!-- Logo -->
            <div class="app-brand justify-content-center mt-5">
              <a href="index.html" class="app-brand-link gap-3">
                <span class="app-brand-logo demo">
                  <span class="text-primary">
                    
                  </span>
                </span>
                <span class="app-brand-text demo text-heading fw-semibold">Login</span>
              </a>
            </div>
            <!-- /Logo -->

            <div class="card-body mt-1">
              <h4 class="mb-1">Welcome!<img src="assets/img/icons/brands/shuriken.png" class="kunai-icon"></h4>
              <p class="mb-5" style="color: black;">Please sign-in to your <span class="color">account</span> and start the adventure</p>

              <?php 
              
              
              if($error != ""){ 
                
                ?>
                <div style="color:red; text-align:center; margin-bottom:10px;">
              <?php 
              
              echo $error; 
              
              ?>
                </div>
                <?php 
                
                } 
                
                ?>

              <form id="formAuthentication" class="mb-5" method="POST">
                <div class="form-floating form-floating-outline mb-5 form-control-validation">
                  <input
                    type="text"
                    class="form-control"
                    id="email"
                    name="username"
                    placeholder="Enter your Username"
                    autofocus />
                  <label for="email">Email or Username</label>
                </div>
                <div class="mb-5">
                  <div class="form-password-toggle form-control-validation">
                    <div class="input-group input-group-merge">
                      <div class="form-floating form-floating-outline">
                        <input
                          type="password"
                          id="password"
                          class="form-control"
                          name="password"
                          placeholder="&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;&#xb7;"
                          aria-describedby="Password" />
                        <label for="password">Password</label>
                      </div>
                      <span class="input-group-text cursor-pointer"
                        ><i class="icon-base ri ri-eye-off-line icon-20px"></i
                      ></span>
                    </div>
                  </div>
                </div>
                <div class="mb-5">
                  <button class="btn btn-primary d-grid w-100" type="submit" name="login">login</button>
                </div>
              </form>

              <p class="text-center mb-5">
                
                
              </p>
            </div>
          </div>
          <!-- /Login -->
          <!-- IMAGE SA LOGIN BOARD EWAN -->
          
        
          
      </div>
    </div>

    <!-- / Content -->


    <!-- Core JS -->

    <script src="assets/vendor/libs/jquery/jquery.js"></script>

    <script src="assets/vendor/libs/popper/popper.js"></script>
    <script src="assets/vendor/js/bootstrap.js"></script>
    <script src="assets/vendor/libs/node-waves/node-waves.js"></script>

    <script src="assets/vendor/libs/perfect-scrollbar/perfect-scrollbar.js"></script>

    <script src="assets/vendor/js/menu.js"></script>

    <!-- endbuild -->

    <!-- Vendors JS -->

    <!-- Main JS -->

    <script src="assets/js/main.js"></script>

    <!-- Page JS -->

    <!-- Place this tag before closing body tag for github widget button. -->
    <script async="async" defer="defer" src="https://buttons.github.io/buttons.js"></script>
  </body>
  <style>
    .color{
      color: #d7535e;
    }
  </style>
</html>
