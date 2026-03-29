<?php
session_start();
include("../admin/connect.php");

if(isset($_POST['update'])){
    $id = $_POST['id'];

    $title =$_POST['title'];
    $author =$_POST['author'];
    $publisher =$_POST['publisher'];
    $publication_year =$_POST['publication_year'];
    $available_copies =$_POST['available_copies'];
    $category =$_POST['category'];

    $sql = "UPDATE books SET
            title = '$title',
            author = '$author',
            publisher = '$publisher',
            publication_year = '$publication_year',
            available_copies = '$available_copies',
            category = '$category'
            WHERE id = '$id'";
    
    $result = mysqli_query($conn, $sql);

        if($result){
            echo "<script>
                    alert('Data Updated Successfully');
                    window.location.href='view-book.php';
            
            </script>    
            ";      
        }
}




?>