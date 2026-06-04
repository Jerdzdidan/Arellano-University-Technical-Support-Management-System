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

    if(isset($_POST['btnUpdate'])){
        if(empty(trim($_POST['txtPassword']))){
            $messages[] = [
                'tags' => 'danger',
                'text' => 'Password cannot be empty.'
            ];
            if(isset($_GET['username']) && !empty(trim($_GET['username']))){
                $sql = "SELECT * FROM tblaccounts WHERE username = ?";
                if($stmt = mysqli_prepare($link, $sql)){
                    mysqli_stmt_bind_param($stmt, "s", $_GET['username']);
                    if(mysqli_stmt_execute($stmt)){
                        $result = mysqli_stmt_get_result($stmt);
                        if(mysqli_num_rows($result) == 0){
                            $_SESSION['messages'][] = [
                                'tags' => 'danger',
                                'text' => 'No account specified.'
                            ];
                            header('location: accounts-management.php');
                            exit();
                        }
                        else{
                            $account = mysqli_fetch_array($result, MYSQLI_ASSOC);
                        }
                    }
                }
                else{
                    $messages[] = [
                        'tags' => 'danger',
                        'text' => 'No user specified.'
                    ];
                }
            }
        }
        else {
            $sql = "UPDATE tblaccounts SET password = ?, usertype = ?, status = ? WHERE username = ?";
            if($stmt = mysqli_prepare($link, $sql)){
                mysqli_stmt_bind_param($stmt, "ssss", trim($_POST['txtPassword']), $_POST['cmbType'], $_POST['rbStatus'], $_GET['username']);
                if(mysqli_stmt_execute($stmt)){
                    $sql = "INSERT INTO tbl_logs (datelog, timelog, action, module, performed_to, performed_by) VALUES (?, ?, ?, ?, ?, ?)";
                    if($stmt = mysqli_prepare($link, $sql)){
                        $date = date('m/d/Y');
                        $time = date('h:i:sa');
                        $action = "Update";
                        $module = "Accounts Management";
                        mysqli_stmt_bind_param($stmt, "ssssss", $date, $time, $action, $module, $_GET['username'], $_SESSION['username']);
                        if(mysqli_stmt_execute($stmt)){
                            if($_GET['username'] == $_SESSION['username']){
                                $_SESSION['status'] = $_POST['rbStatus'];
                            }
                            $_SESSION['messages'][] = [
                                'tags' => 'success',
                                'text' => 'Account updated successfully!'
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
       
    }
    else{
        if(isset($_GET['username']) && !empty(trim($_GET['username']))){
            $sql = "SELECT * FROM tblaccounts WHERE username = ?";
            if($stmt = mysqli_prepare($link, $sql)){
                mysqli_stmt_bind_param($stmt, "s", $_GET['username']);
                if(mysqli_stmt_execute($stmt)){
                    $result = mysqli_stmt_get_result($stmt);
                    if(mysqli_num_rows($result) == 0){
                        $_SESSION['messages'][] = [
                            'tags' => 'danger',
                            'text' => 'No account specified.'
                        ];
                        header('location: accounts-management.php');
                        exit();
                    }
                    else{
                        $account = mysqli_fetch_array($result, MYSQLI_ASSOC);
                    }
                }
            }
            else{
                $messages[] = [
                    'tags' => 'danger',
                    'text' => 'No user specified.'
                ];
            }
        }
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AUTSMS - Update Account Page</title>
    <!-- ICON AND MAIN CSS -->
    <link rel="icon" href="images/Arellano_University_New_Logo.png" type="image/x-icon">
    <link rel="stylesheet" type="text/css" href="main.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.css">
    <script src="https://kit.fontawesome.com/c5804bd254.js" crossorigin="anonymous"></script>
    <link rel="stylesheet" href="//cdn.datatables.net/2.2.2/css/dataTables.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">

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
                                    <?php echo htmlspecialchars($message['text']); ?>
                                </div>
                            <?php endforeach; ?>
                        <?php endif; ?>

                        <h3 class="mb-3">Accounts Management - <span class="text-primary">Update Account</span></h3>
                        <article class="content-section border rounded p-0 shadow-lg border-dark-subtle">
                            <div class="container mt-2">
                                <h3>Update Account for <?php echo htmlspecialchars($account['username']); ?></h3>
        
                                <?php if(isset($error)) { ?>
                                    <div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div>
                                <?php } ?>

                                <form action="<?php echo htmlspecialchars(basename($_SERVER['REQUEST_URI'])); ?>" method="post">
                                    <div class="mb-3">
                                        <label for="txtUsername" class="form-label fw-semibold">Username:</label>
             
                                        <input type="text" name="txtUsername" id="txtUsername" class="form-control border border-dark-subtle bg-dark-subtle" value="<?php echo htmlspecialchars($account['username']); ?>" disabled readonly>
                                    </div>
                                    <div class="mb-3">
                                        <label for="txtPassword" class="form-label fw-semibold">Password:</label>
                                        <div class="input-group">
                                            <input type="password" name="txtPassword" id="txtPassword" class="form-control border border-dark-subtle" value="<?php echo $account['password']; ?>">
                                            <button type="button" class="btn btn-outline-secondary" id="togglePassword">
                                                <i class="ri-eye-off-line" id="togglePasswordIcon"></i>
                                            </button>
                                        </div>
                                        
                                    </div>
                                    <div class="mb-3">
                                        <label for="cmbType" class="form-label fw-semibold">User Type:</label>
                                        <select name="cmbType" id="cmbType" class="form-select border border-dark-subtle" required>
                                            <option value="USER" <?php echo ($account['usertype'] === "USER") ? "selected" : ""; ?>>USER</option>
                                            <option value="ADMINISTRATOR" <?php echo ($account['usertype'] === "ADMINISTRATOR") ? "selected" : ""; ?>>ADMINISTRATOR</option>
                                            <option value="TECHNICAL" <?php echo ($account['usertype'] === "TECHNICAL") ? "selected" : ""; ?>>TECHNICAL</option>
                                            <option value="STAFF" <?php echo ($account['usertype'] === "STAFF") ? "selected" : ""; ?>>STAFF</option>
                                        </select>
                                    </div>
                                    <div class="mb-3">
                                        <label for="cmbStatus" class="form-label fw-semibold">Status:</label>
                                        <div class="form-check ms-3">                 
                                            <input type="radio" name="rbStatus" id="rbStatus1" value="ACTIVE" style="cursor: pointer;" <?php echo ($account['status'] === "ACTIVE") ? "checked" : ""; ?> class="form-check-input">
                                            <label for="rbStatus1" style="cursor: pointer;" class="form-label fw-semibold">ACTIVE</label><br>
                                        </div>

                                        <div class="form-check ms-3">                 
                                            <input type="radio" name="rbStatus" id="rbStatus2" value="INACTIVE" style="cursor: pointer;" <?php echo ($account['status'] === "INACTIVE") ? "checked" : ""; ?> class="form-check-input">
                                            <label for="rbStatus2" style="cursor: pointer;" class="form-label fw-semibold">INACTIVE</label> <br>
                                        </div>
                                    </div>
                                    <div class="text-end">
                                        <input type="submit" name="btnUpdate" value="Update Account" class="btn btn-success border-dark fw-semibold my-auto">
                                        <a href="accounts-management.php" class="btn btn-secondary my-auto">Cancel</a>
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
    <script src="//cdn.datatables.net/2.2.2/js/dataTables.min.js"></script>
    <script src="main.js"></script>
    <script>
        document.getElementById('togglePassword').addEventListener('click', function () {
            const passwordField = document.getElementById('txtPassword');
            const icon = document.getElementById('togglePasswordIcon');
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                icon.classList.remove('ri-eye-off-line');
                icon.classList.add('ri-eye-line');
            } else {
                passwordField.type = 'password';
                icon.classList.remove('ri-eye-line');
                icon.classList.add('ri-eye-off-line');
            }
        });
    </script>
</body>
</html>