<?php 
include('session-checker.php');
require_once 'config.php';

$messages = [];
if(isset($_SESSION['messages'])) {
    $messages = $_SESSION['messages'];
    unset($_SESSION['messages']);
}

$sqlTotal = "SELECT COUNT(*) AS total FROM tblequipment";
$resultTotal = mysqli_query($link, $sqlTotal);
$rowTotal = mysqli_fetch_assoc($resultTotal);
$totalEquip = $rowTotal['total'];

$sqlType = "SELECT equipment_type, COUNT(*) AS total FROM tblequipment GROUP BY equipment_type";
$resultType = mysqli_query($link, $sqlType);
$equipTypes = [];
$typeTotals = [];
while($row = mysqli_fetch_assoc($resultType)){
    $equipTypes[] = $row['equipment_type'];
    $typeTotals[] = $row['total'];
}

$sqlBranch = "SELECT branch, COUNT(*) AS total FROM tblequipment GROUP BY branch";
$resultBranch = mysqli_query($link, $sqlBranch);
$branches = [];
$branchTotals = [];
while($row = mysqli_fetch_assoc($resultBranch)){
    $branches[] = $row['branch'];
    $branchTotals[] = $row['total'];
}

$sqlStatus = "SELECT status, COUNT(*) AS total FROM tblequipment GROUP BY status";
$resultStatus = mysqli_query($link, $sqlStatus);
$statuses = [];
$statusTotals = [];
while($row = mysqli_fetch_assoc($resultStatus)){
    $statuses[] = $row['status'];
    $statusTotals[] = $row['total'];
}

$whereTicket = "";
if($text_usertype == "USER" || $text_usertype == "STAFF") {
    $whereTicket = " WHERE created_by = '" . mysqli_real_escape_string($link, $text_username) . "'";
} elseif($text_usertype == "TECHNICAL") {
    $whereTicket = " WHERE assigned_to = '" . mysqli_real_escape_string($link, $text_username) . "'";
}

$sqlTicketTotal = "SELECT COUNT(*) AS total FROM tbltickets" . $whereTicket;
$resultTicketTotal = mysqli_query($link, $sqlTicketTotal);
$rowTicketTotal = mysqli_fetch_assoc($resultTicketTotal);
$totalTickets = $rowTicketTotal['total'];

$sqlTicketProblem = "SELECT problem, COUNT(*) AS total FROM tbltickets" . $whereTicket . " GROUP BY problem";
$resultTicketProblem = mysqli_query($link, $sqlTicketProblem);
$ticketProblems = [];
$problemTotals = [];
while($row = mysqli_fetch_assoc($resultTicketProblem)){
    $ticketProblems[] = $row['problem'];
    $problemTotals[] = $row['total'];
}

