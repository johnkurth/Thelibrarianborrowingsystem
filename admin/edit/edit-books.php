<?php

include("../connect.php");

if(isset($_POST['update'])){
    $id = $_POST['id'];

    $title =$_POST['title'];
    $author =$_POST['author'];
    $publisher =$_POST['publisher'];
    $publication_year =$_POST['publication_year'];
    $category =$_POST['category'];
    $available_copies =$_POST['available_copies'];

    $sql = "UPDATE books SET
            title = '$title',
            author = '$author',
            publisher = '$publisher',
            publication_year = '$publication_year',
            category = '$category',
            available_copies = '$available_copies'
            WHERE id = '$id'";
    
    $result = mysqli_query($conn, $sql);

        if($result){
            echo "<script>
                    alert('Data Updated Successfully');
                    window.location.href='../view/view-book.php';
            
            </script>    
            ";      
        }
}




?>