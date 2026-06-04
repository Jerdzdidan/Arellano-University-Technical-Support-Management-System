<?php 
include ('session-checker.php');
require_once 'config.php';

$messages = [];

if(isset($_SESSION['messages'])) {
    $messages = $_SESSION['messages'];
    unset($_SESSION['messages']);
}

if(isset($_POST['btnSearch'])){
   
    if($text_usertype == "ADMINISTRATOR"){
        $sql = "SELECT * FROM tbltickets WHERE ticket_number LIKE ? OR problem LIKE ? OR status LIKE ? ORDER BY ticket_number DESC";
    }
    else if($text_usertype == "TECHNICAL"){
        $sql = "SELECT * FROM tbltickets WHERE (ticket_number LIKE ? OR problem LIKE ? OR status LIKE ?) AND assigned_to = ? ORDER BY ticket_number DESC";
    }
    else{
        $sql = "SELECT * FROM tbltickets WHERE (ticket_number LIKE ? OR problem LIKE ? OR status LIKE ?) AND created_by = ? ORDER BY ticket_number DESC";
    }

    
    if($stmt = mysqli_prepare($link, $sql)){
        $search = "%" . $_POST['txtSearch'] . "%";
        if($text_usertype != "ADMINISTRATOR"){
            mysqli_stmt_bind_param($stmt, "ssss", $search, $search, $search, $text_username);
        }
        else{
            mysqli_stmt_bind_param($stmt, "sss", $search, $search, $search);
        }

        if(mysqli_stmt_execute($stmt)){
            $result = mysqli_stmt_get_result($stmt);
            $rows = buildTable($result);
        } 
        else {
            $rows = [];
        }
    }
    else {
        $rows = [];
        $messages[] = [
            'tags' => 'danger',
            'text' => 'Error on Tickets Search!'
        ];
    }
}
else if (isset($_POST['btnFilter'])) {
    if($text_usertype == "ADMINISTRATOR"){
        $sql = "SELECT * FROM tbltickets WHERE (problem LIKE ? AND status LIKE ?) ORDER BY ticket_number DESC";
    }
    else if($text_usertype == "TECHNICAL"){
        $sql = "SELECT * FROM tbltickets WHERE (problem LIKE ? AND status LIKE ?) AND assigned_to = ? ORDER BY ticket_number DESC";
    }
    else{
        $sql = "SELECT * FROM tbltickets WHERE (problem LIKE ? AND status LIKE ?) AND created_by = ? ORDER BY ticket_number DESC";
    }

    if($stmt = mysqli_prepare($link, $sql)){
        $problem = "%" . $_POST['cmbProblem'] . "%";
        $status = "%" . $_POST['cmbStatus'] . "%";
        if($text_usertype != "ADMINISTRATOR"){
            mysqli_stmt_bind_param($stmt, "sss", $problem, $status, $text_username);
        }
        else{
            mysqli_stmt_bind_param($stmt, "ss", $problem, $status);
        }

        if(mysqli_stmt_execute($stmt)){
            $result = mysqli_stmt_get_result($stmt);
            $rows = buildTable($result);
        } 
        else {
            $rows = [];
        }
    } 
    else{
        $rows = [];
        $messages[] = [
            'tags' => 'danger',
            'text' => 'Error on Tickets Filter!'
        ];
    }
}
else {

    if($text_usertype == "ADMINISTRATOR"){
        $sql = "SELECT * FROM tbltickets ORDER BY ticket_number DESC";
    }
    else if($text_usertype == "TECHNICAL"){
        $sql = "SELECT * FROM tbltickets WHERE assigned_to = ? ORDER BY ticket_number DESC";
    }
    else{
        $sql = "SELECT * FROM tbltickets WHERE created_by = ? ORDER BY ticket_number DESC";
    }


    if($stmt = mysqli_prepare($link, $sql)){
        if($text_usertype != "ADMINISTRATOR"){
            mysqli_stmt_bind_param($stmt, "s", $text_username);
        }

        if(mysqli_stmt_execute($stmt)){
            $result = mysqli_stmt_get_result($stmt);
            $rows = buildTable($result);
        }
        else {
            $rows = [];
        }
    } 
    else{
        $rows = [];
        $messages[] = [
            'tags' => 'danger',
            'text' => 'Error on Tickets Load!'
        ];
    }
}

