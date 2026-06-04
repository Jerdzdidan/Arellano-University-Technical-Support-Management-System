<?php
    include('session-checker.php');
    require_once 'config.php';

    if ( $text_usertype != 'ADMINISTRATOR' &&  $text_usertype != 'STAFF' && $text_usertype != 'USER') {
        $_SESSION['messages'][] = [
            'tags' => 'danger',
            'text' => 'You do not have permission to access this page.'
        ];
        header("location: home.php");
        exit;
    }

    if(isset($_GET['ticket_number']) && !empty(trim($_GET['ticket_number']))){
        $sql = "SELECT * FROM tbltickets WHERE ticket_number = ?";
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "s", $_GET['ticket_number']);
            if(mysqli_stmt_execute($stmt)){
                $result = mysqli_stmt_get_result($stmt);
                $row = mysqli_fetch_array($result, MYSQLI_ASSOC);
            }
        }
        else{
            $_SESSION['messages'][] = [
                'tags' => 'danger',
                'text' => 'No ticket specified.'
            ];
        }
    }
    else{
        $_SESSION['messages'][] = [
            'tags' => 'danger',
            'text' => 'No ticket specified.'
        ];
        header('location: tickets-management.php');
        exit();
    }

    $error = 0;

    if($text_usertype == "ADMINISTRATOR" && $row['status'] != "CLOSED"){
        $error += 1;
        $error_message = "You can only delete tickets with the status: CLOSED.";
    }
    else{
        if($row['status'] != "CLOSED" && $row['status'] != "PENDING"){
            $error += 1;
            $error_message = "You can only delete tickets with the status: CLOSED or PENDING.";
        }
    }

    if ($error <= 0){
        $sql = "DELETE FROM tbltickets WHERE ticket_number = ?";
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "s", $_GET['ticket_number']);
            if(mysqli_stmt_execute($stmt)){
                $sql = "INSERT INTO tbl_logs (datelog, timelog, action, module, performed_to, performed_by) VALUES (?, ?, ?, ?, ?, ?)";
                if($stmt = mysqli_prepare($link, $sql)){
                    $date = date('m/d/Y');
                    $time = date('h:i:sa');
                    $action = "Delete";
                    $module = "Tickets Management";
                    mysqli_stmt_bind_param($stmt, "ssssss", $date, $time, $action, $module, $_GET['ticket_number'], $_SESSION['username']);
                    if(mysqli_stmt_execute($stmt)){
                        $_SESSION['messages'][] = [
                            'tags' => 'success',
                            'text' => 'Deleted the ticket: '. $_GET['ticket_number'] . ' successfully!'
                        ];
                        header('location: tickets-management.php');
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
    else{
        $_SESSION['messages'][] = [
            'tags' => 'warning',
            'text' => $error_message
        ];
        header('location: tickets-management.php');
        exit();
    }


?>
