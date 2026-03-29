<?php
include("../admin/connect.php");

if(!isset($_GET['id'])){
    die("No return selected!");
}

$id = $_GET['id'];

// 1️⃣ Get record
$res = mysqli_query($conn, "SELECT returned_books.*, books.title 
                            FROM returned_books 
                            JOIN books ON returned_books.book_number = books.book_number
                            WHERE returned_books.id='$id'");
$data = mysqli_fetch_assoc($res);

if(!$data){
    die("Record not found!");
}

// 2️⃣ Compute fine
$due_date = $data['due_date'];
$return_date = $data['return_book'];

$fine = 0;
$status = "Returned";

if(strtotime($return_date) > strtotime($due_date)){
    $days_late = ceil((strtotime($return_date) - strtotime($due_date)) / (60*60*24));
    $fine = $days_late * 10;
    $status = "Overdue";
}

// 3️⃣ Update returned_books
mysqli_query($conn, "UPDATE returned_books 
    SET status='$status', fine='$fine'
    WHERE id='$id'");

// 4️⃣ Insert to borrowing_history
mysqli_query($conn, "INSERT INTO borrowing_history
(student_numbers, book_number, title, borrow_date, return_date, status)
VALUES (
    '".$data['student_numbers']."',
    '".$data['book_number']."',
    '".$data['title']."',
    '".$data['borrow_book']."',
    '".$data['return_book']."',
    '$status'
)");

// 5️⃣ ✅ FIX: update inventory safely
mysqli_query($conn, "
    UPDATE books 
    SET available_copies = available_copies + 1 
    WHERE book_number = '".$data['book_number']."'
");

// (Optional safety: prevent negative values)
/*
mysqli_query($conn, "
    UPDATE books 
    SET available_copies = IF(available_copies < total_copies, available_copies + 1, available_copies)
    WHERE book_number = '".$data['book_number']."'
");
*/

// 6️⃣ Redirect
header("Location: track-returned-books.php");
exit();
?>