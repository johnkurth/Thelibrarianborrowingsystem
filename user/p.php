<?php
session_start();
include("../admin/connect.php");

if(!isset($_GET['id'])){
    header("Location: Borrowed-books.php");
    exit();
}

$id = $_SESSION['id'];
$user_query = mysqli_query($conn, "SELECT * FROM accounts WHERE id='$id'");
$user = mysqli_fetch_assoc($user_query);

$borrow_id = $_GET['id'];

/* GET BORROWED BOOK */
$borrow_result = mysqli_query($conn,"SELECT * FROM borrowed_books WHERE id='$borrow_id'");
$borrow = mysqli_fetch_assoc($borrow_result);

$user_id = $borrow['user_id'];
$book_id = $borrow['book_id'];

/* GET USER */
$user_result = mysqli_query($conn,"SELECT * FROM accounts WHERE id='$user_id'");
$user = mysqli_fetch_assoc($user_result);

/* GET BOOK */
$book_result = mysqli_query($conn,"SELECT * FROM books WHERE id='$book_id'");
$book = mysqli_fetch_assoc($book_result);


/* UPDATE USER PROFILE */
if(isset($_POST['update_profile'])){

$firstname = $_POST['first_name'];
$lastname = $_POST['last_name'];
$email = $_POST['email'];
$phone = $_POST['phone'];

mysqli_query($conn,"UPDATE accounts 
SET first_name='$firstname',
last_name='$lastname',
email='$email',
phone='$phone'
WHERE id='$user_id'");

echo "<script>
Swal.fire('Success','Profile Updated Successfully','success')
.then(()=>{window.location.href='view-borrowed.php?id=$borrow_id';});
</script>";

}


/* RETURN BOOK */
if(isset($_POST['return_book'])){

mysqli_query($conn,"UPDATE borrowed_books SET status='Returned' WHERE id='$borrow_id'");

echo "<script>
Swal.fire('Success','Book Returned Successfully','success')
.then(()=>{window.location.href='Borrowed-books.php';});
</script>";

}

?>

<!DOCTYPE html>
<html>
<head>

<title>Borrowed Book Details</title>

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

<style>

body{
font-family:'Poppins',sans-serif;
background:#f0f2f5;
}

.sidebar{
min-height:100vh;
background: linear-gradient(180deg,#e114f8 0%,#9b05ac 100%);
color:white;
}

.sidebar a{
color:rgba(255,255,255,0.8);
text-decoration:none;
padding:15px 20px;
display:block;
transition:.3s;
}

.sidebar a:hover{
background:rgba(255,255,255,0.1);
color:white;
border-left:4px solid white;
}

.card-custom{
border:none;
border-radius:15px;
box-shadow:0 5px 15px rgba(0,0,0,0.05);
}

.btn-custom{
border-radius:50px;
padding:8px 25px;
}

.btn-upd{
background:#e114f8;
color:white;
border:none;
}

.btn-upd:hover{
background:white;
color:#e114f8;
border:1px solid purple;
}

</style>
</head>

<body>

<div class="container-fluid">
<div class="row">

<!-- SIDEBAR -->
<div class="col-md-2 sidebar p-0 d-none d-md-block">

<div class="p-4 text-center">
<h4><i class="fas fa-book"></i> Library</h4>
</div>

<nav class="mt-3">

<a href="index.php">
<i class="fas fa-home"></i> Dashboard
</a>

<a href="view-profile.php">
<i class="fas fa-user"></i> Users
</a>

<a href="view-book.php">
<i class="fas fa-book"></i> Books
</a>

<a href="Borrowed-books.php">
<i class="fas fa-book-reader"></i> Borrowed Books
</a>

<a href="../login.php">
<i class="fas fa-sign-out-alt"></i> Logout
</a>

</nav>
</div>


<!-- MAIN CONTENT -->
<div class="col-md-10 p-4">

<h3 class="mb-4">Borrowed Book Information</h3>

<div class="row">

<!-- PROFILE CARD -->
<div class="col-md-4">

<div class="card card-custom p-4 text-center">

<div class="mb-3">
<div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center"
style="width:100px;height:100px;font-size:40px;">
<i class="fas fa-user"></i>
</div>
</div>

<h4><?php echo $user['first_name']." ".$user['last_name']; ?></h4>

<p class="text-muted">
Student #: <?php echo $user['student_numbers']; ?>
</p>

<hr>

<div class="text-start">

<p><b>Email:</b> <?php echo $user['email']; ?></p>

<p><b>Phone:</b> <?php echo $user['phone']; ?></p>

<p><b>Status:</b> <span class="badge bg-success">Active</span></p>

</div>

</div>

</div>


<!-- DETAILS -->
<div class="col-md-8">

<div class="card card-custom p-4 mb-4">

<h5 class="mb-4">Student Information</h5>

<form method="POST">

<div class="row">

<div class="col-md-6 mb-3">
<label>First Name</label>
<input type="text" name="first_name" class="form-control"
value="<?php echo $user['first_name']; ?>">
</div>

<div class="col-md-6 mb-3">
<label>Last Name</label>
<input type="text" name="last_name" class="form-control"
value="<?php echo $user['last_name']; ?>">
</div>

<div class="col-md-6 mb-3">
<label>Email</label>
<input type="email" name="email" class="form-control"
value="<?php echo $user['email']; ?>">
</div>

<div class="col-md-6 mb-3">
<label>Phone</label>
<input type="text" name="phone" class="form-control"
value="<?php echo $user['phone']; ?>">
</div>

</div>

<button type="submit" name="update_profile" class="btn btn-upd btn-custom">
Update Profile
</button>

</form>

</div>


<!-- BOOK DETAILS -->
<div class="card card-custom p-4">

<h5 class="mb-4">Book Information</h5>

<div class="row">

<div class="col-md-6 mb-3">
<label>Book Number</label>
<input type="text" class="form-control"
value="<?php echo $book['id']; ?>" readonly>
</div>

<div class="col-md-6 mb-3">
<label>Title</label>
<input type="text" class="form-control"
value="<?php echo $book['title']; ?>" readonly>
</div>

<div class="col-md-6 mb-3">
<label>Author</label>
<input type="text" class="form-control"
value="<?php echo $book['author']; ?>" readonly>
</div>

<div class="col-md-6 mb-3">
<label>Category</label>
<input type="text" class="form-control"
value="<?php echo $book['category']; ?>" readonly>
</div>

<div class="col-md-6 mb-3">
<label>Due Date</label>
<input type="text" class="form-control"
value="<?php echo $borrow['due_date']; ?>" readonly>
</div>

</div>

<form method="POST">

<button type="submit" name="return_book" class="btn btn-success btn-custom">
Return Book
</button>

<a href="Borrowed-books.php" class="btn btn-secondary btn-custom">
Back
</a>

</form>

</div>

</div>

</div>

</div>
</div>

</div>

</body>
</html>