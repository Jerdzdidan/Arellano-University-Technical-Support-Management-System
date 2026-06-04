<?php
    include('session-checker.php');
    require_once 'config.php';

    if ($text_usertype != 'ADMINISTRATOR') {
        $_SESSION['messages'][] = [
            'tags' => 'danger',
            'text' => 'You do not have permission to access this page.'
        ];
        header("location: home.php");
        exit;
    }

    if(!isset($_GET['username']) && empty(trim($_GET['username']))){
        $sql = "SELECT * FROM tblaccounts WHERE username = ?";
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "s", $_GET['username']);
            if(mysqli_stmt_execute($stmt)){
                $result = mysqli_stmt_get_result($stmt);
                $account = mysqli_fetch_array($result, MYSQLI_ASSOC);
            }
        }
        else{
            $messages[] = [
                'tags' => 'danger',
                'text' => 'No user specified.'
            ];
        }
    }
    else{
        $sql = "DELETE FROM tblaccounts WHERE username = ?";
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "s", $_GET['username']);
            if(mysqli_stmt_execute($stmt)){
                $sql = "INSERT INTO tbl_logs (datelog, timelog, action, module, performed_to, performed_by) VALUES (?, ?, ?, ?, ?, ?)";
                if($stmt = mysqli_prepare($link, $sql)){
                    $date = date('m/d/Y');
                    $time = date('h:i:sa');
                    $action = "Delete";
                    $module = "Accounts Management";
                    mysqli_stmt_bind_param($stmt, "ssssss", $date, $time, $action, $module, $_GET['username'], $_SESSION['username']);
                    if(mysqli_stmt_execute($stmt)){
                        $_SESSION['messages'][] = [
                            'tags' => 'success',
                            'text' => 'Deleted the account: '. $_GET['username'] . ' successfully!'
                        ];
                        header('location: accounts-management.php');
                        exit();
                    }
                }
                else{
                    $error = "Error on inserting logs statement.";
                }
            }
        }
        else{
            $error = "Error executing the update statement.";
        }
    }
?>