$sqlRecentTickets = "SELECT ticket_number, problem, status, date_created FROM tbltickets" . $whereTicket . " ORDER BY ticket_number DESC LIMIT 5";
$resultRecentTickets = mysqli_query($link, $sqlRecentTickets);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>AUTSMS - Equipment Dashboard</title>
    <!-- ICON AND MAIN CSS -->
    <link rel="icon" href="images/Arellano_University_New_Logo.png" type="image/x-icon">
    <link rel="stylesheet" type="text/css" href="main.css">
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Remix Icon and FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/remixicon/4.6.0/remixicon.css">
    <script src="https://kit.fontawesome.com/c5804bd254.js" crossorigin="anonymous"></script>
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="//cdn.datatables.net/2.2.2/css/dataTables.dataTables.min.css">
    <!-- Flatpickr and Google Fonts -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Roboto|Varela+Round">
    
    <!-- Custom CSS for Dashboard -->
    <style>
        .dashboard-card {
            transition: transform 0.3s ease;
        }
        .dashboard-card:hover {
            transform: scale(1.05);
        }
        /* Chart container uses flexbox to center charts */
        .chart-container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 300px;
        }
        .nav-tabs {
            border-bottom: 2px solid #dee2e6;
            margin-bottom: 0;
        }
        .nav-tabs .nav-link {
            border: none;
            background-color: #f8f9fa;
            color: #495057;
            padding: 0.75rem 1.25rem;
            margin-right: 0.25rem;
        }
        .nav-tabs .nav-link.active {
            background-color: #ffffff;
            border: 1px solid rgb(191, 194, 197);
            border-bottom-color: transparent;
            color: #212529;
        }
        .tab-content {
            background-color: #ffffff;
            border: 1px solid rgb(191, 194, 197);
            border-top: none;
            padding: 1rem;
            margin-top: -1px;
        }
        .content-section {
            border-radius: 0.25rem;
            box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
        }
        .info-section h4 {
            border-bottom: 1px solid rgb(95, 95, 95);
            padding-bottom: 0.5rem;
        }
        .info-section p, .info-section li {
            margin-bottom: 0.5rem;
        }   
        .info-label {
            font-weight: 600;
            margin-bottom: 0.25rem;
        }
        .info-value {
            padding: 0.375rem 0.75rem;
            background-color: #e9ecef;
            border-radius: 0.25rem;
            margin-bottom: 1rem;
            display: block;
        }
        .section-header {
            margin-bottom: 1rem;
            border-bottom: 1px solid rgb(0, 0, 0);
            padding-bottom: 0.5rem;
            font-size: 1.25rem;
        }
        .table-readonly th, .table-readonly td {
            vertical-align: middle;
            padding: 0.75rem;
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
                                    <?php if(isset($text_username) && $text_username): ?>
                                        Welcome, <span class="text-info"><?php echo $text_username; ?> (<?php echo $text_usertype; ?>)</span><br>
                                    <?php endif; ?>
                                    <small id="clock" class="text-light-subtle"></small>
                                </span>
                                <span>
                                    <img src="images/hand.gif" alt="" style="height: 2em; width: auto; vertical-align: middle;">
                                </span>
                            </h5>
                        </div>
                        <!-- Right Side Navbar -->
                        <div class="navbar-nav ms-auto nav-font">
                            <a class="nav-item nav-link" href="logout.php">
                                <i class="ri-logout-box-fill"></i> Logout
                            </a>
                        </div>
                    </div>
                </nav>
            </header>

            <main id="main-content" role="main" class="container mt-3">
                <?php if (!empty($messages)): ?>
                    <?php foreach($messages as $message): ?>
                        <div class="alert alert-<?php echo htmlspecialchars($message['tags']); ?>">
                            <?php echo htmlspecialchars($message['text']); ?>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>

                <h3 class="mb-3">AUTSMS - <span class="text-primary">Dashboard</span></h3>

                <ul class="nav nav-tabs" id="patientTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active fw-bold" id="equipments-tab" data-bs-toggle="tab" data-bs-target="#equipments" type="button" role="tab" aria-controls="equipments" aria-selected="true">Equipments</button>
                    </li>
                    <li class="nav-item " role="presentation">
                        <button class="nav-link fw-bold" id="tickets-tab" data-bs-toggle="tab" data-bs-target="#tickets" type="button" role="tab" aria-controls="tickets" aria-selected="false">Tickets</button>
                    </li>
                </ul>

                <!-- Dashboard Article Section -->
                <article class="tab-content content-section shadow-lg p-0" id="patientTabsContent">
                    
                    <?php include ('dashboard-equipment-tab.php') ?>
                    
                    <?php include ('dashboard-ticket-tab.php') ?>
                    
                </article>
            </main>
            <?php include('special-footer.php'); ?>
        </div>
    </div>

    <!-- Bootstrap and Dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.7.1.js"></script>
    <script src="//cdn.datatables.net/2.2.2/js/dataTables.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <!-- Chart.js Library -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    
    <!-- Dashboard Charts Script -->
    <script>
        $(document).ready(function() {
            var activeTab = localStorage.getItem('activeTab');
            if(activeTab) {
            var someTabTriggerEl = document.querySelector('button[data-bs-target="' + activeTab + '"]');
            if(someTabTriggerEl) {
                var tab = new bootstrap.Tab(someTabTriggerEl);
                tab.show();
            }
            }
        });

        // Equipment Type Distribution Chart (Pie Chart)
        const ctxType = document.getElementById('chartType').getContext('2d');
        new Chart(ctxType, {
            type: 'pie',
            data: {
                labels: <?php echo json_encode($equipTypes); ?>,
                datasets: [{
                    data: <?php echo json_encode($typeTotals); ?>,
                    backgroundColor: ['#4e73df','#1cc88a','#36b9cc','#f6c23e','#e74a3b','#858796'],
                    hoverBackgroundColor: ['#2e59d9','#17a673','#2c9faf','#d4a02c','#c0392b','#6c757d']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { 
                        position: 'bottom',
                        labels: { boxWidth: 16, font: { size: 14 } }
                    }
                }
            }
        });
        
        // Branch Distribution Chart (Doughnut Chart)
        const ctxBranch = document.getElementById('chartBranch').getContext('2d');
        new Chart(ctxBranch, {
            type: 'doughnut',
            data: {
                labels: <?php echo json_encode($branches); ?>,
                datasets: [{
                    data: <?php echo json_encode($branchTotals); ?>,
                    backgroundColor: ['#f6c23e','#1cc88a','#4e73df','#36b9cc','#e74a3b','#858796','#17a673','#2c9faf'],
                    hoverBackgroundColor: ['#d4a02c','#17a673','#2e59d9','#2c9faf','#c0392b','#6c757d','#138f56','#247d89']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { 
                        position: 'bottom',
                        labels: { boxWidth: 16, font: { size: 14 } }
                    }
                }
            }
        });
        
        // Status Distribution Chart (Bar Chart)
        const ctxStatus = document.getElementById('chartStatus').getContext('2d');
        new Chart(ctxStatus, {
            type: 'bar',
            data: {
                labels: <?php echo json_encode($statuses); ?>,
                datasets: [{
                    label: 'Count',
                    data: <?php echo json_encode($statusTotals); ?>,
                    backgroundColor: '#1cc88a',
                    borderColor: '#17a673',
                    borderWidth: 1
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                scales: {
                    y: { 
                        beginAtZero: true, 
                        ticks: { stepSize: 1, font: { size: 12 } }
                    },
                    x: {
                        ticks: { font: { size: 12 } }
                    }
                },
                plugins: { 
                    legend: { display: false } 
                }
            }
        });
        // Tickets by Problem Distribution Chart (Pie Chart)
        const ctxTicketProblem = document.getElementById('chartTicketProblem').getContext('2d');
        new Chart(ctxTicketProblem, {
            type: 'pie',
            data: {
                labels: <?php echo json_encode($ticketProblems); ?>,
                datasets: [{
                    data: <?php echo json_encode($problemTotals); ?>,
                    backgroundColor: ['#4e73df','#1cc88a','#f6c23e'],
                    hoverBackgroundColor: ['#2e59d9','#17a673','#d4a02c']
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: { 
                        position: 'bottom',
                        labels: { boxWidth: 16, font: { size: 14 } }
                    }
                }
            }
        });
    
    </script>
    
    <script src="main.js"></script>
</body>
</html>
