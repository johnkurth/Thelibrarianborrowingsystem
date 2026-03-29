<?php
session_start();
include("../admin/connect.php");

// 1️⃣ Session validation
if (!isset($_SESSION['id'])) {
    header("Location: ../login.php");
    exit();
}

$id = (int)$_SESSION['id'];
$stmt = $conn->prepare("SELECT student_numbers FROM accounts WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$account = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$account) {
    die("User not found!");
}

$student_number = $account['student_numbers'];

// 2️⃣ Validate book_number
if (!isset($_GET['book_number']) || empty($_GET['book_number'])) {
    header("Location: borrowed.php?error=no_book");
    exit();
}

$book_number = $_GET['book_number'];

// 3️⃣ Get book info - PREPARED STATEMENT
$stmt = $conn->prepare("SELECT * FROM books WHERE book_number = ?");
$stmt->bind_param("s", $book_number);
$stmt->execute();
$book = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$book) {
    header("Location: borrowed.php?error=book_not_found");
    exit();
}

// 4️⃣ Check availability
if ($book['available_copies'] <= 0) {
    header("Location: borrowed.php?error=no_copies");
    exit();
}

// 5️⃣ Prepare borrow data
$title = $book['title'];
$borrow_date = date("Y-m-d H:i:s");
$due_date = date("Y-m-d H:i:s", strtotime("+1 day"));
$status = "Borrowed";

// 6️⃣ Insert borrow record - PREPARED STATEMENT
$stmt = $conn->prepare("
    INSERT INTO borrowed_bookss (student_numbers, book_number, title, borrow_date, due_date, status) 
    VALUES (?, ?, ?, ?, ?, ?)
");
$stmt->bind_param("ssssss", $student_number, $book_number, $title, $borrow_date, $due_date, $status);
$insert_success = $stmt->execute();
$stmt->close();

if (!$insert_success) {
    die("Borrow failed: " . $conn->error);
}

// 7️⃣ Update book copies - PREPARED STATEMENT
$stmt = $conn->prepare("UPDATE books SET available_copies = available_copies - 1 WHERE book_number = ?");
$stmt->bind_param("s", $book_number);
$stmt->execute();
$stmt->close();

// 8️⃣ Update book status
$new_available = $book['available_copies'] - 1;
$new_status = $new_available > 0 ? 'available' : 'not available';

$stmt = $conn->prepare("UPDATE books SET status = ? WHERE book_number = ?");
$stmt->bind_param("ss", $new_status, $book_number);
$stmt->execute();
$stmt->close();

header("Location: borrowed.php?success=borrowed");
exit();
?>