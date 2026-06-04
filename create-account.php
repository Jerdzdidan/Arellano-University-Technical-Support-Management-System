<?php 
    include ('session-checker.php');
    require_once 'config.php';

    if ($text_usertype != 'ADMINISTRATOR' &&  $text_usertype != 'TECHNICAL' &&  $text_usertype != 'STAFF') {
        $_SESSION['messages'][] = [
            'tags' => 'danger',
            'text' => 'You do not have permission to access this page.'
        ];
        header("location: home.php");
        exit;
    }

    $messages = [];
    if(isset($_SESSION['messages'])) {
        unset($_SESSION['messages']);
    }


    $sql = "SELECT * FROM tblaccounts WHERE username = ?";
    if(isset($_POST['btnSubmit'])){

        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "s", $_POST['txtUsername']);
            if(mysqli_stmt_execute($stmt)){
                $result = mysqli_stmt_get_result($stmt);
                if(mysqli_num_rows($result) == 0){
                    $sql = "INSERT INTO tblaccounts (username, password, usertype, status, createdby, datecreated) VALUES (?, ?, ?, ?, ?, ?)";

                    if($stmt = mysqli_prepare($link, $sql)){
                        $status = "ACTIVE";
                        $date = date("m/d/Y");
                        mysqli_stmt_bind_param($stmt, "ssssss", $_POST['txtUsername'], trim($_POST['txtPassword']), $_POST['cmbType'], $status, $_SESSION['username'], $date);

                        if(mysqli_stmt_execute($stmt)){
                            $_SESSION['messages'][] = [
                                'tags' => 'success',
                                'text' => 'Account created successfully!'
                            ];
                            header('location: accounts-management.php');
                            exit();
                        }
                    }
                    else{
                        $messages[] = [
                            'tags' => 'danger',
                            'text' => 'ERROR: ON INSERT STATEMENT!'
                        ];
                    }
                } 
                else {
                    $messages[] = [
                        'tags' => 'danger',
                        'text' => 'ERROR: Username Already in use!'
                    ];
                }
            }
        }
        else {
            $messages[] = [
                'tags' => 'danger',
                'text' => 'ERROR: ON SELECT STATEMENT!'
            ];
        }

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

                        <h3 class="mb-3">Accounts Management - <span class="text-primary">Create Account</span></h3>
                        <article class="content-section border rounded p-0 shadow-lg border-dark-subtle">
                            <div class="container mt-2">
                                <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
                                    <label for="" class="form-label fw-semibold">Username: </label>
                                    <input type="text" name="txtUsername" id="txtUsername" class="form-control mb-3 border border-dark-subtle" value="<?php if(!empty($_POST['txtUsername'])){ echo htmlspecialchars($_POST['txtUsername']); }?>" required>

                                    <label for="" class="form-label fw-semibold">Password: </label>
                                    <div class="input-group mb-3">
                                        <input type="password" name="txtPassword" id="txtPassword" class="form-control border border-dark-subtle" value="<?php if(!empty($_POST['txtPassword'])){ echo htmlspecialchars($_POST['txtPassword']); }?>" required>
                                        <button type="button" class="btn btn-outline-secondary" id="togglePassword">
                                            <i class="ri-eye-off-line" id="toggleIcon"></i>
                                        </button>
                                    </div>
                                    
                                    <label for="" class="form-label fw-semibold">User Type: </label>
                                    <select name="cmbType" id="cmbType" class="form-select mb-3 border border-dark-subtle" required>
                                        <option value="" <?php if(empty($_POST['cmbType'])) {echo "selected" ;} ?> style="cursor: pointer;">-- Select User Type --</option>
                                        <option value="USER" <?php if(!empty($_POST['cmbType'])) {echo ($_POST['cmbType'] === "USER") ? "selected" : "";} ?>>USER</option>
                                        <option value="ADMINISTRATOR" <?php if(!empty($_POST['cmbType'])) {echo ($_POST['cmbType'] === "ADMINISTRATOR") ? "selected" : "";} ?>>ADMINISTRATOR</option>
                                        <option value="TECHNICAL" <?php if(!empty($_POST['cmbType'])) {echo ($_POST['cmbType'] === "TECHNICAL") ? "selected" : "";} ?>>TECHNICAL</option>
                                        <option value="STAFF" <?php if(!empty($_POST['cmbType'])) {echo ($_POST['cmbType'] === "STAFF") ? "selected" : "";} ?>>STAFF</option>
                                    </select>
                                        <div class="text-end">
                                            <input type="submit" id="btnSubmit" name="btnSubmit" value="Create Account" class="btn btn-success fw-bold border-dark my-auto">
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
            const toggleIcon = document.getElementById('toggleIcon');
            if (passwordField.type === 'password') {
                passwordField.type = 'text';
                toggleIcon.classList.remove('ri-eye-off-line');
                toggleIcon.classList.add('ri-eye-line');
            } else {
                passwordField.type = 'password';
                toggleIcon.classList.remove('ri-eye-line');
                toggleIcon.classList.add('ri-eye-off-line');
            }
        });
    </script>

</body>
</html>