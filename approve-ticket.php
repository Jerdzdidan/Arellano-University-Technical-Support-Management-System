<?php
    include('session-checker.php');
    require_once 'config.php';

    $error = 0;
    $errorMessages = [];

    if ($text_usertype != 'ADMINISTRATOR') {
        $error += 1;
        $errorMessages[] = 'You do not have permission to access this page.<br>';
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

    if ($row['status'] != "WAITING-FOR-APPROVAL"){
        $error += 1;
        $errorMessages[] = 'You can only approve a ticket with the status: WAITING-FOR-APPROVAL.<br>';
    }

    if ($error <= 0){
        $sql = "UPDATE tbltickets SET status = ?, approved_by = ?, date_approved = ? WHERE ticket_number = ?";
        if($stmt = mysqli_prepare($link, $sql)){
            $status = "CLOSED";
            $date_approved = date('m/d/Y');
            mysqli_stmt_bind_param($stmt, "ssss", $status, $text_username, $date_approved , $_GET['ticket_number']);
            if(mysqli_stmt_execute($stmt)){
                $sql = "INSERT INTO tbl_logs (datelog, timelog, action, module, performed_to, performed_by) VALUES (?, ?, ?, ?, ?, ?)";
                if($stmt = mysqli_prepare($link, $sql)){
                    $date = date('m/d/Y');
                    $time = date('h:i:sa');
                    $action = "Approve";
                    $module = "Tickets Management";
                    mysqli_stmt_bind_param($stmt, "ssssss", $date, $time, $action, $module, $_GET['ticket_number'], $_SESSION['username']);
                    if(mysqli_stmt_execute($stmt)){
                        $_SESSION['messages'][] = [
                            'tags' => 'success',
                            'text' => 'Closed the ticket: '. $_GET['ticket_number'] . ' successfully!'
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
