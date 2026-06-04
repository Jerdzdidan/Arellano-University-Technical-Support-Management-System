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

    $messages = [];

    if(isset($_SESSION['messages'])) {
        $messages = $_SESSION['messages'];
        unset($_SESSION['messages']);
    }


    if(isset($_POST['btnAssign'])){
        $sql = "UPDATE tbltickets SET status = ?, assigned_to = ?, date_assigned = ? WHERE ticket_number = ?";
        if($stmt = mysqli_prepare($link, $sql)){
            $status = 'ON-GOING';
            $date_assigned = date('m/d/Y');
            mysqli_stmt_bind_param($stmt, "ssss",
                $status,
                $_POST['cmbTechnician'],
                $date_assigned,
                $_POST['ticket_number']
            );
            if(mysqli_stmt_execute($stmt)){
                $sql = "INSERT INTO tbl_logs (datelog, timelog, action, module, performed_to, performed_by) VALUES (?, ?, ?, ?, ?, ?)";
                if($stmt = mysqli_prepare($link, $sql)){
                    $date = date('m/d/Y');
                    $time = date('h:i:sa');
                    $action = "Assign";
                    $module = "Tickets Management";
                    mysqli_stmt_bind_param($stmt, "ssssss", $date, $time, $action, $module, $_POST['ticket_number'], $_SESSION['username']);
                    if(mysqli_stmt_execute($stmt)){
                        $_SESSION['messages'][] =[
                            'tags' => 'success',
                            'text' => 'Ticket number: ' . $_POST['ticket_number'] . ' assigned to ' . $_POST['cmbTechnician'] . ' successfully!'
                        ];
                        header('location: tickets-management.php');
                        exit();
                    }
                }

            }
        }
        else{
            $messages[] = [
                'tags' => 'danger',
                'text' => 'Error preparing the ticket update statement.'
            ];
        }
    }
    else{
        if(isset($_GET['ticket_number']) && !empty(trim($_GET['ticket_number']))){
            $sql = "SELECT * FROM tbltickets WHERE ticket_number = ?";
            if($stmt = mysqli_prepare($link, $sql)){
                mysqli_stmt_bind_param($stmt, "s", $_GET['ticket_number']);
                if(mysqli_stmt_execute($stmt)){
                    $result = mysqli_stmt_get_result($stmt);
                    if(mysqli_num_rows($result) == 0){
                        $_SESSION['messages'][] = [
                            'tags' => 'danger',
                            'text' => 'No ticket specified.'
                        ];
                        header('location: tickets-management.php');
                        exit();
                    }
                    else{
                        $ticket = mysqli_fetch_array($result, MYSQLI_ASSOC);
                        if ($ticket['status'] != "PENDING" && $ticket['status'] != "ON-GOING"){
                            $_SESSION['messages'][] = [
                                'tags' => 'warning',
                                'text' => 'You can only assign tickets with the status: PENDING or ON-GOING.'
                            ];
                            header('location: tickets-management.php');
                            exit();
                        }
                    }
                }
            } else {
                $_SESSION['messages'][] = [
                    'tags' => 'danger',
                    'text' => 'Error on preparing ticket SELECT statement.'
                ];
            }
        }

        $sql = "SELECT * FROM tblaccounts WHERE usertype = ? AND status = ?";
        if($stmt = mysqli_prepare($link, $sql)){
            $usertype = 'TECHNICAL';
            $status = 'ACTIVE';
            mysqli_stmt_bind_param($stmt, "ss", $usertype, $status);
            if(mysqli_stmt_execute($stmt)){
                $result = mysqli_stmt_get_result($stmt);
                $technicians = getRows($result);
            }
            else {
                $technicians = [];
            }
        }

    }

    function getRows($result){
        $rows = [];
        while ($row = mysqli_fetch_array($result)) {
            $rows[] = $row;
        }
        return $rows;
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AUTSMS - Accounts Management</title>
    <!-- ICON AND MAIN CSS -->
    <link rel="icon" href="images/Arellano_University_New_Logo.png" type="image/x-icon">
    <link rel="stylesheet" type="text/css" href="main.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.css">
    <script src="https://kit.fontawesome.com/c5804bd254.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="//cdn.datatables.net/2.2.2/css/dataTables.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto|Varela+Round">
    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

    <style>
    .select2-dropdown.custom-select-dropdown .select2-results {
        max-height: 200px;  
        overflow-y: auto;
    }
    </style>
</head>
<body>

    <!-- ==== SIDEBAR ==== -->
    <div id="page-wrapper" class="d-flex" style="min-height: 100vh;">
        <!-- SIDEBAR -->
        <?php include('sidebar.php'); ?>

        <!-- Content Wrapper (Header + Main Content) -->
        <div id="content-wrapper" class="flex-grow-1">
            <header class="site-header">
                <nav class="navbar navbar-expand-md">
                    <div class="container">
                        <!-- Sidebar Toggle Button -->
                        <div class="navbar-nav align-items-xl-center">
                            <button id="sidebarToggle" class="btn btn-outline-light me-3 my-auto">
                                <i class="ri-menu-2-line"></i>
                            </button>
                        </div>
                        <div class="ms-2 me-auto my-auto">
                            <h5 class="d-flex align-items-end gap-1 mb-1">
                                <span class="text-light nav-font">
                                    <?php if (isset($text_username) && $text_username): ?>
                                        Welcome, <span class="text-info"><?php echo $text_username; ?> (<?php echo $text_usertype; ?>)</span><br>
                                    <?php endif; ?>
                                    <small id="clock" class="text-light-subtle"></small>
                                </span>
                                <span><img src="images/hand.gif" alt="" style="height: 2em; width: auto; vertical-align: middle;"></span>
                            </h5>
                        </div>
                        <!-- Right Side Navbar -->
                        <div class="navbar-nav ms-auto nav-font">
                            <a class="nav-item nav-link" href="logout.php">
                                <i class="ri-logout-box-fill"></i>Logout
                            </a>
                        </div>
                    </div>
                </nav>
            </header>

            <main id="main-content" role="main" class="container mt-3">
                <div class="row">
                    <div class="col">
                        <?php if (!empty($messages)): ?>
                            <?php foreach ($messages as $message): ?>
                                <div class="alert alert-<?php echo htmlspecialchars($message['tags']); ?>">
                                    <?php echo $message['text']; ?>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>

                        <h3 class="mb-3">Tickets Management - <span class="text-primary">Assign Ticket</span></h3>
                        <article class="content-section border rounded p-0 shadow-lg border-dark-subtle">
                            <div class="container mt-2">
                                <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
                                    <div class="row">
                                        <div class="col-6">
                                            <label for="" class="form-label fw-semibold">Ticket Number: </label>
                                            <input type="text" name="labelTicketNumber" id="labelTicketNumber" class="form-control mb-3 border border-dark-subtle bg-dark-subtle" value="<?php echo $_GET['ticket_number'] ?>" disabled readonly>
                                            <input type="hidden" name="ticket_number" value="<?php echo htmlspecialchars($_GET['ticket_number']); ?>">
                                        </div>
                                        <div class="col-6">
                                            <label for="" class="form-label fw-semibold">Problem: </label>
                                            <input type="text" name="labelProblem" id="labelTicketNumber" class="form-control mb-3 border border-dark-subtle bg-dark-subtle" value="<?php echo $ticket['problem'] ?>" disabled readonly>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col">
                                            <label for="" class="form-label fw-semibold">Details: </label>
                                            <textarea name="txtDetails" id="txtDetails" class="form-control mb-3 border border-dark-subtle bg-dark-subtle" disabled readonly><?php echo $ticket['details'] ?></textarea>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col">
                                            <label for="cmbTechnician" class="form-label fw-semibold">Assign to: </label>
                                            <select name="cmbTechnician" id="cmbTechnician" class="form-select mb-3" required>
                                                <option value="" disabled selected>--Select a Technician--</option>
                                                <?php foreach($technicians as $technician): ?>
                                                    <option value="<?php echo trim($technician['username'])?>" <?php if(!empty($_POST['cmbTechnician'])) {echo ($_POST['cmbTechnician'] === trim($technician['username'])) ? "selected" : "";}elseif($ticket['assigned_to'] == trim($technician['username'])){echo 'selected';} ?>><?php echo trim($technician['username']) ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </div>
                                    </div>
        
                                    <div class="text-end mt-3">
                                        <button type="submit" id="btnAssign" name="btnAssign" class="btn btn-success fw-bold border-dark my-auto">Assign</button>
                                        <a href="tickets-management.php" class="btn btn-secondary my-auto">Cancel</a>
                                    </div>
                                </form>
                            </div>
                        </article>
                    </div>
                </div>
            </main>
            <?php include('footer.php'); ?>
        </div>
    </div>

    <!-- JavaScript dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twitter-bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
    <script src="//cdn.datatables.net/2.2.2/js/dataTables.min.js"></script>
    <script src="main.js"></script>

    <script>
        $(document).ready(function() {
            $('#cmbTechnician').select2({
                width: '100%', 
                dropdownAutoWidth: true,
                dropdownCssClass: "custom-select-dropdown"
            });
        });
    </script>
</body>
</html>