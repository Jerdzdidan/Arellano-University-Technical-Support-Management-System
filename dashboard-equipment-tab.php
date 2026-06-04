<!-- Present Illness Tab -->
<div class="tab-pane show active fade" id="equipments" role="tabpanel" aria-labelledby="equipments-tab">
    <div class="container px-3 pt-3">
      <div class="d-flex border-bottom justify-content-between align-items-center mb-3">
        <h4>Equipments Dashboard</h4>
      </div>
        <!-- Summary Card (Reverting to old style) -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card dashboard-card text-white bg-primary">
                    <div class="card-body d-flex align-items-center">
                        <div class="me-3">
                            <i class="ri-device-line" style="font-size: 2.5rem;"></i>
                        </div>
                        <div>
                            <h5 class="card-title">Total Equipments</h5>
                            <h3><?php echo $totalEquip; ?></h3>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Section -->
        <div class="row">
            <!-- Equipment Type Distribution Chart -->
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-secondary-subtle text-center">
                        By Equipment Type
                    </div>
                    <div class="card-body">
                        <div class="chart-container">
                            <canvas id="chartType"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Branch Distribution Chart (Doughnut) -->
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-secondary-subtle text-center">
                        By Branch
                    </div>
                    <div class="card-body">
                        <div class="chart-container">
                            <canvas id="chartBranch"></canvas>
                        </div>
                    </div>
                </div>
            </div>
            <!-- Status Distribution Chart (Bar) -->
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm">
                    <div class="card-header bg-secondary-subtle text-center">
                        By Status
                    </div>
                    <div class="card-body">
                        <div class="chart-container">
                            <canvas id="chartStatus"></canvas>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>