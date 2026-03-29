<?php
session_start();

// Kapag pinindot YES → saka lang mag logout
if (isset($_POST['confirm_logout'])) {
    $_SESSION = [];
    session_destroy();

    header("Location: ../index.php");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Logout Confirmation</title>
    <link rel="icon" type="image/x-icon" href="../assets/img/avatars/books.png" />
    <link rel="stylesheet" href="../assets/vendor/css/core.css">
</head>
<body style="display:flex;justify-content:center;align-items:center;height:100vh;background:#f5f5f5;">

    <div style="background:white;padding:30px;border-radius:10px;text-align:center;box-shadow:0 5px 15px rgba(0,0,0,0.1);">
        <h3>Are you sure you want to logout?</h3>
        <p>This will end your session.</p>

        <form method="POST" style="margin-top:20px;">
            <button type="submit" name="confirm_logout" 
                    style="padding:10px 20px;background:#dc3545;color:white;border:none;border-radius:5px;">
                Yes, Logout
            </button>

            <a href="javascript:history.back()" 
               style="padding:10px 20px;background:#6c757d;color:white;border-radius:5px;text-decoration:none;margin-left:10px;">
                No, Stay
            </a>
        </form>
    </div>

</body>
</html>