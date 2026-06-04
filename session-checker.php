<?php

session_start();
if(isset($_SESSION['username'])){
    $text_username = $_SESSION['username'];
    $text_usertype = $_SESSION['usertype'];
    $currentPage = basename($_SERVER['PHP_SELF']);

    if($_SESSION['status'] != "ACTIVE"){
        header("Location: login.php?inactive=true");
    }
    
    if ($_SESSION['alertshow']) {
        echo "<script>
            var login_sucessful = true
          </script>";
    }
    else{
        echo "<script>
            var login_sucessful = false
          </script>";
    }
    
}
else{
    header("Location: login.php");
    exit();
}


?>