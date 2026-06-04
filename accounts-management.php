<?php 
include ('session-checker.php');
require_once 'config.php';

if ($text_usertype != 'ADMINISTRATOR') {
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

if(isset($_POST['btnSearch'])){
    $sql = "SELECT * FROM tblaccounts WHERE username LIKE ? OR usertype LIKE ? ORDER BY username";
    if($stmt = mysqli_prepare($link, $sql)){
        $search = "%" . $_POST['txtSearch'] . "%";
        mysqli_stmt_bind_param($stmt, "ss", $search, $search);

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
            'text' => 'Error on Accounts Search!'
        ];
    }
}
else if(isset($_POST['btnFilter'])){
    $filterUserType = $_POST['cmbUserType'];
    $filterStatus = $_POST['cmbStatus'];

    $sql = "SELECT * FROM tblaccounts";

    if($filterUserType !== "" && $filterStatus !== ""){
        $sql .= " WHERE USERTYPE = ? AND status = ?";
    } elseif($filterUserType !== ""){
        $sql .= " WHERE USERTYPE = ?";
    } elseif($filterStatus !== ""){
        $sql .= " WHERE status = ?";
    }

    $sql .= " ORDER BY username";

    if($stmt = mysqli_prepare($link, $sql)){
        if($filterUserType !== "" && $filterStatus !== ""){
            mysqli_stmt_bind_param($stmt, "ss", $filterUserType, $filterStatus);
        } elseif($filterUserType !== ""){
            mysqli_stmt_bind_param($stmt, "s", $filterUserType);
        } elseif($filterStatus !== ""){
            mysqli_stmt_bind_param($stmt, "s", $filterStatus);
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
            'text' => 'Error on Accounts Filter!'
        ];
    }
    
}
else {
    $sql = "SELECT * FROM tblaccounts ORDER BY username";

    if($stmt = mysqli_prepare($link, $sql)){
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
            'text' => 'Error on Accounts Load!'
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
    <!-- Modal -->
    <div id="myModal" class="modal fade" tabindex="-1" aria-labelledby="modalLabel" aria-hidden="true">
        <div class="modal-dialog modal-confirm modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header mb-0">
                    <div class="icon-box">
                        <i class="ri-alert-line my-auto"></i>
                    </div>
                    <!-- Close button with FontAwesome icon -->
                    <button type="button" class="btn-close close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="row mt-0">
                    <h4 class="w-100 modal-title" id="modalLabel">Delete Confirmation</h4>
                </div>
                <div class="modal-body">
                    <p>Are you sure you want to delete the user: <span id="deleteUsername" class="text-danger"></span>? This process cannot be undone.</p>
                </div>
                <div class="modal-footer mx-auto">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <a class="btn btn-danger d-inline-flex align-items-center justify-content-center text-white" id="deleteBtn" href="">
                        <span>Confirm</span>
                    </a>
                </div>
            </div>
        </div>
    </div>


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
                                    <?php echo htmlspecialchars($message['text']); ?>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>


                        <h3 class="mb-3">Accounts Management - <span class="text-primary">List</span></h3>
                        <article class="content-section border rounded p-0 shadow-lg border-dark-subtle">
                            <div class="container">
                                <div class="row mt-2">
                                    <div class="col-auto">
                                        <form method="POST" action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>">
                                            <div class="input-group">
                                                <select name="cmbUserType" class="form-select border-secondary" style="cursor: pointer; vertical-align: middle; font-size: calc(0.7rem + 0.2vw);">
                                                    <option value="" <?php echo (isset($_POST['cmbUserType']) && $_POST['cmbUserType'] === "") ? "selected" : ""; ?>>All Usertype (Default)</option>
                                                    <option value="ADMINISTRATOR" <?php echo (isset($_POST['cmbUserType']) && $_POST['cmbUserType'] === "ADMINISTRATOR") ? "selected" : ""; ?>>ADMINISTRATOR</option>
                                                    <option value="TECHNICAL" <?php echo (isset($_POST['cmbUserType']) && $_POST['cmbUserType'] === "TECHNICAL") ? "selected" : ""; ?>>TECHNICAL</option>
                                                    <option value="STAFF" <?php echo (isset($_POST['cmbUserType']) && $_POST['cmbUserType'] === "STAFF") ? "selected" : ""; ?>>STAFF</option>
                                                    <option value="USER" <?php echo (isset($_POST['cmbUserType']) && $_POST['cmbUserType'] === "USER") ? "selected" : ""; ?>>USER</option>
                                                </select>
                                                <select name="cmbStatus" class="form-select border-secondary" style="cursor: pointer; vertical-align: middle; font-size: calc(0.7rem + 0.2vw);">
                                                    <option value="" <?php echo (isset($_POST['cmbStatus']) && $_POST['cmbStatus'] === "") ? "selected" : ""; ?>>All Status (Default)</option>
                                                    <option value="ACTIVE" <?php echo (isset($_POST['cmbStatus']) && $_POST['cmbStatus'] === "ACTIVE") ? "selected" : ""; ?>>ACTIVE</option>
                                                    <option value="INACTIVE" <?php echo (isset($_POST['cmbStatus']) && $_POST['cmbStatus'] === "INACTIVE") ? "selected" : ""; ?>>INACTIVE</option>
                                                </select>
                                                <button type="submit" name="btnFilter" id="btnFilter" class="btn btn-outline-secondary fw-bold" style="font-size: calc(0.8rem + 0.2vw);">Filter</button>
                                            </div>
                                        </form>
                                    </div>
                                    <div class="col-auto ms-auto">
                                        <a href="create-account.php" class="btn btn-primary text-white info border-dark fw-bold" style="font-size: calc(0.8rem + 0.2vw);">
                                            <i class="ri-add-fill my-auto" style="font-size: calc(0.6rem + 0.4vw);"></i>
                                            <span class="ms-1">Add User</span>
                                        </a>
                                    </div>
                                </div>
                                <div class="row">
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
                                            <th class="myPrimary text-white">Username</th>
                                            <th class="myPrimary text-white">Usertype</th>
                                            <th class="myPrimary text-white">Status</th>
                                            <th class="myPrimary text-white">Created By</th>
                                            <th class="myPrimary text-white">Date Created</th>
                                            <th class="myPrimary text-white text-center">Options</th>
                                        </tr>
                                    </thead>
                                    <tbody class="table-group-divider">
                                        <?php foreach($rows as $row): ?>
                                            <tr>
                                                <td class="text-start align-middle"><?php echo htmlspecialchars($row['username']); ?></td>
                                                <td class="text-start align-middle"><?php echo htmlspecialchars($row['usertype']); ?></td>
                                                <td class="text-start align-middle"><span class="badge border border-dark p-2 <?php echo ($row['status'] === "ACTIVE") ? "bg-success text-white" : "bg-danger text-white"; ?> text-dark"><?php echo htmlspecialchars($row['status']); ?></span></td>
                                                <td class="text-start align-middle"><?php echo htmlspecialchars($row['createdby']); ?></td>
                                                <td class="text-start align-middle"><?php echo htmlspecialchars($row['datecreated']); ?></td>
                                                <td class="text-center">
                                                    <a href="update-account.php?username=<?php echo htmlspecialchars($row['username']); ?>" class="btn btn-sm btn-outline-success"><i class="ri-edit-2-fill"></i></a>
                                                    <!-- <a href="delete-account.php?username=<//?php echo htmlspecialchars($row['username']); ?>" class="btn btn-sm btn-outline-danger"><i class="ri-delete-bin-5-fill"></i></a> -->
                                                    <!-- <a href="#myModal" class="trigger-btn" data-toggle="modal" class="btn btn-sm btn-outline-danger"><i class="ri-delete-bin-5-fill"></i></a> -->
                                                    <button type="button" data-bs-toggle="modal" data-bs-target="#myModal" data-username="<?php echo htmlspecialchars($row['username']); ?>" class="btn btn-sm btn-outline-danger">
                                                        <i class="ri-delete-bin-5-fill"></i>
                                                    </button>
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
            var username = button.attr('data-username');
            $(this).find('#deleteUsername').text(username);
            $(this).find('#inputDeleteUsername').val(username);
            $(this).find("#deleteBtn").attr('href', 'delete-account.php?username=0'.replace('0', username))
        });
    </script>
    
</body>
</html>