<?php

    include("connect.php");

    if (isset($_POST['update'])) {
        $id = $_POST['id'];

        $first_name =$_POST['first_name'];
        $last_name =$_POST['last_name'];
        $email =$_POST['email'];
        $username =$_POST['username'];
        $password =$_POST['password'];

        $sql ="UPDATE accounts SET 
                        first_name= '$first_name',
                        last_name='$last_name',
                        email='$email',
                        username='$username',
                        password='$password'
                        WHERE id ='$id'";

        $result = mysqli_query($conn, $sql);

        if($result){
            echo "<script>
                    alert('Data Updated Successfully');
                    window.location.href='../borrower.php';
            
            </script>    
            ";      
        }
    }

?>