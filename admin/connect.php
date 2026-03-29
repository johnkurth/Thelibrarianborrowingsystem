<?php

    $server = "localhost";
    $user = "root";
    $pass = "";
    $db = "user";

    $conn = new mysqli($server,$user,$pass,$db);

    if($conn ->connect_error){
        die("Connection Failed" .$conn->connect_error);
    }


?>