if (isset($_POST['btnAssign'])){
    $messages[] = [
        'tags' => 'warning',
        'text' => 'You can only assign tickets with the status: PENDING or ON-GOING.'
    ];
}

if (isset($_POST['btnApprove'])){
    $messages[] = [
        'tags' => 'warning',
        'text' => 'You can only approve a ticket with the status: WAITING-FOR-APPROVAL.'
    ];
}


if (isset($_POST['btnComplete'])){
    $messages[] = [
        'tags' => 'warning',
        'text' => 'You can only complete an ON-GOING ticket.'
    ];
}

if (isset($_POST['btnDelete'])){
    if ($text_usertype == "ADMINISTRATOR"){
        $messages[] = [
            'tags' => 'warning',
            'text' => 'You can only delete tickets with the status: CLOSED'
        ];
    }
    else{
        $messages[] = [
            'tags' => 'warning',
            'text' => 'You can only delete tickets with the status: CLOSED or PENDING.'
        ];
    }
}

function buildTable($result){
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
    <link rel="stylesheet" href="https://fonts.googleapis.com/icon?family=Material+Icons">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto|Varela+Round">


</head>
<body>

    <!-- DELETE Modal -->
    <div id="myModal" class="modal fade" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog modal-confirm modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header mb-0">
                    <div class="icon-box">
                        <i class="ri-alert-line my-auto"></i>
                    </div>
                    <button type="button" class="btn-close close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="row mt-0">
                    <h4 class="w-100 modal-title" id="modalLabel">Delete Confirmation</h4>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete the ticket with the ticket number: <span id="deleteTicket" class="text-danger"></span>? This process cannot be undone.</p>
                </div>
                <div class="modal-footer mx-auto">
                    <button type="button" class="btn btn-secondary text-dark" data-bs-dismiss="modal">Cancel</button>
                    <a class="btn btn-danger d-inline-flex align-items-center text-dark justify-content-center text-white" id="deleteBtn" href="">
                        <span>Confirm</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- COMPLETE MODAL -->
    <div id="myCompleteModal" class="modal fade" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog modal-confirm modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-success mb-0">
                    <div class="icon-box border-success d-flex justify-content-center align-items-center">
                        <i class="ri-check-fill text-success"></i>
                    </div>
                    <button type="button" class="btn-close close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="row mt-0">
                    <h4 class="w-100 modal-title" id="modalLabel">Complete Ticket Confirmation</h4>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to mark the ticket with the ticket number: <span id="completeTicket" class="text-success"></span> as complete? This action is final and cannot be undone.</p>
                </div>
                <div class="modal-footer mx-auto">
                    <button type="button" class="btn btn-secondary text-dark" data-bs-dismiss="modal">Cancel</button>
                    <a class="btn btn-success d-inline-flex align-items-center justify-content-center text-dark" id="completeBtn" href="">
                        <span>Confirm</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- APPROVE MODAL -->
    <div id="myApproveModal" class="modal fade" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog modal-confirm modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header border-success mb-0">
                    <div class="icon-box border-success d-flex justify-content-center align-items-center">
                        <i class="ri-check-double-fill text-success"></i>
                    </div>
                    <button type="button" class="btn-close close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="row mt-0">
                    <h4 class="w-100 modal-title" id="modalLabel">Approve Ticket Confirmation</h4>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to mark the ticket with the ticket number: <span id="approveTicket" class="text-success"></span> as Approve? This action is final and cannot be undone.</p>
                </div>
                <div class="modal-footer mx-auto">
                    <button type="button" class="btn btn-secondary text-dark" data-bs-dismiss="modal">Cancel</button>
                    <a class="btn btn-success d-inline-flex align-items-center justify-content-center text-dark" id="approveBtn" href="">
                        <span>Confirm</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- DISPLAY Modal -->
    <div id="myDisplayModal" class="modal fade" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog modal-confirm modal-dialog-centered" style="max-width: 600px;">
            <div class="modal-content">
                <div class="modal-header mb-0">
                    <div class="icon-box border-primary d-flex justify-content-center align-items-center">
                        <i class="ri-ticket-2-line text-primary"></i>
                    </div>
                    <button type="button" class="btn-close close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="row mt-0">
                    <h3 class="w-100 modal-title text-dark fw-bold mb-0">Ticket Number:</h3>
                    <h5 id="ticketNum" class="d-flex align-items-center justify-content-center text-dark fw-bold border border-secondary rounded bg-secondary-subtle mx-auto w-auto py-1"></h5>
                </div>
                <div class="modal-body text-start">
                    <div class="d-flex justify-content-center">
                        <div class="text-center">
                            <h6 class="text-dark fw-bold mb-0 text-center">Status:</h6>
                            <p id="ticketStatus" class="d-flex align-items-center justify-content-center text-muted fw-bold border border-secondary rounded bg-secondary-subtle mx-auto w-auto px-2"></p>
                        </div>
                    </div>
                    <div class="row">
                        
                        <div class="col-12 <?php echo ($text_usertype == "USER" || $text_usertype == "STAFF") ? "col-sm-4" : "col-sm-6"; ?>">
                            <h6 class="text-dark fw-bold mb-0 text-center">Problem:</h6>
                            <p id="ticketProblem" class="d-flex align-items-center justify-content-center text-muted fw-bold border border-secondary rounded bg-secondary-subtle mx-auto w-auto"></p>
                        </div>
                        <div class="col-12 <?php echo ($text_usertype == "USER" || $text_usertype == "STAFF") ? "col-sm-4" : "col-sm-6"; ?>">
                            <h6 class="text-dark fw-bold mb-0 text-center">Created By:</h6>
                            <p id="ticketCreatedBy" class="d-flex align-items-center justify-content-center text-muted fw-bold border border-secondary rounded bg-secondary-subtle mx-auto w-auto"></p>
                        </div>
                        <div class="col-12 <?php echo ($text_usertype == "USER" || $text_usertype == "STAFF") ? "col-sm-4" : "col-sm-6"; ?>">
                            <h6 class="text-dark fw-bold mb-0 text-center">Date Created:</h6>
                            <p id="ticketDateCreated" class="d-flex align-items-center justify-content-center text-muted fw-bold border border-secondary rounded bg-secondary-subtle mx-auto w-auto"></p>
                        </div>
                        <?php if($text_usertype == "ADMINISTRATOR" || $text_usertype == "TECHNICAL"): ?>
                        <div class="col-12 col-sm-6">
                            <h6 class="text-dark fw-bold mb-0 text-center">Time Created:</h6>
                            <p id="ticketTimeCreated" class="d-flex align-items-center justify-content-center text-muted fw-bold border border-secondary rounded bg-secondary-subtle mx-auto w-auto"></p>
                        </div>
                        <?php endif; ?>


                        <div class="col-12">
                            <h6 class="text-dark fw-bold mb-0">Details:</h6>
                            <p id="ticketDetails" class="justify-content-center text-muted fw-bold border border-secondary rounded bg-secondary-subtle px-2 py-1" style="min-height: 100px;"></p>
                        </div>

                        <div class="col-12 col-sm-4">
                            <h6 class="text-dark fw-bold mb-0">Assigned To:</h6>
                            <p id="ticketAssignedTo" class="d-flex align-items-center justify-content-center text-muted fw-bold border border-secondary rounded bg-secondary-subtle mx-auto w-auto"></p>
                        </div>
                        <div class="col-12 col-sm-4">
                            <h6 class="text-dark fw-bold mb-0">Date Assigned:</h6>
                            <p id="ticketDateAssigned" class="d-flex align-items-center justify-content-center text-muted fw-bold border border-secondary rounded bg-secondary-subtle mx-auto w-auto"></p>
                        </div>
                        <div class="col-12 col-sm-4">
                            <h6 class="text-dark fw-bold mb-0">Date Completed:</h6>
                            <p id="ticketDateCompleted" class="d-flex align-items-center justify-content-center text-muted fw-bold border border-secondary rounded bg-secondary-subtle mx-auto w-auto"></p>
                        </div>
                        <div class="col-12 col-sm-6">
                            <h6 class="text-dark fw-bold text-center mb-0">Approved By:</h6>
                            <p id="ticketApprovedBy" class="d-flex align-items-center justify-content-center text-muted fw-bold border border-secondary rounded bg-secondary-subtle mx-auto w-auto"></p>
                        </div>
                        <div class="col-12 col-sm-6">
                            <h6 class="text-dark fw-bold text-center mb-0">Date Approved:</h6>
                            <p id="ticketDateApproved" class="d-flex align-items-center justify-content-center text-muted fw-bold border border-secondary rounded bg-secondary-subtle mx-auto w-auto"></p>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>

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


                        <h3 class="mb-3">Tickets Management - <span class="text-primary">List</span></h3>

                        <article class="content-section border rounded p-0 shadow-lg border-dark-subtle">
                            <div class="container">
                                <div class="row mt-2">
                                    <div class="col-auto">
                                        <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                                            <div class="input-group">
                                                <select name="cmbProblem" class="form-select border-secondary" style="cursor: pointer; vertical-align: middle; font-size: calc(0.7rem + 0.2vw);">
                                                    <option value="" <?php echo (isset($_POST['cmbProblem']) && $_POST['cmbProblem'] === "") ? "selected" : ""; ?>>All Problem (Default)</option>
                                                    <option value="HARDWARE" <?php echo (isset($_POST['cmbProblem']) && $_POST['cmbProblem'] === "HARDWARE") ? "selected" : ""; ?>>HARDWARE</option>
                                                    <option value="CONNECTION" <?php echo (isset($_POST['cmbProblem']) && $_POST['cmbProblem'] === "CONNECTION") ? "selected" : ""; ?>>CONNECTION</option>
                                                    <option value="SOFTWARE" <?php echo (isset($_POST['cmbProblem']) && $_POST['cmbProblem'] === "SOFTWARE") ? "selected" : ""; ?>>SOFTWARE</option>
                                                </select>
                                                <select name="cmbStatus" class="form-select border-secondary" style="cursor: pointer; vertical-align: middle; font-size: calc(0.7rem + 0.2vw);">
                                                    <option value="" <?php echo (isset($_POST['cmbStatus']) && $_POST['cmbStatus'] === "") ? "selected" : ""; ?>>All Status (Default)</option>
                                                    <option value="PENDING" <?php echo (isset($_POST['cmbStatus']) && $_POST['cmbStatus'] === "PENDING") ? "selected" : ""; ?>>PENDING</option>
                                                    <option value="ON-GOING" <?php echo (isset($_POST['cmbStatus']) && $_POST['cmbStatus'] === "ON-GOING") ? "selected" : ""; ?>>ON-GOING</option>
                                                    <option value="WAITING-FOR-APPROVAL" <?php echo (isset($_POST['cmbStatus']) && $_POST['cmbStatus'] === "WAITING-FOR-APPROVAL") ? "selected" : ""; ?>>WAITING-FOR-APPROVAL</option>
                                                    <option value="CLOSED" <?php echo (isset($_POST['cmbStatus']) && $_POST['cmbStatus'] === "CLOSED") ? "selected" : ""; ?>>CLOSED</option>
                                                </select>
                                                <button type="submit" name="btnFilter" id="btnFilter" class="btn btn-outline-secondary fw-bold" style="font-size: calc(0.8rem + 0.2vw);">Filter</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-auto ms-auto">
                                        <?php if($text_usertype == "USER" or $text_usertype == "STAFF"): ?>
                                        <a href="create-ticket.php" class="btn btn-primary text-white info border-dark fw-bold" style="font-size: calc(0.8rem + 0.2vw);">
                                            <i class="ri-add-fill my-auto" style="font-size: calc(0.6rem + 0.4vw);"></i>
                                            <span class="ms-1">Add Ticket</span>
                                        </a>
                                        <?php endif ?>
                                    </div>
                                </div>
                                <div class="row mt-2">
                                    <div class="col-auto">
                                        <select id="customEntries" class="form-select d-inline w-auto border-secondary fw-bold" style="font-size: calc(0.8rem + 0.2vw); cursor: pointer; vertical-align: middle;">
                                            <option value="10">10</option>
                                            <option value="25">25</option>
                                            <option value="50">50</option>
                                            <option value="100">100</option>
                                        </select>
                                        <span class="d-inline ms-2" style="font-size: calc(0.8rem + 0.2vw); vertical-align: middle;">Entries per page</span>
                                    </div>
                                    <div class="col-auto ms-auto">
                                        <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                                            <div class="input-group">
                                                <input type="text" class="form-control d-inline w-auto border-secondary" id="txtSearch" name="txtSearch" placeholder="Search..." style="font-size: calc(0.8rem + 0.2vw); vertical-align: middle;">
                                                <button type="submit" class="btn btn-outline-secondary fw-bold" id="btnSearch" name="btnSearch" style="font-size: calc(0.8rem + 0.2vw);">Search</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            <div class="table-responsive">
                                <table id="dataTable" class="table table-light table-hover table-striped table-sm projectTables">
                                    <thead>
                                        <tr>
                                            <th class="text-start myPrimary text-white">Ticket Number</th>
                                            <th class="text-start myPrimary text-white">Problem</th>
                                            <th class="text-start myPrimary text-white">Date Created</th>
                                            <?php if ($text_usertype == "ADMINISTRATOR" || $text_usertype == "TECHNICAL"):?>
                                            <th class="text-start myPrimary text-white">Time Created</th>
                                            <?php endif; ?>
                                            <th class="text-start myPrimary text-white">Status</th>
                                            <th class="text-start myPrimary text-white text-center">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody class="table-group-divider">
                                        <?php foreach($rows as $row): ?>
                                            <tr>
                                                <td class="text-start align-middle"><?php echo htmlspecialchars($row['ticket_number']); ?></td>
                                                <td class="text-start align-middle"><?php echo htmlspecialchars($row['problem']); ?></td>
                                                <td class="text-start align-middle"><?php echo htmlspecialchars($row['date_created']); ?></td>
                                                <?php if ($text_usertype == "ADMINISTRATOR" || $text_usertype == "TECHNICAL"):?>
                                                    <td class="text-start align-middle"><?php echo htmlspecialchars($row['time_created']); ?></td>
                                                <?php endif; ?>
                                                <td class="text-start align-middle">
                                                    <span class="badge p-2 fw-bold <?php if($row['status'] == 'PENDING') {echo 'bg-warning';}else if($row['status'] == 'ON-GOING') {echo 'bg-info';}else if($row['status'] == 'WAITING-FOR-APPROVAL') {echo 'bg-success text-white';}else{echo 'bg-danger text-white';} ?> border border-dark text-dark"><?php echo htmlspecialchars($row['status']); ?>
                                                    </span>
                                                </td>
                                                <td class="text-center">
                                                    <button type="button" data-bs-toggle="modal" data-bs-target="#myDisplayModal" 
                                                            data-ticketNum="<?php echo htmlspecialchars($row['ticket_number']); ?>" 
                                                            data-ticketProblem="<?php echo htmlspecialchars($row['problem']); ?>" 
                                                            data-ticketDateCreated="<?php echo htmlspecialchars($row['date_created']); ?>" 
                                                            data-ticketStatus="<?php echo htmlspecialchars($row['status']); ?>" 
                                                            data-ticketCreatedBy="<?php echo htmlspecialchars($row['created_by']); ?>"
                                                            data-ticketDetails="<?php echo htmlspecialchars($row['details']); ?>"
                                                            data-ticketDateCreated="<?php echo htmlspecialchars($row['date_created']); ?>"
                                                            <?php if ($text_usertype == "ADMINISTRATOR" || $text_usertype == "TECHNICAL"): ?>
                                                                data-ticketTimeCreated="<?php echo htmlspecialchars($row['time_created']); ?>"
                                                            <?php endif; ?>
                                                            data-ticketAssignedTo="<?php echo htmlspecialchars($row['assigned_to']); ?>"
                                                            data-ticketDateAssigned="<?php echo htmlspecialchars($row['date_assigned']); ?>"
                                                            data-ticketDateCompleted="<?php echo htmlspecialchars($row['date_completed']); ?>"
                                                            data-ticketApprovedBy="<?php echo htmlspecialchars($row['approved_by']); ?>"
                                                            data-ticketDateApproved="<?php echo htmlspecialchars($row['date_approved']); ?>"
                                                        class="btn btn-sm btn-outline-primary" title="View Ticket Details">
                                                        <i class="ri-ticket-fill"></i>
                                                    </button>
                                                    <?php if ($text_usertype == "ADMINISTRATOR"): ?>
                                                        <a href="assign-ticket.php?ticket_number=<?php echo htmlspecialchars($row['ticket_number']); ?>" class="btn btn-sm btn-outline-secondary fw-bold" title="Assign"><i class="ri-add-fill"></i></a>
                                                        
                                                        <?php if ($row['status'] == "WAITING-FOR-APPROVAL"):?>
                                                            <button type="button" data-bs-toggle="modal" data-bs-target="#myApproveModal" data-ticketNum="<?php echo htmlspecialchars($row['ticket_number']); ?>" class="btn btn-sm btn-outline-success" title="Approve">
                                                            <i class="ri-check-double-fill"></i>
                                                        </button>
                                                        <?php else: ?>
                                                            <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" class="d-inline">
                                                                <button type="submit" name="btnApprove" class="btn btn-sm btn-outline-success" title="Approve">
                                                                    <i class="ri-check-double-fill"></i>
                                                                </button>
                                                            </form>
                                                        <?php endif; ?>
                                                    <?php elseif ($text_usertype == "TECHNICAL"): ?>

                                                        <?php if ($row['status'] == "ON-GOING"):?>
                                                            <button type="button" data-bs-toggle="modal" data-bs-target="#myCompleteModal" data-ticketNum="<?php echo htmlspecialchars($row['ticket_number']); ?>" class="btn btn-sm btn-outline-success" title="Complete">
                                                                <i class="ri-check-fill"></i>
                                                            </button>
                                                        <?php else: ?>
                                                            <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" class="d-inline">
                                                                <button type="submit" name="btnComplete" class="btn btn-sm btn-outline-success" title="Complete">
                                                                    <i class="ri-check-fill"></i>
                                                                </button>
                                                            </form>
                                                        <?php endif; ?>

                                                    <?php else: ?>
                                                        <a href="update-ticket.php?ticket_number=<?php echo htmlspecialchars($row['ticket_number']); ?>" class="btn btn-sm btn-outline-success" title="Edit"><i class="ri-edit-2-fill"></i></a>
                                                    <?php endif; ?>
                                                    
                                                    <?php if ($text_usertype != "TECHNICAL"): ?>
                                                        <?php if($text_usertype == "ADMINISTRATOR"): ?>
                                                            <?php if ($row['status'] == "CLOSED"):?>
                                                                <button type="button" data-bs-toggle="modal" data-bs-target="#myModal" data-ticketNum="<?php echo htmlspecialchars($row['ticket_number']); ?>" class="btn btn-sm btn-outline-danger" title="Delete">
                                                                <i class="ri-delete-bin-5-fill"></i>
                                                            </button>
                                                            <?php else: ?>
                                                                <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" class="d-inline">
                                                                    <button type="submit" name="btnDelete" class="btn btn-sm btn-outline-danger" title="Delete">
                                                                        <i class="ri-delete-bin-5-fill"></i>
                                                                    </button>
                                                                </form>
                                                            <?php endif; ?>
                                                        <?php else: ?>
                                                            <?php if ($row['status'] == "CLOSED" || $row['status'] == "PENDING"):?>
                                                                <button type="button" data-bs-toggle="modal" data-bs-target="#myModal" data-ticketNum="<?php echo htmlspecialchars($row['ticket_number']); ?>" class="btn btn-sm btn-outline-danger" title="Delete">
                                                                    <i class="ri-delete-bin-5-fill"></i>
                                                                </button>
                                                            <?php else: ?>
                                                                <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post" class="d-inline">
                                                                    <button type="submit" name="btnDelete" class="btn btn-sm btn-outline-danger" title="Delete">
                                                                        <i class="ri-delete-bin-5-fill"></i>
                                                                    </button>
                                                                </form>
                                                            <?php endif; ?>
                                                        <?php endif; ?>
                                                        
                                                    <?php endif; ?>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                                <div id="customPagination"></div>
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
    <script src="//cdn.datatables.net/2.2.2/js/dataTables.min.js"></script>
    <script src="main.js"></script>
    
    <script>
        $('#myModal').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget);
            var ticket_number = button.attr('data-ticketNum');
            $(this).find('#deleteTicket').text(ticket_number);
            $(this).find('#inputDeleteTicket').val(ticket_number);
            $(this).find("#deleteBtn").attr('href', 'delete-ticket.php?ticket_number=0'.replace('0', ticket_number));
        });

        $('#myDisplayModal').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget);
            var ticket_number    = button.attr('data-ticketNum');
            var ticket_problem   = button.attr('data-ticketProblem');
            var ticket_date      = button.attr('data-ticketDateCreated');
            <?php if ($text_usertype == "ADMINISTRATOR" || $text_usertype == "TECHNICAL"): ?>
                var ticket_time      = button.attr('data-ticketTimeCreated');
            <?php endif; ?>
            var ticket_status    = button.attr('data-ticketStatus');
            var ticket_createdBy = button.attr('data-ticketCreatedBy');
            var ticket_details   = button.attr('data-ticketDetails');
            var ticket_assignedTo = button.attr('data-ticketAssignedTo') || "--";
            var ticket_dateAssigned = button.attr('data-ticketDateAssigned') || "--";
            var ticket_dateCompleted = button.attr('data-ticketDateCompleted') || "--";
            var ticket_approvedBy = button.attr('data-ticketApprovedBy') || "--";
            var ticket_dateApproved = button.attr('data-ticketDateApproved') || "--";


            // Update modal content with the provided data values
            $(this).find('#ticketNum').text(ticket_number);
            $(this).find('#ticketProblem').text(ticket_problem);
            $(this).find('#ticketDateCreated').text(ticket_date);
            <?php if ($text_usertype == "ADMINISTRATOR" || $text_usertype == "TECHNICAL"): ?>
                $(this).find('#ticketTimeCreated').text(ticket_time);
            <?php endif; ?>
            $(this).find('#ticketStatus').text(ticket_status);
            $(this).find('#ticketCreatedBy').text(ticket_createdBy);
            $(this).find('#ticketDetails').text(ticket_details);
            $(this).find('#ticketAssignedTo').text(ticket_assignedTo);
            $(this).find('#ticketDateAssigned').text(ticket_dateAssigned);
            $(this).find('#ticketDateCompleted').text(ticket_dateCompleted);
            $(this).find('#ticketApprovedBy').text(ticket_approvedBy);
            $(this).find('#ticketDateApproved').text(ticket_dateApproved);
        });

        $('#myCompleteModal').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget);
            var ticket_number = button.attr('data-ticketNum');

            $(this).find('#completeTicket').text(ticket_number);
            $(this).find("#completeBtn").attr('href', 'complete-ticket.php?ticket_number=0'.replace('0', ticket_number));
        });

        $('#myApproveModal').on('show.bs.modal', function(event) {
            var button = $(event.relatedTarget);
            var ticket_number = button.attr('data-ticketNum');

            $(this).find('#approveTicket').text(ticket_number);
            $(this).find("#approveBtn").attr('href', 'approve-ticket.php?ticket_number=0'.replace('0', ticket_number));
        });
    </script>
    
</body>
</html>