<?php
session_start();
    include("../admin/connect.php");

    if(isset($_GET['id'])){
        $id = $_GET['id'];

        $sql = "DELETE FROM books WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);

        if($stmt->execute()){
            echo "<script>
                    alert('Data Deleted');
                    window.location.href = 'view-book.php';
            </script>";
        }else{
            echo "Error";
        }
        $stmt ->close();
        $conn ->close();
    }else{
        echo "ID CANNOT BE FOUND";
    }

?>