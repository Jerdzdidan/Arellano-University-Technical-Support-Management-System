<?php
    include('session-checker.php');
    require_once 'config.php';

    if ( $text_usertype != 'ADMINISTRATOR' &&  $text_usertype != 'TECHNICAL') {
        $_SESSION['messages'][] = [
            'tags' => 'danger',
            'text' => 'You do not have permission to access this page.'
        ];
        header("location: home.php");
        exit;
    }

    if(!isset($_GET['asset_number']) && empty(trim($_GET['asset_number']))){
        $sql = "SELECT * FROM tblequipment WHERE asset_number = ?";
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "s", $_GET['asset_number']);
            if(mysqli_stmt_execute($stmt)){
                $result = mysqli_stmt_get_result($stmt);
                $account = mysqli_fetch_array($result, MYSQLI_ASSOC);
            }
        }
        else{
            $messages[] = [
                'tags' => 'danger',
                'text' => 'No equipment specified.'
            ];
        }
    }
    else{
        $sql = "DELETE FROM tblequipment WHERE asset_number = ?";
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "s", $_GET['asset_number']);
            if(mysqli_stmt_execute($stmt)){
                $sql = "INSERT INTO tbl_logs (datelog, timelog, action, module, performed_to, performed_by) VALUES (?, ?, ?, ?, ?, ?)";
                if($stmt = mysqli_prepare($link, $sql)){
                    $date = date('m/d/Y');
                    $time = date('h:i:sa');
                    $action = "Delete";
                    $module = "Equipments Management";
                    mysqli_stmt_bind_param($stmt, "ssssss", $date, $time, $action, $module, $_GET['asset_number'], $_SESSION['username']);
                    if(mysqli_stmt_execute($stmt)){
                        $_SESSION['messages'][] = [
                            'tags' => 'success',
                            'text' => 'Deleted the equipment: '. $_GET['asset_number'] . ' successfully!'
                        ];
                        header('location: equipment-management.php');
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
