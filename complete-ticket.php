<?php
    include('session-checker.php');
    require_once 'config.php';

    if ( $text_usertype != 'TECHNICAL') {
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
    $errorMessages = [];

    if ($row['status'] != "ON-GOING"){
        $error = 1;
        $errorMessages[] = 'You can only complete an ON-GOING ticket.<br>';
    }

    if($row['assigned_to'] != $text_username){
        $error = 1;
        $errorMessages[] = 'You cannot complete a ticket that is not assigned to you.<br>';
    }

    if ($error <= 0){
        $sql = "UPDATE tbltickets SET status = ?, date_completed = ? WHERE ticket_number = ?";
        if($stmt = mysqli_prepare($link, $sql)){
            $status = "WAITING-FOR-APPROVAL";
            $date_completed = date('m/d/Y');
            mysqli_stmt_bind_param($stmt, "sss", $status, $date_completed, $_GET['ticket_number']);
            if(mysqli_stmt_execute($stmt)){
                $sql = "INSERT INTO tbl_logs (datelog, timelog, action, module, performed_to, performed_by) VALUES (?, ?, ?, ?, ?, ?)";
                if($stmt = mysqli_prepare($link, $sql)){
                    $date = date('m/d/Y');
                    $time = date('h:i:sa');
                    $action = "Complete";
                    $module = "Tickets Management";
                    mysqli_stmt_bind_param($stmt, "ssssss", $date, $time, $action, $module, $_GET['ticket_number'], $_SESSION['username']);
                    if(mysqli_stmt_execute($stmt)){
                        $_SESSION['messages'][] = [
                            'tags' => 'success',
                            'text' => 'Completed the ticket: '. $_GET['ticket_number'] . ' successfully!'
                        ];
                        header('location: tickets-management.php');
                        exit();
                    }
                }
            }
        }
        else{
            $error = "Error executing the update statement.";
        }
    }
    else{
        $combinedError = implode(' ', $errorMessages);
        $_SESSION['messages'][] = [
                'tags' => 'warning',
                'text' => $combinedError
            ];
        header('location: tickets-management.php');
        exit();
    }


?>
