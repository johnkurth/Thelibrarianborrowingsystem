<?php
   
    include("../connect.php");

    if(isset($_GET['id'])){
        $id = $_GET['id'];

        $sql = "DELETE FROM accounts WHERE id = ?";
        $stmt = $conn->prepare($sql);
        $stmt->bind_param("i", $id);

        if($stmt->execute()){
            echo "<script>
                    alert('Data Deleted');
                    window.location.href = '../librarian.php';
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