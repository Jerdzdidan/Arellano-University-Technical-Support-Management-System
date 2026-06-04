<!-- ==== SIDEBAR ==== -->

    <div id="sidebar" class="sidebar">
        <div class="p-3" style="position: relative;">
            <button id="sidebarClose" class="btn btn-outline-secondary m-0" style="position: absolute!important; top: 15px!important; right: 10px!important;">
            <i class="ri-close-line"></i>
            </button>
            <div class="sidebar-logo p-3 text-center">
            <a href="home.php" class="nav-link">
                <img src="images/Arellano_University_New_Logo.png" alt="Logo" class="img-fluid logo-small mx-auto d-block">
                <h3 class="fw-bold">Arellano University</h3>
                <small class="text-muted fw-semibold">TECHNICAL SUPPORT & MANAGEMENT SYSTEM</small>
            </a>
            </div>
            <ul class="list-group my-1">
                <a href="home.php" class="nav-link <?php echo ($currentPage == 'home.php') ? 'active' : ''; ?> rounded">
                    <li class="list-group-item d-flex align-items-center menu-item">
                    <i class="ri-home-9-fill me-1 menu-icons"></i>Home
                    </li>
                </a>
            </ul>
            <ul class="list-group my-1">
                <a href="dashboard.php" class="nav-link <?php echo ($currentPage == 'dashboard.php') ? 'active' : ''; ?> rounded">
                    <li class="list-group-item d-flex align-items-center menu-item">
                    <i class="ri-dashboard-fill me-1 menu-icons"></i>Dashboard
                    </li>
                </a>
            </ul>
            <ul class="list-group my-1">
                <a href="tickets-management.php" class="nav-link <?php echo (in_array($currentPage, ['tickets-management.php', 'update-ticket.php', 'assign-ticket.php'])) ? 'active' : ''; ?> rounded">
                <li class="list-group-item d-flex align-items-center menu-item">
                    <i class="ri-ticket-fill me-1 menu-icons"></i>Tickets-Management
                </li>
                </a>
            </ul>
            <ul class="list-group my-1">
                <a href="equipment-management.php" class="nav-link <?php echo (in_array($currentPage, ['equipment-management.php', 'create-equipment.php', 'update-equipment.php'])) ? 'active' : ''; ?> rounded">
                <li class="list-group-item d-flex align-items-center menu-item">
                    <i class="ri-tools-fill me-1 menu-icons"></i>Equipments-Management
                </li>
                </a>
            </ul>
            <?php if ($text_usertype == 'ADMINISTRATOR'): ?>
            <ul class="list-group my-1">
            <a href="accounts-management.php" class="nav-link <?php echo (in_array($currentPage, ['accounts-management.php', 'create-account.php', 'update-account.php'])) ? 'active' : ''; ?> rounded">
                <li class="list-group-item d-flex align-items-center menu-item">
                <i class="ri-account-box-2-fill me-1 menu-icons"></i>Accounts-Management
                </li>
            </a>
            </ul>
            <ul class="list-group my-1">
                <a href="system-logs.php" class="nav-link <?php echo (in_array($currentPage, ['system-logs.php'])) ? 'active' : ''; ?> rounded">
                    <li class="list-group-item d-flex align-items-center menu-item">
              
                    <i class="ri-folder-history-fill me-1 menu-icons"></i>
                    System-Logs
                    </li>
                </a>
            </ul>
            <?php endif; ?>
        </div>
    </div>