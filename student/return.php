<?php
session_start();
include("../admin/connect.php");

if (!isset($_GET['id'])) {
    header("Location: borrowed.php?error=no_id");
    exit();
}

$id = (int)$_GET['id']; // Cast to int for safety

// 1️⃣ Get borrowed record - PREPARED STATEMENT
$stmt = $conn->prepare("SELECT * FROM borrowed_bookss WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();
$stmt->close();

if (!$data) {
    header("Location: borrowed.php?error=record_not_found");
    exit();
}

// 2️⃣ Calculate dates and fine
$return_datetime = date("Y-m-d H:i:s");
$due_date = $data['due_date'];
$fine_per_day = 10;
$fine = 0;

$due = strtotime($due_date);
$return = strtotime($return_datetime);

if ($return > $due) {
    $days_late = ceil(($return - $due) / (60 * 60 * 24));
    $fine = $days_late * $fine_per_day;
}

$status = "pending"; // Always pending first

// 3️⃣ Insert to returned_books - PREPARED STATEMENT
$stmt = $conn->prepare("
    INSERT INTO returned_books 
    (student_numbers, book_number, borrow_book, return_book, due_date, status, fine) 
    VALUES (?, ?, ?, ?, ?, ?, ?)
");
$stmt->bind_param(
    "ssssssd",
    $data['student_numbers'],
    $data['book_number'],
    $data['borrow_date'],
    $return_datetime,
    $data['due_date'],
    $status,
    $fine
);

if (!$stmt->execute()) {
    die("Return failed: " . $stmt->error);
}
$stmt->close();

// 4️⃣ Delete from borrowed - PREPARED STATEMENT
$stmt = $conn->prepare("DELETE FROM borrowed_bookss WHERE id = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

// 5️⃣ Return book to available - PREPARED STATEMENT
$stmt = $conn->prepare("UPDATE books SET available_copies = available_copies + 1, status = 'available' WHERE book_number = ?");
$stmt->bind_param("s", $data['book_number']);
$stmt->execute();
$stmt->close();

header("Location: borrowed.php?success=returned");
exit();
?>