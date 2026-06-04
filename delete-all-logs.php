<?php
    include('session-checker.php');
    require_once 'config.php';

    if ( $text_usertype != 'ADMINISTRATOR') {
        $_SESSION['messages'][] = [
            'tags' => 'danger',
            'text' => 'You do not have permission to access this page.'
        ];
        header("location: home.php");
        exit;
    }

    $sql = "DELETE FROM tbl_logs";
    if($stmt = mysqli_prepare($link, $sql)){
        if(mysqli_stmt_execute($stmt)){
            $_SESSION['messages'][] = [
                'tags' => 'success',
                'text' => 'Cleared all logs successfully!'
            ];
            header('location: system-logs.php');
            exit();
        }
    }
    else{
        $_SESSION['messages'][] = [
            'tags' => 'danger',
            'text' => 'No user specified.'
        ];
        header('location: system-logs.php');
        exit();
    }


?>
