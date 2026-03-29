<?php

include("../connect.php");

if(isset($_POST['update'])){
    $id = $_POST['id'];

    $subject =$_POST['subject'];

    $sql = "UPDATE categories SET
            subject = '$subject'
            WHERE id = '$id'";
    
    $result = mysqli_query($conn, $sql);

        if($result){
            echo "<script>
                    alert('Data Updated Successfully');
                    window.location.href='../view/view-categ.php';
            
            </script>    
            ";      
        }
}




?>