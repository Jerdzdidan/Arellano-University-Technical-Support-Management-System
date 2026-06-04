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

    $equipment = array();
    $messages = []; 

    if(isset($_POST['btnUpdate'])){
        $asset_number = $_POST['asset_number'];
        $errorMessages = [];

        $yearModel = trim($_POST['txtYearModel']);
        $myYear = date("Y");
        $validYear = 1980;
        if(!is_numeric($yearModel) || strlen($yearModel) != 4){
            $errorMessages[] = 'Please enter a valid 4-digit year in year model.<br>';
            $yearError = 1;
        }
        if($yearModel > $myYear){
            $errorMessages[] = 'Please enter a valid year model less than or equal to the year today: ' . $myYear . '<br>';
            $yearError = 1;
        }
        if($yearModel < $validYear){
            $errorMessages[] = 'Please enter a valid year model greater than ' . $validYear . '<br>';
            $yearError = 1;
        }

        $sql = "SELECT * FROM tblequipment WHERE serial_number = ? AND asset_number <> ?";
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "ss", $_POST['txtSerialNumber'], $asset_number);
            if(mysqli_stmt_execute($stmt)){
                $result = mysqli_stmt_get_result($stmt);
                if(mysqli_num_rows($result) > 0){
                    $errorMessages[] = 'Serial Number already exists.<br>';
                }
            } else {
                $errorMessages[] = 'Error executing the serial number check.<br>';
            }
        } else {
            $errorMessages[] = 'Error preparing the serial number check statement.<br>';
        }

        if(!empty($errorMessages)){
            $combinedError = implode(' ', $errorMessages);
            $messages[] = [
                'tags' => 'danger',
                'text' => "INVALID INPUTS: <br>" . $combinedError
            ];
        } else {
            $sql = "UPDATE tblequipment SET serial_number = ?, equipment_type = ?, manufacturer = ?, year_model = ?, description = ?, branch = ?, department = ?, status = ? WHERE asset_number = ?";
            if($stmt = mysqli_prepare($link, $sql)){
                mysqli_stmt_bind_param($stmt, "sssssssss", 
                    $_POST['txtSerialNumber'], 
                    $_POST['cmbEquipmentType'], 
                    $_POST['txtManufacturer'], 
                    $yearModel, 
                    $_POST['txtDescription'], 
                    $_POST['cmbBranch'], 
                    $_POST['cmbDepartment'], 
                    $_POST['rbStatus'], 
                    $asset_number
                );
                if(mysqli_stmt_execute($stmt)){
                    $sql = "INSERT INTO tbl_logs (datelog, timelog, action, module, performed_to, performed_by) VALUES (?, ?, ?, ?, ?, ?)";
                    if($stmt = mysqli_prepare($link, $sql)){
                        $date   = date('m/d/Y');
                        $time   = date('h:i:sa');
                        $action = "Update";
                        $module = "Equipments Management";
                        mysqli_stmt_bind_param($stmt, "ssssss", $date, $time, $action, $module, $asset_number, $_SESSION['username']);
                        if(mysqli_stmt_execute($stmt)){
                            $_SESSION['messages'][] = [
                                'tags' => 'success',
                                'text' => 'Equipment ' . $asset_number . ' updated successfully!'
                            ];
                            header('location: equipment-management.php');
                            exit();
                        } else {
                            $messages[] = [
                                'tags' => 'danger',
                                'text' => 'Error inserting log entry.'
                            ];
                        }
                    } else {
                        $messages[] = [
                            'tags' => 'danger',
                            'text' => 'Error preparing log entry statement.'
                        ];
                    }
                } else {
                    $messages[] = [
                        'tags' => 'danger',
                        'text' => 'Error executing the update statement.'
                    ];
                }
            } else {
                $messages[] = [
                    'tags' => 'danger',
                    'text' => 'Error preparing the update statement.'
                ];
            }
        }
        
        $sql = "SELECT * FROM tblequipment WHERE asset_number = ?";
        if($stmt = mysqli_prepare($link, $sql)){
            mysqli_stmt_bind_param($stmt, "s", $asset_number);
            if(mysqli_stmt_execute($stmt)){
                $result = mysqli_stmt_get_result($stmt);
                $equipment = mysqli_fetch_array($result, MYSQLI_ASSOC);
            }
        }
    }
    else{
        if(isset($_GET['asset_number']) && !empty(trim($_GET['asset_number']))){
            $asset_number = $_GET['asset_number'];
            $sql = "SELECT * FROM tblequipment WHERE asset_number = ?";
            if($stmt = mysqli_prepare($link, $sql)){
                mysqli_stmt_bind_param($stmt, "s", $asset_number);
                if(mysqli_stmt_execute($stmt)){
                    $result = mysqli_stmt_get_result($stmt);
                    if(mysqli_num_rows($result) == 0){
                        $_SESSION['messages'][] = [
                            'tags' => 'danger',
                            'text' => 'No equipment specified.'
                        ];
                        header('location: equipment-management.php');
                        exit();
                    }
                    else{
                        $equipment = mysqli_fetch_array($result, MYSQLI_ASSOC);
                    }
                }
            } else {
                $_SESSION['messages'][] = [
                    'tags' => 'danger',
                    'text' => 'No equipment specified.'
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
    .cursor{
        cursor: pointer;
    }

    </style>
</head>
<body>
    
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

                        <h3 class="mb-3">Equipments Management - <span class="text-primary">Add Equipment</span></h3>
                        <article class="content-section border rounded p-0 shadow-sm">
                            <div class="container mt-2">
                                <form action="<?php echo htmlspecialchars($_SERVER['PHP_SELF']); ?>" method="post">
                                    <div class="row">
                                        <div class="col-4">
                                            <label for="" class="form-label fw-semibold">Asset Number: </label>
                                            <input type="text" name="txtAssetNumber" id="txtAssetNumber" class="form-control mb-3 bg-dark-subtle border border-dark-subtle" value="<?php echo htmlspecialchars($equipment['asset_number']); ?>" disabled readonly>
                                            <input type="hidden" name="asset_number" value="<?php echo htmlspecialchars($equipment['asset_number']); ?>">
                                        </div>
                                        <div class="col-4">
                                            <label for="" class="form-label fw-semibold">Serial Number: </label>
                                            <input type="text" name="txtSerialNumber" id="txtSerialNumber" class="form-control mb-3 border border-dark-subtle" value="<?php echo htmlspecialchars($equipment['serial_number']); ?>" required>
                                        </div>
                                        <div class="col-4">
                                            <label for="" class="form-label fw-semibold">Equipment Type: </label>
                                            <select name="cmbEquipmentType" id="cmbEquipmentType" class="form-select mb-3 border border-dark-subtle" style="cursor: pointer;">
                                                <option value="Monitor" <?php echo ($equipment['equipment_type'] === "Monitor") ? "selected" : ""; ?>>Monitor</option>
                                                <option value="CPU" <?php echo ($equipment['equipment_type'] === "CPU") ? "selected" : ""; ?>>CPU</option>
                                                <option value="Keyboard" <?php echo ($equipment['equipment_type'] === "Keyboard") ? "selected" : ""; ?>>Keyboard</option>
                                                <option value="Mouse" <?php echo ($equipment['equipment_type'] === "Mouse") ? "selected" : ""; ?>>Mouse</option>
                                                <option value="AVR" <?php echo ($equipment['equipment_type'] === "AVR") ? "selected" : ""; ?>>AVR</option>
                                                <option value="MAC" <?php echo ($equipment['equipment_type'] === "MAC") ? "selected" : ""; ?>>MAC</option>
                                                <option value="Printer" <?php echo ($equipment['equipment_type'] === "Printer") ? "selected" : ""; ?>>Printer</option>
                                                <option value="Projector" <?php echo ($equipment['equipment_type'] === "Projector") ? "selected" : ""; ?>>Projector</option>
                                            </select>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-6">
                                            <label for="" class="form-label fw-semibold">Manufacturer: </label>
                                            <input type="text" name="txtManufacturer" id="txtManufacturer" class="form-control mb-3 border border-dark-subtle" value="<?php echo htmlspecialchars($equipment['manufacturer']); ?>" required>
                                        </div>
                                        <div class="col-6">
                                            <label for="" class="form-label fw-semibold">Year model: </label>
                                            <input type="text" name="txtYearModel" id="txtYearModel" class="form-control mb-3 border border-dark-subtle" value="<?php echo htmlspecialchars($equipment['year_model']); ?>" required maxlength="4" title="Please enter exactly 4 digits" inputmode="numeric">
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col">
                                            <label for="txtDescription" class="form-label fw-semibold">Description: </label>
                                            <textarea name="txtDescription" id="txtDescription" class="form-control mb-3 border border-dark-subtle"><?php echo htmlspecialchars($equipment['description']); ?></textarea>
                                        </div>
                                    </div>
                                    
                                   <div class="row">
                                        <div class="col-6">
                                            <label for="" class="form-label fw-semibold">Branch: </label>
                                            <select name="cmbBranch" id="cmbBranch" class="form-select mb-3" required>
                                                <option value="Juan Sumulong Campus" <?php echo ($equipment['branch'] === "Juan Sumulong Campus") ? "selected" : ""; ?>>Juan Sumulong Campus</option>
                                                <option value="Jose Abad Santos Campus" <?php echo ($equipment['branch'] === "Jose Abad Santos Campus") ? "selected" : ""; ?>>Jose Abad Santos Campus</option>
                                                <option value="Andres Bonifacio Campus" <?php echo ($equipment['branch'] === "Andres Bonifacio Campus") ? "selected" : ""; ?>>Andres Bonifacio Campus</option>
                                                <option value="Jose Rizal Campus" <?php echo ($equipment['branch'] === "Jose Rizal Campus") ? "selected" : ""; ?>>Jose Rizal Campus</option>
                                                <option value="Apolinario Mabini Campus" <?php echo ($equipment['branch'] === "Apolinario Mabini Campus") ? "selected" : ""; ?>>Apolinario Mabini Campus</option>
                                                <option value="Plaridel Campus" <?php echo ($equipment['branch'] === "Plaridel Campus") ? "selected" : ""; ?>>Plaridel Campus</option>
                                                <option value="Elisa Esguerra Campus" <?php echo ($equipment['branch'] === "Elisa Esguerra Campus") ? "selected" : ""; ?>>Elisa Esguerra Campus</option>
                                                <option value="School of Law (A. Mabini Campus)" <?php echo ($equipment['branch'] === "School of Law (A. Mabini Campus)") ? "selected" : ""; ?>>School of Law (A. Mabini Campus)</option>
                                            </select>

                                        </div>
                                        <div class="col-6">
                                            <label for="" class="form-label fw-semibold">Department: </label>
                                            <select name="cmbDepartment" id="cmbDepartment" class="form-select mb-3" required>
                                                <option value="College of Art and Sciences" <?php echo ($equipment['department'] === "College of Art and Sciences") ? "selected" : ""; ?>>College of Art and Sciences</option>

                                                <option value="College of Criminal Justice Education" <?php echo ($equipment['department'] === "College of Criminal Justice Education") ? "selected" : ""; ?>>College of Criminal Justice Education</option>

                                                <option value="College of Medical Laboratory Science" <?php echo ($equipment['department'] === "College of Medical Laboratory Science") ? "selected" : ""; ?>>College of Medical Laboratory Science</option>

                                                <option value="College of Nursing" <?php echo ($equipment['department'] === "College of Nursing") ? "selected" : ""; ?>>College of Nursing</option>

                                                <option value="College of Pharmacy" <?php echo ($equipment['department'] === "College of Pharmacy") ? "selected" : ""; ?>>College of Pharmacy</option>

                                                <option value="College of Physical Therapy" <?php echo ($equipment['department'] === "College of Physical Therapy") ? "selected" : ""; ?>>College of Physical Therapy</option>

                                                <option value="College of Radiologic Technology" <?php echo ($equipment['department'] === "College of Radiologic Technology") ? "selected" : ""; ?>>College of Radiologic Technology</option>

                                                <option value="Institute of Accountancy" <?php echo ($equipment['department'] === "Institute of Accountancy") ? "selected" : ""; ?>>Institute of Accountancy</option>

                                                <option value="School of Business Administration" <?php echo ($equipment['department'] === "School of Business Administration") ? "selected" : ""; ?>>School of Business Administration</option>

                                                <option value="School of Business and Commerce" <?php echo ($equipment['department'] === "School of Business and Commerce") ? "selected" : ""; ?>>School of Business and Commerce</option>

                                                <option value="School of Business Technology" <?php echo ($equipment['department'] === "School of Business Technology") ? "selected" : ""; ?>>School of Business Technology</option>

                                                <option value="School of Computer Studies" <?php echo ($equipment['department'] === "School of Computer Studies") ? "selected" : ""; ?>>School of Computer Studies</option>

                                                <option value="School of Education" <?php echo ($equipment['department'] === "School of Education") ? "selected" : ""; ?>>School of Education</option>

                                                <option value="School of Hospitality and Tourism Management" <?php echo ($equipment['department'] === "School of Hospitality and Tourism Management") ? "selected" : ""; ?>>School of Hospitality and Tourism Management</option>

                                                <option value="School of Midwifery" <?php echo ($equipment['department'] === "School of Midwifery") ? "selected" : ""; ?>>School of Midwifery</option>

                                                <option value="School of Psychology" <?php echo ($equipment['department'] === "School of Psychology") ? "selected" : ""; ?>>School of Psychology</option>

                                            </select>
                                        </div>
                                   </div>

                                   <div class="row mt-4">
                                        <div class="col">
                                            <label for="cmbStatus" class="form-label fw-semibold">Status:</label>
                                            <div class="ms-4">
                                                <div class="form-check">
                                                    <input type="radio" name="rbStatus" id="rbStatus1" value="WORKING" style="cursor: pointer;" <?php echo ($equipment['status'] === "WORKING") ? "checked" : ""; ?> class="form-check-input border-dark">
                                                    <label for="rbStatus1" style="cursor: pointer;" class="form-label fw-semibold">WORKING</label><br>
                                                </div>
                                                <div class="form-check">
                                                    <input type="radio" name="rbStatus" id="rbStatus2" value="ON-REPAIR" style="cursor: pointer;" <?php echo ($equipment['status'] === "ON-REPAIR") ? "checked" : ""; ?> class="form-check-input border-dark">
                                                    <label for="rbStatus2" style="cursor: pointer;" class="form-label fw-semibold">ON-REPAIR</label> <br>
                                                </div>
                                                <div class="form-check">
                                                    <input type="radio" name="rbStatus" id="rbStatus3" value="RETIRED" style="cursor: pointer;" <?php echo ($equipment['status'] === "RETIRED") ? "checked" : ""; ?> class="form-check-input border-dark">
                                                    <label for="rbStatus3" style="cursor: pointer;" class="form-label fw-semibold">RETIRED</label> <br>
                                                </div>
                                            </div>
                                        </div>
                                   </div>
                                    
        
                                    <div class="text-end mt-3">
                                        <button type="submit" id="btUpdate" name="btnUpdate" class="btn btn-success fw-bold border-dark my-auto">Update</button>
                                        <a href="equipment-management.php" class="btn btn-secondary my-auto">Cancel</a>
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
        $('#cmbDepartment').select2({
            width: '100%', 
            dropdownAutoWidth: true,
            dropdownCssClass: "custom-select-dropdown"
        });
        $('#cmbBranch').select2({
            width: '100%', 
            dropdownAutoWidth: true,
            dropdownCssClass: "custom-select-dropdown"
        });
    });
    </script>


</body>
</html>